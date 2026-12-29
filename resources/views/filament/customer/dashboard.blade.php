@php
    use App\Support\Rupiah;
@endphp

<x-filament-panels::page>
    <div class="bento">
        @if ($current)
            <x-order.hero :order="$current" :eyebrow="'Halo, '.auth()->user()->name" class="md:col-span-12 xl:col-span-8 xl:row-span-2">
                <x-ui.button variant="text" :href="route('customer.orders.show', $current)" class="-ml-2">Lihat detail pesanan</x-ui.button>
            </x-order.hero>
        @else
            <x-brand.kepala title="Belum ada cucian yang berjalan" :eyebrow="'Halo, '.auth()->user()->name" class="md:col-span-12 xl:col-span-8 xl:row-span-2">
                Pesan jemputan, lalu ikuti cucian Anda di sini sampai diantar kembali.
            </x-brand.kepala>
        @endif

        <section aria-labelledby="judul-jemput" class="petak petak-kunyit flex flex-col items-start justify-between gap-6 md:col-span-6 xl:col-span-4">
            <div>
                <h2 id="judul-jemput" class="text-h2">{{ $current ? 'Ada cucian lagi?' : 'Ada cucian kotor?' }}</h2>
                <p class="mt-1 text-ui">Pilih layanan dan tanggal, kami yang menjemput.</p>
            </div>
            <x-ui.button :href="route('customer.orders.create')" icon="plus">Buat pesanan</x-ui.button>
        </section>

        <section aria-labelledby="judul-tagihan" class="petak petak-nota flex flex-col md:col-span-6 xl:col-span-4 xl:row-span-2">
            <h2 id="judul-tagihan" class="border-b-2 border-tinta pb-3 text-h3">Tagihan</h2>
            @if ($bills->isEmpty())
                <p class="py-4 text-ui text-tinta-pudar">Tidak ada yang perlu dibayar.</p>
            @else
                <ul>
                    @foreach ($bills as $bill)
                        <li class="border-b border-dashed border-garis-kontrol">
                            <a href="{{ route('customer.orders.show', $bill) }}" class="flex min-h-14 flex-wrap items-center justify-between gap-x-4 py-2 text-ui hover:text-blau">
                                <span><span class="angka block text-caption text-tinta-pudar">{{ $bill->order_numbers }}</span><span class="angka font-semibold">{{ Rupiah::format($bill->total_price) }}</span>@if ($bill->proofRejectionReason())<span class="block font-semibold text-bata">Bukti ditolak, kirim ulang</span>@endif</span>
                                <span class="flex items-center gap-1 font-semibold text-blau">Bayar<x-ui.icon name="arrow-right" class="size-4" /></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p class="flex flex-wrap items-baseline justify-between gap-x-4 pt-4"><span class="text-ui font-semibold">Total</span><span class="angka font-judul text-h2">{{ Rupiah::format($bills->sum('total_price')) }}</span></p>
            @endif
            @if ($inReview > 0)
                <p class="mt-3 flex items-start gap-2 text-ui text-tinta-pudar"><x-ui.icon name="clock" class="mt-0.5" />Bukti sedang dicek untuk {{ $inReview }} pesanan.</p>
            @endif
        </section>

        <section aria-labelledby="judul-alamat" class="petak petak-bilas flex flex-col md:col-span-6 xl:col-span-4">
            <x-ui.icon name="map-pin" class="size-6 text-blau" />
            <h2 id="judul-alamat" class="mt-3 text-h3">Alamat jemput</h2>
            @if ($address)
                <p class="mt-1 line-clamp-3 text-ui wrap-anywhere"><strong class="font-semibold">{{ $address->label }}.</strong> {{ $address->full_address }}</p>
                <a href="{{ route('customer.addresses.index') }}" class="mt-auto flex min-h-11 items-center gap-1.5 pt-2 text-ui font-semibold text-blau hover:text-blau-tua">Ubah alamat<x-ui.icon name="arrow-right" class="size-4" /></a>
            @else
                <p class="mt-1 text-ui">Isi alamat agar kurir tahu ke mana harus menjemput.</p>
                <a href="{{ route('customer.addresses.index') }}" class="mt-auto flex min-h-11 items-center gap-1.5 pt-2 text-ui font-semibold text-blau hover:text-blau-tua">Tambah alamat jemput<x-ui.icon name="arrow-right" class="size-4" /></a>
            @endif
        </section>

        <section aria-labelledby="judul-lain" class="petak flex flex-col md:col-span-6 xl:col-span-4">
            @if ($others->isNotEmpty())
                <h2 id="judul-lain" class="text-h3">Pesanan lain yang berjalan</h2>
                <ul class="mt-2">
                    @foreach ($others->take(3) as $order)
                        <li class="border-t border-garis">
                            <a href="{{ route('customer.orders.show', $order) }}" class="flex min-h-12 flex-wrap items-center justify-between gap-2 py-2 hover:text-blau">
                                <span class="angka text-ui font-semibold">{{ $order->order_numbers }}</span><x-order.status :status="$order->status" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="angka-besar angka text-blau">{{ $completedCount }}</p>
                <h2 id="judul-lain" class="mt-3 text-h3">Cucian selesai</h2>
            @endif
            <a href="{{ route('customer.orders.index') }}" class="mt-auto flex min-h-11 items-center gap-1.5 pt-2 text-ui font-semibold text-blau hover:text-blau-tua">Lihat semua pesanan<x-ui.icon name="arrow-right" class="size-4" /></a>
        </section>
    </div>
</x-filament-panels::page>
