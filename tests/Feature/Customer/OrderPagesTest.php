<?php

namespace Tests\Feature\Customer;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create();
        $this->actingAs($this->customer);
    }

    public function test_active_and_past_orders_are_separated(): void
    {
        $active = $this->order();
        $done = $this->order(['status' => 'completed']);
        $canceled = $this->order(['status' => 'canceled']);

        $this->get('/customer/orders')->assertSee($active->order_numbers)->assertDontSee($done->order_numbers);
        $this->get('/customer/orders?tab=riwayat')
            ->assertSee([$done->order_numbers, $canceled->order_numbers])
            ->assertDontSee($active->order_numbers);
    }

    public function test_pagination_keeps_the_selected_tab(): void
    {
        Order::factory()->count(11)->for($this->customer)->create(['status' => 'completed']);

        $this->get('/customer/orders?tab=riwayat')->assertSee('tab=riwayat&amp;page=2', false);
    }

    public function test_next_step_changes_after_the_proof_is_sent(): void
    {
        $waiting = $this->order();
        $order = $this->order(['status' => 'proccessing', 'total_price' => 25000]);
        $this->assertNull($waiting->nextCustomerAction());
        $this->assertSame('pay', $order->nextCustomerAction());

        $order->payments()->create(['amount' => 25000, 'method' => 'transfer', 'proof' => 'a.jpg']);
        $this->assertSame('proof_in_review', $order->fresh()->nextCustomerAction());

        $order->update(['payment_status' => 'paid']);
        $this->assertNull($order->fresh()->nextCustomerAction());
    }

    public function test_example_bank_account_can_not_be_mistaken_for_a_real_one(): void
    {
        $order = $this->order(['status' => 'proccessing', 'total_price' => 25000]);

        $this->get(route('customer.orders.show', $order))->assertSee('Rekening contoh, jangan transfer');

        config(['laundry.is_placeholder' => false]);
        $this->get(route('customer.orders.show', $order))->assertSee('Salin nomor')->assertDontSee('Rekening contoh, jangan transfer');
    }

    public function test_orders_from_before_the_redesign_still_open(): void
    {
        $order = $this->order(['note' => "Layanan: Cuci kering\nAlamat jemput: Kos"]);

        $this->get(route('customer.orders.show', $order))->assertOk()->assertSee('Layanan: Cuci kering');
    }

    public function test_only_waiting_orders_offer_cancellation(): void
    {
        $this->get(route('customer.orders.show', $this->order()))->assertSee('Batalkan pesanan');
        $this->get(route('customer.orders.show', $this->order(['status' => 'ready', 'total_price' => 25000])))->assertDontSee('Batalkan pesanan');
    }

    public function test_orders_of_others_are_forbidden(): void
    {
        $this->get(route('customer.orders.show', Order::factory()->create()))->assertForbidden();
    }

    /** @param array<string, mixed> $attributes */
    private function order(array $attributes = []): Order
    {
        return Order::factory()->for($this->customer)->create($attributes);
    }
}
