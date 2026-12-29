<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Services\Pricing;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PricingTest extends TestCase
{
    /** @return list<array{string, float, float}> */
    public static function prices(): array
    {
        return [
            ['kiloan', 1, 25000],
            ['kiloan', 7, 25000],
            ['kiloan', 7.5, 27500],
            ['kiloan', 10, 40000],
            ['satuan', 3, 75000],
        ];
    }

    #[DataProvider('prices')]
    public function test_price_follows_the_type_of_service(string $type, float $quantity, float $expected): void
    {
        $this->assertSame($expected, (new Pricing)->subtotal($this->product($type), $quantity));
    }

    /** @return list<array{string, float}> */
    public static function invalidQuantities(): array
    {
        return [['kiloan', 0], ['satuan', 0], ['satuan', 1.5]];
    }

    #[DataProvider('invalidQuantities')]
    public function test_impossible_quantities_are_refused(string $type, float $quantity): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Pricing)->subtotal($this->product($type), $quantity);
    }

    public function test_decimal_comma_is_understood(): void
    {
        $this->assertSame(7.5, Pricing::normalize('7,5'));
        $this->assertSame(7.5, Pricing::normalize('7.5'));
        $this->assertNull(Pricing::normalize(''));
        $this->assertNull(Pricing::normalize('banyak'));
    }

    private function product(string $type): Product
    {
        return new Product(['name' => 'Uji', 'price' => 25000, 'pricing_type' => $type]);
    }
}
