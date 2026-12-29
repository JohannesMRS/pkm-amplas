@props(['tone' => 'blau', 'icon' => null])

@php($icon ??= match ($tone) { 'daun' => 'check', 'blau' => 'info', default => 'warning-circle' })

<div {{ $attributes->class("flex items-start gap-3 rounded-nota px-4 py-3 text-ui nada-{$tone}") }}>
    <x-ui.icon :name="$icon" class="mt-0.5" />
    <div class="min-w-0">{{ $slot }}</div>
</div>
