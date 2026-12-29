@extends('layouts.auth')

@section('title', 'Konfirmasi password')
@section('heading', 'Pastikan ini Anda')
@section('intro', 'Tulis password sekali lagi sebelum melanjutkan.')

@section('content')
    <form method="POST" action="{{ route('password.confirm') }}" class="grid gap-5">
        @csrf
        <x-ui.field name="password" label="Password" required><x-ui.password autocomplete="current-password" :autofocus="$errors->isEmpty()" /></x-ui.field>
        <x-ui.button>Lanjutkan</x-ui.button>
    </form>
@endsection
