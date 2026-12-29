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
            @include('admin.expenses._fields', ['expense' => null])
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
                    <li class="flex flex-wrap items-center justify-between gap-x-6 gap-y-1 border-t border-garis py-2 text-ui">
                        <span class="min-w-0"><strong class="font-semibold wrap-anywhere">{{ $expense->title() }}</strong><span class="block text-caption text-tinta-pudar wrap-anywhere">{{ $expense->category }}, {{ $expense->created_at->translatedFormat('j F Y') }}</span></span>
                        <span class="flex flex-wrap items-center gap-x-4">
                            <span class="angka font-semibold">{{ Rupiah::format($expense->amount) }}</span>
                            <span class="flex gap-x-2" x-data>
                                <a href="{{ route('admin.expenses.edit', $expense) }}" aria-label="Ubah pengeluaran {{ $expense->title() }}, {{ Rupiah::format($expense->amount) }}" class="inline-flex min-h-11 items-center px-2 font-semibold text-blau hover:underline">Ubah</a>
                                <button type="button" aria-haspopup="dialog" aria-label="Hapus pengeluaran {{ $expense->title() }}, {{ Rupiah::format($expense->amount) }}" x-on:click="$dispatch('open-dialog', 'hapus-{{ $expense->id }}')" class="inline-flex min-h-11 items-center px-2 font-semibold text-bata hover:underline">Hapus</button>
                            </span>
                        </span>
                    </li>
                @endforeach
            </ul>
            <x-ui.pagination :paginator="$expenses" />
        @endif
    </section>
</div>

@foreach ($expenses as $expense)
    <form id="form-hapus-{{ $expense->id }}" method="POST" action="{{ route('admin.expenses.destroy', $expense) }}">@csrf @method('DELETE')</form>
    <x-ui.dialog id="hapus-{{ $expense->id }}" title="Hapus pengeluaran ini?" confirm="Ya, hapus" form="form-hapus-{{ $expense->id }}">{{ $expense->title() }}, {{ Rupiah::format($expense->amount) }}, {{ $expense->created_at->translatedFormat('j F Y') }}. Catatan ini hilang dari laporan dan tidak bisa dikembalikan.</x-ui.dialog>
@endforeach
@endsection
