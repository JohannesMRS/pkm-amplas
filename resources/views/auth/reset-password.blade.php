@extends('layouts.auth')

@section('title', 'Password baru')
@section('heading', 'Buat password baru')

@section('content')
    <form method="POST" action="{{ route('password.store') }}" class="grid gap-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-ui.field name="email" label="Email" required><x-ui.input type="email" autocomplete="username" :value="old('email', $request->email)" /></x-ui.field>
        <x-ui.field name="password" label="Password baru" hint="Minimal 8 karakter." required><x-ui.password autocomplete="new-password" :autofocus="$errors->isEmpty()" /></x-ui.field>
        <x-ui.field name="password_confirmation" label="Ulangi password baru" required><x-ui.password autocomplete="new-password" /></x-ui.field>
        <x-ui.button>Simpan password</x-ui.button>
    </form>
@endsection

@section('below')
    Tautannya sudah tidak berlaku? <a href="{{ route('password.request') }}" class="tautan-akun">Minta tautan baru</a>
@endsection
