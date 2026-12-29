@props(['when', 'open' => false])

{{-- Isi yang membuka dan menutup dengan halus. "when" adalah syarat Alpine, "open" keadaan awalnya. --}}
<div {{ $attributes->class(['lipat', 'terbuka' => $open]) }} x-bind:class="{ terbuka: {{ $when }} }" x-bind:inert="!({{ $when }})">
    <div>{{ $slot }}</div>
</div>
