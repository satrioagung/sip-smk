<x-app-layout>
    <x-slot name="title">Dashboard Admin</x-slot>

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
            <p class="text-slate-500 text-sm mt-0.5">
                Selamat datang, <span class="font-semibold text-slate-700">{{ auth()->user()->name }}</span>!
                · {{ tanggal_indo(now(), true) }}
            </p>
        </div>
        @if(isset($currentInstitution))
            <div class="flex items-center gap-2 px-3 py-2 bg-blue-50 rounded-xl border border-blue-100 w-fit">
                <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span class="text-sm font-semibold text-blue-700">{{ $currentInstitution->name }}</span>
            </div>
        @endif
    </div>

    {{-- ===== STAT CARDS ===== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- Siswa Aktif --}}
        <div class="stat-card p-5 border-l-4 border-blue-500 group hover:shadow-lg transition-all hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Siswa Aktif</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($stats['total_siswa']) }}</p>
                    <p class="text-xs text-blue-500 font-medium mt-1">{{ $stats['total_kelas'] ?? 0 }} kelas</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Pemasukan Bulan Ini --}}
        <div class="stat-card p-5 border-l-4 border-emerald-500 group hover:shadow-lg transition-all hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Pemasukan Bulan Ini</p>
                    <p class="text-xl font-bold text-emerald-600 mt-1 truncate">{{ rupiah($stats['pendapatan_bulan_ini']) }}</p>
                    <p class="text-xs text-slate-400 mt-1">Hari ini: {{ rupiah($stats['pendapatan_hari_ini']) }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-100 transition-colors">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Tunggakan --}}
        <div class="stat-card p-5 border-l-4 border-red-500 group hover:shadow-lg transition-all hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Tunggakan</p>
                    <p class="text-xl font-bold text-red-600 mt-1 truncate">{{ rupiah($stats['total_tunggakan_nominal']) }}</p>
                    <p class="text-xs text-red-400 mt-1">{{ number_format($stats['tunggakan']) }} tagihan</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-red-50 flex items-center justify-center flex-shrink-0 group-hover:bg-red-100 transition-colors">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Pembayaran Hari Ini --}}
        <div class="stat-card p-5 border-l-4 border-violet-500 group hover:shadow-lg transition-all hover:-translate-y-0.5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Transaksi Hari Ini</p>
                    <p class="text-3xl font-bold text-violet-600 mt-1">{{ number_format($stats['transaksi_hari_ini'] ?? 0) }}</p>
                    <p class="text-xs text-slate-400 mt-1">pembayaran</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-violet-50 flex items-center justify-center flex-shrink-0 group-hover:bg-violet-100 transition-colors">
                    <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== GRAFIK ===== --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6">

        {{-- Bar Chart: Pemasukan 6 Bulan --}}
        <div class="xl:col-span-2 card p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-semibold text-slate-800">Tren Pemasukan</h2>
                    <p class="text-xs text-slate-400">6 bulan terakhir</p>
                </div>
                <a href="{{ route('admin.laporan.index') }}" class="text-xs text-blue-600 hover:underline font-medium">Laporan Lengkap →</a>
            </div>
            <div style="height:220px;"><canvas id="chartPemasukan"></canvas></div>
        </div>

        {{-- Doughnut: Status Siswa --}}
        <div class="card p-5">
            <div class="mb-4">
                <h2 class="font-semibold text-slate-800">Status Tagihan</h2>
                <p class="text-xs text-slate-400">Bulan {{ nama_bulan(date('m')) }}</p>
            </div>
            <div style="height:170px;"><canvas id="chartStatus"></canvas></div>
            {{-- Legenda manual --}}
            <div class="mt-4 space-y-2">
                @php
                    $chartItems = [
                        ['Lunas',         $stats['lunas_bulan_ini'],   '#10b981'],
                        ['Belum Bayar',   $stats['tagihan_bulan_ini'] - $stats['lunas_bulan_ini'] - ($stats['sebagian_bulan_ini'] ?? 0), '#3b82f6'],
                        ['Bayar Sebagian',$stats['sebagian_bulan_ini'] ?? 0, '#f59e0b'],
                    ];
                @endphp
                @foreach($chartItems as [$label, $val, $color])
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full flex-shrink-0" style="background:{{ $color }};"></div>
                            <span class="text-slate-600">{{ $label }}</span>
                        </div>
                        <span class="font-bold text-slate-800">{{ number_format(max(0, $val)) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===== TABEL KILAT ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Pembayaran Terbaru --}}
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800">Pembayaran Terbaru</h3>
                <a href="{{ route('admin.pembayaran.index') }}" class="text-xs text-blue-600 hover:underline font-medium">Lihat Semua →</a>
            </div>
            <div>
                @forelse($pembayaranTerbaru as $bayar)
                    <div class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 transition-colors group">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center flex-shrink-0 text-white text-xs font-bold">
                            {{ strtoupper(substr($bayar->student?->name ?? 'S', 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $bayar->student?->name ?? '-' }}</p>
                            <p class="text-xs text-slate-400">{{ $bayar->bill?->paymentType?->name }} · {{ $bayar->payment_date?->format('d/m H:i') }}</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-sm font-bold text-emerald-600">{{ rupiah($bayar->amount_paid) }}</p>
                            <span class="text-xs text-slate-400">{{ $bayar->payment_method_label }}</span>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center">
                        <svg class="w-10 h-10 mx-auto text-slate-200 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        <p class="text-sm text-slate-400">Belum ada pembayaran hari ini</p>
                    </div>
                @endforelse
            </div>
            @if($pembayaranTerbaru->isNotEmpty())
                <div class="px-5 py-3 border-t border-slate-100 bg-slate-50 text-right">
                    <span class="text-xs text-slate-400">Total hari ini: </span>
                    <span class="text-sm font-bold text-emerald-600">{{ rupiah($stats['pendapatan_hari_ini']) }}</span>
                </div>
            @endif
        </div>

        {{-- Siswa Tunggakan Terbesar --}}
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800">Tunggakan Terbesar</h3>
                <a href="{{ route('admin.laporan.tunggakan') }}" class="text-xs text-red-500 hover:underline font-medium">Lihat Semua →</a>
            </div>
            <div>
                @forelse($topTunggakan as $i => $item)
                    <div class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 transition-colors">
                        <div class="w-6 h-6 rounded-full {{ $i === 0 ? 'bg-red-500' : ($i === 1 ? 'bg-orange-400' : 'bg-amber-300') }} flex items-center justify-center text-white text-[10px] font-bold flex-shrink-0">
                            {{ $i + 1 }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $item->student_name }}</p>
                            <p class="text-xs text-slate-400">{{ $item->class_name }} · {{ $item->jumlah_tagihan }} tagihan</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-sm font-bold text-red-600">{{ rupiah($item->total_tunggakan) }}</p>
                            <a href="{{ route('admin.pembayaran.create', ['student_id' => $item->student_id]) }}"
                               class="text-xs text-blue-600 hover:underline">Bayar</a>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center">
                        <svg class="w-10 h-10 mx-auto text-slate-200 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm text-slate-400">Tidak ada tunggakan aktif 🎉</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
    // ---- Bar Chart: Pemasukan 6 Bulan ----
    new Chart(document.getElementById('chartPemasukan').getContext('2d'), {
        type: 'bar',
        data: {
            labels:   @json($chartPemasukan['labels']),
            datasets: [{
                label:           'Pemasukan',
                data:            @json($chartPemasukan['amounts']),
                backgroundColor: @json($chartPemasukan['amounts']).map((v,i) => i === @json($chartPemasukan['amounts']).length-1 ? '#059669' : '#93c5fd'),
                borderRadius:    8,
                borderSkipped:   false,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display:false }, tooltip: { callbacks: { label: c => ' Rp ' + c.raw.toLocaleString('id-ID') } } },
            scales: {
                y: { beginAtZero:true, ticks: { callback: v => v>=1000000?(v/1000000).toFixed(1)+'jt':v.toLocaleString('id-ID') }, grid: { color:'rgba(0,0,0,0.04)' } },
                x: { grid: { display:false } }
            }
        }
    });

    // ---- Doughnut: Status Tagihan ----
    new Chart(document.getElementById('chartStatus').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Lunas','Belum Bayar','Bayar Sebagian'],
            datasets: [{
                data: [{{ $stats['lunas_bulan_ini'] }}, {{ max(0, $stats['tagihan_bulan_ini'] - $stats['lunas_bulan_ini'] - ($stats['sebagian_bulan_ini'] ?? 0)) }}, {{ $stats['sebagian_bulan_ini'] ?? 0 }}],
                backgroundColor: ['#10b981','#3b82f6','#f59e0b'],
                borderWidth: 3, borderColor: '#fff', hoverOffset: 6,
            }]
        },
        options: {
            responsive:true, maintainAspectRatio:false, cutout:'68%',
            plugins: { legend:{ display:false }, tooltip:{ callbacks:{ label: c => ' '+c.label+': '+c.raw+' tagihan' } } }
        }
    });
    </script>
    @endpush
</x-app-layout>
