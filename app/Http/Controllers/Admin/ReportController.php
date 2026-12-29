<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $month = $this->month($request);

        return view('admin.reports.index', $this->summarize($month) + ['month' => $month, 'months' => $this->months($month)]);
    }

    public function export(Request $request): Response
    {
        $month = $this->month($request);

        return Pdf::loadView('admin.reports.pdf', $this->summarize($month))->download("laporan-keuangan-{$month}.pdf");
    }

    /**
     * The chosen month as "2026-12". Anything unusable becomes the current month.
     */
    private function month(Request $request): string
    {
        $month = $request->query('month');

        return is_string($month) && preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $month) ? $month : now()->format('Y-m');
    }

    /**
     * Every month from the first record until now, newest first.
     *
     * @return Collection<string, string>
     */
    private function months(string $chosen): Collection
    {
        $first = collect([Payment::min('paid_at'), Expense::min('created_at'), $chosen.'-01', now()->toDateString()])->filter()->min();
        $last = Carbon::parse(max($chosen, now()->format('Y-m')).'-01');

        return collect(Carbon::parse($first)->startOfMonth()->monthsUntil($last))
            ->reverse()
            ->mapWithKeys(fn (Carbon $month): array => [$month->format('Y-m') => $month->translatedFormat('F Y')]);
    }

    /**
     * @return array{periode: string, totalIncome: float, totalExpense: float, paidPayments: Collection<int, Payment>, expenses: Collection<int, Expense>, expensesByCategory: Collection<string, float>}
     */
    private function summarize(string $month): array
    {
        $start = Carbon::parse($month.'-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $paidPayments = Payment::with('orders.user')
            ->revenue()
            ->whereBetween('paid_at', [$start, $end])
            ->latest('paid_at')
            ->get();

        $expenses = Expense::whereBetween('created_at', [$start, $end])
            ->latest()
            ->get();

        return [
            'periode' => $start->translatedFormat('F Y'),
            'totalIncome' => (float) $paidPayments->sum('amount'),
            'totalExpense' => (float) $expenses->sum('amount'),
            'paidPayments' => $paidPayments,
            'expenses' => $expenses,
            'expensesByCategory' => $expenses->groupBy('category')->map(fn (Collection $group): float => (float) $group->sum('amount'))->sortDesc(),
        ];
    }
}
