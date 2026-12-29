<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.partials.head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @unless (View::hasSection('modern'))
        <link rel="stylesheet" href="{{ asset('admin/style.css') }}">
    @endunless
    @stack('styles')
</head>
<body class="rapat">
    @include('layouts.partials.skip-link')

    <header x-data class="flex items-center justify-between border-b border-garis bg-putih px-5 py-2 md:hidden">
        <x-brand.logo :href="route('admin.dashboard')" />
        <x-ui.button type="button" variant="secondary" icon="list" aria-haspopup="dialog" x-on:click="$dispatch('open-dialog', 'menu-admin')">Menu</x-ui.button>
    </header>

    <dialog id="menu-admin" aria-label="Menu admin" x-data
            x-on:open-dialog.window="$event.detail === $el.id && $el.showModal()"
            x-on:click="$event.target === $el && $el.close()"
            class="m-0 h-dvh max-h-none w-72 max-w-[85vw] bg-putih text-tinta shadow-overlay backdrop:bg-tinta/60 md:hidden">
        <div class="flex min-h-full flex-col p-4">
            <x-ui.button type="button" variant="secondary" icon="x" class="mb-4 self-end" x-on:click="$root.close()">Tutup</x-ui.button>
            <nav aria-label="Menu utama">@include('layouts.partials.admin-nav', ['ringkas' => false])</nav>
            <div class="mt-auto border-t border-garis pt-3">@include('layouts.partials.logout')</div>
        </div>
    </dialog>

    <div class="md:grid md:grid-cols-[7rem_minmax(0,1fr)] lg:grid-cols-[15rem_minmax(0,1fr)]">
        <aside class="sticky top-0 flex h-dvh flex-col overflow-y-auto border-r border-garis bg-putih p-3 max-md:hidden lg:p-4">
            <x-brand.logo :href="route('admin.dashboard')" class="mb-5 md:max-lg:flex-col md:max-lg:text-center md:max-lg:text-caption" />
            <nav aria-label="Menu utama">@include('layouts.partials.admin-nav', ['ringkas' => true])</nav>
            <div class="mt-auto border-t border-garis pt-3">
                <p class="px-3 text-caption text-tinta-pudar wrap-anywhere">{{ auth()->user()->name }}</p>
                @include('layouts.partials.logout', ['class' => 'md:max-lg:gap-2 md:max-lg:px-2 md:max-lg:text-caption'])
            </div>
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
