<?php

namespace Tests\Feature\Dashboard;

use App\Filament\Customer\Pages\Dashboard;
use App\Models\Address;
use App\Models\Order;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class CustomerDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-29 10:00');
        $this->customer = User::factory()->create();
    }

    public function test_only_customers_can_open_the_panel(): void
    {
        $this->get('/customer')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->admin()->create())->get('/customer')->assertForbidden();
        $this->actingAs($this->customer)->get(route('customer.dashboard'))->assertRedirect('/customer');
    }

    public function test_the_newest_active_order_is_the_main_tile(): void
    {
        $this->order('LAMA', 'ready');
        $this->travel(1)->hours();
        $this->order('BARU', 'proccessing');
        $this->order('BERES', 'completed');

        $view = $this->dashboard()->assertSee('Sedang dicuci');

        $this->assertSame('BARU', $view->viewData('current')->order_numbers);
        $this->assertSame(['LAMA'], $view->viewData('others')->pluck('order_numbers')->all());
    }

    public function test_orders_of_other_customers_are_never_shown(): void
    {
        $this->order('RAHASIA', 'proccessing', User::factory()->create());

        $this->dashboard()->assertDontSee('RAHASIA')->assertSee('Belum ada cucian');
    }

    public function test_bill_separates_unpaid_from_orders_under_review(): void
    {
        $this->order('TAGIH-A', 'proccessing', total: 25000);
        $this->order('TAGIH-B', 'completed', total: 40000);
        $this->order('DICEK', 'ready', total: 30000)->payments()->create(['amount' => 30000, 'method' => 'transfer', 'proof' => 'a.jpg']);
        $this->order('BATAL', 'canceled', total: 90000);
        $this->order('BELUM-TIMBANG', 'pending', total: 0);

        $view = $this->dashboard()->assertSee('Rp65.000')->assertSee('Bukti sedang dicek');

        $this->assertEqualsCanonicalizing(['TAGIH-A', 'TAGIH-B'], $view->viewData('bills')->pluck('order_numbers')->all());
        $this->assertSame(1, $view->viewData('inReview'));
    }

    public function test_customer_without_address_is_guided_to_add_one(): void
    {
        $this->dashboard()->assertSee('Tambah alamat jemput');

        Address::create(['user_id' => $this->customer->id, 'label' => 'Rumah', 'full_address' => 'Jl. Pelita No. 5', 'is_primary' => true]);

        $this->dashboard()->assertSee('Jl. Pelita No. 5')->assertDontSee('Tambah alamat jemput');
    }

    private function dashboard(): Testable
    {
        $this->actingAs($this->customer);
        Filament::setCurrentPanel('customer');

        return Livewire::test(Dashboard::class);
    }

    private function order(string $number, string $status, ?User $owner = null, int $total = 25000): Order
    {
        return Order::create([
            'order_numbers' => $number,
            'user_id' => ($owner ?? $this->customer)->id,
            'status' => $status,
            'total_price' => $total,
            'pickup_date' => '2026-12-28',
            'delivery_date' => '2026-12-31',
        ]);
    }
}
