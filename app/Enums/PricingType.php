<?php

namespace App\Enums;

enum PricingType: string
{
    case Kiloan = 'kiloan';
    case Satuan = 'satuan';

    public function label(): string
    {
        return match ($this) {
            self::Kiloan => 'Kiloan',
            self::Satuan => 'Satuan',
        };
    }
}
