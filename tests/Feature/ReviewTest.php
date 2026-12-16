<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/** Rating & ulasan setelah pesanan selesai. */
class ReviewTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function completedOrder(User $buyer, Product $product, string $status = 'selesai'): Order
    {
        $order = Order::factory()->for($buyer)->create(['status' => $status]);
        OrderItem::factory()->for($order)->create(['product_id' => $product->id, 'product_name' => $product->name, 'quantity' => 1]);

        return $order;
    }

    public function test_buyer_reviews_completed_order_and_rating_appears_on_product(): void
    {
        $buyer = User::factory()->create(['name' => 'Clarencia']);
        $hio = Product::factory()->create(['stock' => 5]);
        $order = $this->completedOrder($buyer, $hio);

        $this->get(route('products.show', $hio))->assertOk()->assertSee('Belum ada ulasan');

        $this->actingAs($buyer, 'customer');
        $this->get(route('orders.index'))->assertOk()->assertSee('Beri Penilaian');
        $this->get(route('orders.show', $order->reference))->assertOk()->assertSee('Beri Penilaian')->assertSee(route('reviews.store', $order->reference));

        $this->post(route('reviews.store', $order->reference), ['reviews' => [$hio->id => ['rating' => 4, 'comment' => 'Wanginya lembut']]])
            ->assertRedirect(route('orders.show', $order->reference).'#penilaian')->assertSessionHas('status');
        $this->assertDatabaseHas('reviews', ['order_id' => $order->id, 'product_id' => $hio->id, 'user_id' => $buyer->id, 'rating' => 4]);

        // Mengubah penilaian tidak membuat ulasan ganda
        $this->post(route('reviews.store', $order->reference), ['reviews' => [$hio->id => ['rating' => 5, 'comment' => 'Asapnya halus, wangi tahan lama']]]);
        $this->assertSame(1, Review::count());
        $this->assertSame(5, Review::first()->rating);
        $this->get(route('orders.index'))->assertSee('Sudah dinilai');

        $this->get(route('products.show', $hio))->assertOk()
            ->assertSee('Asapnya halus, wangi tahan lama')->assertSee('Pembelian terverifikasi')
            ->assertSee('5,0')->assertSee('C*******a'); // nama pembeli disamarkan
        $this->get(route('products.index'))->assertOk()->assertSee('Rating 5,0 dari 5, 1 ulasan', false);
    }

    public function test_reviews_only_for_owned_completed_orders_and_products_in_them(): void
    {
        $buyer = User::factory()->create();
        $hio = Product::factory()->create();
        $lilin = Product::factory()->create();
        $processing = $this->completedOrder($buyer, $hio, 'diproses');
        $done = $this->completedOrder($buyer, $hio);
        $others = $this->completedOrder(User::factory()->create(), $hio);

        $this->actingAs($buyer, 'customer');
        $this->get(route('orders.show', $processing->reference))->assertOk()->assertDontSee('Beri Penilaian');
        $this->post(route('reviews.store', $processing->reference), ['reviews' => [$hio->id => ['rating' => 5]]])->assertSessionHasErrors('reviews');
        $this->post(route('reviews.store', $others->reference), ['reviews' => [$hio->id => ['rating' => 5]]])->assertNotFound();
        $this->post(route('reviews.store', $done->reference), ['reviews' => [$lilin->id => ['rating' => 5]]])->assertSessionHasErrors('reviews');
        $this->post(route('reviews.store', $done->reference), ['reviews' => [$hio->id => ['rating' => 9]]])->assertSessionHasErrors('reviews.'.$hio->id.'.rating');
        $this->assertSame(0, Review::count());
    }

    public function test_buyer_confirms_received_package_then_can_review(): void
    {
        $buyer = User::factory()->create();
        $hio = Product::factory()->create();
        $order = $this->completedOrder($buyer, $hio, 'diproses');
        $order->forceFill(['paid_at' => now(), 'courier' => array_key_first(Order::COURIERS), 'tracking_number' => 'RESI123', 'shipped_at' => now()])->save();
        $order->addShipmentEvent('dikirim');

        $this->actingAs($buyer, 'customer');
        $this->get(route('orders.show', $order->reference))->assertOk()->assertSee('PESANAN DITERIMA')->assertDontSee('Beri Penilaian');
        $this->post(route('orders.complete', $order->reference))
            ->assertRedirect(route('orders.show', $order->reference).'#penilaian');
        $order->refresh();
        $this->assertSame('selesai', $order->status);
        $this->assertNotNull($order->delivered_at);
        $this->assertSame('diterima', $order->currentStage());
        $this->get(route('orders.show', $order->reference))->assertOk()->assertSee('Beri Penilaian')->assertDontSee('PESANAN DITERIMA');

        // Tidak bisa dikonfirmasi dua kali, dan tidak bisa untuk pesanan orang lain
        $this->post(route('orders.complete', $order->reference))->assertSessionHasErrors('stage');
        $others = $this->completedOrder(User::factory()->create(), $hio, 'diproses');
        $this->post(route('orders.complete', $others->reference))->assertNotFound();
    }

    public function test_home_best_sellers_prefer_reviewed_products_and_mix_categories(): void
    {
        $buyer = User::factory()->create();
        $lilin = Product::factory()->create(['name' => 'Lilin Lama', 'category' => 'Lilin Sembahyang']);
        $kertas = Product::factory()->create(['name' => 'Kertas Lama', 'category' => 'Kertas Sembahyang']);
        foreach (['Hio Baru A', 'Hio Baru B', 'Hio Baru C', 'Hio Baru D'] as $name) {
            Product::factory()->create(['name' => $name, 'category' => 'Hio & Incense']);
        }
        $reviewed = Product::factory()->create(['name' => 'Minyak Diulas', 'category' => 'Minyak Sembahyang']);
        $order = $this->completedOrder($buyer, $reviewed, 'dibatalkan'); // belum ada penjualan yang dihitung
        Review::create(['order_id' => $order->id, 'product_id' => $reviewed->id, 'user_id' => $buyer->id, 'rating' => 5]);

        $html = $this->get(route('home'))->assertOk()->assertSeeInOrder(['Minyak Diulas', 'Lilin Lama', 'Kertas Lama', 'Hio Baru A'])->getContent();
        $this->assertStringNotContainsString('Hio Baru B', $html);
    }

    public function test_guests_cannot_review(): void
    {
        $order = $this->completedOrder(User::factory()->create(), $hio = Product::factory()->create());
        $this->post(route('reviews.store', $order->reference), ['reviews' => [$hio->id => ['rating' => 5]]])->assertRedirect(route('customer.login'));
        $this->assertSame(0, Review::count());
    }

    public function test_admin_lists_filters_and_deletes_reviews(): void
    {
        $buyer = User::factory()->create();
        $hio = Product::factory()->create();
        $order = $this->completedOrder($buyer, $hio);
        $good = Review::create(['order_id' => $order->id, 'product_id' => $hio->id, 'user_id' => $buyer->id, 'rating' => 5, 'comment' => 'Mantap sekali']);

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('admin.reviews.index'))->assertOk()->assertSee('Mantap sekali')->assertSee('Ulasan');
        $this->get(route('admin.reviews.index', ['bintang' => 1]))->assertOk()->assertDontSee('Mantap sekali');
        $this->delete(route('admin.reviews.destroy', $good))->assertRedirect()->assertSessionHas('status', 'Ulasan dihapus.');
        $this->assertModelMissing($good);
    }
}
