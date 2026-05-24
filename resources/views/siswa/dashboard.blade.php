<x-app-layout>
    <x-slot name="title">Portal Siswa</x-slot>

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Portal Siswa</h1>
        @if($siswa)
            <p class="text-slate-500 text-sm mt-0.5">
                Halo, <span class="font-semibold text-slate-700">{{ $siswa->name }}</span>!
                Kelas {{ $siswa->class?->name ?? '-' }} · NIS: {{ $siswa->nis }}
            </p>
        @endif
    </div>

    @if($siswa)
        {{-- Statistik Tagihan --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="stat-card p-5 border-l-4 border-red-400">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Total Tunggakan</p>
                <p class="text-2xl font-bold text-red-600">{{ rupiah($stats['total_tunggakan']) }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $stats['jumlah_belum_bayar'] }} tagihan belum lunas</p>
            </div>
            <div class="stat-card p-5 border-l-4 border-emerald-400">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Total Sudah Dibayar</p>
                <p class="text-2xl font-bold text-emerald-600">{{ rupiah($stats['total_dibayar']) }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $stats['jumlah_lunas'] }} tagihan lunas</p>
            </div>
            <div class="stat-card p-5 border-l-4 border-blue-400">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Total Transaksi</p>
                <p class="text-2xl font-bold text-blue-600">{{ $stats['total_transaksi'] }}</p>
                <p class="text-xs text-slate-400 mt-1">Riwayat pembayaran</p>
            </div>
        </div>

        {{-- Tagihan Terbaru --}}
        <div class="card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-slate-800">Tagihan Aktif</h2>
                <a href="{{ route('siswa.tagihan') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($tagihanAktif as $tagihan)
                    <div class="flex items-center gap-4 px-6 py-4">
                        <div class="w-10 h-10 rounded-full {{ $tagihan->status === 'lunas' ? 'bg-emerald-100' : 'bg-amber-100' }} flex items-center justify-center flex-shrink-0">
                            @if($tagihan->status === 'lunas')
                                <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-slate-800">{{ $tagihan->paymentType->name }}</p>
                            <p class="text-xs text-slate-400">
                                @if($tagihan->month)
                                    {{ format_periode($tagihan->month, $tagihan->year) }} ·
                                @endif
                                Jatuh tempo: {{ tanggal_indo($tagihan->due_date) }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-slate-800">{{ rupiah($tagihan->total_amount) }}</p>
                            <span class="badge {{ $tagihan->status_badge_class }}">{{ $tagihan->status_label }}</span>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-slate-400">
                        <svg class="w-12 h-12 mx-auto mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm font-medium">Tidak ada tagihan aktif</p>
                        <p class="text-xs mt-0.5">Semua tagihan Anda sudah lunas! 🎉</p>
                    </div>
                @endforelse
            </div>
        </div>
    @else
        <div class="card p-10 text-center">
            <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <p class="text-slate-600 font-semibold">Data siswa belum terhubung</p>
            <p class="text-slate-400 text-sm mt-1">Hubungi administrator sekolah untuk menghubungkan akun Anda dengan data siswa.</p>
        </div>
    @endif
</x-app-layout>
