# Panduan Pengguna Inventori BNBR

**Aplikasi:** Inventori BNBR — Sistem Manajemen Inventori & Aset Perusahaan
**Versi dokumen:** 1.1 (Fase 1–5; Final Sign-Off 12 Desember 2026)
**Diperuntukkan bagi:** Admin GA/IT

---

## Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Login dan Hak Akses](#2-login-dan-hak-akses)
3. [Urutan Setup Master Data](#3-urutan-setup-master-data)
4. [Panduan Operasional Harian](#4-panduan-operasional-harian)
   - [4.1 Dashboard dan Alert Stok](#41-dashboard-dan-alert-stok)
   - [4.2 Manajemen Karyawan dan Barang](#42-manajemen-karyawan-dan-barang)
   - [4.3 Transaksi Stok (Masuk, Keluar, Opname)](#43-transaksi-stok-masuk-keluar-opname)
   - [4.4 Mutasi / Pindah Ruangan](#44-mutasi--pindah-ruangan)
   - [4.5 Penugasan Aset ke Karyawan](#45-penugasan-aset-ke-karyawan)
   - [4.6 Pemeliharaan / Service](#46-pemeliharaan--service)
   - [4.7 Cetak Label QR dan Barcode](#47-cetak-label-qr-dan-barcode)
   - [4.8 Scan QR Barang](#48-scan-qr-barang)
   - [4.9 Laporan dan Export Excel/PDF](#49-laporan-dan-export-excelpdf)
   - [4.10 Penyusutan Aset](#410-penyusutan-aset)
5. [Contoh Alur Kerja Lengkap](#5-contoh-alur-kerja-lengkap)
6. [Troubleshooting dan FAQ](#6-troubleshooting-dan-faq)
7. [Lampiran](#7-lampiran)

---

## 1. Pendahuluan

Inventori BNBR adalah aplikasi web untuk mencatat, melacak, dan melaporkan seluruh aset tetap
(laptop, monitor, meja, kendaraan, dan sebagainya) serta barang habis pakai (ATK) milik perusahaan.

Fitur utama yang tersedia saat ini:

- **Master data:** Lokasi, Ruangan, Kategori, **Karyawan** (pemegang aset), dan **Akun Admin**.
- **Import karyawan:** tambah/ubah data karyawan massal dari file Excel (`.xlsx`) atau CSV.
- **Manajemen barang:** Aset tetap (per unit) dan Consumable/barang habis pakai (per jumlah stok).
- **Tracking lifecycle:** transaksi stok, mutasi ruangan, serah terima aset ke karyawan, dan riwayat service.
- **Label QR/Barcode:** preview dan cetak PDF (stiker thermal 50×30 mm atau A4 grid 3×8).
- **Scan-to-view:** scan QR memakai kamera HP/laptop atau input kode manual.
- **Penyusutan aset:** perhitungan otomatis metode garis lurus (straight-line).
- **Laporan:** Laporan Aset, Mutasi Ruangan, dan Penyusutan dengan export Excel (`.xlsx`) dan PDF.
- **Alert stok menipis:** peringatan ketika stok barang habis pakai menyentuh batas minimum.

Panduan ini ditulis untuk pengguna operasional. Istilah teknis hanya dipakai bila diperlukan.

### Konvensi penulisan

- **Teks tebal** menunjukkan nama menu, tombol, atau kolom yang terlihat di layar.
- `Teks monospace` menunjukkan contoh kode barang atau nama file.
- Tanda **→** menunjukkan urutan klik, contoh: **Barang → Tambah Barang**.
- Semua tanggal ditampilkan dalam format Indonesia (contoh: 11 Des 2026).

---

## 2. Login dan Hak Akses

### 2.1 Masuk ke aplikasi

1. Buka alamat aplikasi di browser (contoh: `http://localhost:8000`).
2. Anda akan diarahkan ke halaman **Masuk ke dashboard**.
3. Isi **Email** dan **Password**.
4. Centang **Ingat saya di perangkat ini** bila ingin tetap masuk pada perangkat tersebut.
5. Klik **Masuk ke Dashboard**.

Di halaman login tersedia tombol **Admin** untuk mengisi email akun demo secara otomatis.
Password akun demo adalah `demo12345`. Hanya akun **Admin GA/IT** yang dapat login; karyawan
tidak memiliki akun.

> **Penting:** Akun demo hanya untuk lingkungan lokal/demo. Ganti password sebelum aplikasi
> digunakan di produksi.

### 2.2 Lupa password

Fitur reset password mandiri **belum tersedia**. Tombol **Lupa password?** hanya menampilkan pesan
untuk menghubungi Admin GA/IT. Admin dapat mengubah password akun melalui menu **Data Master →
Akun Admin → Edit**.

### 2.3 Keluar dari aplikasi

Klik nama akun di kanan atas, lalu pilih **Keluar dari sistem** (desktop). Pada mobile, buka menu
**Menu → Keluar**. Anda akan kembali ke halaman login.

### 2.4 Hak akses Admin GA/IT

Aplikasi ini hanya memiliki **satu jenis akun login: Admin GA/IT**. Semua menu operasional
tersedia untuk akun tersebut.

| Kemampuan | Admin GA/IT | Karyawan |
|---|:---:|:---:|
| Login ke aplikasi | ✅ | ❌ |
| Melihat Dashboard, daftar & detail barang | ✅ | ❌ |
| Menambah / mengubah / menghapus barang | ✅ | ❌ |
| Mencatat transaksi stok & mutasi ruangan | ✅ | ❌ |
| Serah terima & pengembalian aset | ✅ | ❌ |
| Melaporkan dan mengelola service | ✅ | ❌ |
| Cetak label QR/Barcode & scan QR | ✅ | ❌ |
| Master data (Lokasi, Ruangan, Kategori, Karyawan, Akun Admin) | ✅ | ❌ |
| Laporan & export Excel/PDF | ✅ | ❌ |
| Dicatat sebagai pemegang aset | ✅ (employee record) | ✅ |

Catatan:

- **Karyawan** hanyalah data master (nama + email) untuk keperluan pemegang aset. Karyawan tidak
  punya password, role, atau akses login.
- Akun lama Finance/Staff sudah dinonaktifkan dan tidak dapat login. Bila perlu menambah admin
  baru, gunakan **Data Master → Akun Admin**.
- Menu dan tombol yang tidak tersedia berarti bukan bagian dari akses Admin.

### 2.5 Navigasi aplikasi

**Desktop:** gunakan sidebar kiri dengan grup menu:

- **Utama:** Dashboard, Barang, Transaksi, Cetak Label, Scan QR.
- **Laporan:** Ringkasan Laporan, Laporan Aset, Mutasi Ruangan, Penyusutan.
- **Data Master:** Lokasi, Ruangan, Kategori, **Karyawan**, **Akun Admin**.
- **Pemeliharaan:** Service.

**Mobile:** gunakan bottom bar **Dashboard · Barang · Scan · Label · Menu**. Tombol **Scan** di
tengah adalah pintasan cepat ke halaman scan. Menu **Menu** membuka drawer berisi seluruh navigasi.

Lonceng di topbar menampilkan indikator merah bila ada barang dengan **stok menipis**. Klik
lonceng untuk langsung membuka daftar barang yang perlu restock.

---

## 3. Urutan Setup Master Data

Lakukan setup dengan urutan berikut agar data saling terhubung. Urutan ini hanya dapat dilakukan
oleh **Admin GA/IT**.

### 3.1 Langkah 1 — Tambah Lokasi

Lokasi adalah induk dari ruangan (contoh: Kantor Pusat Jakarta, Gudang Bandung).

1. Buka **Data Master → Lokasi**.
2. Klik **Tambah Lokasi**.
3. Isi **Nama Lokasi** (wajib) dan **Alamat** (opsional).
4. Klik **Simpan Lokasi**.

Untuk mengubah data, klik ikon pensil pada kartu lokasi, lalu **Simpan Perubahan**. Untuk menghapus,
klik ikon tempat sampah dan konfirmasi. **Menghapus lokasi juga menghapus ruangan di dalamnya** dan
membuat barang di ruangan tersebut menjadi "Belum ditempatkan".

### 3.2 Langkah 2 — Tambah Ruangan

1. Buka **Data Master → Ruangan**.
2. Klik **Tambah Ruangan**.
3. Isi kolom:
   - **Kode Ruangan** (wajib, unik, contoh: `HQ-03-IT`).
   - **Lantai** (opsional, contoh: `Lantai 3`).
   - **Nama Ruangan** (wajib, contoh: `Ruang IT`).
   - **Lokasi** (wajib dipilih).
   - **Deskripsi** (opsional).
4. Klik **Simpan Ruangan**.

Gunakan **Filter Lokasi** lalu **Terapkan** untuk menampilkan ruangan pada lokasi tertentu. Bila
lokasi belum ada, kembali ke langkah 3.1.

### 3.3 Langkah 3 — Tambah Kategori

Kode kategori menjadi awalan kode barang. Contoh: kategori `LPT` menghasilkan kode
`LPT-2026-0001`.

1. Buka **Data Master → Kategori**.
2. Klik **Tambah Kategori**.
3. Isi:
   - **Kode** (wajib, unik, huruf kapital, contoh: `LPT`, `ATK`).
   - **Nama Kategori** (wajib, contoh: `Laptop & Komputer`).
   - **Deskripsi** (opsional).
4. Klik **Simpan Kategori**.

Kategori yang sudah dipakai barang sebaiknya tidak dihapus. Bila dihapus, barang terkait menjadi
"Tanpa Kategori".

### 3.4 Langkah 4 — Tambah Karyawan

Karyawan adalah data pemegang aset (nama + email) dan **tidak memiliki akun login**.

**Tambah satu per satu:**

1. Buka **Data Master → Karyawan**.
2. Klik **Tambah Karyawan**.
3. Isi **Nama Lengkap** dan **Email** (wajib, unik).
4. Klik **Simpan Karyawan**.

**Import massal dari Excel/CSV:**

1. Buka **Data Master → Karyawan**.
2. Klik **Unduh Template** untuk mendapatkan contoh file `.xlsx`.
3. Siapkan file dengan heading `nama` dan `email`, lalu baris berikutnya berisi data karyawan.
   Heading boleh berada di baris pertama atau setelah baris judul laporan.
4. **Tutup file di Excel**, lalu klik **Import Karyawan**, pilih file `.xlsx`, `.xls`, atau `.csv`,
   lalu **Import Sekarang**.
5. Setelah selesai, akan tampil ringkasan jumlah **ditambahkan / diperbarui / gagal**.

Ketentuan import:

- Email harus valid dan unik. Bila email sudah ada, **nama karyawan akan diperbarui**.
- Baris tanpa nama/email atau email tidak valid akan dilewati dan dilaporkan.
- Maksimal 5.000 baris dan ukuran file 5 MB.
- File harus dapat dibuka normal di Excel dan tidak diproteksi password.
- Karyawan yang masih memiliki riwayat assignment aset tidak dapat dihapus.

### 3.5 Langkah 5 — Tambah Akun Admin (opsional)

Akun ini hanya untuk petugas GA/IT yang perlu login. Aplikasi secara default sudah memiliki
akun admin demo.

1. Buka **Data Master → Akun Admin**.
2. Klik **Tambah Akun**.
3. Isi **Nama Lengkap**, **Departemen** (opsional), **Email**, dan **Password** (minimal 8
   karakter). Role otomatis **Admin GA/IT**.
4. Klik **Simpan Akun**.

Ketentuan keamanan:

- Admin tidak dapat menghapus akun yang sedang digunakan.
- Minimal satu akun admin aktif harus tetap ada.
- Fitur reset password mandiri belum tersedia; ubah password lewat **Edit** pada akun.

### 3.6 Langkah 6 — Tambah Barang

Barang baru memerlukan minimal satu kategori. Ruangan bersifat opsional (barang bisa berstatus
"Belum ditempatkan"). Detail langkah ada di [bagian 4.2](#42-manajemen-karyawan-dan-barang).

---

## 4. Panduan Operasional Harian

### 4.1 Dashboard dan Alert Stok

Dashboard adalah ringkasan operasional yang tampil setelah login.

**Kartu ringkasan atas:**

- **Total Aset** — jumlah unit aset tetap terdaftar.
- **Stok Consumable** — total stok barang habis pakai.
- **Stok Menipis** — jumlah jenis consumable yang menyentuh batas minimum.
- **Sedang Service** — jumlah laporan service berstatus Pending atau In Progress.

**Baris nilai:**

- **Nilai buku aset** — total nilai buku aset saat ini.
- **Aset dipegang** — jumlah aset yang sedang di-assign ke karyawan.
- Tombol **Laporan penyusutan** (Admin) menuju laporan penyusutan.

**Panel lain:**

- **Aset per Kategori** — toggle **Grafik / Tabel**.
- **Kondisi Aset** — distribusi Baik, Rusak Ringan, Rusak Berat, Hilang.
- **Stok Menipis** — daftar consumable yang perlu di-restock.
- **Service Aktif** — laporan Pending/In Progress terbaru.
- **Aktivitas Terbaru** — transaksi dan mutasi terakhir.
- **Aset Dipegang** — assignment aktif beserta pintasan **Tambah**, **Scan**, dan **Service**.

**Alert stok menipis.** Bila ada stok di bawah atau menyentuh batas minimum, muncul banner kuning:

> "N barang habis pakai perlu restock"

Klik **Lihat Stok Menipis** untuk membuka daftar barang dengan filter stok menipis. Indikator yang
sama muncul di lonceng topbar dan badge angka pada menu **Barang**.

**Tombol cepat di header Dashboard:**

- **Tambah Barang** (Admin) — membuka form tambah barang.
- **Cetak Label** (Admin) — membuka halaman cetak label.

### 4.2 Manajemen Karyawan dan Barang

#### 4.2.1 Mengelola dan mengimpor karyawan

1. Buka **Data Master → Karyawan**.
2. Gunakan **Pencarian** untuk mencari nama/email, lalu **Terapkan** atau **Reset**.
3. Aksi per baris:
   - **Pensil** — edit nama/email.
   - **Tempat sampah** — hapus karyawan (hanya bila belum memiliki riwayat assignment).
4. Gunakan **Tambah Karyawan** untuk input satu per satu.
5. Gunakan **Unduh Template**, lalu **Import Karyawan** untuk input massal `.xlsx`/`.csv`.
   Email yang sudah ada akan memperbarui nama karyawan (upsert).

Kolom **Aset Dipegang** menampilkan kode aset yang sedang dipegang karyawan tersebut. Karyawan
tidak memiliki akun login; akun aplikasi dikelola di **Akun Admin**.

#### 4.2.2 Melihat dan mencari barang

1. Buka menu **Barang**.
2. Gunakan filter:
   - **Pencarian** — nama, kode, atau serial number.
   - **Kategori**
   - **Ruangan**
   - **Tipe** — Asset atau Consumable.
   - **Kondisi** — Baik, Rusak Ringan, Rusak Berat, Hilang.
   - **Hanya stok menipis** — centang untuk menampilkan consumable yang perlu restock.
3. Klik **Terapkan Filter**. Klik **Reset** untuk menghapus semua filter.

Di desktop, daftar tampil sebagai tabel dengan checkbox batch print. Di mobile, daftar tampil sebagai
kartu. Setiap halaman menampilkan maksimal 9 barang; gunakan navigasi halaman di bawah tabel.

Aksi per baris (ikon):

- **Mata** — lihat detail barang.
- **Pensil** (Admin) — edit barang.
- **Printer** (Admin) — cetak label barang tersebut.

Batch print: centang beberapa barang di desktop, lalu klik **Cetak Label** pada bar bilah bawah.

#### 4.2.3 Menambah Aset Tetap

1. Klik **Barang → Tambah Barang** (atau **Dashboard → Tambah Barang**).
2. Pada **Tipe Barang**, pilih **Asset**.
3. **Identitas Barang:**
   - **Kode Barang** — terisi otomatis, tidak dapat diketik. Format:
     `{KODE KATEGORI}-{TAHUN}-{URUTAN}`.
   - **Kategori** — wajib dipilih.
   - **Nama Barang** — wajib.
   - **Serial Number** — opsional, harus unik bila diisi.
   - **Kondisi** — Baik, Rusak Ringan, Rusak Berat, atau Hilang.
   - **Catatan** — opsional.
4. **Penempatan:**
   - **Lokasi** — pilih lokasi terlebih dahulu.
   - **Ruangan** — daftar ruangan otomatis mengikuti lokasi. Boleh dikosongkan.
5. **Pembelian & Penyusutan:**
   - **Tanggal Pembelian**
   - **Harga Perolehan (Rp)**
   - **Umur Ekonomis (bulan)**
   - **Nilai Residu (Rp)** — tidak boleh lebih besar dari harga perolehan.
   - **Metode Penyusutan** — **Straight Line** atau **Tanpa Penyusutan**.
6. Periksa panel **Ringkasan Barang** di kanan (estimasi penyusutan dan nilai buku).
7. Klik **Simpan Barang**.

Setelah disimpan, kode barang bersifat **permanen** agar stiker fisik tetap sinkron. Kode tidak
dapat diubah pada mode edit.

#### 4.2.4 Menambah Barang Habis Pakai (Consumable)

1. Klik **Barang → Tambah Barang**.
2. Pilih **Tipe Barang: Consumable**.
3. Isi identitas seperti pada aset (kategori, nama, kondisi, catatan).
4. Isi **Stok & Pembelian:**
   - **Stok Saat Ini**
   - **Stok Minimum** — batas peringatan restock.
   - **Satuan** — contoh: Rim, Pcs, Pack.
   - **Tanggal Pembelian**
   - **Harga Satuan (Rp)**
5. Klik **Simpan Barang**.

Consumable tidak memiliki penyusutan. Peringatan stok muncul ketika **stok ≤ stok minimum**.

#### 4.2.5 Mengubah dan menghapus barang

- **Edit:** buka detail barang → **Edit** (atau ikon pensil di daftar). Ubah data yang perlu, lalu
  klik **Simpan Perubahan**. Kode barang tetap.
- **Hapus:** hanya Admin, tersedia di halaman edit. Barang dihapus secara *soft delete* sehingga
  tidak tampil lagi di daftar. Riwayat transaksi/assignment lama tetap tersimpan di database.

#### 4.2.6 Halaman detail barang

Buka barang dengan mengklik nama/kode di daftar. Halaman detail memiliki tab:

1. **Ringkasan & Penyusutan** — identitas, penempatan, pemegang, kondisi, harga, nilai buku,
   penyusutan per bulan, akumulasi, sisa umur, dan catatan.
2. **Riwayat Pemegang** — daftar serah terima dan pengembalian.
3. **Riwayat Service** — laporan kerusakan beserta status dan biaya.
4. **Mutasi Ruangan** — riwayat transaksi barang (termasuk mutasi dan transaksi stok).

Panel kanan:

- **Label & QR** — QR asli, **Scan URL**, tombol **Buka Preview Label**.
- **Aksi Cepat:**
  - **Pindah Ruangan**
  - **Serahkan Aset** (khusus asset)
  - **Kembalikan Aset** (bila ada pemegang aktif)
  - **Catat Transaksi Stok** (khusus consumable)
  - **Lapor Service**

Tombol header: **Edit**, **Pindah Ruangan**, **Lapor Service**/ **Catat Stok**, dan **Cetak Ulang**.

### 4.3 Transaksi Stok (Masuk, Keluar, Opname)

Transaksi stok **hanya untuk barang habis pakai (Consumable)**. Aset tetap dipindahkan melalui
mutasi ruangan, bukan transaksi stok.

#### 4.3.1 Dari halaman Transaksi

1. Buka **Transaksi**.
2. Klik **Catat Transaksi** (Admin).
3. Pada modal **Catat Transaksi Stok**, isi:
   - **Barang** — pilih consumable. Opsi menampilkan stok saat ini.
   - **Jenis Transaksi:**
     - **Barang Masuk (IN)** — menambah stok.
     - **Barang Keluar (OUT)** — mengurangi stok.
     - **Stok Opname (ADJUSTMENT)** — menetapkan **stok akhir** hasil hitung fisik.
   - **Jumlah** — untuk IN/OUT minimal 1; untuk ADJUSTMENT diisi stok akhir.
   - **Tanggal Transaksi**
   - **Catatan**
4. Klik **Simpan Transaksi**.

#### 4.3.2 Dari detail barang

Buka detail consumable → **Catat Stok** atau **Catat Transaksi Stok**. Form dan aturannya sama.

Aturan penting:

- Stok tidak boleh menjadi negatif. Bila OUT melebihi stok, muncul pesan
  **"Stok tidak mencukupi"**.
- Untuk **ADJUSTMENT**, angka yang diisi adalah stok akhir, bukan selisih.
- Setiap transaksi tercatat di riwayat dengan waktu, jenis, qty, petugas, dan catatan.

#### 4.3.3 Melihat riwayat transaksi

Menu **Transaksi** menampilkan seluruh riwayat. Filter yang tersedia:

- **Pencarian** — nama barang, kode, atau catatan.
- **Jenis Transaksi** — Barang Masuk, Barang Keluar, Mutasi Ruangan, Penyesuaian.
- **Ruangan**

Kolom tabel: **Waktu · Barang · Jenis · Detail · Qty · Oleh**. Mutasi ruangan tetap dicatat dari
halaman detail barang.

### 4.4 Mutasi / Pindah Ruangan

Gunakan mutasi ketika barang berpindah ruangan. Admin masih dapat mengubah **Ruangan** lewat form
**Edit**, tetapi mutasi lebih disarankan karena membuat jejak transaksi yang tercatat di riwayat.

1. Buka detail barang.
2. Klik **Pindah Ruangan** (header atau **Aksi Cepat**).
3. Pada modal **Pindah Ruangan**:
   - **Dari Ruangan** — otomatis, tidak dapat diubah.
   - **Ke Ruangan** — pilih ruangan tujuan (ruangan saat ini tidak muncul).
   - **Tanggal Mutasi**
   - **Catatan** — alasan, PIC, atau informasi lain.
4. Klik **Simpan Mutasi**.

Efek:

- `Ruangan` barang langsung diperbarui.
- Tercatat transaksi **TRANSFER** di **Mutasi Ruangan** pada detail barang dan di menu **Transaksi**.

Pesan **"Ruangan tujuan harus berbeda dari ruangan saat ini"** muncul bila memilih ruangan yang sama.

### 4.5 Penugasan Aset ke Karyawan

#### 4.5.1 Menyerahkan aset

1. Buka detail **asset**.
2. Klik **Serahkan Aset**.
3. Isi modal **Serahkan Aset**:
   - **Barang** — otomatis.
   - **Karyawan** — pilih dari daftar karyawan (nama · email). Bila belum ada, tambahkan atau
     import dulu di **Data Master → Karyawan**.
   - **Tanggal Serah** — wajib.
   - **Kondisi Saat Serah** — Baik, Rusak Ringan, atau Rusak Berat.
   - **Catatan** — keperluan, durasi, atau informasi lain.
4. Klik **Simpan Assignment**.

Aturan:

- Hanya **asset** yang dapat diserahkan.
- Satu aset hanya boleh memiliki **satu pemegang aktif**.
- Bila aset masih dipegang karyawan lain, muncul pesan
  **"Aset ini masih dipegang karyawan lain. Catat pengembalian terlebih dahulu."**

#### 4.5.2 Mengembalikan aset

1. Buka detail asset yang sedang dipegang.
2. Klik **Kembalikan Aset** pada panel **Aksi Cepat**, atau klik ikon panah pada baris
   assignment aktif di tab **Riwayat Pemegang**.
3. Isi:
   - **Pemegang Saat Ini** — otomatis.
   - **Tanggal Kembali** — tidak boleh sebelum tanggal serah.
   - **Kondisi Saat Kembali** — Baik, Rusak Ringan, Rusak Berat, atau Hilang.
   - **Catatan Pengembalian**.
4. Klik **Catat Pengembalian**.

Efek:

- Status assignment menjadi **Selesai**.
- **Kondisi barang otomatis mengikuti kondisi saat kembali**.
- Catatan pengembalian ditambahkan ke riwayat.

#### 4.5.3 Melihat riwayat pemegang

Tab **Riwayat Pemegang** menampilkan kolom **Karyawan · Tanggal Serah · Tanggal Kembali · Kondisi ·
Status**. Assignment aktif berstatus **Aktif**; yang sudah dikembalikan berstatus **Selesai**.

### 4.6 Pemeliharaan / Service

#### 4.6.1 Melaporkan kerusakan

Admin GA/IT melaporkan dan mengelola service.

1. Buka **Pemeliharaan → Service**, lalu klik **Lapor Service**.
   Atau buka detail asset → **Lapor Service**.
2. Isi form:
   - **Barang** — pilih asset.
   - **Tanggal Lapor**.
   - **Status Awal** — Pending atau In Progress.
   - **Keluhan / Kerusakan** — wajib, jelaskan gejala dan dampaknya.
   - **Vendor** — opsional.
   - **Estimasi Biaya (Rp)** — boleh 0.
3. Klik **Simpan Laporan**.

Efek: bila kondisi barang sebelumnya **Baik**, kondisi otomatis berubah menjadi **Rusak Ringan**.

#### 4.6.2 Memantau dan memperbarui service

Halaman **Service & Pemeliharaan** menampilkan:

- Kartu ringkasan **Pending · In Progress · Selesai · Dibatalkan**.
- Tab filter status dengan jumlah laporan.
- Tabel **Barang · Keluhan · Vendor · Tanggal · Biaya · Status · Aksi**.

Admin dapat memperbarui laporan melalui ikon pensil atau tombol **Update Status**:

1. Isi **Tanggal Service**, **Tanggal Selesai**, **Keluhan / Kerusakan**, **Tindakan Perbaikan**,
   **Vendor**, **Biaya (Rp)**, dan **Status**.
2. Status yang tersedia: **Pending, In Progress, Selesai, Dibatalkan**.
3. Klik **Simpan Perubahan**.

Efek: bila status diubah menjadi **Selesai**, kondisi barang otomatis menjadi **Baik**.

#### 4.6.3 Riwayat service per barang

Tab **Riwayat Service** di detail barang menampilkan keluhan, vendor, pelapor, tanggal service,
tanggal selesai, biaya, dan status.

### 4.7 Cetak Label QR dan Barcode

Hanya **Admin** yang dapat mencetak label.

1. Buka **Cetak Label**.
2. Panel **Pilih Barang**:
   - Cari dengan kolom **Cari nama / kode / ruangan…**.
   - Filter **Semua tipe / Asset / Consumable**.
   - Centang barang. Gunakan **Pilih semua hasil** atau **Bersihkan**.
3. Panel **Preview Stiker**:
   - Pilih **QR** atau **Barcode**.
   - Pilih **Thermal 50×30** atau **A4 Grid**.
   - Centang **Nama barang** dan/atau **Ruangan & kategori** bila ingin ditampilkan pada stiker.
4. Klik **Cetak PDF** (header) atau **Generate PDF** (bawah preview).

Catatan:

- **Thermal 50×30** — satu stiker per halaman.
- **A4 Grid** — grid 3×8, maksimal 24 stiker per halaman.
- Maksimal 100 barang per permintaan PDF.
- QR mengarah ke halaman scan detail barang: `/items/scan/{item_code}`.
- **Print Browser** mencetak preview langsung dari browser; **Generate PDF** membuat PDF server yang
  dibuka di tab baru.
- Bila tab PDF tidak terbuka, izinkan pop-up untuk situs ini.
- Untuk mencetak satu barang saja: dari daftar/detail barang klik ikon printer atau **Cetak Ulang**.

### 4.8 Scan QR Barang

Hanya **Admin GA/IT** yang dapat membuka halaman scan.

1. Buka **Scan QR** (sidebar atau tombol **Scan** di bottom bar mobile).
2. Klik **Aktifkan Kamera**, lalu izinkan akses kamera pada dialog browser.
3. Arahkan kamera ke QR pada stiker. Aplikasi akan membuka detail barang secara otomatis.
4. Bila kamera tidak dapat dipakai, gunakan **Input kode manual**, isi kode (contoh:
   `LPT-2024-0001`), lalu klik **Buka**.
5. Tombol **Buka Barang Contoh** membuka barang contoh pertama.
6. Panel **Contoh Barang** menampilkan beberapa barang untuk dicoba.
7. Panel **Scan Terakhir** menampilkan 5 scan terakhir akun Anda.

Catatan:

- Kamera membutuhkan **HTTPS atau localhost**.
- Setiap scan QR **dicatat di server** (waktu, pengguna, IP, dan user agent).
- Kode barang tidak membedakan huruf besar/kecil.

### 4.9 Laporan dan Export Excel/PDF

Menu **Laporan** hanya tersedia untuk **Admin GA/IT**. Halaman **Ringkasan Laporan**
menampilkan kartu Total Aset, Nilai Buku Aset, Penyusutan per Bulan, dan Stok Menipis, serta
peringatan restock.

Tiga laporan tersedia:

#### 4.9.1 Laporan Aset & Barang

1. Buka **Laporan → Laporan Aset**.
2. Filter: **Pencarian**, **Kategori**, **Ruangan**, **Tipe**, **Kondisi**.
3. Klik **Terapkan Filter**. Klik **Reset** untuk kembali ke semua data.
4. Tabel menampilkan: Kode Barang · Nama Barang · Kategori · Ruangan · Lokasi · Tipe · Kondisi ·
   Tgl Beli · Harga · Nilai Buku.
5. Ringkasan menunjukkan jumlah baris, total harga perolehan, dan total nilai buku.
6. Baris **TOTAL** tampil di bagian bawah tabel.

#### 4.9.2 Laporan Mutasi Ruangan

1. Buka **Laporan → Mutasi Ruangan**.
2. Filter: **Pencarian**, **Ruangan**, **Dari Tanggal**, **Sampai Tanggal**.
3. Tabel: Tanggal · Kode Barang · Nama Barang · Dari Ruangan · Ke Ruangan · Qty · Petugas · Catatan.
4. Ringkasan: jumlah mutasi dan total unit dipindahkan.

#### 4.9.3 Laporan Penyusutan Aset

1. Buka **Laporan → Penyusutan**.
2. Filter: **Pencarian**, **Kategori**, **Ruangan**.
3. Tabel: Kode · Nama · Kategori · Ruangan · Tgl Beli · Harga · Umur (bln) · Susut/bln · Berjalan ·
   Akumulasi · Nilai Buku · % Susut.
4. Ringkasan: aset disusutkan, total harga perolehan, akumulasi, total nilai buku, penyusutan/bulan.

#### 4.9.4 Export

Pada setiap halaman laporan:

- Klik **Excel** untuk mengunduh `.xlsx`.
- Klik **PDF** untuk mengunduh PDF A4 landscape.

Export **mengikuti filter yang sedang aktif** dan mencantumkan periode, ringkasan filter, serta
baris total. Nama file contoh: `laporan-penyusutan-20261211-101500.xlsx`.

Catatan:

- Laporan **Penyusutan** hanya memuat asset dengan metode **Straight Line** dan umur ekonomis > 0.
- Consumable tidak memiliki nilai buku; kolom nilai buku pada Laporan Aset akan tampil `-`.
- Bila muncul halaman 403/Forbidden, pastikan akun Anda adalah Admin GA/IT.

### 4.10 Penyusutan Aset

Penyusutan dihitung otomatis dengan metode **garis lurus (straight-line)** setiap kali halaman
dibuka. Tidak ada proses manual yang perlu dijalankan.

Rumus yang dipakai:

- **Penyusutan per bulan** = (Harga Perolehan − Nilai Residu) ÷ Umur Ekonomis (bulan).
- **Bulan berjalan** = jumlah bulan sejak Tanggal Pembelian, maksimal sebesar umur ekonomis.
- **Akumulasi penyusutan** = Penyusutan per bulan × Bulan berjalan.
- **Nilai buku** = Harga Perolehan − Akumulasi, tidak lebih kecil dari Nilai Residu.
- **Sisa umur** = Umur Ekonomis − Bulan berjalan.

Penyusutan hanya berlaku bila:

- Tipe barang = **Asset**.
- Metode Penyusutan = **Straight Line**.
- **Umur Ekonomis > 0**.

Bila salah satu syarat tidak terpenuhi, nilai penyusutan tidak ditampilkan (`-`).

Angka penyusutan tampil di:

- **Dashboard** — total nilai buku dan kategori.
- **Daftar Barang** — nilai buku di bawah harga.
- **Detail Barang** — kartu nilai buku, penyusutan/bulan, akumulasi, sisa umur.
- **Laporan Penyusutan** — rincian per aset.

---

## 5. Contoh Alur Kerja Lengkap

Contoh: perusahaan membeli laptop baru untuk karyawan.

1. **Setup (sekali saja):** pastikan **Lokasi**, **Ruangan**, **Kategori LPT**, dan **Karyawan**
   sudah ada (tambahkan manual atau import). Akun Admin sudah tersedia.
2. **Tambah barang:** **Barang → Tambah Barang → Asset**, isi nama, kategori LPT, ruangan IT, tanggal
   pembelian, harga, umur 48 bulan, nilai residu. Simpan. Kode otomatis, misal `LPT-2026-0007`.
3. **Cetak label:** buka detail barang → **Cetak Ulang** → pilih QR/Thermal → **Generate PDF** →
   tempel stiker ke fisik laptop.
4. **Serah terima:** detail barang → **Serahkan Aset** → pilih karyawan → isi tanggal dan kondisi →
   **Simpan Assignment**.
5. **Kerusakan:** Admin membuka detail barang → **Lapor Service** → jelaskan keluhan → simpan.
   Kondisi berubah menjadi Rusak Ringan.
6. **Perbaikan:** Admin membuka **Service** → **Update Status** → isi tindakan, vendor, biaya →
   status **Selesai**. Kondisi kembali Baik.
7. **Pindah ruangan:** detail barang → **Pindah Ruangan** → pilih ruangan baru → simpan.
8. **Pengembalian:** detail barang → **Kembalikan Aset** → isi tanggal dan kondisi → simpan.
9. **Laporan:** Admin membuka **Laporan → Penyusutan** → **Excel** untuk arsip bulanan.

Untuk barang habis pakai (ATK), alurnya:

1. Tambah barang tipe **Consumable** dengan stok awal, stok minimum, satuan, dan harga.
2. Saat barang datang: **Transaksi → Catat Transaksi → Barang Masuk (IN)**.
3. Saat barang dipakai: **Barang Keluar (OUT)**.
4. Saat stok opname: **Stok Opname (ADJUSTMENT)** dengan stok akhir hasil hitung fisik.
5. Bila stok ≤ minimum, alert muncul di Dashboard, lonceng, dan badge menu **Barang**.

---

## 6. Troubleshooting dan FAQ

### 6.1 Login

**Tidak bisa login.**
- Pastikan email dan password benar. Password akun demo adalah `demo12345`.
- Perhatikan huruf besar/kecil pada password.
- Bila akun baru dibuat Admin, pastikan password minimal 8 karakter.
- Reset password mandiri belum tersedia; hubungi Admin GA/IT.

**Menu yang saya butuhkan tidak terlihat.**
- Pastikan Anda login dengan akun Admin GA/IT. Lihat tabel hak akses di
  [bagian 2.4](#24-hak-akses-admin-gait).
- Karyawan tidak memiliki menu karena tidak memiliki akun login.

**Akun lama Finance/Staff tidak bisa login.**
- Sejak Fase 5, hanya Admin GA/IT yang aktif. Akun non-admin dinonaktifkan. Gunakan akun Admin
  atau minta Admin menambah akun baru di **Akun Admin**.

**Sesi berakhir sendiri.**
- Login ulang. Centang **Ingat saya di perangkat ini** bila perlu.

### 6.2 Barang dan stok

**Kode barang tidak bisa diubah.**
- Kode dibuat sekali saat barang disimpan dan bersifat permanen agar stiker fisik tetap sinkron.
  Bila kode salah, buat barang baru dan hapus/arsipkan barang lama sesuai prosedur.

**Kode barang berbeda dari perkiraan.**
- Formatnya `{KODE KATEGORI}-{TAHUN}-{URUTAN}`. Tahun mengikuti tahun saat barang dibuat, dan
  urutan berlanjut per kategori/tahun.

**Barang tidak muncul di daftar.**
- Cek filter **Kategori/Ruangan/Tipe/Kondisi** dan kata pencarian. Klik **Reset**.
- Barang yang dihapus (soft delete) tidak tampil lagi.

**Muncul pesan "Stok tidak mencukupi".**
- Jumlah OUT melebihi stok saat ini. Kurangi jumlah, atau catat barang masuk (IN) terlebih dahulu.

**Muncul pesan "Transaksi stok hanya berlaku untuk barang habis pakai".**
- Transaksi IN/OUT/ADJUSTMENT hanya untuk **Consumable**. Untuk asset, gunakan **Pindah Ruangan**
  atau **Serahkan Aset**.

**Stok menipis tidak hilang setelah restock.**
- Pastikan transaksi **Barang Masuk (IN)** benar-benar menambah stok melewati batas minimum.
- Alert muncul saat stok **≤ stok minimum**, bukan hanya saat kurang.

**Nilai buku tidak muncul.**
- Pastikan barang bertipe **Asset**, metode **Straight Line**, umur ekonomis > 0, dan tanggal
  pembelian sudah diisi.

**Import karyawan gagal atau sebagian baris dilewati.**
- Pastikan heading `nama` dan `email` ada (boleh setelah baris judul).
- **Tutup file di Excel sebelum upload** agar file tidak terkunci.
- Pastikan file `.xlsx`/`.xls`/`.csv` valid, tidak diproteksi password, dan tidak di-rename dari
  format lain.
- Email harus valid dan tidak kosong; maksimal 5.000 baris/5 MB.
- Baris invalid akan ditampilkan di daftar error dan tidak membatalkan baris valid lainnya.
- Email yang sudah ada akan memperbarui nama karyawan (upsert).

### 6.3 Mutasi, assignment, dan service

**Tidak bisa memilih ruangan tujuan.**
- Ruangan saat ini otomatis tidak ditampilkan. Pilih ruangan lain.

**Muncul "Aset ini masih dipegang karyawan lain".**
- Buka **Riwayat Pemegang**, klik **Kembalikan Aset** untuk pemegang aktif, lalu serahkan kembali.

**Tanggal kembali ditolak.**
- Tanggal pengembalian tidak boleh sebelum tanggal serah terima.

**Laporan service tidak bisa dibuat.**
- Pastikan barang bertipe **Asset** dan Anda login sebagai Admin GA/IT. Karyawan tidak dapat
  membuat laporan service.

**Kondisi barang berubah setelah lapor service.**
- Ini perilaku normal: laporan pada barang kondisi **Baik** otomatis mengubahnya menjadi
  **Rusak Ringan**. Setelah service **Selesai**, kondisi kembali **Baik**.

**Tidak bisa menghapus karyawan.**
- Karyawan yang masih memiliki riwayat assignment aset tidak dapat dihapus agar jejak aset tetap
  utuh. Hapus hanya karyawan yang belum pernah di-assign.

**Tidak bisa menghapus akun admin.**
- Admin tidak dapat menghapus akun yang sedang digunakan, dan minimal satu akun admin aktif harus
  tetap ada.

### 6.4 Label, scan, dan laporan

**PDF label tidak terbuka.**
- Izinkan **pop-up** untuk alamat aplikasi di browser.
- Pastikan minimal satu barang dicentang.
- Gunakan **Generate PDF**; bila masih gagal, hubungi IT (fitur PDF membutuhkan konfigurasi server).

**Kamera scan tidak aktif.**
- Izinkan akses kamera di browser.
- Pastikan alamat memakai **HTTPS** atau **localhost**.
- Gunakan **Input kode manual** sebagai alternatif.
- Tutup aplikasi lain yang sedang memakai kamera.

**QR terbaca tetapi barang tidak ditemukan.**
- Kode pada stiker mungkin sudah tidak berlaku (barang dihapus). Coba cari manual di menu **Barang**
  dengan nama/kode.

**Tombol Excel/PDF tidak ada atau 403.**
- Laporan hanya untuk **Admin GA/IT**.

**File Excel/PDF tidak dapat dibuka.**
- Unduh ulang. Untuk masalah server, hubungi IT (export Excel membutuhkan ekstensi PHP `zip`).

**Angka laporan berbeda dari ekspektasi.**
- Export mengikuti filter aktif; periksa **Periode** dan **Filter** yang tertulis di halaman/PDF.
- Penyusutan dihitung per tanggal hari ini.

### 6.5 Tampilan

**Halaman terlihat tanpa warna/desain rusak.**
- Ini biasanya karena aset frontend belum dibangun. Hubungi IT untuk menjalankan build frontend.

**Menu mobile tidak muncul.**
- Gunakan tombol **Menu** di bottom bar. Pada desktop, sidebar tampil otomatis.

---

## 7. Lampiran

### 7.1 Ringkasan status

| Status | Arti |
|---|---|
| Baik | Barang berfungsi normal. |
| Rusak Ringan | Ada kerusakan kecil, masih dapat dipakai. |
| Rusak Berat | Kerusakan berat, perlu perbaikan. |
| Hilang | Barang tidak ditemukan. |
| Pending | Laporan service baru, belum dikerjakan. |
| In Progress | Service sedang dikerjakan. |
| Selesai | Service selesai, kondisi aset diperbarui. |
| Dibatalkan | Laporan service dibatalkan. |
| Aktif | Aset masih dipegang karyawan. |
| Selesai (assignment) | Aset sudah dikembalikan. |
| Barang Masuk (IN) | Stok bertambah. |
| Barang Keluar (OUT) | Stok berkurang. |
| Mutasi Ruangan (TRANSFER) | Barang pindah ruangan. |
| Penyesuaian (ADJUSTMENT) | Stok akhir hasil opname. |

### 7.2 Tipe barang

| Tipe | Ciri | Penyusutan | Stok |
|---|---|---|---|
| Asset | Satu baris per unit fisik | Ya (bila Straight Line) | Selalu 1 |
| Consumable | Barang habis pakai | Tidak | Berdasarkan kuantitas + minimum |

### 7.3 Akun demo bawaan

Semua akun seed memakai password `demo12345`. Hanya akun Admin yang aktif.

| Akun | Email | Status login |
|---|---|---|
| Admin GA / IT | `admin@inventori.test` | ✅ Aktif |
| Dewi Lestari (Admin) | `dewi.it@inventori.test` | ✅ Aktif |
| Siti Rahmawati (Finance historis) | `siti.finance@inventori.test` | ❌ Nonaktif |
| Budi Santoso (Staff historis) | `budi.it@inventori.test` | ❌ Nonaktif |
| Rina Wulandari (Staff historis) | `rina.marketing@inventori.test` | ❌ Nonaktif |
| Andi Pratama (Staff historis) | `andi.ops@inventori.test` | ❌ Nonaktif |

`EmployeeSeeder` juga membuat enam data karyawan dengan nama/email yang sama. Karyawan tidak
memiliki password, role, atau akses login.

### 7.4 Bantuan

Bila masalah tidak terselesaikan:

1. Catat langkah yang dilakukan, pesan error, dan waktu kejadian.
2. Hubungi **Admin GA/IT**.
3. Untuk masalah teknis (server, PDF, Excel, kamera), sertakan tangkapan layar dan alamat halaman.
