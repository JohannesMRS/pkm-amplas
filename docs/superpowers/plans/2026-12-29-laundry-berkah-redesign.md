# Laundry Berkah Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Mengganti tampilan dan alur Laundry Berkah dengan bahasa visual "Blau & Lipatan", sekaligus memperbaiki harga, pembayaran, dan data pesanan yang menopangnya.

**Architecture:** Aplikasi tetap Laravel + Blade. Aturan bisnis dipindah ke service kecil (`Pricing`, `WeighOrder`, `PaymentLedger`), label status ke enum, dan tampilan ke komponen Blade dengan token di `@theme`. Halaman dipindah satu per satu; CSS lama hanya dimuat oleh halaman yang belum dipindah.

**Tech Stack:** PHP ≥8.3, Laravel 13, Blade, Tailwind 4, Alpine.js 3, Vite 8, PostgreSQL (aplikasi), SQLite in-memory (test), DomPDF, Leaflet.

**Spec:** `docs/superpowers/specs/2026-12-29-laundry-berkah-redesign-design.md`

## Global Constraints

- Nama brand hanya "Laundry Berkah", monogram "LB". Semua teks antarmuka berbahasa Indonesia.
- Warna, tipografi, spacing, radius, shadow, dan motion hanya dari spec §4. Tidak ada hex di file Blade, kecuali PDF.
- Tidak ada blob blur, gradasi, emoji sebagai ikon, kartu melayang, badge pil di atas judul, atau angka berjalan.
- Teks minimal 13px; input 16px di mobile. Tinggi kontrol 48px pelanggan, 44px admin.
- Kontras teks ≥4,5:1. Status selalu ikon + teks. Fokus: outline 3px `blau`, offset 2px.
- Migrasi hanya menambah kolom dan harus berjalan di PostgreSQL dan SQLite.
- Nilai `proccessing` di database tidak diganti.
- Kiloan: harga dasar sampai 7 kg, lalu Rp5.000/kg proporsional. Satuan: harga × jumlah bulat ≥1.
- Locale `id`, zona waktu `Asia/Jakarta`. Data waktu lama tidak dikonversi.
- Data dummy selalu tampak sebagai contoh.
- Di setiap task: pindahkan logika query keluar dari Blade, dan jalankan `php artisan test` sebelum commit.

## Review Focus

1. **Berat diketik dengan koma (`7,5`)**: diterima sebagai 7,5 kg, bukan ditolak. → Task 6
2. **Pesanan dikoreksi ke `pending` lalu ditimbang lagi**: rincian lama diganti, biaya tidak dobel. → Task 7
3. **Tombol langkah berikutnya diklik dua kali atau dari halaman usang**: status maju satu langkah saja. → Task 7
4. **`?month=` berisi nilai tidak valid**: laporan memakai bulan berjalan, bukan error 500. → Task 16
5. **Bukti transfer lama yang belum dipindahkan**: tetap bisa dibuka oleh pihak yang berhak. → Task 8

## Struktur File

| Lokasi | Tanggung jawab |
|---|---|
| `config/laundry.php` | Data usaha, aturan berat |
| `app/Enums/{OrderStatus,PaymentStatus,PricingType}.php` | Label, ikon, warna, langkah status |
| `app/Support/Rupiah.php` | Format uang |
| `app/Services/{Pricing,WeighOrder,PaymentLedger}.php` | Aturan bisnis |
| `resources/css/app.css` | Token dan gaya dasar |
| `resources/views/components/ui/*` | Button, field, dialog, tabel, notifikasi |
| `resources/views/components/order/*` | Nota, status, jejak, label nomor |
| `resources/views/components/brand/*` | Logo, lipatan |
| `resources/views/layouts/{public,auth,customer,admin}.blade.php` | Empat layout |

---

## Tahap 1: Fondasi

### Task 1: Titik awal yang aman

**Files:**
- Modify: `tests/TestCase.php`, `tests/Feature/Auth/{AuthenticationTest,RegistrationTest}.php`, `database/factories/UserFactory.php`, `routes/web.php`

**Interfaces:**
- Produces: `User::factory()->admin()`; factory default `role=customer`, `is_active=true`, `phone='081200000000'`. Route `dashboard` mengalihkan sesuai peran.

