<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): View
    {
        return view('home', [
            // Produk terlaris = paling banyak terjual dari pesanan yang tidak dibatalkan
            'products' => Product::where('category', '!=', 'Paket')->where('stock', '>', 0)->bestSelling()->withRating()->limit(4)->get(),
            'bundles' => Product::where('category', 'Paket')->where('stock', '>', 0)->withRating()->oldest('id')->limit(2)->get(),
        ]);
    }
}
