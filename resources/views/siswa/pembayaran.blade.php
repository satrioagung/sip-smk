<x-app-layout>
    <x-slot name="title">Riwayat Pembayaran</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Riwayat Pembayaran</h1>
            <p class="text-slate-500 text-sm mt-0.5">Histori seluruh transaksi pembayaran Anda</p>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card mb-5 p-4">
        <form method="GET" action="{{ route('siswa.pembayaran') }}" class="flex flex-col sm:flex-row gap-3 items-end">
            <div class="flex-1">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-input" max="{{ date('Y-m-d') }}">
            </div>
            <div class="flex-1">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-input" max="{{ date('Y-m-d') }}">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('dari') || request('sampai'))
                <a href="{{ route('siswa.pembayaran') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>

    {{-- DAFTAR PEMBAYARAN --}}
    <div class="card overflow-hidden">
        @forelse($pembayaran as $bayar)
            <div class="p-5 border-b border-slate-100 last:border-b-0 hover:bg-slate-50/60 transition-colors">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    {{-- Icon metode --}}
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        @if($bayar->payment_method === 'tunai')
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        @elseif($bayar->payment_method === 'transfer')
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        @else
                            <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        @endif
                    </div>

                    {{-- Detail --}}
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-800 text-sm">{{ $bayar->bill?->paymentType?->name ?? '-' }}</p>
                        <div class="flex flex-wrap gap-x-3 text-xs text-slate-400 mt-0.5">
                            <span class="font-mono">{{ $bayar->payment_number }}</span>
                            <span>{{ $bayar->payment_date?->format('d/m/Y H:i') }}</span>
                            <span class="badge badge-info text-xs">{{ $bayar->payment_method_label }}</span>
                        </div>
                        @if($bayar->notes)
                            <p class="text-xs text-slate-400 mt-1 italic">{{ $bayar->notes }}</p>
                        @endif
                    </div>

                    {{-- Nominal + Aksi --}}
                    <div class="sm:text-right flex-shrink-0 flex sm:flex-col items-center sm:items-end gap-3 sm:gap-1">
                        <p class="font-bold text-emerald-600 text-lg">{{ rupiah($bayar->amount_paid) }}</p>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.pembayaran.kwitansi', $bayar->id) }}"
                               target="_blank"
                               class="btn btn-sm btn-outline text-xs py-1 px-3 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Struk
                            </a>
                            <a href="{{ route('admin.pembayaran.download-kwitansi', ['payment' => $bayar->id, 'format' => 'a4']) }}"
                               class="btn btn-sm btn-primary text-xs py-1 px-3 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="py-16 text-center">
                <svg class="w-14 h-14 mx-auto text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <p class="text-slate-500 font-semibold">Belum ada riwayat pembayaran</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($pembayaran->hasPages())
        <div class="mt-4"><x-pagination :paginator="$pembayaran"/></div>
    @endif
</x-app-layout>
