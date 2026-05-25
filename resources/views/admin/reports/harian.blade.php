<x-app-layout>
    <x-slot name="title">Laporan Harian — {{ tanggal_indo($tanggal) }}</x-slot>

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.laporan.index') }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Laporan Harian</h1>
                <p class="text-slate-500 text-sm font-medium mt-0.5">{{ $summary['date_label'] }}</p>
            </div>
        </div>
        {{-- Navigasi tanggal --}}
        <div class="flex items-center gap-2" x-data="{}">
            <a href="{{ route('admin.laporan.harian', ['tanggal' => $kemarin]) }}"
               class="btn btn-outline btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <form method="GET" action="{{ route('admin.laporan.harian') }}">
                <input type="date" name="tanggal" value="{{ $tanggal->toDateString() }}"
                       class="form-input w-40" onchange="this.form.submit()">
            </form>
            <a href="{{ route('admin.laporan.harian', ['tanggal' => $besok]) }}"
               class="btn btn-outline btn-sm {{ $isToday ? 'opacity-40 pointer-events-none' : '' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            <a href="{{ route('admin.laporan.harian.pdf', ['tanggal' => $tanggal->toDateString()]) }}"
               target="_blank" class="btn btn-primary btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                PDF
            </a>
        </div>
    </div>

    {{-- STAT CARDS --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card p-5 border-l-4 border-emerald-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Pemasukan</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ rupiah($summary['total_amount']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ $summary['total_count'] }} transaksi</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-blue-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Tunai</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ rupiah($summary['tunai']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ $summary['by_method']['tunai']['count'] ?? 0 }} transaksi</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-violet-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Transfer Bank</p>
            <p class="text-2xl font-bold text-violet-600 mt-1">{{ rupiah($summary['transfer']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ $summary['by_method']['transfer']['count'] ?? 0 }} transaksi</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-amber-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">QRIS</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ rupiah($summary['qris']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ $summary['by_method']['qris']['count'] ?? 0 }} transaksi</p>
        </div>
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Daftar Transaksi — {{ $summary['date_label'] }}</h3>
            <span class="text-sm text-slate-500">{{ $summary['total_count'] }} transaksi</span>
        </div>

        @if($summary['payments']->isEmpty())
            <div class="py-16 text-center">
                <svg class="w-12 h-12 mx-auto text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <p class="text-slate-400 font-medium">Tidak ada transaksi pada tanggal ini</p>
            </div>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th class="w-32">No. Kwitansi</th>
                            <th>Siswa</th>
                            <th>Jenis Pembayaran</th>
                            <th class="w-24 text-center">Metode</th>
                            <th class="w-32 text-right">Jumlah</th>
                            <th class="w-28 text-center">Jam</th>
                            <th class="w-28">Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($summary['payments'] as $bayar)
                            <tr>
                                <td class="font-mono text-xs text-slate-600">{{ $bayar->payment_number }}</td>
                                <td>
                                    <p class="font-semibold text-slate-800 text-sm">{{ $bayar->student?->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $bayar->student?->class?->name }}</p>
                                </td>
                                <td class="text-sm text-slate-600">{{ $bayar->bill?->paymentType?->name ?? '—' }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $bayar->payment_method === 'tunai' ? 'badge-info' : ($bayar->payment_method === 'transfer' ? 'badge-warning' : 'badge-success') }} text-xs">
                                        {{ $bayar->payment_method_label }}
                                    </span>
                                </td>
                                <td class="text-right font-bold text-emerald-600">{{ rupiah($bayar->amount_paid) }}</td>
                                <td class="text-center text-sm text-slate-500">{{ $bayar->payment_date?->format('H:i') }}</td>
                                <td class="text-sm text-slate-500">{{ $bayar->processor?->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-50">
                            <td colspan="4" class="text-right font-bold text-slate-600">Total</td>
                            <td class="text-right font-bold text-emerald-700 text-base">{{ rupiah($summary['total_amount']) }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