- [ ] **Step 1:** Pastikan berada di branch `redesign` (sudah dibuat pemilik; spec sudah di-commit). Commit plan ini.
- [ ] **Step 2:** Pasang Laravel Boost sesuai `CLAUDE.md`: `composer require laravel/boost --dev`, lalu `php artisan boost:install`. Baca ulang `AGENTS.md`; aturannya berlaku untuk task berikutnya. Commit terpisah.
- [ ] **Step 3:** Panggil `$this->withoutVite()` di `TestCase::setUp()`.
- [ ] **Step 4:** Perbarui test usang. Login mengharapkan `route('customer.dashboard')`; registrasi mengirim `phone` dan mengharapkan `route('customer.dashboard')`. Tambahkan:

```php
public function test_dashboard_redirects_by_role(): void
{
    $this->actingAs(User::factory()->create())->get('/dashboard')->assertRedirect(route('customer.dashboard'));
    $this->actingAs(User::factory()->admin()->create())->get('/dashboard')->assertRedirect(route('admin.dashboard'));
}
```

- [ ] **Step 5:** Jalankan `php artisan test`. Expected: test baru FAIL.
- [ ] **Step 6:** Implementasikan state factory dan pengalihan. Jalankan lagi. Expected: semua PASS.
- [ ] **Step 7:** Commit `test: perbarui baseline pengujian`.

### Task 2: Data usaha, bahasa, dan waktu

**Files:**
- Modify: `config/laundry.php`, `config/app.php`, `.env.example`, `.env` (hanya `APP_NAME`, `APP_LOCALE`), `phpunit.xml`
- Create: `lang/id/{auth,passwords,pagination,validation}.php`, `lang/id.json`
- Test: `tests/Feature/LocalizationTest.php`

**Interfaces:**
- Produces: key config `laundry.*`: `name`, `monogram`, `since` (2019), `stats.orders` ('500+'), `stats.rating` ('4,7'), `bank.{name,number,holder}`, `whatsapp.{display,url}`, `branches` (3 × `name,address,hours`), `is_placeholder` (true), `min_weight` (7), `extra_rate_per_kg` (5000).

- [ ] **Step 1:** Tulis test:

```php
public function test_validation_messages_are_indonesian(): void
{
    $this->post('/login', [])->assertSessionHasErrors(['email' => 'Email wajib diisi.']);
}

public function test_today_follows_jakarta_time(): void
{
    $this->travelTo(Carbon::parse('2026-12-31 18:00', 'UTC'));
    $this->assertSame('2027-01-01', today()->toDateString());
    $this->assertSame('01 Januari 2027', today()->translatedFormat('d F Y'));
}
```

- [ ] **Step 2:** Jalankan `php artisan test --filter=LocalizationTest`. Expected: FAIL.
- [ ] **Step 3:** Isi config dengan nilai spec §3. Rekening: `Bank Contoh`, `0000000000`, `CONTOH`. WhatsApp: `0800-0000-0000 (contoh)`, url `null`. Cabang: "Cabang 1–3 (contoh)".
- [ ] **Step 4:** Set locale dan timezone. Terjemahkan file bahasa untuk semua rule yang dipakai aplikasi; `attributes` berisi nama field Indonesia.
- [ ] **Step 5:** Jalankan test. Expected: PASS. Commit `feat: data usaha, bahasa Indonesia, dan WIB`.

### Task 3: Status dan format uang

**Files:**
- Create: `app/Enums/{OrderStatus,PaymentStatus}.php`, `app/Support/Rupiah.php`
- Test: `tests/Unit/OrderStatusTest.php`, `tests/Unit/RupiahTest.php`

**Interfaces:**
- Produces:
  - `OrderStatus`: case `Pending`, `Processing='proccessing'`, `Ready`, `Completed`, `Canceled`; `label(): string`, `icon(): string`, `tone(): string`, `next(): ?self`
  - `PaymentStatus`: case `Unpaid`, `Paid`, `Refunded`; `label()`, `icon()`, `tone()`
  - `Rupiah::format(int|float|string $amount): string`

- [ ] **Step 1:** Tulis test:

```php
$this->assertSame('Sedang dicuci', OrderStatus::from('proccessing')->label());
$this->assertNull(OrderStatus::Pending->next());      // hanya lewat timbang
$this->assertSame(OrderStatus::Ready, OrderStatus::Processing->next());
$this->assertSame(OrderStatus::Completed, OrderStatus::Ready->next());
$this->assertNull(OrderStatus::Canceled->next());
$this->assertSame('Rp25.000', Rupiah::format('25000.00'));
```

- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan. Label pesanan dari spec §4; label pembayaran: "Belum dibayar", "Lunas", "Dikembalikan".
- [ ] **Step 4:** Jalankan dan pastikan PASS. Commit `feat: satu sumber label status dan format rupiah`.

### Task 4: Token dan komponen inti

**Files:**
- Modify: `resources/css/app.css`, `resources/js/app.js`, `package.json`, `public/admin/style.css:1-32` (titik koma pada `:root`)
- Create: `resources/views/components/brand/{logo,lipatan}.blade.php`
- Create: `resources/views/components/ui/{button,field,input,select,textarea,password,file,error-summary,dialog,notice,table,empty,pagination,icon}.blade.php`
- Create: `resources/views/components/order/{status,payment-status,number,track,nota}.blade.php`
- Test: `tests/Feature/ComponentTest.php`

**Interfaces:**
- Consumes: enum Task 3, `Rupiah`
- Produces:
  - `<x-ui.button variant="primary|secondary|text|danger" :href size="md|lg">`
  - `<x-ui.field name label :hint :required>`; slot berisi kontrol. Kontrol menerima `name`, dan membuat `id`, `aria-describedby`, `aria-invalid` sendiri
  - `<x-ui.dialog id title confirm tone>`; slot berisi penjelasan, dibuka dengan event Alpine `open-dialog`
  - `<x-order.status :status>`, `<x-order.payment-status :status>`, `<x-order.number :value>`
  - `<x-order.track :order>`; langkah selesai, sekarang, berikutnya
  - `<x-order.nota :lines :total :title>`; `lines` = array `{name, quantity, unit, subtotal}`; `total` null berarti "Menunggu ditimbang"

- [ ] **Step 1:** Tulis test dengan `$this->blade()`:
  - status `proccessing` menampilkan teks "Sedang dicuci" dan ikon `aria-hidden="true"`
  - field dengan error memiliki `aria-invalid="true"` dan `aria-describedby` yang menunjuk ke id pesan error
  - nota dengan `total=null` menampilkan "Menunggu ditimbang"
  - langkah aktif pada track memiliki `aria-current="step"`
- [ ] **Step 2:** Jalankan `--filter=ComponentTest`. Expected: FAIL.
- [ ] **Step 3:** Pasang `@fontsource-variable/bricolage-grotesque` dan `@fontsource-variable/instrument-sans`. Hapus aturan lama di `app.css` (duplikat CSS lama), lalu tulis token spec §4 di `@theme`. Tambahkan gaya fokus dan `prefers-reduced-motion`.
- [ ] **Step 4:** Implementasikan komponen. Ikon berupa SVG inline 1,5px dari satu set (Phosphor). Dialog memakai elemen `<dialog>`. Tombol submit nonaktif setelah form dikirim, dan aktif kembali pada event `pageshow`.
- [ ] **Step 5:** Bandingkan lebar `Rp1.111` dan `Rp8.888` di browser dengan `tabular-nums`. Jika berbeda, pakai `Hanken Grotesk` untuk angka dan periksa ulang.
- [ ] **Step 6:** Jalankan test dan `npm run build`. Expected: PASS dan build sukses. Commit `feat: token Blau & Lipatan dan komponen inti`.

### Task 5: Empat layout

**Files:**
- Create: `resources/views/layouts/{public,auth}.blade.php`
- Modify: `resources/views/layouts/{customer,admin}.blade.php`
- Test: `tests/Feature/LayoutTest.php`

**Interfaces:**
- Produces: layout dengan `@section('title')` dan `@section('content')`. Halaman yang sudah dipindah menulis `@section('modern', '1')`; tanpa itu, layout pelanggan/admin memuat CSS lama. Notifikasi `session('status')` dan ringkasan error dirender layout.

- [ ] **Step 1:** Tulis test:
  - dashboard admin dan pelanggan memuat "Laundry Berkah", serta tidak memuat "Amplas" atau "Kece"
  - keduanya memiliki tautan "Lewati ke konten" dan `aria-current="page"` pada menu aktif
  - admin dengan `session('status')` melihat pesannya di `/admin/orders/incoming`
  - saat `is_placeholder=true`, layout admin memuat "Data usaha belum diisi"
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan layout spec §6. Navigasi bawah pelanggan memakai `safe-area-inset-bottom` dan konten diberi ruang di bawahnya. Drawer admin dapat ditutup dengan Escape dan mengembalikan fokus. "Keluar" dipisah dari menu utama. Hapus pesan status ganda di `admin/orders/index`.
- [ ] **Step 4:** Jalankan test. Periksa 375, 768, 1024, 1440px. Commit `feat: layout baru publik, akun, pelanggan, dan admin`.

