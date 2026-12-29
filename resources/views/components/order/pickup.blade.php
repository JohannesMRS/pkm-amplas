@props(['order'])

{{-- Yang dibutuhkan kurir dan petugas timbang: jadwal, layanan, alamat, kontak, catatan. --}}
<dl {{ $attributes->class('grid gap-x-8 gap-y-3 text-ui sm:grid-cols-2') }}>
    <div class="border-t border-garis-kontrol/40 pt-2.5"><dt class="text-tinta-pudar">Dijemput</dt><dd class="font-semibold">{{ $order->pickup_date->translatedFormat('l, j F Y') }}</dd></div>
    <div class="border-t border-garis-kontrol/40 pt-2.5"><dt class="text-tinta-pudar">Diantar</dt><dd class="font-semibold">{{ $order->delivery_date->translatedFormat('l, j F Y') }}</dd></div>
    @if ($order->product)
        <div class="border-t border-garis-kontrol/40 pt-2.5"><dt class="text-tinta-pudar">Layanan yang dipesan</dt><dd class="font-semibold">{{ $order->product->name }}@if ($order->estimated_quantity)<span class="angka block font-normal">Perkiraan {{ str_replace('.', ',', $order->estimated_quantity) }} {{ $order->product->unit }}</span>@endif</dd></div>
    @endif
    @if ($order->user->phone)
        <div class="border-t border-garis-kontrol/40 pt-2.5"><dt class="text-tinta-pudar">Nomor HP</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $order->user->phone) }}" class="angka inline-flex min-h-11 items-center font-semibold text-blau underline underline-offset-2">{{ $order->user->phone }}</a></dd></div>
    @endif
    @if ($order->pickup_address)
        <div class="border-t border-garis-kontrol/40 pt-2.5 sm:col-span-2">
            <dt class="text-tinta-pudar">Alamat</dt>
            <dd class="wrap-anywhere"><strong class="font-semibold">{{ $order->pickup_label }}.</strong> {{ $order->pickup_address }}</dd>
            @if ($order->pickup_latitude !== null && $order->pickup_longitude !== null)
                <dd><a href="https://www.google.com/maps?q={{ $order->pickup_latitude }},{{ $order->pickup_longitude }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-1.5 font-semibold text-blau hover:text-blau-tua"><x-ui.icon name="map-pin" />Buka di peta</a></dd>
            @endif
        </div>
    @endif
    @if ($order->note)
        <div class="border-t border-garis-kontrol/40 pt-2.5 sm:col-span-2"><dt class="text-tinta-pudar">Catatan</dt><dd class="whitespace-pre-line wrap-anywhere">{{ $order->note }}</dd></div>
    @endif
</dl>
