<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function ownedOrder(array $attributes = []): Order
    {
        $buyer = User::factory()->create();
        $this->actingAs($buyer, 'customer');

        return Order::factory()->for($buyer)->create($attributes);
    }

    private function payUrl(Order $order): string
    {
        return URL::signedRoute('payment.wallet', ['order' => $order->reference], absolute: false);
    }

    public function test_buyer_sees_qr_and_page_status_changes_after_paying_from_another_device(): void
    {
        $order = $this->ownedOrder();
        $this->get(route('payment.show', $order->reference))->assertOk()->assertSee('<svg', false)->assertSee('Rp 125.000')->assertSee($this->payUrl($order));
        $this->getJson(route('payment.status', $order->reference))->assertOk()->assertExactJson(['paid' => false, 'redirect' => null]);

        // HP yang men-scan QR tidak login sebagai pembeli.
        auth('customer')->logout();
        $this->get($this->payUrl($order))->assertOk()->assertSee('BAYAR SEKARANG')->assertDontSee($order->customer_name)->assertDontSee($order->address);
        $this->post($this->payUrl($order))->assertRedirect($this->payUrl($order));
        $this->get($this->payUrl($order))->assertOk()->assertSee('Pembayaran Berhasil')->assertDontSee('BAYAR SEKARANG');

        $this->actingAs($order->user, 'customer');
        $success = route('checkout.success', $order->reference);
        $this->getJson(route('payment.status', $order->reference))->assertOk()->assertExactJson(['paid' => true, 'redirect' => $success]);
        $this->get(route('payment.show', $order->reference))->assertRedirect($success);
        $this->get($success)->assertOk()->assertSee('Pembayaran Berhasil')->assertSee('Lunas')->assertDontSee('BAYAR SEKARANG');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'baru']);
    }

    public function test_paying_twice_keeps_the_first_payment_time(): void
    {
        $order = $this->ownedOrder();
        $this->freezeSecond();
        $this->post($this->payUrl($order));
        $paidAt = $order->refresh()->paid_at;
        $this->assertNotNull($paidAt);

        $this->travel(5)->minutes();
        $this->post($this->payUrl($order))->assertRedirect($this->payUrl($order));

        $this->assertTrue($paidAt->equalTo($order->refresh()->paid_at));
    }

    #[TestWith(['dibatalkan'])]
    #[TestWith(['selesai'])]
    public function test_closed_orders_cannot_be_paid(string $status): void
    {
        $order = $this->ownedOrder(['status' => $status]);
        $detail = route('orders.show', $order->reference);

        $this->post($this->payUrl($order));

        $this->assertNull($order->refresh()->paid_at);
        $this->get($this->payUrl($order))->assertOk()->assertSee('Tidak Bisa Dibayar')->assertDontSee('BAYAR SEKARANG');
        $this->get(route('payment.show', $order->reference))->assertRedirect($detail);
        $this->getJson(route('payment.status', $order->reference))->assertExactJson(['paid' => false, 'redirect' => $detail]);
        $this->get($detail)->assertOk()->assertDontSee('BAYAR SEKARANG');
    }

    public function test_payment_links_must_be_signed_for_that_order(): void
    {
        $order = $this->ownedOrder();
        $other = Order::factory()->create();

        $this->get('/pay/'.$order->reference)->assertForbidden();
        $this->post('/pay/'.$order->reference)->assertForbidden();
        $this->post(str_replace($other->reference, $order->reference, $this->payUrl($other)))->assertForbidden();

        $this->assertNull($order->refresh()->paid_at);
    }

    public function test_payment_page_and_status_are_private_to_the_buyer(): void
    {
        $order = Order::factory()->create();
        $this->get(route('payment.show', $order->reference))->assertRedirect('/login');
        $this->getJson(route('payment.status', $order->reference))->assertUnauthorized();

        $this->ownedOrder();
        $this->get(route('payment.show', $order->reference))->assertNotFound();
        $this->getJson(route('payment.status', $order->reference))->assertNotFound();
    }

    public function test_unpaid_orders_can_be_paid_later_from_history(): void
    {
        $order = $this->ownedOrder();

        $this->get('/orders')->assertOk()->assertSee('Belum Dibayar');
        $this->get(route('orders.show', $order->reference))->assertOk()->assertSee(route('payment.show', $order->reference));
    }
}
