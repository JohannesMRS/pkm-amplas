<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(): View
    {
        return view('admin.expenses.index', [
            'expenses' => Expense::latest()->latest('id')->paginate(15),
            'monthTotal' => (float) Expense::where('created_at', '>=', now()->startOfMonth())->sum('amount'),
            'customCategories' => $this->customCategories(),
        ]);
    }

    public function edit(Expense $expense): View
    {
        return view('admin.expenses.edit', ['expense' => $expense, 'customCategories' => $this->customCategories()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Expense::create($this->validated($request));

        return redirect()
            ->route('admin.expenses.index')
            ->with('status', 'Pengeluaran berhasil dicatat.');
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update($this->validated($request));

        return redirect()
            ->route('admin.expenses.index')
            ->with('status', "Pengeluaran {$expense->title()} diperbarui.");
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()
            ->route('admin.expenses.index')
            ->with('status', "Pengeluaran {$expense->title()} dihapus.");
    }

    /**
     * @return array{category: string, amount: int|string, note: string}
     */
    private function validated(Request $request): array
    {
        $request->merge(['amount' => $this->withoutThousandSeparators($request->input('amount'))]);

        $validated = $request->validate([
            'category' => ['required', Rule::in(config('laundry.expense_categories'))],
            'custom_category' => ['exclude_unless:category,'.Expense::OTHER_CATEGORY, 'required', 'string', 'max:50', Rule::notIn([Expense::OTHER_CATEGORY, strtolower(Expense::OTHER_CATEGORY)])],
            'amount' => ['required', 'integer', 'min:1', 'max:9999999999'],
            'note' => ['required', 'string', 'max:255'],
        ], [
            'amount.integer' => 'Tulis jumlah dalam rupiah penuh, misalnya 45.000.',
            'custom_category.required' => 'Tulis nama kategorinya, misalnya Parkir.',
            'custom_category.not_in' => 'Tulis nama kategorinya, misalnya Parkir.',
        ], ['note' => 'Judul pengeluaran', 'custom_category' => 'Nama kategori']);

        if (isset($validated['custom_category'])) {
            $validated['category'] = $this->knownSpelling($validated['custom_category']);
        }

        return Arr::except($validated, 'custom_category');
    }

    /**
     * Names the admin typed under the "other" category before.
     *
     * @return Collection<int, string>
     */
    private function customCategories(): Collection
    {
        return Expense::whereNotIn('category', config('laundry.expense_categories'))->distinct()->orderBy('category')->pluck('category');
    }

    /**
     * Keeps "parkir" and "Parkir" together in the report.
     */
    private function knownSpelling(string $name): string
    {
        return $this->customCategories()
            ->merge(config('laundry.expense_categories'))
            ->first(fn (string $known): bool => mb_strtolower($known) === mb_strtolower($name), $name);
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
