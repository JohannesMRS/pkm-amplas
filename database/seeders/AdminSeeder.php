<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Creates the first admin from ADMIN_EMAIL and ADMIN_PASSWORD. An existing account is never changed.
     *
     * @throws RuntimeException when the admin has to be created without a password
     */
    public function run(): void
    {
        ['email' => $email, 'password' => $password] = config('laundry.admin');

        if (User::where('email', $email)->exists()) {
            return;
        }

        if (blank($password)) {
            throw new RuntimeException('Isi ADMIN_PASSWORD di .env sebelum membuat akun admin.');
        }

        User::create([
            'name' => 'Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'phone' => '081266254708',
            'address' => 'jl.suluh',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}
