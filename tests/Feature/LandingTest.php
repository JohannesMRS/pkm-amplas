<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_prices_come_from_active_services(): void
    {
        Product::factory()->create(['name' => 'Cuci Kilat', 'price' => 41000]);
        Product::factory()->satuan()->create(['name' => 'Gorden', 'price' => 52500]);
        Product::factory()->create(['name' => 'Layanan Lama', 'price' => 99000, 'is_active' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Kiloan', 'Cuci Kilat', 'Rp41.000', 'Satuan', 'Gorden', 'Rp52.500'])
            ->assertSee('Rp5.000 per kg')
            ->assertDontSee('Layanan Lama');
    }

    public function test_business_facts_come_from_the_configuration(): void
    {
        config(['laundry.since' => 2018, 'laundry.stats' => ['orders' => '750+', 'rating' => '4,8']]);

        $response = $this->get('/')->assertSee('2018')->assertSee('750+')->assertSee('4,8');

        foreach (config('laundry.branches') as $branch) {
            $response->assertSee($branch['name'])->assertSee($branch['address'])->assertSee($branch['hours']);
        }
    }

    public function test_page_still_opens_without_active_services(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Daftar harga sedang disiapkan')
            ->assertDontSee('Perkiraan nota');
    }

    public function test_order_button_follows_the_visitor(): void
    {
        $link = fn (string $route): string => 'href="'.route($route).'" data-pesan';

        $this->get('/')->assertSee($link('register'), false)->assertSee(route('login'));

        $this->actingAs(User::factory()->create())->get('/')
            ->assertSee($link('customer.orders.create'), false)
            ->assertDontSee(route('register'));

        $this->actingAs(User::factory()->admin()->create())->get('/')->assertSee($link('admin.dashboard'), false);
    }

    public function test_whatsapp_is_a_link_only_when_the_business_data_is_real(): void
    {
        config(['laundry.whatsapp' => ['display' => '0812-1111-2222', 'url' => 'https://wa.me/6281211112222']]);

        config(['laundry.is_placeholder' => true]);
        $this->get('/')->assertSee('0812-1111-2222')->assertDontSee('https://wa.me/6281211112222');

        config(['laundry.is_placeholder' => false]);
        $this->get('/')->assertSee('https://wa.me/6281211112222');
    }

    public function test_page_has_no_dead_links(): void
    {
        Product::factory()->create();

        $html = $this->get('/')->assertDontSee('href="#"', false)->getContent();
        preg_match_all('/href="#([^"]+)"/', $html, $links);

        $this->assertNotEmpty($links[1]);

        foreach (array_unique($links[1]) as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
    }
}
