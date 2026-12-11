# Inventori BNBR

Sistem Manajemen Inventori & Aset Perusahaan sesuai `PRD.md` dan `SPEC.md`.
Aplikasi mencatat aset tetap dan barang habis pakai, melacak lifecycle (transaksi, mutasi
ruangan, serah terima, service), mencetak label QR/Barcode, menghitung penyusutan
straight-line, serta menyediakan laporan Excel/PDF.

**Status proyek:** Fase 1–4 selesai dan **Final Sign-Off Project Owner tercatat di `PRD.md`
(11 Desember 2026)**. Pekerjaan baru di luar lingkup PRD memerlukan instruksi eksplisit
berikutnya.

---

## 1. Tech Stack

| Komponen | Versi / Keterangan |
|---|---|
| Framework | Laravel 13.x (`laravel/framework ^13.17`) |
| Bahasa | PHP 8.3+ |
| Database | MySQL 8.0+ |
| Tampilan | Blade, Tailwind CSS 3, Alpine.js 3 |
| Build frontend | Vite 5 + PostCSS (sengaja dipertahankan, bukan Vite 8/Tailwind 4) |
| Session & cache | Driver `file` |
| PDF | `dompdf/dompdf` ^3.1 (label & laporan) |
| QR Code | `bacon/bacon-qr-code` ^3.1 |
| Barcode 1D | `picqer/php-barcode-generator` ^3.3 (Code128) |
| Excel | `maatwebsite/excel` 4.0 (PhpSpreadsheet 5, membutuhkan `ext-zip`) |
| Scanner kamera | `html5-qrcode` ^2.3.9 |
| Testing | PHPUnit 12, SQLite `:memory:` |
| Formatter | Laravel Pint |

## 2. Syarat Sistem

- PHP **8.3+** dengan ekstensi: `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`,
  `ctype`, `json`, `bcmath`, `fileinfo`, `gd`, `dom`, `intl`, **`zip`**, dan `zlib`.
  Ekstensi `pdo_sqlite` diperlukan untuk menjalankan automated test.
- Composer 2.x.
- Node.js 18+ dan npm.
- MySQL 8.0+.
- Browser modern (Chrome/Edge/Firefox/Safari terbaru). Kamera scanner membutuhkan
  **HTTPS atau localhost**.

> **Windows/Laragon:** pastikan `extension=zip` aktif di `php.ini` sebelum `composer install`.
> Tanpa `ext-zip`, instalasi `maatwebsite/excel` dan export `.xlsx` akan gagal.

## 3. Struktur Direktori Ringkas

```text
app/
├── Exports/ReportExport.php          # Worksheet .xlsx generik semua laporan
├── Http/
│   ├── Controllers/                  # Auth, Dashboard, Item, Transaction, Assignment,
│   │                                 # Maintenance, Label, Report, master-data, Scan
│   ├── Middleware/RoleMiddleware.php # RBAC admin/finance/staff
│   └── Requests/                     # Validasi berbahasa Indonesia
├── Models/                           # Location, Room, Category, User, Item (SoftDeletes),
│                                     # InventoryTransaction, AssetAssignment,
│                                     # AssetMaintenance, ItemCodeSequence, ScanLog
├── Services/
│   ├── DepreciationService.php       # Satu-satunya kalkulator straight-line
│   ├── InventoryTransactionService.php
│   └── ItemCodeGenerator.php
└── Support/
    ├── InventoryData.php             # Read-model untuk Blade
    ├── ReportData.php                # Dataset laporan + filter
    ├── LabelCode.php                 # Encoder QR & barcode (PNG data URI)
    └── helpers.php                   # rupiah(), angka(), tanggal_id(), dll.

database/
├── migrations/                       # Skema PRD + scan_logs + item_code_sequences
├── seeders/                          # Dataset demo Fase 1
└── factories/

resources/
├── css/app.css                       # Tailwind + kelas komponen
├── js/app.js                         # Alpine store/component
└── views/
    ├── layouts/                      # app, guest
    ├── components/                   # stat-card, badge, modal, qr/barcode, nav, dll.
    ├── items/                        # index, create, edit, show, _form
    ├── master/                       # locations, rooms, categories, users
    ├── transactions/                 # riwayat transaksi
    ├── maintenances/                 # service
    ├── labels/                       # picker + pdf.blade.php
    ├── scan/                         # kamera scanner
    └── reports/                      # index, show, pdf

routes/web.php                        # Semua route web
tests/Feature/                        # Feature tests
tests/Unit/DepreciationServiceTest.php
```

