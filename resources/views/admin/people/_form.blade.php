{{-- Form data kontak, dipakai pelanggan dan karyawan. --}}
<form method="POST" action="{{ $action }}" class="grid gap-5 sm:grid-cols-2">
    @csrf
    @method('PATCH')

    <x-ui.field name="name" label="Nama" required><x-ui.input maxlength="255" autocomplete="off" :value="old('name', $person->name)" /></x-ui.field>
    <x-ui.field name="phone" label="Nomor HP" required><x-ui.input type="tel" maxlength="20" autocomplete="off" :value="old('phone', $person->phone)" /></x-ui.field>
    <x-ui.field name="email" label="Email" hint="Dipakai untuk masuk ke akun." required class="sm:col-span-2"><x-ui.input type="email" maxlength="255" autocomplete="off" :value="old('email', $person->email)" /></x-ui.field>
    <x-ui.field name="address" label="Alamat" class="sm:col-span-2"><x-ui.textarea maxlength="255" autocomplete="off">{{ old('address', $person->address) }}</x-ui.textarea></x-ui.field>
    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 sm:col-span-2">
        <x-ui.button icon="check">Simpan data</x-ui.button>
        <x-ui.button variant="text" :href="$back">Batal</x-ui.button>
    </div>
</form>
