<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem SPP Multi-Lembaga
|--------------------------------------------------------------------------
|
| Semua route web terdaftar di sini. Route dikelompokkan berdasarkan
| peran pengguna dengan middleware yang sesuai.
|
*/

// ============================================================
// HALAMAN PUBLIK
// ============================================================
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

// ============================================================
// AUTENTIKASI (Laravel Breeze)
// ============================================================
require __DIR__ . '/auth.php';

// ============================================================
// AREA ADMIN (Memerlukan Login + Lembaga Aktif)
// ============================================================
Route::middleware([
    'auth',
    'verified',
    \App\Http\Middleware\CheckUserActive::class,
    \App\Http\Middleware\ResolveInstitution::class,
    \App\Http\Middleware\LogActivity::class,
])->prefix('admin')->name('admin.')->group(function () {

    // --- Dashboard ---
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');

    // --- Manajemen Siswa ---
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

    // --- Manajemen Tagihan ---
    Route::resource('tagihan', \App\Http\Controllers\Admin\BillController::class)
         ->middleware('permission:tagihan.lihat')
         ->names([
             'index'   => 'tagihan.index',
             'create'  => 'tagihan.create',
             'store'   => 'tagihan.store',
             'show'    => 'tagihan.show',
             'edit'    => 'tagihan.edit',
             'update'  => 'tagihan.update',
             'destroy' => 'tagihan.destroy',
         ]);

    Route::post('tagihan/generate', [\App\Http\Controllers\Admin\BillController::class, 'generate'])
         ->middleware('permission:tagihan.generate')
         ->name('tagihan.generate');

    // --- Manajemen Pembayaran ---
    Route::resource('pembayaran', \App\Http\Controllers\Admin\PaymentController::class)
         ->middleware('permission:pembayaran.lihat')
         ->names([
             'index'   => 'pembayaran.index',
             'create'  => 'pembayaran.create',
             'store'   => 'pembayaran.store',
             'show'    => 'pembayaran.show',
             'destroy' => 'pembayaran.destroy',
         ]);

    Route::get('pembayaran/{pembayaran}/kwitansi', [\App\Http\Controllers\Admin\PaymentController::class, 'kwitansi'])
         ->middleware('permission:pembayaran.cetak-kwitansi')
         ->name('pembayaran.kwitansi');

    // --- Manajemen Kelas ---
    Route::resource('kelas', \App\Http\Controllers\Admin\ClassController::class)
         ->middleware('permission:kelas.lihat')
         ->names([
             'index'   => 'kelas.index',
             'create'  => 'kelas.create',
             'store'   => 'kelas.store',
             'show'    => 'kelas.show',
             'edit'    => 'kelas.edit',
             'update'  => 'kelas.update',
             'destroy' => 'kelas.destroy',
         ]);

    // --- Jenis Pembayaran ---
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

    // --- Laporan ---
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/harian',   [\App\Http\Controllers\Admin\ReportController::class, 'harian'])
             ->middleware('permission:laporan.harian')
             ->name('harian');

        Route::get('/bulanan',  [\App\Http\Controllers\Admin\ReportController::class, 'bulanan'])
             ->middleware('permission:laporan.bulanan')
             ->name('bulanan');

        Route::get('/tunggakan', [\App\Http\Controllers\Admin\ReportController::class, 'tunggakan'])
             ->middleware('permission:laporan.tunggakan')
             ->name('tunggakan');
    });

    // --- Log Aktivitas ---
    Route::get('log-aktivitas', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])
         ->middleware('permission:log.lihat')
         ->name('log.index');

    // --- Pengaturan Akun Pengguna ---
    Route::prefix('pengguna')->name('pengguna.')->middleware('permission:pengguna.lihat')
         ->group(function () {
             Route::get('/',          [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('index');
             Route::get('/tambah',    [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('create');
             Route::post('/',         [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('store');
             Route::get('/{id}/ubah', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('edit');
             Route::put('/{id}',      [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('update');
             Route::delete('/{id}',   [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('destroy');
         });
});

// ============================================================
// PORTAL SISWA
// ============================================================
Route::middleware([
    'auth',
    'verified',
    \App\Http\Middleware\CheckUserActive::class,
    'role:siswa',
])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/tagihan',   [\App\Http\Controllers\Student\PortalController::class, 'tagihan'])
         ->name('tagihan');
    Route::get('/pembayaran', [\App\Http\Controllers\Student\PortalController::class, 'pembayaran'])
         ->name('pembayaran');
    Route::get('/pembayaran/{id}/kwitansi', [\App\Http\Controllers\Student\PortalController::class, 'kwitansi'])
         ->name('kwitansi');
});
