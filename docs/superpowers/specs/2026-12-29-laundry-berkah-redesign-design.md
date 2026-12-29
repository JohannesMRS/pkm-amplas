# Spesifikasi Redesign Laundry Berkah

Tanggal: 29 Desember 2026
Status: menunggu persetujuan

Tanda **[usulan]** berarti keputusan perancang yang belum dibahas dan boleh dikoreksi.

## 1. Tujuan

Laundry Berkah membutuhkan identitas digital yang profesional, modern, terpercaya, dan mudah digunakan oleh pelanggan maupun admin.

Redesign berhasil jika:

- Pelanggan bisa memesan, memantau, dan membayar dari ponsel tanpa bertanya ke admin.
- Pelanggan memahami perkiraan harga sebelum memesan dan harga akhir setelah ditimbang.
- Admin langsung melihat pekerjaan yang harus ditangani hari ini.
- Semua halaman memakai satu nama, satu bahasa visual, dan bahasa Indonesia.

### Di luar cakupan

- Sistem login dan pembagian peran.
- Pengelolaan data per cabang. Tiga cabang hanya informasi di landing page.
- Payment gateway, notifikasi WhatsApp otomatis, dan mode gelap.
- Mengganti ejaan nilai `proccessing` di database.

### Yang harus dihindari

- Tampilan template SaaS: blob blur, kartu melayang, gradasi, emoji sebagai ikon, deretan tiga kartu identik, badge pil di atas judul, angka berjalan.
- Klaim yang tidak dikonfirmasi pemilik.
- Data contoh yang tampak seperti data asli.

## 2. Pendekatan

| Arah | Kelebihan | Kekurangan |
|---|---|---|
| **Blau & Lipatan (dipilih)** | Berakar dari dunia laundry, mudah dikenali | Membutuhkan foto kain yang baik |
| Editorial serif dan krem | Elegan | Mirip butik atau spa, umum |
| Hijau organik | Ramah | Mirip produk eco, tertukar dengan status berhasil |

**Cara pengerjaan [usulan]:** fondasi lebih dulu, lalu bertahap per alur. Mengganti semua halaman sekaligus sulit diperiksa, sedangkan memoles CSS lama akan mempertahankan empat salinan token yang ada.

## 3. Konten brand

| Data | Nilai | Sumber |
|---|---|---|
| Nama | Laundry Berkah | Pemilik |
| Monogram | LB | [usulan] |
| Berdiri | 2019 | Pemilik |
| Pesanan | 500+ | Pemilik |
| Rating | 4,7 | Pemilik |
| Cabang | 3 | Pemilik |
| Layanan | Kiloan dan satuan | Pemilik |
| Rekening | `Bank Contoh 0000000000 a.n. CONTOH` | Dummy |
| WhatsApp | `0800-0000-0000 (contoh)` | Dummy |
| Alamat dan jam buka | Diberi label "contoh" | Dummy |
| Foto | Gambar placeholder kain | Dummy |

Data usaha disimpan di `config/laundry.php`, bersama penanda `is_placeholder`. Selama penanda aktif:

- Halaman pembayaran menampilkan peringatan "Rekening contoh, jangan transfer".
- Tautan WhatsApp tidak aktif.
- Dashboard admin mengingatkan bahwa data usaha belum diisi.

## 4. Bahasa visual

Blau adalah pembilas biru yang secara tradisional dipakai agar cucian putih tampak cerah.

- **Swiss:** grid 12 kolom, rata kiri, garis tipis, angka sebagai elemen utama.
- **Editorial:** judul besar, komposisi asimetris, daftar harga seperti halaman cetak.
- **Organic Modernism:** satu lengkung kain, foto kain, bahasa yang hangat.

Elemen khas:

1. **Lipatan:** bidang kain dengan satu lengkung besar, maksimal sekali per halaman.
2. **Nota:** ringkasan pesanan berbentuk nota laundry.
3. **Label cucian:** nomor pesanan seperti tag yang dijepit di pakaian.

### Warna

| Token | Hex | Fungsi |
|---|---|---|
| `blau` | `#23408E` | Aksi utama, link |
| `blau-tua` | `#182E69` | Hover, footer |
| `bilas` | `#E3E8F4` | Permukaan kedua |
| `katun` | `#F8FAF9` | Latar halaman |
| `putih` | `#FFFFFF` | Nota, input |
| `tinta` | `#1B2A3A` | Teks utama |
| `tinta-pudar` | `#53606B` | Teks sekunder |
| `kunyit` | `#E9B33B` | Aksen; bukan warna teks di latar terang |
| `garis` | `#D3DADF` | Pemisah dekoratif |
| `garis-kontrol` | `#76828E` | Batas input |

