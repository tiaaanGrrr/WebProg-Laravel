<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Aturan Paket Custom: kelompok kebutuhan, diskon bertingkat, dan rekomendasi perlengkapan yang belum dipilih.
 * Dipakai di server (checkout) dan dikirim ke browser sebagai JSON supaya hitungan di layar sama persis.
 */
class CustomPackage
{
    /** @return array<string, array{label: string, kategori: string[], icon: string, wajib: bool, saran: string}> */
    public static function needs(): array
    {
        return config('toko.kebutuhan');
    }

    /** Kebutuhan (meja/hiolo/hio/...) untuk sebuah produk, atau null jika tidak masuk paket custom (mis. kategori Paket). */
    public static function needOf(Product $product): ?string
    {
        foreach (self::needs() as $key => $need) {
            if (in_array($product->category, $need['kategori'], true)) {
                return $key;
            }
        }

        return null;
    }

    /** @return string[] semua kategori produk yang bisa dipilih di paket custom */
    public static function categories(): array
    {
        return collect(self::needs())->pluck('kategori')->flatten()->all();
    }

    /** @return array<int, int> [min kebutuhan => persen], urut naik */
    public static function tiers(): array
    {
        $tiers = config('toko.paket_custom.diskon');
        ksort($tiers);

        return $tiers;
    }

    public static function discountPercent(int $needCount): int
    {
        $percent = 0;
        foreach (self::tiers() as $min => $value) {
            if ($needCount >= $min) {
                $percent = $value;
            }
        }

        return $percent;
    }

    /** Diskon dibulatkan ke bawah ke kelipatan Rp 100. */
    public static function discountAmount(int $subtotal, int $percent): int
    {
        return intdiv((int) floor($subtotal * $percent / 100), 100) * 100;
    }

    /**
     * Ringkasan paket dari baris belanja.
     *
     * @param  Collection<int, array{product: Product, quantity: int}>  $lines
     * @return array{subtotal: int, needs: string[], percent: int, discount: int, total: int}
     */
    public static function summarize(Collection $lines): array
    {
        $subtotal = (int) $lines->sum(fn (array $line): int => $line['product']->price * $line['quantity']);
        $needs = $lines->map(fn (array $line): ?string => self::needOf($line['product']))->filter()->unique()->values()->all();
        $percent = self::discountPercent(count($needs));
        $discount = self::discountAmount($subtotal, $percent);

        return ['subtotal' => $subtotal, 'needs' => $needs, 'percent' => $percent, 'discount' => $discount, 'total' => $subtotal - $discount];
    }

    /**
     * Kunci tampilan 3D untuk Simulasi Altar, ditebak dari nama produk.
     * Produk baru dari admin tetap tampil dengan model bawaan kebutuhannya.
     */
    public static function visualOf(Product $product): string
    {
        $name = Str::lower($product->name);
        $has = fn (string ...$words): bool => Str::contains($name, $words);

        return match (self::needOf($product)) {
            'meja' => $has('merah') ? 'merah' : ($has('hitam', 'minimalis') ? 'hitam' : 'jati'),
            'hiolo' => $has('keramik') ? 'keramik' : 'kuningan',
            'hio' => match (true) {
                $has('campur') => 'campur',
                $has('melati') => 'melati',
                $has('mawar') => 'mawar',
                $has('teratai') => 'teratai',
                $has('cempaka') => 'cempaka',
                $has('kayu manis') => 'kayumanis',
                $has('kemenyan') => 'kemenyan',
                $has('lavender') => 'lavender',
                $has('pandan') => 'pandan',
                $has('gaharu') => 'gaharu',
                default => 'cendana',
            },
            'lilin' => $has('teratai') ? 'teratai' : 'naga',
            'persembahan' => $has('cangkir', 'teh') ? 'cangkir' : ($has('porselen') ? 'piring-porselen' : 'piring-kuningan'),
            'kertas' => $has('emas', 'kim') ? 'emas' : 'perak',
            default => 'pelita',
        };
    }

    /** Data produk per kebutuhan untuk JavaScript. */
    public static function productPayload(iterable $groups): array
    {
        return collect($groups)->map(fn (array $group): array => [
            'key' => $group['key'],
            'label' => $group['need']['label'],
            'icon' => $group['need']['icon'],
            'wajib' => $group['need']['wajib'],
            'saran' => $group['need']['saran'],
            'multi' => $group['key'] === 'persembahan',
            'recommended' => $group['recommended'],
            'products' => $group['products']->map(fn (Product $p): array => [
                'id' => $p->id, 'name' => $p->name, 'price' => $p->price, 'stock' => min(99, $p->stock),
                'image' => $p->image_url, 'sold' => (int) $p->sold_count, 'visual' => self::visualOf($p),
            ])->values()->all(),
        ])->values()->all();
    }

    /** Data yang dikirim ke JavaScript halaman paket custom & simulasi altar. */
    public static function clientConfig(): array
    {
        return [
            'needs' => self::needs(),
            'tiers' => self::tiers(),
            'maxItems' => (int) config('toko.paket_custom.maks_item'),
        ];
    }
}
