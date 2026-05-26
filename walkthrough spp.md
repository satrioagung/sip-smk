# ✅ Sistem SPP Multi-Lembaga — SELESAI (Modul 1–9)

> **Stack:** Laravel 12 · PostgreSQL · Tailwind CSS · Alpine.js · Spatie Permission · DomPDF · Maatwebsite Excel

---

## 🏁 Modul 9 — Activity Log, Audit Trail & Production Polish

### 📁 Services (1 baru)
| File | Fitur |
|------|-------|
| [ActivityLogService](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Services/ActivityLogService.php) | `log()`, `logUpdate()`, `logPayment()`, `logGenerateBill()`, `write()` static shortcut, auto-resolve module dari class name |

### 📁 Observers (2 baru)
| File | Fitur |
|------|-------|
| [StudentObserver](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Observers/StudentObserver.php) | Auto-log `created/updated/deleted/restored`, skip jika hanya `updated_at` berubah |
| [PaymentObserver](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Observers/PaymentObserver.php) | Log detail transaksi saat `created`, log hapus dengan nomor kwitansi |

### 📁 Form Requests (5 baru)
| File | Validasi Utama |
|------|---------------|
| [StoreStudentRequest](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Requests/Admin/StoreStudentRequest.php) | NIS unik per-lembaga (bukan global), HP format +62/0, NISN 10 digit |
| [UpdateStudentRequest](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Requests/Admin/UpdateStudentRequest.php) | `Rule::unique()->ignore()` ID saat ini, exit_date ≥ entry_date |
| [StorePaymentRequest](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Requests/Admin/StorePaymentRequest.php) | Nomor referensi wajib untuk transfer/QRIS (closure rule), Rupiah auto-clean |
| [StoreBillRequest](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Requests/Admin/StoreBillRequest.php) | due_date ≥ hari ini, Rupiah auto-clean dari format `Rp 1.500.000` |
| [StoreInstitutionRequest](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Requests/SuperAdmin/StoreInstitutionRequest.php) | Kode alpha_num unik, HEX color regex, logo max 2MB |

### 📁 Views (1 baru)
| View | Fitur |
|------|-------|
| [activity-logs/index](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/activity-logs/index.blade.php) | Filter search+aksi+user+tanggal, badge aksi berwarna (10 warna), icon sukses/gagal, old/new values expandable |

### 📁 Database
| File | Isi |
|------|-----|
| [add_performance_indexes](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_10_000001_add_performance_indexes.php) | 13 composite index: `institution_id+status`, `institution_id+period`, `student_id+status`, `institution_id+due_date` dll |

### 📁 Factories (4 baru)
| File | Isi |
|------|-----|
| [InstitutionFactory](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/factories/InstitutionFactory.php) | 5 jenjang berbeda (SD/SMP/SMA/SMK/MI), data realistis |
| [StudentFactory](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/factories/StudentFactory.php) | Nama Indonesia (gender-aware), NIS format YYYY+seq |
| [PaymentTypeFactory](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/factories/PaymentTypeFactory.php) | 7 template: SPP, Pangkal, Ujian, Seragam, OSIS, Ekskul, Komite |
| [BillFactory](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/factories/BillFactory.php) | States: `lunas()`, `belumBayar()`, `terlambat()` |

### 📁 Seeders (2 baru/diperbarui)
| File | Isi |
|------|-----|
| [DummyDataSeeder](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/seeders/DummyDataSeeder.php) | 3 lembaga · 5 kelas · 50 siswa · 5 jenis bayar · tagihan 3 bulan · 70% lunas |
| [DatabaseSeeder](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/seeders/DatabaseSeeder.php) | Urutan benar, tanya konfirmasi sebelum seed demo |

