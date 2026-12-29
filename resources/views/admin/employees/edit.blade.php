@extends('layouts.admin')

@section('title', 'Ubah data karyawan')
@section('modern', '1')

@section('content')
<div class="bento">
    <x-brand.kepala :title="$employee->name" eyebrow="Ubah data karyawan" class="md:col-span-12 xl:col-span-5" />
    <section aria-label="Data karyawan" class="petak md:col-span-12 xl:col-span-7">
        @include('admin.people._form', ['person' => $employee, 'action' => route('admin.employees.update', $employee), 'back' => route('admin.employees.show', $employee)])
    </section>
</div>
@endsection
