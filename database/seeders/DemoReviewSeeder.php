<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\OrderLifecycle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * DATA DEMO untuk presentasi: beberapa pesanan yang sudah selesai + rating & ulasannya,
 * supaya "Produk Terlaris" dan bagian ulasan langsung terisi.
 * Akun pembelinya akun demo (@toko.test). Semua bisa dihapus lewat admin (Pesanan Masuk / Ulasan).
 * Aman dijalankan berkali-kali: pesanan dengan nomor CS-ULS... yang sudah ada dilewati.
 * Stok produk TIDAK dikurangi.
 */
class DemoReviewSeeder extends Seeder
{
    private const BUYERS = [
        ['Lina Wijaya', 'Jl. Kemenangan III No. 12, Glodok, Jakarta Barat'],
        ['Hendra Gunawan', 'Jl. Gajah Mada No. 88, Jakarta Pusat'],
        ['Mei Ling Tan', 'Jl. Pasar Lama No. 5, Tangerang'],
        ['Budi Santoso', 'Jl. Pluit Karang Indah No. 21, Jakarta Utara'],
        ['Siska Halim', 'Jl. Kelapa Gading Boulevard No. 3, Jakarta Utara'],
        ['Anton Susanto', 'Jl. Pintu Air No. 17, Bogor'],
        ['Yohana Lim', 'Jl. Raya Serpong No. 9, Tangerang Selatan'],
        ['Rudi Hartono', 'Jl. Mangga Besar No. 40, Jakarta Barat'],
    ];

    /** [pembeli, hari lalu, [[nama produk, jumlah, bintang, ulasan], ...]] */
    private function plans(): array
    {
        return [
            [0, 21, [
                ['Hio Gaharu Wangi Lembut (Isi 300)', 3, 5, 'Wanginya lembut banget, asapnya tipis jadi nggak bikin sesak. Sudah langganan buat sembahyang pagi.'],
                ['Lilin Teratai Merah Set 6', 2, 5, 'Bentuk teratainya cantik, nyalanya stabil lebih dari 6 jam.'],
            ]],
            [1, 18, [
                ['Hiolo Kuningan Ukir Naga', 1, 5, 'Ukiran naganya detail, kuningannya berat dan kokoh. Packing aman pakai bubble wrap tebal.'],
                ['Hio Cendana Australia Premium', 2, 4, 'Wanginya enak, cuma 2-3 batang patah di perjalanan.'],
            ]],
            [2, 16, [
                ['Kertas Perak Gin Cua (Isi 100)', 4, 5, 'Kertasnya tebal, lipatannya rapi. Dipakai buat Ceng Beng kemarin, pas.'],
                ['Kertas Emas Kim Cua Tebal (Isi 100)', 3, 5, 'Emasnya mengkilap dan isinya pas 100 lembar.'],
                ['Hio Gaharu Wangi Lembut (Isi 300)', 2, 5, 'Isi 300 awet sekali, wangi gaharunya kerasa tapi nggak menyengat.'],
            ]],
            [3, 13, [
                ['Lilin Merah Naga Ukir 24 Jam', 2, 5, 'Sepasang lilin naganya megah, benar-benar tahan seharian penuh.'],
                ['Minyak Lilin Alami Ramah Lingkungan', 2, 4, 'Nyala pelita bersih, nggak berjelaga.'],
            ]],
            [4, 11, [
                ['Hio Melati Putih (Isi 200)', 2, 5, 'Wangi melatinya segar dan lembut, enak buat sembahyang sore.'],
                ['Lilin Teratai Merah Set 6', 3, 4, 'Warnanya merah cerah, cocok buat altar. Ada satu lilin yang pinggirnya agak penyok.'],
            ]],
            [5, 9, [
                ['Hio Kemenyan Arab (Isi 100)', 1, 4, 'Wanginya kuat khas klenteng, pas buat Cap Go Meh. Untuk ruangan kecil cukup satu batang.'],
                ['Hio Gaharu Wangi Lembut (Isi 300)', 2, 4, 'Bagus, pengirimannya saja telat sehari.'],
                ['Hiolo Kuningan Ukir Naga', 1, 5, 'Lebih bagus dari fotonya, mama suka sekali.'],
            ]],
            [6, 6, [
                ['Hio Cendana Australia Premium', 3, 5, 'Cendananya creamy, wanginya bertahan di ruangan sampai sore.'],
                ['Kertas Perak Gin Cua (Isi 100)', 2, 4, 'Sesuai deskripsi, harganya bersahabat.'],
            ]],
            [7, 4, [
                ['Lilin Merah Naga Ukir 24 Jam', 1, 3, 'Lilinnya bagus, tapi ukirannya kurang dalam dibanding foto.'],
                ['Minyak Lilin Alami Ramah Lingkungan', 3, 5, 'Minyaknya jernih dan nggak bau, cocok untuk pelita harian.'],
                ['Hio Gaharu Wangi Lembut (Isi 300)', 1, 5, 'Selalu beli di sini, kualitasnya konsisten.'],
            ]],
        ];
    }

