@props(['active'])

<span {{ $attributes->class('inline-flex items-center gap-1.5 rounded-nota px-2 py-1 text-caption font-semibold '.($active ? 'nada-daun' : 'nada-bata')) }}><x-ui.icon :name="$active ? 'check' : 'x'" class="size-4" />{{ $active ? 'Aktif' : 'Nonaktif' }}</span>
