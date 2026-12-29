{{-- Petak pencarian untuk daftar pelanggan dan karyawan. --}}
<form method="GET" action="{{ $action }}" role="search" class="petak petak-bilas grid content-between gap-4 {{ $class }}">
    <label class="grid gap-1.5 text-ui font-semibold">Nama, email, atau nomor HP
        <input type="search" name="q" value="{{ $search }}" class="kontrol font-normal"></label>
    <div class="flex flex-wrap gap-3">
        <x-ui.button icon="magnifying-glass">Cari</x-ui.button>
        @if ($search !== '')
            <x-ui.button variant="text" :href="$action">Hapus pencarian</x-ui.button>
        @endif
    </div>
</form>