| Status | Label | Teks | Latar |
|---|---|---|---|
| `pending` | Menunggu dijemput | `#7A5200` | `#FBEFD0` |
| `proccessing` | Sedang dicuci | `#23408E` | `#E3E8F4` |
| `ready` | Siap diantar | `#2F6B4F` | `#DFEBE1` |
| `completed` | Selesai | `#53606B` | `#E8EBED` |
| `canceled` | Dibatalkan | `#A63A2B` | `#F6E1DB` |

Status selalu memakai ikon dan teks, tidak hanya warna. Semua pasangan teks di atas memiliki kontras minimal 4,5:1.

### Tipografi

- Judul dan angka besar: **Bricolage Grotesque**.
- Teks, form, dan tabel: **Instrument Sans**.
- Kedua font disimpan di server sendiri [usulan].
- Uang dan berat memakai angka selebar tetap. Jika font tidak mendukung, pilih font angka pengganti.

| Peran | Mobile | Desktop | Line-height | Bobot |
|---|---|---|---|---|
| Display | 40 | 80 | 1,0 | 700 |
| H1 | 30 | 44 | 1,1 | 700 |
| H2 | 24 | 32 | 1,15 | 600 |
| H3 | 18 | 20 | 1,3 | 600 |
| Body | 16 | 16 | 1,6 | 400 |
| UI / tabel | 16 | 15 | 1,45 | 500 |
| Caption | 13 | 13 | 1,4 | 500 |

### Token lain

- Spacing: 4, 8, 12, 16, 24, 32, 48, 72, 112.
- Radius: 2 untuk nota dan tabel, 6 untuk tombol dan input, 120–240 untuk satu sudut lipatan.
- Shadow: hanya overlay, `0 12px 32px rgb(24 46 105 / .16)`.
- Fokus: outline 3px `blau`, offset 2px. Di atas bidang blau, outline memakai putih.
- Tinggi kontrol: 48px pelanggan, 44px admin.
- Motion: 120ms tekan, 200ms perubahan, 320ms panel. Mengikuti `prefers-reduced-motion`.
- Lebar konten: 1280 publik, 1120 pelanggan, 1440 admin.

Semua token berada di `@theme` pada `resources/css/app.css`. `public/admin/style.css` dan `public/customer/style.css` dihapus setelah halaman terakhir berpindah.

## 5. Komponen

Komponen Blade dengan `@props`:

| Kelompok | Komponen |
|---|---|
| Brand | logo, lipatan |
| Aksi | button, dialog konfirmasi |
| Form | field, input, select, textarea, password dengan tombol lihat, unggah file, ringkasan error, pilihan layanan |
| Pesanan | nota, badge status, badge pembayaran, jejak cucian, label nomor pesanan |
| Data | tabel yang menjadi daftar di mobile, pagination, keadaan kosong |
| Umpan balik | notifikasi hasil aksi |
| Layout | publik, autentikasi, pelanggan, admin |

Aturan:

- Label, ikon, dan warna status berasal dari satu sumber.
- Setiap layar memiliki satu tombol utama.
- Label input selalu terlihat. Error muncul di bawah input dan di ringkasan atas form.
- Tombol kirim menampilkan status proses dan mencegah klik ganda.
- Aksi yang sulit dibatalkan memakai dialog yang menjelaskan akibatnya.
- Notifikasi hasil aksi dan error ditampilkan oleh layout, sehingga berlaku di semua halaman.

## 6. Layout

| Area | Desktop ≥1024 | Tablet 768–1023 | Mobile <768 |
|---|---|---|---|
| Publik | 12 kolom, asimetris 7/5 | 8 kolom | 4 kolom, margin 20 |
| Pelanggan | Navigasi atas, konten dan nota sticky | Satu kolom | Navigasi bawah: Beranda, Pesan, Pesanan, Akun |
| Admin | Sidebar 240, tabel penuh | Sidebar ikon dan label kecil | Top bar dan drawer, daftar ringkas |

Alamat dan Profil berada di bawah Akun pada mobile.

## 7. Halaman

### Publik dan akun

- **Landing:** hero asimetris dengan foto kain; daftar harga dari database, dipisah kiloan dan satuan; kalkulator perkiraan harga; alur jemput, timbang, cuci, antar; fakta usaha tanpa animasi; tiga cabang; kontak. Tombol pesan mengarah ke form pesanan jika pelanggan sudah login. Biaya kelebihan berat ditulis di dekat harga.
- **Login:** form dan bidang blau; di mobile hanya form.
- **Daftar:** nama, email, nomor HP, password. Setelah itu pelanggan diarahkan menambah alamat jemput.
- **Lupa/reset password, verifikasi, konfirmasi password:** layout yang sama dengan login, bahasa Indonesia.

