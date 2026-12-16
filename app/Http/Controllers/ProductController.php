<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        // Ambil produk yang stoknya > 0, urutkan dari yang terbaru
        $products = Product::where('stock', '>', 0)
            ->withSoldCount()
            ->withRating()
            ->latest()
            ->get();
        // 3 produk dengan penjualan tertinggi mendapat badge "Terlaris #1-3"
        $ranks = $products->filter(fn (Product $p): bool => (int) $p->sold_count > 0)
            ->sortByDesc('sold_count')->take(3)->values()
            ->mapWithKeys(fn (Product $p, int $i): array => [$p->id => $i + 1]);

        // Kirim data ke view resources/views/products/index.blade.php
        return view('products.index', compact('products', 'ranks'));
    }

    public function show(Product $product): View
    {
        $product->loadSum(['orderItems as sold_count' => fn ($items) => $items->whereHas('order', fn ($order) => $order->where('status', '!=', 'dibatalkan'))], 'quantity')
            ->loadAvg('reviews', 'rating')->loadCount('reviews');

        return view('products.show', [
            'product' => $product,
            // Jumlah ulasan per bintang (5 → 1) untuk grafik ringkasan
            'ratingBreakdown' => $this->ratingBreakdown($product),
            'reviews' => $product->reviews()->with('user:id,name')->latest('id')->limit(20)->get(),
            'relatedProducts' => Product::where('category', $product->category)
                ->whereKeyNot($product->id)->where('stock', '>', 0)->withRating()->latest('id')->limit(4)->get(),
        ]);
    }

    /** Jumlah ulasan per bintang, urut 5 → 1 (bintang tanpa ulasan bernilai 0). */
    private function ratingBreakdown(Product $product): array
    {
        $counts = $product->reviews()->selectRaw('rating, COUNT(*) as total')->groupBy('rating')->pluck('total', 'rating');
        $breakdown = [];
        foreach ([5, 4, 3, 2, 1] as $star) {
            $breakdown[$star] = (int) ($counts[$star] ?? 0);
        }

        return $breakdown;
    }
}
