# Laundry Berkah

Website dan sistem informasi laundry kiloan dan satuan. Dibuat dengan Laravel 13, Filament 5, Tailwind CSS 4, dan Alpine.js.

- **Pengunjung** melihat harga dan menghitung perkiraan biaya.
- **Pelanggan** memesan jemput, memantau cucian, dan mengunggah bukti transfer.
- **Admin** menimbang cucian, memeriksa pembayaran, mencatat pengeluaran, dan mengunduh laporan PDF.

## Menjalankan di komputer sendiri

Kebutuhan:

- PHP 8.4.1 ke atas, dengan ekstensi `intl`, `zip`, `mbstring`, `gd`, dan `pdo_sqlite` atau `pdo_pgsql`
- Composer
- Node.js 20.19 ke atas, atau 22.12 ke atas

```bash
composer setup            # pasang dependensi, buat .env, siapkan database, build tampilan
# isi ADMIN_PASSWORD di .env sebelum lanjut
php artisan db:seed       # isi akun admin, pelanggan contoh, dan layanan contoh
composer dev              # jalankan aplikasi
```

Bawaannya memakai SQLite. Untuk PostgreSQL, ubah bagian `DB_*` di `.env`, lalu jalankan `php artisan migrate`.

Admin masuk dengan `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`. Akun pelanggan contoh ada di `database/seeders/CustomerSeeder.php`.

## Data usaha dan harga

| Yang diubah | Tempatnya |
|---|---|
| Rekening, WhatsApp, cabang, jam buka, tahun berdiri, rating | `config/laundry.php` |
| Batas berat harga dasar dan tarif per kg tambahan | `config/laundry.php` |
| Kategori pengeluaran | `config/laundry.php` |
| Layanan dan harganya | tabel `products` |

Selama `is_placeholder` bernilai `true`, rekening dan WhatsApp ditandai sebagai contoh dan tidak bisa dipakai.

Semua harga dihitung di `app/Services/Pricing.php`. Warna, huruf, dan ukuran diatur di `resources/css/tokens.css`.

## Tes

```bash
php artisan test --compact
vendor/bin/pint --dirty   # rapikan kode PHP yang berubah
```

Tes memakai SQLite di memori, jadi database Anda tidak tersentuh.

## Deploy

1. **Cadangkan database.** Skrip deploy langsung menjalankan migrasi.
2. Atur `.env` di server:

   | Nama | Isi |
   |---|---|
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | hasil `php artisan key:generate --show`, dibuat sekali saja |
   | `APP_URL` | alamat website, dengan `https://` |
   | `APP_LOCALE` | `id` |
   | `DB_*` | koneksi database |
   | `ADMIN_EMAIL`, `ADMIN_PASSWORD` | akun admin pertama; hanya dipakai saat akun itu belum ada |
   | `MAIL_*` | akun SMTP; dengan `MAIL_MAILER=log`, email lupa password tidak terkirim |

3. Jalankan `bash build.sh`.
4. Pada deploy pertama, buat akun admin dan layanan awal:

   ```bash
   php artisan db:seed --force
   ```

5. Arahkan web server ke folder `public`.

Folder `storage/app/private` harus permanen karena berisi bukti transfer. Kalau server mengosongkan folder setiap kali deploy, bukti pembayaran ikut hilang.

Perintah `db:seed` tidak mengubah admin, layanan, atau harga yang sudah ada. Akun pelanggan contoh hanya dibuat kalau `APP_ENV=local`, jadi pastikan `APP_ENV` di server bernilai `production`.

## Sebelum dibuka untuk umum

- [ ] Data di `config/laundry.php` sudah asli dan `is_placeholder` sudah `false`
- [ ] Harga satuan di database sudah asli
- [ ] Password admin bukan password contoh lama yang pernah tertulis di repo
- [ ] Akun pelanggan contoh (`customer@laundry.com`) tidak ada di database server, atau sudah dinonaktifkan
- [ ] Email lupa password sudah dicoba sampai masuk ke kotak surat
- [ ] Bukti transfer masih bisa dibuka setelah deploy ulang