---

## Tahap 2: Data dan aturan

### Task 6: Struktur data dan harga

**Files:**
- Create: `database/migrations/2026_12_29_000001_add_redesign_columns.php`, `app/Enums/PricingType.php`, `app/Services/Pricing.php`, `app/Http/Controllers/PriceEstimateController.php`, `database/seeders/ProductSeeder.php`, `database/factories/{Product,Order,Payment}Factory.php`
- Modify: `app/Models/{Product,Order,Payment}.php`, `database/seeders/DatabaseSeeder.php`, `routes/web.php`
- Test: `tests/Unit/PricingTest.php`, `tests/Feature/{PriceEstimateTest,ProductSeederTest}.php`

**Interfaces:**
- Produces:
  - Kolom spec §8. `products.pricing_type` bertipe string, default `kiloan`; `orders.product_id` `nullOnDelete`
  - `Order::product(): BelongsTo`; cast tanggal untuk `pickup_date`, `delivery_date`, `paid_at`, `refunded_at`
  - `Pricing::subtotal(Product $product, float $quantity): float`; melempar `InvalidArgumentException` untuk jumlah tidak valid
  - `Pricing::normalize(string|int|float|null $value): ?float`; koma menjadi titik
  - `GET /estimasi-harga?lines[0][product_id]=&lines[0][quantity]=` bernama `price.estimate`, throttle 60/menit, mengembalikan `{lines: [{product_id, subtotal, formatted}], total, formatted}`
  - Factory: `Product::factory()->satuan()`, `Order::factory()->weighed()`

- [ ] **Step 1:** Tulis test harga dengan layanan Rp25.000:

| Tipe | Jumlah | Hasil |
|---|---|---|
| kiloan | 1 | 25000 |
| kiloan | 7 | 25000 |
| kiloan | 7,5 | 27500 |
| kiloan | 10 | 40000 |
| satuan | 3 | 75000 |
| satuan | 1,5 atau 0 | exception |

- [ ] **Step 2:** Tulis test endpoint: quantity `"7,5"` menghasilkan `total` 27500; layanan nonaktif menghasilkan 422. Tulis test seeder: dijalankan dua kali tetap 6 layanan; harga yang sudah diubah tidak tertimpa; bila layanan kiloan sudah ada, seeder hanya menambah satuan (nama di database berbeda dari landing).
- [ ] **Step 3:** Jalankan dan pastikan FAIL.
- [ ] **Step 4:** Implementasikan migrasi, model, service, endpoint, factory, dan seeder. Nilai seeder dari spec §9; satuan memakai `unit='potong'` dan deskripsi "Harga contoh".
- [ ] **Step 5:** Jalankan test. Expected: PASS.
- [ ] **Step 6:** Backup database lokal dengan `pg_dump` ke luar folder proyek dan pastikan ukurannya tidak nol. Baru jalankan `php artisan migrate`, lalu `php artisan db:seed --class=ProductSeeder`. Expected: 9 pesanan lama tetap ada.
- [ ] **Step 7:** Commit `feat: harga kiloan dan satuan serta kolom pesanan baru`.

### Task 7: Timbang dan status

**Files:**
- Create: `app/Services/WeighOrder.php`, `app/Http/Requests/WeighOrderRequest.php`
- Modify: `app/Http/Controllers/Admin/OrderController.php`, `routes/web.php`
- Test: `tests/Feature/Admin/{WeighOrderTest,OrderStatusTest}.php`

**Interfaces:**
- Consumes: `Pricing`
- Produces:
  - `WeighOrder::handle(Order $order, array $lines, User $admin): Order`; `lines` = `[{product_id, quantity}]`
  - `admin.orders.process` menerima `lines[]`
  - `POST admin/orders/{order}/advance` bernama `admin.orders.advance`, field `from`
  - `admin.orders.updateStatus` tetap ada untuk koreksi

