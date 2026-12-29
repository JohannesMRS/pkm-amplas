<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.partials.head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @include('layouts.partials.skip-link')

    <header class="border-b border-garis">
        <div class="mx-auto flex max-w-publik flex-wrap items-center justify-between gap-x-8 px-5 py-3 md:px-8">
            <x-brand.logo :href="route('/')" />
            <nav aria-label="Akun" class="flex items-center gap-1 sm:gap-3">
                @auth
                    <x-ui.button :href="route('dashboard')">Buka akun</x-ui.button>
                @else
                    <x-ui.button :href="route('login')" variant="text" class="no-underline">Masuk</x-ui.button>
                    <x-ui.button :href="route('register')" class="max-sm:hidden">Daftar</x-ui.button>
                @endauth
            </nav>
        </div>
    </header>

    <main id="konten" tabindex="-1" class="outline-none">@yield('content')</main>

    <footer class="di-atas-blau bg-blau-tua text-putih">
        <div class="mx-auto grid max-w-publik gap-x-8 gap-y-10 px-5 py-16 md:grid-cols-12 md:px-8">
            <div class="md:col-span-5">
                <p class="font-judul text-h2">{{ config('laundry.name') }}</p>
                <p class="mt-2 text-bilas">Melayani laundry kiloan dan satuan sejak {{ config('laundry.since') }}.</p>
                <p class="mt-6 text-caption text-bilas">WhatsApp</p>
                @if (config('laundry.whatsapp.url') && ! config('laundry.is_placeholder'))
                    <a class="angka inline-flex min-h-11 items-center font-semibold underline underline-offset-4" href="{{ config('laundry.whatsapp.url') }}">{{ config('laundry.whatsapp.display') }}</a>
                @else
                    <p class="angka font-semibold">{{ config('laundry.whatsapp.display') }}</p>
                @endif
            </div>
            <ul class="grid gap-6 sm:grid-cols-3 md:col-span-7">
                @foreach (config('laundry.branches') as $branch)
                    <li class="border-t border-bilas pt-3 text-ui">
                        <p class="font-semibold">{{ $branch['name'] }}</p>
                        <p class="mt-1 text-bilas">{{ $branch['address'] }}</p>
                        <p class="text-bilas">{{ $branch['hours'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
