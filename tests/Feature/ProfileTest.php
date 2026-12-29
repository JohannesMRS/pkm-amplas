<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }

    public function test_phone_and_address_are_saved(): void
    {
        $user = User::factory()->create();
        $data = ['name' => $user->name, 'email' => $user->email, 'address' => 'Jl. Pelita No. 5'];

        $this->actingAs($user)->patch('/profile', $data + ['phone' => '0812-3456-7890'])->assertSessionHasNoErrors();
        $this->assertSame(['0812-3456-7890', 'Jl. Pelita No. 5'], [$user->refresh()->phone, $user->address]);

        $this->patch('/profile', $data + ['phone' => 'bukan nomor'])->assertSessionHasErrors('phone');
    }

    public function test_account_with_orders_can_not_be_deleted(): void
    {
        $user = User::factory()->create();
        Order::factory()->for($user)->create();

        $this->actingAs($user)->delete('/profile', ['password' => 'password'])->assertSessionHasErrorsIn('userDeletion', 'password');
        $this->assertNotNull($user->fresh());
        $this->get('/profile')->assertSee('Hubungi admin');
    }

    public function test_admin_profile_keeps_the_admin_menu(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/profile')->assertSee('Pesanan masuk')->assertDontSee('Pesanan saya');
    }
}
