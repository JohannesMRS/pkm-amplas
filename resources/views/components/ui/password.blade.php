@aware(['name', 'hint' => null, 'required' => false, 'bag' => 'default'])
@props(['name', 'hint' => null, 'required' => false, 'bag' => 'default'])

<div class="relative" x-data="{ terlihat: false }">
    <x-ui.input :$name :$hint :$required :$bag type="password" x-bind:type="terlihat ? 'text' : 'password'" {{ $attributes->class('pr-14') }} />
    <button type="button" x-cloak x-on:click="terlihat = !terlihat" x-bind:aria-pressed="terlihat.toString()"
            aria-label="Tampilkan password"
            class="absolute right-0 top-0 grid h-full w-12 place-items-center rounded-kontrol text-tinta-pudar hover:text-blau">
        <x-ui.icon name="eye" x-show="!terlihat" />
        <x-ui.icon name="eye-slash" x-show="terlihat" />
    </button>
</div>
