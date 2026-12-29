@props(['title', 'icon' => 'tray'])

<div {{ $attributes->class('border-y border-garis py-12') }}>
    <x-ui.icon :name="$icon" class="size-8 text-blau" />
    <p class="mt-3 font-judul text-h3">{{ $title }}</p>
    <div class="mt-1 max-w-prose text-tinta-pudar">{{ $slot }}</div>
    @isset($action)
        <div class="mt-4">{{ $action }}</div>
    @endisset
</div>
