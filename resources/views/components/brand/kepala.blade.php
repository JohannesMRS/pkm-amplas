@props(['title', 'eyebrow' => null])

{{-- Petak pembuka halaman: sama di beranda dan semua halaman pelanggan. --}}
<header {{ $attributes->class('@container petak petak-blau di-atas-blau isolate flex min-h-48 flex-col overflow-hidden') }}>
    <x-brand.pita />
    @if ($eyebrow)
        <p class="max-w-[60%] text-ui text-bilas wrap-anywhere">{{ $eyebrow }}</p>
    @endif
    <h1 class="mt-16 max-w-[14ch] text-h1 {{ $eyebrow ? '@lg:mt-1' : '@lg:mt-0' }}">{{ $title }}</h1>
    <div class="mt-3 max-w-md text-bilas">{{ $slot }}</div>
    @isset($action)
        <div class="mt-auto pt-6">{{ $action }}</div>
    @endisset
</header>
