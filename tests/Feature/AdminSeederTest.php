<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_created_with_the_configured_login(): void
    {
        config(['laundry.admin' => ['email' => 'pemilik@example.test', 'password' => 'rahasia-panjang']]);

        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'pemilik@example.test')->sole();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('rahasia-panjang', $admin->password));
    }

    public function test_existing_admin_is_never_overwritten(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'pemilik@example.test', 'name' => 'Pemilik']);
        config(['laundry.admin' => ['email' => 'pemilik@example.test', 'password' => 'password-lain']]);

        $this->seed(AdminSeeder::class);

        $this->assertSame($admin->password, $admin->fresh()->password);
        $this->assertSame('Pemilik', $admin->fresh()->name);
    }

    public function test_missing_password_stops_with_a_clear_message(): void
    {
        config(['laundry.admin' => ['email' => 'pemilik@example.test', 'password' => null]]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_PASSWORD');

        $this->seed(AdminSeeder::class);
    }
}
