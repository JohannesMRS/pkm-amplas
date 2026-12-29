<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.partials.head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @unless (View::hasSection('modern'))
        <link rel="stylesheet" href="{{ asset('lama/admin/style.css') }}">
    @endunless
    @stack('styles')
</head>
<body class="rapat">
    @include('layouts.partials.skip-link')

    <header x-data class="flex items-center justify-between border-b border-garis bg-putih px-5 py-2 lg:hidden">
        <x-brand.logo :href="route('admin.dashboard')" />
        <x-ui.button type="button" variant="secondary" icon="list" aria-haspopup="dialog" x-on:click="$dispatch('open-dialog', 'menu-admin')">Menu</x-ui.button>
    </header>

    <dialog id="menu-admin" aria-label="Menu admin" x-data
            x-on:open-dialog.window="$event.detail === $el.id && $el.showModal()"
            x-on:click="$event.target === $el && $el.close()"
            class="m-0 h-dvh max-h-none w-72 max-w-[85vw] bg-blau-tua shadow-overlay backdrop:bg-tinta/60 lg:hidden">
        <div class="flex h-full flex-col">
            <x-ui.button type="button" variant="secondary" icon="x" class="m-4 self-end" x-on:click="$root.close()">Tutup</x-ui.button>
            @include('layouts.partials.sidebar-nav', ['home' => ['label' => 'Dashboard', 'route' => 'admin.dashboard'], 'groups' => \App\Support\PanelMenu::admin()])
            @include('layouts.partials.sidebar-footer')
        </div>
    </dialog>

    <div class="lg:grid lg:grid-cols-[16rem_minmax(0,1fr)]">
        <aside class="sticky top-0 flex h-dvh flex-col bg-blau-tua max-lg:hidden">
            <a href="{{ route('admin.dashboard') }}" class="di-atas-blau mx-7 my-4 flex h-10">@include('filament.partials.brand')</a>
            @include('layouts.partials.sidebar-nav', ['home' => ['label' => 'Dashboard', 'route' => 'admin.dashboard'], 'groups' => \App\Support\PanelMenu::admin()])
            @include('layouts.partials.sidebar-footer')
        </aside>

        <main id="konten" tabindex="-1" class="min-w-0 max-w-admin px-5 py-6 outline-none lg:px-10 lg:py-8">
            @if (config('laundry.is_placeholder'))
                <x-ui.notice tone="kunyit" class="mb-6"><strong>Data usaha belum diisi.</strong> Rekening, WhatsApp, dan alamat cabang masih contoh.</x-ui.notice>
            @endif

            @include('layouts.partials.feedback')
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
