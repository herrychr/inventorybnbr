# Inventori BNBR

Sistem Manajemen Inventori & Aset Perusahaan sesuai `PRD.md` dan `SPEC.md`.
Aplikasi mencatat aset tetap dan barang habis pakai, melacak lifecycle (transaksi, mutasi
ruangan, serah terima, service), mencetak label QR/Barcode, menghitung penyusutan
straight-line, serta menyediakan laporan Excel/PDF. Karyawan disimpan terpisah dari akun login
dan dapat diimpor dari Excel/CSV.

**Status proyek:** Fase 1–5 sudah **Final Sign-Off**. Sign-off Fase 4 tercatat 11 Desember 2026
dan Fase 5 (Master Karyawan & Akses GA-only) tercatat 12 Desember 2026. Pekerjaan baru di luar
lingkup PRD memerlukan instruksi eksplisit berikutnya.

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
| Excel | `maatwebsite/excel` 4.0 (PhpSpreadsheet 5, `ext-zip`; export laporan) |
| Import karyawan | PhpSpreadsheet langsung (`.xlsx`/`.xls`/`.csv`; heading toleran & upsert email) |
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
├── Exports/EmployeeTemplateExport.php # Template import karyawan
├── Http/
│   ├── Controllers/                  # Auth, Dashboard, Item, Employee, User, Transaction,
│   │                                 # Assignment, Maintenance, Label, Report, master-data, Scan
│   ├── Middleware/RoleMiddleware.php # Batas keamanan role (admin)
│   └── Requests/                     # Validasi berbahasa Indonesia
├── Models/                           # Location, Room, Category, User, Employee,
│                                     # Item (SoftDeletes), InventoryTransaction,
│                                     # AssetAssignment, AssetMaintenance,
│                                     # ItemCodeSequence, ScanLog
├── Services/
│   ├── DepreciationService.php       # Satu-satunya kalkulator straight-line
│   ├── EmployeeImportService.php     # Parser karyawan .xlsx/.xls/.csv (PhpSpreadsheet)
│   ├── InventoryTransactionService.php
│   └── ItemCodeGenerator.php
└── Support/
    ├── InventoryData.php             # Read-model untuk Blade
    ├── ReportData.php                # Dataset laporan + filter
    ├── LabelCode.php                 # Encoder QR & barcode (PNG data URI)
    └── helpers.php                   # rupiah(), angka(), tanggal_id(), dll.

database/
├── migrations/                       # Skema PRD + employees + scan_logs + item_code_sequences
├── seeders/                          # Dataset demo + EmployeeSeeder
└── factories/

resources/
├── css/app.css                       # Tailwind + kelas komponen
├── js/app.js                         # Alpine store/component
└── views/
    ├── layouts/                      # app, guest
    ├── components/                   # stat-card, badge, modal, qr/barcode, nav, dll.
    ├── items/                        # index, create, edit, show, _form
    ├── master/                       # locations, rooms, categories, employees, users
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

Semua akun seed memakai password **`demo12345`**. Hanya akun Admin yang aktif dan dapat login;
akun Finance/Staff lama disimpan untuk jejak audit dengan `is_active = false`.

| Nama | Email | Role historis | Status login |
|---|---|---|---|
| Admin GA / IT | `admin@inventori.test` | `admin` | ✅ Aktif |
| Siti Rahmawati | `siti.finance@inventori.test` | `finance` | ❌ Nonaktif |
| Budi Santoso | `budi.it@inventori.test` | `staff` | ❌ Nonaktif |
| Rina Wulandari | `rina.marketing@inventori.test` | `staff` | ❌ Nonaktif |
| Andi Pratama | `andi.ops@inventori.test` | `staff` | ❌ Nonaktif |
| Dewi Lestari | `dewi.it@inventori.test` | `admin` | ✅ Aktif |

`EmployeeSeeder` membuat enam karyawan dengan nama/email yang sama di tabel `employees` agar
dataset assignment dan service tetap valid. Karyawan tidak memiliki password/role dan tidak
dapat login.

> Kredensial ini hanya untuk demo/lokal. Ganti password sebelum produksi. Fitur reset
> password mandiri belum tersedia; Admin dapat mengubah password lewat menu **Akun Admin**.

## 6. Matriks Hak Akses

Hanya **Admin GA/IT** yang memiliki akun login aktif. Karyawan adalah data master, bukan akun.