- [ ] **Step 1:** Tulis test:
  - 8 kg (Rp25.000) + 1 bed cover (Rp35.000) → total 65000, status `proccessing`, dua rincian, satu riwayat baru
  - proses kedua pada pesanan yang sama → error, total tetap 65000
  - pesanan ditimbang, dikoreksi ke `pending`, ditimbang lagi → hanya rincian baru yang tersisa
  - dua baris kiloan → error pada `lines`
  - quantity `"7,5"` diterima
  - `advance` dengan `from=proccessing` dua kali → status `ready`, bukan `completed`, dan kiriman kedua mendapat error
  - koreksi pesanan tanpa rincian ke `proccessing`, `ready`, atau `completed` → ditolak
  - pelanggan mengakses route ini → 403
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan dalam transaksi database dengan `lockForUpdate()` pada pesanan; status diperiksa setelah kunci didapat. Rincian lama dihapus sebelum rincian baru dibuat.
- [ ] **Step 4:** Sesuaikan form lama di `admin/orders/incoming` agar mengirim `lines[0][...]`, supaya halaman tetap bekerja sampai Task 12.
- [ ] **Step 5:** Jalankan dan pastikan PASS. Commit `feat: timbang pesanan campuran dan langkah status aman`.

### Task 8: Pembayaran dan bukti privat

**Files:**
- Create: `app/Services/PaymentLedger.php`, `app/Http/Controllers/PaymentProofController.php`, `app/Console/Commands/PrivatizePaymentProofs.php`
- Modify: `app/Models/Payment.php`, `app/Http/Controllers/Admin/{Order,Dashboard,Report}Controller.php`, `app/Http/Controllers/Customer/OrderController.php`, `routes/web.php`, view yang menautkan `storage/`
- Test: `tests/Feature/{PaymentLedgerTest,PaymentProofTest}.php`

**Interfaces:**
- Produces:
  - `PaymentLedger::markPaid(Order $order, string $method): void`, `markUnpaid(Order $order): void`, `markRefunded(Order $order): void`
  - `Payment::revenue()` query scope: `paid_at` terisi dan `refunded_at` kosong
  - `admin.orders.updatePaymentStatus` menerima `payment_status`, dan `method` (`cash|transfer`) wajib saat `paid`
  - `GET /pesanan/{order}/bukti` bernama `orders.proof`
  - Command `payments:privatize-proofs`

- [ ] **Step 1:** Tulis test:
  - lunas → belum dibayar: catatan dan `proof` tetap ada, `paid_at` null
  - lunas → dikembalikan: `paid_at` tetap, `refunded_at` terisi, pendapatan dashboard dan laporan 0
  - dikembalikan → lunas: `refunded_at` null
  - refund pada pesanan yang belum pernah lunas → error
  - menandai lunas pesanan yang belum ditimbang (`total_price` 0) → error
  - upload baru masuk disk `local`, bukan `public`
  - pemilik dan admin → 200; pelanggan lain → 403; tamu → login; file tidak ada → 404
  - file yang hanya ada di disk `public` tetap dapat dibuka pemiliknya
  - command dijalankan dua kali: file ada di `local`, hilang dari `public`, tanpa error
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan. Bukti dicari di `local`, lalu `public`. Command menghapus salinan publik hanya setelah ukuran salinan privat cocok. Respons bukti memakai `X-Content-Type-Options: nosniff` dan `Cache-Control: private, no-store`.
- [ ] **Step 4:** Ganti semua perhitungan pendapatan dengan `Payment::revenue()`.
- [ ] **Step 5:** Jalankan dan pastikan PASS. Commit `feat: catatan pembayaran permanen dan bukti transfer privat`.

---

## Tahap 3: Pelanggan

### Task 9: Buat pesanan

**Files:**
- Modify: `app/Http/Controllers/Customer/OrderController.php`, `resources/views/customer/orders/create.blade.php`, `resources/js/app.js`
- Create: `resources/js/price-estimate.js`, `resources/views/components/order/service-picker.blade.php`
- Test: `tests/Feature/Customer/CreateOrderTest.php`

**Interfaces:**
- Consumes: `price.estimate`, `Pricing::normalize`, `<x-order.nota>`
- Produces: `Alpine.data('priceEstimate', ({ url, lines }) => …)` dengan `total`, `formatted`, `loading`, `failed`, `addLine(productId)`, `removeLine(index)`, `refresh()`; dipakai Task 12 dan 14

