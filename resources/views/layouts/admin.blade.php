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

    @include('layouts.partials.mobile-header', ['home' => route('admin.dashboard'), 'openMenu' => "\$dispatch('open-dialog', 'menu-admin')"])

    <dialog id="menu-admin" aria-label="Menu admin" x-data
            x-on:open-dialog.window="$event.detail === $el.id && $el.showModal()"
            x-on:click="$event.target === $el && $el.close()"
            class="panel-menu m-0 h-dvh max-h-none w-72 max-w-[85vw] bg-blau-tua shadow-overlay backdrop:bg-tinta/60 lg:hidden">
        <div class="flex h-full flex-col">
            <div class="flex items-center">
                <a href="{{ route('admin.dashboard') }}" class="di-atas-blau my-4 ml-7 flex h-10 shrink-0">@include('filament.partials.brand')</a>
                @include('layouts.partials.close-menu', ['closeMenu' => "\$el.closest('dialog').close()"])
            </div>
            @include('layouts.partials.sidebar-nav', ['home' => ['label' => 'Dashboard', 'route' => 'admin.dashboard'], 'groups' => \App\Support\PanelMenu::admin()])
            @include('layouts.partials.sidebar-footer')
        </div>
    </dialog>

    <div class="lg:grid lg:grid-cols-[16rem_minmax(0,1fr)]">
        <aside data-menu-sisi class="sticky top-0 flex h-dvh flex-col bg-blau-tua max-lg:hidden">
            <a href="{{ route('admin.dashboard') }}" class="di-atas-blau mx-7 my-4 flex h-10">@include('filament.partials.brand')</a>
            @include('layouts.partials.sidebar-nav', ['home' => ['label' => 'Dashboard', 'route' => 'admin.dashboard'], 'groups' => \App\Support\PanelMenu::admin()])
            @include('layouts.partials.sidebar-footer')
        </aside>

        <main id="konten" tabindex="-1" class="min-w-0 max-w-admin p-5 outline-none lg:p-6">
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
