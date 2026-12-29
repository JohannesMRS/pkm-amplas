<?php

namespace Tests\Feature\Dashboard;

use App\Filament\Admin\Pages\Dashboard;
use App\Models\Expense;
use App\Models\Order;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-29 10:00');
    }

    public function test_only_active_admins_can_open_the_panel(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create(['is_active' => false]))->get('/admin')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertOk();
    }

    public function test_old_dashboard_address_leads_to_the_panel(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.dashboard'))->assertRedirect('/admin');
    }

    public function test_work_is_grouped_by_what_has_to_happen_today(): void
    {
        $this->order('JEMPUT', 'pending', pickup: '2026-12-29');
        $this->order('ANTAR', 'ready', pickup: '2026-12-27', delivery: '2026-12-29');
        $this->order('TELAT', 'proccessing', pickup: '2026-12-20', delivery: '2026-12-26');
        $this->order('BESOK', 'pending', pickup: '2026-12-30');
        $this->order('SELESAI', 'completed', pickup: '2026-12-20', delivery: '2026-12-22');

        $view = $this->dashboard();

        $this->assertSame(['JEMPUT'], $view->viewData('pickups')->pluck('order_numbers')->all());
        $this->assertSame(['ANTAR'], $view->viewData('deliveries')->pluck('order_numbers')->all());
        $this->assertSame(['TELAT'], $view->viewData('late')->pluck('order_numbers')->all());
        $view->assertSee('Terlambat 3 hari');
    }

    public function test_only_unconfirmed_proofs_wait_for_review(): void
    {
        $this->order('PERIKSA', 'proccessing')->payments()->create(['amount' => 25000, 'method' => 'transfer', 'proof' => 'a.jpg']);
        $this->order('LUNAS', 'proccessing', payment: 'paid')->payments()->create(['amount' => 25000, 'method' => 'transfer', 'proof' => 'b.jpg', 'paid_at' => now()]);
        $this->order('BATAL', 'canceled')->payments()->create(['amount' => 25000, 'method' => 'transfer', 'proof' => 'c.jpg']);

        $this->assertSame(1, $this->dashboard()->viewData('proofCount'));
    }

    public function test_cash_of_the_day_and_seven_day_revenue(): void
    {
        $this->order('HARI-INI', 'completed', payment: 'paid')->payments()->create(['amount' => 40000, 'method' => 'cash', 'paid_at' => now()]);
        $this->order('KEMARIN', 'completed', payment: 'paid')->payments()->create(['amount' => 25000, 'method' => 'cash', 'paid_at' => now()->subDay()]);
        $this->order('LAMA', 'completed', payment: 'paid')->payments()->create(['amount' => 99000, 'method' => 'cash', 'paid_at' => now()->subDays(7)]);
        Expense::create(['category' => 'Listrik', 'amount' => 15000]);

        $view = $this->dashboard()->assertSee('Rp40.000')->assertSee('Rp15.000')->assertSee('Rp65.000');

        $this->assertSame([0.0, 0.0, 0.0, 0.0, 0.0, 25000.0, 40000.0], $view->viewData('revenue')->pluck('amount')->all());
    }

    public function test_an_empty_shop_shows_calm_messages(): void
    {
        $this->dashboard()->assertSee('Tidak ada yang terlambat')->assertSee('Belum ada pendapatan');
    }

    private function dashboard(): Testable
    {
        $this->actingAs(User::factory()->admin()->create());
        Filament::setCurrentPanel('admin');

        return Livewire::test(Dashboard::class);
    }

    private function order(string $number, string $status, string $pickup = '2026-12-28', string $delivery = '2026-12-31', string $payment = 'unpaid'): Order
    {
        return Order::create([
            'order_numbers' => $number,
            'user_id' => User::factory()->create()->id,
            'status' => $status,
            'payment_status' => $payment,
            'total_price' => 25000,
            'pickup_date' => $pickup,
            'delivery_date' => $delivery,
        ]);
    }
}
