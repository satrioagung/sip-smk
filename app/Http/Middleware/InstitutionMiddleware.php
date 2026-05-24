<?php

namespace App\Http\Middleware;

use App\Models\Institution;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: Manajemen Lembaga Aktif (InstitutionMiddleware)
 *
 * Middleware khusus untuk:
 * 1. Menetapkan lembaga aktif ke session dan app container
 * 2. Super Admin bisa berpindah lembaga via query param atau session
 * 3. Menyediakan data lembaga ke semua view secara otomatis
 */
class InstitutionMiddleware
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

        $institution = null;

        // =====================================================================
        // SUPER ADMIN: Bisa switch antar lembaga
        // =====================================================================
        if ($user->hasRole('super-admin')) {
            // Cek jika ada permintaan switch lembaga via query param
            if ($request->has('switch_institution')) {
                $switchId = (int) $request->get('switch_institution');

                if ($switchId > 0) {
                    $targetInstitution = Institution::active()->find($switchId);

                    if ($targetInstitution) {
                        $request->session()->put('active_institution_id', $switchId);
                    }
                } else {
                    // switch_institution=0 berarti kembali ke mode "semua lembaga"
                    $request->session()->forget('active_institution_id');
                }

                // Redirect ke URL tanpa query param agar URL bersih
                return redirect($request->url());
            }

            // Ambil dari session
            $activeId = $request->session()->get('active_institution_id');

            if ($activeId) {
                $institution = Institution::active()->find($activeId);

                // Hapus session jika lembaga tidak valid
                if (!$institution) {
                    $request->session()->forget('active_institution_id');
                }
            }
        } else {
            // =====================================================================
            // PENGGUNA BIASA: Selalu pakai lembaga sendiri
            // =====================================================================
            if (!$user->institution_id) {
                auth()->logout();
                return redirect()->route('login')
                                 ->withErrors(['email' => 'Akun Anda tidak terhubung dengan lembaga apapun. Hubungi Super Admin.']);
            }

            $institution = $user->institution;

            if (!$institution || !$institution->is_active) {
                auth()->logout();
                return redirect()->route('login')
                                 ->withErrors(['email' => 'Lembaga Anda tidak aktif atau telah dihapus. Hubungi Super Admin.']);
            }
        }

        // =====================================================================
        // DAFTARKAN KE APP CONTAINER & VIEW
        // =====================================================================
        if ($institution) {
            app()->instance('current_institution', $institution);
        }

        // Bagikan data lembaga ke semua view Blade
        view()->share('currentInstitution', $institution);
        view()->share('currentInstitutionId', $institution?->id ?? $user->institution_id);

        // Bagikan daftar semua lembaga aktif untuk Super Admin (dropdown switch)
        if ($user->hasRole('super-admin')) {
            view()->share('allInstitutions', Institution::active()->orderBy('name')->get());
        }

        return $next($request);
    }
}
