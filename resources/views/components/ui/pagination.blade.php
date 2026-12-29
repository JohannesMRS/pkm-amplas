@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" {{ $attributes->class('flex flex-wrap items-center justify-between gap-3 pt-6 text-ui') }}>
        <p class="angka text-tinta-pudar">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>
        <div class="flex gap-2">
            @unless ($paginator->onFirstPage())
                <x-ui.button :href="$paginator->previousPageUrl()" variant="secondary" icon="caret-left" rel="prev">Sebelumnya</x-ui.button>
            @endunless
            @if ($paginator->hasMorePages())
                <x-ui.button :href="$paginator->nextPageUrl()" variant="secondary" rel="next">Berikutnya</x-ui.button>
            @endif
        </div>
    </nav>
@endif
