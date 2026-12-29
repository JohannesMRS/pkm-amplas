<form method="POST" action="{{ route('password.update') }}" class="mt-5 grid gap-5">
    @csrf
    @method('put')

    <x-ui.field name="current_password" label="Password saat ini" bag="updatePassword" required><x-ui.password autocomplete="current-password" /></x-ui.field>
    <x-ui.field name="password" label="Password baru" bag="updatePassword" required><x-ui.password autocomplete="new-password" /></x-ui.field>
    <x-ui.field name="password_confirmation" label="Ulangi password baru" bag="updatePassword" required><x-ui.password autocomplete="new-password" /></x-ui.field>
    <x-ui.button class="justify-self-start">Simpan password</x-ui.button>
</form>