    public function run(OrderLifecycle $lifecycle): void
    {
        $couriers = array_keys(Order::COURIERS);

        foreach ($this->plans() as $n => [$buyerIndex, $daysAgo, $lines]) {
            $reference = sprintf('CS-ULS%04d', $n + 1);
            if (Order::where('reference', $reference)->exists()) {
                continue;
            }
            $items = collect($lines)
                ->map(fn (array $line): ?array => ($p = Product::firstWhere('name', $line[0])) ? [$p, ...array_slice($line, 1)] : null)
                ->filter()->values();
            if ($items->count() !== count($lines)) {
                continue; // ada produk yang belum/tidak ada di katalog → lewati pesanan ini
            }

            [$name, $address] = self::BUYERS[$buyerIndex];
            $buyer = User::firstOrCreate(
                ['email' => Str::slug($name, '.').'@toko.test'],
                ['name' => $name, 'password' => Str::random(24)],
            );
            $created = now()->subDays($daysAgo)->setTime(8 + $n, 10 + $n * 5);

            $order = new Order([
                'reference' => $reference,
                'checkout_token' => (string) Str::uuid(),
                'customer_name' => $name,
                'phone' => '0813'.str_pad((string) (5512000 + $n * 731), 8, '0', STR_PAD_LEFT),
                'address' => $address,
                'total' => $items->sum(fn (array $line): int => $line[0]->price * $line[1]),
                'user_id' => $buyer->id,
            ]);
            $order->created_at = $created;
            $order->updated_at = $created;
            $order->save();
            foreach ($items as [$product, $qty]) {
                $order->items()->create(['product_id' => $product->id, 'product_name' => $product->name, 'unit_price' => $product->price, 'quantity' => $qty, 'subtotal' => $product->price * $qty]);
            }

            // Lunas → dikemas → dikirim → ... → diterima (status otomatis "selesai")
            $order->forceFill(['paid_at' => $created->copy()->addMinutes(15), 'status' => 'diproses'])->save();
            $lifecycle->afterStatusChange($order, 'baru', 'diproses');
            $lifecycle->ship($order->refresh(), $couriers[$n % count($couriers)]);
            for ($i = 0; $i < 4; $i++) {
                $lifecycle->advance($order->refresh());
            }

            // Waktu catatan pengiriman dibuat berjarak beberapa jam/hari, bukan semuanya "barusan"
            $at = $created->copy()->addMinutes(15);
            foreach ($order->shipmentEvents()->orderBy('id')->get() as $event) {
                $at = $at->copy()->addHours($event->stage === 'dikemas' ? 2 : 9);
                $event->update(['happened_at' => $at]);
            }
            $order->refresh()->forceFill([
                'shipped_at' => $order->shipmentEvents()->where('stage', 'dikirim')->value('happened_at'),
                'delivered_at' => $at,
                'updated_at' => $at,
            ])->save();

            foreach ($items as $i => [$product, $qty, $rating, $comment]) {
                $review = Review::updateOrCreate(
                    ['order_id' => $order->id, 'product_id' => $product->id],
                    ['user_id' => $buyer->id, 'rating' => $rating, 'comment' => $comment],
                );
                $review->forceFill(['created_at' => $at->copy()->addHours(3 + $i), 'updated_at' => $at->copy()->addHours(3 + $i)])->save();
            }
        }
    }
}
