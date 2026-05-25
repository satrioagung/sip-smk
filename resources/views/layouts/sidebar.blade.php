{{--
    Sidebar Dinamis Per Role
    Menu berubah otomatis sesuai role pengguna yang login.
    Mendukung mode collapsed (hanya icon) dan expanded (icon + teks).
--}}

@php
    $user     = auth()->user();
    $isSA     = $user->hasRole('super-admin');
    $isAdmin  = $user->hasRole('admin-sekolah');
    $isBend   = $user->hasRole('bendahara');
    $isSiswa  = $user->hasRole('siswa');

    // Tentukan route prefix aktif berdasarkan role
    $prefix = match(true) {
        $isSA    => 'super-admin',
        $isAdmin => 'admin',
        $isBend  => 'bendahara',
        $isSiswa => 'siswa',
        default  => 'admin',
    };

    // Helper untuk cek apakah route aktif
    $isActive = fn($routePattern) => request()->routeIs($routePattern);
@endphp

<style>
    .sidebar-logo {
        padding: 20px 20px 16px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        flex-shrink: 0;
    }

    .sidebar-nav {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 12px 10px;
        scrollbar-width: thin;
        scrollbar-color: rgba(255,255,255,0.1) transparent;
    }

    .nav-section-title {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.3);
        padding: 14px 10px 6px;
        white-space: nowrap;
        overflow: hidden;
    }

    .sidebar-collapsed .nav-section-title {
        opacity: 0;
        height: 0;
        padding: 0;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 10px;
        margin-bottom: 2px;
        color: rgba(255,255,255,0.55);
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        text-decoration: none;
        overflow: hidden;
    }

    .nav-item:hover {
        background: rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.9);
    }

    .nav-item.active {
        background: rgba(59,130,246,0.25);
        color: #60a5fa;
        font-weight: 600;
    }

    .nav-item.active .nav-icon {
        color: #60a5fa;
    }

    .nav-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        color: rgba(255,255,255,0.45);
        transition: color 0.2s;
    }

    .nav-item:hover .nav-icon { color: rgba(255,255,255,0.85); }

    .nav-label {
        transition: opacity 0.2s, width 0.3s;
    }

    .sidebar-collapsed .nav-label {
        opacity: 0;
        width: 0;
        overflow: hidden;
    }

    .nav-badge {
        margin-left: auto;
        background: #ef4444;
        color: white;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 999px;
        flex-shrink: 0;
    }

    .sidebar-collapsed .nav-badge {
        display: none;
    }

    .sidebar-footer {
        padding: 12px 10px;
        border-top: 1px solid rgba(255,255,255,0.06);
        flex-shrink: 0;
    }

    /* Tooltip saat collapsed */
    .sidebar-collapsed .nav-item {
        position: relative;
    }

    .sidebar-collapsed .nav-item .tooltip-label {
        position: absolute;
        left: calc(var(--sidebar-collapsed-width) + 8px);
        background: #1e293b;
        color: white;
        font-size: 0.8125rem;
        padding: 5px 10px;
        border-radius: 8px;
        white-space: nowrap;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.2s;
        z-index: 100;
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .sidebar-collapsed .nav-item:hover .tooltip-label {
        opacity: 1;
    }
</style>

{{-- Logo / Brand --}}
<div class="sidebar-logo">
    <div class="flex items-center gap-3 overflow-hidden">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <div class="nav-label overflow-hidden">
            <p class="text-white font-bold text-sm leading-tight truncate">{{ config('app.name', 'Sistem SPP') }}</p>
            <p class="text-slate-400 text-xs leading-tight mt-0.5">
                @if($isSA) Super Admin
                @elseif($isAdmin) Admin Sekolah
                @elseif($isBend) Bendahara
                @else Siswa / Orang Tua
                @endif
            </p>
        </div>
    </div>
</div>

{{-- Navigasi --}}
<nav class="sidebar-nav">

    {{-- ======================================
         SUPER ADMIN MENU
    ====================================== --}}
    @if($isSA)
        <p class="nav-section-title">Utama</p>

        <a href="{{ route('super-admin.dashboard') }}" class="nav-item {{ $isActive('super-admin.dashboard') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span class="nav-label">Dashboard</span>
            <span class="tooltip-label">Dashboard</span>
        </a>

        <p class="nav-section-title">Manajemen Sistem</p>

        <a href="{{ route('super-admin.institutions.index') }}" class="nav-item {{ $isActive('super-admin.institutions.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <span class="nav-label">Manajemen Lembaga</span>
            <span class="tooltip-label">Lembaga</span>
        </a>

        <a href="{{ route('super-admin.users.index') }}" class="nav-item {{ $isActive('super-admin.users.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <span class="nav-label">Semua Pengguna</span>
            <span class="tooltip-label">Pengguna</span>
        </a>

        <p class="nav-section-title">Laporan Global</p>

        <a href="{{ route('super-admin.reports.index') }}" class="nav-item {{ $isActive('super-admin.reports.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            <span class="nav-label">Laporan Global</span>
            <span class="tooltip-label">Laporan</span>
        </a>

        <a href="{{ route('super-admin.activity-logs.index') }}" class="nav-item {{ $isActive('super-admin.activity-logs.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <span class="nav-label">Log Aktivitas</span>
            <span class="tooltip-label">Log</span>
        </a>
    @endif

    {{-- ======================================
         ADMIN SEKOLAH MENU
    ====================================== --}}
    @if($isAdmin || ($isSA && isset($currentInstitution)))
        @if($isSA)<p class="nav-section-title">Administrasi Lembaga</p>@endif
        @if($isAdmin)<p class="nav-section-title">Utama</p>@endif

        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ $isActive('admin.dashboard') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span class="nav-label">Dashboard Admin</span>
            <span class="tooltip-label">Dashboard</span>
        </a>

        <p class="nav-section-title">Data Master</p>

        <a href="{{ route('admin.tahun-ajaran.index') }}" class="nav-item {{ $isActive('admin.tahun-ajaran.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span class="nav-label">Tahun Ajaran</span>
            <span class="tooltip-label">Tahun Ajaran</span>
        </a>

        <a href="{{ route('admin.kelas.index') }}" class="nav-item {{ $isActive('admin.kelas.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            <span class="nav-label">Manajemen Kelas</span>
            <span class="tooltip-label">Kelas</span>
        </a>

        <a href="{{ route('admin.siswa.index') }}" class="nav-item {{ $isActive('admin.siswa.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span class="nav-label">Data Siswa</span>
            <span class="tooltip-label">Siswa</span>
        </a>

        <a href="{{ route('admin.jenis-bayar.index') }}" class="nav-item {{ $isActive('admin.jenis-bayar.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            <span class="nav-label">Jenis Pembayaran</span>
            <span class="tooltip-label">Jenis Bayar</span>
        </a>

        <p class="nav-section-title">Pengguna</p>

        <a href="{{ route('admin.pengguna.index') }}" class="nav-item {{ $isActive('admin.pengguna.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <span class="nav-label">Pengguna</span>
            <span class="tooltip-label">Pengguna</span>
        </a>
    @endif

    {{-- ======================================
         BENDAHARA MENU
    ====================================== --}}
    @if($isBend)
        <p class="nav-section-title">Utama</p>

        <a href="{{ route('bendahara.dashboard') }}" class="nav-item {{ $isActive('bendahara.dashboard') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span class="nav-label">Dashboard</span>
            <span class="tooltip-label">Dashboard</span>
        </a>
    @endif

    {{-- ======================================
         MENU PEMBAYARAN (Admin + Bendahara)
    ====================================== --}}
    @if($isAdmin || $isBend)
        <p class="nav-section-title">Pembayaran</p>

        <a href="{{ route('admin.tagihan.index') }}" class="nav-item {{ $isActive('admin.tagihan.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="nav-label">Tagihan</span>
            <span class="tooltip-label">Tagihan</span>
        </a>

        <a href="{{ route('admin.pembayaran.index') }}" class="nav-item {{ $isActive('admin.pembayaran.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <span class="nav-label">Catat Pembayaran</span>
            <span class="tooltip-label">Pembayaran</span>
        </a>

        <p class="nav-section-title">Laporan</p>

        <a href="{{ route('admin.laporan.index') }}" class="nav-item {{ $isActive('admin.laporan.index') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
            <span class="nav-label">Ringkasan Laporan</span>
            <span class="tooltip-label">Ringkasan</span>
        </a>

        <a href="{{ route('admin.laporan.harian') }}" class="nav-item {{ $isActive('admin.laporan.harian') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            <span class="nav-label">Laporan Harian</span>
            <span class="tooltip-label">Harian</span>
        </a>

        <a href="{{ route('admin.laporan.bulanan') }}" class="nav-item {{ $isActive('admin.laporan.bulanan') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span class="nav-label">Laporan Bulanan</span>
            <span class="tooltip-label">Bulanan</span>
        </a>

        <a href="{{ route('admin.laporan.tunggakan') }}" class="nav-item {{ $isActive('admin.laporan.tunggakan') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span class="nav-label">Laporan Tunggakan</span>
            <span class="tooltip-label">Tunggakan</span>
        </a>
    @endif

    {{-- ======================================
         SISWA MENU
    ====================================== --}}
    @if($isSiswa)
        <p class="nav-section-title">Portal Saya</p>

        <a href="{{ route('siswa.dashboard') }}" class="nav-item {{ $isActive('siswa.dashboard') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span class="nav-label">Beranda</span>
            <span class="tooltip-label">Beranda</span>
        </a>

        <a href="{{ route('siswa.tagihan') }}" class="nav-item {{ $isActive('siswa.tagihan') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="nav-label">Tagihan Saya</span>
            <span class="tooltip-label">Tagihan</span>
        </a>

        <a href="{{ route('siswa.pembayaran') }}" class="nav-item {{ $isActive('siswa.pembayaran') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <span class="nav-label">Riwayat Bayar</span>
            <span class="tooltip-label">Riwayat</span>
        </a>

        <a href="{{ route('siswa.profil') }}" class="nav-item {{ $isActive('siswa.profil') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span class="nav-label">Profil Saya</span>
            <span class="tooltip-label">Profil</span>
        </a>
    @endif

    {{-- ======================================
         PENGATURAN (Log Aktivitas - Admin+)
    ====================================== --}}
    @if($isAdmin)
        <p class="nav-section-title">Pengaturan</p>

        <a href="{{ route('admin.log.index') }}" class="nav-item {{ $isActive('admin.log.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <span class="nav-label">Log Aktivitas</span>
            <span class="tooltip-label">Log</span>
        </a>

        <a href="{{ route('admin.template.index') }}" class="nav-item {{ $isActive('admin.template.*') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
            <span class="nav-label">Template Kwitansi</span>
            <span class="tooltip-label">Template</span>
        </a>
    @endif
</nav>

{{-- Footer Sidebar: Info Lembaga --}}
<div class="sidebar-footer">
    @if(isset($currentInstitution) && $currentInstitution)
        <div class="nav-item cursor-default hover:bg-transparent overflow-hidden">
            <div class="w-5 h-5 rounded-md bg-indigo-500/30 flex items-center justify-center flex-shrink-0">
                <svg class="w-3 h-3 text-indigo-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="nav-label overflow-hidden min-w-0">
                <p class="text-xs font-medium text-slate-300 truncate">{{ $currentInstitution->name }}</p>
                <p class="text-xs text-slate-500 truncate">{{ $currentInstitution->type }} · {{ $currentInstitution->city }}</p>
            </div>
        </div>
    @elseif($isSA)
        <div class="nav-item cursor-default hover:bg-transparent">
            <div class="w-5 h-5 rounded-md bg-amber-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            </div>
            <div class="nav-label">
                <p class="text-xs font-medium text-amber-400">Mode Super Admin</p>
                <p class="text-xs text-slate-500">Semua Lembaga</p>
            </div>
        </div>
    @endif
</div>