### 📁 Production Config (3 baru)
| File | Isi |
|------|-----|
| [.env.example](file:///Users/user/My%20Dokumen/project/lembaga%20app/.env.example) | Production-ready: Redis session/cache/queue, S3 template, SMTP, semua opsi |
| [supervisor-spp.conf](file:///Users/user/My%20Dokumen/project/lembaga%20app/supervisor-spp.conf) | 2 queue workers + 1 scheduler, auto-restart, log rotation |
| [deploy.sh](file:///Users/user/My%20Dokumen/project/lembaga%20app/deploy.sh) | Maintenance mode → composer → migrate → storage:link → cache → restart queue |

### ⚡ Fitur Khusus Modul 9
- **Observer otomatis** — `Student::observe()` + `Payment::observe()` di `AppServiceProvider`
- **Observer dinonaktifkan saat seeding** — `Student::unsetEventDispatcher()` di DummyDataSeeder
- **Rupiah auto-clean** — `prepareForValidation()` bersihkan format `Rp 1.500.000` → `1500000`
- **NIS unik per-lembaga** — validasi gunakan raw WHERE `institution_id = X`
- **13 DB index** — composite index untuk query yang paling sering dieksekusi
- **70% lunas** — distribusi pembayaran realistis di data demo

---

# 📋 Ringkasan Seluruh Modul (1–9)

---


## Modul 2 — Auth & Role Permission

### 📁 Middleware Baru
| File | Deskripsi |
|------|-----------|
| [CheckRole](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Middleware/CheckRole.php) | Cek role Spatie, support pipe `role:admin\|bendahara`, SA bypass |
| [InstitutionMiddleware](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Middleware/InstitutionMiddleware.php) | Set lembaga aktif ke session, Super Admin bisa switch lembaga |
| [bootstrap/app.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/bootstrap/app.php) | Daftarkan semua alias middleware: `role`, `user.active`, `institution`, `log.activity` |

### 📁 Auth Controllers & Requests
| File | Deskripsi |
|------|-----------|
| [AuthenticatedSessionController](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Controllers/Auth/AuthenticatedSessionController.php) | Login + redirect per role + logout dengan konfirmasi |
| [LoginRequest](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Requests/Auth/LoginRequest.php) | Validasi login email ATAU username, rate limiting 5x/menit |

### 📁 Bahasa Indonesia
| File | Deskripsi |
|------|-----------|
| [lang/id/auth.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/lang/id/auth.php) | Pesan autentikasi Indonesia |
| [lang/id/passwords.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/lang/id/passwords.php) | Pesan reset password Indonesia |
| [lang/id/validation.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/lang/id/validation.php) | 60+ aturan validasi + label atribut dalam Bahasa Indonesia |

### 📁 Views Auth (Glassmorphism)
| File | Deskripsi |
|------|-----------|
| [auth/login.blade.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/auth/login.blade.php) | Login premium: dark gradient + glass card + toggle password + loading state |
| [auth/forgot-password.blade.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/auth/forgot-password.blade.php) | Form lupa password |
| [auth/reset-password.blade.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/auth/reset-password.blade.php) | Form reset password dengan dual toggle |

### 📁 Layout Blade
| File | Deskripsi |
|------|-----------|
| [layouts/app.blade.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/layouts/app.blade.php) | Layout utama: sidebar + topbar + institution switcher + modal logout konfirmasi |
| [layouts/sidebar.blade.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/layouts/sidebar.blade.php) | Sidebar dinamis per role, collapse mode + tooltips + footer lembaga |

### 📁 Komponen Blade
| Komponen | Deskripsi |
|----------|-----------|
| [components/alert.blade.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/components/alert.blade.php) | Alert 4 tipe (success/error/warning/info) + auto-dismiss |
| [components/modal.blade.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/components/modal.blade.php) | Modal event-driven Alpine.js, 4 ukuran, footer kustom |
| [components/pagination.blade.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/components/pagination.blade.php) | Pagination Indonesia dengan first/prev/page/next/last |

### 📁 Dashboard Per Role
| View | Controller | Role |
|------|------------|------|
| [super-admin/dashboard](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/super-admin/dashboard.blade.php) | [SuperAdmin/DashboardController](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Controllers/SuperAdmin/DashboardController.php) | Super Admin |
| [admin/dashboard](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/dashboard.blade.php) | [Admin/DashboardController](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Controllers/Admin/DashboardController.php) | Admin Sekolah |
| [bendahara/dashboard](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/bendahara/dashboard.blade.php) | [Bendahara/DashboardController](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Controllers/Bendahara/DashboardController.php) | Bendahara |
| [siswa/dashboard](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/siswa/dashboard.blade.php) | [Student/StudentDashboardController](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Controllers/Student/StudentDashboardController.php) | Siswa |

### 📁 Routes Lengkap
| Prefix | Middleware | Role |
|--------|------------|------|
| `/super-admin/*` | `auth, user.active, role:super-admin, institution, log.activity` | Super Admin |
| `/admin/*` | `auth, user.active, role:admin-sekolah, institution, log.activity` | Admin Sekolah |
| `/bendahara/*` | `auth, user.active, role:bendahara, institution, log.activity` | Bendahara |
| `/siswa/*` | `auth, user.active, role:siswa` | Siswa/Orang Tua |

---

## Modul 1 — Setup & Fondasi

## Struktur File yang Dibuat

### 📁 Konfigurasi
| File | Deskripsi |
|------|-----------|
| [.env.example](file:///Users/user/My%20Dokumen/project/lembaga%20app/.env.example) | Template environment dengan konfigurasi PostgreSQL |
| [composer.json](file:///Users/user/My%20Dokumen/project/lembaga%20app/composer.json) | Dependencies: Breeze, Spatie, DomPDF, Excel, QrCode |
| [config/app.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/config/app.php) | Locale `id`, Timezone `Asia/Jakarta`, alias PDF/Excel/QrCode |

---

### 📁 Migration (urutan benar)
| File | Tabel | Catatan |
|------|-------|---------|
| [000001_create_institutions_table](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_01_000001_create_institutions_table.php) | `institutions` | Tabel induk, tanpa `institution_id` |
| [000002_create_users_table](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_01_000002_create_users_table.php) | `users`, `sessions`, `password_reset_tokens` | Tambah `institution_id`, `username`, `is_active` |
| [000003_create_school_years_table](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_01_000003_create_school_years_table.php) | `school_years` | Unique per lembaga |
| [000004_create_classes_table](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_01_000004_create_classes_table.php) | `classes` | Kelas per tahun ajaran |
| [000005_create_students_table](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_01_000005_create_students_table.php) | `students` | NIS unik per lembaga |
| [000006_create_payment_types_table](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_01_000006_create_payment_types_table.php) | `payment_types` | Jenis SPP, kode unik per lembaga |
| [000007_create_bills_table](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_01_000007_create_bills_table.php) | `bills` | Tagihan siswa dengan status |
| [000008_create_payments_table](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_01_000008_create_payments_table.php) | `payments` | Transaksi + verifikasi |
| [000009_create_receipt_templates_table](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_01_000009_create_receipt_templates_table.php) | `receipt_templates` | Template kwitansi kustom |
| [000010_create_activity_logs_table](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/migrations/2025_01_01_000010_create_activity_logs_table.php) | `activity_logs` | Audit trail immutable |

> Semua tabel punya `softDeletes` + `timestamps` + `institution_id` (kecuali `institutions` dan `activity_logs`)

---

### 📁 Model
| Model | Deskripsi |
|-------|-----------|
| [Institution](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Models/Institution.php) | Tabel induk multi-tenant |
| [User](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Models/User.php) | HasRoles (Spatie), method `isSuperAdmin()`, dll |
| [SchoolYear](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Models/SchoolYear.php) | Tahun ajaran per lembaga |
| [SchoolClass](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Models/SchoolClass.php) | Kelas (`$table = 'classes'`, hindari keyword PHP) |
| [Student](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Models/Student.php) | Data siswa + `getTotalUnpaidAttribute` |
| [PaymentType](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Models/PaymentType.php) | Jenis pembayaran + format Rupiah |
| [Bill](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Models/Bill.php) | Tagihan + konstanta status + `getRemainingAmountAttribute` |
| [Payment](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Models/Payment.php) | Transaksi + alur verifikasi |
| [ReceiptTemplate](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Models/ReceiptTemplate.php) | Template kwitansi kustom |
| [ActivityLog](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Models/ActivityLog.php) | Log audit + helper static `ActivityLog::catat()` |

---

### 📁 Seeder
| File | Deskripsi |
|------|-----------|
| [RolePermissionSeeder](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/seeders/RolePermissionSeeder.php) | 4 role + **49 permission** dalam Bahasa Indonesia |
| [InstitutionSeeder](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/seeders/InstitutionSeeder.php) | SDN 1 Cendekia, SMPN 2 Harapan, SMK Harapan Nusantara + tahun ajaran + template kwitansi |
| [UserSeeder](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/seeders/UserSeeder.php) | 1 Super Admin + 2 user (admin+bendahara) per lembaga = **7 user** |
| [DatabaseSeeder](file:///Users/user/My%20Dokumen/project/lembaga%20app/database/seeders/DatabaseSeeder.php) | Orkestrasi urutan seeder yang benar |

---

### 📁 Middleware
| File | Deskripsi |
|------|-----------|
| [ResolveInstitution](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Middleware/ResolveInstitution.php) | Isolasi data per lembaga, Super Admin bisa switch lembaga |
| [CheckUserActive](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Middleware/CheckUserActive.php) | Auto-logout jika akun dinonaktifkan admin |
| [LogActivity](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Middleware/LogActivity.php) | Auto-catat semua aksi POST/PUT/PATCH/DELETE |

---

### 📁 Service & Repository
| File | Deskripsi |
|------|-----------|
| [PaymentService](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Services/PaymentService.php) | Logika bisnis: catat bayar, generate tagihan massal, nomor dokumen otomatis |
| [BaseRepository](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Repositories/BaseRepository.php) | Abstract CRUD repository untuk semua modul |

---

### 📁 Helper Global
| Fungsi | Contoh |
|--------|--------|
| `rupiah(1500000)` | `Rp 1.500.000` |
| `tanggal_indo('2025-01-24')` | `24 Januari 2025` |
| `tanggal_indo('2025-01-24', true)` | `Jumat, 24 Januari 2025` |
| `nama_bulan(1)` | `Januari` |
| `format_periode(1, 2025)` | `Januari 2025` |
| `current_institution()` | Instance `Institution` aktif |
| `current_institution_id()` | ID lembaga aktif |

---

## Langkah Instalasi

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate
# Edit .env: isi DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 3. Publish package config
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"

# 4. Install Breeze (pilih Blade)
php artisan breeze:install blade

# 5. Migrate & seed
php artisan migrate:fresh --seed

# 6. Storage link
php artisan storage:link

# 7. Jalankan
npm run dev
php artisan serve
```

## Akun Default

| Username | Password | Peran |
|----------|----------|-------|
| `superadmin` | `SuperAdmin@123` | Super Admin |
| `admin.sdn001` | `Admin@123` | Admin SDN 1 |
| `bendahara.sdn001` | `Bendahara@123` | Bendahara SDN 1 |
| `admin.smpn002` | `Admin@123` | Admin SMPN 2 |
| `admin.smkhn` | `Admin@123` | Admin SMK |

> ⚠️ Ganti semua password sebelum deploy ke produksi!

---

## Modul 6 — Input Pembayaran & Struk Dinamis

### 📁 Controllers (2)
| File | Fitur |
|------|-------|
| [PaymentController](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Controllers/Admin/PaymentController.php) | `index`, `create`, `store` (upload bukti), `kwitansi`, `downloadKwitansi` PDF, `destroy`, `export` + AJAX `searchStudent` & `getStudentBills` |
| [ReceiptTemplateController](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Controllers/Admin/ReceiptTemplateController.php) | CRUD template kwitansi per lembaga, auto-unset default lama |

### 📁 Services (1 baru)
| File | Metode Utama |
|------|-------------|
| [ReceiptService](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Services/ReceiptService.php) | `generatePDF(format: a4/thermal-80/thermal-58)`, `savePDF`, `renderPlaceholders`, `getTemplate`, `buildViewData` |

### 📁 Exports (1 baru)
| File | Fitur |
|------|-------|
| [PaymentExport](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Exports/PaymentExport.php) | Export Excel dengan filter rentang tanggal & metode, header hijau |

### 📁 Views (8)
| View | Fitur Utama |
|------|-------------|
| [payments/index](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/payments/index.blade.php) | Stat cards hari ini (total, tunai, transfer), filter tanggal + metode, badge warna per metode |
| [payments/create](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/payments/create.blade.php) | **Autocomplete siswa** (AJAX debounce 300ms), daftar tagihan aktif otomatis, hitung kembalian real-time, preview struk mini, upload bukti |
| [payments/kwitansi](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/payments/kwitansi.blade.php) | Preview A4 mockup + pilih format download (A4/Thermal-80/Thermal-58), progress bar sisa tagihan, aksi lanjutan |
| [receipts/a4](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/receipts/a4.blade.php) | **PDF DomPDF A4** — logo sekolah, info siswa 2-kolom, tabel transaksi, QR Code verifikasi, TTD kasir, watermark LUNAS |
| [receipts/thermal](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/receipts/thermal.blade.php) | **PDF DomPDF Thermal** (80mm/58mm) — monospace, compact, QR code kecil |
| [receipt-templates/index](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/receipt-templates/index.blade.php) | Card grid dengan color strip preview, mini receipt mockup, daftar placeholder |
| [receipt-templates/form](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/receipt-templates/form.blade.php) | Editor template dengan **preview live Alpine.js** reaktif (warna + paper size) |
| [public/receipt-verify](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/public/receipt-verify.blade.php) | Halaman verifikasi publik (QR scan) tanpa login |

### ⚡ Fitur Khusus Modul 6
- **Autocomplete real-time**: Input nama/NIS siswa dengan debounce 300ms + keyboard navigation  
- **Load tagihan otomatis**: Setelah pilih siswa, tagihan aktif langsung dimuat via AJAX  
- **Kembalian otomatis**: Kalkulasi `amount_paid - remaining` ditampilkan saat input nominal  
- **Multi-format kwitansi**: Satu endpoint, pilih format A4/Thermal-80/Thermal-58 saat download  
- **QR Code verifikasi**: URL `/verifikasi-kwitansi/{number}` publik, bisa discan siapapun  
- **Placeholder engine**: `{{school_name}}`, `{{student_name}}`, dll dirender saat generate PDF  
- **Watermark LUNAS**: Opsional, overlay transparan di PDF untuk tagihan yang sudah lunas

### 📍 Routes Baru
| Method | Route | Nama | Keterangan |
|--------|-------|------|-----------|
| GET | `/admin/pembayaran/cari-siswa?q=...` | `pembayaran.search-student` | AJAX autocomplete siswa |
| GET | `/admin/pembayaran/tagihan-siswa/{id}` | `pembayaran.student-bills` | AJAX daftar tagihan siswa |
| GET | `/admin/pembayaran/{id}/kwitansi` | `pembayaran.kwitansi` | Preview kwitansi |
| GET | `/admin/pembayaran/{id}/download-kwitansi?format=a4` | `pembayaran.download-kwitansi` | Download PDF |
| GET | `/verifikasi-kwitansi/{number}` | `receipt.verify` | **Publik** — verifikasi via QR |
| Resource | `/admin/template-kwitansi` | `template.*` | CRUD template kwitansi |

---

## Modul 7 — Laporan & Export Data

### 📁 Service (1 baru)
| File | Metode |
|------|--------|
| [ReportService](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Services/ReportService.php) | `getDailySummary`, `getMonthlySummary`, `getReceivables`, `getReceivablesByClass`, `getIncomeSummary`, `getMonthlyChartData`, `getBillStatusChartData` |

### 📁 Controller (1 diperbarui)
| File | Method |
|------|--------|
| [ReportController](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Controllers/Admin/ReportController.php) | `index` (dashboard), `harian/pdf`, `bulanan/pdf/excel`, `tunggakan/pdf/excel`, `rekap/pdf/excel` |

### 📁 Export Classes (2 diperbarui)
| File | Fitur |
|------|-------|
| [PaymentsExport](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Exports/PaymentsExport.php) | Filter: kelas, jenis, metode, tanggal; header emerald; zebra stripe; freeze header; baris total |
| [BillsExport](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Exports/BillsExport.php) | Filter: kelas, jenis, bulan, tahun, status; header merah; highlight baris terlambat; total tunggakan |

### 📁 Views Blade (5)
| View | Fitur |
|------|-------|
| [reports/index](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/reports/index.blade.php) | **Bar chart** pemasukan 12 bulan + **Doughnut chart** status tagihan (Chart.js CDN), ringkasan bulan ini, tabel per-bulan dengan progress bar, navigasi ke semua sub-laporan |
| [reports/harian](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/reports/harian.blade.php) | Navigasi hari (prev/date-picker/next), 4 stat cards per metode, tabel transaksi dengan total |
| [reports/bulanan](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/reports/bulanan.blade.php) | Selector bulan+tahun, bar chart harian, tabel paginasi + export PDF/Excel |
| [reports/tunggakan](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/reports/tunggakan.blade.php) | Alert total tunggakan merah, 5-kolom filter, **ringkasan per kelas** dengan progress bar, tabel detail highlight baris terlambat, tombol **Bayar Langsung** |
| [reports/rekap](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/reports/rekap.blade.php) | Date range picker, filter metode, 4 stat cards, **breakdown per jenis** (bar horizontal), tabel paginasi + loading state Alpine.js saat download |

### 📁 PDF Templates (4 + 1 shared)
| File | Keterangan |
|------|-----------|
| [pdf/_kop.blade.php](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/reports/pdf/_kop.blade.php) | **Shared** — kop surat otomatis: logo + nama lembaga + alamat + judul dokumen + footer halaman |
| [pdf/harian](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/reports/pdf/harian.blade.php) | Portrait A4, summary 4-box, tabel, TTD kasir |
| [pdf/bulanan](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/reports/pdf/bulanan.blade.php) | Landscape A4, tabel lengkap, TTD ganda |
| [pdf/tunggakan](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/reports/pdf/tunggakan.blade.php) | Landscape A4, highlight baris terlambat merah muda, total tunggakan |
| [pdf/rekap](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/reports/pdf/rekap.blade.php) | Landscape A4, breakdown per jenis + %, max 200 rows + note Excel |

### 📍 Routes Baru
| Route | Nama | Keterangan |
|-------|------|-----------|
| `GET /admin/laporan` | `laporan.index` | Dashboard grafik laporan |
| `GET /admin/laporan/harian` | `laporan.harian` | Laporan harian |
| `GET /admin/laporan/harian/pdf` | `laporan.harian.pdf` | PDF harian |
| `GET /admin/laporan/bulanan` | `laporan.bulanan` | Laporan bulanan |
| `GET /admin/laporan/bulanan/pdf` | `laporan.bulanan.pdf` | PDF bulanan |
| `GET /admin/laporan/bulanan/excel` | `laporan.bulanan.excel` | Excel bulanan |
| `GET /admin/laporan/tunggakan` | `laporan.tunggakan` | Laporan tunggakan |
| `GET /admin/laporan/tunggakan/pdf` | `laporan.tunggakan.pdf` | PDF tunggakan |
| `GET /admin/laporan/tunggakan/excel` | `laporan.tunggakan.excel` | Excel tunggakan |
| `GET /admin/laporan/rekap` | `laporan.rekap` | Rekap pemasukan |
| `GET /admin/laporan/rekap/pdf` | `laporan.rekap.pdf` | PDF rekap |
| `GET /admin/laporan/rekap/excel` | `laporan.rekap.excel` | Excel rekap |

### ⚡ Fitur Khusus Modul 7
- **Chart.js via CDN** — tidak perlu npm, langsung muat dari jsDelivr
- **Shared kop surat** — semua PDF pakai `_kop.blade.php` dengan data lembaga aktif
- **Filter tunggakan komprehensif** — kelas + jenis + bulan + tahun + status sekaligus
- **Ringkasan per kelas** — aggregasi tunggakan per kelas dengan progress bar % lunas
- **Excel styling lengkap** — zebra stripe, freeze header, highlight baris kritis, baris total auto-SUM
- `tanggal_singkat()` helper baru ditambahkan ke helpers.php

---

## Modul 8 — Dashboard & Portal Siswa

### 📁 Controllers (2 diperbarui/baru)
| File | Fitur |
|------|-------|
| [DashboardController](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Controllers/Admin/DashboardController.php) | 4 stat cards + total tunggakan nominal, chart 6 bulan, top 5 tunggakan terbesar (aggregasi SQL) |
| [StudentPortalController](file:///Users/user/My%20Dokumen/project/lembaga%20app/app/Http/Controllers/Student/StudentPortalController.php) | `dashboard`, `tagihan`, `pembayaran`, `profil` |

### 📁 Views Admin (1 diperbarui)
| View | Fitur |
|------|-------|
| [admin/dashboard](file:///Users/user/My%20Dokumen/project/lembaga%20app/resources/views/admin/dashboard.blade.php) | 4 stat cards border-l dengan hover effect, **bar chart 6 bulan** (bulan ini hijau, lainnya biru), **doughnut status tagihan**, tabel pembayaran terbaru dengan avatar inisial, **top 5 tunggakan terbesar** dengan rank badge merah/oranye/kuning |

### 📁 Views Portal Siswa (4)
| View | Fitur |
|------|-------|
| [siswa/dashboard](file:///Users/user/My%20Dokumen/project/lembaga app/resources/views/siswa/dashboard.blade.php) | **Hero card gradient biru**, 3 stat cards, tagihan aktif dengan border merah untuk terlambat, 3 riwayat terakhir + link struk |
| [siswa/tagihan](file:///Users/user/My%20Dokumen/project/lembaga app/resources/views/siswa/tagihan.blade.php) | Filter tab status (5 pilihan), progress bar % lunas per tagihan, sisa tunggakan, highlight border merah untuk overdue |
| [siswa/pembayaran](file:///Users/user/My%20Dokumen/project/lembaga app/resources/views/siswa/pembayaran.blade.php) | Filter rentang tanggal, icon metode bayar berbeda, tombol **Preview Struk** + **Download PDF** |
| [siswa/profil](file:///Users/user/My%20Dokumen/project/lembaga app/resources/views/siswa/profil.blade.php) | Data siswa 2-kolom (read-only), info akun, kontak orang tua + **link WhatsApp**, info lembaga |

### 📁 Komponen UI Baru (2)
| Komponen | Fitur |
|----------|-------|
| [components/toast](file:///Users/user/My%20Dokumen/project/lembaga app/resources/views/components/toast.blade.php) | Alpine.js, auto-dismiss 4 detik, 4 tipe (success/error/warning/info), session flash → toast otomatis, event `window.toast` |
| [components/modal-delete](file:///Users/user/My%20Dokumen/project/lembaga app/resources/views/components/modal-delete.blade.php) | Universal delete modal, event `confirm-delete`, loading state saat submit, soft delete note |

### 📍 Routes Baru/Diperbarui
| Route | Nama | Keterangan |
|-------|------|-----------|
| `GET /siswa/dashboard` | `siswa.dashboard` | Diperbarui → StudentPortalController |
| `GET /siswa/tagihan` | `siswa.tagihan` | Diperbarui → StudentPortalController |
| `GET /siswa/pembayaran` | `siswa.pembayaran` | Diperbarui → StudentPortalController |
| `GET /siswa/profil` | `siswa.profil` | **Baru** — halaman profil siswa |

### ⚡ Fitur Khusus Modul 8
- **Toast global** — `<x-toast/>` di layout, otomatis tangkap session `success/error/warning/info`
- **Delete modal universal** — satu komponen dipakai di semua halaman via event dispatch Alpine.js
- **Top 5 tunggakan** di dashboard admin: query SQL aggregasi JOIN 3 tabel
- **Hero card siswa** — gradient biru dengan nama, NIS, kelas, dan badge status aktif
- **Sidebar diperbarui** — tambah menu `Ringkasan Laporan` + `Profil Saya` (siswa)
- **Rank badge tunggakan** — merah (1), oranye (2), kuning (3) untuk ranking visual
