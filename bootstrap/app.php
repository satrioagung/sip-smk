<?php

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\CheckUserActive;
use App\Http\Middleware\InstitutionMiddleware;
use App\Http\Middleware\LogActivity;
use App\Http\Middleware\ResolveInstitution;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        /*
        |----------------------------------------------------------------------
        | Middleware Global
        |----------------------------------------------------------------------
        */
        $middleware->web(append: [
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        /*
        |----------------------------------------------------------------------
        | Alias Middleware
        |----------------------------------------------------------------------
        | Daftarkan alias middleware agar bisa digunakan di route dengan nama
        | pendek, misalnya: middleware('role:super-admin')
        */
        $middleware->alias([
            // Cek peran pengguna berdasarkan Spatie Permission
            'role'        => CheckRole::class,

            // Pastikan pengguna masih aktif di setiap request
            'user.active' => CheckUserActive::class,

            // Set lembaga aktif ke session dan app container
            'institution' => InstitutionMiddleware::class,

            // Catat aktivitas secara otomatis (write operations)
            'log.activity' => LogActivity::class,

            // Cek permission spesifik (dari Spatie)
            'permission'  => \Spatie\Permission\Middleware\PermissionMiddleware::class,

            // Cek role (dari Spatie, alias tambahan)
            'role.spatie' => \Spatie\Permission\Middleware\RoleMiddleware::class,

            // Cek role atau permission (dari Spatie)
            'role.or.permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);

        /*
        |----------------------------------------------------------------------
        | Prioritas Middleware
        |----------------------------------------------------------------------
        | Middleware dijalankan dalam urutan ini sebelum middleware route.
        */
        $middleware->priority([
            \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            \Illuminate\Routing\Middleware\ThrottleRequests::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \Illuminate\Auth\Middleware\Authorize::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        /*
        |----------------------------------------------------------------------
        | Penanganan Exception Kustom
        |----------------------------------------------------------------------
        */

        // Redirect ke login jika tidak autentikasi
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            if (!$request->expectsJson()) {
                return redirect()->route('login')
                                 ->with('error', 'Silakan login terlebih dahulu untuk melanjutkan.');
            }
        });

        // Tampilkan halaman 403 kustom untuk akses ditolak
        $exceptions->render(function (\Spatie\Permission\Exceptions\UnauthorizedException $e, $request) {
            if (!$request->expectsJson()) {
                return response()->view('errors.403', [
                    'message' => 'Anda tidak memiliki izin untuk mengakses halaman ini.',
                ], 403);
            }
        });
    })
    ->create();
