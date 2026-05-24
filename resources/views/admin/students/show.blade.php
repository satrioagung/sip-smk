<x-app-layout>
    <x-slot name="title">Profil Siswa: {{ $student->name }}</x-slot>

    {{-- Header --}}
    <div class="flex items-start gap-4 mb-6">
        <a href="{{ route('admin.siswa.index') }}"
           class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 transition-all shadow-sm flex-shrink-0 mt-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl font-bold text-slate-800">{{ $student->name }}</h1>
                @php
                    $statusBadge = match($student->status) {
                        'aktif'       => 'badge-success',
                        'lulus'       => 'badge-info',
                        'pindah'      => 'badge-warning',
                        'cuti'        => 'badge-secondary',
                        'dikeluarkan' => 'badge-danger',
                        default       => 'badge-secondary',
                    };
                @endphp
                <span class="badge {{ $statusBadge }}">{{ $student->status_label }}</span>
            </div>
            <p class="text-slate-500 text-sm mt-0.5">NIS: <span class="font-mono font-semibold text-slate-700">{{ $student->nis }}</span>
                @if($student->nisn) · NISN: <span class="font-mono">{{ $student->nisn }}</span>@endif
            </p>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
            <a href="{{ route('admin.siswa.edit', $student->id) }}" class="btn btn-primary btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Data
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4"><x-alert type="success" :message="session('success')" /></div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- =====================================================
             KOLOM KIRI: Profil & Info Siswa
        ===================================================== --}}
        <div class="space-y-5">

            {{-- Kartu Profil --}}
            <div class="card p-6 text-center">
                {{-- Foto --}}
                <div class="w-24 h-24 rounded-full mx-auto mb-4 overflow-hidden border-4 border-white shadow-md
                    {{ $student->gender === 'P' ? 'bg-pink-100' : 'bg-blue-100' }}">
                    @if($student->photo_path)
                        <img src="{{ asset('storage/' . $student->photo_path) }}" alt="{{ $student->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <span class="text-4xl font-bold {{ $student->gender === 'P' ? 'text-pink-400' : 'text-blue-400' }}">
                                {{ strtoupper(substr($student->name, 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </div>

                <h2 class="text-lg font-bold text-slate-800">{{ $student->name }}</h2>
                <p class="text-slate-500 text-sm">{{ $student->gender_label }}</p>

                @if($student->class)
                    <div class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 rounded-lg">
                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span class="text-sm font-semibold text-blue-700">Kelas {{ $student->class->name }}</span>
                    </div>
                @endif
            </div>

            {{-- Data Pribadi --}}
            <div class="card p-5">
                <h3 class="font-semibold text-slate-800 mb-4">Data Pribadi</h3>
                <div class="space-y-3 text-sm">
                    @php
                        $personalInfo = [
                            ['label' => 'Tempat, Tgl Lahir', 'value' =>
                                implode(', ', array_filter([$student->birth_place, $student->birth_date?->format('d/m/Y')]))
                                ?: '—'
                            ],
                            ['label' => 'Alamat', 'value' => $student->address ?? '—'],
                            ['label' => 'No. Telepon', 'value' => $student->phone ?? '—'],
                            ['label' => 'Tanggal Masuk', 'value' => $student->entry_date ? tanggal_indo($student->entry_date) : '—'],
                        ];
                    @endphp
                    @foreach($personalInfo as $info)
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-slate-400 flex-shrink-0 w-32">{{ $info['label'] }}</span>
                            <span class="text-slate-700 text-right">{{ $info['value'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Data Orang Tua --}}
            <div class="card p-5">
                <h3 class="font-semibold text-slate-800 mb-4">Data Orang Tua / Wali</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">Nama</span>
                        <span class="text-slate-700 text-right">{{ $student->parent_name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">No. HP</span>
                        @if($student->parent_phone)
                            <a href="tel:{{ $student->parent_phone }}" class="text-blue-600 hover:underline font-mono">{{ $student->parent_phone }}</a>
                        @else
                            <span class="text-slate-300">—</span>
                        @endif
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">Email</span>
                        @if($student->parent_email)
                            <a href="mailto:{{ $student->parent_email }}" class="text-blue-600 hover:underline truncate">{{ $student->parent_email }}</a>
                        @else
                            <span class="text-slate-300">—</span>
                        @endif
                    </div>
                    @if($student->user)
                        <div class="mt-3 pt-3 border-t border-slate-100">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <span class="text-xs text-emerald-700 font-medium">Akun portal aktif</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- =====================================================
             KOLOM KANAN: Statistik & Riwayat Pembayaran
        ===================================================== --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Statistik Keuangan --}}
            <div class="grid grid-cols-3 gap-4">
                <div class="stat-card p-4 border-l-4 border-blue-400">
                    <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">Total Tagihan</p>
                    <p class="text-xl font-bold text-slate-800 mt-1">{{ rupiah($stats['total_tagihan']) }}</p>
                </div>
                <div class="stat-card p-4 border-l-4 border-emerald-400">
                    <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">Sudah Dibayar</p>
                    <p class="text-xl font-bold text-emerald-600 mt-1">{{ rupiah($stats['total_dibayar']) }}</p>
                </div>
                <div class="stat-card p-4 border-l-4 border-red-400">
                    <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">Tunggakan</p>
                    <p class="text-xl font-bold text-red-600 mt-1">{{ rupiah(max(0, $stats['total_tunggakan'])) }}</p>
                </div>
            </div>

            {{-- Daftar Tagihan --}}
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-800">Daftar Tagihan</h3>
                    <a href="{{ route('admin.tagihan.index', ['siswa_id' => $student->id]) }}" class="text-sm text-blue-600 hover:text-blue-700">Lihat Semua →</a>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Jenis Tagihan</th>
                                <th class="w-28 text-center">Periode</th>
                                <th class="w-32 text-right">Jumlah</th>
                                <th class="w-24 text-center">Status</th>
                                <th class="w-24 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bills as $tagihan)
                                <tr>
                                    <td>
                                        <p class="font-medium text-slate-800">{{ $tagihan->paymentType->name }}</p>
                                        <p class="text-xs text-slate-400">Jatuh tempo: {{ tanggal_indo($tagihan->due_date) }}</p>
                                    </td>
                                    <td class="text-center text-sm text-slate-600">
                                        @if($tagihan->month)
                                            {{ format_periode($tagihan->month, $tagihan->year) }}
                                        @else
                                            {{ $tagihan->year }}
                                        @endif
                                    </td>
                                    <td class="text-right font-semibold text-slate-800">{{ rupiah($tagihan->total_amount) }}</td>
                                    <td class="text-center">
                                        @php
                                            $badgeClass = match($tagihan->status) {
                                                'lunas'           => 'badge-success',
                                                'sebagian'        => 'badge-warning',
                                                'lewat_jatuh_tempo' => 'badge-danger',
                                                default           => 'badge-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} text-xs">{{ $tagihan->status_label }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if($tagihan->status !== 'lunas')
                                            <a href="{{ route('admin.pembayaran.create', ['tagihan_id' => $tagihan->id]) }}"
                                               class="btn btn-sm btn-primary text-xs px-2.5">Bayar</a>
                                        @else
                                            <span class="text-slate-300 text-xs">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400 text-sm">
                                        Belum ada tagihan untuk siswa ini
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($bills->hasPages())
                    <div class="px-6 py-3 border-t border-slate-100">
                        <x-pagination :paginator="$bills" />
                    </div>
                @endif
            </div>

            {{-- Riwayat Pembayaran Terbaru --}}
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-800">Riwayat Pembayaran Terbaru</h3>
                </div>
                <div class="divide-y divide-slate-50">
                    @forelse($payments as $bayar)
                        <div class="flex items-center gap-4 px-6 py-3.5">
                            <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4.5 h-4.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-slate-800">{{ $bayar->bill?->paymentType?->name ?? 'Pembayaran' }}</p>
                                <p class="text-xs text-slate-400">
                                    {{ $bayar->payment_number ?? '-' }} ·
                                    {{ tanggal_indo($bayar->payment_date) }} ·
                                    {{ $bayar->payment_method_label ?? '-' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-emerald-600">{{ rupiah($bayar->amount_paid) }}</p>
                                <a href="{{ route('admin.pembayaran.kwitansi', $bayar->id) }}" class="text-xs text-blue-500 hover:underline">Kwitansi</a>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-slate-400 text-sm">
                            Belum ada riwayat pembayaran
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
