{{-- Kepala halaman di layar kecil. Sama untuk Filament dan halaman lain; $openMenu adalah perintah Alpine pembuka menu. --}}
<header data-kepala-hp x-data class="flex items-center justify-between border-b border-garis bg-putih px-5 py-2.5 lg:hidden">
    <x-brand.logo :href="$home" />
    @isset($openMenu)
        <button type="button" aria-label="Buka menu" aria-haspopup="dialog" x-on:click="{{ $openMenu }}" class="-mr-2.5 grid size-11 place-items-center rounded-kontrol hover:bg-bilas"><x-ui.icon name="list" class="size-6" /></button>
    @endisset
</header>
