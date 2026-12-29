@extends('layouts.admin')

@section('title', 'Pesanan masuk')
@section('modern', '1')

@php($opened = (int) old('order_id', request('pesanan', $orders->first()?->id)))

@section('content')
<div class="bento">
    <x-brand.kepala title="Pesanan masuk" class="md:col-span-12 xl:col-span-8">
        {{ $orders->total() > 0 ? "{$orders->total()} pesanan menunggu dijemput dan ditimbang. Jadwal terdekat di atas." : 'Semua pesanan sudah ditimbang.' }}
    </x-brand.kepala>

    <section aria-labelledby="judul-harga" class="petak petak-kunyit md:col-span-12 xl:col-span-4">
        <h2 id="judul-harga" class="text-h3">Cara hitung kiloan</h2>
        <p class="mt-2 text-ui">Satu harga sampai <strong>{{ config('laundry.min_weight') }} kg</strong>, lalu tambah <strong>{{ \App\Support\Rupiah::format(config('laundry.extra_rate_per_kg')) }}</strong> per kg.</p>
        <p class="mt-2 text-ui">Ada selimut atau jas di dalamnya? Pakai "Tambah satuan".</p>
    </section>

    @if ($orders->isEmpty())
        <section class="petak petak-bilas md:col-span-12">
            <h2 class="text-h2">Tidak ada yang perlu ditimbang</h2>
            <p class="mt-2">Pesanan baru dari pelanggan akan muncul di sini.</p>
        </section>
    @endif

    @foreach ($orders as $order)
        @php($daysLate = (int) max(0, $order->pickup_date->diffInDays(today())))
        <article class="petak md:col-span-12" x-data="{ buka: @js($opened === $order->id) }" aria-labelledby="pesanan-{{ $order->id }}">
            <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
                <div class="min-w-0">
                    <h2 id="pesanan-{{ $order->id }}" class="text-h2 wrap-anywhere">{{ $order->user->name }}</h2>
                    <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-ui text-tinta-pudar">
                        <span>Jemput {{ $order->pickup_date->isToday() ? 'hari ini' : $order->pickup_date->translatedFormat('l, j F') }}</span>
                        @if ($daysLate > 0)<span class="font-semibold text-bata">Terlambat {{ $daysLate }} hari</span>@endif
                        @if ($order->product)<span>{{ $order->product->name }}</span>@endif
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <x-order.number :value="$order->order_numbers" />
                    <button type="button" x-on:click="buka = !buka" x-bind:aria-expanded="buka.toString()" aria-controls="timbang-{{ $order->id }}" class="tombol tombol-utama"><x-ui.icon name="scales" x-show="!buka" /><span x-text="buka ? 'Tutup' : 'Timbang'">Timbang</span></button>
                </div>
            </div>
            <x-ui.collapse id="timbang-{{ $order->id }}" when="buka" :open="$opened === $order->id">
            <div class="pt-5 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,26rem)]">
                <x-order.pickup :order="$order" />
                @include('admin.orders._weigh-panel')
            </div>
            </x-ui.collapse>
        </article>
    @endforeach
</div>

<x-ui.pagination :paginator="$orders" />
@endsection
