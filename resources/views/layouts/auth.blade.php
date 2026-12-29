<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.partials.head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="akun">
    @include('layouts.partials.skip-link')

    <div class="lembar">
        <header class="lebar di-atas-blau flex items-center py-4 text-putih">
            <x-brand.logo :href="route('/')" class="[&>span]:bg-putih [&>span]:text-blau" />
        </header>
        <div class="lebar isi">
            <main id="konten" tabindex="-1" class="petak w-full max-w-md outline-none sm:p-8">
                <h1 class="text-h1">@yield('heading', View::getSection('title'))</h1>
                @hasSection('intro')
                    <p class="mt-2">@yield('intro')</p>
                @endif
                <div class="mt-6">
                    @include('layouts.partials.feedback')
                    @yield('content')
                </div>
                @hasSection('below')
                    <div class="mt-5 border-t border-garis pt-3 text-ui">@yield('below')</div>
                @endif
            </main>
        </div>
        <div class="kain-samping" aria-hidden="true"><div class="lipatan-besar"><i></i><i></i><i></i></div></div>
    </div>
</body>
</html>
