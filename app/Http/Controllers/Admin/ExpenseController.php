<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(): View
    {
        return view('admin.expenses.index', [
            'expenses' => Expense::latest()->latest('id')->paginate(15),
            'monthTotal' => (float) Expense::where('created_at', '>=', now()->startOfMonth())->sum('amount'),
            'categories' => Expense::distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['amount' => $this->withoutThousandSeparators($request->input('amount'))]);

        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1', 'max:9999999999'],
            'note' => ['nullable', 'string', 'max:500'],
        ], ['amount.integer' => 'Tulis jumlah dalam rupiah penuh, misalnya 45.000.']);

        Expense::create($validated);

        return redirect()
            ->route('admin.expenses.index')
            ->with('status', 'Pengeluaran berhasil dicatat.');
    }

    /**
     * Reads "Rp 45.000" as 45000, but leaves an unclear amount such as "45.5" for the validation to refuse.
     */
    private function withoutThousandSeparators(mixed $amount): mixed
    {
        if (! is_string($amount)) {
            return $amount;
        }

        $amount = preg_replace('/^rp\.?\s*/i', '', trim($amount));

        return preg_match('/^\d{1,3}(\.\d{3})+$/', $amount) ? str_replace('.', '', $amount) : $amount;
    }
}