- [ ] **Step 1:** Tulis test:
  - pesanan menyimpan `product_id`, `estimated_quantity`, label, alamat, dan koordinat jemput; `note` hanya berisi catatan pelanggan
  - nomor cocok dengan `/^LB-\d{6}-[A-Z0-9]{4}$/`
  - alamat asli dihapus → `pickup_address` pesanan tetap ada
  - layanan nonaktif, alamat milik orang lain, dan tanggal antar sebelum jemput → ditolak, input lama tetap terisi
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan penyimpanan dan halaman spec §7: layanan (radio, dikelompokkan kiloan dan satuan), alamat, jadwal, nota estimasi. Di mobile, nota berada sebelum tombol kirim. Hasil estimasi diumumkan lewat `aria-live="polite"`; permintaan ditunda 300ms dan yang usang dibatalkan. Jika estimasi gagal, form tetap dapat dikirim.
- [ ] **Step 4:** Jalankan test dan periksa 375px. Commit `feat: form pesanan dengan nota estimasi`.

### Task 10: Beranda, daftar, dan detail pesanan

**Files:**
- Modify: `app/Http/Controllers/Customer/{Dashboard,Order}Controller.php`, `resources/views/customer/dashboard.blade.php`, `resources/views/customer/orders/{index,show}.blade.php`
- Create: `resources/views/components/order/row.blade.php`
- Test: `tests/Feature/Customer/OrderPagesTest.php`

**Interfaces:**
- Produces: `Order::nextCustomerAction(): ?string`; nilai `pay`, `proof_in_review`, atau `null`. `<x-order.row :order>`

- [ ] **Step 1:** Tulis test:
  - pesanan sudah ditimbang dan belum dibayar → beranda memuat "Bayar sekarang"; setelah bukti diunggah → "Bukti sedang dicek"
  - pengguna tanpa alamat melihat ajakan menambah alamat
  - `/customer/orders?tab=riwayat` hanya berisi pesanan selesai dan dibatalkan; pagination mempertahankan `tab`
  - detail memuat rekening dari config, dan "Rekening contoh, jangan transfer" saat `is_placeholder=true`
  - pesanan lama tanpa `product_id` dan `pickup_address` tetap 200 dan menampilkan `note`
  - pesanan orang lain → 403
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan spec §7. Tombol salin rekening memberi konfirmasi teks dan nonaktif selama data dummy. Pembatalan memakai `<x-ui.dialog>`.
- [ ] **Step 4:** Jalankan test dan periksa alur sampai unggah bukti di 375px. Commit `feat: beranda dan pelacakan pesanan pelanggan`.

### Task 11: Alamat dan profil

**Files:**
- Modify: `resources/views/customer/addresses/index.blade.php`, `resources/views/profile/**`, `app/Http/Controllers/ProfileController.php`, `app/Http/Requests/ProfileUpdateRequest.php`
- Create: `resources/js/address-map.js`
- Test: `tests/Feature/ProfileTest.php`, `tests/Feature/Customer/AddressTest.php`

- [ ] **Step 1:** Tulis test:
  - `phone` dan `address` pada profil tersimpan (saat ini diabaikan); `phone` memakai aturan `sometimes|required` dan format yang sama dengan registrasi
  - pengguna dengan pesanan tidak dapat menghapus akun: tetap ada, dan halaman menjelaskan "Hubungi admin"
  - pengguna tanpa pesanan tetap dapat menghapus akun
  - profil admin memakai navigasi admin, bukan navigasi pelanggan
  - alamat pertama menjadi alamat utama; menghapus alamat orang lain → 403
- [ ] **Step 2:** Jalankan dan pastikan FAIL pada perilaku baru.
- [ ] **Step 3:** Implementasikan. Pindahkan skrip peta ke modul Vite dan Leaflet ke npm. Peta dimuat saat form tambah dibuka. Hasil pencarian memakai tombol dalam daftar: Tab/panah, Enter, Escape.
- [ ] **Step 4:** Jalankan test, lalu pilih alamat hanya dengan keyboard. Commit `feat: alamat dan profil baru`.

---

## Tahap 4: Admin

### Task 12: Dashboard dan pesanan masuk

**Files:**
- Modify: `app/Http/Controllers/Admin/{Dashboard,Order}Controller.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/admin/orders/incoming.blade.php`
- Create: `resources/views/admin/orders/_weigh-panel.blade.php`
- Test: `tests/Feature/Admin/{DashboardTest,IncomingOrdersTest}.php`

**Interfaces:**
- Consumes: `priceEstimate`, `admin.orders.process`
- Produces: scope `Order::pickupToday()`, `deliveryToday()`, `late()`, `awaitingProofReview()`

