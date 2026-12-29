@aware(['name', 'hint' => null, 'required' => false, 'bag' => 'default'])
@props(['name', 'hint' => null, 'required' => false, 'bag' => 'default', 'type' => 'text'])

@php($field = new \App\Support\FieldState($name, $errors ?? null, $bag, $hint))

<input {{ $attributes->class('kontrol')->merge([
    'id' => $field->id,
    'type' => $type,
    'name' => $name,
    'required' => (bool) $required,
    'aria-invalid' => $field->error ? 'true' : null,
    'aria-describedby' => $field->describedBy,
]) }}>
