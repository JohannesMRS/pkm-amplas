{{-- Bidang khas brand: kain terlipat dilihat dari samping, dengan satu lengkung besar. Maksimal sekali per halaman. --}}
<div {{ $attributes->class('relative isolate overflow-hidden rounded-bl-lipatan bg-blau text-putih di-atas-blau') }}>
    <svg aria-hidden="true" class="absolute inset-0 -z-10 size-full" viewBox="0 0 600 600" preserveAspectRatio="xMaxYMax slice" fill="none">
        <path class="fill-blau-tua" d="M600 250H330a175 175 0 0 0 0 350h270z" />
        <path class="fill-bilas" d="M600 310H335a115 115 0 0 0 0 230h265z" />
        <path class="fill-putih" d="M600 360H340a65 65 0 0 0 0 130h260z" />
        <path class="fill-kunyit" d="M600 410H345a15 15 0 0 0 0 30h255z" />
    </svg>
    {{ $slot }}
</div>
