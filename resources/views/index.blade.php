@php
    use App\Enums\PricingType;
    use App\Support\Rupiah;

    $services = $products->flatten();
    $first = $services->first();
    $minWeight = config('laundry.min_weight');
    $whatsapp = config('laundry.whatsapp');
    $steps = [
        'jemput' => ['Kami jemput', 'Pilih layanan, alamat, dan tanggal. Kurir datang ke tempat Anda.'],
        'timbang' => ['Kami timbang', 'Cucian ditimbang, lalu harga pastinya muncul di nota Anda.'],
        'cuci' => ['Kami cuci', 'Cucian dikerjakan sesuai layanan pilihan Anda. Prosesnya bisa dipantau dari akun.'],
        'antar' => ['Kami antar', 'Cucian kembali ke rumah pada tanggal yang Anda pilih.'],
    ];
@endphp
@section('title', 'Cucian dijemput, dicuci, diantar kembali')
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.partials.head')
    <meta name="description" content="{{ config('laundry.name') }} menjemput, menimbang, mencuci, dan mengantar kembali cucian kiloan dan satuan sejak {{ config('laundry.since') }}.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <noscript><style>.bilah.sembunyi { visibility: visible; translate: -50% 0; }</style></noscript>
</head>
<body class="landing">
    @include('layouts.partials.skip-link')

    <main>
    <div class="cerita">
        <svg id="pita-kain" class="pita-kain" aria-hidden="true" focusable="false"><path /></svg>

        <header id="atas" class="pembuka di-atas-blau">
            <div class="lebar relative z-3 flex items-center justify-between py-4">
                <x-brand.logo :href="route('/')" class="[&>span]:bg-putih [&>span]:text-blau" />
                @auth
                    <a class="tautan" href="{{ route('dashboard') }}">Buka akun</a>
                @else
                    <a class="tautan" href="{{ route('login') }}">Masuk</a>
                @endauth
            </div>
            <div class="lebar isi">
                <h1><span class="block">Cucian beres,</span> <span class="block">hari kembali</span> <span class="block">lapang.</span></h1>
                <p class="mt-7 max-w-md text-lg text-bilas">Laundry kiloan dan satuan. Kami jemput, timbang, cuci, lalu antar kembali ke rumah Anda.</p>
                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2" data-tanpa-bilah>
                    <a href="{{ $orderUrl }}" data-pesan class="tombol tombol-kunyit">{{ $orderLabel }}</a>
                    <a href="#harga" class="tautan">Lihat harga</a>
                </div>
            </div>
            <div class="lipatan-besar" aria-hidden="true"><i></i><i></i><i></i></div>
        </header>

        <div id="konten" tabindex="-1" class="outline-none">
            <section id="cara" class="cara lebar" aria-labelledby="judul-cara">
                <h2 id="judul-cara" class="text-h1">Dari pintu rumah, kembali ke pintu rumah.</h2>
                <ol class="langkah">
                    @foreach ($steps as $name => [$step, $text])
                        <li>
                            <div><h3>{{ $step }}</h3><p class="mt-4 max-w-md text-lg">{{ $text }}</p></div>
                            <x-landing.ilustrasi :name="$name" />
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>
    </div>

    <section id="harga" class="harga" aria-labelledby="judul-harga">
        @if ($services->isEmpty())
            <div class="lebar">
                <h2 id="judul-harga" class="text-h1">Daftar harga sedang disiapkan.</h2>
                <p class="mt-3 max-w-md text-lg">Belum ada layanan yang dibuka. Coba lihat lagi nanti.</p>
            </div>
        @else
            <div class="lebar" x-data="priceNote(@js(['url' => route('price.estimate'), 'product' => $first->id, 'minWeight' => $minWeight, 'services' => $services->mapWithKeys(fn ($product) => [$product->id => ['name' => $product->name, 'unit' => $product->unit, 'price' => $product->priceLabel(), 'base' => Rupiah::format($product->price), 'pieces' => $product->pricing_type === PricingType::Satuan]])]))">
                <h2 id="judul-harga" class="text-h1">Pilih layanan, lihat harganya.</h2>
                <div class="mt-10 grid items-start gap-x-24 gap-y-10 lg:grid-cols-[7fr_5fr]">
                    <div class="grid min-w-0 gap-10">
                        @foreach ($products as $type => $group)
                            <fieldset class="min-w-0">
                                <legend class="font-judul text-h3">{{ PricingType::from($type)->label() }}</legend>
                                <p class="mb-2 text-ui">
                                    @if ($type === PricingType::Kiloan->value)
                                        Harga sampai {{ $minWeight }} kg. Lebih dari itu ditambah {{ Rupiah::format(config('laundry.extra_rate_per_kg')) }} per kg.
                                    @else
                                        Harga untuk setiap {{ $group->pluck('unit')->unique()->join(' atau ') }}.
                                    @endif
                                </p>
                                @foreach ($group as $product)
                                    <label class="layanan">
                                        <input type="radio" name="layanan" value="{{ $product->id }}" x-model.number="product" @checked($product->is($first))>
                                        <span class="min-w-0"><strong class="block wrap-anywhere">{{ $product->name }}</strong>@if ($product->description)<span class="block text-caption wrap-anywhere">{{ $product->description }}</span>@endif</span>
                                        <span class="titik" aria-hidden="true"></span>
                                        <strong class="angka whitespace-nowrap">{{ Rupiah::format($product->price) }}</strong>
                                    </label>
                                @endforeach
                            </fieldset>
                        @endforeach
                    </div>

                    <div class="petak petak-nota lg:sticky lg:top-6">
                        <h3 class="border-b-2 border-tinta pb-3 text-h3">Perkiraan nota</h3>
                        <dl class="text-ui">
                            <div class="flex justify-between gap-4 border-b border-dashed border-garis-kontrol py-3"><dt>Layanan</dt><dd class="text-right font-semibold wrap-anywhere" x-text="service.name">{{ $first->name }}</dd></div>
                            <div class="flex justify-between gap-4 border-b border-dashed border-garis-kontrol py-3"><dt>Harga</dt><dd class="angka text-right font-semibold" x-text="service.price">{{ $first->priceLabel() }}</dd></div>
                        </dl>
                        <div class="py-4" x-cloak>
                            <label for="jumlah" class="mb-2 block font-semibold" x-text="service.pieces ? 'Berapa ' + service.unit + '?' : 'Berapa berat?'">Berapa berat?</label>
                            <div class="flex items-center gap-2">
                                <button type="button" class="tombol-geser" aria-label="Kurangi" x-on:click="step(-1)">−</button>
                                <input id="jumlah" class="kontrol angka w-20! text-center font-semibold" inputmode="decimal" maxlength="10" autocomplete="off" aria-describedby="keterangan-harga" x-model="quantity" x-bind:aria-invalid="error !== ''">
                                <button type="button" class="tombol-geser" aria-label="Tambah" x-on:click="step(1)">+</button>
                                <span class="font-semibold" x-text="service.unit">{{ $first->unit }}</span>
                            </div>
                        </div>
                        <div aria-live="polite" class="transition-opacity" x-bind:class="loading && 'opacity-60'">
                            <p>Perkiraan total</p>
                            <p class="angka font-judul text-h1" x-text="total">{{ Rupiah::format($first->price) }}</p>
                            <p id="keterangan-harga" class="text-ui" x-text="note"></p>
                        </div>
                        <a href="{{ $orderUrl }}" data-pesan class="tombol tombol-utama mt-5 w-full">{{ $orderLabel }}</a>
                        <p class="mt-3 text-caption text-tinta-pudar">Harga pasti mengikuti hasil timbangan. Anda membayar setelah cucian ditimbang.</p>
                    </div>
                </div>
            </div>
        @endif
    </section>

    <section id="tentang" class="lebar py-[clamp(5rem,11vw,10rem)]" aria-labelledby="judul-tentang">
        <h2 id="judul-tentang" class="sr-only">Tentang kami</h2>
        <p class="fakta">Sejak <strong>{{ config('laundry.since') }}</strong>, kami sudah mengerjakan <strong>{{ config('laundry.stats.orders') }} pesanan</strong> dengan nilai <strong>{{ config('laundry.stats.rating') }} dari 5</strong>.</p>
    </section>

    <section id="cabang" class="bg-bilas py-[clamp(4rem,8vw,7rem)]" aria-labelledby="judul-cabang">
        <div class="lebar">
            <h2 id="judul-cabang" class="text-h1">{{ count(config('laundry.branches')) }} cabang</h2>
            <ul class="mt-8 border-t-2 border-tinta">
                @foreach (config('laundry.branches') as $branch)
                    <li class="grid items-baseline gap-x-8 gap-y-1 border-b border-garis-kontrol py-6 md:grid-cols-[4fr_5fr_4fr]">
                        <h3 class="text-h3">{{ $branch['name'] }}</h3>
                        <p>{{ $branch['address'] }}</p>
                        <p class="angka">{{ $branch['hours'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    </main>

    <footer class="penutup di-atas-blau bg-blau-tua pt-[clamp(4rem,9vw,8rem)] pb-16 text-putih">
        <div class="lebar">
            <h2>Keranjang cucian sudah penuh?</h2>
            <a href="{{ $orderUrl }}" data-pesan data-tanpa-bilah class="tombol tombol-kunyit mt-8">{{ $orderLabel }}</a>
            <div class="mt-20 flex flex-wrap items-start justify-between gap-x-16 gap-y-6 border-t border-bilas/40 pt-6 text-ui text-bilas">
                <x-brand.logo href="#atas" class="text-putih [&>span]:bg-putih [&>span]:text-blau" />
                <div>
                    <p>WhatsApp</p>
                    @if ($whatsapp['url'] && ! config('laundry.is_placeholder'))
                        <a class="tautan angka text-putih" href="{{ $whatsapp['url'] }}">{{ $whatsapp['display'] }}</a>
                    @else
                        <p class="angka font-semibold text-putih">{{ $whatsapp['display'] }}</p>
                    @endif
                </div>
            </div>
        </div>
    </footer>

    <nav class="bilah sembunyi di-atas-blau" aria-label="Menu utama">
        <a href="#harga">Harga</a>
        <a href="#cara">Cara kerja</a>
        <a href="#cabang">Cabang</a>
        <a href="{{ $orderUrl }}" data-pesan>{{ auth()->user()?->role === 'admin' ? 'Dashboard' : 'Pesan' }}</a>
    </nav>
</body>
</html>
