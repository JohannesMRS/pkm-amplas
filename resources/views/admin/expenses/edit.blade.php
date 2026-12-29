@extends('layouts.admin')

@section('title', 'Ubah pengeluaran')
@section('modern', '1')

@section('content')
<div class="bento">
    <x-brand.kepala title="Ubah pengeluaran" class="md:col-span-12 xl:col-span-5">Dicatat {{ $expense->created_at->translatedFormat('j F Y') }}. Tanggalnya tidak ikut berubah.</x-brand.kepala>
    <section aria-label="Data pengeluaran" class="petak md:col-span-12 xl:col-span-7">
        <form method="POST" action="{{ route('admin.expenses.update', $expense) }}" class="grid gap-4">
            @csrf
            @method('PATCH')
            @include('admin.expenses._fields')
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <x-ui.button icon="check">Simpan perubahan</x-ui.button>
                <x-ui.button variant="text" :href="route('admin.expenses.index')">Batal</x-ui.button>
            </div>
        </form>
    </section>
</div>
@endsection
