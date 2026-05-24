<x-app-layout>
    <x-slot name="title">Dashboard Bendahara</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard Bendahara</h1>
            <p class="text-slate-500 text-sm mt-0.5">{{ tanggal_indo(now(), true) }} · {{ now()->format('H:i') }} WIB</p>
        </div>
        <a href="{{ route('admin.pembayaran.create') }}" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Catat Pembayaran
        </a>
    </div>

    {{-- Statistik Keuangan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="stat-card p-5 border-l-4 border-emerald-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Penerimaan Hari Ini</p>
            <p class="text-2xl font-bold text-emerald-600">{{ rupiah($stats['pendapatan_hari_ini']) }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $stats['transaksi_hari_ini'] }} transaksi</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-blue-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Penerimaan Bulan Ini</p>
            <p class="text-2xl font-bold text-blue-600">{{ rupiah($stats['pendapatan_bulan_ini']) }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ nama_bulan(now()->month) }} {{ now()->year }}</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-red-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">Total Tunggakan</p>
            <p class="text-2xl font-bold text-red-600">{{ rupiah($stats['total_tunggakan']) }}</p>
            <p class="text-xs text-red-400 mt-1">{{ $stats['tunggakan'] }} tagihan belum lunas</p>
        </div>
    </div>

    {{-- Pembayaran Terbaru --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-800">Transaksi Terbaru Hari Ini</h2>
            <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-sm btn-outline">Semua Transaksi</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No. Kwitansi</th>
                        <th>Siswa</th>
                        <th>Jenis Bayar</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayaranHariIni as $bayar)
                        <tr>
                            <td class="font-mono text-xs text-slate-600">{{ $bayar->payment_number }}</td>
                            <td>
                                <p class="font-medium text-slate-800">{{ $bayar->student->name }}</p>
                                <p class="text-xs text-slate-400">{{ $bayar->student->nis }}</p>
                            </td>
                            <td class="text-slate-600">{{ $bayar->bill->paymentType->name }}</td>
                            <td><span class="badge badge-info">{{ $bayar->payment_method_label }}</span></td>
                            <td class="font-semibold text-emerald-600">{{ rupiah($bayar->amount_paid) }}</td>
                            <td class="text-slate-400 text-xs">{{ $bayar->payment_date->format('H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.pembayaran.kwitansi', $bayar->id) }}" class="btn btn-sm btn-outline" title="Cetak Kwitansi">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                    </svg>
                                    Kwitansi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Belum ada transaksi hari ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
