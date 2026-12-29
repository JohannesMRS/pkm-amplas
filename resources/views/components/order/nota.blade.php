@props(['lines' => [], 'total' => null, 'title' => 'Nota', 'number' => null])

@php
    use App\Support\Rupiah;

    $quantity = fn ($value) => rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',');
@endphp

<section {{ $attributes->class('rounded-nota border border-garis bg-putih p-6') }}>
    <header class="flex flex-wrap items-baseline justify-between gap-2 border-b-2 border-tinta pb-3">
        <h2 class="text-h3">{{ $title }}</h2>
        @if ($number)
            <span class="angka text-caption text-tinta-pudar">{{ $number }}</span>
        @endif
    </header>

    @if ($lines)
        <ul>
            @foreach ($lines as $line)
                <li class="flex items-baseline justify-between gap-4 border-b border-dashed border-garis-kontrol py-3 text-ui">
                    <span class="min-w-0">{{ $line['name'] }}<span class="angka block text-caption text-tinta-pudar">{{ $quantity($line['quantity']) }} {{ $line['unit'] }}</span></span>
                    <span class="angka shrink-0 font-medium">{{ Rupiah::format($line['subtotal']) }}</span>
                </li>
            @endforeach
        </ul>
    @endif

    {{ $slot }}

    <p class="flex flex-wrap items-baseline justify-between gap-x-4 pt-4">
        <span class="text-ui font-semibold">Total</span>
        @if ($total === null)
            <span class="text-ui text-tinta-pudar">Menunggu ditimbang</span>
        @else
            <span class="angka font-judul text-h2">{{ Rupiah::format($total) }}</span>
        @endif
    </p>
</section>
