<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    public function test_validation_messages_are_indonesian(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email' => 'Email wajib diisi.']);
    }

    public function test_today_follows_jakarta_time(): void
    {
        $this->travelTo(Carbon::parse('2026-12-31 18:00', 'UTC'));

        $this->assertSame('2027-01-01', today()->toDateString());
        $this->assertSame('01 Januari 2027', today()->translatedFormat('d F Y'));
    }
}
