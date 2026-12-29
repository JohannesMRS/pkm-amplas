<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.partials.head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('layouts.partials.skip-link')

    <div class="grid min-h-dvh lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)]">
        <div class="flex flex-col px-5 py-6 md:px-12">
            <x-brand.logo :href="route('/')" />
            <main id="konten" tabindex="-1" class="my-auto w-full max-w-md py-12 outline-none lg:ml-[12%]">
                <h1 class="mb-8 text-h1">@yield('heading', View::getSection('title'))</h1>
                @include('layouts.partials.feedback')
                @yield('content')
            </main>
        </div>
        <x-brand.lipatan class="max-lg:hidden" />
    </div>
</body>
</html>
