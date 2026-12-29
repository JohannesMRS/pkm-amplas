@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('modern', '1')

@php
    use App\Support\Rupiah;
@endphp

@section('content')
<div class="bento">
    <x-brand.kepala title="Pembayaran" class="md:col-span-12 xl:col-span-8">Cocokkan bukti transfer dengan mutasi rekening sebelum menandai lunas.</x-brand.kepala>
    <section aria-labelledby="judul-antrean" class="petak petak-kunyit md:col-span-12 xl:col-span-4">
        <p class="angka-besar angka">{{ $queue->count() }}</p>
        <h2 id="judul-antrean" class="mt-3 text-h3">Bukti perlu dicek</h2>
        <p class="mt-1 text-ui">Senilai {{ Rupiah::format($queue->sum('total_price')) }}</p>
    </section>

    @foreach ($queue as $order)
        <article aria-labelledby="cek-{{ $order->id }}" class="petak petak-bilas grid gap-x-8 gap-y-5 md:col-span-12 md:grid-cols-2">
            <x-order.proof :order="$order" :payment="$order->payments->whereNotNull('proof')->sortBy('id')->last()" />
            <div class="flex flex-col items-start">
                <x-order.number :value="$order->order_numbers" />
                <h2 id="cek-{{ $order->id }}" class="mt-4 text-h2 wrap-anywhere">{{ $order->user->name }}</h2>
                <p class="mt-3 text-ui text-tinta-pudar">Harus masuk</p>
                <p class="angka font-judul text-h1">{{ Rupiah::format($order->total_price) }}</p>
                <div class="mt-auto flex flex-wrap items-center gap-x-5 gap-y-2 pt-5">
                    <form method="POST" action="{{ route('admin.orders.updatePaymentStatus', $order) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="payment_status" value="paid"><input type="hidden" name="method" value="transfer">
                        <x-ui.button icon="check" aria-label="Tandai lunas pesanan {{ $order->order_numbers }}">Tandai lunas</x-ui.button>
                    </form>
                    <x-order.reject-proof :order="$order" />
                    <x-ui.button variant="text" :href="route('admin.orders.show', $order)">Lihat pesanan</x-ui.button>
                </div>
            </div>
        </article>
    @endforeach

    <section aria-labelledby="judul-riwayat" class="petak md:col-span-12">
        <h2 id="judul-riwayat" class="text-h2">Pembayaran diterima</h2>
        @if ($payments->isEmpty())
            <p class="mt-2 text-ui text-tinta-pudar">Belum ada pembayaran yang dikonfirmasi.</p>
        @else
            <x-ui.table :headers="['Pelanggan', 'Diterima', 'Metode', 'Status', 'Jumlah']" caption="Pembayaran yang sudah diterima" class="mt-3">
                @foreach ($payments as $payment)
                    <tr role="row">
                        <td role="cell" data-label="Pelanggan"><a href="{{ route('admin.orders.show', $payment->order_id) }}" class="inline-flex min-h-11 flex-col justify-center font-semibold hover:text-blau hover:underline">{{ $payment->orders->user->name }}<span class="angka text-caption font-normal text-tinta-pudar">{{ $payment->orders->order_numbers }}</span></a></td>
                        <td role="cell" data-label="Diterima" class="angka">{{ $payment->paid_at->translatedFormat('j M Y, H.i') }}</td>
                        <td role="cell" data-label="Metode">{{ $payment->method === 'cash' ? 'Tunai' : 'Transfer' }}</td>
                        <td role="cell" data-label="Status"><x-order.payment-status :status="$payment->refunded_at ? 'refunded' : 'paid'" /></td>
                        <td role="cell" data-label="Jumlah" class="angka font-semibold">{{ Rupiah::format($payment->amount) }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        @endif
    </section>
</div>

<x-ui.pagination :paginator="$payments" />
@endsection
