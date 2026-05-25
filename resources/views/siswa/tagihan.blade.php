<x-app-layout>
    <x-slot name="title">Tagihan Saya</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tagihan Saya</h1>
            <p class="text-slate-500 text-sm mt-0.5">Daftar tagihan SPP dan pembayaran lainnya</p>
        </div>
    </div>

    {{-- Filter Status --}}
    <div class="flex flex-wrap gap-2 mb-5">
        @foreach([
            [''                   , 'Semua'],
            ['belum_bayar'        , 'Belum Bayar'],
            ['sebagian'           , 'Bayar Sebagian'],
            ['lewat_jatuh_tempo'  , 'Terlambat'],
            ['lunas'              , 'Lunas'],
        ] as [$val, $label])
            <a href="{{ route('siswa.tagihan', ['status' => $val]) }}"
               class="px-4 py-2 rounded-xl text-sm font-medium border transition-all
                      {{ request('status', '') === $val
                         ? 'bg-blue-600 text-white border-blue-600'
                         : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:bg-slate-50' }}">
                {{ $label }}
                @if($val === '' && $totalCount > 0)
                    <span class="ml-1 bg-white/20 rounded-full px-1.5 py-0.5 text-xs">{{ $totalCount }}</span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- DAFTAR TAGIHAN --}}
    <div class="card overflow-hidden">
        @forelse($tagihan as $bill)
            @php
                $isOverdue  = $bill->status === 'lewat_jatuh_tempo';
                $isParsial  = $bill->status === 'sebagian';
                $isLunas    = $bill->status === 'lunas';
                $paid       = (float)($bill->payments_sum_amount_paid ?? 0);
                $remaining  = max(0, $bill->total_amount - $paid);
                $pct        = $bill->total_amount > 0 ? ($paid / $bill->total_amount * 100) : 0;
            @endphp
            <div class="p-5 border-b border-slate-100 last:border-b-0 hover:bg-slate-50/60 transition-colors {{ $isOverdue ? 'border-l-4 border-l-red-400' : '' }}">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    {{-- Icon --}}
                    <div class="w-11 h-11 rounded-xl flex-shrink-0 flex items-center justify-center
                                {{ $isLunas ? 'bg-emerald-100' : ($isOverdue ? 'bg-red-100' : 'bg-blue-100') }}">
                        @if($isLunas)
                            <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        @elseif($isOverdue)
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @else
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-semibold text-slate-800">{{ $bill->paymentType?->name }}</p>
                            <span class="badge {{ $bill->status_badge_class }} text-xs">{{ $bill->status_label }}</span>
                            @if($isOverdue)
                                <span class="badge badge-danger text-xs">
                                    {{ now()->diffInDays($bill->due_date) }} hari terlambat
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5">
                            @if($bill->month) Periode: {{ format_periode($bill->month, $bill->year) }} · @endif
                            Jatuh tempo: <span class="{{ $isOverdue ? 'text-red-500 font-medium' : '' }}">{{ tanggal_indo($bill->due_date) }}</span>
                        </p>
                        {{-- Progress bar --}}
                        @if(!$isLunas && $bill->total_amount > 0)
                            <div class="mt-2">
                                <div class="flex justify-between text-xs text-slate-400 mb-1">
                                    <span>Dibayar: {{ rupiah($paid) }}</span>
                                    <span>{{ number_format($pct, 0) }}%</span>
                                </div>
                                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all {{ $isOverdue ? 'bg-red-400' : 'bg-blue-500' }}"
                                         style="width: {{ $pct }}%;"></div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Nominal & Aksi --}}
                    <div class="sm:text-right flex-shrink-0">
                        <p class="font-bold text-slate-800 text-lg">{{ rupiah($bill->total_amount) }}</p>
                        @if(!$isLunas && $remaining > 0)
                            <p class="text-xs {{ $isOverdue ? 'text-red-500 font-medium' : 'text-amber-600' }}">Sisa: {{ rupiah($remaining) }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="py-16 text-center">
                <svg class="w-14 h-14 mx-auto text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-slate-500 font-semibold">Tidak ada tagihan ditemukan</p>
                <p class="text-slate-400 text-sm mt-1">{{ request('status') ? 'Coba filter lainnya.' : 'Semua tagihan Anda sudah lunas! 🎉' }}</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($tagihan->hasPages())
        <div class="mt-4"><x-pagination :paginator="$tagihan"/></div>
    @endif
</x-app-layout>
