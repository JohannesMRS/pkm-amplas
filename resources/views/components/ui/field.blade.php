@props(['name', 'label', 'hint' => null, 'required' => false, 'bag' => 'default'])

@php($field = new \App\Support\FieldState($name, $errors ?? null, $bag, $hint))

<div {{ $attributes->class('grid gap-1.5') }}>
    <label for="{{ $field->id }}" class="text-ui font-semibold">
        {{ $label }}@unless ($required) <span class="font-normal text-tinta-pudar">(opsional)</span>@endunless
    </label>

    {{ $slot }}

    @if ($hint)
        <p id="{{ $field->id }}-hint" class="text-caption text-tinta-pudar">{{ $hint }}</p>
    @endif

    @if ($field->error)
        <p id="{{ $field->id }}-error" class="flex items-start gap-1.5 text-caption font-medium text-bata">
            <x-ui.icon name="warning-circle" class="size-4 mt-0.5" />{{ $field->error }}
        </p>
    @endif
</div>
