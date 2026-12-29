@props(['status'])

@php($status = $status instanceof \App\Enums\PaymentStatus ? $status : \App\Enums\PaymentStatus::from($status))

<span {{ $attributes->class("inline-flex items-center gap-1.5 rounded-nota px-2 py-1 text-caption font-semibold nada-{$status->tone()}") }}>
    <x-ui.icon :name="$status->icon()" class="size-4" />{{ $status->label() }}
</span>
