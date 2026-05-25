<x-app-layout>
    <x-slot name="title">Laporan & Analitik</x-slot>

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan & Analitik</h1>
            <p class="text-slate-500 text-sm mt-0.5">Ringkasan keuangan dan statistik lembaga</p>
        </div>
        {{-- Filter Tahun --}}
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex items-center gap-2">
            <label class="text-sm text-slate-600 font-medium">Tahun:</label>
            <select name="tahun" class="form-select w-28" onchange="this.form.submit()">
                @foreach($tahunList as $t)
                    <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- ===================== RINGKASAN CEPAT ===================== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Pemasukan Bulan Ini --}}
        <div class="stat-card p-5 border-l-4 border-emerald-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Pemasukan {{ nama_bulan(date('m')) }}</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ rupiah($bulanIni['total_pemasukan']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ $bulanIni['total_transaksi'] }} transaksi</p>
        </div>
        {{-- Tunggakan --}}
        <div class="stat-card p-5 border-l-4 border-red-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Tunggakan</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ rupiah($totalTunggakan) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ number_format($totalTunggakanCount) }} tagihan belum lunas</p>
        </div>
        {{-- Tagihan Lunas --}}
        <div class="stat-card p-5 border-l-4 border-blue-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Lunas Bulan Ini</p>
            @php $lunas = $bulanIni['bill_stats']['lunas'] ?? null; @endphp
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ number_format($lunas?->count ?? 0) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">tagihan selesai</p>
        </div>
        {{-- Terlambat --}}
        <div class="stat-card p-5 border-l-4 border-amber-500">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Terlambat</p>
            @php $telat = $bulanIni['bill_stats']['lewat_jatuh_tempo'] ?? null; @endphp
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ number_format($telat?->count ?? 0) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">tagihan melewati jatuh tempo</p>
        </div>
    </div>

    {{-- ===================== GRAFIK ===================== --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">

        {{-- Bar Chart: Pemasukan Per Bulan --}}
        <div class="xl:col-span-2 card p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="font-semibold text-slate-800">Pemasukan Per Bulan</h2>
                    <p class="text-xs text-slate-400">Tahun {{ $tahun }}</p>
                </div>
                <span class="text-xs text-slate-400 bg-slate-100 px-2 py-1 rounded-full">
                    Total: <strong class="text-slate-700">{{ rupiah(array_sum($chartBulanan['amounts'])) }}</strong>
                </span>
            </div>
            <div class="relative" style="height: 260px;">
                <canvas id="chartBulanan"></canvas>
            </div>
        </div>

        {{-- Pie Chart: Status Tagihan --}}
        <div class="card p-6">
            <div class="mb-5">
                <h2 class="font-semibold text-slate-800">Status Tagihan</h2>
                <p class="text-xs text-slate-400">Keseluruhan semua periode</p>
            </div>
            <div class="relative" style="height: 200px;">
                <canvas id="chartStatus"></canvas>
            </div>
            {{-- Legenda --}}
            <div class="mt-4 space-y-2">
                @php
                    $statusColors = ['#10b981','#f59e0b','#3b82f6','#ef4444','#94a3b8'];
                @endphp
                @foreach($chartStatus['labels'] as $i => $label)
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full" style="background:{{ $statusColors[$i] }};"></div>
                            <span class="text-slate-600">{{ $label }}</span>
                        </div>
                        <span class="font-bold text-slate-800">{{ number_format($chartStatus['data'][$i]) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===================== NAVIGASI LAPORAN ===================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @php
            $laporanNav = [
                [
                    'title'  => 'Laporan Harian',
                    'desc'   => 'Transaksi per hari dengan detail',
                    'route'  => route('admin.laporan.harian'),
                    'icon'   => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                    'color'  => 'bg-blue-100 text-blue-600',
                ],
                [
                    'title'  => 'Laporan Bulanan',
                    'desc'   => 'Ringkasan sebulan lengkap',
                    'route'  => route('admin.laporan.bulanan'),
                    'icon'   => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                    'color'  => 'bg-violet-100 text-violet-600',
                ],
                [
                    'title'  => 'Laporan Tunggakan',
                    'desc'   => 'Tagihan belum & terlambat bayar',
                    'route'  => route('admin.laporan.tunggakan'),
                    'icon'   => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
                    'color'  => 'bg-red-100 text-red-600',
                ],
                [
                    'title'  => 'Rekap Pemasukan',
                    'desc'   => 'Rentang tanggal bebas + export',
                    'route'  => route('admin.laporan.rekap'),
                    'icon'   => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z',
                    'color'  => 'bg-emerald-100 text-emerald-600',
                ],
            ];
        @endphp

        @foreach($laporanNav as $nav)
            <a href="{{ $nav['route'] }}"
               class="card p-5 hover:shadow-lg transition-all group flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl {{ $nav['color'] }} flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $nav['icon'] }}"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-slate-800 text-sm">{{ $nav['title'] }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $nav['desc'] }}</p>
                </div>
            </a>
        @endforeach
    </div>

    {{-- ===================== TABEL PEMASUKAN BULANAN ===================== --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">Ringkasan Per Bulan — Tahun {{ $tahun }}</h3>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="w-12">Bln</th>
                        <th>Bulan</th>
                        <th class="text-right">Transaksi</th>
                        <th class="text-right">Total Pemasukan</th>
                        <th class="text-center w-40">Progress Grafik</th>
                    </tr>
                </thead>
                <tbody>
                    @php $maxAmount = max($chartBulanan['amounts'] ?: [1]); @endphp
                    @foreach($chartBulanan['labels'] as $i => $bulanLabel)
                        @php
                            $amount  = $chartBulanan['amounts'][$i];
                            $count   = $chartBulanan['counts'][$i];
                            $isNow   = ($i + 1) === (int)date('m') && $tahun === (int)date('Y');
                            $pct     = $maxAmount > 0 ? ($amount / $maxAmount * 100) : 0;
                        @endphp
                        <tr class="{{ $isNow ? 'bg-emerald-50/40' : '' }}">
                            <td class="text-xs text-slate-400 font-mono">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="font-medium {{ $isNow ? 'text-emerald-700 font-bold' : 'text-slate-700' }}">
                                {{ nama_bulan($i + 1) }}
                                @if($isNow) <span class="text-xs bg-emerald-100 text-emerald-600 px-1.5 py-0.5 rounded-full ml-1">Sekarang</span> @endif
                            </td>
                            <td class="text-right text-slate-600">{{ number_format($count) }}</td>
                            <td class="text-right font-bold {{ $amount > 0 ? 'text-slate-800' : 'text-slate-300' }}">
                                {{ $amount > 0 ? rupiah($amount) : '—' }}
                            </td>
                            <td>
                                <div class="px-2">
                                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all"
                                             style="width: {{ $pct }}%; background: {{ $isNow ? '#10b981' : '#3b82f6' }};"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 font-bold">
                        <td colspan="2" class="text-right text-slate-600">Total Tahun {{ $tahun }}</td>
                        <td class="text-right">{{ number_format(array_sum($chartBulanan['counts'])) }}</td>
                        <td class="text-right text-emerald-700 text-base">{{ rupiah(array_sum($chartBulanan['amounts'])) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
    // ---- Bar Chart: Pemasukan Bulanan ----
    const ctxBulanan = document.getElementById('chartBulanan').getContext('2d');
    new Chart(ctxBulanan, {
        type: 'bar',
        data: {
            labels:   @json($chartBulanan['labels']),
            datasets: [{
                label:           'Pemasukan (Rp)',
                data:            @json($chartBulanan['amounts']),
                backgroundColor: 'rgba(59,130,246,0.8)',
                borderColor:     'rgba(59,130,246,1)',
                borderWidth:     1,
                borderRadius:    6,
                borderSkipped:   false,
            }]
        },
        options: {
            responsive:          true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ' Rp ' + ctx.raw.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (v) => 'Rp ' + (v/1000000 >= 1 ? (v/1000000).toFixed(1)+'jt' : v.toLocaleString('id-ID'))
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // ---- Pie Chart: Status Tagihan ----
    const ctxStatus = document.getElementById('chartStatus').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels:   @json($chartStatus['labels']),
            datasets: [{
                data:            @json($chartStatus['data']),
                backgroundColor: @json($chartStatus['colors']),
                borderWidth:     2,
                borderColor:     '#fff',
                hoverOffset:     8,
            }]
        },
        options: {
            responsive:          true,
            maintainAspectRatio: false,
            cutout:              '65%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ' ' + ctx.label + ': ' + ctx.raw.toLocaleString('id-ID') + ' tagihan'
                    }
                }
            }
        }
    });
    </script>
    @endpush
</x-app-layout>
