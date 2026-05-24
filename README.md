# Sistem SPP Multi-Lembaga

Sistem Pencatatan SPP dan Administrasi Sekolah Berbasis Multi-Lembaga (Multi-Tenant).

## Stack Teknologi

- **Framework**: Laravel 12
- **Database**: PostgreSQL
- **Frontend**: Tailwind CSS + Alpine.js + Blade
- **Auth**: Laravel Breeze
- **ACL**: Spatie Laravel Permission
- **PDF**: barryvdh/laravel-dompdf
- **Excel**: maatwebsite/excel
- **QR Code**: simplesoftwareio/simple-qrcode

## Persyaratan Sistem

- PHP >= 8.2
- PostgreSQL >= 14
- Composer >= 2.x
- Node.js >= 18.x (untuk Vite/asset)

## Instalasi

### 1. Clone & Install Dependencies

```bash
# Install Composer dependencies
composer install

# Install NPM dependencies
npm install
```

### 2. Konfigurasi Environment

```bash
# Salin file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit file `.env` sesuai konfigurasi PostgreSQL Anda:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=spp_sekolah
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

### 3. Buat Database PostgreSQL

```sql
CREATE DATABASE spp_sekolah;
```

### 4. Install Package Tambahan

```bash
# Install Spatie Permission (publikasikan config & migration)
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# Install DomPDF
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"

# Install Laravel Breeze (pilih Blade + Alpine.js)
php artisan breeze:install blade
```

### 5. Jalankan Migration & Seeder

```bash
# Jalankan semua migration
php artisan migrate

# Isi data awal
php artisan db:seed

# Atau sekaligus (fresh migration + seed)
php artisan migrate:fresh --seed
```

### 6. Konfigurasi Storage

```bash
# Buat symbolic link storage
php artisan storage:link
```

### 7. Jalankan Aplikasi

```bash
# Development (dengan Vite)
npm run dev

# Di terminal lain
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

---

## Akun Default

> ⚠️ **PENTING**: Ganti semua password default setelah login pertama!

| Peran            | Username           | Password        | Lembaga              |
|------------------|--------------------|-----------------|----------------------|
| Super Admin      | `superadmin`       | `SuperAdmin@123`| Semua Lembaga        |
| Admin Sekolah    | `admin.sdn001`     | `Admin@123`     | SDN 1 Cendekia       |
| Bendahara        | `bendahara.sdn001` | `Bendahara@123` | SDN 1 Cendekia       |
| Admin Sekolah    | `admin.smpn002`    | `Admin@123`     | SMPN 2 Harapan       |
| Bendahara        | `bendahara.smpn002`| `Bendahara@123` | SMPN 2 Harapan       |
| Admin Sekolah    | `admin.smkhn`      | `Admin@123`     | SMK Harapan Nusantara|
| Bendahara        | `bendahara.smkhn`  | `Bendahara@123` | SMK Harapan Nusantara|

---

## Struktur Role & Permission

### Role

| Role             | Deskripsi                                           |
|------------------|-----------------------------------------------------|
| `super-admin`    | Akses penuh ke semua lembaga dan fitur sistem       |
| `admin-sekolah`  | Mengelola semua data di lembaganya sendiri          |
| `bendahara`      | Fokus pada pencatatan dan laporan pembayaran        |
| `siswa`          | Hanya akses portal siswa (tagihan & riwayat bayar)  |

### Permission Utama

| Modul        | Permission                                           |
|--------------|------------------------------------------------------|
| Lembaga      | `lembaga.{lihat,tambah,ubah,hapus}`                 |
| Pengguna     | `pengguna.{lihat,tambah,ubah,hapus,reset-password}` |
| Siswa        | `siswa.{lihat,tambah,ubah,hapus,import,export}`     |
| Tagihan      | `tagihan.{lihat,tambah,ubah,hapus,generate,export}` |
| Pembayaran   | `pembayaran.{lihat,catat,hapus,verifikasi,cetak-kwitansi,export}` |
| Laporan      | `laporan.{harian,bulanan,tunggakan,rekap,export}`   |
| Portal Siswa | `portal.{tagihan,pembayaran,kwitansi}`              |

---

## Arsitektur Multi-Tenant

Sistem menggunakan strategi **Shared Database, Shared Schema** dengan kolom `institution_id` di setiap tabel sebagai pemisah data antar lembaga.

```
institutions (tabel induk)
    ├── users           (institution_id)
    ├── school_years    (institution_id)
    ├── classes         (institution_id)
    ├── students        (institution_id)
    ├── payment_types   (institution_id)
    ├── bills           (institution_id)
    ├── payments        (institution_id)
    ├── receipt_templates (institution_id)
    └── activity_logs   (institution_id)
```

### Middleware Multi-Tenant

- `ResolveInstitution` — Memastikan setiap request menggunakan konteks lembaga yang benar
- `CheckUserActive` — Memvalidasi status aktif pengguna di setiap request
- `LogActivity` — Mencatat semua aksi write ke `activity_logs`

---

## Format Indonesia

- **Mata Uang**: Helper `rupiah(1500000)` → `Rp 1.500.000`
- **Tanggal**: Helper `tanggal_indo('2025-01-24')` → `24 Januari 2025`
- **Dengan Hari**: `tanggal_indo('2025-01-24', true)` → `Jumat, 24 Januari 2025`
- **Periode**: `format_periode(1, 2025)` → `Januari 2025`
- **Locale**: `id` (Bahasa Indonesia)
- **Timezone**: `Asia/Jakarta` (WIB)

---

## Nomor Dokumen Otomatis

| Dokumen  | Format                           | Contoh                   |
|----------|----------------------------------|--------------------------|
| Tagihan  | `TAG-{KODE}-{YYYYMM}-{XXXX}`   | `TAG-SDN001-202501-0001` |
| Kwitansi | `KWT-{KODE}-{YYYYMMDD}-{XXXX}` | `KWT-SDN001-20250124-0001` |

---

## Perintah Artisan Berguna

```bash
# Jalankan seeder role & permission saja
php artisan db:seed --class=RolePermissionSeeder

# Jalankan seeder lembaga saja
php artisan db:seed --class=InstitutionSeeder

# Bersihkan cache permission Spatie
php artisan permission:cache-reset

# Optimisasi untuk produksi
php artisan optimize
php artisan view:cache
```

---

## Lisensi

Dikembangkan untuk keperluan internal. Hak cipta dilindungi.
