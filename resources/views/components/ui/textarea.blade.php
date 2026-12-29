@aware(['name', 'hint' => null, 'required' => false, 'bag' => 'default'])
@props(['name', 'hint' => null, 'required' => false, 'bag' => 'default'])

@php($field = new \App\Support\FieldState($name, $errors ?? null, $bag, $hint))

<textarea {{ $attributes->class('kontrol min-h-24')->merge([
    'id' => $field->id,
    'name' => $name,
    'required' => (bool) $required,
    'aria-invalid' => $field->error ? 'true' : null,
    'aria-describedby' => $field->describedBy,
]) }}>{{ $slot }}</textarea>
