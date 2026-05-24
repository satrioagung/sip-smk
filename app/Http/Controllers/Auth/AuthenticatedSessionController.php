<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controller: Sesi Autentikasi
 *
 * Menangani login dan logout pengguna dengan redirect otomatis
 * berdasarkan role masing-masing pengguna.
 */
class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View|RedirectResponse
    {
        // Jika sudah login, redirect ke dashboard yang sesuai
        if (Auth::check()) {
            return $this->redirectToDashboard(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Proses permintaan login.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Perbarui informasi login terakhir
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        // Catat aktivitas login
        ActivityLog::catat([
            'action'      => 'login',
            'module'      => 'autentikasi',
            'description' => "Pengguna '{$user->name}' berhasil login dari IP {$request->ip()}",
            'is_success'  => true,
        ]);

        return $this->redirectToDashboard($user);
    }

    /**
     * Hancurkan sesi pengguna (logout).
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Catat aktivitas logout sebelum sesi dihancurkan
        if ($user) {
            ActivityLog::catat([
                'action'      => 'logout',
                'module'      => 'autentikasi',
                'description' => "Pengguna '{$user->name}' berhasil logout",
                'is_success'  => true,
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
                         ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Redirect pengguna ke dashboard yang sesuai berdasarkan role.
     *
     * @param \App\Models\User $user
     */
    protected function redirectToDashboard($user): RedirectResponse
    {
        if ($user->hasRole('super-admin')) {
            return redirect()->intended(route('super-admin.dashboard'));
        }

        if ($user->hasRole('admin-sekolah')) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->hasRole('bendahara')) {
            return redirect()->intended(route('bendahara.dashboard'));
        }

        if ($user->hasRole('siswa')) {
            return redirect()->intended(route('siswa.dashboard'));
        }

        // Fallback jika tidak ada role yang cocok
        return redirect()->intended(route('login'))
                         ->withErrors(['role' => 'Akun Anda belum memiliki peran yang terdefinisi. Hubungi administrator.']);
    }
}
