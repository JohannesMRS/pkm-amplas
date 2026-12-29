<?php

namespace Tests\Feature\Admin;

use App\Models\Expense;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class FinanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-15 10:00:00');
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_report_and_pdf_view_only_count_the_chosen_month(): void
    {
        $this->payment(40000, '2026-11-30 23:30:00');
        $this->payment(90000, '2026-12-01 00:10:00');
        $this->payment(70000, '2026-11-10 09:00:00', '2026-11-12 09:00:00');
        $this->expense('Listrik', 15000, '2026-11-05 08:00:00');
        $this->expense('Listrik', 99000, '2026-12-05 08:00:00');

        $response = $this->get(route('admin.reports.index', ['month' => '2026-11']))->assertOk()->assertSee('Rp25.000');
        $data = $response->original->getData();
        $this->assertEquals([40000, 15000], [$data['totalIncome'], $data['totalExpense']]);
        $this->view('admin.reports.pdf', $data)->assertSee('November 2026')->assertSee('Rp40.000')->assertSee('Rp25.000')->assertDontSee('Rp70.000');
    }

    #[TestWith([['month' => 'abc']])]
    #[TestWith([['month' => '2026-13']])]
    #[TestWith([['month' => ['x']]])]
    #[TestWith([[]])]
    public function test_unusable_month_falls_back_to_the_current_month(array $query): void
    {
        $this->get(route('admin.reports.index', $query))->assertOk()->assertViewHas('month', '2026-12')->assertSee('Desember 2026');
    }

    public function test_report_downloads_as_pdf(): void
    {
        $this->payment(40000, '2026-12-02 09:00:00');

        $this->get(route('admin.reports.export', ['month' => '2026-12']))->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')->assertDownload('laporan-keuangan-2026-12.pdf');
    }

    public function test_expense_accepts_thousand_separators_and_totals_this_month(): void
    {
        $this->expense('Sewa', 500000, '2026-11-20 08:00:00');
        $this->post(route('admin.expenses.store'), ['category' => 'Deterjen', 'amount' => 'Rp 45.000', 'note' => 'Deterjen cair'])->assertSessionHasNoErrors();
        $this->post(route('admin.expenses.store'), ['category' => 'Listrik', 'amount' => '1250000', 'note' => 'Token Desember'])->assertSessionHasNoErrors();

        $this->assertEquals(45000, Expense::firstWhere('category', 'Deterjen')->amount);
        $this->get(route('admin.expenses.index'))->assertViewHas('monthTotal', 1295000)->assertSee('Rp1.295.000')->assertSee('Token Desember');
    }

    #[TestWith(['45.5'])]
    #[TestWith(['0'])]
    #[TestWith(['-5000'])]
    #[TestWith(['99999999999'])]
    public function test_unclear_expense_amounts_are_refused(string $amount): void
    {
        $this->post(route('admin.expenses.store'), ['category' => 'Deterjen', 'amount' => $amount, 'note' => 'Deterjen cair'])->assertSessionHasErrors('amount');
        $this->assertSame(0, Expense::count());
    }

    public function test_expense_can_be_corrected_without_moving_to_another_month(): void
    {
        $this->expense('Listrk', 450000, '2026-11-20 08:00:00');
        $expense = Expense::sole();
        $this->get(route('admin.expenses.index'))->assertSee(route('admin.expenses.edit', $expense));
        $this->get(route('admin.expenses.edit', $expense))->assertOk()->assertSee('Listrk')->assertSee('450.000');

        $this->patch(route('admin.expenses.update', $expense), ['category' => 'Listrik', 'amount' => '45.5', 'note' => 'Token'])->assertSessionHasErrors('amount');
        $this->patch(route('admin.expenses.update', $expense), ['category' => 'Listrik', 'amount' => '45.000', 'note' => 'Token'])->assertRedirect(route('admin.expenses.index'));

        $expense->refresh();
        $this->assertSame(['Listrik', 45000.0, 'Token', '2026-11'], [$expense->category, (float) $expense->amount, $expense->note, $expense->created_at->format('Y-m')]);
    }

    public function test_category_comes_from_the_list_and_a_title_is_required(): void
    {
        $this->post(route('admin.expenses.store'), ['category' => 'Asal', 'amount' => '45000'])->assertSessionHasErrors(['category', 'note']);
        $this->assertSame(0, Expense::count());
    }

    public function test_other_category_must_be_named_and_is_stored_by_that_name(): void
    {
        $data = ['category' => 'Lainnya', 'amount' => '5.000', 'note' => 'Parkir pasar'];
        $this->post(route('admin.expenses.store'), $data)->assertSessionHasErrors('custom_category');
        $this->post(route('admin.expenses.store'), $data + ['custom_category' => 'lainnya'])->assertSessionHasErrors('custom_category');
        $this->assertSame(0, Expense::count());

        foreach (['Parkir', ' parkir ', 'listrik'] as $name) {
            $this->post(route('admin.expenses.store'), $data + ['custom_category' => $name])->assertSessionHasNoErrors();
        }

        $this->assertSame(['Parkir', 'Parkir', 'Listrik'], Expense::orderBy('id')->pluck('category')->all());
    }

    public function test_name_of_another_category_is_ignored_when_a_listed_one_is_chosen(): void
    {
        $this->post(route('admin.expenses.store'), ['category' => 'Gas', 'custom_category' => 'Parkir', 'amount' => '5.000', 'note' => 'Isi ulang'])->assertSessionHasNoErrors();
        $this->assertSame('Gas', Expense::sole()->category);
    }

    public function test_own_category_is_filled_in_again_when_edited(): void
    {
        $this->expense('Kategori lama', 45000, '2026-12-05 08:00:00');
        $expense = Expense::sole();

        $this->get(route('admin.expenses.edit', $expense))->assertSee('value="Kategori lama"', false);
        $this->patch(route('admin.expenses.update', $expense), ['category' => 'Lainnya', 'custom_category' => 'Kategori lama', 'amount' => '50.000', 'note' => 'Beli ember'])->assertSessionHasNoErrors();
        $this->assertSame('Kategori lama', $expense->fresh()->category);
    }

    public function test_expense_can_be_deleted_by_admins_only(): void
    {
        $this->expense('Listrik', 45000, '2026-12-05 08:00:00');
        $expense = Expense::sole();

        $this->delete(route('admin.expenses.destroy', $expense))->assertRedirect(route('admin.expenses.index'));
        $this->assertModelMissing($expense);

        $this->expense('Gas', 45000, '2026-12-05 08:00:00');
        $this->actingAs(User::factory()->create())->delete(route('admin.expenses.destroy', Expense::sole()))->assertForbidden();
        $this->assertSame(1, Expense::count());
    }

    private function payment(int $amount, string $paidAt, ?string $refundedAt = null): void
    {
        Order::factory()->weighed($amount)->create()->payments()->create(['amount' => $amount, 'method' => 'cash', 'paid_at' => $paidAt, 'refunded_at' => $refundedAt]);
    }

    private function expense(string $category, int $amount, string $date): void
    {
        (new Expense)->forceFill(['category' => $category, 'amount' => $amount, 'created_at' => $date])->save();
    }
}
