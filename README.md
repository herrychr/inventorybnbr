# Inventori BNBR — Fase 4 (Finance, Penyusutan & Reporting)

Sistem Manajemen Inventori & Aset Perusahaan sesuai `PRD.md` dan `SPEC.md`.
Fase 1–3 telah disetujui Project Owner. **Fase 4 menambahkan penyusutan resmi,
alert stok menipis, dan laporan Excel/PDF** di atas data MySQL yang sudah berjalan.

## Stack
- Laravel 13.x, PHP 8.3+, MySQL 8.0+
- Blade + Tailwind CSS v3 + Alpine.js 3
- Vite 5 + PostCSS (pipeline frontend Fase 1 sengaja dipertahankan)
- Session & cache memakai driver `file`
- DomPDF, Bacon QR, Picqer barcode, `maatwebsite/excel` 4 (butuh `ext-zip`)

## Setup lokal

```bash
composer install
npm install
cp .env.example .env        # Windows: Copy-Item .env.example .env
php artisan key:generate
npm run build
```

Pastikan ekstensi PHP `zip` aktif (dibutuhkan export `.xlsx`). Di Laragon, buka
`php.ini` dan tambahkan `extension=zip` lalu restart web server/terminal.

Buat database MySQL lalu sesuaikan koneksi di `.env`:

```sql
CREATE DATABASE inventory_bnbr CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
```

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_bnbr
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi + data awal:

```bash
php artisan migrate --seed
php artisan serve --port=8000
```

Buka `http://localhost:8000`.

## Akun demo (hasil seeder)

| Role | Email | Password |
|---|---|---|
| Admin GA / IT | `admin@inventori.test` | `demo12345` |
| Finance | `siti.finance@inventori.test` | `demo12345` |
| Staff | `budi.it@inventori.test` | `demo12345` |

Password default wajib diganti sebelum dipakai di produksi.

## Halaman & route

| Route | Halaman | Akses |
|---|---|---|
| `/login`, `POST /login` | Login nyata (session) | Guest |
| `POST /logout` | Keluar | Semua role login |
| `/dashboard` | Ringkasan aset, alert stok, service, aktivitas | Semua role |
| `/items` | Daftar barang: filter, tabel desktop, card mobile | Semua role |
| `/items/{item_code}` | Detail barang + pemegang, service, mutasi, penyusutan | Semua role |
| `/items/scan/{item_code}` | Landing scan → redirect ke detail | Semua role |
| `/items/create`, `POST /items` | Form input barang + kode otomatis | Admin |
| `/items/{item_code}/edit`, `PUT` | Edit barang (kode immutable) | Admin |
| `DELETE /items/{item_code}` | Soft delete barang | Admin |
| `POST /items/{item}/transfer` | Mutasi ruangan + log transaksi | Admin |
| `POST /items/{item}/assign`, `PATCH /assignments/{id}/return` | Assignment & pengembalian | Admin |
| `POST /transactions` | Transaksi stok IN/OUT/ADJUSTMENT | Admin |
| `/transactions` | Riwayat transaksi & mutasi | Semua role |
| `/maintenances`, `POST`, `PUT /maintenances/{id}` | Lapor & kelola service | Lapor: Admin/Staff; update: Admin |
| `/labels`, `POST /labels/print` | Label QR/Code128 — Thermal & A4 PDF | Admin |
| `/scan` | UI kamera scanner + input kode manual | Admin, Staff |
| `/master/locations|rooms|categories|users` + CRUD | Master data | Admin |
| `/reports` | Ringkasan laporan & pintasan export | Admin, Finance |
| `/reports/assets` | Laporan aset & barang + filter | Admin, Finance |
| `/reports/mutations` | Laporan mutasi ruangan + filter tanggal | Admin, Finance |
| `/reports/depreciation` | Laporan penyusutan straight-line | Admin, Finance |
| `GET /reports/{report}/export/{xlsx|pdf}` | Download laporan sesuai filter | Admin, Finance |

## Yang aktif

- Migrasi MySQL lengkap + model Eloquent + relasi + soft delete, seeder dataset demo.
- Autentikasi session Laravel dan middleware role (`admin`, `finance`, `staff`).
- CRUD master data, CRUD barang, dan `ItemCodeGenerator` atomik.
- Lifecycle: transaksi masuk/keluar, mutasi ruangan, assignment/pengembalian, service,
  serta log scan QR (`scan_logs`).
- Label QR/barcode asli (Bacon + Picqer), DomPDF Thermal 50×30 & A4 grid,
  dan scanner kamera `html5-qrcode`.
- `DepreciationService` resmi: penyusutan bulanan, akumulasi, nilai buku, sisa umur.
  Dipakai dashboard, detail barang, dan laporan penyusutan.
- Alert stok menipis di dashboard, lonceng topbar, badge navigasi, dan filter
  `?type=consumable&low_stock=1` pada daftar barang.
- Laporan aset, mutasi, dan penyusutan dengan filter + export `.xlsx`
  (`maatwebsite/excel`) dan PDF (DomPDF), termasuk periode, ringkasan filter,
  dan baris total.

## Yang belum tersedia

- Final sign-off Project Owner untuk Fase 4 (gate PRD masih terbuka).
- Penggantian password mandiri / reset password.
- Integrasi email/notifikasi eksternal untuk alert stok.

## Verifikasi

```bash
php artisan test
php vendor/bin/pint --test
php artisan route:list --except-vendor
```

Test berjalan di SQLite `:memory:` (`phpunit.xml`) sehingga tidak menyentuh database MySQL lokal.
Export `.xlsx` membutuhkan `ext-zip` aktif juga saat test.

## Phase gate

Fase 4 sudah diimplementasikan. Pekerjaan berhenti di sini dan **menunggu
Final Sign-Off Project Owner** di `PRD.md` sebelum pekerjaan lanjutan di luar
lingkup Fase 4 dimulai.
