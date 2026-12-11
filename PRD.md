# Product Requirements Document (PRD)
**Produk:** Sistem Manajemen Inventori & Aset Perusahaan  
**Versi:** 1.4  

## 1. Tujuan Produk
Membangun sistem terpusat untuk mengelola aset tetap (laptop, meja, lemari, dll.) dan barang habis pakai (ATK), lengkap dengan pelacakan ruangan (`Room`), riwayat pemegang aset, riwayat *service*, perhitungan penyusutan, serta cetak label QR/Barcode untuk ditempel di fisik barang.

## 2. User Roles

Aplikasi ini dipakai oleh **Departemen GA**. Hanya akun **Admin GA/IT** yang dapat login.

1. **Admin (GA / IT):** full akses (master data, karyawan, input/edit barang, mutasi ruangan,
   assignment karyawan, catat service, cetak label, scan, dan laporan/export).
2. **Karyawan:** data pemegang aset yang disimpan di tabel `employees` (nama + email). Karyawan
   **tidak memiliki akun login**, password, atau role.

Catatan kompatibilitas: nilai `finance` dan `staff` masih ada pada enum `users.role` untuk data
historis, tetapi akun tersebut dinonaktifkan (`is_active = false`) dan tidak dapat login.

## 3. Ruang Lingkup Fitur
- **Master Data:** Kelola Lokasi (Gedung/Cabang), Ruangan (`Room`), Kategori, dan User (akun Admin).
- **Master Karyawan (`employees`):** Daftar pemegang aset (nama + email) tanpa akun login.
  Mendukung tambah/edit/hapus dan **import Excel (`.xlsx`) / CSV**; email duplikat memperbarui
  data karyawan lama.
- **Manajemen Barang (`items`):**
  - **Asset (`asset`):** Laptop, meja, lemari, dll. Dicatat 1 baris per unit fisik (`stock = 1`), punya `item_code` unik, posisi `room_id`, serta data referensi penyusutan.
  - **Consumable (`consumable`):** ATK/barang habis pakai. Dicatat per kuantitas stok dengan peringatan `min_stock`.
- **Transaksi & Mutasi:** Barang masuk/keluar, *stock opname*, dan mutasi pindah ruangan (`from_room_id` -> `to_room_id`).
- **Asset Assignment:** Tracking serah terima & pengembalian aset (misal: laptop) ke **karyawan**
  (`employees`), bukan akun login.
- **Asset Maintenance:** Tracking riwayat kerusakan, vendor perbaikan, tindakan, biaya, dan status *service*.
- **Penyusutan Aset:** Hitung otomatis nilai buku saat ini menggunakan metode *Straight Line* (Garis Lurus).
- **Tool Cetak Label (QR / Barcode):**
  - Generate QR Code / Barcode berdasarkan `item_code`.
  - Mendukung *Single Print* & *Batch Print* (centang banyak barang sekaligus).
  - Format PDF: **Thermal Label (50x30mm)** dan **Kertas A4 Grid**.
  - **Scan-to-View:** Scan QR lewat kamera HP langsung buka halaman detail & riwayat barang.

## 4. Database Schema (MySQL)

```sql
CREATE TABLE locations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE rooms (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    location_id BIGINT UNSIGNED NOT NULL,
    room_code VARCHAR(30) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    floor VARCHAR(30) NULL,
    description TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE
);

CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE employees (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    department VARCHAR(100) NULL,
    role ENUM('admin', 'finance', 'staff') DEFAULT 'staff',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_code VARCHAR(50) UNIQUE NOT NULL,
    serial_number VARCHAR(100) UNIQUE NULL,
    name VARCHAR(150) NOT NULL,
    category_id BIGINT UNSIGNED NULL,
    room_id BIGINT UNSIGNED NULL,
    item_type ENUM('asset', 'consumable') DEFAULT 'asset',
    stock INT DEFAULT 1,
    min_stock INT DEFAULT 0,
    unit VARCHAR(30) NOT NULL DEFAULT 'unit',
    item_condition ENUM('baik', 'rusak_ringan', 'rusak_berat', 'hilang') DEFAULT 'baik',
    purchase_date DATE NULL,
    price DECIMAL(15, 2) DEFAULT 0.00,
    useful_life_months INT DEFAULT 0,
    salvage_value DECIMAL(15, 2) DEFAULT 0.00,
    depreciation_method ENUM('none', 'straight_line') DEFAULT 'none',
    notes TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL
);

CREATE TABLE inventory_transactions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NULL,
    from_room_id BIGINT UNSIGNED NULL,
    to_room_id BIGINT UNSIGNED NULL,
    transaction_type ENUM('IN', 'OUT', 'TRANSFER', 'ADJUSTMENT') NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    notes TEXT NULL,
    transaction_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (from_room_id) REFERENCES rooms(id) ON DELETE SET NULL,
    FOREIGN KEY (to_room_id) REFERENCES rooms(id) ON DELETE SET NULL
);

CREATE TABLE asset_assignments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_id BIGINT UNSIGNED NOT NULL,
    employee_id BIGINT UNSIGNED NOT NULL,
    assigned_date DATE NOT NULL,
    returned_date DATE NULL,
    condition_on_assign VARCHAR(100) NULL,
    condition_on_return VARCHAR(100) NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE RESTRICT
);

CREATE TABLE asset_maintenances (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_id BIGINT UNSIGNED NOT NULL,
    reported_by BIGINT UNSIGNED NULL,
    service_date DATE NOT NULL,
    completion_date DATE NULL,
    vendor_name VARCHAR(150) NULL,
    issue_description TEXT NOT NULL,
    action_taken TEXT NULL,
    cost DECIMAL(15, 2) DEFAULT 0.00,
    status ENUM('pending', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE SET NULL
);
```

