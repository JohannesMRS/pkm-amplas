<?php

namespace App\Support;

class Rupiah
{
    public static function format(int|float|string $amount): string
    {
        $value = (float) $amount;

        return ($value < 0 ? '-' : '').'Rp'.number_format(abs($value), 0, ',', '.');
    }
}
