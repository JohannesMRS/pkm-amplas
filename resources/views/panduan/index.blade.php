{{-- Panduan gaya untuk ditinjau. Hanya tersedia di lingkungan lokal. --}}
@extends('layouts.public')

@section('title', 'Panduan gaya')

@php
    use App\Enums\OrderStatus;
    use App\Enums\PaymentStatus;
    use App\Models\Order;

    $errors->put('default', new \Illuminate\Support\MessageBag(['telepon' => 'Nomor HP wajib diisi.']));
    $lines = [
        ['name' => 'Cuci Setrika', 'quantity' => 8, 'unit' => 'kg', 'subtotal' => 30000],
        ['name' => 'Bed Cover', 'quantity' => 1, 'unit' => 'potong', 'subtotal' => 35000],
    ];
    $colors = [
        'Blau' => 'bg-blau', 'Blau tua' => 'bg-blau-tua', 'Bilas' => 'bg-bilas', 'Katun' => 'bg-katun',
        'Putih' => 'bg-putih', 'Tinta' => 'bg-tinta', 'Tinta pudar' => 'bg-tinta-pudar', 'Kunyit' => 'bg-kunyit',
    ];
@endphp

@section('content')
    <section class="grid items-stretch lg:grid-cols-12">
        <div class="px-5 py-12 md:px-8 lg:col-span-7 lg:py-28 xl:pl-[max(2rem,calc((100vw-80rem)/2+2rem))]">
            <h1 class="max-w-[11ch] text-display">Cucian beres, hari kembali lapang.</h1>
            <p class="mt-6 max-w-md text-h3 font-normal text-tinta-pudar">Kami jemput, timbang, cuci, lalu antar kembali ke rumahmu.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <x-ui.button type="button">Jemput cucian saya</x-ui.button>
                <x-ui.button type="button" variant="secondary">Lihat harga</x-ui.button>
            </div>
        </div>
        <x-brand.lipatan class="min-h-72 max-lg:ml-[20%] lg:col-span-5" />
    </section>

    <div class="mx-auto grid max-w-publik gap-20 px-5 py-20 md:px-8">
        <section>
            <h2 class="text-h1">Warna</h2>
            <ul class="mt-6 grid grid-cols-2 border-l border-t border-garis sm:grid-cols-4">
                @foreach ($colors as $name => $class)
                    <li class="border-b border-r border-garis bg-putih"><div class="h-24 {{ $class }}"></div><p class="p-3 text-ui font-medium">{{ $name }}</p></li>
                @endforeach
            </ul>
        </section>

        <section class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <h2 class="text-h1">Pesanan</h2>
                <div class="mt-6"><x-order.number value="LB-261229-A7K2" /></div>
                <x-order.track class="mt-8" :order="new Order(['status' => 'proccessing'])" />
                <h3 class="mt-10 text-h3">Status</h3>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach (OrderStatus::cases() as $status)<x-order.status :status="$status" />@endforeach
                </div>
                <h3 class="mt-6 text-h3">Pembayaran</h3>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach (PaymentStatus::cases() as $status)<x-order.payment-status :status="$status" />@endforeach
                </div>
            </div>
            <x-order.nota class="self-start lg:col-span-5" title="Nota cucian" number="LB-261229-A7K2" :lines="$lines" :total="65000" />
        </section>

        <section class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <h2 class="text-h1">Form</h2>
                <div class="mt-6 grid gap-5">
                    <x-ui.field name="nama" label="Nama" required hint="Nama yang dipanggil kurir saat menjemput."><x-ui.input value="Budi" /></x-ui.field>
                    <x-ui.field name="telepon" label="Nomor HP" required><x-ui.input type="tel" /></x-ui.field>
                    <x-ui.field name="alamat" label="Alamat jemput" required><x-ui.select><option>Rumah, Jl. Contoh No. 1</option></x-ui.select></x-ui.field>
                    <x-ui.field name="sandi" label="Password" required><x-ui.password /></x-ui.field>
                    <x-ui.field name="bukti" label="Bukti transfer" required hint="JPG, PNG, atau PDF. Maksimal 2 MB."><x-ui.file /></x-ui.field>
                    <x-ui.field name="catatan" label="Catatan"><x-ui.textarea /></x-ui.field>
                </div>
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <h2 class="text-h1">Tombol dan pesan</h2>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <x-ui.button type="button">Utama</x-ui.button>
                    <x-ui.button type="button" variant="secondary">Sekunder</x-ui.button>
                    <x-ui.button type="button" variant="text">Teks</x-ui.button>
                    <x-ui.button type="button" disabled>Nonaktif</x-ui.button>
                    <x-ui.button type="button" aria-busy="true" disabled>Mengirim</x-ui.button>
                    <span x-data><x-ui.button type="button" variant="danger" x-on:click="$dispatch('open-dialog', 'contoh-batal')">Batalkan pesanan</x-ui.button></span>
                </div>
                <div class="mt-8 grid gap-3">
                    <x-ui.notice tone="daun">Bukti pembayaran terkirim.</x-ui.notice>
                    <x-ui.notice tone="kunyit">Rekening contoh, jangan transfer.</x-ui.notice>
                    <x-ui.notice tone="bata">Pesanan yang sudah diproses tidak dapat dibatalkan.</x-ui.notice>
                </div>
                <x-ui.empty class="mt-8" title="Belum ada pesanan">Pesanan pertamamu akan muncul di sini.<x-slot:action><x-ui.button type="button">Buat pesanan</x-ui.button></x-slot:action></x-ui.empty>
            </div>
        </section>

        <section>
            <h2 class="text-h1">Tabel</h2>
            <x-ui.table class="mt-6" caption="Contoh transaksi" :headers="['Nomor', 'Pelanggan', 'Total', 'Status']">
                @foreach ([['LB-261229-A7K2', 'Budi', 'Rp1.111', 'proccessing'], ['LB-261228-C4M9', 'Siti Rahmawati Kusumaningrum', 'Rp8.888', 'ready']] as [$number, $name, $total, $status])
                    <tr role="row">
                        <td role="cell" data-label="Nomor"><x-order.number :value="$number" /></td>
                        <td role="cell" data-label="Pelanggan">{{ $name }}</td>
                        <td role="cell" data-label="Total"><span class="angka uji-angka">{{ $total }}</span></td>
                        <td role="cell" data-label="Status"><x-order.status :status="$status" /></td>
                    </tr>
                @endforeach
            </x-ui.table>
        </section>
    </div>

    <form id="form-contoh"></form>
    <x-ui.dialog id="contoh-batal" title="Batalkan pesanan?" confirm="Ya, batalkan" form="form-contoh">Kurir tidak akan menjemput cucianmu. Pembatalan tidak bisa diulang.</x-ui.dialog>
@endsection
