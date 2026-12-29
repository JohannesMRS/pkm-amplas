@php
    $status = session('status');
    $status = [
        'profile-updated' => 'Profil berhasil diperbarui.',
        'password-updated' => 'Password berhasil diperbarui.',
        'verification-link-sent' => 'Tautan verifikasi baru sudah dikirim ke email Anda.',
    ][$status] ?? $status;
@endphp

@if ($status)
    <x-ui.notice tone="daun" role="status" class="mb-6">{{ $status }}</x-ui.notice>
@endif

<x-ui.error-summary class="mb-6" />
