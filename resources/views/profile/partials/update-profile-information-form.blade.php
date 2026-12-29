@php($needsVerification = $user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

<form method="POST" action="{{ route('profile.update') }}" class="mt-5 grid gap-5 sm:grid-cols-2">
    @csrf
    @method('patch')

    <x-ui.field name="name" label="Nama" required><x-ui.input autocomplete="name" :value="old('name', $user->name)" /></x-ui.field>
    <x-ui.field name="phone" label="Nomor HP" required><x-ui.input type="tel" autocomplete="tel" :value="old('phone', $user->phone)" /></x-ui.field>
    <div class="sm:col-span-2">
        <x-ui.field name="email" label="Email" required><x-ui.input type="email" autocomplete="username" :value="old('email', $user->email)" /></x-ui.field>
        @if ($needsVerification)
            <p class="mt-2 text-ui">Email Anda belum terverifikasi. <button type="submit" form="send-verification" class="min-h-11 font-semibold text-blau underline">Kirim ulang email verifikasi</button></p>
        @endif
    </div>
    <x-ui.field name="address" label="Alamat" class="sm:col-span-2"><x-ui.textarea autocomplete="street-address" maxlength="255">{{ old('address', $user->address) }}</x-ui.textarea></x-ui.field>
    <x-ui.button class="justify-self-start">Simpan data</x-ui.button>
</form>

@if ($needsVerification)
    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">@csrf</form>
@endif
