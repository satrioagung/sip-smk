<x-app-layout>
    <x-slot name="title">Detail: {{ $lembaga->name }}</x-slot>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-6">
        <div class="flex items-start gap-4">
            <a href="{{ route('super-admin.institutions.index') }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 transition-all shadow-sm flex-shrink-0 mt-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-2xl font-bold text-slate-800">{{ $lembaga->name }}</h1>
                    @if($lembaga->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-secondary">Nonaktif</span>
                    @endif
                    <span class="badge badge-info">{{ $lembaga->type }}</span>
                </div>
                <p class="text-slate-500 text-sm mt-1">
                    Kode: <span class="font-mono font-bold text-slate-700">{{ $lembaga->code }}</span>
                    @if($lembaga->npsn)
                        · NPSN: <span class="font-mono">{{ $lembaga->npsn }}</span>
                    @endif
                    · Dibuat {{ tanggal_indo($lembaga->created_at) }}
                </p>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex gap-2 flex-shrink-0">
            <form method="POST" action="{{ route('super-admin.institutions.toggle-status', $lembaga) }}">
                @csrf
                <button type="submit" class="btn {{ $lembaga->is_active ? 'btn-warning' : 'btn-success' }} btn-sm">
                    @if($lembaga->is_active)
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636"/>
                        </svg>
                        Nonaktifkan
                    @else
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Aktifkan
                    @endif
                </button>
            </form>
            <a href="{{ route('super-admin.institutions.edit', $lembaga) }}" class="btn btn-primary btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Lembaga
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- KOLOM KIRI: Info Lembaga --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Kartu: Profil Lembaga --}}
            <div class="card p-6">
                <div class="flex items-start gap-5 mb-5">
                    {{-- Logo --}}
                    <div class="w-20 h-20 rounded-2xl border border-slate-100 flex-shrink-0 overflow-hidden"
                         style="background-color: {{ $lembaga->theme_color }}18;">
                        @if($lembaga->logo_path)
                            <img src="{{ asset('storage/' . $lembaga->logo_path) }}"
                                 alt="Logo {{ $lembaga->name }}"
                                 class="w-full h-full object-contain p-2">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-2xl font-bold" style="color: {{ $lembaga->theme_color }};">
                                    {{ strtoupper(substr($lembaga->name, 0, 2)) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Info Utama --}}
                    <div class="flex-1 min-w-0">
                        <h2 class="text-lg font-bold text-slate-800">{{ $lembaga->name }}</h2>
                        <p class="text-slate-500 text-sm">{{ $lembaga->type_label }}</p>
                        @if($lembaga->description)
                            <p class="text-slate-600 text-sm mt-2 leading-relaxed">{{ $lembaga->description }}</p>
                        @endif
                    </div>
                </div>

                {{-- Grid Detail --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @php
                        $details = [
                            ['label' => 'Kepala Sekolah', 'value' => $lembaga->principal_name ?? '—', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                            ['label' => 'Telepon',        'value' => $lembaga->phone ?? '—',           'icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
                            ['label' => 'Email',          'value' => $lembaga->email ?? '—',           'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                            ['label' => 'Website',        'value' => $lembaga->website ?? '—',         'icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9'],
                        ];
                    @endphp

                    @foreach($details as $detail)
                        <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50">
                            <div class="w-8 h-8 rounded-lg bg-white border border-slate-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $detail['icon'] }}"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-slate-400">{{ $detail['label'] }}</p>
                                @if($detail['label'] === 'Website' && $lembaga->website)
                                    <a href="{{ $lembaga->website }}" target="_blank" class="text-sm text-blue-600 hover:underline truncate block">{{ $lembaga->website }}</a>
                                @elseif($detail['label'] === 'Email' && $lembaga->email)
                                    <a href="mailto:{{ $lembaga->email }}" class="text-sm text-blue-600 hover:underline truncate block">{{ $lembaga->email }}</a>
                                @else
                                    <p class="text-sm text-slate-700 truncate">{{ $detail['value'] }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Alamat --}}
                @if($lembaga->address)
                    <div class="mt-4 p-3 rounded-xl bg-slate-50 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white border border-slate-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400">Alamat</p>
                            <p class="text-sm text-slate-700">{{ $lembaga->address }}</p>
                            @if($lembaga->city || $lembaga->province)
                                <p class="text-xs text-slate-400 mt-0.5">
                                    {{ implode(', ', array_filter([$lembaga->city, $lembaga->province, $lembaga->postal_code])) }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- Kartu: Tahun Ajaran --}}
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-800">Tahun Ajaran</h3>
                </div>
                <div class="divide-y divide-slate-50">
                    @forelse($lembaga->schoolYears as $tahun)
                        <div class="flex items-center justify-between px-6 py-3.5">
                            <div>
                                <p class="font-semibold text-slate-800">{{ $tahun->name }}</p>
                                <p class="text-xs text-slate-400">
                                    {{ tanggal_indo($tahun->start_date) }} s/d {{ tanggal_indo($tahun->end_date) }}
                                </p>
                            </div>
                            @if($tahun->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-secondary">Selesai</span>
                            @endif
                        </div>
                    @empty
                        <div class="px-6 py-6 text-center text-slate-400 text-sm">
                            Belum ada tahun ajaran
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: Statistik & Konfigurasi --}}
        <div class="space-y-5">

            {{-- Statistik --}}
            <div class="card p-5">
                <h3 class="font-semibold text-slate-800 mb-4">Statistik</h3>
                <div class="space-y-3">
                    @php
                        $statItems = [
                            ['label' => 'Total Siswa',    'value' => number_format($lembaga->students_count), 'color' => 'blue'],
                            ['label' => 'Total Pengguna', 'value' => number_format($lembaga->users_count),    'color' => 'violet'],
                            ['label' => 'Total Tagihan',  'value' => number_format($lembaga->bills_count),    'color' => 'amber'],
                            ['label' => 'Total Pembayaran','value' => number_format($lembaga->payments_count), 'color' => 'emerald'],
                            ['label' => 'Total Pendapatan','value' => rupiah($totalPendapatan),                'color' => 'emerald'],
                        ];
                    @endphp

                    @foreach($statItems as $s)
                        <div class="flex items-center justify-between py-2.5 border-b border-slate-50 last:border-0">
                            <p class="text-sm text-slate-500">{{ $s['label'] }}</p>
                            <p class="text-sm font-bold text-slate-800">{{ $s['value'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Konfigurasi Kwitansi --}}
            <div class="card p-5">
                <h3 class="font-semibold text-slate-800 mb-4">Konfigurasi Kwitansi</h3>

                {{-- Warna Tema --}}
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl border border-slate-200 flex-shrink-0"
                         style="background-color: {{ $lembaga->theme_color }};"></div>
                    <div>
                        <p class="text-xs text-slate-400">Warna Tema</p>
                        <p class="text-sm font-mono font-semibold text-slate-700">{{ $lembaga->theme_color }}</p>
                    </div>
                </div>

                {{-- Prefix Kwitansi --}}
                <div class="flex items-center justify-between py-2.5 border-b border-slate-50">
                    <p class="text-sm text-slate-500">Prefix Kwitansi</p>
                    <span class="font-mono font-bold text-slate-800 text-sm">{{ $lembaga->receipt_prefix }}</span>
                </div>

                {{-- Contoh Format --}}
                <div class="mt-3 p-3 bg-slate-50 rounded-xl">
                    <p class="text-xs text-slate-400 mb-1">Contoh Nomor:</p>
                    <p class="text-xs font-mono text-slate-700">
                        {{ $lembaga->receipt_prefix }}-{{ $lembaga->code }}-{{ now()->format('Ymd') }}-0001
                    </p>
                </div>

                @if($lembaga->receipt_footer)
                    <div class="mt-3 p-3 bg-slate-50 rounded-xl">
                        <p class="text-xs text-slate-400 mb-1">Footer Kwitansi:</p>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $lembaga->receipt_footer }}</p>
                    </div>
                @endif
            </div>

            {{-- Metadata --}}
            <div class="card p-5">
                <h3 class="font-semibold text-slate-800 mb-3">Info Sistem</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-400">ID</span>
                        <span class="font-mono text-slate-700">#{{ $lembaga->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Dibuat</span>
                        <span class="text-slate-700">{{ tanggal_indo($lembaga->created_at) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Diperbarui</span>
                        <span class="text-slate-700">{{ tanggal_indo($lembaga->updated_at) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
