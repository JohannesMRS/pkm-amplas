{{-- Data kontak seseorang, dengan nomor dan email yang bisa langsung dipakai. --}}
<dl class="grid gap-3 text-ui">
    <div class="border-t border-garis-kontrol/40 pt-2.5"><dt class="text-tinta-pudar">Nomor HP</dt><dd>@if ($person->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $person->phone) }}" class="angka inline-flex min-h-11 items-center font-semibold text-blau underline underline-offset-2">{{ $person->phone }}</a>@else Belum diisi @endif</dd></div>
    <div class="border-t border-garis-kontrol/40 pt-2.5"><dt class="text-tinta-pudar">Email</dt><dd><a href="mailto:{{ $person->email }}" class="inline-flex min-h-11 items-center font-semibold text-blau underline underline-offset-2 wrap-anywhere">{{ $person->email }}</a></dd></div>
    <div class="border-t border-garis-kontrol/40 pt-2.5"><dt class="text-tinta-pudar">Alamat</dt><dd class="wrap-anywhere">{{ $person->address ?: 'Belum diisi' }}</dd></div>
</dl>