## 4. Instalasi Lokal

### 4.1 Clone dan dependency

```bash
composer install
npm install
```

Windows PowerShell:

```powershell
composer install
npm install
```

### 4.2 Environment

```bash
cp .env.example .env
php artisan key:generate
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Sesuaikan `.env` minimal:

```dotenv
APP_NAME="Inventori BNBR"
APP_ENV=local
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_bnbr
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Jangan mengubah `SESSION_DRIVER`/`CACHE_STORE` menjadi `database` tanpa mengelola tabel
`sesi` secara sengaja.

### 4.3 Buat database MySQL

```sql
CREATE DATABASE inventory_bnbr CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
```

### 4.4 Migrasi dan data demo

```bash
php artisan migrate --seed
```

Untuk memulai ulang data lokal dari nol:

```bash
php artisan migrate:fresh --seed
```

Seeder akan membuat lokasi, ruangan, kategori, pengguna, barang, transaksi, assignment,
service, dan counter kode barang sesuai dataset demo.

### 4.5 Build frontend

```bash
npm run build
```

`@vite` membutuhkan `public/build/manifest.json`. Jika file tersebut hilang atau setelah
mengubah CSS/JS, jalankan `npm run build` kembali. Untuk hot reload saat pengembangan:

```bash
npm run dev
```

