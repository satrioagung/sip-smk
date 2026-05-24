<x-app-layout>
    <x-slot name="title">Daftar Tagihan</x-slot>

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Daftar Tagihan</h1>
            <p class="text-slate-500 text-sm mt-0.5">Kelola semua tagihan siswa lembaga ini</p>
        </div>
        <div class="flex gap-2 flex-wrap">
            <a href="{{ route('admin.tagihan.export', request()->query()) }}" class="btn btn-outline btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export
            </a>
            <a href="{{ route('admin.tagihan.generate') }}" class="btn btn-primary btn-sm" id="btnGenerateTagihan">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Generate Tagihan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4"><x-alert type="success" :message="session('success')" /></div>
    @endif
    @if(session('error'))
        <div class="mb-4"><x-alert type="error" :message="session('error')" /></div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-5">
        @php
            $statItems = [
                ['label' => 'Total', 'value' => $stats['total'], 'status' => '', 'color' => 'slate'],
                ['label' => 'Belum Bayar', 'value' => $stats['belum_bayar'], 'status' => 'belum_bayar', 'color' => 'blue'],
                ['label' => 'Bayar Sebagian', 'value' => $stats['sebagian'], 'status' => 'sebagian', 'color' => 'amber'],
                ['label' => 'Lunas', 'value' => $stats['lunas'], 'status' => 'lunas', 'color' => 'emerald'],
                ['label' => 'Terlambat', 'value' => $stats['terlambat'], 'status' => 'lewat_jatuh_tempo', 'color' => 'red'],
            ];
        @endphp
        @foreach($statItems as $stat)
            <a href="{{ route('admin.tagihan.index', array_merge(request()->except('status','page'), ['status' => $stat['status']])) }}"
               class="stat-card p-4 hover:shadow-md transition-all {{ request('status') === $stat['status'] ? 'ring-2 ring-' . $stat['color'] . '-400' : '' }}">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">{{ $stat['label'] }}</p>
                <p class="text-2xl font-bold text-slate-800 mt-0.5">{{ number_format($stat['value']) }}</p>
            </a>
        @endforeach
    </div>

    {{-- Info Tunggakan --}}
    @if($totalTunggakan > 0)
        <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-4.5 h-4.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-red-800 text-sm">Total Tunggakan Keseluruhan</p>
                <p class="text-red-600 font-bold text-lg">{{ rupiah($totalTunggakan) }}</p>
            </div>
        </div>
    @endif

    {{-- FILTER --}}
    <div class="card mb-5 p-4">
        <form method="GET" action="{{ route('admin.tagihan.index') }}" id="filterFormTagihan">
            <div class="grid grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-3">
                <div class="col-span-2">
                    <input type="text" name="cari" value="{{ request('cari') }}"
                           placeholder="Cari nama siswa, NIS, atau no. tagihan..."
                           class="form-input">
                </div>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="belum_bayar"       {{ request('status') === 'belum_bayar'       ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="sebagian"          {{ request('status') === 'sebagian'          ? 'selected' : '' }}>Bayar Sebagian</option>
                    <option value="lunas"             {{ request('status') === 'lunas'             ? 'selected' : '' }}>Lunas</option>
                    <option value="lewat_jatuh_tempo" {{ request('status') === 'lewat_jatuh_tempo' ? 'selected' : '' }}>Terlambat</option>
                    <option value="dibatalkan"        {{ request('status') === 'dibatalkan'        ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $kls)
                        <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>{{ $kls->name }}</option>
                    @endforeach
                </select>
                <select name="jenis_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Jenis</option>
                    @foreach($jenisList as $jenis)
                        <option value="{{ $jenis->id }}" {{ request('jenis_id') == $jenis->id ? 'selected' : '' }}>{{ $jenis->name }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <select name="bulan" class="form-select" onchange="this.form.submit()">
                        <option value="">Bulan</option>
                        @foreach(['Jan'=>1,'Feb'=>2,'Mar'=>3,'Apr'=>4,'Mei'=>5,'Jun'=>6,'Jul'=>7,'Agu'=>8,'Sep'=>9,'Okt'=>10,'Nov'=>11,'Des'=>12] as $label => $val)
                            <option value="{{ $val }}" {{ request('bulan') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="number" name="tahun" value="{{ request('tahun', date('Y')) }}"
                           class="form-input w-28" placeholder="Tahun" min="2020" max="2100">
                </div>
            </div>
            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                @if(request()->hasAny(['cari','status','kelas_id','jenis_id','bulan','tahun']))
                    <a href="{{ route('admin.tagihan.index') }}" class="btn btn-outline btn-sm">Reset Filter</a>
                @endif
            </div>
        </form>
    </div>

    {{-- TABEL TAGIHAN --}}
    <div class="card overflow-hidden">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="w-12">#</th>
                        <th>Siswa</th>
                        <th>Jenis Pembayaran</th>
                        <th class="w-28 text-center">Periode</th>
                        <th class="w-32 text-right">Nominal</th>
                        <th class="w-32 text-right">Sisa</th>
                        <th class="w-28 text-center">Jatuh Tempo</th>
                        <th class="w-28 text-center">Status</th>
                        <th class="w-24 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bills as $bill)
                        @php
                            $paid      = (float)($bill->payments_sum_amount_paid ?? 0);
                            $remaining = max(0, $bill->total_amount - $paid);
                            $isOverdue = $bill->status === 'lewat_jatuh_tempo' ||
                                         (in_array($bill->status, ['belum_bayar','sebagian']) && $bill->due_date < now());
                        @endphp
                        <tr class="{{ $isOverdue && $bill->status !== 'lunas' ? 'bg-red-50/40' : '' }}">
                            <td class="text-slate-400 text-xs">{{ $bills->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.siswa.show', $bill->student_id) }}"
                                       class="font-semibold text-slate-800 hover:text-blue-600 transition-colors text-sm truncate block max-w-[180px]">
                                        {{ $bill->student?->name ?? '—' }}
                                    </a>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <span class="text-xs font-mono text-slate-400">{{ $bill->student?->nis }}</span>
                                        @if($bill->student?->class)
                                            <span class="badge badge-info text-[10px] py-0">{{ $bill->student->class->name }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>
                                <p class="text-sm font-medium text-slate-700">{{ $bill->paymentType?->name ?? '—' }}</p>
                                <p class="text-[10px] text-slate-400 font-mono">{{ $bill->bill_number }}</p>
                            </td>

                            <td class="text-center text-sm text-slate-600">
                                @if($bill->month)
                                    {{ $bill->month_name }}<br><span class="text-xs text-slate-400">{{ $bill->year }}</span>
                                @else
                                    {{ $bill->year }}
                                @endif
                            </td>

                            <td class="text-right">
                                <span class="font-semibold text-slate-800">{{ rupiah($bill->total_amount) }}</span>
                                @if($bill->discount > 0)
                                    <p class="text-[10px] text-emerald-600">- {{ rupiah($bill->discount) }}</p>
                                @endif
                            </td>

                            <td class="text-right">
                                @if($bill->status === 'lunas')
                                    <span class="text-emerald-600 font-semibold text-sm">Lunas ✓</span>
                                @else
                                    <span class="font-bold {{ $isOverdue ? 'text-red-600' : 'text-slate-800' }}">
                                        {{ rupiah($remaining) }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <span class="text-sm {{ $isOverdue && $bill->status !== 'lunas' ? 'text-red-600 font-semibold' : 'text-slate-600' }}">
                                    {{ tanggal_singkat($bill->due_date) }}
                                </span>
                                @if($isOverdue && $bill->status !== 'lunas')
                                    <p class="text-[10px] text-red-500">Terlambat!</p>
                                @endif
                            </td>

                            <td class="text-center">
                                <span class="badge {{ $bill->status_badge_class }}">{{ $bill->status_label }}</span>
                            </td>

                            <td>
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('admin.tagihan.show', $bill->id) }}"
                                       class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-blue-600 transition-colors"
                                       title="Lihat detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    @if($bill->status !== 'lunas' && $bill->status !== 'dibatalkan')
                                        <a href="{{ route('admin.pembayaran.create', ['tagihan_id' => $bill->id]) }}"
                                           class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-emerald-50 hover:text-emerald-600 transition-colors"
                                           title="Catat pembayaran">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-14 text-center">
                                <p class="text-slate-400 font-medium">Tidak ada tagihan ditemukan</p>
                                <p class="text-slate-300 text-sm mt-0.5">Coba ubah filter atau buat tagihan baru</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bills->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                <x-pagination :paginator="$bills" />
            </div>
        @endif
    </div>
</x-app-layout>
