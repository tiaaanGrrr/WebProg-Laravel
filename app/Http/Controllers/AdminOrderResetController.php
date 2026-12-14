<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShipmentEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Kosongkan semua pesanan (untuk demo/presentasi).
 * Stok dari pesanan yang belum dibatalkan dikembalikan ke produk; pesanan yang sudah dibatalkan
 * stoknya sudah dikembalikan saat pembatalan, jadi tidak dihitung lagi.
 */
class AdminOrderResetController extends Controller
{
    public const CONFIRMATION = 'KOSONGKAN';

    public function __invoke(Request $request): RedirectResponse
    {
        $request->validate(['confirmation' => ['required', 'string', 'in:'.self::CONFIRMATION]], [
            'confirmation.required' => 'Ketik '.self::CONFIRMATION.' untuk mengosongkan semua pesanan.',
            'confirmation.in' => 'Ketik '.self::CONFIRMATION.' (huruf besar semua) untuk mengosongkan semua pesanan.',
        ]);

        [$orders, $units] = DB::transaction(function (): array {
            $returned = OrderItem::query()
                ->whereNotNull('product_id')
                ->whereHas('order', fn ($order) => $order->where('status', '!=', 'dibatalkan'))
                ->selectRaw('product_id, SUM(quantity) as qty')
                ->groupBy('product_id')
                ->pluck('qty', 'product_id');

            foreach ($returned as $productId => $qty) {
                Product::whereKey($productId)->increment('stock', (int) $qty);
            }

            $count = Order::count();
            ShipmentEvent::query()->delete();
            OrderItem::query()->delete();
            Order::query()->delete();

            return [$count, (int) $returned->sum()];
        });

        return redirect()->route('admin.dashboard')->with('status', "{$orders} pesanan dihapus. Stok {$units} barang dikembalikan ke produk.");
    }
}
