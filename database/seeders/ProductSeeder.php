<?php

namespace Database\Seeders;

use App\Enums\PricingType;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Adds the starting services. Existing services and their prices are never changed.
     */
    public function run(): void
    {
        if (Product::where('pricing_type', PricingType::Kiloan)->doesntExist()) {
            foreach (['Cuci Kering' => 15000, 'Cuci Kering + Lipat' => 20000, 'Cuci Setrika' => 25000] as $name => $price) {
                Product::create(['name' => $name, 'price' => $price, 'unit' => 'kg', 'pricing_type' => PricingType::Kiloan]);
            }
        }

        foreach (['Bed Cover' => 35000, 'Jas' => 30000, 'Selimut' => 25000] as $name => $price) {
            Product::firstOrCreate(
                ['name' => $name, 'pricing_type' => PricingType::Satuan],
                ['price' => $price, 'unit' => 'potong', 'description' => 'Harga contoh'],
            );
        }
    }
}
