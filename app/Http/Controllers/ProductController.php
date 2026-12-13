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
        return view('products.show', [
            'product' => $product->loadSum(['orderItems as sold_count' => fn ($items) => $items->whereHas('order', fn ($order) => $order->where('status', '!=', 'dibatalkan'))], 'quantity'),
            'relatedProducts' => Product::where('category', $product->category)
                ->whereKeyNot($product->id)->where('stock', '>', 0)->latest('id')->limit(4)->get(),
        ]);
    }
}
