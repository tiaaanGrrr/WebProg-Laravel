<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Kotak masuk chat untuk admin: daftar percakapan pembeli dan balasannya. */
class AdminChatController extends Controller
{
    public function index(): View
    {
        return view('admin.chat.index', [
            'conversations' => $this->inbox(),
            'active' => null,
            'messages' => collect(),
        ]);
    }

    public function show(Conversation $conversation): View
    {
        $conversation->forceFill(['admin_unread' => 0])->save();

        return view('admin.chat.index', [
            'conversations' => $this->inbox(),
            'active' => $conversation->load('user'),
            'messages' => $conversation->messages()->with('order:id,reference')->latest('id')->limit(100)->get()->reverse()->values(),
            'orders' => $conversation->user->orders()->latest('id')->limit(5)->get(['id', 'reference', 'status', 'total', 'created_at']),
        ]);
    }

    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $request->validate(['after' => ['nullable', 'integer', 'min:0']]);
        $conversation->forceFill(['admin_unread' => 0])->save();

        return response()->json([
            'messages' => $conversation->messages()->with('order:id,reference')->where('id', '>', $request->integer('after'))
                ->limit(100)->get()->map(fn (Message $m) => $m->toChat()),
        ]);
    }

    public function store(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:1000']], ['body.required' => 'Tulis balasan terlebih dahulu.']);
        $message = $conversation->post('admin', trim($data['body']));
        $conversation->forceFill(['admin_unread' => 0])->save();

        return $request->expectsJson()
            ? response()->json(['message' => $message->toChat()], 201)
            : redirect()->route('admin.chat.show', $conversation);
    }

    /** Admin menghapus satu percakapan beserta semua pesannya. */
    public function destroy(Conversation $conversation): RedirectResponse
    {
        $name = $conversation->user?->name ?? 'pembeli';
        $conversation->delete();

        return redirect()->route('admin.chat.index')->with('status', "Percakapan dengan {$name} dihapus.");
    }

    private function inbox()
    {
        return Conversation::with(['user:id,name,email', 'latestMessage'])
            ->whereNotNull('last_message_at')->orderByDesc('last_message_at')->limit(50)->get();
    }
}
