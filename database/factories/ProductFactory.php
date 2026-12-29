<?php

namespace Database\Factories;

use App\Enums\PricingType;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Cuci Setrika',
            'price' => 25000,
            'unit' => 'kg',
            'pricing_type' => PricingType::Kiloan,
            'is_active' => true,
        ];
    }

    public function satuan(): static
    {
        return $this->state(['name' => 'Bed Cover', 'price' => 35000, 'unit' => 'potong', 'pricing_type' => PricingType::Satuan]);
    }
}
