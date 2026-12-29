@extends('layouts.customer')

@section('title', 'Alamat jemput')

@php($formOpen = $addresses->isEmpty() || $errors->isNotEmpty())

@section('content')
<div class="bento" x-data="addressMap(@js(['open' => $formOpen, 'latitude' => (string) old('latitude', ''), 'longitude' => (string) old('longitude', ''), 'address' => (string) old('full_address', '')]))">
    <x-brand.kepala title="Alamat jemput" class="md:col-span-7 xl:col-span-8">Kurir menjemput dan mengantar cucian ke alamat yang Anda pilih saat memesan.</x-brand.kepala>

    <section aria-labelledby="judul-tambah" class="petak petak-kunyit flex flex-col items-start justify-between gap-6 md:col-span-5 xl:col-span-4">
        <div><h2 id="judul-tambah" class="text-h2">{{ $addresses->isEmpty() ? 'Belum ada alamat' : 'Pindah tempat?' }}</h2><p class="mt-1 text-ui">Simpan rumah, kos, atau kantor supaya tinggal pilih saat memesan.</p></div>
        <x-ui.button type="button" icon="plus" x-on:click="show()">Tambah alamat</x-ui.button>
    </section>

    <section aria-labelledby="judul-form" class="muncul petak md:col-span-12" x-show="open" @unless ($formOpen) x-cloak @endunless>
        <h2 id="judul-form" class="text-h2">Alamat baru</h2>
        <form method="POST" action="{{ route('customer.addresses.store') }}" class="mt-5 grid gap-x-8 gap-y-5 lg:grid-cols-[7fr_5fr]">
            @csrf
            <div class="grid content-start gap-3">
                <div class="grid gap-1.5" x-on:keydown.escape="results = []">
                    <label for="cari-lokasi" class="text-ui font-semibold">Cari lokasi di peta</label>
                    <div class="flex flex-wrap gap-2">
                        <input id="cari-lokasi" type="search" x-model="query" x-on:keydown.enter.prevent="search()" autocomplete="off" placeholder="Nama jalan, tempat, atau kelurahan" class="kontrol min-w-0 flex-1 basis-48">
                        <x-ui.button type="button" variant="secondary" icon="magnifying-glass" x-on:click="search()">Cari</x-ui.button>
                        <x-ui.button type="button" variant="secondary" icon="map-pin" x-on:click="locate()">Lokasi saya</x-ui.button>
                    </div>
                    <ul x-show="results.length" x-cloak aria-label="Hasil pencarian" class="muncul rounded-kontrol border border-garis-kontrol">
                        <template x-for="result in results" :key="result.place_id">
                            <li class="border-b border-garis last:border-0"><button type="button" x-on:click="choose(result)" x-text="result.display_name" class="min-h-11 w-full px-3 py-2 text-left text-ui hover:bg-bilas"></button></li>
                        </template>
                    </ul>
                </div>
                <div x-ref="peta" role="application" aria-label="Peta titik jemput" class="isolate h-72 rounded-2xl bg-bilas lg:h-96"></div>
                <p role="status" class="text-ui text-tinta-pudar" x-text="status">Klik peta atau geser pin untuk menentukan titik jemput.</p>
                <input type="hidden" name="latitude" x-bind:value="latitude">
                <input type="hidden" name="longitude" x-bind:value="longitude">
            </div>
            <div class="grid content-start gap-5">
                <x-ui.field name="label" label="Nama alamat" hint="Misalnya Rumah, Kos, atau Kantor." required><x-ui.input maxlength="100" :value="old('label')" /></x-ui.field>
                <x-ui.field name="full_address" label="Alamat lengkap" hint="Terisi dari peta. Tambahkan nomor rumah atau patokan." required><x-ui.textarea maxlength="500" class="min-h-36" x-model="address" x-on:input="addressEdited = $el.value.trim() !== ''">{{ old('full_address') }}</x-ui.textarea></x-ui.field>
                <label class="flex min-h-11 items-center gap-3 text-ui"><input type="checkbox" name="is_primary" value="1" @checked(old('is_primary')) class="size-5 accent-blau">Jadikan alamat utama</label>
                <x-ui.button class="justify-self-start">Simpan alamat</x-ui.button>
            </div>
        </form>
    </section>

    @foreach ($addresses as $address)
        <article class="petak flex flex-col md:col-span-6 {{ $address->is_primary ? 'petak-bilas xl:col-span-7' : 'xl:col-span-5' }}">
            <div class="flex items-start justify-between gap-4">
                <h2 class="text-h2 wrap-anywhere">{{ $address->label }}</h2>
                @if ($address->is_primary)
                    <span class="inline-flex items-center gap-1.5 rounded-nota bg-blau px-2 py-1 text-caption font-semibold text-putih"><x-ui.icon name="check" class="size-4" />Utama</span>
                @endif
            </div>
            <p class="mt-2 max-w-prose wrap-anywhere">{{ $address->full_address }}</p>
            <div class="mt-auto flex flex-wrap items-center gap-x-5 pt-4">
                @if ($address->latitude !== null && $address->longitude !== null)
                    <a href="https://www.google.com/maps?q={{ $address->latitude }},{{ $address->longitude }}" target="_blank" rel="noopener" class="flex min-h-11 items-center gap-1.5 text-ui font-semibold text-blau hover:text-blau-tua"><x-ui.icon name="map-pin" />Lihat di peta</a>
                @endif
                @unless ($address->is_primary)
                    <form method="POST" action="{{ route('customer.addresses.primary', $address) }}">@csrf @method('PATCH')<button class="flex min-h-11 items-center text-ui font-semibold text-blau hover:text-blau-tua">Jadikan utama</button></form>
                @endunless
                <button type="button" x-on:click="$dispatch('open-dialog', 'hapus-{{ $address->id }}')" aria-haspopup="dialog" aria-label="Hapus alamat {{ $address->label }}" class="flex min-h-11 items-center text-ui font-semibold text-bata hover:underline">Hapus</button>
            </div>
            <form id="form-hapus-{{ $address->id }}" method="POST" action="{{ route('customer.addresses.destroy', $address) }}">@csrf @method('DELETE')</form>
            <x-ui.dialog :id="'hapus-'.$address->id" title="Hapus alamat ini?" confirm="Ya, hapus" :form="'form-hapus-'.$address->id">Alamat {{ $address->label }} dihapus dari daftar. Pesanan yang sudah dibuat tidak berubah.</x-ui.dialog>
        </article>
    @endforeach
</div>
@endsection
