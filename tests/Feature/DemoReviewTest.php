<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Database\Seeders\DemoReviewSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/** Data demo: pesanan selesai + ulasan untuk produk terlaris. */
class DemoReviewTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_demo_orders_and_reviews_are_seeded_once_without_touching_stock(): void
    {
        $this->seed(ProductSeeder::class);
        $gaharu = Product::firstWhere('name', 'Hio Gaharu Wangi Lembut (Isi 300)');
        $stock = $gaharu->stock;

        $this->seed(DemoReviewSeeder::class);
        $this->seed(DemoReviewSeeder::class); // dijalankan ulang → tidak dobel

        $orders = Order::where('reference', 'like', 'CS-ULS%')->get();
        $this->assertCount(8, $orders);
        $this->assertTrue($orders->every(fn (Order $o): bool => $o->status === 'selesai' && $o->delivered_at !== null && $o->currentStage() === 'diterima'));
        $this->assertSame(19, Review::count());
        $this->assertSame($stock, $gaharu->refresh()->stock);

        $this->get(route('home'))->assertOk()
            ->assertSeeInOrder(['Hio Gaharu Wangi Lembut (Isi 300)', 'Kertas Perak Gin Cua (Isi 100)'])
            ->assertSee('Terlaris #1');
        $this->get(route('products.show', $gaharu))->assertOk()
            ->assertSee('Selalu beli di sini, kualitasnya konsisten.')->assertSee('Pembelian terverifikasi');
    }
}
