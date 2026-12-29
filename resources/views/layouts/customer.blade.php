@php
    $onAccount = request()->routeIs('profile.*', 'customer.addresses.*');
    $menu = [
        ['label' => 'Beranda', 'icon' => 'house', 'route' => 'customer.dashboard', 'active' => request()->routeIs('customer.dashboard')],
        ['label' => 'Pesan', 'icon' => 'plus', 'route' => 'customer.orders.create', 'active' => request()->routeIs('customer.orders.create')],
        ['label' => 'Pesanan', 'icon' => 'receipt', 'route' => 'customer.orders.index', 'active' => request()->routeIs('customer.orders.index', 'customer.orders.show')],
        ['label' => 'Akun', 'icon' => 'user', 'route' => 'profile.edit', 'active' => $onAccount],
    ];
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.partials.head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @unless (View::hasSection('modern'))
        <link rel="stylesheet" href="{{ asset('customer/style.css') }}">
    @endunless
    @stack('styles')
</head>
<body class="max-md:pb-[calc(4.5rem+env(safe-area-inset-bottom))]">
    @include('layouts.partials.skip-link')

    <header class="border-b border-garis bg-putih">
        <div class="mx-auto flex max-w-pelanggan items-center justify-between gap-8 px-5 md:px-8">
            <x-brand.logo :href="route('customer.dashboard')" class="my-2.5" />
            <nav aria-label="Menu utama" class="flex gap-6 self-stretch max-md:hidden">
                @foreach ($menu as $item)
                    <a href="{{ route($item['route']) }}" @if ($item['active']) aria-current="page" @endif
                       class="flex items-center border-b-2 border-transparent pt-0.5 text-ui font-medium hover:text-blau aria-[current=page]:border-blau aria-[current=page]:font-semibold aria-[current=page]:text-blau">{{ $item['label'] }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main id="konten" tabindex="-1" class="mx-auto max-w-pelanggan px-5 py-8 outline-none md:px-8 md:py-12">
        @if ($onAccount)
            <nav aria-label="Menu akun" class="mb-8 flex flex-wrap items-center gap-x-2 border-b border-garis pb-2">
                @foreach (['Profil' => 'profile.edit', 'Alamat' => 'customer.addresses.index'] as $label => $route)
                    <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif
                       class="flex min-h-11 items-center rounded-kontrol px-3 text-ui font-medium hover:text-blau aria-[current=page]:bg-bilas aria-[current=page]:font-semibold aria-[current=page]:text-blau">{{ $label }}</a>
                @endforeach
                <div class="ml-auto">@include('layouts.partials.logout')</div>
            </nav>
        @endif

        @include('layouts.partials.feedback')
        @yield('content')
    </main>

    <nav aria-label="Menu bawah" class="fixed inset-x-0 bottom-0 z-20 border-t border-garis bg-putih pb-[env(safe-area-inset-bottom)] md:hidden">
        <ul class="grid grid-cols-4">
            @foreach ($menu as $item)
                <li>
                    <a href="{{ route($item['route']) }}" @if ($item['active']) aria-current="page" @endif
                       class="flex min-h-18 flex-col items-center justify-center gap-1 border-t-2 border-transparent text-caption font-medium text-tinta-pudar aria-[current=page]:border-blau aria-[current=page]:font-semibold aria-[current=page]:text-blau">
                        <x-ui.icon :name="$item['icon']" class="size-6" />{{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
    @stack('scripts')
</body>
</html>
