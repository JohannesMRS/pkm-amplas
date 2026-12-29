@aware(['name', 'hint' => null, 'required' => false, 'bag' => 'default'])
@props(['name', 'hint' => null, 'required' => false, 'bag' => 'default'])

<x-ui.input :$name :$hint :$required :$bag type="file"
    {{ $attributes->class('file:mr-3 file:rounded-kontrol file:border-0 file:bg-bilas file:px-3 file:py-1.5 file:text-caption file:font-semibold file:text-blau') }} />
