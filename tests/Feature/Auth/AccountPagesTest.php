<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AccountPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string, 1: string, 2?: bool}>
     */
    public static function pages(): array
    {
        return [
            'masuk' => ['/login', 'Masuk ke akun Anda'],
            'daftar' => ['/register', 'Buat akun'],
            'lupa password' => ['/forgot-password', 'Lupa password?'],
            'password baru' => ['/reset-password/token', 'Buat password baru'],
            'verifikasi' => ['/verify-email', 'Cek email Anda', true],
            'konfirmasi' => ['/confirm-password', 'Pastikan ini Anda', true],
        ];
    }

    #[DataProvider('pages')]
    public function test_account_pages_share_the_brand_layout(string $url, string $heading, bool $signedIn = false): void
    {
        if ($signedIn) {
            $this->actingAs(User::factory()->unverified()->create());
        }

        $this->get($url)
            ->assertOk()
            ->assertSee('lang="id"', false)
            ->assertSee('· Laundry Berkah</title>', false)
            ->assertSee('lipatan-besar', false)
            ->assertSee($heading)
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertDontSee('fonts.bunny.net', false);
    }

    public function test_failed_login_explains_the_problem_and_keeps_the_email(): void
    {
        $this->followingRedirects()->from('/login')
            ->post('/login', ['email' => 'salah@example.test', 'password' => 'keliru'])
            ->assertSee('Email atau password salah.')
            ->assertSee('value="salah@example.test"', false);
    }

    public function test_reset_link_request_is_confirmed_on_the_page(): void
    {
        $user = User::factory()->create();

        $this->followingRedirects()->from('/forgot-password')
            ->post('/forgot-password', ['email' => $user->email])
            ->assertSee('Tautan untuk mengganti password sudah dikirim ke email Anda.');
    }

    public function test_reset_page_carries_the_token_and_email(): void
    {
        $this->get('/reset-password/token-rahasia?email=budi@example.test')
            ->assertSee('value="token-rahasia"', false)
            ->assertSee('value="budi@example.test"', false);
    }
}
