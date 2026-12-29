@php
    $onAccount = request()->routeIs('profile.*', 'customer.addresses.*');
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.partials.head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @unless (View::hasSection('modern'))
        <link rel="stylesheet" href="{{ asset('lama/customer/style.css') }}">
    @endunless
    @stack('styles')
</head>
<body class="max-lg:pb-[calc(4.5rem+env(safe-area-inset-bottom))]">
    @include('layouts.partials.skip-link')

    <header class="border-b border-garis bg-putih px-5 py-2.5 lg:hidden">
        <x-brand.logo :href="route('customer.dashboard')" />
    </header>

    <div class="lg:grid lg:grid-cols-[16rem_minmax(0,1fr)]">
    <aside class="sticky top-0 flex h-dvh flex-col bg-blau-tua max-lg:hidden">
        <a href="{{ route('customer.dashboard') }}" class="di-atas-blau mx-7 my-4 flex h-10">@include('filament.partials.brand')</a>
        @include('layouts.partials.sidebar-nav', ['home' => ['label' => 'Beranda', 'route' => 'customer.dashboard'], 'groups' => \App\Support\PanelMenu::customer()])
        @include('layouts.partials.sidebar-footer')
    </aside>

    <main id="konten" tabindex="-1" class="min-w-0 max-w-pelanggan px-5 py-8 outline-none md:px-8 lg:px-10">
        @if ($onAccount)
            <nav aria-label="Menu akun" class="mb-8 flex flex-wrap items-center gap-x-2 border-b border-garis pb-2 lg:hidden">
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

    </div>

    @include('layouts.partials.customer-bottom-nav')
    @stack('scripts')
</body>
</html>
