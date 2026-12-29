<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceEstimateTest extends TestCase
{
    use RefreshDatabase;

    public function test_estimate_uses_the_server_price(): void
    {
        $this->getJson(route('price.estimate', ['product_id' => Product::factory()->create()->id, 'quantity' => '7,5']))
            ->assertOk()
            ->assertExactJson(['total' => 27500, 'formatted' => 'Rp27.500']);
    }

    public function test_estimate_refuses_inactive_services_and_half_pieces(): void
    {
        $this->getJson(route('price.estimate', ['product_id' => Product::factory()->create(['is_active' => false])->id, 'quantity' => 3]))
            ->assertUnprocessable();
        $this->getJson(route('price.estimate', ['product_id' => Product::factory()->satuan()->create()->id, 'quantity' => '1,5']))
            ->assertUnprocessable()->assertJsonValidationErrors('quantity');
    }

    public function test_seeder_can_run_twice_and_keeps_changed_prices(): void
    {
        $this->seed(ProductSeeder::class);
        Product::where('name', 'Bed Cover')->update(['price' => 50000]);
        $this->seed(ProductSeeder::class);

        $this->assertSame(6, Product::count());
        $this->assertEquals(50000, Product::firstWhere('name', 'Bed Cover')->price);
    }

    public function test_seeder_keeps_existing_kilo_services_and_adds_pieces(): void
    {
        Product::factory()->create(['name' => 'Cuci kering']);
        $this->seed(ProductSeeder::class);

        $this->assertSame(1, Product::where('pricing_type', 'kiloan')->count());
        $this->assertSame(3, Product::where('pricing_type', 'satuan')->count());
    }
}
