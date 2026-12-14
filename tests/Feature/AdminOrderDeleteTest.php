<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/** Hapus satu pesanan dari daftar Pesanan Masuk. */
class AdminOrderDeleteTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_deletes_one_order_and_its_stock_returns(): void
    {
        $hio = Product::factory()->create(['stock' => 5]);
        $order = Order::factory()->create(['status' => 'baru']);
        $other = Order::factory()->create();
        OrderItem::factory()->for($order)->create(['product_id' => $hio->id, 'product_name' => $hio->name, 'quantity' => 3]);
        $order->addShipmentEvent('dikemas');

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('admin.orders.index'))->assertOk()->assertSee(route('admin.orders.destroy', $order))->assertSee('Hapus pesanan '.$order->reference);
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee(route('admin.orders.destroy', $order));

        $this->from(route('admin.orders.index', ['status' => 'baru']))->delete(route('admin.orders.destroy', $order))
            ->assertRedirect(route('admin.orders.index', ['status' => 'baru']))
            ->assertSessionHas('status', "Pesanan {$order->reference} dihapus. Stok 3 barang dikembalikan.");

        $this->assertModelMissing($order);
        $this->assertModelExists($other);
        $this->assertDatabaseMissing('order_items', ['order_id' => $order->id]);
        $this->assertDatabaseMissing('shipment_events', ['order_id' => $order->id]);
        $this->assertSame(8, $hio->refresh()->stock);
    }

    public function test_cancelled_order_does_not_return_stock_twice_and_detail_page_redirects_to_list(): void
    {
        $lilin = Product::factory()->create(['stock' => 4]);
        $order = Order::factory()->create(['status' => 'dibatalkan']);
        OrderItem::factory()->for($order)->create(['product_id' => $lilin->id, 'product_name' => $lilin->name, 'quantity' => 2]);

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->from(route('admin.orders.show', $order))->delete(route('admin.orders.destroy', $order))
            ->assertRedirect(route('admin.orders.index'))->assertSessionHas('status', "Pesanan {$order->reference} dihapus.");
        $this->assertSame(4, $lilin->refresh()->stock);
    }

    public function test_guests_and_customers_cannot_delete_orders(): void
    {
        $order = Order::factory()->create();
        $this->delete(route('admin.orders.destroy', $order))->assertRedirect();
        $this->actingAs(User::factory()->create(), 'customer')->delete(route('admin.orders.destroy', $order));
        $this->assertModelExists($order);
    }
}
