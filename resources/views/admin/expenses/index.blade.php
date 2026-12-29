@extends('layouts.admin')

@section('title', 'Pengeluaran')
@section('modern', '1')

@php
    use App\Support\Rupiah;
@endphp

@section('content')
<div class="bento">
    <x-brand.kepala title="Pengeluaran" class="md:col-span-12 xl:col-span-8">Catat biaya toko begitu uangnya keluar, supaya laba di laporan benar.</x-brand.kepala>

    <section aria-labelledby="judul-total" class="petak petak-kunyit flex flex-col items-start md:col-span-12 xl:col-span-4">
        <h2 id="judul-total" class="text-h3">{{ now()->translatedFormat('F Y') }}</h2>
        <p class="angka mt-2 font-judul text-h1">{{ Rupiah::format($monthTotal) }}</p>
        <x-ui.button variant="text" :href="route('admin.reports.index')" class="mt-auto -ml-2">Lihat laporan</x-ui.button>
    </section>

    <section aria-labelledby="judul-catat" class="petak petak-bilas self-start md:col-span-12 lg:col-span-5 xl:col-span-4">
        <h2 id="judul-catat" class="text-h2">Catat biaya</h2>
        <form method="POST" action="{{ route('admin.expenses.store') }}" class="mt-4 grid gap-4">
            @csrf
            <x-ui.field name="category" label="Kategori" hint="Misalnya Listrik atau Deterjen." required><x-ui.input list="daftar-kategori" maxlength="255" autocomplete="off" :value="old('category')" /></x-ui.field>
            <datalist id="daftar-kategori">
                @foreach ($categories as $category)
                    <option value="{{ $category }}"></option>
                @endforeach
            </datalist>
            <x-ui.field name="amount" label="Jumlah (Rp)" required><x-ui.input inputmode="numeric" autocomplete="off" class="angka" :value="old('amount')" /></x-ui.field>
            <x-ui.field name="note" label="Keterangan"><x-ui.textarea maxlength="500">{{ old('note') }}</x-ui.textarea></x-ui.field>
            <x-ui.button icon="plus" class="justify-self-start">Catat pengeluaran</x-ui.button>
        </form>
    </section>

    <section aria-labelledby="judul-daftar" class="petak md:col-span-12 lg:col-span-7 xl:col-span-8">
        <h2 id="judul-daftar" class="text-h2">Catatan terakhir</h2>
        @if ($expenses->isEmpty())
            <p class="mt-2 text-ui text-tinta-pudar">Belum ada pengeluaran yang dicatat.</p>
        @else
            <ul class="mt-3">
                @foreach ($expenses as $expense)
                    <li class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1 border-t border-garis py-3 text-ui">
                        <span class="min-w-0"><strong class="font-semibold wrap-anywhere">{{ $expense->category }}</strong><span class="block text-caption text-tinta-pudar wrap-anywhere">{{ $expense->created_at->translatedFormat('j F Y') }}@if ($expense->note). {{ $expense->note }}@endif</span></span>
                        <span class="angka font-semibold">{{ Rupiah::format($expense->amount) }}</span>
                    </li>
                @endforeach
            </ul>
            <x-ui.pagination :paginator="$expenses" />
        @endif
    </section>
</div>
@endsection
