<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/** Chat pembeli ↔ admin. */
class ChatTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_buyer_and_admin_exchange_messages_with_unread_counts(): void
    {
        $buyer = User::factory()->create(['name' => 'Budi Pembeli']);
        $order = Order::factory()->for($buyer)->create();
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($buyer, 'customer');
        $this->get(route('chat.show', ['pesanan' => $order->reference]))->assertOk()
            ->assertSee('Chat dengan Admin')->assertSee('Menanyakan pesanan');

        $sent = $this->postJson(route('chat.store'), ['body' => 'Halo, kapan dikirim?', 'order' => $order->reference])
            ->assertCreated()->assertJsonPath('message.body', 'Halo, kapan dikirim?')->assertJsonPath('message.order', $order->reference)
            ->json('message.id');
        $conversation = Conversation::firstWhere('user_id', $buyer->id);
        $this->assertSame(1, $conversation->admin_unread);

        $this->actingAs($admin, 'web'); // guard admin ditulis jelas: request sebelumnya memakai guard pembeli
        $this->get(route('admin.chat.index'))->assertOk()->assertSee('Budi Pembeli')->assertSee('Halo, kapan dikirim?');
        $this->get(route('admin.chat.show', $conversation))->assertOk()->assertSee($order->reference);
        $this->assertSame(0, $conversation->refresh()->admin_unread);
        $this->postJson(route('admin.chat.store', $conversation), ['body' => 'Besok pagi dikirim ya'])->assertCreated();
        $this->assertSame(1, $conversation->refresh()->customer_unread);

        $this->actingAs($buyer, 'customer');
        $this->get(route('home'))->assertOk()->assertSee('1 pesan baru');
        $this->getJson(route('chat.messages', ['after' => $sent]))->assertOk()
            ->assertJsonCount(1, 'messages')->assertJsonPath('messages.0.sender', 'admin')->assertJsonPath('messages.0.body', 'Besok pagi dikirim ya');
        $this->assertSame(0, $conversation->refresh()->customer_unread);
    }

    public function test_messages_are_private_validated_and_escaped(): void
    {
        $buyer = User::factory()->create();
        $other = User::factory()->create();
        $othersOrder = Order::factory()->for($other)->create();

        $this->actingAs($other, 'customer')->postJson(route('chat.store'), ['body' => 'Pesan rahasia orang lain'])->assertCreated();

        $this->actingAs($buyer, 'customer');
        $this->get(route('chat.show'))->assertOk()->assertDontSee('Pesan rahasia orang lain');
        $this->getJson(route('chat.messages'))->assertOk()->assertJsonCount(0, 'messages');
        $this->postJson(route('chat.store'), ['body' => ''])->assertUnprocessable();
        $this->postJson(route('chat.store'), ['body' => str_repeat('a', 1001)])->assertUnprocessable();
        // Nomor pesanan milik orang lain tidak ikut dilampirkan
        $this->postJson(route('chat.store'), ['body' => '<script>alert(1)</script>', 'order' => $othersOrder->reference])
            ->assertCreated()->assertJsonPath('message.order', null);
        $this->get(route('chat.show'))->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_guests_and_buyers_cannot_open_admin_chat(): void
    {
        $this->get(route('chat.show'))->assertRedirect(route('customer.login'));
        $buyer = User::factory()->create();
        $conversation = Conversation::create(['user_id' => $buyer->id]);
        $this->actingAs($buyer, 'customer')->get(route('admin.chat.index'))->assertRedirect();
        $this->post(route('admin.chat.store', $conversation), ['body' => 'menyamar admin'])->assertRedirect();
        $this->assertSame(0, $conversation->messages()->count());
    }
}
