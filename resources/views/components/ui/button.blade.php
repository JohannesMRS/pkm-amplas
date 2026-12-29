@props(['variant' => 'primary', 'href' => null, 'type' => 'submit', 'icon' => null])

@php
    $class = 'tombol '.match ($variant) {
        'secondary' => 'tombol-sekunder',
        'text' => 'tombol-teks',
        'danger' => 'tombol-bahaya',
        default => 'tombol-utama',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($class) }}>@if ($icon)<x-ui.icon :name="$icon" />@endif{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($class) }}>@if ($icon)<x-ui.icon :name="$icon" />@endif{{ $slot }}</button>
@endif