### 4.6 Jalankan aplikasi

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000`.

## 5. Akun Default (dari `UserSeeder`)

Semua akun memakai password **`demo12345`**.

| Nama | Email | Role |
|---|---|---|
| Admin GA / IT | `admin@inventori.test` | `admin` |
| Siti Rahmawati | `siti.finance@inventori.test` | `finance` |
| Budi Santoso | `budi.it@inventori.test` | `staff` |
| Rina Wulandari | `rina.marketing@inventori.test` | `staff` |
| Andi Pratama | `andi.ops@inventori.test` | `staff` |
| Dewi Lestari | `dewi.it@inventori.test` | `admin` |

> Kredensial ini hanya untuk demo/lokal. Ganti password sebelum produksi. Fitur reset
> password mandiri belum tersedia; Admin dapat mengubah password lewat menu Pengguna.

## 6. Matriks Hak Akses

| Area | Admin | Finance | Staff |
|---|:---:|:---:|:---:|
| Dashboard, daftar & detail barang | ✅ | ✅ | ✅ |
| Riwayat transaksi & service (baca) | ✅ | ✅ | ✅ |
| CRUD barang, transaksi stok, mutasi, assignment/return | ✅ | ❌ | ❌ |
| Lapor service (buat laporan) | ✅ | ❌ | ✅ |
| Update status/biaya service | ✅ | ❌ | ❌ |
| Label QR/Barcode + PDF | ✅ | ❌ | ❌ |
| Scan QR | ✅ | ❌ | ✅ |
| Master data (lokasi, ruangan, kategori, pengguna) | ✅ | ❌ | ❌ |
| Laporan + export Excel/PDF | ✅ | ❌ | ❌ |

Middleware server (`RoleMiddleware`) adalah batas keamanan; permission Alpine hanya
mengatur tampilan.

## 7. Fitur Aktual per Fase

### Fase 1 — UI/UX Prototype

- Layout responsif: sidebar desktop, drawer + bottom nav mobile dengan CTA **Scan QR**.
- Halaman login, dashboard, daftar/detail barang, form barang, master data, label, dan scan.
- Komponen Blade yang dipakai ulang (`stat-card`, `badge`, `modal`, `qr-mark`, `barcode-mark`).

### Fase 2 — Database & Core CRUD

- Migrasi MySQL untuk `locations`, `rooms`, `categories`, `users`, `items`,
  `inventory_transactions`, `asset_assignments`, `asset_maintenances`, serta tabel
  pendukung `item_code_sequences`.
- Model Eloquent + relasi + soft delete pada `items`.
- Autentikasi session dan RBAC (`admin`, `finance`, `staff`).
- CRUD master data dan barang dengan Form Request berbahasa Indonesia.
- `ItemCodeGenerator`: `{KATEGORI}-{TAHUN}-{URUTAN}` atomik (`DB::transaction` +
  `lockForUpdate`), immutable setelah dibuat.

### Fase 3 — Lifecycle & Label

- Transaksi stok IN/OUT/ADJUSTMENT untuk consumable (`InventoryTransactionService`,
  atomik + row lock; stok tidak boleh negatif).
- Mutasi ruangan TRANSFER (update `items.room_id` + log transaksi).
- Assignment & pengembalian aset (satu pemegang aktif; tanggal kembali ≥ tanggal serah;
  kondisi barang mengikuti kondisi pengembalian).
- Laporan service oleh Admin/Staff, update status oleh Admin. Laporan pada barang kondisi
  Baik mengubah kondisi menjadi Rusak Ringan; status Selesai mengembalikan kondisi Baik.
- Log scan QR (`scan_logs`: item, user, waktu, IP, user agent) dan halaman riwayat scan.- QR/Barcode asli server-side (PNG data URI) dan PDF label DomPDF:
  thermal 50×30 mm dan A4 grid 3×8.
- Scanner kamera `html5-qrcode` + input kode manual.

### Fase 4 — Finance, Penyusutan & Reporting

- `DepreciationService` sebagai satu-satunya kalkulator straight-line (bulanan,
  akumulasi, nilai buku, bulan berjalan, sisa umur, persentase).
- Alert stok menipis: banner dashboard, indikator lonceng, badge navigasi, dan filter
  `?type=consumable&low_stock=1` pada daftar barang.
- Halaman laporan (`/reports`) khusus `admin` dan `finance`:
  Laporan Aset, Mutasi Ruangan, dan Penyusutan.
- Filter laporan: pencarian, kategori, ruangan, tipe, kondisi, dan rentang tanggal
  (mutasi). Dataset menyertakan periode, ringkasan filter, dan baris total.
- Export `.xlsx` (`maatwebsite/excel`, format angka `#,##0`) dan PDF A4 landscape
  (DomPDF). Export mengikuti filter aktif.

## 8. Routing Utama

| Route | Fungsi | Akses |
|---|---|---|
| `GET/POST /login`, `POST /logout` | Autentikasi session | Guest / login |
| `GET /dashboard` | Ringkasan & alert | Semua role |
| `GET /items` | Daftar barang + filter | Semua role |
| `GET /items/{item_code}` | Detail barang | Semua role |
| `GET /items/scan/{item_code}` | Landing scan (mencatat `scan_logs`) | Semua role |
| `GET/POST/PUT/DELETE /items...` | CRUD barang | Admin |
| `POST /items/{item}/transfer` | Mutasi ruangan | Admin |
| `POST /items/{item}/assign`, `PATCH /assignments/{id}/return` | Assignment/return | Admin |
| `POST /transactions` | Transaksi stok IN/OUT/ADJUSTMENT | Admin |
| `GET /transactions` | Riwayat transaksi | Semua role |
| `GET /maintenances` | Daftar service | Semua role |
| `POST /maintenances`, `PUT /maintenances/{id}` | Lapor / update service | Admin+Staff / Admin |
| `GET /labels`, `POST /labels/print` | Picker & PDF label | Admin |
| `GET /scan` | Kamera scanner | Admin, Staff |
| `GET /reports` | Ringkasan laporan | Admin, Finance |
| `GET /reports/assets` | Laporan aset | Admin, Finance |
| `GET /reports/mutations` | Laporan mutasi ruangan | Admin, Finance |
| `GET /reports/depreciation` | Laporan penyusutan | Admin, Finance |
| `GET /reports/{report}/export/{format}` | Export laporan (`xlsx`/`pdf`) | Admin, Finance |
| `GET/POST/PUT/DELETE /master/...` | Master data | Admin |

