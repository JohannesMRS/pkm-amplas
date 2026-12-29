{{-- ID sendiri, karena form ganti password di halaman yang sama juga punya kolom "password". --}}
<form method="POST" action="{{ route('profile.destroy') }}" class="grid gap-3">
    @csrf
    @method('delete')

    <div class="grid gap-1.5">
        <label for="hapus-password" class="text-ui font-semibold">Password Anda</label>
        <x-ui.password name="password" id="hapus-password" bag="userDeletion" required autocomplete="current-password" aria-describedby="hapus-password-error" />
        <p id="hapus-password-error" class="text-caption font-medium text-bata">@error('password', 'userDeletion'){{ $message }}@enderror</p>
    </div>
    <x-ui.button variant="danger" class="justify-self-start">Hapus akun</x-ui.button>
</form>
