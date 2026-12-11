# Inventori BNBR — Fase 2 (Database & Core CRUD)

Sistem Manajemen Inventori & Aset Perusahaan sesuai `PRD.md` dan `SPEC.md`.
Fase 1 (UI/UX) telah disetujui Project Owner. **Fase 2 menghubungkan aplikasi ke MySQL**:
migrasi, model Eloquent, seeder, autentikasi, RBAC, dan CRUD master data + barang sudah aktif.

## Stack
- Laravel 13.x, PHP 8.3+, MySQL 8.0+
- Blade + Tailwind CSS v3 + Alpine.js 3
- Vite 5 + PostCSS (pipeline frontend Fase 1 sengaja dipertahankan)
- Session & cache memakai driver `file`

## Setup lokal

```bash
composer install
npm install
cp .env.example .env        # Windows: Copy-Item .env.example .env
php artisan key:generate
npm run build
```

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
| `/dashboard` | Ringkasan aset, stok menipis, service, aktivitas | Semua role |
| `/items` | Daftar barang: filter, tabel desktop, card mobile | Semua role |
| `/items/{item_code}` | Detail barang + pemegang, service, mutasi, penyusutan | Semua role |
| `/items/scan/{item_code}` | Landing scan → redirect ke detail | Semua role |
| `/items/create`, `POST /items` | Form input barang + kode otomatis | Admin |
| `/items/{item_code}/edit`, `PUT` | Edit barang (kode immutable) | Admin |
| `DELETE /items/{item_code}` | Soft delete barang | Admin |
| `/labels` | Preview label Thermal 50×30 & A4 grid | Admin |
| `/scan` | UI kamera scanner + input kode manual | Admin, Staff |
| `/master/locations` + CRUD | Master lokasi | Admin |
| `/master/rooms` + CRUD | Master ruangan | Admin |
| `/master/categories` + CRUD | Master kategori | Admin |
| `/master/users` + CRUD | Master pengguna + role | Admin |
| `/maintenances` | Daftar service (read-only, input Fase 3) | Semua role |

## Yang aktif di Fase 2
- Migrasi MySQL untuk `locations`, `rooms`, `categories`, `users`, `items`,
  `inventory_transactions`, `asset_assignments`, `asset_maintenances`, dan
  `item_code_sequences` (pendukung generator kode).
- Model Eloquent + relasi + soft delete pada `items`.
- Seeder data awal yang mereplikasi dataset demo Fase 1.
- Autentikasi session Laravel dan middleware role (`admin`, `finance`, `staff`).
- CRUD master data dan barang dengan Form Request berbahasa Indonesia.
- `ItemCodeGenerator`: format `{CATEGORY_CODE}-{YEAR}-{SEQUENCE}` memakai
  `DB::transaction` + `lockForUpdate()` dan tabel counter per kategori/tahun.
- Dashboard, daftar, detail, label, dan scan membaca data dari database.

## Yang masih dummy / menunggu fase berikutnya
- CRUD transaksi masuk/keluar, mutasi ruangan, assignment, dan service (Fase 3).
- QR/barcode masih visual deterministik; encoder nyata, DomPDF, dan `html5-qrcode`
  masuk Fase 3.
- Perhitungan nilai buku pada tampilan memakai rumus straight line sederhana.
  `DepreciationService` resmi dan export laporan masuk Fase 4.
- Penggantian password mandiri / reset password belum tersedia.

## Verifikasi

```bash
php artisan test
php vendor/bin/pint --test
php artisan route:list --except-vendor
```

Test berjalan di SQLite `:memory:` (`phpunit.xml`) sehingga tidak menyentuh database MySQL lokal.

## Phase gate
Fase 2 berhenti di sini dan **menunggu approval eksplisit Project Owner** sebelum Fase 3.
