<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\CustomPackage;
use Database\Seeders\AltarProductSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/** Paket Custom (diskon dihitung di server) dan Simulasi Altar 3D. */
class CustomPackageTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function receiver(): array
    {
        return ['customer_name' => 'Budi', 'phone' => '081234567890', 'address' => 'Jl. Kenanga No. 1, Bandung'];
    }

    /** @return array<string, Product> */
    private function packageProducts(): array
    {
        return [
            'hio' => Product::factory()->create(['category' => 'Hio & Incense', 'price' => 100000, 'stock' => 10]),
            'lilin' => Product::factory()->create(['category' => 'Lilin Sembahyang', 'price' => 50000, 'stock' => 10]),
            'hiolo' => Product::factory()->create(['category' => 'Aksesoris Rupang', 'price' => 350000, 'stock' => 10]),
            'kertas' => Product::factory()->create(['category' => 'Kertas Sembahyang', 'price' => 65000, 'stock' => 10]),
            'paket' => Product::factory()->create(['category' => 'Paket', 'price' => 245000, 'stock' => 10]),
        ];
    }

    public function test_altar_products_seed_once_with_images(): void
    {
        $this->seed(AltarProductSeeder::class);
        $this->seed(AltarProductSeeder::class); // aman diulang
        $this->assertSame(3, Product::where('category', 'Meja Altar')->count());
        $this->assertSame(3, Product::where('category', 'Perlengkapan Persembahan')->count());
        foreach (Product::whereIn('category', ['Meja Altar', 'Perlengkapan Persembahan'])->get() as $product) {
            $this->assertFileExists(public_path($product->image));
        }
        $this->assertSame('merah', CustomPackage::visualOf(Product::where('name', 'Meja Altar Merah Lak Emas')->sole()));
        $this->assertSame('cangkir', CustomPackage::visualOf(Product::where('name', 'like', 'Cangkir Teh%')->sole()));
    }

    public function test_discount_tiers_and_rounding(): void
    {
        $this->assertSame([0, 0, 0, 5, 8, 12, 12], array_map(fn ($n) => CustomPackage::discountPercent($n), range(0, 6)));
        $this->assertSame(28700, CustomPackage::discountAmount(574999, 5)); // 28.749,95 → dibulatkan ke bawah per Rp 100
    }

    public function test_pages_render_with_products_and_prefill(): void
    {
        $this->seed(AltarProductSeeder::class);
        $p = $this->packageProducts();
        $this->get(route('custom-package.index', ['isi' => $p['hio']->id.':2,abc,'.$p['lilin']->id.':1']))->assertOk()
            ->assertSee('Buat Paket Custom')->assertSee($p['hio']->name)->assertSee('Meja Altar Kayu Jati Ukir')
            ->assertDontSee($p['paket']->name) // produk kategori Paket tidak bisa dirakit ulang
            ->assertSee('"prefill":{"'.$p['hio']->id.'":2,"'.$p['lilin']->id.'":1}', false);
        $this->get(route('altar.show', ['pilih' => $p['hio']->id]))->assertOk()
            ->assertSee('data-three="altar"', false)->assertSee('Altar Imlek Lengkap')->assertSee('"visual":"kuningan"', false);
        $this->get('/')->assertOk()->assertSee(route('custom-package.index'))->assertSee(route('altar.show'));
    }

    public function test_buying_as_package_applies_server_side_discount(): void
    {
        $p = $this->packageProducts();
        $this->actingAs(User::factory()->create(), 'customer');

        $this->post(route('custom-package.checkout'), ['items' => [
            ['product_id' => $p['hio']->id, 'quantity' => 2, 'price' => 1],  // harga dari browser diabaikan
            ['product_id' => $p['lilin']->id, 'quantity' => 1],
            ['product_id' => $p['hiolo']->id, 'quantity' => 1],
            ['product_id' => $p['kertas']->id, 'quantity' => 1],
        ], 'discount' => 999999])->assertRedirect(route('checkout.create'));

        // subtotal 200.000 + 50.000 + 350.000 + 65.000 = 665.000; 4 kebutuhan = 8% = 53.200
        $this->get(route('checkout.create'))->assertOk()->assertSee('Paket Custom (4 kebutuhan, hemat 8%)')->assertSee('Rp 665.000')->assertSee('−Rp 53.200', false)->assertSee('Rp 611.800');
        $token = session('checkout.token');
        $this->post(route('checkout.store'), [...$this->receiver(), 'checkout_token' => $token]);

        $order = Order::sole();
        $this->assertSame(611800, $order->total);
        $this->assertSame(53200, $order->discount);
        $this->assertSame(665000, $order->subtotal());
        $this->assertSame('Paket Custom (4 kebutuhan, hemat 8%)', $order->package_name);
        $this->assertDatabaseHas('products', ['id' => $p['hio']->id, 'stock' => 8]);
        $this->get(route('payment.show', $order->reference))->assertOk()->assertSee('Rp 611.800');
        $this->get(route('orders.show', $order->reference))->assertOk()->assertSee('−Rp 53.200', false)->assertSee('Total bayar');
    }

    public function test_package_needs_three_different_needs_and_only_package_categories(): void
    {
        $p = $this->packageProducts();
        $this->post(route('custom-package.checkout'), ['items' => [
            ['product_id' => $p['hio']->id, 'quantity' => 3], ['product_id' => $p['lilin']->id, 'quantity' => 1],
        ]])->assertSessionHasErrors('items');
        $this->post(route('custom-package.checkout'), ['items' => [
            ['product_id' => $p['hio']->id, 'quantity' => 1], ['product_id' => $p['lilin']->id, 'quantity' => 1], ['product_id' => $p['paket']->id, 'quantity' => 1],
        ]])->assertSessionHasErrors('items');
        $this->post(route('custom-package.checkout'), ['items' => [
            ['product_id' => $p['hio']->id, 'quantity' => 11], ['product_id' => $p['lilin']->id, 'quantity' => 1], ['product_id' => $p['hiolo']->id, 'quantity' => 1],
        ]])->assertSessionHasErrors('items');
        $this->assertNull(session('checkout'));
    }

    public function test_normal_cart_checkout_gets_no_package_discount(): void
    {
        $p = $this->packageProducts();
        $this->actingAs(User::factory()->create(), 'customer');
        $this->post('/checkout/preview', ['items' => collect(['hio', 'lilin', 'hiolo', 'kertas'])->map(fn ($k) => ['product_id' => $p[$k]->id, 'quantity' => 1])->all()]);
        $this->post(route('checkout.store'), [...$this->receiver(), 'checkout_token' => session('checkout.token')]);

        $order = Order::sole();
        $this->assertSame(565000, $order->total);
        $this->assertSame(0, $order->discount);
        $this->assertNull($order->package_name);
    }
}
