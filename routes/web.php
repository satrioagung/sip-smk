<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem SPP Multi-Lembaga
|--------------------------------------------------------------------------
*/

// ============================================================
// HALAMAN ROOT: Redirect ke dashboard atau login
// ============================================================
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();

        if ($user->hasRole('super-admin'))   return redirect()->route('super-admin.dashboard');
        if ($user->hasRole('admin-sekolah')) return redirect()->route('admin.dashboard');
        if ($user->hasRole('bendahara'))     return redirect()->route('bendahara.dashboard');
        if ($user->hasRole('siswa'))         return redirect()->route('siswa.dashboard');
    }

    return redirect()->route('login');
});

// ============================================================
// AUTH ROUTES
// ============================================================
Route::middleware('guest')->group(function () {
    Route::get('login',  [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Reset Password
    Route::get('lupa-password',                [\App\Http\Controllers\Auth\PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('lupa-password',               [\App\Http\Controllers\Auth\PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}',       [\App\Http\Controllers\Auth\NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password',              [\App\Http\Controllers\Auth\NewPasswordController::class, 'store'])->name('password.store');
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
     ->middleware('auth')
     ->name('logout');

// ============================================================
// SUPER ADMIN
// ============================================================
Route::middleware([
    'auth',
    'user.active',
    'role:super-admin',
    'institution',
    'log.activity',
])->prefix('super-admin')->name('super-admin.')->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\SuperAdmin\DashboardController::class, 'index'])
         ->name('dashboard');

    // Manajemen Lembaga
    Route::resource('lembaga', \App\Http\Controllers\SuperAdmin\InstitutionController::class)
         ->names([
             'index'   => 'institutions.index',
             'create'  => 'institutions.create',
             'store'   => 'institutions.store',
             'show'    => 'institutions.show',
             'edit'    => 'institutions.edit',
             'update'  => 'institutions.update',
             'destroy' => 'institutions.destroy',
         ]);

    // Toggle status aktif/nonaktif
    Route::post('lembaga/{lembaga}/toggle-status', [\App\Http\Controllers\SuperAdmin\InstitutionController::class, 'toggleStatus'])
         ->name('institutions.toggle-status');

    // Pulihkan lembaga yang dihapus
    Route::post('lembaga/{id}/pulihkan', [\App\Http\Controllers\SuperAdmin\InstitutionController::class, 'restore'])
         ->name('institutions.restore');

    // Semua Pengguna
    Route::resource('pengguna', \App\Http\Controllers\SuperAdmin\UserController::class)
         ->names([
             'index'   => 'users.index',
             'create'  => 'users.create',
             'store'   => 'users.store',
             'show'    => 'users.show',
             'edit'    => 'users.edit',
             'update'  => 'users.update',
             'destroy' => 'users.destroy',
         ]);

    // Laporan Global
    Route::get('/laporan', [\App\Http\Controllers\SuperAdmin\ReportController::class, 'index'])
         ->name('reports.index');

    // Log Aktivitas Global
    Route::get('/log-aktivitas', [\App\Http\Controllers\SuperAdmin\ActivityLogController::class, 'index'])
         ->name('activity-logs.index');
});

// ============================================================
// ADMIN SEKOLAH
// ============================================================
Route::middleware([
    'auth',
    'user.active',
    'role:admin-sekolah',
    'institution',
    'log.activity',
])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Tahun Ajaran
    Route::resource('tahun-ajaran', \App\Http\Controllers\Admin\SchoolYearController::class)
         ->middleware('permission:tahun-ajaran.lihat')
         ->names([
             'index'   => 'tahun-ajaran.index',
             'create'  => 'tahun-ajaran.create',
             'store'   => 'tahun-ajaran.store',
             'show'    => 'tahun-ajaran.show',
             'edit'    => 'tahun-ajaran.edit',
             'update'  => 'tahun-ajaran.update',
             'destroy' => 'tahun-ajaran.destroy',
         ]);

    // Kelas
    Route::resource('kelas', \App\Http\Controllers\Admin\ClassController::class)
         ->except(['create', 'edit'])  // CRUD via modal, tidak butuh halaman terpisah
         ->names([
             'index'   => 'kelas.index',
             'store'   => 'kelas.store',
             'show'    => 'kelas.show',
             'update'  => 'kelas.update',
             'destroy' => 'kelas.destroy',
         ]);

    // Siswa
    Route::get('siswa/export',            [\App\Http\Controllers\Admin\StudentController::class, 'export'])
         ->middleware('permission:siswa.export')
         ->name('siswa.export');

    Route::get('siswa/download-template', [\App\Http\Controllers\Admin\StudentController::class, 'downloadTemplate'])
         ->name('siswa.download-template');

    Route::post('siswa/import',           [\App\Http\Controllers\Admin\StudentController::class, 'import'])
         ->middleware('permission:siswa.import')
         ->name('siswa.import');

    Route::resource('siswa', \App\Http\Controllers\Admin\StudentController::class)
         ->middleware('permission:siswa.lihat')
         ->names([
             'index'   => 'siswa.index',
             'create'  => 'siswa.create',
             'store'   => 'siswa.store',
             'show'    => 'siswa.show',
             'edit'    => 'siswa.edit',
             'update'  => 'siswa.update',
             'destroy' => 'siswa.destroy',
         ]);

    // Jenis Pembayaran
    Route::resource('jenis-pembayaran', \App\Http\Controllers\Admin\PaymentTypeController::class)
         ->middleware('permission:jenis-bayar.lihat')
         ->names([
             'index'   => 'jenis-bayar.index',
             'create'  => 'jenis-bayar.create',
             'store'   => 'jenis-bayar.store',
             'show'    => 'jenis-bayar.show',
             'edit'    => 'jenis-bayar.edit',
             'update'  => 'jenis-bayar.update',
             'destroy' => 'jenis-bayar.destroy',
         ]);

    // Tagihan
    Route::get('tagihan/generate',         [\App\Http\Controllers\Admin\BillController::class, 'generate'])
         ->middleware('permission:tagihan.generate')
         ->name('tagihan.generate');

    Route::post('tagihan/generate/preview', [\App\Http\Controllers\Admin\BillController::class, 'previewGenerate'])
         ->middleware('permission:tagihan.generate')
         ->name('tagihan.generate.preview');

    Route::post('tagihan/generate/simpan',  [\App\Http\Controllers\Admin\BillController::class, 'storeGenerate'])
         ->middleware('permission:tagihan.generate')
         ->name('tagihan.generate.store');

    Route::get('tagihan/export',            [\App\Http\Controllers\Admin\BillController::class, 'export'])
         ->middleware('permission:tagihan.export')
         ->name('tagihan.export');

    Route::resource('tagihan', \App\Http\Controllers\Admin\BillController::class)
         ->middleware('permission:tagihan.lihat')
         ->only(['index', 'show', 'destroy'])
         ->names([
             'index'   => 'tagihan.index',
             'show'    => 'tagihan.show',
             'destroy' => 'tagihan.destroy',
         ]);

    // Pembayaran — AJAX endpoints (harus sebelum resource)
    Route::get('pembayaran/cari-siswa',        [\App\Http\Controllers\Admin\PaymentController::class, 'searchStudent'])
         ->name('pembayaran.search-student');

    Route::get('pembayaran/tagihan-siswa/{student}', [\App\Http\Controllers\Admin\PaymentController::class, 'getStudentBills'])
         ->name('pembayaran.student-bills');

    Route::get('pembayaran/export',            [\App\Http\Controllers\Admin\PaymentController::class, 'export'])
         ->middleware('permission:pembayaran.export')
         ->name('pembayaran.export');

    // Pembayaran resource
    Route::resource('pembayaran', \App\Http\Controllers\Admin\PaymentController::class)
         ->middleware('permission:pembayaran.lihat')
         ->except(['edit', 'update'])
         ->names([
             'index'   => 'pembayaran.index',
             'create'  => 'pembayaran.create',
             'store'   => 'pembayaran.store',
             'show'    => 'pembayaran.show',
             'destroy' => 'pembayaran.destroy',
         ]);

    Route::get('pembayaran/{id}/kwitansi',          [\App\Http\Controllers\Admin\PaymentController::class, 'kwitansi'])
         ->middleware('permission:pembayaran.cetak-kwitansi')
         ->name('pembayaran.kwitansi');

    Route::get('pembayaran/{id}/download-kwitansi', [\App\Http\Controllers\Admin\PaymentController::class, 'downloadKwitansi'])
         ->name('pembayaran.download-kwitansi');

    // Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        $ctrl = \App\Http\Controllers\Admin\ReportController::class;

        Route::get('/',         [$ctrl, 'index'])->name('index');

        // Harian
        Route::get('/harian',      [$ctrl, 'harian'])->middleware('permission:laporan.harian')->name('harian');
        Route::get('/harian/pdf',  [$ctrl, 'harianPdf'])->middleware('permission:laporan.harian')->name('harian.pdf');

        // Bulanan
        Route::get('/bulanan',         [$ctrl, 'bulanan'])->middleware('permission:laporan.bulanan')->name('bulanan');
        Route::get('/bulanan/pdf',     [$ctrl, 'bulananPdf'])->middleware('permission:laporan.bulanan')->name('bulanan.pdf');
        Route::get('/bulanan/excel',   [$ctrl, 'bulananExcel'])->middleware('permission:laporan.bulanan')->name('bulanan.excel');

        // Tunggakan
        Route::get('/tunggakan',       [$ctrl, 'tunggakan'])->middleware('permission:laporan.tunggakan')->name('tunggakan');
        Route::get('/tunggakan/pdf',   [$ctrl, 'tunggakanPdf'])->middleware('permission:laporan.tunggakan')->name('tunggakan.pdf');
        Route::get('/tunggakan/excel', [$ctrl, 'tunggakanExcel'])->middleware('permission:laporan.tunggakan')->name('tunggakan.excel');

        // Rekap Pemasukan
        Route::get('/rekap',       [$ctrl, 'rekap'])->middleware('permission:laporan.rekap')->name('rekap');
        Route::get('/rekap/pdf',   [$ctrl, 'rekapPdf'])->middleware('permission:laporan.rekap')->name('rekap.pdf');
        Route::get('/rekap/excel', [$ctrl, 'rekapExcel'])->middleware('permission:laporan.rekap')->name('rekap.excel');
    });

    // Pengguna
    Route::resource('pengguna', \App\Http\Controllers\Admin\UserController::class)
         ->middleware('permission:pengguna.lihat')
         ->names([
             'index'   => 'pengguna.index',
             'create'  => 'pengguna.create',
             'store'   => 'pengguna.store',
             'show'    => 'pengguna.show',
             'edit'    => 'pengguna.edit',
             'update'  => 'pengguna.update',
             'destroy' => 'pengguna.destroy',
         ]);

    // Template Kwitansi
    Route::resource('template-kwitansi', \App\Http\Controllers\Admin\ReceiptTemplateController::class)
         ->middleware('permission:template.lihat')
         ->names([
             'index'   => 'template.index',
             'create'  => 'template.create',
             'store'   => 'template.store',
             'show'    => 'template.show',
             'edit'    => 'template.edit',
             'update'  => 'template.update',
             'destroy' => 'template.destroy',
         ]);

    // Log Aktivitas
    Route::get('/log-aktivitas', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])
         ->middleware('permission:log.lihat')
         ->name('log.index');
});

