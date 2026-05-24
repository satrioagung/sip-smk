<x-app-layout>
    <x-slot name="title">Riwayat Pembayaran</x-slot>

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Riwayat Pembayaran</h1>
            <p class="text-slate-500 text-sm mt-0.5">Semua transaksi pembayaran yang tercatat</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.pembayaran.export', request()->query()) }}" class="btn btn-outline btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export
            </a>
            <a href="{{ route('admin.pembayaran.create') }}" class="btn btn-primary btn-sm" id="btnCatatPembayaran">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Catat Pembayaran
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4"><x-alert type="success" :message="session('success')" /></div>
    @endif

    {{-- STATISTIK HARI INI --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <div class="stat-card p-5">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Transaksi Hari Ini</p>
            <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($statsHari['total']) }}</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-emerald-400">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Diterima</p>
            <p class="text-xl font-bold text-emerald-600 mt-1">{{ rupiah($statsHari['jumlah']) }}</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-blue-400">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Tunai</p>
            <p class="text-xl font-bold text-blue-600 mt-1">{{ rupiah($statsHari['tunai']) }}</p>
        </div>
        <div class="stat-card p-5 border-l-4 border-violet-400">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Transfer / QRIS</p>
            <p class="text-xl font-bold text-violet-600 mt-1">{{ rupiah($statsHari['transfer']) }}</p>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card mb-5 p-4">
        <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama siswa, NIS, no. kwitansi..." class="form-input pl-10">
            </div>
            <div class="flex gap-2">
                <input type="date" name="dari" value="{{ request('dari', date('Y-m-01')) }}" class="form-input w-36" title="Dari tanggal">
                <input type="date" name="sampai" value="{{ request('sampai', date('Y-m-d')) }}" class="form-input w-36" title="Sampai tanggal">
            </div>
            <select name="metode" class="form-select w-full sm:w-36" onchange="this.form.submit()">
                <option value="">Semua Metode</option>
                <option value="tunai"    {{ request('metode') === 'tunai'    ? 'selected' : '' }}>Tunai</option>
                <option value="transfer" {{ request('metode') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                <option value="qris"     {{ request('metode') === 'qris'     ? 'selected' : '' }}>QRIS</option>
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request()->hasAny(['cari','dari','sampai','metode']))
                <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>

    {{-- TABEL PEMBAYARAN --}}
    <div class="card overflow-hidden">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="w-12">#</th>
                        <th>Siswa</th>
                        <th>Tagihan</th>
                        <th class="w-24 text-center">Metode</th>
                        <th class="w-32 text-right">Jumlah</th>
                        <th class="w-36 text-center">Tanggal & Kasir</th>
                        <th class="w-24 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $bayar)
                        <tr>
                            <td class="text-slate-400 text-xs">{{ $payments->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-xs font-bold text-blue-600">{{ strtoupper(substr($bayar->student?->name ?? 'S', 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.siswa.show', $bayar->student_id) }}" class="font-semibold text-slate-800 hover:text-blue-600 text-sm transition-colors">
                                            {{ $bayar->student?->name }}
                                        </a>
                                        <p class="text-xs text-slate-400 font-mono">{{ $bayar->student?->nis }}</p>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <p class="text-sm font-medium text-slate-700">{{ $bayar->bill?->paymentType?->name ?? '—' }}</p>
                                <p class="text-[10px] font-mono text-slate-400">{{ $bayar->payment_number }}</p>
                            </td>

                            <td class="text-center">
                                @php
                                    $metodeBadge = match($bayar->payment_method) {
                                        'tunai'    => 'badge-info',
                                        'transfer' => 'badge-warning',
                                        'qris'     => 'badge-success',
                                        default    => 'badge-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $metodeBadge }} text-xs">{{ $bayar->payment_method_label }}</span>
                            </td>

                            <td class="text-right">
                                <span class="font-bold text-emerald-600 text-base">{{ rupiah($bayar->amount_paid) }}</span>
                                @if($bayar->change_amount > 0)
                                    <p class="text-xs text-slate-400">Kembalian: {{ rupiah($bayar->change_amount) }}</p>
                                @endif
                            </td>

                            <td class="text-center">
                                <p class="text-sm text-slate-700">{{ tanggal_singkat($bayar->payment_date) }}</p>
                                <p class="text-xs text-slate-400">{{ $bayar->processor?->name }}</p>
                            </td>

                            <td>
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('admin.pembayaran.kwitansi', $bayar->id) }}"
                                       class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-blue-600 transition-colors"
                                       title="Lihat Kwitansi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-14 text-center">
                                <p class="text-slate-400 font-medium">Tidak ada riwayat pembayaran</p>
                                <p class="text-slate-300 text-sm mt-0.5">Mulai catat pembayaran menggunakan tombol di atas</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                <x-pagination :paginator="$payments" />
            </div>
        @endif
    </div>
</x-app-layout>
