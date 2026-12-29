@props(['name'])

@php
    $path = resource_path('svg/'.basename($name).'.svg');
    $svg = is_file($path) ? file_get_contents($path) : '';
@endphp

{!! str_replace('<svg ', '<svg '.$attributes->merge(['class' => 'size-5 shrink-0', 'aria-hidden' => 'true', 'focusable' => 'false'])->toHtml().' ', $svg) !!}
