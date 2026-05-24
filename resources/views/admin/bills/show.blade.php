<x-app-layout>
    <x-slot name="title">Detail Tagihan #{{ $bill->bill_number }}</x-slot>

    {{-- HEADER --}}
    <div class="flex items-start gap-4 mb-6">
        <a href="{{ route('admin.tagihan.index') }}"
           class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 shadow-sm transition-all flex-shrink-0 mt-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl font-bold text-slate-800">Tagihan #{{ $bill->bill_number }}</h1>
                <span class="badge {{ $bill->status_badge_class }} text-sm">{{ $bill->status_label }}</span>
            </div>
            <p class="text-slate-500 text-sm mt-0.5">
                {{ $bill->paymentType?->name }} ·
                @if($bill->month)
                    {{ $bill->month_name }} {{ $bill->year }}
                @else
                    Tahun {{ $bill->year }}
                @endif
                · Jatuh Tempo: <span class="{{ now() > $bill->due_date && $bill->status !== 'lunas' ? 'text-red-600 font-semibold' : '' }}">{{ tanggal_indo($bill->due_date) }}</span>
            </p>
        </div>
        <div class="flex gap-2 flex-shrink-0">
            @if($bill->status !== 'lunas' && $bill->status !== 'dibatalkan')
                <a href="{{ route('admin.pembayaran.create', ['tagihan_id' => $bill->id]) }}" class="btn btn-primary btn-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                    </svg>
                    Catat Pembayaran
                </a>
            @endif
            @if(!$bill->payments()->exists() && $bill->status !== 'dibatalkan')
                <form method="POST" action="{{ route('admin.tagihan.destroy', $bill->id) }}"
                      onsubmit="return confirm('Batalkan tagihan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-sm text-red-500 hover:bg-red-50 border-red-200">
                        Batalkan Tagihan
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4"><x-alert type="success" :message="session('success')" /></div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- KIRI: Info Tagihan --}}
        <div class="space-y-5">

            {{-- Kartu Siswa --}}
            <div class="card p-5">
                <h3 class="font-semibold text-slate-800 mb-4">Informasi Siswa</h3>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                        @if($bill->student?->photo_path)
                            <img src="{{ asset('storage/' . $bill->student->photo_path) }}" class="w-full h-full rounded-full object-cover">
                        @else
                            <span class="text-lg font-bold text-blue-600">{{ strtoupper(substr($bill->student?->name ?? 'S', 0, 1)) }}</span>
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('admin.siswa.show', $bill->student_id) }}" class="font-bold text-slate-800 hover:text-blue-600">
                            {{ $bill->student?->name ?? '—' }}
                        </a>
                        <p class="text-xs font-mono text-slate-400">NIS: {{ $bill->student?->nis }}</p>
                        @if($bill->student?->class)
                            <span class="badge badge-info text-xs">Kelas {{ $bill->student->class->name }}</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Rincian Tagihan --}}
            <div class="card p-5">
                <h3 class="font-semibold text-slate-800 mb-4">Rincian Tagihan</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Jenis Pembayaran</span>
                        <span class="font-medium text-slate-800">{{ $bill->paymentType?->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tahun Ajaran</span>
                        <span class="text-slate-700">{{ $bill->schoolYear?->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Periode</span>
                        <span class="text-slate-700">
                            @if($bill->month){{ $bill->month_name }} @endif{{ $bill->year }}
                        </span>
                    </div>
                    <div class="border-t border-slate-100 pt-3">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Nominal Tagihan</span>
                            <span class="text-slate-700">{{ rupiah($bill->amount) }}</span>
                        </div>
                        @if($bill->discount > 0)
                            <div class="flex justify-between mt-1.5">
                                <span class="text-emerald-600">Diskon</span>
                                <span class="text-emerald-600">- {{ rupiah($bill->discount) }}</span>
                            </div>
                        @endif
                        @if($bill->fine > 0)
                            <div class="flex justify-between mt-1.5">
                                <span class="text-red-500">Denda</span>
                                <span class="text-red-500">+ {{ rupiah($bill->fine) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between mt-2 pt-2 border-t border-slate-100">
                            <span class="font-bold text-slate-800">Total Tagihan</span>
                            <span class="font-bold text-slate-800 text-base">{{ rupiah($bill->total_amount) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status Pembayaran --}}
            @php
                $totalPaid      = $bill->payments->sum('amount_paid');
                $remaining      = max(0, $bill->total_amount - $totalPaid);
                $paidPercent    = $bill->total_amount > 0 ? min(100, ($totalPaid / $bill->total_amount) * 100) : 0;
            @endphp
            <div class="card p-5">
                <h3 class="font-semibold text-slate-800 mb-4">Status Pembayaran</h3>

                {{-- Progress Bar --}}
                <div class="mb-4">
                    <div class="flex justify-between text-xs text-slate-500 mb-1.5">
                        <span>Progress Pembayaran</span>
                        <span>{{ number_format($paidPercent, 0) }}%</span>
                    </div>
                    <div class="h-3 rounded-full bg-slate-100 overflow-hidden">
                        <div
                            class="h-full rounded-full transition-all duration-700"
                            style="width: {{ $paidPercent }}%; background: {{ $paidPercent >= 100 ? '#10b981' : ($paidPercent > 0 ? '#f59e0b' : '#e2e8f0') }};"
                        ></div>
                    </div>
                </div>

                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Sudah Dibayar</span>
                        <span class="font-bold text-emerald-600">{{ rupiah($totalPaid) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Sisa Tagihan</span>
                        <span class="font-bold {{ $remaining > 0 ? 'text-red-600' : 'text-slate-400' }}">{{ rupiah($remaining) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN: Riwayat Pembayaran --}}
        <div class="lg:col-span-2">
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-800">Riwayat Pembayaran</h3>
                </div>

                @forelse($bill->payments->sortByDesc('payment_date') as $bayar)
                    <div class="flex items-start gap-4 px-6 py-4 border-b border-slate-50 last:border-0">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-bold text-emerald-700 text-lg">{{ rupiah($bayar->amount_paid) }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $bayar->payment_number ?? '—' }} ·
                                        {{ tanggal_indo($bayar->payment_date) }} ·
                                        {{ $bayar->payment_method_label ?? 'Tunai' }}
                                    </p>
                                    @if($bayar->notes)
                                        <p class="text-xs text-slate-400 mt-1 italic">{{ $bayar->notes }}</p>
                                    @endif
                                </div>
                                <div class="text-right flex-shrink-0">
                                    @if(isset($bayar->id))
                                        <a href="{{ route('admin.pembayaran.kwitansi', $bayar->id) }}"
                                           class="btn btn-outline btn-sm text-xs"
                                           target="_blank">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                            </svg>
                                            Kwitansi
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-14 text-center">
                        <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <p class="text-slate-500 font-medium">Belum ada pembayaran</p>
                        @if($bill->status !== 'dibatalkan')
                            <a href="{{ route('admin.pembayaran.create', ['tagihan_id' => $bill->id]) }}"
                               class="btn btn-primary btn-sm mt-3">
                                Catat Pembayaran Sekarang
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
