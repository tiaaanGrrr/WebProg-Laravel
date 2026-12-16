<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Pembeli memberi rating & ulasan untuk produk di pesanan yang sudah selesai.
 */
class ReviewController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        abort_unless((int) $order->user_id === (int) $request->user('customer')->id, 404);
        if (! $order->canBeReviewed()) {
            throw ValidationException::withMessages(['reviews' => 'Penilaian bisa diberikan setelah pesanan selesai.']);
        }

        $data = $request->validate([
            'reviews' => ['required', 'array'],
            'reviews.*.rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'reviews.*.comment' => ['nullable', 'string', 'max:1000'],
        ], ['reviews.required' => 'Pilih bintang untuk minimal satu produk.']);

        $productIds = $order->items()->whereNotNull('product_id')->pluck('product_id')->map(fn ($id) => (int) $id)->all();
        $saved = 0;
        foreach ($data['reviews'] as $productId => $review) {
            if (empty($review['rating']) || ! in_array((int) $productId, $productIds, true)) {
                continue;
            }
            Review::updateOrCreate(
                ['order_id' => $order->id, 'product_id' => (int) $productId],
                ['user_id' => $order->user_id, 'rating' => (int) $review['rating'], 'comment' => trim((string) ($review['comment'] ?? '')) ?: null],
            );
            $saved++;
        }

        if ($saved === 0) {
            throw ValidationException::withMessages(['reviews' => 'Pilih bintang untuk minimal satu produk.']);
        }

        return redirect()->to(route('orders.show', $order->reference).'#penilaian')->with('status', 'Terima kasih! Penilaian Anda sudah disimpan.');
    }
}
