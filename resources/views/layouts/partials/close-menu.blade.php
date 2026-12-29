{{-- Tombol tutup panel menu di layar kecil. $closeMenu adalah perintah Alpine penutupnya. --}}
<button type="button" x-data aria-label="Tutup menu" x-on:click="{{ $closeMenu }}" class="di-atas-blau mr-2.5 ml-auto grid size-11 shrink-0 place-items-center rounded-kontrol text-putih hover:bg-blau lg:hidden"><x-ui.icon name="x" class="size-6" /></button>
