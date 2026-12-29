<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string, string}> */
    public static function dashboards(): array
    {
        return ['pelanggan' => ['customer', '/customer'], 'admin' => ['admin', '/admin']];
    }

    #[DataProvider('dashboards')]
    public function test_dashboards_share_one_brand_and_accessible_navigation(string $role, string $url): void
    {
        $this->actingAs(User::factory()->create(['role' => $role]))->get($url)
            ->assertOk()
            ->assertSee('Laundry Berkah')
            ->assertDontSee('Amplas')
            ->assertDontSee('Kece')
            ->assertSee('Langsung ke konten')
            ->assertSee('aria-current="page"', false);
    }

    public function test_other_pages_use_a_sidebar_with_the_same_menu(): void
    {
        $this->actingAs(User::factory()->create())->get('/customer/orders')
            ->assertSee('Lewati ke konten')
            ->assertSeeInOrder(['<aside', 'Beranda', 'Buat pesanan', 'Pesanan saya', 'Alamat', 'Profil', '</aside>'], false);

        $this->actingAsAdmin()->get('/admin/payments')
            ->assertSeeInOrder(['<aside', 'Pesanan masuk', 'Pembayaran', 'Karyawan', '</aside>'], false);
    }

    public function test_admin_sees_the_result_of_an_action_on_every_page(): void
    {
        $this->actingAsAdmin()->withSession(['status' => 'Pesanan diproses.'])
            ->get('/admin/orders/incoming')
            ->assertSee('Pesanan diproses.');
    }

    public function test_result_message_appears_once_on_the_transaction_list(): void
    {
        $response = $this->actingAsAdmin()->withSession(['status' => 'Status diperbarui.'])->get('/admin/orders');

        $this->assertSame(1, substr_count($response->getContent(), 'Status diperbarui.'));
    }

    public function test_admin_is_reminded_while_business_data_is_a_placeholder(): void
    {
        $this->actingAsAdmin()->get('/admin')->assertSee('Data usaha belum diisi');

        config(['laundry.is_placeholder' => false]);

        $this->get('/admin')->assertDontSee('Data usaha belum diisi');
    }

    public function test_profile_result_is_shown_as_a_sentence(): void
    {
        $this->actingAs(User::factory()->create())->withSession(['status' => 'profile-updated'])
            ->get('/profile')
            ->assertSee('Profil berhasil diperbarui.')
            ->assertDontSee('profile-updated');
    }

    public function test_converted_pages_no_longer_load_the_old_stylesheet(): void
    {
        $this->actingAsAdmin();
        $page = "@extends('layouts.admin') @section('content') Isi @endsection";

        $this->withViewErrors([]);
        $this->blade($page)->assertSee('admin/style.css', false);
        $this->blade("{$page} @section('modern', '1')")->assertDontSee('admin/style.css', false);
    }

    public function test_public_and_auth_layouts_render_for_guests(): void
    {
        $this->withViewErrors([]);

        foreach (['public', 'auth'] as $layout) {
            $this->blade("@extends('layouts.{$layout}') @section('title', 'Masuk') @section('content') Isi halaman @endsection")
                ->assertSee('<title>Masuk · Laundry Berkah</title>', false)
                ->assertSee('Isi halaman')
                ->assertSee('Lewati ke konten');
        }
    }

    public function test_every_customer_page_opens_with_the_dashboard_look(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/customer/orders', '/customer/orders?tab=riwayat', '/customer/orders/create', '/customer/addresses', '/profile'] as $url) {
            $this->get($url)->assertOk()->assertSee('petak-blau', false)->assertDontSee('style.css', false);
        }
    }

    /** A real folder would make the web server answer instead of the panel. */
    public function test_no_public_folder_hides_a_panel_address(): void
    {
        $this->assertDirectoryDoesNotExist(public_path('admin'));
        $this->assertDirectoryDoesNotExist(public_path('customer'));
    }

    private function actingAsAdmin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }
}