Verifikasi daftar route:

```bash
php artisan route:list --except-vendor
```

## 9. Perhitungan Penyusutan

`App\Services\DepreciationService` menerapkan:

```text
monthly        = (price - salvage_value) / useful_life_months
elapsed        = min(max(0, diff_in_months(purchase_date, now)), useful_life_months)
accumulated    = monthly * elapsed
book_value     = max(price - accumulated, salvage_value)
remaining      = max(useful_life_months - elapsed, 0)
percent        = accumulated / (price - salvage_value) * 100
```

Hanya berlaku untuk `item_type = asset`, `depreciation_method = straight_line`, dan
`useful_life_months > 0`. Selain itu nilai penyusutan `null` (tampil `-`).

## 10. Export Laporan

- **Excel:** `App\Exports\ReportExport` (dibangun dari `App\Support\ReportData`), diunduh via
  `Maatwebsite\Excel\Facades\Excel`.
- **PDF:** `resources/views/reports/pdf.blade.php` dirender DomPDF, A4 landscape, header
  periode/filter, baris total, dan footer.
- Nama file: `laporan-{aset|mutasi|penyusutan}-YYYYmmdd-His.{xlsx|pdf}`.
- `ext-zip` wajib aktif, termasuk saat menjalankan test export.

## 11. Automated Test

```bash
php artisan test
```

Test berjalan pada SQLite `:memory:` sesuai `phpunit.xml`, sehingga tidak menyentuh database
MySQL lokal. Saat penulisan, suite berisi **61 test** (auth, RBAC, master data, CRUD barang,
lifecycle, label PDF, laporan + export, alert stok, dan semua halaman).

Filter test tertentu:

```bash
php artisan test --filter=PrototypePagesTest
php artisan test --filter=LifecycleTrackingTest
php artisan test --filter=LabelPrintTest
php artisan test --filter=ReportExportTest
php artisan test --filter=DepreciationServiceTest
```

Pemeriksaan kualitas lain:

```bash
php vendor/bin/pint --test
php vendor/bin/pint
php artisan route:list --except-vendor
php artisan about --only=environment
```

## 12. Operasional & Maintenance

```bash
php artisan optimize:clear          # setelah mengubah config/route/env
php artisan view:clear              # setelah view:cache, sebelum edit view
php artisan migrate:fresh --seed    # reset database demo lokal
npm run build                       # setelah mengubah CSS/JS atau jika manifest hilang
```

Cek koneksi database dan environment:

```bash
php artisan about --only=environment
```

## 13. Troubleshooting Teknis

| Gejala | Penyebab & solusi |
|---|---|
| `Vite manifest not found` | Jalankan `npm run build`, lalu `php artisan optimize:clear`. |
| `Class "ZipArchive" not found` / install Excel gagal | Aktifkan `extension=zip` di `php.ini`, restart terminal/web server. |
| `Could not find driver` saat test | Aktifkan `pdo_sqlite`; test tidak memakai MySQL. |
| Perubahan config tidak terbaca | `php artisan optimize:clear`. |
| Halaman 500 setelah ubah view | `php artisan view:clear`, cek log di `storage/logs/laravel.log`. |
| Export `.xlsx` 500 | Pastikan `ext-zip` aktif dan dependency `maatwebsite/excel` terpasang (`composer show maatwebsite/excel`). |
| Label/PDF tidak terbuka | Form label memakai `target="_blank"`; izinkan pop-up. |
| Kamera tidak jalan | Butuh HTTPS/localhost dan izin kamera; gunakan input kode manual. |
| Login gagal setelah `migrate:fresh` | Seeder mengatur password `demo12345`; pastikan `--seed` dijalankan. |
| Menu tidak muncul | Role/permission sesuai matriks; server menolak route yang tidak berhak (403). |

## 14. Dokumen Terkait

- `PRD.md` — product requirements & phase gate (Final Sign-Off Fase 4: `[x]`).
- `SPEC.md` — technical specification.
- `USER_MANUAL.md` — panduan pengguna non-teknis.
- `CLAUDE.md` — panduan kontribusi untuk Claude Code.