- [ ] **Step 1:** Tulis test untuk tiap scope:
  - `pickupToday`: `pending` dengan jadwal jemput hari ini
  - `deliveryToday`: `proccessing` atau `ready` dengan jadwal antar hari ini
  - `late`: jadwal terkait sudah lewat; `completed` dan `canceled` tidak pernah masuk
  - `awaitingProofReview`: belum dibayar, ada bukti, tidak dibatalkan
  - pesanan masuk memilih `product_id` pelanggan secara otomatis dan menampilkan alamat jemput
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan. Pekerjaan hari ini di atas, pendapatan 7 hari di bawah dengan nilai tertulis di tiap batang dan tabel untuk pembaca layar. Panel timbang memakai input desimal, tombol "Tambah item satuan", dan total langsung. Setelah error, isian tetap ada dan panel pesanan terkait terbuka.
- [ ] **Step 4:** Jalankan test, lalu timbang pesanan campuran di browser. Commit `feat: dashboard kerja harian dan panel timbang`.

### Task 13: Transaksi, detail, dan pembayaran

**Files:**
- Modify: `app/Http/Controllers/Admin/{Order,Payment}Controller.php`, `resources/views/admin/orders/index.blade.php`, `resources/views/admin/payments/index.blade.php`, `routes/web.php`
- Create: `resources/views/admin/orders/show.blade.php`
- Test: `tests/Feature/Admin/{OrderListTest,OrderDetailTest,PaymentQueueTest}.php`

**Interfaces:**
- Produces: `GET admin/orders/{order}` bernama `admin.orders.show`, `whereNumber('order')`; parameter `q` dan `status` pada daftar

- [ ] **Step 1:** Tulis test:
  - `q` menemukan nomor pesanan dan nama tanpa membedakan huruf besar/kecil (SQLite dan PostgreSQL); pagination mempertahankan filter
  - daftar menampilkan tombol langkah berikutnya, dan tidak lagi memuat `onchange="this.form.submit()"`
  - detail pesanan lama dan baru sama-sama 200
  - antrean pembayaran hanya memuat `awaitingProofReview`; setelah dikonfirmasi pindah ke riwayat
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan spec §7. Koreksi status, refund, dan kembali ke belum dibayar berada di detail pesanan dengan dialog. Bukti gambar tampil di samping tagihan; PDF berupa tautan.
- [ ] **Step 4:** Jalankan test, lalu selesaikan satu pesanan campuran sampai lunas di browser. Commit `feat: detail pesanan dan antrean cek pembayaran`.

---

## Tahap 5: Publik dan akun

### Task 14: Landing page

**Files:**
- Modify: `app/Http/Controllers/HomeController.php`, `resources/views/index.blade.php`
- Create: `public/images/kain-contoh.svg`
- Test: `tests/Feature/LandingTest.php`

- [ ] **Step 1:** Tulis test:
  - harga layanan aktif dari database tampil, layanan nonaktif tidak
  - memuat "2019", "500+", "4,7", tiga cabang, dan biaya "Rp5.000/kg" setelah 7 kg
  - tombol pesan: tamu → `register`, pelanggan → `customer.orders.create`, admin → `admin.dashboard`
  - tidak ada `href="#"`; saat data dummy, WhatsApp bukan tautan
  - tanpa layanan aktif, halaman tetap 200 dengan pesan pengganti
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan spec §7. Judul hero: "Cucian beres, hari kembali lapang." Tombol: "Jemput cucian saya". Urutan: hero, harga + kalkulator, cara kerja, tentang, cabang, kontak. Konten terlihat tanpa JavaScript.
- [ ] **Step 4:** Jalankan test dan periksa empat lebar layar. Commit `feat: landing page Laundry Berkah`.

### Task 15: Masuk, daftar, dan password

**Files:**
- Modify: `resources/views/auth/*.blade.php`, `app/Http/Controllers/Auth/RegisteredUserController.php`
- Test: `tests/Feature/Auth/*`

- [ ] **Step 1:** Tulis test: registrasi tanpa `address` berhasil dan mengarah ke `customer.addresses.index`; keenam halaman auth memuat "Laundry Berkah" dan `lang="id"`; halaman lupa password tidak memuat "Forgot your password".
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Pindahkan keenam halaman ke `layouts.auth` dengan komponen Task 4. Pertahankan atribut `autocomplete`; tempel password tidak diblokir.
- [ ] **Step 4:** Jalankan dan pastikan PASS. Commit `feat: halaman akun berbahasa Indonesia`.

---

