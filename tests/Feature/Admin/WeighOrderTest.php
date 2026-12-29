<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeighOrderTest extends TestCase
{
    use RefreshDatabase;

    private Order $order;

    private Product $kilo;

    private Product $piece;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kilo = Product::factory()->create();
        $this->piece = Product::factory()->satuan()->create();
        $this->order = Order::factory()->create(['product_id' => $this->kilo->id]);
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_kilo_and_pieces_are_charged_together(): void
    {
        $this->weigh([[$this->kilo, '8'], [$this->piece, '1']])->assertSessionHasNoErrors();

        $order = $this->order->fresh();
        $this->assertEquals(65000, $order->total_price);
        $this->assertSame('proccessing', $order->status);
        $this->assertSame(2, $order->orderDetails()->count());
        $this->assertSame(['proccessing'], $order->order_status_histories()->pluck('status')->all());
    }

    public function test_decimal_comma_is_accepted(): void
    {
        $this->weigh([[$this->kilo, '7,5']])->assertSessionHasNoErrors();

        $this->assertEquals(27500, $this->order->fresh()->total_price);
    }

    public function test_second_click_does_not_charge_twice(): void
    {
        $this->weigh([[$this->kilo, '7']]);
        $this->weigh([[$this->kilo, '7']])->assertSessionHasErrors('lines');

        $this->assertEquals(25000, $this->order->fresh()->total_price);
        $this->assertSame(1, $this->order->orderDetails()->count());
    }

    public function test_weighing_again_after_a_correction_replaces_the_old_lines(): void
    {
        $this->weigh([[$this->kilo, '7'], [$this->piece, '2']]);
        $this->patch(route('admin.orders.updateStatus', $this->order), ['status' => 'pending'])->assertSessionHasNoErrors();
        $this->assertEquals(0, $this->order->fresh()->total_price);

        $this->weigh([[$this->kilo, '10']]);
        $this->assertEquals(40000, $this->order->fresh()->total_price);
        $this->assertSame(1, $this->order->orderDetails()->count());
    }

    public function test_impossible_lines_are_refused(): void
    {
        $this->weigh([])->assertSessionHasErrors('lines');
        $this->weigh([[$this->kilo, '3'], [$this->kilo, '4']])->assertSessionHasErrors('lines');
        $this->weigh([[$this->kilo, '3'], [$this->piece, '1,5']])->assertSessionHasErrors('lines.1.quantity');
        $this->weigh([[$this->kilo, 'banyak']])->assertSessionHasErrors('lines.0.quantity');

        $this->assertSame('pending', $this->order->fresh()->status);
    }

    public function test_customers_can_not_weigh(): void
    {
        $this->actingAs($this->order->user);

        $this->weigh([[$this->kilo, '1']])->assertForbidden();
    }

    public function test_panel_starts_with_what_the_customer_ordered(): void
    {
        $this->order->update(['estimated_quantity' => 8.5, 'pickup_label' => 'Rumah', 'pickup_address' => 'Jl. Pelita No. 5']);

        $this->get('/admin/orders/incoming')
            ->assertSee(['Jl. Pelita No. 5', $this->order->user->name, 'Tambah satuan'])
            ->assertViewHas('orders', fn ($orders) => $orders->first()->product->is($this->kilo));
    }

    /** @param list<array{Product, string}> $lines */
    private function weigh(array $lines)
    {
        return $this->post(route('admin.orders.process', $this->order), [
            'lines' => array_map(fn (array $line) => ['product_id' => $line[0]->id, 'quantity' => $line[1]], $lines),
        ]);
    }
}
