<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\CustomPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Paket Custom: pembeli menyusun paket sembahyang sendiri.
 * Total & diskon tampil langsung di browser, tetapi dihitung ulang di server saat checkout.
 */
class CustomPackageController extends Controller
{
    public function index(Request $request): View
    {
        return view('custom-package.index', [
            'groups' => $this->groupedProducts(),
            'prefill' => $this->parsePrefill((string) $request->query('isi', '')),
            'config' => CustomPackage::clientConfig(),
        ]);
    }

    /** Beli sebagai paket: simpan ke sesi checkout dengan penanda paket, lalu lanjut ke halaman checkout biasa. */
    public function checkout(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:'.config('toko.paket_custom.maks_item')],
            'items.*.product_id' => ['required', 'integer', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ], ['items.required' => 'Pilih minimal satu produk untuk paket.']);

        $products = Product::whereIn('id', array_column($data['items'], 'product_id'))
            ->whereIn('category', CustomPackage::categories())->get()->keyBy('id');
        $lines = collect($data['items'])->map(function (array $item) use ($products): array {
            $product = $products->get($item['product_id']);
            if (! $product) {
                throw ValidationException::withMessages(['items' => 'Ada produk yang tidak bisa dimasukkan ke paket custom.']);
            }
            if ($product->stock < $item['quantity']) {
                throw ValidationException::withMessages(['items' => 'Stok '.$product->name.' tidak mencukupi.']);
            }

            return ['product' => $product, 'quantity' => (int) $item['quantity']];
        });

        $summary = CustomPackage::summarize($lines);
        if ($summary['percent'] === 0) {
            $min = array_key_first(CustomPackage::tiers());
            throw ValidationException::withMessages(['items' => "Pilih produk dari minimal {$min} kebutuhan berbeda untuk mendapat harga paket, atau masukkan ke keranjang dengan harga satuan."]);
        }

        $request->session()->put('checkout', [
            'token' => (string) Str::uuid(),
            'package' => true,
            'items' => $lines->map(fn (array $line): array => [
                'product_id' => $line['product']->id,
                'quantity' => $line['quantity'],
                'price' => $line['product']->price,
            ])->values()->all(),
        ]);

        return redirect()->route('checkout.create');
    }

    /** Halaman Simulasi Altar 3D. */
    public function altar(): View
    {
        $groups = $this->groupedProducts();

        return view('custom-package.altar', [
            'groups' => $groups,
            'config' => CustomPackage::clientConfig(),
        ]);
    }

    /**
     * Produk yang bisa dipilih, dikelompokkan per kebutuhan, beserta kunci tampilan 3D.
     *
     * @return Collection<string, array{need: array, products: Collection}>
     */
    private function groupedProducts(): Collection
    {
        $products = Product::whereIn('category', CustomPackage::categories())
            ->where('stock', '>', 0)->withSoldCount()->orderBy('price')->get();

        return collect(CustomPackage::needs())->map(function (array $need, string $key) use ($products): array {
            $items = $products->filter(fn (Product $p): bool => in_array($p->category, $need['kategori'], true))->values();

            return [
                'key' => $key,
                'need' => $need,
                'products' => $items,
                // Rekomendasi: produk terlaris di kebutuhan ini (kalau belum ada penjualan, yang termurah)
                'recommended' => $items->sortByDesc('sold_count')->first()?->id,
            ];
        })->filter(fn (array $group): bool => $group['products']->isNotEmpty());
    }

    /** "12:1,5:2" → [12 => 1, 5 => 2] */
    private function parsePrefill(string $value): array
    {
        $result = [];
        foreach (array_slice(explode(',', $value), 0, 30) as $pair) {
            if (preg_match('/^(\d{1,9}):(\d{1,2})$/', trim($pair), $m) && (int) $m[2] > 0) {
                $result[(int) $m[1]] = min(99, (int) $m[2]);
            }
        }

        return $result;
    }
}
