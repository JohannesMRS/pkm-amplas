@extends('layouts.admin')

@section('title', 'Transaksi')
@section('modern', '1')

@php
    use App\Enums\OrderStatus;
    use App\Support\Rupiah;
@endphp

@section('content')
<div class="bento">
    <x-brand.kepala title="Transaksi" class="md:col-span-12 xl:col-span-7">
        {{ $orders->total() }} pesanan{{ $search !== '' || $status ? ' cocok dengan pencarian' : ' tercatat' }}.
    </x-brand.kepala>

    <form method="GET" action="{{ route('admin.orders.index') }}" role="search" class="petak petak-bilas grid content-between gap-4 md:col-span-12 xl:col-span-5">
        <div class="grid gap-3 sm:grid-cols-2">
            <label class="grid gap-1.5 text-ui font-semibold">Nomor atau nama
                <input type="search" name="q" value="{{ $search }}" class="kontrol font-normal"></label>
            <label class="grid gap-1.5 text-ui font-semibold">Status
                <span class="relative"><select name="status" class="kontrol appearance-none pr-10 font-normal">
                    <option value="">Semua status</option>
                    @foreach (OrderStatus::cases() as $case)
                        <option value="{{ $case->value }}" @selected($status === $case)>{{ $case->label() }}</option>
                    @endforeach
                </select><x-ui.icon name="caret-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2" /></span></label>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-ui.button icon="magnifying-glass">Cari</x-ui.button>
            @if ($search !== '' || $status)
                <x-ui.button variant="text" :href="route('admin.orders.index')">Hapus pencarian</x-ui.button>
            @endif
        </div>
    </form>

    <section aria-label="Daftar transaksi" class="petak md:col-span-12">
        @if ($orders->isEmpty())
            <p class="font-judul text-h3">{{ $search !== '' || $status ? 'Tidak ada pesanan yang cocok' : 'Belum ada transaksi' }}</p>
        @else
            <ul>
                @foreach ($orders as $order)
                    <li class="grid items-center gap-x-6 gap-y-3 border-b border-garis py-4 first:pt-0 last:border-0 last:pb-0 md:grid-cols-2 xl:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)_17rem_13rem]">
                        <div class="min-w-0">
                            <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex min-h-11 items-center font-judul text-h3 wrap-anywhere hover:text-blau hover:underline">{{ $order->user->name }}</a>
                            <p class="angka text-caption text-tinta-pudar">{{ $order->order_numbers }}</p>
                        </div>
                        <div class="min-w-0 text-ui">
                            <p class="angka font-semibold">{{ $order->total_price > 0 ? Rupiah::format($order->total_price) : 'Belum ditimbang' }}</p>
                            <p class="text-tinta-pudar">{{ $order->orderDetails->pluck('products.name')->filter()->implode(', ') ?: $order->product?->name }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2"><x-order.status :status="$order->status" />@if ($order->total_price > 0)<x-order.payment-status :status="$order->payment_status" />@endif</div>
                        <div class="xl:justify-self-end"><x-order.next-step :order="$order" /></div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>

<x-ui.pagination :paginator="$orders" />
@endsection
