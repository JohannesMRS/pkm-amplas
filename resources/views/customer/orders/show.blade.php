@extends('layouts.customer')

@section('title', 'Pesanan '.$order->order_numbers)

@php
    use App\Enums\OrderStatus;
    use App\Support\Rupiah;

    $action = $order->nextCustomerAction();
    $payment = $order->payments->last();
    $rejection = $order->proofRejectionReason();
    $isExample = config('laundry.is_placeholder');
    $lines = $order->orderDetails->map(fn ($detail) => [
        'name' => $detail->products?->name ?? 'Layanan terhapus',
        'quantity' => $detail->quantity,
        'unit' => $detail->products?->unit ?? '',
        'subtotal' => $detail->subtotal,
    ])->all();
@endphp

@section('content')
<div class="bento">
    <x-order.hero :order="$order" class="md:col-span-12 xl:col-span-8">
        <div class="flex flex-wrap items-center gap-x-6">
            <x-ui.button variant="text" :href="route('customer.orders.index')" icon="arrow-left" class="-ml-2">Semua pesanan</x-ui.button>
            @if ($order->status === OrderStatus::Pending->value)
                <button type="button" x-data x-on:click="$dispatch('open-dialog', 'batalkan')" aria-haspopup="dialog" class="tombol tombol-teks text-bata">Batalkan pesanan</button>
            @endif
        </div>
    </x-order.hero>

    <section aria-label="Nota" class="petak petak-nota flex flex-col md:col-span-12 xl:col-span-4">
        <x-order.nota class="border-0! bg-transparent! p-0!" :lines="$lines" :total="$order->total_price > 0 ? $order->total_price : null">
            @unless ($lines)
                <p class="border-b border-dashed border-garis-kontrol py-3 text-ui">
                    @if ($order->product)
                        {{ $order->product->name }}<span class="block text-caption text-tinta-pudar">{{ $order->product->priceLabel() }}@if ($order->estimated_quantity), perkiraan {{ str_replace('.', ',', $order->estimated_quantity) }} {{ $order->product->unit }}@endif</span>
                    @else
                        Harga muncul setelah cucian ditimbang.
                    @endif
                </p>
            @endunless
        </x-order.nota>
        @if ($order->total_price > 0 && $order->status !== 'canceled')
            <p class="mt-4 flex flex-wrap items-center gap-2 text-ui">
                <x-order.payment-status :status="$order->payment_status" />
                @if ($order->payment_status === 'paid' && $payment?->paid_at)
                    <span class="text-tinta-pudar">{{ \Illuminate\Support\Carbon::parse($payment->paid_at)->translatedFormat('j F Y, H.i') }}</span>
                @endif
            </p>
        @endif
    </section>

    @if ($action)
        <section aria-labelledby="judul-bayar" class="petak petak-kunyit grid gap-x-10 gap-y-6 md:col-span-12 lg:grid-cols-2">
            <div>
                <h2 id="judul-bayar" class="text-h2">{{ $action === 'pay' ? 'Bayar '.Rupiah::format($order->total_price) : 'Bukti sedang dicek' }}</h2>
                <p class="mt-1 text-ui">{{ $action === 'pay' ? 'Transfer ke rekening ini, lalu kirim buktinya.' : 'Admin akan mencocokkan transfer Anda. Tidak perlu mengirim ulang kecuali fotonya salah.' }}</p>
                <dl class="mt-5 border-t-2 border-tinta pt-3" x-data="{ pesan: '' }">
                    <dt class="text-ui">{{ config('laundry.bank.name') }}, a.n. {{ config('laundry.bank.holder') }}</dt>
                    <dd class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-2">
                        <span class="angka font-judul text-h2" x-ref="nomor">{{ config('laundry.bank.number') }}</span>
                        @unless ($isExample)
                            <x-ui.button type="button" variant="secondary" icon="copy"
                                x-on:click="navigator.clipboard ? navigator.clipboard.writeText($refs.nomor.textContent).then(() => pesan = 'Nomor disalin.', () => pesan = 'Gagal menyalin, salin manual.') : pesan = 'Gagal menyalin, salin manual.'">Salin nomor</x-ui.button>
                        @endunless
                    </dd>
                    <dd role="status" class="text-ui font-semibold" x-text="pesan"></dd>
                    @if ($isExample)
                        <dd class="mt-2 flex items-start gap-2 text-ui font-semibold"><x-ui.icon name="warning-circle" class="mt-0.5" />Rekening contoh, jangan transfer.</dd>
                    @endif
                </dl>
            </div>
            <form method="POST" action="{{ route('customer.orders.paymentProof', $order) }}" enctype="multipart/form-data" class="grid content-start gap-4 rounded-2xl bg-putih p-5">
                @csrf
                @if ($rejection)
                    <x-ui.notice tone="bata"><strong class="block">Bukti ditolak</strong><span class="wrap-anywhere">{{ $rejection }}</span><span class="mt-1 block">Kirim bukti yang benar di bawah ini.</span></x-ui.notice>
                @endif
                @if ($payment?->proof)
                    <a href="{{ route('orders.proof', $order) }}" target="_blank" rel="noopener" class="flex min-h-11 items-center gap-2 text-ui font-semibold text-blau hover:text-blau-tua"><x-ui.icon name="eye" />Lihat bukti yang sudah dikirim</a>
                @endif
                <x-ui.field name="proof" :label="$payment?->proof ? 'Ganti bukti transfer' : 'Bukti transfer'" hint="JPG, PNG, atau PDF, maksimal 2 MB." required>
                    <x-ui.file accept=".jpg,.jpeg,.png,.pdf" />
                </x-ui.field>
                <x-ui.button icon="upload-simple" class="justify-self-start">Kirim bukti</x-ui.button>
            </form>
        </section>
    @endif

    <section aria-labelledby="judul-jadwal" class="petak petak-bilas md:col-span-7">
        <h2 id="judul-jadwal" class="text-h3">Jemput dan antar</h2>
        <dl class="mt-4 grid gap-x-8 gap-y-4 text-ui sm:grid-cols-2">
            <div class="border-t border-blau/30 pt-3"><dt class="text-tinta-pudar">Dijemput</dt><dd class="font-judul text-h3">{{ $order->pickup_date->translatedFormat('l, j F Y') }}</dd></div>
            <div class="border-t border-blau/30 pt-3"><dt class="text-tinta-pudar">Diantar</dt><dd class="font-judul text-h3">{{ $order->delivery_date->translatedFormat('l, j F Y') }}</dd></div>
            @if ($order->pickup_address)
                <div class="border-t border-blau/30 pt-3 sm:col-span-2"><dt class="text-tinta-pudar">Alamat</dt><dd class="wrap-anywhere"><strong class="font-semibold">{{ $order->pickup_label }}.</strong> {{ $order->pickup_address }}</dd></div>
            @endif
            @if ($order->note)
                <div class="border-t border-blau/30 pt-3 sm:col-span-2"><dt class="text-tinta-pudar">Catatan</dt><dd class="whitespace-pre-line wrap-anywhere">{{ $order->note }}</dd></div>
            @endif
        </dl>
    </section>

    <section aria-labelledby="judul-riwayat" class="petak md:col-span-5">
        <h2 id="judul-riwayat" class="text-h3">Perjalanan cucian</h2>
        <ol class="mt-3">
            <li class="flex flex-wrap justify-between gap-x-4 border-t border-garis py-2.5 text-ui"><span>Pesanan dibuat</span><time class="angka text-tinta-pudar" datetime="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->translatedFormat('j M, H.i') }}</time></li>
            @foreach ($order->order_status_histories->where('status', '!=', 'pending') as $history)
                <li class="flex flex-wrap justify-between gap-x-4 border-t border-garis py-2.5 text-ui"><span>{{ OrderStatus::tryFrom($history->status)?->label() ?? $history->status }}</span><time class="angka text-tinta-pudar" datetime="{{ $history->created_at->toIso8601String() }}">{{ $history->created_at->translatedFormat('j M, H.i') }}</time></li>
            @endforeach
        </ol>
    </section>
</div>

@if ($order->status === OrderStatus::Pending->value)
    <form id="form-batal" method="POST" action="{{ route('customer.orders.cancel', $order) }}">@csrf @method('PATCH')</form>
    <x-ui.dialog id="batalkan" title="Batalkan pesanan ini?" confirm="Ya, batalkan" form="form-batal">Kurir tidak akan menjemput cucian untuk {{ $order->order_numbers }}. Anda bisa membuat pesanan baru kapan saja.</x-ui.dialog>
@endif
@endsection
