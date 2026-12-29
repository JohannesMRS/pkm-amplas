@extends('layouts.admin')

@section('title', 'Karyawan')
@section('modern', '1')

@section('content')
<div class="bento">
    <x-brand.kepala title="Karyawan" class="md:col-span-12 xl:col-span-7">{{ $employees->total() }} karyawan{{ $search !== '' ? ' cocok dengan pencarian' : ' punya akses ke halaman admin' }}.</x-brand.kepala>
    @include('admin.people._search', ['action' => route('admin.employees.index'), 'class' => 'md:col-span-12 xl:col-span-5'])

    @forelse ($employees as $employee)
        <article class="petak flex flex-col md:col-span-6 xl:col-span-4">
            <div class="flex items-start justify-between gap-3">
                <h2 class="min-w-0 text-h2 wrap-anywhere"><a href="{{ route('admin.employees.show', $employee) }}" class="hover:text-blau hover:underline">{{ $employee->name }}</a></h2>
                <x-ui.account-status :active="$employee->is_active" class="shrink-0" />
            </div>
            <p class="mt-2 text-ui wrap-anywhere">{{ $employee->email }}</p>
            <p class="angka text-ui text-tinta-pudar">{{ $employee->phone ?: 'Nomor HP belum diisi' }}</p>
            <div class="mt-auto pt-5"><x-ui.button variant="secondary" :href="route('admin.employees.edit', $employee)" aria-label="Ubah data {{ $employee->name }}">Ubah data</x-ui.button></div>
        </article>
    @empty
        <section class="petak md:col-span-12"><p class="font-judul text-h3">Tidak ada karyawan yang cocok</p></section>
    @endforelse
</div>

<x-ui.pagination :paginator="$employees" />
@endsection