### Pelanggan

- **Beranda:** pesanan aktif beserta tindakan berikutnya. Jika belum ada, tampilkan ajakan memesan atau menambah alamat.
- **Buat pesanan:** satu halaman dengan tiga bagian: layanan, alamat, jadwal. Nota estimasi ikut berubah. Pelanggan boleh mengisi perkiraan berat atau jumlah. Tanpa isian, nota menampilkan harga dasar.
- **Pesanan saya:** daftar Aktif dan Riwayat.
- **Detail pesanan:** jejak cucian, nota, rekening dengan tombol salin, unggah bukti, dan status pengecekan bukti.
- **Alamat:** daftar alamat; peta dibuka saat menambah. Hasil pencarian bisa dipilih dengan keyboard. Koordinat tidak ditampilkan sebagai angka.
- **Profil:** data, keamanan, dan hapus akun terpisah.

### Admin

- **Dashboard:** jemput hari ini, antar hari ini, terlambat, dan bukti yang perlu dicek; kemudian pendapatan 7 hari dengan nilai yang terbaca.
- **Pesanan masuk:** daftar dan panel timbang. Layanan utama terisi otomatis. Admin dapat menambah baris satuan. Total dihitung langsung di layar dan dihitung ulang di server.
- **Transaksi:** pencarian nomor atau nama, filter status, tombol langkah berikutnya.
- **Detail pesanan (baru):** nota, alamat dengan tautan peta, riwayat, pembayaran, koreksi status.
- **Pembayaran:** antrean cek dengan bukti di samping tagihan, lalu riwayat.
- **Pengeluaran:** form berlabel dan total bulan berjalan.
- **Laporan:** pemilih bulan, pemasukan, pengeluaran, laba, dan dua rincian. PDF memakai gaya nota.
- **Pelanggan dan karyawan:** pencarian, detail, edit. Istilah karyawan diperbaiki.

## 8. Perubahan data

Database aplikasi adalah PostgreSQL, sedangkan pengujian memakai SQLite. Migrasi harus berjalan di keduanya dan hanya menambah kolom.

| Tabel | Kolom baru |
|---|---|
| `products` | `pricing_type`: `kiloan` (default) atau `satuan` |
| `orders` | `product_id` (boleh kosong), `estimated_quantity`, `pickup_label`, `pickup_address`, `pickup_latitude`, `pickup_longitude` |
| `payments` | `refunded_at` |

Pesanan lama tetap menampilkan `note` apa adanya. Isinya tidak diurai ke kolom baru, sehingga admin memilih layanan secara manual untuk pesanan lama yang masih menunggu.

## 9. Aturan bisnis

### Harga

- **Kiloan:** harga layanan berlaku sampai 7 kg. Kelebihannya Rp5.000/kg, dihitung proporsional seperti sekarang.
- **Satuan:** harga × jumlah; jumlah harus bilangan bulat minimal 1.
- Satu perhitungan di server dipakai untuk landing, estimasi, dan harga akhir.
- Total pesanan adalah jumlah semua baris rincian.

Contoh: Cuci Setrika 8 kg (Rp25.000 + Rp5.000) dan 1 bed cover Rp35.000 menghasilkan Rp65.000. Harga bed cover adalah dummy.

### Pesanan campuran

- Pelanggan memilih satu layanan utama, kiloan atau satuan.
- Saat menimbang, admin mengonfirmasi layanan utama dan dapat menambah beberapa baris satuan.
- Maksimal satu baris kiloan per pesanan [usulan].
- Hanya pesanan `pending` yang dapat ditimbang. Semua baris, total, dan riwayat status disimpan dalam satu transaksi database, sehingga klik ganda tidak menggandakan biaya.

### Status

- Langkah normal: `pending` → `proccessing` → `ready` → `completed`.
- Perpindahan dari `pending` ke `proccessing` hanya melalui proses timbang.
- Admin dapat mengoreksi status di detail pesanan dengan konfirmasi [usulan].
- Setiap perubahan dicatat di riwayat.

### Pembayaran

| Aksi admin | Hasil |
|---|---|
| Konfirmasi lunas | Mengisi `paid_at`, mengosongkan `refunded_at`; metode tunai atau transfer dipilih admin |
| Kembali ke belum bayar | Mengosongkan `paid_at` dan `refunded_at`; bukti tetap tersimpan |
| Dikembalikan | Mengisi `refunded_at`; `paid_at` dan bukti tetap tersimpan |

