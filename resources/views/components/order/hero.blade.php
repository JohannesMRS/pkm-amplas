@props(['order', 'eyebrow' => null, 'title' => null])

@php
    use App\Enums\OrderStatus;

    $status = OrderStatus::from($order->status);
    $title ??= match ($status) {
        OrderStatus::Completed => 'Cucian Anda sudah selesai',
        OrderStatus::Canceled => 'Pesanan ini dibatalkan',
        default => 'Cucian Anda '.lcfirst($status->label()),
    };
    $isWaiting = in_array($status, [OrderStatus::Pending, OrderStatus::Canceled], true);
@endphp

{{-- Petak status cucian: kalimat status di atas kain, jejak cucian di bidang putih. --}}
<section aria-labelledby="judul-cucian" {{ $attributes->class('petak petak-blau di-atas-blau isolate flex flex-col overflow-hidden') }}>
    <x-brand.pita />
    @if ($eyebrow)
        <p class="max-w-[60%] text-ui text-bilas wrap-anywhere">{{ $eyebrow }}</p>
    @endif
    <h1 id="judul-cucian" class="mt-16 max-w-[14ch] text-h1 wrap-anywhere {{ $eyebrow ? 'sm:mt-1' : 'sm:mt-0' }}">{{ $title }}</h1>
    <dl class="mt-6 mb-8 flex flex-wrap gap-x-10 gap-y-4 text-ui">
        <div>
            <dt class="text-bilas">{{ $isWaiting ? 'Jadwal jemput' : 'Jadwal antar' }}</dt>
            <dd class="font-judul text-h3">{{ ($isWaiting ? $order->pickup_date : $order->delivery_date)->translatedFormat('l, j F') }}</dd>
        </div>
        <div><dt class="text-bilas">Nomor pesanan</dt><dd class="mt-1 text-tinta"><x-order.number :value="$order->order_numbers" /></dd></div>
    </dl>
    <div class="-mx-5 mt-auto -mb-5 rounded-tl-[2.5rem] bg-putih p-5 pt-7 text-tinta md:-mx-6 md:-mb-6 md:p-6 md:pt-8 md:pl-8">
        <x-order.track :order="$order" />
        @if ($slot->isNotEmpty())
            <div class="mt-3">{{ $slot }}</div>
        @endif
    </div>
</section>
