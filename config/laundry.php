<?php

return [
    /*
     * Data usaha di bawah masih CONTOH. Ganti semuanya sebelum website dibuka
     * untuk umum, lalu ubah 'is_placeholder' menjadi false. Selama nilainya true,
     * rekening dan WhatsApp ditandai sebagai contoh dan tidak bisa dipakai.
     */
    'is_placeholder' => true,

    'name' => 'Laundry Berkah',
    'monogram' => 'LB',
    'since' => 2019,

    'stats' => [
        'orders' => '500+',
        'rating' => '4,7',
    ],

    'bank' => [
        'name' => 'Bank Contoh',
        'number' => '0000000000',
        'holder' => 'CONTOH',
    ],

    'whatsapp' => [
        'display' => '0800-0000-0000 (contoh)',
        'url' => null,
    ],

    'branches' => [
        ['name' => 'Cabang 1 (contoh)', 'address' => 'Jl. Contoh No. 1, Medan', 'hours' => 'Setiap hari, 08.00–20.00 (contoh)'],
        ['name' => 'Cabang 2 (contoh)', 'address' => 'Jl. Contoh No. 2, Medan', 'hours' => 'Setiap hari, 08.00–20.00 (contoh)'],
        ['name' => 'Cabang 3 (contoh)', 'address' => 'Jl. Contoh No. 3, Medan', 'hours' => 'Setiap hari, 08.00–20.00 (contoh)'],
    ],

    // Berat (kg) yang tercakup dalam harga dasar layanan kiloan
    'min_weight' => 7,

    // Tarif per kg untuk berat di atas min_weight, berlaku untuk semua layanan kiloan
    'extra_rate_per_kg' => 5000,

    // Pilihan kategori saat admin mencatat pengeluaran. 'Lainnya' harus tetap ada: admin mengisi sendiri namanya
    'expense_categories' => [
        'Deterjen',
        'Listrik',
        'Air',
        'Gas',
        'Gaji karyawan',
        'Transportasi',
        'Sewa tempat',
        'Perawatan mesin',
        'Perlengkapan',
        'Lainnya',
    ],

    // Akun admin pertama, dibuat oleh AdminSeeder. Password hanya ditulis di .env
    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@laundry.com'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
