<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Processing = 'proccessing';
    case Ready = 'ready';
    case Completed = 'completed';
    case Canceled = 'canceled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu dijemput',
            self::Processing => 'Sedang dicuci',
            self::Ready => 'Siap diantar',
            self::Completed => 'Selesai',
            self::Canceled => 'Dibatalkan',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Pending => 'clock',
            self::Processing => 'drop',
            self::Ready => 'truck',
            self::Completed => 'check',
            self::Canceled => 'x',
        };
    }

    /**
     * Name of the colour pair that belongs to this status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'kunyit',
            self::Processing => 'blau',
            self::Ready => 'daun',
            self::Completed => 'netral',
            self::Canceled => 'bata',
        };
    }

    /**
     * The next manual step. Pending orders only move on by being weighed.
     */
    public function next(): ?self
    {
        return match ($this) {
            self::Processing => self::Ready,
            self::Ready => self::Completed,
            default => null,
        };
    }

    /**
     * Text on the button that moves an order to its next step.
     */
    public function nextAction(): ?string
    {
        return $this->next() ? 'Tandai '.lcfirst($this->next()->label()) : null;
    }
}