- Pendapatan adalah pembayaran yang memiliki `paid_at` dan tidak memiliki `refunded_at`. Berlaku sama untuk dashboard, laporan, dan PDF.
- Refund mengurangi pendapatan pada bulan pembayaran awal [usulan].
- "Bukti sedang dicek" berarti ada bukti dan pesanan belum lunas.

### Bukti transfer

- File baru disimpan di penyimpanan privat dan dibuka melalui halaman yang memeriksa hak akses: hanya pemilik pesanan dan admin.
- Satu perintah pemindahan disediakan untuk file lama, dapat dijalankan berulang, dan menghapus salinan publik setelah berhasil.

### Akun

- Edit karyawan tidak lagi meminta `role`, dan perubahan email disimpan dengan pemeriksaan email unik.
- Menghapus akun ikut menghapus pesanan, tetapi database menolak jika pesanan memiliki pembayaran. Akun yang memiliki pesanan tidak dapat dihapus sendiri; halaman menjelaskan alasannya dan mengarahkan ke admin [usulan].

### Bahasa, waktu, dan nomor

- Locale `id` dan zona waktu `Asia/Jakarta`; terjemahan validasi, autentikasi, dan pagination disediakan.
- Waktu lama tersimpan dalam UTC dan tidak dikonversi, sehingga tampil 7 jam lebih awal dari kejadian sebenarnya [usulan].
- Nomor pesanan baru memakai `LB-`; nomor lama tetap.

### Data awal

Seeder layanan dapat dijalankan berulang tanpa duplikasi:

- Kiloan: Cuci Kering Rp15.000, Cuci Kering + Lipat Rp20.000, Cuci Setrika Rp25.000.
- Satuan dengan harga dummy: Bed Cover Rp35.000, Jas Rp30.000, Selimut Rp25.000.

Seeder tidak menimpa harga layanan yang sudah ada.

## 10. Deployment

- `Dockerfile` memakai PHP 8.2, sedangkan aplikasi meminta PHP 8.3 atau lebih baru. Versi harus dinaikkan agar image dapat dibangun.
- Migrasi berjalan otomatis saat container dimulai dan di `build.sh`. Backup database harus dibuat **sebelum** deploy.
- Penyimpanan bukti transfer harus permanen, agar file tidak hilang saat container diganti.
- Locale produksi harus diatur di environment server.

## 11. Tahapan

| Tahap | Isi | Selesai jika |
|---|---|---|
| 1. Fondasi | Brand, token, font, bahasa, waktu, komponen, layout | Tidak ada lagi nama "Kece" atau "Amplas" |
| 2. Data dan aturan | Migrasi, harga, pembayaran, bukti privat, seeder | Pengujian aturan bisnis lulus |
| 3. Pelanggan | Beranda, pesan, daftar, detail, alamat, profil | Alur pesan sampai unggah bukti berjalan di 375px |
| 4. Admin | Dashboard, timbang, transaksi, detail, pembayaran | Pesanan campuran dapat diselesaikan sampai lunas |
| 5. Publik dan akun | Landing, login, daftar, password | Harga landing sama dengan database |
| 6. Pendukung | Pengeluaran, laporan, PDF, pelanggan, karyawan | Total laporan dan PDF sama |
| 7. Pemeriksaan akhir | Aksesibilitas, responsif, CSS lama dihapus | Seluruh pengujian lulus |

## 12. Pengujian

Otomatis:

- Harga kiloan pada 1, 7, 7,5, dan 10 kg; satuan; campuran; jumlah satuan pecahan ditolak.
- Timbang dua kali tidak menggandakan biaya.
- Perubahan pembayaran tidak menghapus catatan; refund tidak dihitung sebagai pendapatan.
- Pelanggan lain dan tamu tidak dapat membuka bukti transfer.
- Alamat pesanan tetap ada setelah alamat asli dihapus.
- Edit karyawan berhasil dan tidak mengubah peran.
- Pesanan lama tanpa kolom baru tetap dapat dibuka.

Manual:

- Lebar 375, 768, 1024, dan 1440px tanpa scroll horizontal halaman.
- Seluruh alur dapat dijalankan dengan keyboard dan fokus selalu terlihat.
- Tampilan pada zoom 200% dan reduced motion.

## 13. Sebelum dibuka untuk umum

- Ganti seluruh data dummy: rekening, WhatsApp, alamat, jam buka, foto, dan harga satuan.
- Matikan penanda `is_placeholder`.
- Ganti password akun bawaan, karena tertulis di seeder dalam repository.
- Pindahkan bukti transfer lama ke penyimpanan privat.
