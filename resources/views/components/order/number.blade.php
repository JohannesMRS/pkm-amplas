@props(['value'])

{{-- Label cucian: tag berlubang yang dijepit di pakaian. --}}
<span {{ $attributes->class('angka inline-flex items-center gap-2 rounded-l-full rounded-r-nota border border-garis-kontrol bg-putih py-1 pl-2 pr-3 font-semibold whitespace-nowrap') }}>
    <span class="size-2.5 shrink-0 rounded-full border border-garis-kontrol bg-katun" aria-hidden="true"></span>{{ $value }}
</span>
