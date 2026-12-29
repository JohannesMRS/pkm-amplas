@extends('layouts.admin')

@section('title', 'Ubah data pelanggan')
@section('modern', '1')

@section('content')
<div class="bento">
    <x-brand.kepala :title="$customer->name" eyebrow="Ubah data pelanggan" class="md:col-span-12 xl:col-span-5" />
    <section aria-label="Data pelanggan" class="petak md:col-span-12 xl:col-span-7">
        @include('admin.people._form', ['person' => $customer, 'action' => route('admin.customers.update', $customer), 'back' => route('admin.customers.show', $customer)])
    </section>
</div>
@endsection
