@extends('layouts.admin')

@section('title', $customer->name)
@section('modern', '1')

@php
    use App\Support\Rupiah;
@endphp

@section('content')
<div class="bento">
    <x-brand.kepala :title="$customer->name" eyebrow="Pelanggan" class="md:col-span-12 xl:col-span-8">
        Bergabung sejak {{ $customer->created_at->translatedFormat('j F Y') }}
        <x-slot:action>
            <div class="flex flex-wrap gap-3">
                <x-ui.button variant="secondary" :href="route('admin.customers.edit', $customer)">Ubah data</x-ui.button>
                <x-ui.button variant="secondary" :href="route('admin.customers.index')" icon="arrow-left">Semua pelanggan</x-ui.button>
            </div>
        </x-slot:action>
    </x-brand.kepala>

    <section aria-labelledby="judul-belanja" class="petak petak-kunyit flex flex-col md:col-span-12 xl:col-span-4">
        <h2 id="judul-belanja" class="text-h3">Total belanja</h2>
        <p class="angka mt-2 font-judul text-h1">{{ Rupiah::format($totalSpent) }}</p>
        <p class="mt-auto pt-4 text-ui">Dari {{ $orders->total() }} pesanan. Yang batal atau dikembalikan tidak dihitung.</p>
    </section>

    <section aria-labelledby="judul-kontak" class="petak petak-bilas flex flex-col md:col-span-12 lg:col-span-5 xl:col-span-4">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 id="judul-kontak" class="text-h3">Kontak</h2>
            <x-ui.account-status :active="$customer->is_active" />
        </div>
        @include('admin.people._contact', ['person' => $customer])
        <div class="mt-auto pt-6" x-data>
            @unless ($customer->is_active)
                <p class="mb-3 text-ui">Akun ini tidak bisa masuk. Riwayat pesanannya tetap tersimpan.</p>
            @endunless
            <x-ui.button type="button" variant="secondary" aria-haspopup="dialog" x-on:click="$dispatch('open-dialog', 'ubah-akun')">{{ $customer->is_active ? 'Nonaktifkan akun' : 'Aktifkan kembali' }}</x-ui.button>
        </div>
    </section>

    <section aria-labelledby="judul-pesanan" class="petak md:col-span-12 lg:col-span-7 xl:col-span-8">
        <h2 id="judul-pesanan" class="text-h3">Pesanan</h2>
        @if ($orders->isEmpty())
            <p class="mt-2 text-ui text-tinta-pudar">Belum pernah memesan.</p>
        @else
            <ul class="mt-3">
                @foreach ($orders as $order)
                    <li class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 border-t border-garis py-3">
                        <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex min-h-11 flex-col justify-center text-ui font-semibold hover:text-blau hover:underline">{{ $order->created_at->translatedFormat('j F Y') }}<span class="angka text-caption font-normal text-tinta-pudar">{{ $order->order_numbers }}</span></a>
                        <span class="flex flex-wrap items-center gap-2">
                            <x-order.status :status="$order->status" />
                            @if ($order->total_price > 0)<x-order.payment-status :status="$order->payment_status" />@endif
                            <span class="angka text-ui sm:min-w-28 sm:text-right font-semibold">{{ $order->total_price > 0 ? Rupiah::format($order->total_price) : 'Belum ditimbang' }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
            <x-ui.pagination :paginator="$orders" />
        @endif
    </section>
</div>

<form id="form-akun" method="POST" action="{{ route('admin.customers.toggleActive', $customer) }}">@csrf @method('PATCH')</form>
@if ($customer->is_active)
    <x-ui.dialog id="ubah-akun" title="Nonaktifkan akun ini?" confirm="Ya, nonaktifkan" form="form-akun">{{ $customer->name }} tidak bisa masuk sampai Anda mengaktifkannya lagi. Data dan pesanannya tetap tersimpan.</x-ui.dialog>
@else
    <x-ui.dialog id="ubah-akun" title="Aktifkan akun ini?" confirm="Ya, aktifkan" tone="primary" form="form-akun">{{ $customer->name }} bisa masuk dan memesan lagi.</x-ui.dialog>
@endif
@endsection
