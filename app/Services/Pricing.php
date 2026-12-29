<?php

namespace App\Services;

use App\Enums\PricingType;
use App\Models\Product;
use InvalidArgumentException;

/**
 * The only place where a price is calculated.
 */
class Pricing
{
    private const MAX_QUANTITY = 999;

    /**
     * Kilo services have one price up to the minimum weight and a rate per extra kilo.
     *
     * @throws InvalidArgumentException when the quantity can not be charged
     */
    public function subtotal(Product $product, float $quantity): float
    {
        if ($error = $this->quantityError($product, $quantity)) {
            throw new InvalidArgumentException($error);
        }

        if ($product->pricing_type === PricingType::Satuan) {
            return round($product->price * $quantity, 2);
        }

        $extraWeight = max(0, $quantity - config('laundry.min_weight'));

        return round($product->price + $extraWeight * config('laundry.extra_rate_per_kg'), 2);
    }

    public function quantityError(Product $product, ?float $quantity): ?string
    {
        return match (true) {
            $quantity === null => 'Isi dengan angka, misalnya 7,5.',
            $quantity <= 0 => 'Jumlah harus lebih dari 0.',
            $quantity > self::MAX_QUANTITY => 'Jumlah terlalu besar.',
            $product->pricing_type === PricingType::Satuan && floor($quantity) !== $quantity => 'Jumlah potong harus bilangan bulat.',
            default => null,
        };
    }

    /**
     * Reads a number typed with a decimal comma or point.
     */
    public static function normalize(string|int|float|null $value): ?float
    {
        $value = str_replace(',', '.', trim((string) $value));

        return is_numeric($value) ? (float) $value : null;
    }
}
