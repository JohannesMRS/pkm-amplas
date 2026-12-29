<section aria-labelledby="judul-cara" {{ $attributes->class('petak petak-bilas') }}>
    <h2 id="judul-cara" class="text-h2">Begini cara kerjanya</h2>
    <ol class="mt-6 grid gap-6 md:grid-cols-[5fr_4fr_3fr]">
        @foreach ([['Kami jemput', 'Pilih layanan, alamat, dan tanggal. Kurir datang ke tempat Anda.'], ['Kami timbang', 'Harga pasti muncul di nota setelah cucian ditimbang.'], ['Kami antar', 'Ikuti prosesnya di sini sampai cucian kembali.']] as [$step, $text])
            <li class="flex items-start gap-4 border-t-2 border-blau pt-4">
                <span aria-hidden="true" class="angka font-judul text-h1 text-blau">{{ $loop->iteration }}</span>
                <div><h3 class="text-h3">{{ $step }}</h3><p class="mt-1 text-ui">{{ $text }}</p></div>
            </li>
        @endforeach
    </ol>
</section>
