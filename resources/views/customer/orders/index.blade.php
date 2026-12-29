@extends('layouts.customer')

@section('title', 'Pesanan saya')

@php
    use App\Enums\OrderStatus;
    use App\Support\Rupiah;

    $progress = ['pending' => 25, 'proccessing' => 50, 'ready' => 75];
    $bands = ['pending' => 'bg-kunyit', 'proccessing' => 'bg-blau', 'ready' => 'bg-daun'];
@endphp

@section('content')
<div class="bento">
    <x-brand.kepala title="Pesanan saya" class="md:col-span-7 xl:col-span-8">
        {{ $activeCount > 0 ? "{$activeCount} cucian sedang berjalan." : 'Tidak ada cucian yang berjalan saat ini.' }}
        <x-slot:action>
            <nav aria-label="Kelompok pesanan" class="flex flex-wrap gap-2">
                @foreach (['aktif' => 'Aktif', 'riwayat' => 'Riwayat'] as $key => $label)
                    <a href="{{ route('customer.orders.index', ['tab' => $key]) }}" @if ($tab === $key) aria-current="page" @endif
                       class="flex min-h-11 items-center rounded-l-full rounded-r-nota border border-putih/50 px-5 text-ui font-semibold hover:bg-blau-tua aria-[current=page]:border-putih aria-[current=page]:bg-putih aria-[current=page]:text-blau-tua">{{ $label }}</a>
                @endforeach
            </nav>
        </x-slot:action>
    </x-brand.kepala>

    <section aria-labelledby="judul-jemput" class="petak petak-kunyit flex flex-col items-start justify-between gap-6 md:col-span-5 xl:col-span-4">
        <div>
            <h2 id="judul-jemput" class="text-h2">{{ $activeCount > 0 ? 'Ada cucian lagi?' : 'Ada cucian kotor?' }}</h2>
            <p class="mt-1 text-ui">Pilih layanan dan tanggal, kami yang menjemput.</p>
        </div>
        <x-ui.button :href="route('customer.orders.create')" icon="plus">Buat pesanan</x-ui.button>
    </section>

    @if ($orders->isEmpty())
        @if ($tab === 'aktif')
            <x-order.cara-kerja class="md:col-span-12" />
        @else
            <section aria-labelledby="judul-kosong" class="petak petak-bilas md:col-span-12">
                <h2 id="judul-kosong" class="text-h2">Riwayat masih kosong</h2>
                <p class="mt-2 max-w-prose">Pesanan yang sudah selesai atau dibatalkan akan tersimpan di sini.</p>
            </section>
        @endif
    @elseif ($tab === 'aktif')
        @foreach ($orders as $order)
            <article class="petak flex flex-col md:col-span-6 last:odd:md:col-span-12">
                <div aria-hidden="true" class="mb-5 rounded-l-full rounded-r-nota bg-netral-muda"><div class="kain {{ $bands[$order->status] }}" style="width: {{ $progress[$order->status] }}%"></div></div>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-h2">{{ OrderStatus::from($order->status)->label() }}</h2>
                        <p class="mt-1 text-ui text-tinta-pudar">{{ $order->product?->name }}@if ($order->product), @endif{{ $order->status === 'pending' ? 'dijemput' : 'diantar' }} {{ ($order->status === 'pending' ? $order->pickup_date : $order->delivery_date)->translatedFormat('l, j F') }}</p>
                    </div>
                    <x-order.number :value="$order->order_numbers" />
                </div>
                <div class="mt-auto flex flex-wrap items-end justify-between gap-4 pt-6">
                    <p>
                        <span class="block text-caption text-tinta-pudar">{{ match ($order->nextCustomerAction()) { 'pay' => $order->proofRejectionReason() ? 'Bukti ditolak, kirim ulang' : 'Perlu dibayar', 'proof_in_review' => 'Bukti sedang dicek', default => 'Total' } }}</span>
                        <span class="angka font-judul text-h3">{{ $order->total_price > 0 ? Rupiah::format($order->total_price) : 'Menunggu ditimbang' }}</span>
                    </p>
                    @if ($order->nextCustomerAction() === 'pay')
                        <x-ui.button :href="route('customer.orders.show', $order)" icon="wallet" aria-label="Bayar pesanan {{ $order->order_numbers }}">Bayar</x-ui.button>
                    @else
                        <x-ui.button variant="secondary" :href="route('customer.orders.show', $order)" aria-label="Lihat detail pesanan {{ $order->order_numbers }}">Lihat detail</x-ui.button>
                    @endif
                </div>
            </article>
        @endforeach
    @else
        <section aria-label="Riwayat pesanan" class="petak md:col-span-12">
            <ul>
                @foreach ($orders as $order)
                    <li class="border-b border-garis last:border-0">
                        <a href="{{ route('customer.orders.show', $order) }}" class="grid items-center gap-x-6 gap-y-2 py-4 hover:text-blau sm:grid-cols-[minmax(0,1fr)_auto_7rem_1.25rem]">
                            <span class="min-w-0"><strong class="angka font-judul text-h3">{{ $order->delivery_date->translatedFormat('j F Y') }}</strong><span class="angka block text-caption text-tinta-pudar">{{ $order->order_numbers }}@if ($order->product) · {{ $order->product->name }}@endif</span></span>
                            <span class="flex flex-wrap gap-2"><x-order.status :status="$order->status" />@if ($order->status !== 'canceled')<x-order.payment-status :status="$order->payment_status" />@endif</span>
                            <span class="angka text-ui font-semibold sm:text-right">{{ $order->total_price > 0 ? Rupiah::format($order->total_price) : 'Rp0' }}</span>
                            <x-ui.icon name="arrow-right" class="text-blau max-sm:hidden" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>

<x-ui.pagination :paginator="$orders" />
@endsection
