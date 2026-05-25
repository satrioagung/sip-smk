<x-app-layout>
    <x-slot name="title">Laporan Tunggakan</x-slot>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.laporan.index') }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Laporan Tunggakan</h1>
                <p class="text-slate-500 text-sm mt-0.5">Tagihan yang belum dan terlambat dibayar</p>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.laporan.tunggakan.pdf', request()->query()) }}" target="_blank" class="btn btn-outline btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                PDF
            </a>
            <a href="{{ route('admin.laporan.tunggakan.excel', request()->query()) }}" class="btn btn-primary btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Excel
            </a>
        </div>
    </div>

    {{-- Total Tunggakan Alert --}}
    @if($totalTunggakan > 0)
        <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="flex-1">
                <p class="font-semibold text-red-800">Total Tunggakan: <span class="text-xl">{{ rupiah($totalTunggakan) }}</span></p>
                <p class="text-sm text-red-600">dari {{ number_format($tagihan->count()) }} tagihan yang belum lunas</p>
            </div>
        </div>
    @endif

    {{-- FILTER --}}
    <div class="card mb-5 p-4">
        <form method="GET" action="{{ route('admin.laporan.tunggakan') }}">
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
                <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $kls)
                        <option value="{{ $kls->id }}" {{ ($filters['kelas_id'] ?? '') == $kls->id ? 'selected' : '' }}>{{ $kls->name }}</option>
                    @endforeach
                </select>
                <select name="payment_type_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Jenis</option>
                    @foreach($jenisList as $jenis)
                        <option value="{{ $jenis->id }}" {{ ($filters['payment_type_id'] ?? '') == $jenis->id ? 'selected' : '' }}>{{ $jenis->name }}</option>
                    @endforeach
                </select>
                <select name="month" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Bulan</option>
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" {{ ($filters['month'] ?? '') == $m ? 'selected' : '' }}>{{ nama_bulan($m) }}</option>
                    @endfor
                </select>
                <input type="number" name="year" value="{{ $filters['year'] ?? date('Y') }}" class="form-input" placeholder="Tahun" min="2020" max="2100">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Tunggakan</option>
                    <option value="belum_bayar"       {{ ($filters['status'] ?? '') === 'belum_bayar'       ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="sebagian"          {{ ($filters['status'] ?? '') === 'sebagian'          ? 'selected' : '' }}>Bayar Sebagian</option>
                    <option value="lewat_jatuh_tempo" {{ ($filters['status'] ?? '') === 'lewat_jatuh_tempo' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary btn-sm">Terapkan Filter</button>
                <a href="{{ route('admin.laporan.tunggakan') }}" class="btn btn-outline btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- RINGKASAN PER KELAS --}}
    @if($perKelas->isNotEmpty())
        <div class="card overflow-hidden mb-5">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="font-semibold text-slate-800">Ringkasan Tunggakan Per Kelas</h3>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th class="text-center w-28">Jml Siswa</th>
                            <th class="text-center w-28">Jml Tagihan</th>
                            <th class="text-right w-36">Total Tagihan</th>
                            <th class="text-right w-36">Sudah Bayar</th>
                            <th class="text-right w-36">Tunggakan</th>
                            <th class="w-32">Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($perKelas as $kls)
                            @php
                                $pct = $kls->total_tagihan > 0 ? ($kls->total_dibayar / $kls->total_tagihan * 100) : 0;
                            @endphp
                            <tr>
                                <td class="font-semibold text-slate-800">{{ $kls->class_name }}</td>
                                <td class="text-center text-slate-600">{{ $kls->jumlah_siswa }}</td>
                                <td class="text-center text-slate-600">{{ $kls->jumlah_tagihan }}</td>
                                <td class="text-right text-slate-600">{{ rupiah($kls->total_tagihan) }}</td>
                                <td class="text-right text-emerald-600">{{ rupiah($kls->total_dibayar) }}</td>
                                <td class="text-right font-bold text-red-600">{{ rupiah($kls->total_tunggakan) }}</td>
                                <td>
                                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full" style="width:{{ $pct }}%; background:#10b981;"></div>
                                    </div>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ number_format($pct, 0) }}% lunas</p>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- DAFTAR TAGIHAN TUNGGAKAN --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">Detail Tagihan Tunggakan</h3>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Siswa</th>
                        <th>Jenis Pembayaran</th>
                        <th class="text-center w-28">Periode</th>
                        <th class="text-right w-32">Tagihan</th>
                        <th class="text-right w-32">Tunggakan</th>
                        <th class="text-center w-28">Jatuh Tempo</th>
                        <th class="text-center w-28">Status</th>
                        <th class="text-center w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tagihan as $i => $bill)
                        @php
                            $paid      = (float)($bill->payments_sum_amount_paid ?? 0);
                            $remaining = max(0, $bill->total_amount - $paid);
                            $isOverdue = $bill->status === 'lewat_jatuh_tempo';
                        @endphp
                        <tr class="{{ $isOverdue ? 'bg-red-50/40' : '' }}">
                            <td class="text-xs text-slate-400">{{ $i + 1 }}</td>
                            <td>
                                <p class="font-semibold text-slate-800 text-sm">{{ $bill->student?->name }}</p>
                                <p class="text-xs text-slate-400 font-mono">{{ $bill->student?->nis }} · {{ $bill->student?->class?->name }}</p>
                            </td>
                            <td class="text-sm text-slate-600">{{ $bill->paymentType?->name }}</td>
                            <td class="text-center text-xs text-slate-600">
                                {{ $bill->month ? nama_bulan($bill->month) . ' ' . $bill->year : $bill->year }}
                            </td>
                            <td class="text-right text-slate-700">{{ rupiah($bill->total_amount) }}</td>
                            <td class="text-right font-bold {{ $isOverdue ? 'text-red-600' : 'text-amber-600' }}">{{ rupiah($remaining) }}</td>
                            <td class="text-center text-sm {{ $isOverdue ? 'text-red-600 font-semibold' : 'text-slate-600' }}">
                                {{ tanggal_singkat($bill->due_date) }}
                                @if($isOverdue)
                                    <p class="text-[10px] text-red-400">{{ now()->diffInDays($bill->due_date) }} hari lalu</p>
                                @endif
                            </td>
                            <td class="text-center"><span class="badge {{ $bill->status_badge_class }} text-xs">{{ $bill->status_label }}</span></td>
                            <td class="text-center">
                                <a href="{{ route('admin.pembayaran.create', ['tagihan_id' => $bill->id]) }}"
                                   class="btn btn-sm btn-outline text-xs py-1 px-2 text-emerald-600 hover:bg-emerald-50">
                                    Bayar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="py-12 text-center text-slate-400">Tidak ada tagihan tunggakan sesuai filter</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
