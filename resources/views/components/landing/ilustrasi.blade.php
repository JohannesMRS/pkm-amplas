@props(['name'])

{{-- Gambar tiap langkah, disusun dari bentuk kain yang sama dengan lipatan brand. --}}
<svg {{ $attributes }} viewBox="0 0 260 200" fill="none" aria-hidden="true" focusable="false">
    @switch ($name)
        @case ('jemput')
            <path class="fill-bilas" d="M70 74a34 34 0 0 1 34-34h52a34 34 0 0 1 34 34v20H70z"/>
            <path class="fill-kunyit" d="M112 58a20 20 0 0 1 20-20h40v56h-60z"/>
            <path class="fill-blau" d="M44 84h172l-14 88a20 20 0 0 1-20 16H78a20 20 0 0 1-20-16z"/>
            <path class="stroke-blau-tua" stroke-width="12" stroke-linecap="round" d="M92 112c0 44 76 44 76 0"/>
            @break
        @case ('timbang')
            <path class="fill-bilas" d="M208 18H84a17 17 0 0 0 0 34h124z"/>
            <path class="fill-kunyit" d="M208 52H70a17 17 0 0 0 0 34h138z"/>
            <path class="fill-blau-tua" d="M22 92h216v14H22z"/>
            <path class="fill-blau" d="M50 106h160l14 82H36z"/>
            <circle cx="130" cy="150" r="29" class="fill-putih"/>
            <path class="stroke-tinta" stroke-width="5" stroke-linecap="round" d="m130 150 13-17"/>
            @break
        @case ('cuci')
            <rect x="42" y="6" width="176" height="188" rx="14" class="fill-blau"/>
            <path class="fill-bilas" d="M60 22h52v12H60z"/>
            <circle cx="194" cy="28" r="7" class="fill-kunyit"/>
            <circle cx="130" cy="114" r="64" class="fill-bilas"/>
            <circle cx="130" cy="114" r="50" class="fill-blau-tua"/>
            <g class="putaran">
            <path class="fill-putih" d="M160 90h-44a13 13 0 0 0 0 26h44z"/>
            <path class="fill-kunyit" d="M100 122h44a13 13 0 0 1 0 26h-44z"/>
            </g>
            @break
        @case ('antar')
            <path class="fill-blau-tua" d="M226 146H57a21 21 0 0 0 0 42h169z"/>
            <path class="fill-bilas" d="M226 104H61a21 21 0 0 0 0 42h165z"/>
            <path class="fill-blau" d="M226 62H57a21 21 0 0 0 0 42h169z"/>
            <path class="fill-bilas" d="M226 20H61a21 21 0 0 0 0 42h165z"/>
            <path class="fill-kunyit" d="M150 20h30v168h-30z"/>
            @break
    @endswitch
</svg>
