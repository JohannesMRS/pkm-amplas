@extends('layouts.auth')

@section('title', 'Masuk')
@section('heading', 'Masuk ke akun Anda')

@section('content')
    <form method="POST" action="{{ route('login') }}" class="grid gap-5">
        @csrf
        <x-ui.field name="email" label="Email" required><x-ui.input type="email" autocomplete="username" :value="old('email')" :autofocus="$errors->isEmpty()" /></x-ui.field>
        <x-ui.field name="password" label="Password" required><x-ui.password autocomplete="current-password" /></x-ui.field>
        <div class="flex flex-wrap items-center justify-between gap-x-4 text-ui">
            <label class="flex min-h-11 items-center gap-3"><input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-5 accent-blau">Ingat saya</label>
            <a href="{{ route('password.request') }}" class="tautan-akun">Lupa password?</a>
        </div>
        <x-ui.button>Masuk</x-ui.button>
    </form>
@endsection

@section('below')
    Belum punya akun? <a href="{{ route('register') }}" class="tautan-akun">Daftar</a>
@endsection
