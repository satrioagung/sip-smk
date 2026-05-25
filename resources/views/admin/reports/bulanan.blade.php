<x-app-layout>
    <x-slot name="title">Laporan Bulanan — {{ nama_bulan($bulan) }} {{ $tahun }}</x-slot>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.laporan.index') }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Laporan Bulanan</h1>
                <p class="text-slate-500 text-sm mt-0.5">{{ nama_bulan($bulan) }} {{ $tahun }}</p>
            </div>
        </div>
        {{-- Filter + Export --}}
        <div class="flex flex-wrap gap-2 items-center">
            <form method="GET" action="{{ route('admin.laporan.bulanan') }}" class="flex gap-2">
                <select name="bulan" class="form-select w-32" onchange="this.form.submit()">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>{{ nama_bulan($m) }}</option>
                    @endfor
                </select>
                <select name="tahun" class="form-select w-24" onchange="this.form.submit()">
                    @foreach($tahunList as $t)
                        <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('admin.laporan.bulanan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" class="btn btn-outline btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                PDF
            </a>
            <a href="{{ route('admin.laporan.bulanan.excel', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-primary btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Excel
            </a>
        </div>
    </div>

    {{-- STAT CARDS --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card p-5 border-l-4 border-emerald-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Pemasukan</p>
            <p class="text-xl font-bold text-emerald-600 mt-1">{{ rupiah($summary['total_pemasukan']) }}</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-blue-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Jumlah Transaksi</p>
            <p class="text-3xl font-bold text-blue-600 mt-1">{{ number_format($summary['total_transaksi']) }}</p>
        </div>
        @foreach([['tunai','Tunai','blue'],['transfer','Transfer','violet'],['qris','QRIS','amber']] as [$method, $label, $color])
            @php $m = $summary['by_method'][$method] ?? null; @endphp
            <div class="stat-card p-5">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">{{ $label }}</p>
                <p class="text-lg font-bold text-slate-700 mt-1">{{ rupiah($m?->total ?? 0) }}</p>
                <p class="text-xs text-slate-400">{{ $m?->count ?? 0 }} transaksi</p>
            </div>
        @endforeach
    </div>

    {{-- GRAFIK HARIAN --}}
    <div class="card p-6 mb-6">
        <h2 class="font-semibold text-slate-800 mb-4">Grafik Pemasukan Harian — {{ nama_bulan($bulan) }} {{ $tahun }}</h2>
        <div style="height: 220px;">
            <canvas id="chartHarian"></canvas>
        </div>
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Detail Transaksi</h3>
            <span class="text-sm text-slate-400">{{ $payments->total() }} transaksi ditemukan</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="w-32">Tanggal</th>
                        <th>Siswa</th>
                        <th>Jenis Pembayaran</th>
                        <th class="text-center w-24">Metode</th>
                        <th class="text-right w-32">Jumlah</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $bayar)
                        <tr>
                            <td class="text-sm text-slate-600">{{ $bayar->payment_date?->format('d/m/Y H:i') }}</td>
                            <td>
                                <p class="font-semibold text-slate-800 text-sm">{{ $bayar->student?->name }}</p>
                                <p class="text-xs text-slate-400 font-mono">{{ $bayar->student?->nis }} · {{ $bayar->student?->class?->name }}</p>
                            </td>
                            <td class="text-sm text-slate-600">{{ $bayar->bill?->paymentType?->name ?? '—' }}</td>
                            <td class="text-center"><span class="badge badge-info text-xs">{{ $bayar->payment_method_label }}</span></td>
                            <td class="text-right font-bold text-emerald-600">{{ rupiah($bayar->amount_paid) }}</td>
                            <td class="text-sm text-slate-500">{{ $bayar->processor?->name }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-slate-400">Tidak ada transaksi pada bulan ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="px-6 py-4 border-t border-slate-100"><x-pagination :paginator="$payments"/></div>
        @endif
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
    new Chart(document.getElementById('chartHarian').getContext('2d'), {
        type: 'bar',
        data: {
            labels:   @json($summary['daily_labels']),
            datasets: [{
                label: 'Pemasukan',
                data: @json($summary['daily_amounts']),
                backgroundColor: 'rgba(59,130,246,0.75)',
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => ' Rp ' + c.raw.toLocaleString('id-ID') } } },
            scales: {
                y: { beginAtZero: true, ticks: { callback: (v) => v >= 1000000 ? (v/1000000).toFixed(1)+'jt' : v.toLocaleString('id-ID') }, grid: { color: 'rgba(0,0,0,0.04)' } },
                x: { grid: { display: false } }
            }
        }
    });
    </script>
    @endpush
</x-app-layout>
