<x-app-layout>
    <x-slot name="title">Manajemen Lembaga</x-slot>

    {{-- ======================================================
         HEADER HALAMAN
    ====================================================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Lembaga</h1>
            <p class="text-slate-500 text-sm mt-0.5">Kelola semua lembaga/sekolah yang terdaftar dalam sistem</p>
        </div>
        <a href="{{ route('super-admin.institutions.create') }}" class="btn btn-primary self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Lembaga
        </a>
    </div>

    {{-- ======================================================
         KARTU STATISTIK
    ====================================================== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @php
            $tabStats = [
                ['label' => 'Total Lembaga',   'value' => $stats['total'],    'color' => 'blue',    'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ['label' => 'Aktif',           'value' => $stats['aktif'],    'color' => 'emerald', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Nonaktif',        'value' => $stats['nonaktif'], 'color' => 'amber',   'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                ['label' => 'Dihapus',         'value' => $stats['dihapus'],  'color' => 'red',     'icon' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16'],
            ];
        @endphp

        @foreach($tabStats as $s)
            <div class="stat-card p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">{{ $s['label'] }}</p>
                        <p class="text-3xl font-bold text-slate-800 mt-1">{{ $s['value'] }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-{{ $s['color'] }}-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-{{ $s['color'] }}-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $s['icon'] }}"/>
                        </svg>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ======================================================
         FILTER & SEARCH
    ====================================================== --}}
    <div class="card mb-5 p-4">
        <form method="GET" action="{{ route('super-admin.institutions.index') }}" id="filterForm">
            <div class="flex flex-col sm:flex-row gap-3">

                {{-- Search --}}
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4.5 h-4.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Cari nama, kode, atau kota lembaga..."
                        class="form-input pl-10"
                        id="searchInput"
                    >
                </div>

                {{-- Filter Status --}}
                <select name="status" class="form-select w-full sm:w-44" onchange="this.form.submit()">
                    <option value="semua"   {{ request('status','semua') === 'semua'   ? 'selected' : '' }}>Semua Status</option>
                    <option value="aktif"   {{ request('status') === 'aktif'   ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif"{{ request('status') === 'nonaktif'? 'selected' : '' }}>Nonaktif</option>
                    <option value="dihapus" {{ request('status') === 'dihapus' ? 'selected' : '' }}>Dihapus</option>
                </select>

                {{-- Filter Jenis --}}
                <select name="jenis" class="form-select w-full sm:w-44" onchange="this.form.submit()">
                    <option value="">Semua Jenjang</option>
                    @foreach(\App\Models\Institution::TYPES as $key => $label)
                        <option value="{{ $key }}" {{ request('jenis') === $key ? 'selected' : '' }}>{{ $key }}</option>
                    @endforeach
                </select>

                {{-- Tombol --}}
                <button type="submit" class="btn btn-primary whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Cari
                </button>

                @if(request()->hasAny(['cari', 'status', 'jenis']))
                    <a href="{{ route('super-admin.institutions.index') }}" class="btn btn-outline whitespace-nowrap">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ======================================================
         TABEL LEMBAGA
    ====================================================== --}}
    <div class="card overflow-hidden">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="w-14">#</th>
                        <th>Lembaga</th>
                        <th class="w-24">Jenjang</th>
                        <th>Lokasi</th>
                        <th class="w-28">Warna Tema</th>
                        <th class="w-24 text-center">Siswa</th>
                        <th class="w-28 text-center">Status</th>
                        <th class="w-36 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($institutions as $inst)
                        <tr class="{{ $inst->trashed() ? 'opacity-50 bg-red-50/30' : '' }}">
                            {{-- Nomor Urut --}}
                            <td class="text-slate-400 text-xs font-mono">
                                {{ $institutions->firstItem() + $loop->index }}
                            </td>

                            {{-- Info Lembaga --}}
                            <td>
                                <div class="flex items-center gap-3">
                                    {{-- Logo / Avatar --}}
                                    <div class="w-10 h-10 rounded-xl flex-shrink-0 overflow-hidden border border-slate-100"
                                         style="background-color: {{ $inst->theme_color }}20;">
                                        @if($inst->logo_path)
                                            <img src="{{ asset('storage/' . $inst->logo_path) }}"
                                                 alt="Logo {{ $inst->name }}"
                                                 class="w-full h-full object-contain p-1">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <span class="text-sm font-bold" style="color: {{ $inst->theme_color }};">
                                                    {{ strtoupper(substr($inst->name, 0, 2)) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-800 truncate max-w-[200px]">{{ $inst->name }}</p>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-xs font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">{{ $inst->code }}</span>
                                            @if($inst->npsn)
                                                <span class="text-xs text-slate-400">NPSN: {{ $inst->npsn }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Jenjang --}}
                            <td>
                                <span class="badge badge-info text-xs">{{ $inst->type }}</span>
                            </td>

                            {{-- Lokasi --}}
                            <td>
                                @if($inst->city)
                                    <p class="text-slate-700 text-sm">{{ $inst->city }}</p>
                                    @if($inst->province)
                                        <p class="text-slate-400 text-xs">{{ $inst->province }}</p>
                                    @endif
                                @else
                                    <span class="text-slate-300 text-xs">—</span>
                                @endif
                            </td>

                            {{-- Warna Tema --}}
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-md border border-slate-200 flex-shrink-0"
                                         style="background-color: {{ $inst->theme_color }};"></div>
                                    <span class="text-xs font-mono text-slate-500">{{ $inst->theme_color }}</span>
                                </div>
                            </td>

                            {{-- Jumlah Siswa --}}
                            <td class="text-center">
                                <span class="font-semibold text-slate-700">{{ number_format($inst->students_count) }}</span>
                                <span class="text-slate-400 text-xs block">siswa</span>
                            </td>

                            {{-- Status --}}
                            <td class="text-center">
                                @if($inst->trashed())
                                    <span class="badge badge-danger">Dihapus</span>
                                @elseif($inst->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Nonaktif</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($inst->trashed())
                                        {{-- Pulihkan --}}
                                        <form method="POST" action="{{ route('super-admin.institutions.restore', $inst->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Pulihkan lembaga">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>
                                                Pulihkan
                                            </button>
                                        </form>
                                    @else
                                        {{-- Lihat --}}
                                        <a href="{{ route('super-admin.institutions.show', $inst) }}"
                                           class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-blue-600 transition-colors"
                                           title="Lihat detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('super-admin.institutions.edit', $inst) }}"
                                           class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-amber-50 hover:text-amber-600 transition-colors"
                                           title="Edit lembaga">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>

                                        {{-- Toggle Aktif/Nonaktif --}}
                                        <form method="POST" action="{{ route('super-admin.institutions.toggle-status', $inst) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="w-8 h-8 flex items-center justify-center rounded-lg transition-colors {{ $inst->is_active ? 'text-slate-500 hover:bg-amber-50 hover:text-amber-600' : 'text-slate-500 hover:bg-emerald-50 hover:text-emerald-600' }}"
                                                    title="{{ $inst->is_active ? 'Nonaktifkan lembaga' : 'Aktifkan lembaga' }}">
                                                @if($inst->is_active)
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                    </svg>
                                                @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                @endif
                                            </button>
                                        </form>

                                        {{-- Hapus (Soft Delete) --}}
                                        <button
                                            type="button"
                                            @click="$dispatch('open-modal', 'hapus-{{ $inst->id }}')"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600 transition-colors"
                                            title="Hapus lembaga"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>

                                        {{-- Modal Konfirmasi Hapus --}}
                                        <x-modal
                                            id="hapus-{{ $inst->id }}"
                                            title="Konfirmasi Hapus Lembaga"
                                            confirmText="Ya, Hapus"
                                            confirmClass="btn-danger"
                                            size="sm"
                                        >
                                            <div class="text-center py-2">
                                                <div class="w-14 h-14 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                                                    <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </div>
                                                <p class="font-semibold text-slate-800">Hapus <span class="text-red-600">{{ $inst->name }}</span>?</p>
                                                <p class="text-sm text-slate-500 mt-1">Data lembaga akan disembunyikan (soft delete) dan dapat dipulihkan kembali.</p>
                                            </div>

                                            <x-slot name="footer">
                                                <button @click="open = false" class="btn btn-outline">Batal</button>
                                                <form method="POST" action="{{ route('super-admin.institutions.destroy', $inst) }}">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                                </form>
                                            </x-slot>
                                        </x-modal>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-600">Tidak ada lembaga ditemukan</p>
                                        <p class="text-slate-400 text-sm mt-0.5">
                                            @if(request()->hasAny(['cari','status','jenis']))
                                                Coba ubah filter pencarian Anda
                                            @else
                                                Mulai dengan menambahkan lembaga pertama
                                            @endif
                                        </p>
                                    </div>
                                    @if(!request()->hasAny(['cari','status','jenis']))
                                        <a href="{{ route('super-admin.institutions.create') }}" class="btn btn-primary btn-sm">
                                            Tambah Lembaga
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($institutions->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                <x-pagination :paginator="$institutions" />
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        // Auto-submit search form on Enter
        document.getElementById('searchInput')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('filterForm').submit();
            }
        });
    </script>
    @endpush
</x-app-layout>
