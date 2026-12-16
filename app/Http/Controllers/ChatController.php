<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Chat pembeli dengan admin toko (satu percakapan per akun).
 * Pesan baru diambil berkala oleh browser (polling), jadi tetap jalan di hosting serverless.
 */
class ChatController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user('customer');
        $conversation = Conversation::firstOrCreate(['user_id' => $user->id]);
        $conversation->forceFill(['customer_unread' => 0])->save();

        $contextOrder = $request->filled('pesanan')
            ? $user->orders()->where('reference', $request->string('pesanan'))->first()
            : null;

        return view('chat.show', [
            'conversation' => $conversation,
            'messages' => $conversation->messages()->with('order:id,reference')->latest('id')->limit(100)->get()->reverse()->values(),
            'contextOrder' => $contextOrder,
            'orders' => $user->orders()->latest('id')->limit(10)->get(['id', 'reference', 'status', 'created_at']),
        ]);
    }

    public function messages(Request $request): JsonResponse
    {
        $request->validate(['after' => ['nullable', 'integer', 'min:0']]);
        $conversation = Conversation::firstOrCreate(['user_id' => $request->user('customer')->id]);
        $conversation->forceFill(['customer_unread' => 0])->save();

        return response()->json([
            'messages' => $conversation->messages()->with('order:id,reference')->where('id', '>', $request->integer('after'))
                ->limit(100)->get()->map(fn (Message $m) => $m->toChat()),
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user('customer');
        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'order' => ['nullable', 'string', 'max:40'],
        ], ['body.required' => 'Tulis pesan terlebih dahulu.', 'body.max' => 'Pesan maksimal 1000 karakter.']);

        $orderId = isset($data['order']) ? Order::where('user_id', $user->id)->where('reference', $data['order'])->value('id') : null;
        $conversation = Conversation::firstOrCreate(['user_id' => $user->id]);
        $message = $conversation->post('customer', trim($data['body']), $orderId);

        return $request->expectsJson()
            ? response()->json(['message' => $message->load('order:id,reference')->toChat()], 201)
            : redirect()->route('chat.show');
    }

    /** Pembeli menghapus seluruh riwayat chat miliknya. */
    public function destroy(Request $request): RedirectResponse
    {
        Conversation::where('user_id', $request->user('customer')->id)->delete(); // pesan ikut terhapus (cascade)

        return redirect()->route('chat.show')->with('status', 'Riwayat chat dihapus.');
    }
}
