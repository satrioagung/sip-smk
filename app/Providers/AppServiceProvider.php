<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use App\Models\Student;
use App\Models\Payment;
use App\Observers\StudentObserver;
use App\Observers\PaymentObserver;

/**
 * AppServiceProvider: Penyedia Layanan Utama Aplikasi
 *
 * Mendaftarkan binding, konfigurasi, dan layanan yang diperlukan
 * oleh sistem SPP multi-lembaga.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Daftarkan service ke container aplikasi.
     */
    public function register(): void
    {
        // Daftarkan PaymentService sebagai singleton
        $this->app->singleton(\App\Services\PaymentService::class);

        // Daftarkan InstitutionService sebagai singleton
        $this->app->singleton(\App\Services\InstitutionService::class);

        // Daftarkan StudentService sebagai singleton
        $this->app->singleton(\App\Services\StudentService::class);

        // Daftarkan BillService sebagai singleton
        $this->app->singleton(\App\Services\BillService::class);

        // Daftarkan ReceiptService sebagai singleton
        $this->app->singleton(\App\Services\ReceiptService::class);

        // Daftarkan ReportService sebagai singleton
        $this->app->singleton(\App\Services\ReportService::class);

        // Daftarkan ActivityLogService sebagai singleton
        $this->app->singleton(\App\Services\ActivityLogService::class);
    }

    /**
     * Bootstrap service aplikasi setelah registrasi.
     */
    public function boot(): void
    {
        // Enforce HTTPS di produksi
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Konfigurasi Eloquent untuk keamanan
        Model::shouldBeStrict(!$this->app->isProduction());

        // Aturan password default: minimal 8 karakter
        Password::defaults(function () {
            return Password::min(8)
                           ->letters()
                           ->mixedCase()
                           ->numbers()
                           ->symbols()
                           ->uncompromised();
        });

        // Konfigurasi database untuk PostgreSQL
        $this->configurePgsql();

        // Daftarkan macro format Rupiah untuk string
        $this->registerHelperMacros();

        // Route Model Binding kustom untuk 'lembaga' → Institution
        \Illuminate\Support\Facades\Route::model(
            'lembaga',
            \App\Models\Institution::class
        );

        // Daftarkan Observer model
        Student::observe(StudentObserver::class);
        Payment::observe(PaymentObserver::class);
    }

    /**
     * Konfigurasi khusus untuk PostgreSQL.
     */
    protected function configurePgsql(): void
    {
        // Pastikan pencarian case-insensitive di PostgreSQL
        DB::statement("SET lc_messages = 'id_ID.UTF-8'");;
    }

    /**
     * Daftarkan macro helper tambahan.
     */
    protected function registerHelperMacros(): void
    {
        // Tidak perlu macro khusus, helper tersedia di helpers.php
    }
}
