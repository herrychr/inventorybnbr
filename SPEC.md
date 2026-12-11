# Technical Specification (SPEC.md)
**Stack:** Laravel 13.x, MySQL 8.0+, Blade + Tailwind CSS + Alpine.js (Responsive)

## 1. Kebijakan Eksekusi Bertahap (Phase Gate Policy)
1. **Fase 1 (UI Only Mode):**
   - Seluruh tampilan dibangun menggunakan Blade + Tailwind CSS + Alpine.js dengan **data dummy** (Mock Data di route/controller/view).
   - **Dilarang** membuat migrasi database aktif, logic CRUD persisten, atau integrasi backend sebelum Project Owner menyatakan **"Approve Fase 1"**.
   - Fokus pada kenyamanan UX, kelengkapan form/tabel, preview stiker label, dan tampilan responsif Desktop & Mobile.
2. **Fase 2 s/d Fase 5:**
   - Baru dieksekusi setelah mendapatkan **Approval eksplisit** dari Project Owner sesuai checklist di `PRD.md`.

## 2. Tech Stack & Packages
- **Core:** PHP 8.3+, Laravel 13.x, MySQL 8.0+, Vite, Tailwind CSS, Alpine.js (Laravel Breeze).
- **Composer Packages (Fase 3):**
  - `bacon/bacon-qr-code` — Generate QR Code PNG (via `GDLibRenderer`).
  - `picqer/php-barcode-generator` — Generate Barcode 1D (Code128) PNG/SVG.
  - `dompdf/dompdf` — Render PDF label stiker (Thermal & A4). The Laravel wrapper
    `barryvdh/laravel-dompdf` is not used because it does not target Laravel 13.
- **Composer Packages (Fase 4):**
  - `maatwebsite/excel` ^4.0 — Export laporan ke `.xlsx` (PhpSpreadsheet 5, membutuhkan
    `ext-zip`). Pdf memakai `dompdf/dompdf` yang sudah terpasang di Fase 3.
  - `php artisan` perlu `ext-zip` aktif. Di mesin pengembang Windows/Laragon, aktifkan
    `extension=zip` pada `php.ini` sebelum `composer install`.
- **Frontend JS:** `html5-qrcode` untuk *in-app QR scanner* kamera HP/laptop.

## 3. Struktur Direktori Kunci

### Fase 1 (UI Prototype)
```text
resources/views/
├── layouts/ (app.blade.php, guest.blade.php)
├── components/ (stat-card, badge, modal, table-wrapper)
├── auth/login.blade.php
├── dashboard.blade.php
├── items/ (index.blade.php, create.blade.php, show.blade.php)
├── master/ (locations.blade.php, rooms.blade.php, categories.blade.php)
├── labels/index.blade.php     # Preview Cetak Label Thermal & A4
└── scan/index.blade.php       # UI Camera Scanner
```

### Fase 2 - Fase 5 (Full MVC + Service Layer)
```text
app/
├── Http/Controllers/ (Dashboard, Item, Room, Category, Employee, User, Transaction,
│                      Assignment, Maintenance, LabelPrint, Report)
├── Http/Middleware/RoleMiddleware.php
├── Models/ (Location, Room, Category, User, Employee, Item [SoftDeletes],
│            InventoryTransaction, AssetAssignment, AssetMaintenance)
├── Exports/
│   ├── ReportExport.php               # Worksheet .xlsx generik untuk laporan
│   └── EmployeeTemplateExport.php     # Template import karyawan (.xlsx)
├── Services/
│   ├── EmployeeImportService.php      # Parser karyawan .xlsx/.xls/.csv (PhpSpreadsheet langsung)
│   ├── ItemCodeGenerator.php
│   └── DepreciationService.php
└── Support/
    └── ReportData.php                 # Read-model dataset laporan + filter

resources/views/
├── master/employees.blade.php         # Daftar, CRUD, import, template karyawan
├── master/users.blade.php             # Akun login Admin GA/IT
└── reports/
    ├── index.blade.php                # Ringkasan & pintasan laporan
    ├── show.blade.php                 # Tabel laporan + filter + tombol export
    └── pdf.blade.php                  # Template PDF DomPDF (A4 landscape)
```

## 4. Spesifikasi Logika Inti (Mulai Fase 2+)
- **Auto-Generate `item_code`:** Format `{CATEGORY_CODE}-{YEAR}-{SEQUENCE}` (contoh: `LPT-2025-0001`). Memakai `DB::transaction` + `lockForUpdate()`, bersifat *immutable* setelah dibuat agar stiker fisik tetap sinkron.
- **Kalkulasi Penyusutan (`DepreciationService`):**
  - `monthly_depreciation = (price - salvage_value) / useful_life_months`
  - `months_elapsed = min(max(0, diff_in_months(purchase_date, as_of)), useful_life_months)`
  - `accumulated_depreciation = monthly_depreciation * months_elapsed`
  - `current_book_value = max(price - accumulated_depreciation, salvage_value)`
  - `remaining_months = max(useful_life_months - months_elapsed, 0)`
  - Hanya berlaku untuk `item_type = asset`, `depreciation_method = straight_line`, dan
    `useful_life_months > 0`; selain itu seluruh nilai penyusutan `null`.
  - Service ini dipakai oleh `InventoryData` (dashboard, detail barang) dan laporan penyusutan.
