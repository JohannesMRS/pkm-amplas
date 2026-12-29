@props(['order', 'payment'])

{{-- Bukti transfer: gambar tampil langsung, PDF berupa tautan. --}}
<div {{ $attributes->class('min-w-0 self-start rounded-2xl bg-putih p-4') }}>
    @if ($payment?->proof && \App\Models\Payment::proofDisk($payment->proof))
        <a href="{{ route('orders.proof', $order) }}" target="_blank" rel="noopener" class="grid gap-2 text-ui font-semibold text-blau hover:text-blau-tua">
            @if ($payment->proofIsImage())
                <img src="{{ route('orders.proof', $order) }}" alt="Bukti transfer {{ $order->order_numbers }}" loading="lazy" class="h-64 w-full rounded-kontrol bg-netral-muda object-contain">
            @endif
            <span class="flex min-h-11 items-center gap-2"><x-ui.icon name="eye" />{{ $payment->proofIsImage() ? 'Buka ukuran penuh' : 'Buka bukti PDF' }}</span>
        </a>
    @else
        <p class="flex items-start gap-2 text-ui text-tinta-pudar"><x-ui.icon name="tray" class="mt-0.5" />{{ $payment?->proof ? 'File bukti tidak ditemukan. Minta pelanggan mengirim ulang.' : 'Belum ada bukti transfer.' }}</p>
    @endif
</div>
