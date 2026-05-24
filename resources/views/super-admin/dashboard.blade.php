<x-app-layout>
    <x-slot name="title">Dashboard Super Admin</x-slot>

    {{-- Header Halaman --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard Super Admin</h1>
            <p class="text-slate-500 text-sm mt-0.5">Selamat datang kembali, {{ auth()->user()->name }}! Ini adalah ringkasan sistem.</p>
        </div>
        <div class="text-right hidden sm:block">
            <p class="text-xs text-slate-400">{{ tanggal_indo(now(), true) }}</p>
            <p class="text-sm font-semibold text-slate-600 mt-0.5">{{ now()->format('H:i') }} WIB</p>
        </div>
    </div>

    {{-- Statistik Utama --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- Total Lembaga --}}
        <div class="stat-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Lembaga</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $stats['total_institutions'] }}</p>
                    <p class="text-xs text-emerald-600 font-medium mt-1">
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/></svg>
                            {{ $stats['active_institutions'] }} aktif
                        </span>
                    </p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Pengguna --}}
        <div class="stat-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Pengguna</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($stats['total_users']) }}</p>
                    <p class="text-xs text-slate-400 mt-1">Aktif di semua lembaga</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-violet-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Siswa --}}
        <div class="stat-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Siswa</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($stats['total_students']) }}</p>
                    <p class="text-xs text-slate-400 mt-1">Di semua lembaga</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Pendapatan Bulan Ini --}}
        <div class="stat-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Pendapatan Bulan Ini</p>
                    <p class="text-xl font-bold text-slate-800 mt-1 leading-tight">{{ rupiah($stats['total_revenue_month']) }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ nama_bulan(now()->month) }} {{ now()->year }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Lembaga --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-800">Daftar Lembaga</h2>
            <a href="{{ route('super-admin.institutions.index') }}" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Lembaga</th>
                        <th>Jenis</th>
                        <th>Kota</th>
                        <th>Siswa Aktif</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($institutions as $inst)
                        <tr>
                            <td>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $inst->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $inst->code }}</p>
                                </div>
                            </td>
                            <td><span class="badge badge-info">{{ $inst->type }}</span></td>
                            <td class="text-slate-500">{{ $inst->city }}</td>
                            <td>
                                <span class="font-semibold text-slate-700">{{ number_format($inst->students_count) }}</span>
                                <span class="text-slate-400 text-xs">siswa</span>
                            </td>
                            <td>
                                @if($inst->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="?switch_institution={{ $inst->id }}" class="btn btn-sm btn-outline">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
