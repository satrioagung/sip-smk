<x-app-layout>
    <x-slot name="title">Rekap Pemasukan</x-slot>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.laporan.index') }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Rekap Pemasukan</h1>
                <p class="text-slate-500 text-sm mt-0.5">
                    {{ tanggal_indo($filters['dari']) }} — {{ tanggal_indo($filters['sampai']) }}
                </p>
            </div>
        </div>
        {{-- Export Buttons --}}
        <div class="flex gap-2" x-data="{ loading: '' }">
            <a href="{{ route('admin.laporan.rekap.pdf', request()->query()) }}" target="_blank"
               class="btn btn-outline btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                PDF
            </a>
            <a href="{{ route('admin.laporan.rekap.excel', request()->query()) }}"
               @click="loading='excel'"
               class="btn btn-primary btn-sm">
                <template x-if="loading !== 'excel'">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Excel
                    </span>
                </template>
                <template x-if="loading === 'excel'">
                    <span class="flex items-center gap-1.5"><div class="spinner border-white"></div> Memproses...</span>
                </template>
            </a>
        </div>
    </div>

    {{-- FILTER FORM --}}
    <div class="card mb-5 p-5">
        <form method="GET" action="{{ route('admin.laporan.rekap') }}" class="flex flex-col sm:flex-row gap-3 items-end">
            <div class="flex-1">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $filters['dari'] }}" class="form-input" max="{{ date('Y-m-d') }}">
            </div>
            <div class="flex-1">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $filters['sampai'] }}" class="form-input" max="{{ date('Y-m-d') }}">
            </div>
            <div class="flex-1">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode" class="form-select">
                    <option value="">Semua Metode</option>
                    <option value="tunai"    {{ ($filters['metode'] ?? '') === 'tunai'    ? 'selected' : '' }}>Tunai</option>
                    <option value="transfer" {{ ($filters['metode'] ?? '') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="qris"     {{ ($filters['metode'] ?? '') === 'qris'     ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Tampilkan
            </button>
        </form>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card p-5 border-l-4 border-emerald-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Pemasukan</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ rupiah($summary['total']) }}</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-blue-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Jumlah Transaksi</p>
            <p class="text-3xl font-bold text-blue-600 mt-1">{{ number_format($summary['count']) }}</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-violet-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Rata-Rata Per Hari</p>
            <p class="text-xl font-bold text-violet-600 mt-1">{{ rupiah($summary['avg_per_day']) }}</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-amber-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Jenis Terbanyak</p>
            <p class="text-lg font-bold text-amber-600 mt-1">{{ $summary['by_type']->first()?->jenis ?? '—' }}</p>
        </div>
    </div>

    {{-- BREAKDOWN PER JENIS --}}
    @if($summary['by_type']->isNotEmpty())
        <div class="card p-5 mb-6">
            <h3 class="font-semibold text-slate-800 mb-4">Breakdown Per Jenis Pembayaran</h3>
            <div class="space-y-3">
                @php $maxByType = $summary['by_type']->max('total'); @endphp
                @foreach($summary['by_type'] as $row)
                    @php $pct = $maxByType > 0 ? ($row->total / $maxByType * 100) : 0; @endphp
                    <div class="flex items-center gap-4">
                        <div class="w-36 flex-shrink-0 text-sm text-slate-700 font-medium truncate">{{ $row->jenis }}</div>
                        <div class="flex-1">
                            <div class="h-5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all bg-blue-500"
                                     style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                        <div class="w-36 text-right flex-shrink-0">
                            <p class="font-bold text-slate-800 text-sm">{{ rupiah($row->total) }}</p>
                            <p class="text-xs text-slate-400">{{ $row->count }} transaksi</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- TABEL DETAIL --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Detail Transaksi</h3>
            <span class="text-sm text-slate-400">{{ $payments->total() }} transaksi</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="w-36">Tanggal</th>
                        <th>Siswa</th>
                        <th>Jenis Pembayaran</th>
                        <th class="text-center w-24">Metode</th>
                        <th class="text-right w-32">Jumlah</th>
                        <th class="w-32">Kwitansi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $bayar)
                        <tr>
                            <td class="text-sm text-slate-600">{{ $bayar->payment_date?->format('d/m/Y H:i') }}</td>
                            <td>
                                <p class="font-semibold text-slate-800 text-sm">{{ $bayar->student?->name }}</p>
                                <p class="text-xs text-slate-400">{{ $bayar->student?->class?->name }}</p>
                            </td>
                            <td class="text-sm text-slate-600">{{ $bayar->bill?->paymentType?->name ?? '—' }}</td>
                            <td class="text-center"><span class="badge badge-info text-xs">{{ $bayar->payment_method_label }}</span></td>
                            <td class="text-right font-bold text-emerald-600">{{ rupiah($bayar->amount_paid) }}</td>
                            <td>
                                <a href="{{ route('admin.pembayaran.kwitansi', $bayar->id) }}" class="text-xs text-blue-600 hover:underline font-mono">
                                    {{ $bayar->payment_number }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-12 text-center text-slate-400">Tidak ada transaksi pada rentang tanggal ini</td></tr>
                    @endforelse
                </tbody>
                @if($payments->count() > 0)
                    <tfoot>
                        <tr class="bg-slate-50">
                            <td colspan="4" class="text-right font-bold text-slate-600">Subtotal halaman ini</td>
                            <td class="text-right font-bold text-emerald-700">{{ rupiah($payments->sum('amount_paid')) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        @if($payments->hasPages())
            <div class="px-6 py-4 border-t border-slate-100"><x-pagination :paginator="$payments"/></div>
        @endif
    </div>
</x-app-layout>
