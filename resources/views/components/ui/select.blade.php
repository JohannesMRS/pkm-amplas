@aware(['name', 'hint' => null, 'required' => false, 'bag' => 'default'])
@props(['name', 'hint' => null, 'required' => false, 'bag' => 'default'])

@php($field = new \App\Support\FieldState($name, $errors ?? null, $bag, $hint))

<div class="relative">
    <select {{ $attributes->class('kontrol appearance-none pr-10')->merge([
        'id' => $field->id,
        'name' => $name,
        'required' => (bool) $required,
        'aria-invalid' => $field->error ? 'true' : null,
        'aria-describedby' => $field->describedBy,
    ]) }}>{{ $slot }}</select>
    <x-ui.icon name="caret-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2" />
</div>
