<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OrderStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_double_click_moves_the_order_one_step_only(): void
    {
        $order = Order::factory()->weighed()->create();

        $this->post(route('admin.orders.advance', $order), ['from' => 'proccessing'])->assertSessionHasNoErrors();
        $this->post(route('admin.orders.advance', $order), ['from' => 'proccessing'])->assertSessionHasErrors('status');

        $this->assertSame('ready', $order->fresh()->status);
        $this->assertSame(1, $order->order_status_histories()->count());
    }

    public function test_waiting_orders_only_move_on_by_being_weighed(): void
    {
        $order = Order::factory()->create();

        $this->post(route('admin.orders.advance', $order), ['from' => 'pending'])->assertSessionHasErrors('status');
        $this->assertSame('pending', $order->fresh()->status);
    }

    /** @return list<array{string}> */
    public static function weighedStatuses(): array
    {
        return [['proccessing'], ['ready'], ['completed']];
    }

    #[DataProvider('weighedStatuses')]
    public function test_an_order_without_a_bill_can_not_be_corrected_forward(string $status): void
    {
        $order = Order::factory()->create();

        $this->patch(route('admin.orders.updateStatus', $order), ['status' => $status])->assertSessionHasErrors('status');
        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_a_paid_order_can_not_return_to_the_scale(): void
    {
        $order = Order::factory()->weighed()->create(['payment_status' => 'paid']);

        $this->patch(route('admin.orders.updateStatus', $order), ['status' => 'pending'])->assertSessionHasErrors('status');
        $this->assertEquals(25000, $order->fresh()->total_price);
    }

    public function test_list_finds_orders_by_number_or_name_and_keeps_the_filter(): void
    {
        $rani = User::factory()->create(['name' => 'Rani Contoh']);
        $order = Order::factory()->for($rani)->weighed()->create(['order_numbers' => 'LB-261229-A7K2']);
        $other = Order::factory()->create(['order_numbers' => 'LB-261229-ZZZZ']);

        foreach (['rani', 'a7k2'] as $query) {
            $this->get("/admin/orders?q={$query}")->assertSee($order->order_numbers)->assertDontSee($other->order_numbers);
        }

        $this->get('/admin/orders?status=pending')->assertSee($other->order_numbers)->assertDontSee($order->order_numbers);

        Order::factory()->count(16)->for($rani)->create();
        $this->get('/admin/orders?q=rani')->assertSee('q=rani&amp;page=2', false);
    }

    public function test_list_offers_the_next_step_without_accidental_changes(): void
    {
        Order::factory()->weighed()->create();

        $this->get('/admin/orders')->assertSee('Tandai siap diantar')->assertDontSee('onchange', false);
    }

    public function test_detail_opens_for_old_and_new_orders(): void
    {
        $old = Order::factory()->create(['note' => 'Layanan: Cuci kering']);
        $new = Order::factory()->weighed()->create(['product_id' => Product::factory()->create()->id, 'pickup_address' => 'Jl. Pelita No. 5']);

        $this->get(route('admin.orders.show', $old))->assertOk()->assertSee('Layanan: Cuci kering');
        $this->get(route('admin.orders.show', $new))->assertOk()->assertSee('Jl. Pelita No. 5');
        $this->actingAs($new->user)->get(route('admin.orders.show', $new))->assertForbidden();
    }
}
