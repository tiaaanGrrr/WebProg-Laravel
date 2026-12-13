<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/** Pelacakan pengiriman (simulasi) dan produk terlaris. */
class TrackingTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function paidOrder(array $attributes = []): Order
    {
        $customer = User::factory()->create();

        return Order::factory()->create(['user_id' => $customer->id, 'total' => 250000, 'address' => "Jl. Mawar 1\nBandung", 'paid_at' => now(), ...$attributes]);
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_unpaid_or_unprocessed_order_cannot_be_shipped(): void
    {
        $unpaid = $this->paidOrder(['paid_at' => null]);
        $paid = $this->paidOrder();
        $this->actingAs($this->admin());

        $this->patch(route('admin.orders.update', $unpaid), ['status' => 'diproses', 'current_status' => 'baru']);
        $this->post(route('admin.orders.ship', $unpaid), ['courier' => 'jne'])->assertSessionHasErrors('courier');
        $this->post(route('admin.orders.ship', $paid), ['courier' => 'jne'])->assertSessionHasErrors('courier'); // masih "baru"
        $this->get(route('admin.orders.show', $paid))->assertOk()->assertSee('Ubah status ke');
        $this->assertNull($unpaid->refresh()->tracking_number);
        $this->assertSame('dibuat', $unpaid->currentStage());
    }

    public function test_admin_ships_and_simulates_tracking_until_delivered(): void
    {
        $order = $this->paidOrder();
        $this->actingAs($this->admin());

        $this->patch(route('admin.orders.update', $order), ['status' => 'diproses', 'current_status' => 'baru']);
        $this->assertSame('dikemas', $order->refresh()->currentStage());
        $this->assertDatabaseHas('shipment_events', ['order_id' => $order->id, 'stage' => 'dikemas']);

        $this->post(route('admin.orders.ship', $order), ['courier' => 'jne'])->assertRedirect(route('admin.orders.show', $order));
        $order->refresh();
        $this->assertStringStartsWith('CGK', $order->tracking_number);
        $this->assertSame([], $order->nextStatuses());
        $this->patch(route('admin.orders.update', $order), ['status' => 'dibatalkan', 'current_status' => 'diproses'])->assertSessionHasErrors('status');

        foreach (['transit', 'transit', 'diantar', 'diterima'] as $expected) {
            $this->post(route('admin.orders.advance', $order))->assertRedirect();
            $this->assertSame($expected, $order->refresh()->currentStage());
        }
        $this->assertSame('selesai', $order->status);
        $this->assertNotNull($order->delivered_at);
        $this->post(route('admin.orders.advance', $order))->assertSessionHasErrors('stage');

        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee('Paket diterima')->assertSee($order->tracking_number)->assertSee('Ringkasan Pesanan');
        $this->actingAs($order->user, 'customer')->get(route('orders.show', $order->reference))->assertOk()
            ->assertSee('Pesanan Diterima')->assertSee('Pembayaran Diterima')->assertSee($order->tracking_number);
    }

    public function test_admin_can_add_manual_tracking_update(): void
    {
        $order = $this->paidOrder(['status' => 'diproses']);
        $this->actingAs($this->admin());
        $this->post(route('admin.orders.ship', $order), ['courier' => 'jnt', 'tracking_number' => 'jp1234567890']);
        $this->assertSame('JP1234567890', $order->refresh()->tracking_number);

        $this->post(route('admin.orders.track', $order), ['stage' => 'dikemas'])->assertSessionHasErrors('stage');
        $this->post(route('admin.orders.track', $order), ['stage' => 'transit', 'location' => 'Hub Cirebon', 'description' => 'Transit di Cirebon'])->assertRedirect();
        $this->assertDatabaseHas('shipment_events', ['order_id' => $order->id, 'stage' => 'transit', 'location' => 'Hub Cirebon']);
    }

    public function test_public_tracking_page_hides_personal_data(): void
    {
        $order = $this->paidOrder(['customer_name' => 'Rahasia Sekali', 'status' => 'diproses']);
        $this->actingAs($this->admin())->post(route('admin.orders.ship', $order), ['courier' => 'sicepat']);
        $resi = $order->refresh()->tracking_number;
        auth()->logout();

        $this->get(route('tracking.show'))->assertOk()->assertSee('Nomor resi');
        $this->get(route('tracking.show', ['resi' => strtolower($resi)]))->assertOk()->assertSee($resi)->assertSee('Diserahkan ke Kurir')
            ->assertDontSee('Rahasia Sekali')->assertDontSee('Jl. Mawar')->assertDontSee($order->reference);
        $this->get(route('tracking.show', ['resi' => 'TIDAKADA123']))->assertOk()->assertSee('Resi Tidak Ditemukan');
    }

    public function test_best_sellers_rank_by_units_sold_and_ignore_cancelled_orders(): void
    {
        $quiet = Product::factory()->create(['name' => 'Produk Sepi', 'category' => 'Hio']);
        $popular = Product::factory()->create(['name' => 'Produk Laris', 'category' => 'Lilin']);
        $cancelledHit = Product::factory()->create(['name' => 'Produk Batal', 'category' => 'Hio']);

        $done = Order::factory()->create(['status' => 'selesai']);
        $cancelled = Order::factory()->create(['status' => 'dibatalkan']);
        OrderItem::factory()->for($done)->create(['product_id' => $popular->id, 'product_name' => $popular->name, 'quantity' => 7]);
        OrderItem::factory()->for($done)->create(['product_id' => $quiet->id, 'product_name' => $quiet->name, 'quantity' => 1]);
        OrderItem::factory()->for($cancelled)->create(['product_id' => $cancelledHit->id, 'product_name' => $cancelledHit->name, 'quantity' => 50]);

        $this->assertSame(['Produk Laris', 'Produk Sepi', 'Produk Batal'], Product::bestSelling()->pluck('name')->all());
        $this->get('/')->assertOk()->assertSeeInOrder(['Produk Laris', 'Produk Sepi'])->assertSee('Terlaris #1')->assertSee('7 terjual');
        $this->get('/products')->assertOk()->assertSee('value="terlaris"', false)->assertSee('data-product-sold="7"', false);
        $this->get(route('products.show', $popular))->assertOk()->assertSee('7 terjual');
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Produk Terlaris')->assertSee('7 terjual');
    }
}
