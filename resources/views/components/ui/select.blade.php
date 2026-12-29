@aware(['name' => '', 'hint' => null, 'required' => false, 'bag' => 'default'])
@props(['name' => '', 'hint' => null, 'required' => false, 'bag' => 'default'])

@php($field = new \App\Support\FieldState($name, $errors ?? null, $bag, $hint))

{{-- Dropdown dengan menu bergaya sendiri. Isinya <option> dan <optgroup> biasa; class berlaku untuk pembungkusnya. --}}
<span x-data="selectMenu" x-id="['menu']" {{ $attributes->only('class')->class('relative block min-w-0') }}>
    <select x-ref="select" tabindex="-1" aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-px opacity-0" {{ $attributes->except('class')->merge([
        'id' => $field->id ?: null,
        'name' => $name ?: null,
        'required' => (bool) $required,
        'aria-invalid' => $field->error ? 'true' : null,
        'aria-describedby' => $field->describedBy,
    ]) }}>{{ $slot }}</select>

    <button type="button" x-ref="button" role="combobox" aria-haspopup="listbox" x-bind:aria-controls="$id('menu')"
            x-bind:aria-expanded="open.toString()" x-bind:aria-activedescendant="open ? $id('menu', active) : null"
            x-on:click="open ? hide() : show()" x-on:keydown="key($event)" x-on:blur="hide()"
            class="kontrol flex items-center justify-between gap-3 text-left font-normal">
        <span class="min-w-0 truncate" x-bind:class="isPlaceholder && 'text-tinta-pudar'" x-text="label"></span>
        <x-ui.icon name="caret-down" class="size-4 transition-transform motion-reduce:transition-none" x-bind:class="open && 'rotate-180'" />
    </button>

    <ul x-ref="list" popover="manual" role="listbox" aria-label="Pilihan" x-bind:id="$id('menu')" x-on:mousedown.prevent x-on:click.prevent
        class="menu-pilihan fixed inset-auto m-0 overflow-y-auto overscroll-contain rounded-2xl border border-garis-kontrol/50 bg-putih py-2 pr-0 pl-2 text-left text-ui font-normal text-tinta shadow-overlay">
        <template x-for="(option, index) in options" :key="option.value">
            <li role="presentation">
                <span x-show="option.startsGroup" x-text="option.group" class="block px-4 pt-3 pb-1 text-caption font-semibold text-tinta-pudar"></span>
                <span role="option" x-bind:id="$id('menu', index)" x-bind:aria-selected="(option.value === value).toString()"
                      x-on:click="choose(index)" x-on:mousemove="active = index"
                      class="flex min-h-11 cursor-pointer items-center justify-between gap-3 rounded-l-full px-4 py-1.5"
                      x-bind:class="option.value === value ? 'bg-blau font-semibold text-putih' + (index === active ? ' underline underline-offset-4' : '') : (index === active ? 'bg-bilas text-blau-tua' : '')">
                    <span x-text="option.label"></span>
                    <x-ui.icon name="check" class="size-4" x-show="option.value === value" />
                </span>
            </li>
        </template>
    </ul>
</span>
