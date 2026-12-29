@extends('layouts.admin')

@section('title', $employee->name)
@section('modern', '1')

@section('content')
<div class="bento">
    <x-brand.kepala :title="$employee->name" eyebrow="Karyawan" class="md:col-span-12 xl:col-span-7">
        Terdaftar sejak {{ $employee->created_at->translatedFormat('j F Y') }}
        <x-slot:action>
            <div class="flex flex-wrap gap-3">
                <x-ui.button variant="secondary" :href="route('admin.employees.edit', $employee)">Ubah data</x-ui.button>
                <x-ui.button variant="secondary" :href="route('admin.employees.index')" icon="arrow-left">Semua karyawan</x-ui.button>
            </div>
        </x-slot:action>
    </x-brand.kepala>

    <section aria-labelledby="judul-kontak" class="petak petak-bilas md:col-span-12 xl:col-span-5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 id="judul-kontak" class="text-h3">Kontak</h2>
            <x-ui.account-status :active="$employee->is_active" />
        </div>
        @include('admin.people._contact', ['person' => $employee])
    </section>
</div>
@endsection
