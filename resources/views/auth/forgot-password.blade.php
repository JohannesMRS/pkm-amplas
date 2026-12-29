@extends('layouts.auth')

@section('title', 'Lupa password')
@section('heading', 'Lupa password?')
@section('intro', 'Tulis email akun Anda. Kami kirim tautan untuk membuat password baru.')

@section('content')
    <form method="POST" action="{{ route('password.email') }}" class="grid gap-5">
        @csrf
        <x-ui.field name="email" label="Email" required><x-ui.input type="email" autocomplete="username" :value="old('email')" :autofocus="$errors->isEmpty() && ! session('status')" /></x-ui.field>
        <x-ui.button>Kirim tautan</x-ui.button>
    </form>
@endsection

@section('below')
    Sudah ingat? <a href="{{ route('login') }}" class="tautan-akun">Masuk</a>
@endsection