| Area | Admin GA/IT | Karyawan |
|---|:---:|:---:|
| Login aplikasi | ✅ | ❌ |
| Dashboard, daftar & detail barang | ✅ | ❌ |
| CRUD barang, transaksi stok, mutasi, assignment/return | ✅ | ❌ |
| Lapor & update service | ✅ | ❌ |
| Label QR/Barcode + PDF, scan QR | ✅ | ❌ |
| Master data (lokasi, ruangan, kategori, karyawan, akun admin) | ✅ | ❌ |
| Laporan + export Excel/PDF | ✅ | ❌ |
| Dicatat sebagai pemegang aset | ✅ (employee record) | ✅ |

Middleware server (`RoleMiddleware`) dan status `is_active` adalah batas keamanan; permission
Alpine hanya mengatur tampilan.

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
- Autentikasi session dan middleware role (fondasi awal; kini hanya Admin yang aktif).
- CRUD master data dan barang dengan Form Request berbahasa Indonesia.
- `ItemCodeGenerator`: `{KATEGORI}-{TAHUN}-{URUTAN}` atomik (`DB::transaction` +
  `lockForUpdate`), immutable setelah dibuat.

### Fase 3 — Lifecycle & Label

- Transaksi stok IN/OUT/ADJUSTMENT untuk consumable (`InventoryTransactionService`,
  atomik + row lock; stok tidak boleh negatif).
- Mutasi ruangan TRANSFER (update `items.room_id` + log transaksi).
- Assignment & pengembalian aset ke karyawan (satu pemegang aktif; tanggal kembali ≥ tanggal
  serah; kondisi barang mengikuti kondisi pengembalian).
- Laporan service dan update status oleh Admin. Laporan pada barang kondisi Baik mengubah
  kondisi menjadi Rusak Ringan; status Selesai mengembalikan kondisi Baik.
- Log scan QR (`scan_logs`: item, user, waktu, IP, user agent) dan halaman riwayat scan.
- QR/Barcode asli server-side (PNG data URI) dan PDF label DomPDF:
  thermal 50×30 mm dan A4 grid 3×8.
- Scanner kamera `html5-qrcode` + input kode manual.

### Fase 4 — Finance, Penyusutan & Reporting

- `DepreciationService` sebagai satu-satunya kalkulator straight-line (bulanan,
  akumulasi, nilai buku, bulan berjalan, sisa umur, persentase).
- Alert stok menipis: banner dashboard, indikator lonceng, badge navigasi, dan filter
  `?type=consumable&low_stock=1` pada daftar barang.
- Halaman laporan (`/reports`) khusus `admin`:
  Laporan Aset, Mutasi Ruangan, dan Penyusutan.
- Filter laporan: pencarian, kategori, ruangan, tipe, kondisi, dan rentang tanggal
  (mutasi). Dataset menyertakan periode, ringkasan filter, dan baris total.
- Export `.xlsx` (`maatwebsite/excel`, format angka `#,##0`) dan PDF A4 landscape
  (DomPDF). Export mengikuti filter aktif.

### Fase 5 — Master Karyawan & Akses GA-only

- Tabel `employees` (`name`, `email` unik) terpisah dari akun login; tanpa password/role.
- Menu **Karyawan**: CRUD, import `.xlsx`/`.xls`/`.csv` (heading `nama`/`name` dan `email`,
  boleh didahului baris judul), unduh template, pencarian, dan jumlah aset yang dipegang.
- Import dibaca langsung dengan PhpSpreadsheet dari file upload (tanpa lapisan temporary-file
  Maatwebsite), sehingga file Excel yang disimpan ulang dapat diproses. Baris invalid dilaporkan
  tanpa membatalkan baris valid lainnya.
- `asset_assignments.employee_id` menggantikan `user_id`; migrasi memindahkan data assignment
  lama berdasarkan email.
- Hanya Admin GA/IT yang dapat login; Finance/Staff dinonaktifkan melalui `users.is_active`.
- Menu **Akun Admin** menggantikan pengelolaan pengguna lama; laporan, scan, dan service kini
  sepenuhnya Admin.

## 8. Routing Utama

