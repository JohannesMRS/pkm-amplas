@extends($user->role === 'admin' ? 'layouts.admin' : 'layouts.customer')

@section('title', 'Profil')
@section('modern', '1')

@section('content')
<div class="bento">
    <x-brand.kepala :title="$user->name" eyebrow="Profil" class="md:col-span-12">
        <span class="wrap-anywhere">{{ $user->email }}</span><br>Bergabung sejak {{ $user->created_at->translatedFormat('F Y') }}
    </x-brand.kepala>

    <section aria-labelledby="judul-data" class="petak md:col-span-12 lg:col-span-7">
        <h2 id="judul-data" class="text-h2">Data diri</h2>
        @include('profile.partials.update-profile-information-form')
    </section>

    <section aria-labelledby="judul-password" class="petak petak-bilas md:col-span-12 lg:col-span-5">
        <h2 id="judul-password" class="text-h2">Ganti password</h2>
        @include('profile.partials.update-password-form')
    </section>

    <section aria-labelledby="judul-hapus" class="petak grid items-start gap-x-10 gap-y-5 md:col-span-12 lg:grid-cols-2">
        <div>
            <h2 id="judul-hapus" class="text-h3">Hapus akun</h2>
            <p class="mt-1 max-w-prose text-ui text-tinta-pudar">{{ $canDelete ? 'Akun dan semua datanya terhapus selamanya.' : 'Akun ini memiliki riwayat pesanan, jadi tidak dapat dihapus sendiri. Hubungi admin untuk menutupnya.' }}</p>
        </div>
        @if ($canDelete)
            @include('profile.partials.delete-user-form')
        @endif
    </section>
</div>
@endsection
