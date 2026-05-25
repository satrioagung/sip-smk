<x-app-layout>
    <x-slot name="title">Portal Siswa</x-slot>

    {{-- HEADER --}}
    @if($siswa)
        {{-- Hero Card --}}
        <div class="card mb-6 overflow-hidden relative">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-indigo-700 opacity-90 rounded-2xl"></div>
            <div class="relative p-6 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                {{-- Avatar --}}
                <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center flex-shrink-0 text-white text-2xl font-bold border-2 border-white/40">
                    {{ strtoupper(substr($siswa->name, 0, 1)) }}
                </div>
                <div class="text-white flex-1">
                    <h1 class="text-xl font-bold">{{ $siswa->name }}</h1>
                    <div class="flex flex-wrap gap-3 mt-1.5 text-sm text-blue-100">
                        <span>NIS: <strong class="text-white">{{ $siswa->nis }}</strong></span>
                        @if($siswa->nisn) <span>NISN: <strong class="text-white">{{ $siswa->nisn }}</strong></span> @endif
                        <span>Kelas: <strong class="text-white">{{ $siswa->class?->name ?? '-' }}</strong></span>
                    </div>
                    <p class="text-xs text-blue-200 mt-1">{{ tanggal_indo(now(), true) }}</p>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1.5 bg-white/20 backdrop-blur rounded-xl text-white text-sm font-medium border border-white/30 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Siswa Aktif
                </div>
            </div>
        </div>

        {{-- STAT CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="stat-card p-5 border-l-4 border-red-400 hover:-translate-y-0.5 hover:shadow-lg transition-all">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Total Tunggakan</p>
                <p class="text-2xl font-bold text-red-600">{{ rupiah($stats['total_tunggakan']) }}</p>
                <p class="text-xs text-slate-400 mt-1.5">
                    {{ $stats['jumlah_belum_bayar'] }} tagihan belum lunas
                </p>
                <a href="{{ route('siswa.tagihan') }}" class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 hover:underline font-medium">
                    Lihat Detail →
                </a>
            </div>
            <div class="stat-card p-5 border-l-4 border-emerald-400 hover:-translate-y-0.5 hover:shadow-lg transition-all">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Total Sudah Dibayar</p>
                <p class="text-2xl font-bold text-emerald-600">{{ rupiah($stats['total_dibayar']) }}</p>
                <p class="text-xs text-slate-400 mt-1.5">{{ $stats['jumlah_lunas'] }} tagihan lunas</p>
            </div>
            <div class="stat-card p-5 border-l-4 border-blue-400 hover:-translate-y-0.5 hover:shadow-lg transition-all">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Terakhir Bayar</p>
                @if($pembayaranTerakhir)
                    <p class="text-lg font-bold text-blue-600">{{ rupiah($pembayaranTerakhir->amount_paid) }}</p>
                    <p class="text-xs text-slate-400 mt-1.5">{{ tanggal_indo($pembayaranTerakhir->payment_date) }}</p>
                @else
                    <p class="text-lg font-bold text-slate-400">—</p>
                    <p class="text-xs text-slate-400 mt-1.5">Belum ada pembayaran</p>
                @endif
            </div>
        </div>

        {{-- TAGIHAN AKTIF --}}
        <div class="card overflow-hidden mb-5">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-slate-800">Tagihan Aktif</h2>
                <a href="{{ route('siswa.tagihan') }}" class="text-sm text-blue-600 hover:underline font-medium">Lihat Semua →</a>
            </div>
            @forelse($tagihanAktif->take(5) as $tagihan)
                @php
                    $isOverdue = $tagihan->status === 'lewat_jatuh_tempo';
                    $isParsial = $tagihan->status === 'sebagian';
                @endphp
                <div class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 transition-colors {{ $isOverdue ? 'border-l-4 border-red-400' : '' }}">
                    <div class="w-10 h-10 rounded-xl {{ $isOverdue ? 'bg-red-100' : ($isParsial ? 'bg-amber-100' : 'bg-blue-100') }} flex items-center justify-center flex-shrink-0">
                        @if($isOverdue)
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        @else
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-800 text-sm">{{ $tagihan->paymentType?->name }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">
                            @if($tagihan->month) {{ format_periode($tagihan->month, $tagihan->year) }} · @endif
                            Jatuh tempo: <span class="{{ $isOverdue ? 'text-red-500 font-medium' : '' }}">{{ tanggal_indo($tagihan->due_date) }}</span>
                        </p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="font-bold text-slate-800 text-sm">{{ rupiah($tagihan->total_amount) }}</p>
                        <span class="badge {{ $tagihan->status_badge_class }} text-xs">{{ $tagihan->status_label }}</span>
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 text-center">
                    <svg class="w-12 h-12 mx-auto text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-slate-500 font-semibold">Semua tagihan sudah lunas! 🎉</p>
                    <p class="text-slate-400 text-sm mt-1">Tidak ada tagihan yang perlu dibayar saat ini.</p>
                </div>
            @endforelse
        </div>

        {{-- PEMBAYARAN TERAKHIR --}}
        @if($riwayatTerakhir->isNotEmpty())
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-semibold text-slate-800">Pembayaran Terakhir</h2>
                    <a href="{{ route('siswa.pembayaran') }}" class="text-sm text-blue-600 hover:underline font-medium">Semua Riwayat →</a>
                </div>
                @foreach($riwayatTerakhir as $bayar)
                    <div class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 transition-colors">
                        <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800">{{ $bayar->bill?->paymentType?->name }}</p>
                            <p class="text-xs text-slate-400 font-mono">{{ $bayar->payment_number }} · {{ tanggal_singkat($bayar->payment_date) }}</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="font-bold text-emerald-600 text-sm">{{ rupiah($bayar->amount_paid) }}</p>
                            <a href="{{ route('admin.pembayaran.kwitansi', $bayar->id) }}" target="_blank"
                               class="text-xs text-blue-600 hover:underline">Struk</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    @else
        <div class="card p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-slate-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <p class="text-slate-600 font-semibold text-lg">Data Siswa Belum Terhubung</p>
            <p class="text-slate-400 text-sm mt-2 max-w-sm mx-auto">Hubungi administrator sekolah untuk menghubungkan akun Anda dengan data siswa.</p>
        </div>
    @endif
</x-app-layout>