// ============================================================
// BENDAHARA
// (Akses ke route admin tertentu menggunakan middleware tambahan)
// ============================================================
Route::middleware([
    'auth',
    'user.active',
    'role:bendahara',
    'institution',
    'log.activity',
])->prefix('bendahara')->name('bendahara.')->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\Bendahara\DashboardController::class, 'index'])
         ->name('dashboard');

    // Bendahara redirect ke route admin untuk pembayaran dan tagihan
    // (menggunakan nama route yang sama agar sidebar berfungsi)
});

// ============================================================
// PORTAL SISWA
// ============================================================
Route::middleware([
    'auth',
    'user.active',
    'role:siswa',
])->prefix('siswa')->name('siswa.')->group(function () {

    $ctrl = \App\Http\Controllers\Student\StudentPortalController::class;

    Route::get('/dashboard',  [$ctrl, 'dashboard'])->name('dashboard');
    Route::get('/tagihan',    [$ctrl, 'tagihan'])->name('tagihan');
    Route::get('/pembayaran', [$ctrl, 'pembayaran'])->name('pembayaran');
    Route::get('/profil',     [$ctrl, 'profil'])->name('profil');
});

// ============================================================
// HALAMAN ERROR
// ============================================================
Route::get('/403', function () {
    return view('errors.403');
})->name('error.403');

// ============================================================
// PUBLIK: Verifikasi Kwitansi (tanpa login)
// ============================================================
Route::get('/verifikasi-kwitansi/{paymentNumber}', function (string $paymentNumber) {
    $payment = \App\Models\Payment::where('payment_number', $paymentNumber)
                                   ->with(['bill.paymentType', 'student.class', 'institution', 'processor'])
                                   ->firstOrFail();

    return view('public.receipt-verify', compact('payment'));
})->name('receipt.verify');
