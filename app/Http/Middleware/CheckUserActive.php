<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: Pengecekan Status Pengguna Aktif
 *
 * Memastikan pengguna yang sudah login masih dalam status aktif.
 * Jika dinonaktifkan oleh admin, sesi akan dibatalkan secara otomatis.
 */
class CheckUserActive
{
    /**
     * Tangani request masuk.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                             ->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi administrator untuk informasi lebih lanjut.']);
        }

        return $next($request);
    }
}
