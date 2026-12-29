@extends('layouts.auth')

@section('title', 'Masuk ke akunmu')

@section('content')
    <form action="#" class="grid gap-5" onsubmit="return false">
        <x-ui.field name="email" label="Email" required><x-ui.input type="email" autocomplete="username" /></x-ui.field>
        <x-ui.field name="password" label="Password" required><x-ui.password autocomplete="current-password" /></x-ui.field>
        <x-ui.button>Masuk</x-ui.button>
    </form>
@endsection
