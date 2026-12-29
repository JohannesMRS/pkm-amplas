@extends('layouts.auth')

@section('title', 'Daftar')
@section('heading', 'Buat akun')
@section('intro', 'Setelah ini Anda tinggal menyimpan alamat jemput, lalu bisa memesan.')

@section('content')
    <form method="POST" action="{{ route('register') }}" class="grid gap-5">
        @csrf
        <x-ui.field name="name" label="Nama" required><x-ui.input maxlength="255" autocomplete="name" :value="old('name')" :autofocus="$errors->isEmpty()" /></x-ui.field>
        <x-ui.field name="email" label="Email" required><x-ui.input type="email" maxlength="255" autocomplete="username" :value="old('email')" /></x-ui.field>
        <x-ui.field name="phone" label="Nomor HP" hint="Dihubungi kurir saat menjemput. Contoh: 081234567890." required><x-ui.input type="tel" maxlength="20" autocomplete="tel" class="angka" :value="old('phone')" /></x-ui.field>
        <x-ui.field name="password" label="Password" hint="Minimal 8 karakter." required><x-ui.password autocomplete="new-password" /></x-ui.field>
        <x-ui.field name="password_confirmation" label="Ulangi password" required><x-ui.password autocomplete="new-password" /></x-ui.field>
        <x-ui.button>Buat akun</x-ui.button>
    </form>
@endsection

@section('below')
    Sudah punya akun? <a href="{{ route('login') }}" class="tautan-akun">Masuk</a>
@endsection
