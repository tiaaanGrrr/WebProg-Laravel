<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderLifecycle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data contoh untuk demo presentasi (hanya jalan kalau belum ada pesanan sama sekali):
 * - akun pembeli demo (pembeli@toko.test / password)
 * - pesanan dalam berbagai tahap: belum bayar, sudah bayar, dikemas, dikirim, diterima
 * - hasilnya, bagian "Produk Terlaris" langsung terisi
 *
 * Stok produk TIDAK dikurangi oleh seeder ini.
 */
class DemoOrderSeeder extends Seeder
{
    public function run(OrderLifecycle $lifecycle): void
    {
        if (Order::exists()) {
            return; // jangan dobel kalau seeder dijalankan ulang
        }

        $buyer = User::firstOrCreate(['email' => 'pembeli@toko.test'], ['name' => 'Pembeli Demo', 'password' => 'password']);
        // Pesanan contoh memakai produk katalog utama (bukan meja altar / perlengkapan persembahan)
        $products = Product::whereNotIn('category', ['Meja Altar', 'Perlengkapan Persembahan'])->orderBy('id')->get();
        if ($products->isEmpty()) {
            return;
        }

        // [hari lalu, tahap akhir, daftar [indeks produk, jumlah]]
        $plans = [
            [9, 'diterima', [[0, 3], [1, 2]]],
            [8, 'diterima', [[0, 2], [4, 1]]],
            [6, 'diterima', [[1, 4], [2, 1]]],
            [5, 'diantar', [[0, 1], [3, 2]]],
            [3, 'transit', [[4, 2], [1, 1]]],
            [2, 'dikirim', [[0, 2]]],
            [1, 'dikemas', [[2, 1], [5, 1]]],
            [0, 'dibayar', [[3, 1]]],
            [0, 'menunggu', [[1, 1], [0, 1]]],
        ];
        $couriers = array_keys(Order::COURIERS);

        foreach ($plans as $n => [$daysAgo, $stage, $lines]) {
            $created = now()->subDays($daysAgo)->setTime(9 + $n, 15)->min(now()->subMinutes(30));
            $items = collect($lines)
                ->map(fn (array $line): ?array => ($p = $products->get($line[0] % $products->count())) ? [$p, $line[1]] : null)
                ->filter()->unique(fn (array $line): int => $line[0]->id);

            $order = new Order([
                'reference' => 'CS-'.strtoupper(Str::random(10)),
                'checkout_token' => (string) Str::uuid(),
                'customer_name' => 'Pembeli Demo',
                'phone' => '0812345678'.str_pad((string) $n, 2, '0', STR_PAD_LEFT),
                'address' => "Jl. Pancoran Raya No. {$n}, Glodok, Jakarta Barat",
                'total' => $items->sum(fn (array $line): int => $line[0]->price * $line[1]),
                'user_id' => $buyer->id,
            ]);
            $order->created_at = $created;
            $order->updated_at = $created;
            $order->save();
            foreach ($items as [$product, $qty]) {
                $order->items()->create(['product_id' => $product->id, 'product_name' => $product->name, 'unit_price' => $product->price, 'quantity' => $qty, 'subtotal' => $product->price * $qty]);
            }

            if ($stage === 'menunggu') {
                continue; // belum dibayar, untuk demo halaman bayar QR
            }
            $order->forceFill(['paid_at' => $created->copy()->addMinutes(20)])->save();
            if ($stage === 'dibayar') {
                continue; // sudah dibayar, menunggu admin memproses
            }

            $order->forceFill(['status' => 'diproses'])->save();
            $lifecycle->afterStatusChange($order, 'baru', 'diproses'); // catatan "Sedang Dikemas"
            if ($stage !== 'dikemas') {
                $lifecycle->ship($order->refresh(), $couriers[$n % count($couriers)]);
                $steps = ['dikirim' => 0, 'transit' => 1, 'diantar' => 3, 'diterima' => 4][$stage];
                for ($i = 0; $i < $steps; $i++) {
                    $lifecycle->advance($order->refresh());
                }
            }

            // Geser waktu catatan agar terlihat realistis (berjarak beberapa jam dari pesanan dibayar)
            $offset = 0;
            foreach ($order->shipmentEvents()->get() as $event) {
                $offset += $event->stage === 'dikemas' ? 1 : random_int(4, 10);
                $event->update(['happened_at' => $created->copy()->addMinutes(20)->addHours($offset)->min(now())]);
            }
            $order->refresh();
            $order->forceFill([
                'shipped_at' => $order->shipped_at ? $order->shipmentEvents()->where('stage', 'dikirim')->value('happened_at') : null,
                'delivered_at' => $order->delivered_at ? $order->shipmentEvents()->where('stage', 'diterima')->value('happened_at') : null,
            ])->save();
        }
    }
}
