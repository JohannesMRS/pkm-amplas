@props(['href' => '/'])

<a href="{{ $href }}" {{ $attributes->class('inline-flex min-h-11 items-center gap-2.5 font-judul text-lg font-bold leading-none') }}>
    <span aria-hidden="true" class="grid h-9 w-10 place-items-center rounded-r-nota rounded-l-full bg-blau pl-1 text-base text-putih">{{ config('laundry.monogram') }}</span>
    {{ config('laundry.name') }}
</a>