- **Laporan & Export (`ReportController` + `ReportData` + `ReportExport`):**
  - Laporan Aset, Mutasi Ruangan (`TRANSFER`), dan Penyusutan mendukung filter
    (`q`, kategori, ruangan, kondisi, tipe, rentang tanggal) dan periode "per hari ini".
  - Export `.xlsx` memakai `Maatwebsite\Excel\Excel::download()` dengan format angka
    `#,##0`; export PDF memakai DomPDF A4 landscape dengan header, filter, baris total,
    dan footer.
  - Nama file: `laporan-{aset|mutasi|penyusutan}-YYYYmmdd-His.{xlsx|pdf}`.
- **Cetak Label (`LabelPrintController`):**
  - Payload QR: `route('items.scan', $item->item_code)`.
  - Endpoint `POST /labels/print` menerima `item_ids[]`, `code_type` (`qr`|`barcode`), `paper_size` (`thermal_50x30`|`a4_grid`).
  - Render PDF DomPDF pakai SVG Base64:
    - `thermal_50x30`: `@page { size: 50mm 30mm; margin: 2mm; }` + `page-break-after: always;`.
    - `a4_grid`: `@page { size: A4 portrait; margin: 10mm; }` layout grid 3x8 stiker + border *dashed* garis potong.
- **Mutasi & Service (`DB::transaction`):** Pindah ruangan (`TRANSFER`) otomatis catat log di `inventory_transactions` dan update `items.room_id`. Update service menyinkronkan `items.item_condition`.
- **Master Karyawan & Import (Fase 5):**
  - `employees`: `id`, `name` (100), `email` (100, unique), timestamps. Tanpa password/role.
  - `asset_assignments.employee_id` → `employees.id` (`restrictOnDelete`); `users` tetap untuk
    akun login Admin (`is_active`).
  - `EmployeeImportService`: membaca file upload langsung dengan
    `PhpOffice\PhpSpreadsheet\IOFactory` (`setReadDataOnly(true)`, fallback `false`), bukan
    `Excel::import`; mendeteksi heading `nama`/`name`/`nama karyawan` dan `email` dalam 10 baris
    pertama, lalu `updateOrCreate` berdasarkan email. Maksimum 5.000 baris data.
  - `EmployeeTemplateExport` menyediakan template `.xlsx` dengan heading `nama`, `email`.
  - Menu **Karyawan** (`master.employees`) untuk CRUD + import + unduh template.

## 5. Routing Utama (`routes/web.php`)
- `GET /dashboard` — Ringkasan aset, stok menipis, status *service*.
- `GET /scan` — Halaman kamera *QR Scanner*.
- `GET /items/scan/{item_code}` — Landing page hasil scan QR (wajib auth, redirect ke detail barang).
- `Resource /items` — CRUD barang + filter kategori, ruangan, tipe.
- `POST /items/{item}/transfer` — Mutasi pindah ruangan.
- `POST /items/{item}/assign` & `PATCH /assignments/{assignment}/return` — Peminjaman & pengembalian aset.
- `Resource /maintenances` — Kelola laporan & riwayat *service*.
- `GET /labels` & `POST /labels/print` — Pilih batch barang & generate PDF stiker.
- `GET /reports` — Ringkasan laporan & pintasan export (role `admin`).
- `GET /reports/assets` — Laporan aset & barang dengan filter.
- `GET /reports/mutations` — Laporan mutasi ruangan (`TRANSFER`) dengan filter tanggal/ruangan.
- `GET /reports/depreciation` — Tabel penyusutan + nilai buku (role `admin`).
- `GET /reports/{report}/export/{format}` — Download laporan sesuai filter aktif.
- `GET/POST/PUT/DELETE /master/employees` — CRUD karyawan (role `admin`).
- `POST /master/employees/import` — Import karyawan `.xlsx`/`.xls`/`.csv` (role `admin`).
- `GET /master/employees/template` — Unduh template import (role `admin`).

## 6. Responsive UI (Mobile-First)
- **Navigasi Adaptif:** Desktop (`>= 768px`) pakai fixed sidebar kiri; Mobile (`< 768px`) pakai slide-over drawer + **Bottom Bar** dengan tombol cepat **"Scan QR"** di tengah.
- **Daftar Barang:** Tabel + checkbox *batch print* di Desktop; **Card List** ramah layar HP di Mobile.
- **Touch Target:** Tombol aksi cepat hasil scan QR (*Pindah Ruangan*, *Lapor Service*, *Cetak Ulang*) minimal tinggi `44px`.

## 7. Keamanan & Setup
- **RBAC:** Middleware `role` tetap menjadi batas keamanan server. Hanya **Admin GA/IT** yang
  memiliki akun login aktif; seluruh route operasional memakai `role:admin`. Akun Finance/Staff
  lama disimpan dengan `is_active = false` untuk jejak audit dan ditolak saat login.
- **Karyawan:** disimpan di `employees` tanpa password/role; tidak dapat login. Assignment aset
  memakai `employee_id`.
- **Validasi:** Laravel Form Request (`salvage_value <= price`, `returned_date >= assigned_date`,
  `employees.email` unique).
- **Setup Commands:**
  ```bash
  composer install && npm install
  cp .env.example .env && php artisan key:generate
  php artisan migrate --seed        # atau migrate:fresh --seed untuk DB demo
  npm run build
  ```