<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: Pencatatan Log Aktivitas Otomatis
 *
 * Mencatat semua aktivitas penting (POST, PUT, PATCH, DELETE)
 * ke dalam tabel activity_logs secara otomatis.
 */
class LogActivity
{
    /**
     * Method HTTP yang akan dicatat.
     */
    protected array $loggedMethods = ['POST', 'PUT', 'PATCH', 'DELETE'];

    /**
     * Route yang dikecualikan dari pencatatan log.
     */
    protected array $excludedRoutes = [
        'login',
        'logout',
        'password.*',
        'sanctum.*',
    ];

    /**
     * Tangani request masuk.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Hanya catat jika pengguna sudah login
        if (!auth()->check()) {
            return $response;
        }

        // Hanya catat method yang relevan
        if (!in_array($request->method(), $this->loggedMethods)) {
            return $response;
        }

        // Jangan catat route yang dikecualikan
        $currentRoute = $request->route()?->getName();
        foreach ($this->excludedRoutes as $excluded) {
            if (fnmatch($excluded, $currentRoute ?? '')) {
                return $response;
            }
        }

        // Tentukan aksi berdasarkan HTTP method
        $action = match ($request->method()) {
            'POST'   => 'tambah',
            'PUT',
            'PATCH'  => 'ubah',
            'DELETE' => 'hapus',
            default  => 'aksi',
        };

        // Tentukan modul dari route name
        $module = $this->extractModule($currentRoute);

        try {
            ActivityLog::catat([
                'action'      => $action,
                'module'      => $module,
                'description' => "Pengguna melakukan aksi '{$action}' pada modul '{$module}'",
                'is_success'  => $response->isSuccessful() || $response->isRedirection(),
            ]);
        } catch (\Exception $e) {
            // Jangan biarkan error log menghentikan request
            logger()->warning('Gagal mencatat log aktivitas: ' . $e->getMessage());
        }

        return $response;
    }

    /**
     * Ekstrak nama modul dari nama route.
     */
    protected function extractModule(?string $routeName): string
    {
        if (!$routeName) {
            return 'umum';
        }

        // Ambil bagian pertama dari nama route (mis: "admin.siswa.store" -> "siswa")
        $parts = explode('.', $routeName);

        if (count($parts) >= 2) {
            return $parts[count($parts) - 2]; // Ambil bagian kedua dari belakang
        }

        return $parts[0] ?? 'umum';
    }
}
