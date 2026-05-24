<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: Resolusi Lembaga (Institution Resolver)
 *
 * Middleware ini memastikan setiap pengguna yang sudah login
 * terikat pada lembaganya. Super Admin dapat berpindah antar lembaga.
 * Pengguna biasa hanya bisa mengakses data lembaganya sendiri.
 */
class ResolveInstitution
{
    /**
     * Tangani request masuk.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        // Super Admin dapat berpindah ke lembaga manapun via session
        if ($user->isSuperAdmin()) {
            $institutionId = $request->session()->get('active_institution_id');

            if ($institutionId) {
                // Pastikan lembaga yang dipilih valid
                $institution = \App\Models\Institution::find($institutionId);

                if ($institution && $institution->is_active) {
                    app()->instance('current_institution', $institution);
                    $request->merge(['institution_id' => $institutionId]);
                } else {
                    // Hapus sesi jika lembaga tidak valid
                    $request->session()->forget('active_institution_id');
                }
            }

            return $next($request);
        }

        // Pengguna biasa: validasi lembaga
        if (!$user->institution_id) {
            auth()->logout();
            return redirect()->route('login')
                             ->withErrors(['email' => 'Akun Anda tidak terhubung dengan lembaga manapun. Hubungi administrator.']);
        }

        $institution = $user->institution;

        if (!$institution || !$institution->is_active) {
            auth()->logout();
            return redirect()->route('login')
                             ->withErrors(['email' => 'Lembaga Anda tidak aktif atau sudah dihapus. Hubungi Super Admin.']);
        }

        // Daftarkan lembaga aktif ke container aplikasi
        app()->instance('current_institution', $institution);
        $request->merge(['institution_id' => $user->institution_id]);

        return $next($request);
    }
}