## 5. Fase Pengembangan & Aturan Approval (Phase Gate)

> **ATURAN WAJIB (APPROVAL GATE):**  
> Perpindahan antar fase (terutama **Fase 1 ke Fase 2 / CRUD**) **TIDAK BOLEH** dilakukan sebelum hasil fase berjalan direview dan mendapat **APPROVAL EKSPLISIT** dari Project Owner.

### Fase 1: UI/UX Prototype & Slicing (Interactive Dummy Data)
**Target:** Eksplorasi desain, tata letak responsif (Desktop & Mobile), dan alur navigasi sebelum masuk ke database & CRUD.
- Setup Laravel + Tailwind CSS + Alpine.js (Sidebar desktop & Bottom Nav/Drawer mobile).
- Halaman Login & Dashboard UI (ringkasan total aset, stok menipis, barang di-*service*).
- Halaman Daftar Barang UI (filter kategori/ruangan, *card view* di mobile, *table view* di desktop).
- Halaman Detail Barang UI (tab info penyusutan, riwayat pemegang, riwayat *service*, mutasi ruangan).
- Halaman Form Input Barang, Master Ruangan (`Room`), & Kategori UI.
- Halaman Cetak Label UI (preview desain stiker QR/Barcode Thermal 50x30mm & A4 Grid) + UI halaman Scan QR.
- **Gate Check:** `[x]` **Approved by Project Owner untuk lanjut ke Fase 2**

### Fase 2: Database & Core CRUD *(Approved)*
**Target:** Sistem terhubung ke MySQL dan fungsi dasar pengelolaan data berjalan.
- Setup Laravel Migrations, Models, Seeders, Auth & Role Middleware (`admin`, `finance`, `staff`).
- CRUD Master Data (`locations`, `rooms`, `categories`, `users`) & CRUD `items` + `ItemCodeGenerator`.
- **Gate Check:** `[x]` **Approved by Project Owner untuk lanjut ke Fase 3**

### Fase 3: Tracking Lifecycle & Label Printing (Live) *(Disetujui)*
- Transaksi Masuk/Keluar & Mutasi Pindah Ruangan (`inventory_transactions`).
- Peminjaman Aset (`asset_assignments`) & Riwayat Service (`asset_maintenances`).
- Integrasi QR/barcode asli + DomPDF cetak label PDF & `html5-qrcode` scanner HP.
- Log scan QR tersimpan di tabel pendukung `scan_logs`.
- **Gate Check:** `[x]` **Approved by Project Owner untuk lanjut ke Fase 4**

### Fase 4: Finance, Penyusutan & Reporting *(Signed Off 2026-12-11)*
- Implementasi `DepreciationService` *Straight Line* (penyusutan bulanan, akumulasi, nilai buku, sisa umur) sebagai satu-satunya sumber kalkulasi penyusutan. Angka penyusutan di dashboard dan detail barang memakai service ini.
- Alert stok menipis: banner dashboard, indikator lonceng topbar, badge navigasi, dan filter `low_stock` pada daftar barang.
- Halaman laporan (khusus `admin`): ringkasan laporan, Laporan Aset, Mutasi Ruangan, dan Penyusutan Aset.
- Export setiap laporan ke Excel (`.xlsx`, `maatwebsite/excel`) dan PDF (DomPDF), mengikuti filter aktif dan mencantumkan periode/filter serta baris total.
- **Gate Check:** `[x]` **Final Sign-Off Project Owner**

### Fase 5: Master Karyawan & Akses GA-only *(In Progress — 2026-12-12)*
- Tabel `employees` (nama + email) terpisah dari `users`; karyawan tidak memiliki password/role
  dan tidak dapat login.
- Menu **Karyawan** dengan CRUD dan import `.xlsx`/`.csv`; email duplikat memperbarui data lama.
- `asset_assignments` memakai `employee_id`; modal serah terima memilih karyawan.
- Hanya **Admin GA/IT** yang aktif login. Akun Finance/Staff lama dinonaktifkan (`is_active`),
  tetapi tetap tersimpan untuk jejak audit.
- Laporan, scan, service, dan seluruh operasional dijalankan oleh Admin.
- **Gate Check:** `[x]` **Final Sign-Off Project Owner**