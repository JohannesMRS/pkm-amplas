<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PeopleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create(['name' => 'Admin Utama', 'email' => 'utama@example.test', 'phone' => '0800-1111-1111']);
        $this->actingAs($this->admin);
    }

    public function test_employee_edit_saves_email_and_ignores_the_role(): void
    {
        $employee = User::factory()->admin()->create();
        $data = ['name' => 'Contoh Kasir', 'email' => 'kasir@example.test', 'phone' => '0800-2222-2222', 'address' => 'Jl. Contoh', 'role' => 'customer'];

        $this->patch(route('admin.employees.update', $employee), $data)->assertSessionHasNoErrors();

        $employee->refresh();
        $this->assertSame(['Contoh Kasir', 'kasir@example.test', 'Jl. Contoh', 'admin'], [$employee->name, $employee->email, $employee->address, $employee->role]);
        $this->patch(route('admin.employees.update', $employee), ['email' => 'utama@example.test'] + $data)->assertSessionHasErrors('email');
    }

    #[TestWith(['admin.customers.index', 'customer'])]
    #[TestWith(['admin.employees.index', 'admin'])]
    public function test_lists_can_be_searched_by_name_email_and_phone(string $route, string $role): void
    {
        User::factory()->create(['role' => $role, 'name' => 'Rani Contoh', 'email' => 'cari@example.test', 'phone' => '0800-3333-3333']);
        User::factory()->create(['role' => $role, 'name' => 'Orang Lain', 'email' => 'lain@example.test', 'phone' => '0800-4444-4444']);

        foreach (['rani', 'CARI@', '3333'] as $search) {
            $this->get(route($route, ['q' => $search]))->assertOk()->assertSee('Rani Contoh')->assertDontSee('Orang Lain');
        }
    }

    public function test_customer_total_leaves_out_canceled_and_refunded_orders(): void
    {
        $customer = User::factory()->create();
        Order::factory()->weighed(30000)->for($customer)->create();
        Order::factory()->weighed(50000)->for($customer)->create(['status' => 'canceled']);
        Order::factory()->weighed(70000)->for($customer)->create(['payment_status' => 'refunded']);

        $this->get(route('admin.customers.index'))->assertSee('Rp30.000')->assertDontSee('Rp150.000');
        $this->get(route('admin.customers.show', $customer))->assertOk()->assertViewHas('totalSpent', 30000);
    }

    public function test_employee_pages_speak_about_employees(): void
    {
        foreach (['admin.employees.show', 'admin.employees.edit'] as $route) {
            $html = $this->get(route($route, $this->admin))->assertOk()->getContent();
            $this->assertStringNotContainsStringIgnoringCase('pelanggan', strip_tags(strstr($html, '<main')));
        }
    }

    public function test_customer_can_be_edited_and_deactivated(): void
    {
        $customer = User::factory()->create();
        $this->get(route('admin.customers.edit', $customer))->assertOk();
        $this->patch(route('admin.customers.update', $customer), ['name' => 'Nama Baru', 'email' => $customer->email, 'phone' => '0800-5555-5555'])->assertRedirect(route('admin.customers.show', $customer));
        $this->patch(route('admin.customers.toggleActive', $customer));

        $this->assertSame('Nama Baru', $customer->fresh()->name);
        $this->assertFalse($customer->fresh()->is_active);
        $this->get(route('admin.employees.show', $customer))->assertNotFound();
    }
}
