# Inventori BNBR — Fase 1 (UI/UX Prototype)

Prototipe antarmuka Sistem Manajemen Inventori & Aset Perusahaan sesuai `PRD.md` dan `SPEC.md`.
**Fase 1 hanya UI** dengan data dummy: belum ada database, migrasi, model, autentikasi nyata, maupun CRUD persisten.

## Stack
- Laravel 13.x, PHP 8.3+
- Blade + Tailwind CSS v3 + Alpine.js 3
- Vite 5 + PostCSS (frontend sengaja dipertahankan agar prototipe Fase 1 stabil; independen dari versi Laravel)
- Tanpa database aktif. Session & cache memakai driver `file`.

## Setup lokal

```bash
composer install
npm install
cp .env.example .env        # Windows: Copy-Item .env.example .env
php artisan key:generate
npm run build
php artisan serve --port=8000
```

Buka `http://localhost:8000`. Tidak perlu menjalankan `php artisan migrate` pada Fase 1.

> Catatan: jangan mengubah `.env` ke `SESSION_DRIVER=database` sebelum tabel session tersedia. Konfigurasi saat ini sudah `file` agar aplikasi berjalan tanpa MySQL.

## Halaman & route

| Route | Halaman |
|---|---|
| `/login` | Login simulasi + pemilih role demo (tanpa auth nyata) |
| `/dashboard` | Ringkasan aset, stok menipis, service, aktivitas |
| `/items` | Daftar barang: filter, tabel desktop, card mobile, batch print |
| `/items/create` | Form input barang (asset / consumable) |
| `/items/{code}` | Detail barang + tab pemegang, service, mutasi, penyusutan |
| `/items/{code}/edit` | Form edit barang |
| `/items/scan/{code}` | Landing scan → redirect ke detail |
| `/labels` | Pilih batch + preview stiker Thermal 50×30 & A4 grid 3×8 |
| `/scan` | UI kamera scanner + input kode manual + riwayat scan |
| `/master/locations` | Master lokasi |
| `/master/rooms` | Master ruangan |
| `/master/categories` | Master kategori |
| `/master/users` | Master pengguna + role |
| `/maintenances` | Daftar service / pemeliharaan |

## Simulasi role
Pilih role di halaman login atau menu profil (desktop) / drawer (mobile):
- **Admin GA / IT** — seluruh menu dan aksi.
- **Finance** — dashboard, daftar barang read-only, service read-only.
- **Staff** — dashboard, daftar barang read-only, scan QR, lapor service.

Role disimpan di `localStorage` browser dan hanya memengaruhi tampilan. Ini **bukan** RBAC; middleware role asli masuk Fase 2.

## Yang sengaja dummy
- Seluruh data berasal dari `app/Support/MockData.php`.
- Simpan / hapus / transfer / assign / service hanya menampilkan toast, tidak mengubah data.
- QR dan barcode adalah visual deterministik, bukan encoder fungsional.
- Kamera memakai `getUserMedia` untuk preview; decoding QR (`html5-qrcode`) belum dipasang.
- Tombol PDF menampilkan toast. DomPDF, simple-qrcode, milon-barcode, dan maatwebsite/excel belum diinstal.
- Perhitungan nilai buku di data dummy bersifat tampilan. `DepreciationService` resmi masuk Fase 4.
- Nilai penyusutan pada form create hanya estimasi sisi klien.

## Phase gate
Fase 1 berhenti di sini dan **menunggu approval Project Owner**. Jangan lanjut ke migrasi/model/CRUD (Fase 2) sebelum approval eksplisit dicatat pada `PRD.md`.
