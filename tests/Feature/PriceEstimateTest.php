<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceEstimateTest extends TestCase
{
    use RefreshDatabase;

    public function test_estimate_adds_all_lines_with_the_server_price(): void
    {
        $this->estimate([[Product::factory()->create(), '7,5'], [Product::factory()->satuan()->create(), '2']])
            ->assertOk()
            ->assertExactJson(['total' => 97500, 'formatted' => 'Rp97.500', 'lines' => ['Rp27.500', 'Rp70.000']]);
    }

    public function test_estimate_refuses_inactive_services_and_half_pieces(): void
    {
        $this->estimate([[Product::factory()->create(['is_active' => false]), '3']])->assertUnprocessable();
        $this->estimate([[Product::factory()->satuan()->create(), '1,5']])->assertUnprocessable()->assertJsonValidationErrors('lines.0.quantity');
    }

    /** @param list<array{Product, string}> $lines */
    private function estimate(array $lines)
    {
        return $this->getJson(route('price.estimate', ['lines' => array_map(fn (array $line) => ['product_id' => $line[0]->id, 'quantity' => $line[1]], $lines)]));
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

    public function test_only_admins_can_estimate_a_closed_service(): void
    {
        $product = Product::factory()->create(['is_active' => false]);
        $url = route('price.estimate', ['lines' => [['product_id' => $product->id, 'quantity' => '3']]]);

        $this->getJson($url)->assertJsonValidationErrors('lines.0.product_id');
        $this->actingAs(User::factory()->admin()->create())->getJson($url)->assertOk();
    }
}
