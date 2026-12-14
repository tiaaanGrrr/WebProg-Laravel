<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/** Kosongkan semua pesanan dari dashboard admin (untuk demo). */
class AdminOrderResetTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_empty_orders_and_stock_is_returned_for_non_cancelled_orders(): void
    {
        $hio = Product::factory()->create(['stock' => 5]);
        $lilin = Product::factory()->create(['stock' => 2]);
        $customer = User::factory()->create();

        $done = Order::factory()->create(['status' => 'selesai', 'user_id' => $customer->id]);
        $cancelled = Order::factory()->create(['status' => 'dibatalkan']);
        $new = Order::factory()->create(['status' => 'baru']);
        OrderItem::factory()->for($done)->create(['product_id' => $hio->id, 'product_name' => $hio->name, 'quantity' => 3]);
        OrderItem::factory()->for($new)->create(['product_id' => $hio->id, 'product_name' => $hio->name, 'quantity' => 1]);
        OrderItem::factory()->for($new)->create(['product_id' => $lilin->id, 'product_name' => $lilin->name, 'quantity' => 4]);
        OrderItem::factory()->for($cancelled)->create(['product_id' => $lilin->id, 'product_name' => $lilin->name, 'quantity' => 9]); // stok sudah kembali saat batal
        $done->addShipmentEvent('dikirim');

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Kosongkan Semua Pesanan')->assertSee('3 pesanan');

        $this->post(route('admin.orders.reset'), ['confirmation' => 'KOSONGKAN'])
            ->assertRedirect(route('admin.dashboard'))->assertSessionHas('status', '3 pesanan dihapus. Stok 8 barang dikembalikan ke produk.');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('shipment_events', 0);
        $this->assertSame(9, $hio->refresh()->stock);   // 5 + 3 + 1
        $this->assertSame(6, $lilin->refresh()->stock); // 2 + 4 (pesanan batal tidak dihitung)
        $this->assertDatabaseHas('users', ['id' => $customer->id]);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('3 pesanan dihapus')->assertSee('Belum ada pesanan');
    }

    public function test_wrong_confirmation_or_non_admin_cannot_empty_orders(): void
    {
        Order::factory()->create();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->post(route('admin.orders.reset'), ['confirmation' => 'kosongkan'])->assertSessionHasErrors('confirmation');
        $this->post(route('admin.orders.reset'), [])->assertSessionHasErrors('confirmation');
        $this->assertDatabaseCount('orders', 1);

        auth()->logout();
        $this->post(route('admin.orders.reset'), ['confirmation' => 'KOSONGKAN'])->assertRedirect();
        $this->actingAs(User::factory()->create(), 'customer')->post(route('admin.orders.reset'), ['confirmation' => 'KOSONGKAN']);
        $this->assertDatabaseCount('orders', 1);
    }
}
