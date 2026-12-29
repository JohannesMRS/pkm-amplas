<?php

namespace Tests\Feature\Customer;

use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateOrderTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private Address $address;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create();
        $this->address = $this->addressOf($this->customer);
    }

    public function test_order_keeps_service_and_pickup_place_even_when_the_address_is_deleted(): void
    {
        $product = Product::factory()->create();

        $this->submit(['product_id' => $product->id, 'estimated_quantity' => '8,5', 'note' => 'Titip satpam'])->assertSessionHasNoErrors();
        $this->address->delete();

        $order = Order::sole();
        $this->assertMatchesRegularExpression('/^LB-\d{6}-[A-Z0-9]{4}$/', $order->order_numbers);
        $this->assertSame($product->id, $order->product_id);
        $this->assertEquals(8.5, $order->estimated_quantity);
        $this->assertSame(['Rumah', 'Jl. Pelita No. 5'], [$order->pickup_label, $order->pickup_address]);
        $this->assertEquals(3.5952, $order->pickup_latitude);
        $this->assertSame('Titip satpam', $order->note);
    }

    public function test_estimate_is_optional_but_pieces_must_be_whole(): void
    {
        $piece = Product::factory()->satuan()->create();

        $this->submit(['product_id' => $piece->id, 'estimated_quantity' => '1,5'])->assertSessionHasErrors('estimated_quantity');
        $this->submit(['product_id' => $piece->id])->assertSessionHasNoErrors();
        $this->assertNull(Order::sole()->estimated_quantity);
    }

    public function test_invalid_choices_are_refused_and_input_is_kept(): void
    {
        $this->submit(['product_id' => Product::factory()->create(['is_active' => false])->id])->assertSessionHasErrors('product_id');
        $this->submit(['address_id' => $this->addressOf(User::factory()->create())->id])->assertSessionHasErrors('address_id');
        $this->submit(['delivery_date' => today()->toDateString(), 'note' => 'Tetap ada'])
            ->assertSessionHasErrors('delivery_date')
            ->assertSessionHasInput('note', 'Tetap ada');
        $this->assertSame(0, Order::count());
    }

    public function test_form_groups_services_and_guides_customers_without_address(): void
    {
        Product::factory()->create();
        Product::factory()->satuan()->create();

        $this->actingAs($this->customer)->get('/customer/orders/create')
            ->assertSeeInOrder(['Kiloan', 'Cuci Setrika', 'Satuan', 'Bed Cover', 'Jl. Pelita No. 5']);
        $this->actingAs(User::factory()->create())->get('/customer/orders/create')->assertSee('Tambah alamat jemput');
    }

    public function test_admin_sees_what_was_ordered_and_piece_prices_are_used(): void
    {
        $piece = Product::factory()->satuan()->create();
        $this->submit(['product_id' => $piece->id, 'estimated_quantity' => '2']);
        $order = Order::sole();

        $this->actingAs(User::factory()->admin()->create())->get('/admin/orders/incoming')->assertSee('Bed Cover')->assertSee('Jl. Pelita No. 5');
        $this->post(route('admin.orders.process', $order), ['product_id' => $piece->id, 'quantity' => '1.5'])->assertSessionHasErrors('quantity');
        $this->post(route('admin.orders.process', $order), ['product_id' => $piece->id, 'quantity' => '2'])->assertSessionHasNoErrors();
        $this->assertEquals(70000, $order->fresh()->total_price);
    }

    /** @param array<string, mixed> $data */
    private function submit(array $data)
    {
        return $this->actingAs($this->customer)->post('/customer/orders', $data + [
            'product_id' => $data['product_id'] ?? Product::factory()->create()->id,
            'address_id' => $this->address->id,
            'pickup_date' => today()->addDay()->toDateString(),
            'delivery_date' => today()->addDays(3)->toDateString(),
        ]);
    }

    private function addressOf(User $user): Address
    {
        return Address::create(['user_id' => $user->id, 'label' => 'Rumah', 'full_address' => 'Jl. Pelita No. 5', 'latitude' => 3.5952, 'longitude' => 98.6722, 'is_primary' => true]);
    }
}