| Route | Fungsi | Akses |
|---|---|---|
| `GET/POST /login`, `POST /logout` | Autentikasi session Admin | Guest / login |
| `GET /dashboard` | Ringkasan & alert | Admin |
| `GET /items` | Daftar barang + filter | Admin |
| `GET /items/{item_code}` | Detail barang | Admin |
| `GET /items/scan/{item_code}` | Landing scan (mencatat `scan_logs`) | Admin |
| `GET/POST/PUT/DELETE /items...` | CRUD barang | Admin |
| `POST /items/{item}/transfer` | Mutasi ruangan | Admin |
| `POST /items/{item}/assign`, `PATCH /assignments/{id}/return` | Assignment/return ke karyawan | Admin |
| `POST /transactions` | Transaksi stok IN/OUT/ADJUSTMENT | Admin |
| `GET /transactions` | Riwayat transaksi | Admin |
| `GET /maintenances` | Daftar service | Admin |
| `POST /maintenances`, `PUT /maintenances/{id}` | Lapor / update service | Admin |
| `GET /labels`, `POST /labels/print` | Picker & PDF label | Admin |
| `GET /scan` | Kamera scanner | Admin |
| `GET /reports` | Ringkasan laporan | Admin |
| `GET /reports/assets` | Laporan aset | Admin |
| `GET /reports/mutations` | Laporan mutasi ruangan | Admin |
| `GET /reports/depreciation` | Laporan penyusutan | Admin |
| `GET /reports/{report}/export/{format}` | Export laporan (`xlsx`/`pdf`) | Admin |
| `GET/POST/PUT/DELETE /master/employees` | CRUD karyawan | Admin |
| `POST /master/employees/import` | Import karyawan `.xlsx`/`.xls`/`.csv` | Admin |
| `GET /master/employees/template` | Template import karyawan | Admin |
| `GET/POST/PUT/DELETE /master/...` | Master data & akun admin | Admin |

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
MySQL lokal. Saat penulisan, suite berisi **77 test** (auth termasuk akun nonaktif, RBAC,
master data, CRUD karyawan + import Excel/CSV multi-format, migrasi assignment, CRUD barang,
lifecycle, label PDF, laporan + export, alert stok, dan semua halaman).

Filter test tertentu:

```bash
php artisan test --filter=PrototypePagesTest
php artisan test --filter=LifecycleTrackingTest
php artisan test --filter=LabelPrintTest
php artisan test --filter=ReportExportTest
php artisan test --filter=DepreciationServiceTest
php artisan test --filter=EmployeeCrudTest
php artisan test --filter=EmployeeImportTest
php artisan test --filter=EmployeeMigrationTest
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
php artisan migrate                 # menerapkan migrasi baru tanpa menghapus data
php artisan migrate:fresh --seed    # reset database demo lokal
npm run build                       # setelah mengubah CSS/JS atau jika manifest hilang
```

Migrasi Fase 5 memindahkan assignment lama dari `user_id` ke `employee_id` berdasarkan email dan
mengisi tabel `employees` dari akun yang sudah ada. Untuk database demo yang boleh di-reset,
`migrate:fresh --seed` lebih sederhana dan akan memakai seeder baru (`EmployeeSeeder`).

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
| Import karyawan gagal | Tutup file di Excel sebelum upload. Pastikan heading `nama`/`email` (boleh di baris setelah judul); email valid; maksimal 5 MB/5.000 baris. Parser memakai PhpSpreadsheet langsung dan menerima `.xlsx`, `.xls`, `.csv`. |
| Akun Finance/Staff tidak bisa login | Perilaku baru: hanya Admin aktif. Akun non-admin memiliki `is_active = false`. |
| Assignment error "karyawan tidak ditemukan" | Import/tambahkan karyawan terlebih dahulu di menu **Karyawan**; assignment memakai `employees`. |
| Label/PDF tidak terbuka | Form label memakai `target="_blank"`; izinkan pop-up. |
| Kamera tidak jalan | Butuh HTTPS/localhost dan izin kamera; gunakan input kode manual. |
| Login gagal setelah `migrate:fresh` | Seeder mengatur password `demo12345`; pastikan `--seed` dijalankan. |
| Menu tidak muncul | Role/permission sesuai matriks; server menolak route yang tidak berhak (403). |

## 14. Dokumen Terkait

- `PRD.md` — product requirements & phase gate (Final Sign-Off Fase 4: `[x]`; Fase 5: `[x]`).
- `SPEC.md` — technical specification.
- `USER_MANUAL.md` — panduan pengguna non-teknis.
- `CLAUDE.md` — panduan kontribusi untuk Claude Code.
