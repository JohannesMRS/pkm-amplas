@php
    use App\Models\Expense;

    $listed = config('laundry.expense_categories');
    $isCustom = $expense && ! in_array($expense->category, $listed, true);
    $chosen = old('category', $isCustom ? Expense::OTHER_CATEGORY : $expense?->category);
@endphp

{{-- Isian pengeluaran, dipakai saat mencatat dan mengubah. Judul disimpan di kolom note. --}}
<x-ui.field name="note" label="Judul pengeluaran" hint="Misalnya Token listrik bulan ini." required><x-ui.input maxlength="255" autocomplete="off" :value="old('note', $expense?->note)" /></x-ui.field>
<div x-data="{ kategori: @js($chosen ?? '') }">
    <x-ui.field name="category" label="Kategori" required>
        <x-ui.select x-model="kategori">
            <option value="">Pilih kategori</option>
            @foreach ($listed as $category)
                <option value="{{ $category }}" @selected($chosen === $category)>{{ $category }}</option>
            @endforeach
        </x-ui.select>
    </x-ui.field>
    <x-ui.collapse when="kategori === '{{ Expense::OTHER_CATEGORY }}'" :open="$chosen === Expense::OTHER_CATEGORY">
    <x-ui.field name="custom_category" label="Nama kategori" hint="Misalnya Parkir atau Iuran kebersihan." required class="pt-4">
        <x-ui.input list="kategori-lain" maxlength="50" autocomplete="off" x-bind:disabled="kategori !== '{{ Expense::OTHER_CATEGORY }}'" :value="old('custom_category', $isCustom ? $expense->category : null)" />
        <datalist id="kategori-lain">
            @foreach ($customCategories as $category)
                <option value="{{ $category }}"></option>
            @endforeach
        </datalist>
    </x-ui.field>
    </x-ui.collapse>
</div>
<x-ui.field name="amount" label="Jumlah (Rp)" required><x-ui.input inputmode="numeric" autocomplete="off" class="angka" :value="old('amount', $expense ? number_format($expense->amount, 0, ',', '.') : null)" /></x-ui.field>
