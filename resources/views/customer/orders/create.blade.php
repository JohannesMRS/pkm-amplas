@extends('layouts.customer')

@section('title', 'Buat pesanan')

@php
    use App\Enums\PricingType;
    use App\Support\Rupiah;

    $services = $products->flatten();
    $selected = (int) old('product_id', $services->first()?->id);
    $selectedAddress = (int) old('address_id', $addresses->first()?->id);
    $canOrder = $addresses->isNotEmpty() && $services->isNotEmpty();
@endphp

@section('content')
@if (! $canOrder)
    <div class="bento">
        <x-brand.kepala title="Buat pesanan" class="md:col-span-7 xl:col-span-8">Pilih layanan dan jadwal. Kurir menjemput dan menimbang cucian Anda.</x-brand.kepala>
        <section aria-labelledby="judul-syarat" class="petak petak-kunyit flex flex-col items-start justify-between gap-6 md:col-span-5 xl:col-span-4">
            @if ($addresses->isEmpty())
                <div><h2 id="judul-syarat" class="text-h2">Kami jemput di mana?</h2><p class="mt-1 text-ui">Simpan satu alamat dulu, lalu Anda bisa langsung memesan.</p></div>
                <x-ui.button :href="route('customer.addresses.index')" icon="map-pin">Tambah alamat jemput</x-ui.button>
            @else
                <div><h2 id="judul-syarat" class="text-h2">Layanan belum tersedia</h2><p class="mt-1 text-ui">Belum ada layanan yang dibuka. Coba lagi nanti.</p></div>
            @endif
        </section>
        <x-order.cara-kerja class="md:col-span-12" />
    </div>
