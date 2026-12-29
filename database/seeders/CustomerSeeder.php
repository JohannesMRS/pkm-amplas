<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Creates a sample customer. Its password is public, so it only exists on a local computer.
     */
    public function run(): void
    {
        if (! app()->isLocal()) {
            $this->command?->warn('Akun pelanggan contoh dilewati karena APP_ENV bukan local.');

            return;
        }

        User::updateOrCreate(
            ['email' => 'customer@laundry.com'],
            [
                'name' => 'Budi',
                'password' => Hash::make('budi123'),
                'phone' => '082164310500',
                'address' => 'jl.pelita',
                'role' => 'customer',
                'email_verified_at' => now(),
            ],
        );
    }
}
