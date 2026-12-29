@extends('layouts.admin')

@section('title', 'Pelanggan')
@section('modern', '1')

@php
    use App\Support\Rupiah;
@endphp

@section('content')
<div class="bento">
    <x-brand.kepala title="Pelanggan" class="md:col-span-12 xl:col-span-7">{{ $customers->total() }} pelanggan{{ $search !== '' ? ' cocok dengan pencarian' : ' terdaftar' }}.</x-brand.kepala>
    @include('admin.people._search', ['action' => route('admin.customers.index'), 'class' => 'md:col-span-12 xl:col-span-5'])

    <section aria-label="Daftar pelanggan" class="petak md:col-span-12">
        @if ($customers->isEmpty())
            <p class="font-judul text-h3">{{ $search !== '' ? 'Tidak ada pelanggan yang cocok' : 'Belum ada pelanggan' }}</p>
        @else
            <x-ui.table :headers="['Nama', 'Nomor HP', 'Pesanan', 'Total belanja', 'Status']" caption="Pelanggan terdaftar">
                @foreach ($customers as $customer)
                    <tr role="row">
                        <td role="cell" data-label="Nama"><a href="{{ route('admin.customers.show', $customer) }}" class="inline-flex min-h-11 flex-col justify-center font-semibold hover:text-blau hover:underline">{{ $customer->name }}<span class="text-caption font-normal text-tinta-pudar">{{ $customer->email }}</span></a></td>
                        <td role="cell" data-label="Nomor HP" class="angka">{{ $customer->phone ?: 'Belum diisi' }}</td>
                        <td role="cell" data-label="Pesanan" class="angka">{{ $customer->orders_count }}</td>
                        <td role="cell" data-label="Total belanja" class="angka font-semibold">{{ Rupiah::format($customer->orders_sum_total_price ?? 0) }}</td>
                        <td role="cell" data-label="Status"><x-ui.account-status :active="$customer->is_active" /></td>
                    </tr>
                @endforeach
            </x-ui.table>
        @endif
    </section>
</div>

<x-ui.pagination :paginator="$customers" />
@endsection
