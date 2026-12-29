@extends('layouts.auth')

@section('title', 'Verifikasi email')
@section('heading', 'Cek email Anda')
@section('intro', 'Kami sudah mengirim tautan verifikasi. Klik tautan itu untuk mulai memakai akun Anda.')

@section('content')
    <form method="POST" action="{{ route('verification.send') }}" class="grid">
        @csrf
        <x-ui.button>Kirim ulang tautan</x-ui.button>
    </form>
@endsection

@section('below')
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        Salah akun? <button class="tautan-akun">Keluar</button>
    </form>
@endsection
