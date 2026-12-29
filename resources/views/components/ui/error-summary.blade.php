@props(['bag' => 'default'])

@php($messages = isset($errors) ? $errors->getBag($bag)->messages() : [])

@if ($messages)
    <div role="alert" tabindex="-1" x-data x-init="$el.focus()" {{ $attributes->class('border-l-4 border-bata bg-bata-muda px-4 py-3 text-bata') }}>
        <p class="font-semibold">Ada yang perlu diperbaiki</p>
        <ul class="mt-1 grid gap-1 text-ui">
            @foreach ($messages as $name => $fieldMessages)
                <li><a class="underline underline-offset-2" href="#{{ (new \App\Support\FieldState($name))->id }}">{{ $fieldMessages[0] }}</a></li>
            @endforeach
        </ul>
    </div>
@endif
