<x-app-layout>
    <x-slot name="title">Kwitansi #{{ $payment->payment_number }}</x-slot>

    <div class="flex items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.pembayaran.index') }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Kwitansi Berhasil Dibuat</h1>
                <p class="text-slate-500 text-sm mt-0.5">No. Kwitansi: <span class="font-mono font-bold text-slate-700">{{ $payment->payment_number }}</span></p>
            </div>
        </div>

        {{-- Tombol Download --}}
        <div class="flex gap-2" x-data="{ format: 'a4' }">
            <select x-model="format" class="form-select w-40">
                <option value="a4">A4 (PDF)</option>
                <option value="thermal-80">Thermal 80mm</option>
                <option value="thermal-58">Thermal 58mm</option>
            </select>
            <a :href="`{{ route('admin.pembayaran.download-kwitansi', $payment->id) }}?format=` + format"
               target="_blank"
               class="btn btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                </svg>
                Cetak / Download
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-5">
            <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-emerald-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Preview Kwitansi A4 --}}
        <div class="lg:col-span-3">
            <div class="card overflow-hidden shadow-xl">
                {{-- Mock A4 Preview --}}
                <div class="bg-white p-8 min-h-[600px] font-sans" style="color: #1e293b;">

                    {{-- Header --}}
                    <div class="flex items-start justify-between border-b-2 pb-5 mb-6"
                         style="border-color: {{ $template?->primary_color ?? '#1e40af' }};">
                        <div class="flex items-center gap-4">
                            @if($payment->institution?->logo_path)
                                <img src="{{ asset('storage/' . $payment->institution->logo_path) }}"
                                     alt="Logo" class="w-14 h-14 object-contain">
                            @else
                                <div class="w-14 h-14 rounded-xl flex items-center justify-center"
                                     style="background-color: {{ $template?->primary_color ?? '#1e40af' }}1a;">
                                    <svg class="w-7 h-7" style="color: {{ $template?->primary_color ?? '#1e40af' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                            @endif
                            <div>
                                <h2 class="text-lg font-bold" style="color: {{ $template?->primary_color ?? '#1e40af' }};">
                                    {{ $payment->institution?->name }}
                                </h2>
                                @if($payment->institution?->address)
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $payment->institution->address }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-400 uppercase tracking-widest font-semibold">Kwitansi</p>
                            <p class="text-base font-bold font-mono" style="color: {{ $template?->primary_color ?? '#1e40af' }};">
                                {{ $payment->payment_number }}
                            </p>
                            <p class="text-xs text-slate-500 mt-1">{{ tanggal_indo($payment->payment_date) }}</p>
                        </div>
                    </div>

                    {{-- Info Siswa --}}
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="p-4 bg-slate-50 rounded-xl">
                            <p class="text-xs text-slate-400 font-semibold uppercase mb-2">Data Siswa</p>
                            <div class="space-y-1.5 text-sm">
                                <div class="flex gap-2"><span class="text-slate-500 w-16 flex-shrink-0">Nama</span><span class="font-semibold text-slate-800">{{ $payment->student?->name }}</span></div>
                                <div class="flex gap-2"><span class="text-slate-500 w-16 flex-shrink-0">NIS</span><span class="font-mono text-slate-700">{{ $payment->student?->nis }}</span></div>
                                <div class="flex gap-2"><span class="text-slate-500 w-16 flex-shrink-0">Kelas</span><span class="text-slate-700">{{ $payment->student?->class?->name ?? '—' }}</span></div>
                            </div>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-xl">
                            <p class="text-xs text-slate-400 font-semibold uppercase mb-2">Detail Tagihan</p>
                            <div class="space-y-1.5 text-sm">
                                <div class="flex gap-2"><span class="text-slate-500 w-20 flex-shrink-0">Jenis</span><span class="font-semibold text-slate-800">{{ $payment->bill?->paymentType?->name }}</span></div>
                                <div class="flex gap-2"><span class="text-slate-500 w-20 flex-shrink-0">Periode</span><span class="text-slate-700">{{ $payment->bill?->month ? $payment->bill->month_name . ' ' . $payment->bill->year : 'Tahun ' . $payment->bill?->year }}</span></div>
                                <div class="flex gap-2"><span class="text-slate-500 w-20 flex-shrink-0">Total</span><span class="text-slate-700">{{ rupiah($payment->bill?->total_amount) }}</span></div>
                            </div>
                        </div>
                    </div>

                    {{-- Tabel Transaksi --}}
                    <table class="w-full text-sm mb-6">
                        <thead>
                            <tr style="background-color: {{ $template?->primary_color ?? '#1e40af' }}; color: white;">
                                <th class="px-4 py-3 text-left rounded-l-lg">Keterangan</th>
                                <th class="px-4 py-3 text-right">Jumlah Tagihan</th>
                                <th class="px-4 py-3 text-right rounded-r-lg">Dibayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-slate-100">
                                <td class="px-4 py-3 text-slate-700">
                                    {{ $payment->bill?->paymentType?->name }}
                                    @if($payment->bill?->month)
                                        — {{ $payment->bill->month_name }} {{ $payment->bill->year }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-slate-600">{{ rupiah($payment->bill?->total_amount) }}</td>
                                <td class="px-4 py-3 text-right font-bold" style="color: {{ $template?->primary_color ?? '#1e40af' }};">
                                    {{ rupiah($payment->amount_paid) }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" class="px-4 py-3 text-right font-semibold text-slate-600">Kembalian</td>
                                <td class="px-4 py-3 text-right font-bold text-emerald-600">{{ rupiah($payment->change_amount) }}</td>
                            </tr>
                        </tfoot>
                    </table>

                    {{-- Info Kasir & Metode --}}
                    <div class="flex items-end justify-between">
                        <div class="text-sm">
                            <p class="text-slate-500 text-xs">Metode Pembayaran</p>
                            <p class="font-bold text-slate-800">{{ $payment->payment_method_label }}</p>
                            @if($payment->reference_number)
                                <p class="text-xs text-slate-400 mt-0.5 font-mono">Ref: {{ $payment->reference_number }}</p>
                            @endif
                            @if($payment->bank_name)
                                <p class="text-xs text-slate-400">{{ $payment->bank_name }}</p>
                            @endif
                        </div>

                        {{-- TTD Kasir --}}
                        <div class="text-center text-sm">
                            <div class="w-28 h-16 border-b border-slate-300 mb-1"></div>
                            <p class="text-slate-500 text-xs">Kasir / Bendahara</p>
                            <p class="font-semibold text-slate-700">{{ $payment->processor?->name }}</p>
                        </div>
                    </div>

                    {{-- Footer --}}
                    @if($template?->footer_text)
                        <div class="mt-5 pt-4 border-t border-slate-200 text-center">
                            <p class="text-xs text-slate-400">{{ $template->footer_text }}</p>
                        </div>
                    @else
                        <div class="mt-5 pt-4 border-t border-slate-200 text-center">
                            <p class="text-xs text-slate-400">Terima kasih atas pembayaran Anda. Simpan kwitansi ini sebagai bukti pembayaran yang sah.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Info & Aksi --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Ringkasan --}}
            <div class="card p-5 space-y-3">
                <h3 class="font-semibold text-slate-800">Ringkasan Transaksi</h3>
                @php $rows = [
                    ['label' => 'No. Kwitansi', 'value' => $payment->payment_number, 'mono' => true],
                    ['label' => 'Tanggal',       'value' => tanggal_indo($payment->payment_date)],
                    ['label' => 'Metode',         'value' => $payment->payment_method_label],
                    ['label' => 'Jumlah Dibayar', 'value' => rupiah($payment->amount_paid), 'bold' => true, 'green' => true],
                    ['label' => 'Kembalian',       'value' => rupiah($payment->change_amount)],
                    ['label' => 'Kasir',           'value' => $payment->processor?->name],
                ]; @endphp
                @foreach($rows as $row)
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-500">{{ $row['label'] }}</span>
                        <span class="{{ ($row['mono'] ?? false) ? 'font-mono' : '' }} {{ ($row['bold'] ?? false) ? 'font-bold text-lg' : 'font-medium' }} {{ ($row['green'] ?? false) ? 'text-emerald-600' : 'text-slate-800' }}">
                            {{ $row['value'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Status Tagihan Setelah Bayar --}}
            <div class="card p-5">
                <h3 class="font-semibold text-slate-800 mb-3">Status Tagihan</h3>
                @php
                    $bill = $payment->bill;
                    $totalPaid = $bill?->payments()->sum('amount_paid') ?? 0;
                    $remaining = max(0, ($bill?->total_amount ?? 0) - $totalPaid);
                    $pct = $bill?->total_amount > 0 ? min(100, ($totalPaid / $bill->total_amount) * 100) : 0;
                @endphp
                <div class="mb-2 text-xs flex justify-between text-slate-500">
                    <span>Progress</span><span>{{ number_format($pct, 0) }}%</span>
                </div>
                <div class="h-3 rounded-full bg-slate-100 overflow-hidden mb-3">
                    <div class="h-full rounded-full" style="width: {{ $pct }}%; background: {{ $pct >= 100 ? '#10b981' : '#f59e0b' }};"></div>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Sisa Tagihan</span>
                    <span class="font-bold {{ $remaining > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                        {{ $remaining > 0 ? rupiah($remaining) : 'LUNAS ✓' }}
                    </span>
                </div>
            </div>

            {{-- Aksi Lanjutan --}}
            <div class="card p-5 space-y-3">
                <h3 class="font-semibold text-slate-800 mb-1">Aksi Selanjutnya</h3>
                @if($remaining > 0)
                    <a href="{{ route('admin.pembayaran.create', ['tagihan_id' => $payment->bill_id]) }}" class="w-full btn btn-outline text-sm justify-center">
                        Bayar Sisa Cicilan
                    </a>
                @endif
                <a href="{{ route('admin.tagihan.show', $payment->bill_id) }}" class="w-full btn btn-outline text-sm justify-center">
                    Lihat Detail Tagihan
                </a>
                <a href="{{ route('admin.siswa.show', $payment->student_id) }}" class="w-full btn btn-outline text-sm justify-center">
                    Profil Siswa
                </a>
                <a href="{{ route('admin.pembayaran.create') }}" class="w-full btn btn-outline text-sm justify-center">
                    Input Pembayaran Baru
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
