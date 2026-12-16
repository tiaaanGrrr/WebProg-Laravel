<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): View
    {
        return view('home', [
            'products' => $this->bestSellers(4),
            'bundles' => Product::where('category', 'Paket')->where('stock', '>', 0)->withRating()->oldest('id')->limit(2)->get(),
        ]);
    }

    /**
     * Produk terlaris untuk beranda.
     * Urutan: paling banyak terjual → paling banyak diulas → rating tertinggi → produk lama.
     * Produk yang belum terjual diambil dari kategori berbeda-beda, supaya beranda
     * tidak penuh satu jenis saja (mis. semua hio).
     */
    private function bestSellers(int $limit): Collection
    {
        $products = Product::where('category', '!=', 'Paket')->where('stock', '>', 0)
            ->withSoldCount()->withRating()->get()
            ->sortBy([
                fn (Product $a, Product $b): int => (int) $b->sold_count <=> (int) $a->sold_count,
                fn (Product $a, Product $b): int => $b->ratingCount() <=> $a->ratingCount(),
                fn (Product $a, Product $b): int => ($b->ratingAverage() ?? 0) <=> ($a->ratingAverage() ?? 0),
                fn (Product $a, Product $b): int => $a->id <=> $b->id,
            ])->values();

        $picked = $products->filter(fn (Product $p): bool => (int) $p->sold_count > 0)->take($limit)->values();
        $categories = $picked->pluck('category')->all();

        foreach ($products as $product) {
            if ($picked->count() >= $limit) {
                break;
            }
            if ((int) $product->sold_count === 0 && ! in_array($product->category, $categories, true)) {
                $picked->push($product);
                $categories[] = $product->category;
            }
        }
        // Kalau kategorinya kurang dari 4, lengkapi dengan produk sisanya
        foreach ($products as $product) {
            if ($picked->count() >= $limit) {
                break;
            }
            if (! $picked->contains('id', $product->id)) {
                $picked->push($product);
            }
        }

        return $picked;
    }
}