@else
    <form method="POST" action="{{ route('customer.orders.store') }}"
          x-data="orderForm(@js(['url' => route('price.estimate'), 'product' => $selected, 'quantity' => old('estimated_quantity', ''), 'pickup' => old('pickup_date', today()->toDateString()), 'delivery' => old('delivery_date', today()->addDays(2)->toDateString()), 'services' => $services->mapWithKeys(fn ($product) => [$product->id => ['name' => $product->name, 'unit' => $product->unit, 'price' => $product->priceLabel(), 'base' => Rupiah::format($product->price), 'pieces' => $product->pricing_type === PricingType::Satuan]])]))"
          class="grid gap-3 xl:grid-cols-12">
        @csrf
        <div class="bento content-start xl:col-span-8">
            <x-brand.kepala title="Buat pesanan" class="md:col-span-12">Pilih layanan dan jadwal. Kurir menjemput dan menimbang cucian Anda.</x-brand.kepala>

            <section aria-labelledby="judul-layanan" class="petak md:col-span-12">
                <h2 id="judul-layanan" class="text-h2">Mau dicuci bagaimana?</h2>
                <div class="mt-5 grid gap-x-6 gap-y-6 md:grid-cols-2" id="product-id">
                    @foreach ($products as $type => $group)
                        <fieldset class="min-w-0">
                            <legend class="mb-2 font-judul text-h3">{{ PricingType::from($type)->label() }}</legend>
                            <div class="grid gap-2">
                                @foreach ($group as $product)
                                    <label class="pilihan">
                                        <input type="radio" name="product_id" value="{{ $product->id }}" x-model.number="product" @checked($selected === $product->id) required>
                                        <span class="min-w-0"><strong class="block font-semibold">{{ $product->name }}</strong><span class="angka text-ui text-tinta-pudar">{{ $product->priceLabel() }}@if ($product->description), {{ lcfirst($product->description) }}@endif</span></span>
                                    </label>
                                @endforeach
                            </div>
                            @if ($type === PricingType::Kiloan->value)
                                <p class="mt-2 text-caption text-tinta-pudar">Lebih dari {{ config('laundry.min_weight') }} kg ditambah {{ Rupiah::format(config('laundry.extra_rate_per_kg')) }} per kg.</p>
                            @endif
                        </fieldset>
                    @endforeach
                </div>
                <x-ui.field name="estimated_quantity" label="Perkiraan berat atau jumlah" hint="Kosongkan kalau belum tahu. Harga akhir mengikuti hasil timbangan." class="mt-6 max-w-sm">
                    <div class="flex items-center gap-3">
                        <x-ui.input inputmode="decimal" maxlength="10" autocomplete="off" :value="old('estimated_quantity')" x-model="quantity" class="angka" />
                        <span class="shrink-0 text-ui font-semibold" x-text="service.unit">{{ $services->firstWhere('id', $selected)?->unit }}</span>
                    </div>
                </x-ui.field>
            </section>

            <section aria-labelledby="judul-alamat" class="petak petak-bilas md:col-span-6">
                <h2 id="judul-alamat" class="text-h2">Jemput di mana?</h2>
                <fieldset class="mt-4 grid gap-2" id="address-id">
                    <legend class="sr-only">Alamat jemput</legend>
                    @foreach ($addresses as $address)
                        <label class="pilihan">
                            <input type="radio" name="address_id" value="{{ $address->id }}" @checked($selectedAddress === $address->id) required>
                            <span class="min-w-0"><strong class="block font-semibold">{{ $address->label }}</strong><span class="line-clamp-2 text-ui text-tinta-pudar wrap-anywhere">{{ $address->full_address }}</span></span>
                        </label>
                    @endforeach
                </fieldset>
                <a href="{{ route('customer.addresses.index') }}" class="mt-2 flex min-h-11 items-center gap-1.5 text-ui font-semibold text-blau hover:text-blau-tua">Kelola alamat<x-ui.icon name="arrow-right" class="size-4" /></a>
            </section>

            <section aria-labelledby="judul-waktu" class="petak petak-kunyit md:col-span-6">
                <h2 id="judul-waktu" class="text-h2">Kapan?</h2>
                <div class="mt-4 grid gap-4">
                    <x-ui.field name="pickup_date" label="Tanggal jemput" required><x-ui.input type="date" :min="today()->toDateString()" :value="old('pickup_date', today()->toDateString())" x-model="pickup" /></x-ui.field>
                    <x-ui.field name="delivery_date" label="Tanggal antar" required><x-ui.input type="date" :min="today()->toDateString()" :value="old('delivery_date', today()->addDays(2)->toDateString())" x-bind:min="pickup" x-model="delivery" /></x-ui.field>
                </div>
            </section>

            <section class="petak md:col-span-12">
                <x-ui.field name="note" label="Catatan untuk kurir"><x-ui.textarea maxlength="500" placeholder="Contoh: titip di satpam blok C">{{ old('note') }}</x-ui.textarea></x-ui.field>
            </section>
        </div>

        <aside aria-labelledby="judul-nota" class="petak petak-nota self-start xl:sticky xl:top-6 xl:col-span-4">
            <h2 id="judul-nota" class="border-b-2 border-tinta pb-3 text-h3">Perkiraan nota</h2>
            <dl class="text-ui">
                <div class="border-b border-dashed border-garis-kontrol py-3"><dt class="text-tinta-pudar">Layanan</dt><dd class="font-semibold" x-text="service.name">{{ $services->firstWhere('id', $selected)?->name }}</dd><dd class="angka text-tinta-pudar" x-text="service.price"></dd></div>
                <div class="flex flex-wrap justify-between gap-x-4 border-b border-dashed border-garis-kontrol py-3"><dt class="text-tinta-pudar">Dijemput</dt><dd class="font-semibold" x-text="tanggal(pickup)"></dd></div>
                <div class="flex flex-wrap justify-between gap-x-4 border-b border-dashed border-garis-kontrol py-3"><dt class="text-tinta-pudar">Diantar</dt><dd class="font-semibold" x-text="tanggal(delivery)"></dd></div>
                <div class="pt-4" aria-live="polite"><dt class="font-semibold" x-text="total ? 'Perkiraan total' : 'Mulai dari'">Mulai dari</dt><dd class="angka font-judul text-h1" x-text="total || service.base">{{ Rupiah::format($services->firstWhere('id', $selected)?->price ?? 0) }}</dd><dd class="text-ui" x-text="message"></dd></div>
            </dl>
            <x-ui.button class="mt-5 w-full">Kirim pesanan</x-ui.button>
            <p class="mt-3 text-caption text-tinta-pudar">Anda membayar setelah cucian ditimbang, bukan sekarang.</p>
        </aside>
    </form>
@endif
@endsection