## Tahap 6: Pendukung

### Task 16: Pengeluaran, laporan, dan PDF

**Files:**
- Modify: `app/Http/Controllers/Admin/{Expense,Report}Controller.php`, `resources/views/admin/{expenses,reports}/index.blade.php`, `resources/views/admin/reports/pdf.blade.php`
- Test: `tests/Feature/Admin/{ExpenseTest,ReportTest}.php`

- [ ] **Step 1:** Tulis test:
  - laporan `?month=2026-11` hanya memuat transaksi November 2026
  - `?month=abc` dan `?month=2026-13` → 200 dengan bulan berjalan
  - total pada `admin.reports.index` dan view PDF sama, dan refund tidak dihitung
  - halaman pengeluaran menampilkan total bulan berjalan; semua input memiliki label
  - ekspor menghasilkan `application/pdf`
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan. Tulis ulang CSS PDF dengan properti yang didukung DomPDF (tanpa grid/flex), hex dari spec §4, dan font bawaan DomPDF.
- [ ] **Step 4:** Jalankan test, buka hasil PDF, dan periksa tampilannya. Commit `feat: laporan bulanan dan PDF nota`.

### Task 17: Pelanggan dan karyawan

**Files:**
- Modify: `app/Http/Controllers/Admin/{Customer,Employee}Controller.php`, `resources/views/admin/{customers,employees}/*.blade.php`
- Create: `resources/views/admin/people/_form.blade.php`
- Test: `tests/Feature/Admin/{CustomerTest,EmployeeTest}.php`

- [ ] **Step 1:** Tulis test:
  - edit karyawan menyimpan nama, email, HP, dan alamat; `role=customer` yang diselipkan diabaikan
  - email yang sudah dipakai → error
  - halaman karyawan tidak memuat "Pelanggan" di dalam konten utama
  - pencarian nama, email, dan HP berfungsi pada kedua daftar
  - total belanja pelanggan tidak menghitung pesanan batal
- [ ] **Step 2:** Jalankan dan pastikan FAIL.
- [ ] **Step 3:** Implementasikan dengan satu form bersama. Nonaktifkan akun memakai dialog.
- [ ] **Step 4:** Jalankan dan pastikan PASS. Commit `feat: data pelanggan dan karyawan`.

---

## Tahap 7: Pemeriksaan akhir

### Task 18: Bersihkan, deployment, dan verifikasi

**Files:**
- Delete: `public/admin/*.css`, `public/customer/style.css`, `resources/views/{welcome,dashboard}.blade.php`, `resources/views/layouts/{account,app,guest,navigation}.blade.php`, komponen Breeze dan `app/View/Components/*` yang tidak dirujuk, controller kosong `app/Http/Controllers/{Order,Product,User}Controller.php`
- Modify: `resources/views/layouts/{customer,admin}.blade.php` (hapus mekanisme `modern`), `Dockerfile`, `README.md`
- Test: `tests/Feature/BrandConsistencyTest.php`

- [ ] **Step 1:** Tulis test yang memindai `resources/views`: tidak ada "Kece", "Amplas", `admin/style.css`, `customer/style.css`, atau `@section('modern'`; tidak ada hex di luar `reports/pdf.blade.php`.
- [ ] **Step 2:** Untuk setiap file yang akan dihapus, pastikan dengan `grep` bahwa tidak ada rujukan. Hapus, lalu jalankan semua test.
- [ ] **Step 3:** Naikkan `Dockerfile` ke `php:8.4-fpm`, dengan Node yang memenuhi syarat Vite 8. Jalankan `docker build .` jika Docker tersedia; jika tidak, laporkan sebagai belum diuji.
- [ ] **Step 4:** Tulis `README.md`: cara menjalankan, backup sebelum deploy, `APP_LOCALE=id`, penyimpanan permanen untuk `storage/app/private`, `payments:privatize-proofs`, dan daftar spec §13.
- [ ] **Step 5:** Verifikasi di browser semua halaman pada 375, 768, 1024, 1440px: tanpa scroll horizontal, keyboard penuh, zoom 200%, reduced motion, serta nama dan alamat yang sangat panjang. Perbaiki temuan dan simpan daftar hasilnya di laporan akhir.
- [ ] **Step 6:** Jalankan `php artisan test`, `vendor/bin/pint --test` pada file yang diubah, dan `npm run build`. Expected: semuanya sukses. Commit `chore: hapus gaya lama dan rapikan deployment`.
