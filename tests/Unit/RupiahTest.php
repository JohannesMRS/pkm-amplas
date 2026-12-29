<?php

namespace Tests\Unit;

use App\Support\Rupiah;
use PHPUnit\Framework\TestCase;

class RupiahTest extends TestCase
{
    public function test_it_formats_amounts_the_indonesian_way(): void
    {
        $this->assertSame('Rp25.000', Rupiah::format('25000.00'));
        $this->assertSame('Rp0', Rupiah::format(0));
        $this->assertSame('-Rp1.500', Rupiah::format(-1500));
    }
}
