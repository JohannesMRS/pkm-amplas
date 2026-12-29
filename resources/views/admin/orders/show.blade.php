@extends('layouts.admin')

@section('title', 'Pesanan '.$order->order_numbers)
@section('modern', '1')

@php
    use App\Enums\OrderStatus;
    use App\Support\Rupiah;

    $payment = $order->payments->sortBy('id')->last();
    $awaitsReview = $order->nextCustomerAction() === 'proof_in_review';
    $rejection = $order->proofRejectionReason();
    $canBePaid = $order->total_price > 0 && $order->status !== 'canceled';
    $lines = $order->orderDetails->map(fn ($detail) => [
        'name' => $detail->products?->name ?? 'Layanan terhapus',
        'quantity' => $detail->quantity,
        'unit' => $detail->products?->unit ?? '',
        'subtotal' => $detail->subtotal,
    ])->all();
@endphp

@section('content')
<div class="bento">
    <x-order.hero :order="$order" :title="$order->user->name" :eyebrow="OrderStatus::from($order->status)->label()" class="md:col-span-12 xl:col-span-8">
        <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
            <x-order.next-step :order="$order" variant="primary" />
            <x-ui.button variant="text" :href="route('admin.orders.index')" icon="arrow-left" class="-ml-2">Semua transaksi</x-ui.button>
        </div>
    </x-order.hero>

    <section aria-label="Nota" class="petak petak-nota md:col-span-12 xl:col-span-4">
        <x-order.nota class="border-0! bg-transparent! p-0!" :lines="$lines" :total="$order->total_price > 0 ? $order->total_price : null" />
    </section>

    <section aria-labelledby="judul-bayar" class="petak petak-kunyit grid gap-x-10 gap-y-6 md:col-span-12 lg:grid-cols-2">
        <div>
            <h2 id="judul-bayar" class="text-h2">Pembayaran</h2>
            @if ($order->payment_status === 'unpaid')
                <p class="mt-2 text-ui">{{ ! $canBePaid ? 'Belum ada tagihan yang bisa dibayar.' : ($awaitsReview ? 'Cocokkan bukti dengan mutasi rekening, lalu tandai lunas.' : 'Belum dibayar. Tandai lunas setelah uang diterima.') }}</p>
                @if ($rejection)
                    <x-ui.notice tone="bata" class="mt-3"><strong class="block">Bukti ditolak {{ $payment->proof_rejected_at->translatedFormat('j F, H.i') }}</strong><span class="wrap-anywhere">{{ $rejection }}</span><span class="mt-1 block">Menunggu pelanggan mengirim bukti baru.</span></x-ui.notice>
                @endif
                @if ($canBePaid)
                    <form method="POST" action="{{ route('admin.orders.updatePaymentStatus', $order) }}" class="mt-4">
                        @csrf @method('PATCH')
                        <input type="hidden" name="payment_status" value="paid">
                        <fieldset class="grid gap-2 sm:grid-cols-2" id="method">
                            <legend class="mb-2 text-ui font-semibold">Dibayar dengan</legend>
                            @foreach (['cash' => 'Tunai', 'transfer' => 'Transfer'] as $method => $label)
                                <label class="pilihan"><input type="radio" name="method" value="{{ $method }}" @checked(old('method', $awaitsReview ? 'transfer' : null) === $method) required><span class="font-semibold">{{ $label }}</span></label>
                            @endforeach
                        </fieldset>
                        <x-ui.button icon="check" class="mt-4">Tandai lunas {{ Rupiah::format($order->total_price) }}</x-ui.button>
                    </form>
                @endif
            @else
                <p class="mt-3"><x-order.payment-status :status="$order->payment_status" /></p>
                <dl class="mt-3 grid gap-2 text-ui">
                    @if ($payment?->paid_at)
                        <div><dt class="inline">Diterima</dt> <dd class="inline font-semibold">{{ $payment->paid_at->translatedFormat('j F Y, H.i') }}, {{ $payment->method === 'cash' ? 'tunai' : 'transfer' }}</dd></div>
                    @endif
                    @if ($payment?->refunded_at)
                        <div><dt class="inline">Dikembalikan</dt> <dd class="inline font-semibold">{{ $payment->refunded_at->translatedFormat('j F Y, H.i') }}</dd></div>
                    @endif
                </dl>
                <div class="mt-5 flex flex-wrap gap-3" x-data>
                    @if ($order->payment_status === 'paid')
                        <x-ui.button type="button" variant="secondary" x-on:click="$dispatch('open-dialog', 'kembalikan')" aria-haspopup="dialog">Kembalikan uang</x-ui.button>
                    @endif
                    <x-ui.button type="button" variant="secondary" x-on:click="$dispatch('open-dialog', 'belum-bayar')" aria-haspopup="dialog">Ubah ke belum dibayar</x-ui.button>
                </div>
            @endif
        </div>
        <div class="grid content-start justify-items-start gap-4">
            <x-order.proof class="w-full" :order="$order" :payment="$order->payments->whereNotNull('proof')->sortBy('id')->last()" />
            @if ($awaitsReview)
                <x-order.reject-proof :order="$order" />
            @endif
        </div>
    </section>

    <section aria-labelledby="judul-jemput" class="petak petak-bilas md:col-span-7">
        <h2 id="judul-jemput" class="mb-4 text-h3">Jemput dan antar</h2>
        <x-order.pickup :order="$order" />
    </section>

    <section aria-labelledby="judul-riwayat" class="petak flex flex-col md:col-span-5">
        <h2 id="judul-riwayat" class="text-h3">Riwayat status</h2>
        <ol class="mt-3 mb-6">
            @forelse ($order->order_status_histories as $history)
                <li class="border-t border-garis py-2.5 text-ui">
                    <span class="flex flex-wrap justify-between gap-x-4"><strong class="font-semibold">{{ OrderStatus::tryFrom($history->status)?->label() ?? $history->status }}</strong><time class="angka text-tinta-pudar" datetime="{{ $history->created_at->toIso8601String() }}">{{ $history->created_at->translatedFormat('j M Y, H.i') }}</time></span>
                    @if ($history->changer)<span class="text-caption text-tinta-pudar">oleh {{ $history->changer->name }}</span>@endif
                </li>
            @empty
                <li class="text-ui text-tinta-pudar">Belum ada perubahan status yang tercatat.</li>
            @endforelse
        </ol>
        <form id="form-koreksi" method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" x-data class="mt-auto border-t-2 border-tinta pt-4" x-on:submit="if ($event.submitter?.dataset.buka) { $event.preventDefault(); $dispatch('open-dialog', 'koreksi') }">
            @csrf @method('PATCH')
            <x-ui.field name="status" label="Koreksi status" hint="Hanya kalau status di atas salah." required>
                <x-ui.select>
                    @foreach (OrderStatus::cases() as $case)
                        <option value="{{ $case->value }}" @selected(old('status', $order->status) === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </x-ui.select>
            </x-ui.field>
            <x-ui.button variant="secondary" data-buka="1" class="mt-3">Koreksi</x-ui.button>
        </form>
    </section>
</div>

<x-ui.dialog id="koreksi" title="Ubah status pesanan ini?" confirm="Ya, ubah" tone="primary" form="form-koreksi">Pelanggan langsung melihat status baru. Kalau dikembalikan ke "Menunggu dijemput", nota lama dihapus dan pesanan harus ditimbang lagi.</x-ui.dialog>

@if ($order->payment_status !== 'unpaid')
    <form id="form-belum" method="POST" action="{{ route('admin.orders.updatePaymentStatus', $order) }}">@csrf @method('PATCH')<input type="hidden" name="payment_status" value="unpaid"></form>
    <x-ui.dialog id="belum-bayar" title="Ubah ke belum dibayar?" confirm="Ya, ubah" form="form-belum">{{ Rupiah::format($order->total_price) }} tidak lagi dihitung sebagai pendapatan. Bukti transfer tetap tersimpan.</x-ui.dialog>
@endif
@if ($order->payment_status === 'paid')
    <form id="form-kembali" method="POST" action="{{ route('admin.orders.updatePaymentStatus', $order) }}">@csrf @method('PATCH')<input type="hidden" name="payment_status" value="refunded"></form>
    <x-ui.dialog id="kembalikan" title="Uang sudah dikembalikan?" confirm="Ya, sudah" form="form-kembali">Website hanya mencatat. Pastikan {{ Rupiah::format($order->total_price) }} benar-benar sudah Anda kembalikan ke {{ $order->user->name }}.</x-ui.dialog>
@endif
@endsection
