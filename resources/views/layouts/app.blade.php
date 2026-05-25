<!DOCTYPE html>
<html lang="id" x-data="appLayout()" :class="{ 'sidebar-collapsed': sidebarCollapsed }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription ?? 'Sistem Manajemen SPP Sekolah Multi-Lembaga' }}">
    <title>{{ $title ?? 'Dashboard' }} — {{ config('app.name') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300;0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;0,14..32,800&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Styles Tambahan --}}
    @stack('styles')

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 72px;
            --topbar-height: 64px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { font-family: 'Inter', sans-serif; }

        body {
            background-color: #f1f5f9;
            color: #1e293b;
        }

        /* =============================================
           SIDEBAR
        ============================================= */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 50;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sidebar-collapsed .sidebar {
            width: var(--sidebar-collapsed-width);
        }

        /* =============================================
           MAIN CONTENT
        ============================================= */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .sidebar-collapsed .main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* =============================================
           TOPBAR
        ============================================= */
        .topbar {
            height: var(--topbar-height);
            background: white;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        /* =============================================
           MOBILE OVERLAY
        ============================================= */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 45;
            backdrop-filter: blur(4px);
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
            }
            .sidebar-overlay.active {
                display: block;
            }
        }

        /* =============================================
           CARD & KOMPONEN
        ============================================= */
        .card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.04);
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }

        /* =============================================
           BADGE & STATUS
        ============================================= */
        .badge { display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-warning { background: #fef9c3; color: #a16207; }
        .badge-danger  { background: #fee2e2; color: #dc2626; }
        .badge-info    { background: #dbeafe; color: #1d4ed8; }
        .badge-secondary { background: #f1f5f9; color: #64748b; }
        .badge-dark    { background: #1e293b; color: #f8fafc; }

        /* =============================================
           TOMBOL
        ============================================= */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-size: 0.875rem; font-weight: 500; transition: all 0.2s ease; cursor: pointer; border: none; }
        .btn-sm { padding: 5px 12px; font-size: 0.8125rem; }
        .btn-primary  { background: #2563eb; color: white; }
        .btn-primary:hover  { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,0.35); }
        .btn-success  { background: #059669; color: white; }
        .btn-success:hover  { background: #047857; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(5,150,105,0.35); }
        .btn-danger   { background: #dc2626; color: white; }
        .btn-danger:hover   { background: #b91c1c; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(220,38,38,0.35); }
        .btn-warning  { background: #d97706; color: white; }
        .btn-warning:hover  { background: #b45309; transform: translateY(-1px); }
        .btn-outline  { background: transparent; color: #64748b; border: 1px solid #e2e8f0; }
        .btn-outline:hover  { background: #f8fafc; border-color: #cbd5e1; color: #475569; }

        /* =============================================
           FORM
        ============================================= */
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 9px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.875rem;
            color: #1e293b;
            background: white;
            transition: all 0.2s ease;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
            outline: none;
        }
        .form-label { display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 6px; }
        .form-error { font-size: 0.75rem; color: #dc2626; margin-top: 5px; }
        .form-hint  { font-size: 0.75rem; color: #94a3b8; margin-top: 4px; }

        /* =============================================
           TABLE
        ============================================= */
        .table-wrapper { overflow-x: auto; border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #f8fafc; border-bottom: 2px solid #e2e8f0; }
        thead th { padding: 12px 16px; text-align: left; font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; white-space: nowrap; }
        tbody tr { border-bottom: 1px solid #f1f5f9; transition: background 0.15s; }
        tbody tr:hover { background: #f8fafc; }
        tbody tr:last-child { border-bottom: none; }
        tbody td { padding: 12px 16px; font-size: 0.875rem; color: #334155; }

        /* =============================================
           ALERT SESI
        ============================================= */
        .alert { padding: 12px 16px; border-radius: 12px; display: flex; align-items: flex-start; gap: 10px; font-size: 0.875rem; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
        .alert-warning { background: #fffbeb; border: 1px solid #fde68a; color: #d97706; }
        .alert-info    { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }

        /* =============================================
           ANIMASI
        ============================================= */
        [x-cloak] { display: none !important; }

        .page-enter { animation: fadeInUp 0.4s ease; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .spinner {
            width: 18px; height: 18px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

    {{-- Sidebar Overlay (Mobile) --}}
    <div
        class="sidebar-overlay"
        :class="{ 'active': mobileMenuOpen }"
        @click="mobileMenuOpen = false"
    ></div>

    {{-- Sidebar --}}
    <aside class="sidebar" :class="{ 'mobile-open': mobileMenuOpen }">
        @include('layouts.sidebar')
    </aside>

    {{-- Main Content --}}
    <div class="main-content">

        {{-- Topbar --}}
        <header class="topbar flex items-center justify-between px-6 gap-4">

            {{-- Kiri: Hamburger & Judul --}}
            <div class="flex items-center gap-4">
                {{-- Toggle Sidebar (Desktop) --}}
                <button
                    @click="toggleSidebar()"
                    class="hidden lg:flex items-center justify-center w-9 h-9 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors"
                    title="Toggle Sidebar"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Hamburger Mobile --}}
                <button
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    class="flex lg:hidden items-center justify-center w-9 h-9 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Breadcrumb --}}
                <div class="hidden sm:flex items-center gap-1.5 text-sm">
                    @isset($breadcrumbs)
                        @foreach($breadcrumbs as $index => $crumb)
                            @if($index > 0)
                                <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            @endif
                            @if(isset($crumb['url']))
                                <a href="{{ $crumb['url'] }}" class="text-slate-400 hover:text-slate-600 transition-colors">{{ $crumb['label'] }}</a>
                            @else
                                <span class="text-slate-700 font-medium">{{ $crumb['label'] }}</span>
                            @endif
                        @endforeach
                    @else
                        <span class="text-slate-700 font-semibold">{{ $title ?? 'Dashboard' }}</span>
                    @endisset
                </div>
            </div>

            {{-- Kanan: Switch Lembaga (Super Admin) + Notifikasi + Profil --}}
            <div class="flex items-center gap-2">

                {{-- Switch Lembaga (Super Admin) --}}
                @if(auth()->user()->hasRole('super-admin') && isset($allInstitutions) && $allInstitutions->count() > 0)
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button
                            @click="open = !open"
                            class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 transition-colors text-sm font-medium text-indigo-700"
                        >
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span class="max-w-[120px] truncate">
                                {{ isset($currentInstitution) ? $currentInstitution->name : 'Semua Lembaga' }}
                            </span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        {{-- Dropdown --}}
                        <div
                            x-show="open"
                            x-transition
                            class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 py-1.5 z-50"
                            x-cloak
                        >
                            <p class="px-4 py-2 text-xs font-semibold text-slate-400 uppercase tracking-wider">Pilih Lembaga</p>
                            <a href="?switch_institution=0" class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors {{ !isset($currentInstitution) || !$currentInstitution ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700' }}">
                                <span class="w-2 h-2 rounded-full {{ !isset($currentInstitution) || !$currentInstitution ? 'bg-indigo-500' : 'bg-slate-300' }}"></span>
                                <span class="text-sm font-medium">Semua Lembaga</span>
                            </a>
                            @foreach($allInstitutions as $inst)
                                <a href="?switch_institution={{ $inst->id }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors {{ isset($currentInstitution) && $currentInstitution?->id === $inst->id ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700' }}">
                                    <span class="w-2 h-2 rounded-full {{ isset($currentInstitution) && $currentInstitution?->id === $inst->id ? 'bg-indigo-500' : 'bg-slate-300' }}"></span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium truncate">{{ $inst->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $inst->type }} · {{ $inst->city }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Tombol Notifikasi --}}
                <button class="relative flex items-center justify-center w-9 h-9 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    {{-- Badge notif --}}
                    {{-- <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-500"></span> --}}
                </button>

                {{-- Profil Pengguna --}}
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button
                        @click="open = !open"
                        class="flex items-center gap-2.5 px-2 py-1.5 rounded-xl hover:bg-slate-100 transition-colors"
                    >
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-sm font-semibold text-slate-700 leading-tight truncate max-w-[100px]">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-400 leading-tight">{{ auth()->user()->role_label }}</p>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Dropdown Profil --}}
                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-1.5 z-50 origin-top-right"
                        x-cloak
                    >
                        {{-- Info Pengguna --}}
                        <div class="px-4 py-3 border-b border-slate-100">
                            <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ auth()->user()->email }}</p>
                            <span class="mt-1.5 inline-block badge badge-info">{{ auth()->user()->role_label }}</span>
                        </div>

                        {{-- Menu --}}
                        <div class="py-1">
                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Profil Saya
                            </a>
                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                Ganti Kata Sandi
                            </a>
                        </div>

                        {{-- Logout --}}
                        <div class="border-t border-slate-100 py-1">
                            <button
                                @click="$dispatch('confirm-logout')"
                                class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Keluar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Validasi error (inline, tetap tampil) --}}
        @if($errors->any())
            <div class="px-6 pt-4">
                <div class="alert alert-error">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 p-6 page-enter">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="px-6 py-4 border-t border-slate-200 bg-white">
            <p class="text-xs text-slate-400 text-center">
                &copy; {{ date('Y') }} <span class="font-medium text-slate-500">{{ config('app.name') }}</span>
                · Versi {{ config('app.version', '1.0.0') }}
                @if(isset($currentInstitution) && $currentInstitution)
                    · <span class="text-indigo-500 font-medium">{{ $currentInstitution->name }}</span>
                @endif
            </p>
        </footer>
    </div>

    {{-- Modal Konfirmasi Logout --}}
    <div
        x-data="{ open: false }"
        @confirm-logout.window="open = true"
        x-show="open"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4"
        x-cloak
    >
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="open = false"></div>
        <div
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
        >
            <div class="flex flex-col items-center text-center">
                <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">Konfirmasi Keluar</h3>
                <p class="text-slate-500 text-sm mb-6">Apakah Anda yakin ingin keluar dari sistem? Sesi Anda akan diakhiri.</p>
                <div class="flex gap-3 w-full">
                    <button @click="open = false" class="flex-1 btn btn-outline">Batal</button>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        @method('POST')
                        <button type="submit" class="w-full btn btn-danger">
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Toast Notification (global) --}}
    <x-toast/>

    {{-- Scripts --}}
    @stack('scripts')

    <script>
        function appLayout() {
            return {
                sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
                mobileMenuOpen: false,

                toggleSidebar() {
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                    localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
                }
            }
        }
    </script>
</body>
</html>
