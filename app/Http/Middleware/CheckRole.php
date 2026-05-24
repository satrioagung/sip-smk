<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: Pengecekan Role (CheckRole)
 *
 * Memvalidasi bahwa pengguna yang login memiliki role yang diperlukan.
 * Menggunakan Spatie Laravel Permission sebagai backend.
 *
 * Penggunaan di route:
 *   ->middleware('role:super-admin')
 *   ->middleware('role:admin-sekolah|bendahara')
 *   ->middleware('role:admin-sekolah,bendahara')  (koma = salah satu)
 */
class CheckRole
{
    /**
     * Tangani request masuk.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     * @param string ...$roles Role yang diizinkan (bisa lebih dari satu)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')
                             ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Super Admin memiliki akses ke mana saja
        if ($user->hasRole('super-admin')) {
            return $next($request);
        }

        // Periksa apakah pengguna memiliki salah satu role yang diizinkan
        // Mendukung format pipe: 'admin-sekolah|bendahara'
        $allowedRoles = [];
        foreach ($roles as $role) {
            $allowedRoles = array_merge($allowedRoles, explode('|', $role));
        }

        if (!$user->hasAnyRole($allowedRoles)) {
            // Catat percobaan akses yang tidak sah
            \App\Models\ActivityLog::catat([
                'action'      => 'akses-ditolak',
                'module'      => 'keamanan',
                'description' => "Pengguna mencoba mengakses halaman yang membutuhkan role: " . implode(', ', $allowedRoles),
                'is_success'  => false,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Anda tidak memiliki izin untuk mengakses halaman ini.',
                ], 403);
            }

            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
