<x-app-layout>
    <x-slot name="title">Dashboard Admin</x-slot>

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
            <p class="text-slate-500 text-sm mt-0.5">
                Selamat datang, <span class="font-semibold text-slate-700">{{ auth()->user()->name }}</span>!
                · {{ tanggal_indo(now(), true) }}
            </p>
        </div>
        @if(isset($currentInstitution))
            <div class="hidden sm:flex items-center gap-2 px-4 py-2 bg-blue-50 rounded-xl border border-blue-100">
                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span class="text-sm font-semibold text-blue-700">{{ $currentInstitution->name }}</span>
            </div>
        @endif
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="stat-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Siswa Aktif</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($stats['total_siswa']) }}</p>
                    <p class="text-xs text-slate-400 mt-1">Terdaftar aktif</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Tagihan Bulan Ini</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($stats['tagihan_bulan_ini']) }}</p>
                    <p class="text-xs text-emerald-600 font-medium mt-1">{{ $stats['lunas_bulan_ini'] }} lunas</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-violet-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Tunggakan</p>
                    <p class="text-3xl font-bold text-red-600 mt-1">{{ number_format($stats['tunggakan']) }}</p>
                    <p class="text-xs text-red-400 mt-1">Perlu perhatian</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="stat-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Pendapatan Hari Ini</p>
                    <p class="text-lg font-bold text-slate-800 mt-1">{{ rupiah($stats['pendapatan_hari_ini']) }}</p>
                    <p class="text-xs text-slate-400 mt-1">Bulan: {{ rupiah($stats['pendapatan_bulan_ini']) }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Pembayaran Terbaru --}}
        <div class="card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-slate-800">Pembayaran Terbaru</h2>
                <a href="{{ route('admin.pembayaran.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($pembayaranTerbaru as $bayar)
                    <div class="flex items-center gap-3 px-6 py-3.5">
                        <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $bayar->student->name }}</p>
                            <p class="text-xs text-slate-400">{{ $bayar->bill->paymentType->name }} · {{ $bayar->payment_date->format('d/m H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-emerald-600">{{ rupiah($bayar->amount_paid) }}</p>
                            <p class="text-xs text-slate-400">{{ $bayar->payment_method_label }}</p>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-slate-400 text-sm">
                        Belum ada pembayaran hari ini
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Tagihan Jatuh Tempo --}}
        <div class="card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-slate-800">Tagihan Mendekati Jatuh Tempo</h2>
                <a href="{{ route('admin.laporan.tunggakan') }}" class="text-sm text-red-500 hover:text-red-600 font-medium">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($jatuhTempoBesok as $tagihan)
                    <div class="flex items-center gap-3 px-6 py-3.5">
                        <div class="w-9 h-9 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $tagihan->student->name }}</p>
                            <p class="text-xs text-slate-400">Jatuh tempo: {{ tanggal_indo($tagihan->due_date) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-amber-600">{{ rupiah($tagihan->total_amount) }}</p>
                            <span class="badge badge-warning text-xs">{{ $tagihan->status_label }}</span>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-slate-400 text-sm">
                        Tidak ada tagihan mendekati jatuh tempo
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
