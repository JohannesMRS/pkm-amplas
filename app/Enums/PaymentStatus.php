<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Unpaid = 'unpaid';
    case Paid = 'paid';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Belum dibayar',
            self::Paid => 'Lunas',
            self::Refunded => 'Dikembalikan',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Unpaid => 'wallet',
            self::Paid => 'check',
            self::Refunded => 'arrow-u-up-left',
        };
    }

    /**
     * Name of the colour pair that belongs to this status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::Unpaid => 'bata',
            self::Paid => 'daun',
            self::Refunded => 'netral',
        };
    }
}
