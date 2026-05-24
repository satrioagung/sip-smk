<x-app-layout>
    <x-slot name="title">Data Siswa</x-slot>

    {{-- ======================================================
         HEADER & AKSI UTAMA
    ====================================================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Data Siswa</h1>
            <p class="text-slate-500 text-sm mt-0.5">Kelola data siswa yang terdaftar di lembaga ini</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            {{-- Export --}}
            <a href="{{ route('admin.siswa.export', request()->query()) }}" class="btn btn-outline btn-sm" id="btnExport">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </a>

            {{-- Import --}}
            <button type="button" @click="$dispatch('open-modal', 'import-siswa')" class="btn btn-outline btn-sm" id="btnImport">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                </svg>
                Import Excel
            </button>

            {{-- Tambah --}}
            <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary btn-sm" id="btnTambahSiswa">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Siswa
            </a>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4"><x-alert type="success" :message="session('success')" /></div>
    @endif
    @if(session('warning'))
        <div class="mb-4"><x-alert type="warning" :message="session('warning')" /></div>
    @endif
    @if(session('error'))
        <div class="mb-4"><x-alert type="error" :message="session('error')" /></div>
    @endif

    {{-- Import Errors Detail --}}
    @if(session('import_errors') && count(session('import_errors')) > 0)
        <div class="card mb-5 overflow-hidden" x-data="{ show: false }">
            <div class="flex items-center justify-between px-5 py-3.5 bg-amber-50 border-b border-amber-100 cursor-pointer" @click="show = !show">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold text-amber-800 text-sm">{{ count(session('import_errors')) }} data gagal diimpor — klik untuk melihat detail</span>
                </div>
                <svg class="w-4 h-4 text-amber-600 transition-transform" :class="show ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
            <div x-show="show" x-cloak class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500">Baris</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500">NIS</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500">Nama</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500">Keterangan Error</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(session('import_errors') as $err)
                            <tr class="border-t border-slate-100">
                                <td class="px-4 py-2 font-mono text-slate-600">{{ $err['baris'] }}</td>
                                <td class="px-4 py-2 text-slate-600">{{ $err['nis'] }}</td>
                                <td class="px-4 py-2 text-slate-600">{{ $err['nama'] }}</td>
                                <td class="px-4 py-2 text-red-600">{{ $err['pesan'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- ======================================================
         STATISTIK CEPAT
    ====================================================== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
        @php
            $tabsStatus = [
                ['label' => 'Total Siswa',  'value' => $totalStats['semua'],  'status' => 'semua',  'color' => 'blue'],
                ['label' => 'Aktif',        'value' => $totalStats['aktif'],  'status' => 'aktif',  'color' => 'emerald'],
                ['label' => 'Lulus',        'value' => $totalStats['lulus'],  'status' => 'lulus',  'color' => 'violet'],
                ['label' => 'Pindah',       'value' => $totalStats['pindah'], 'status' => 'pindah', 'color' => 'amber'],
            ];
        @endphp
        @foreach($tabsStatus as $tab)
            <a href="{{ route('admin.siswa.index', array_merge(request()->query(), ['status' => $tab['status']])) }}"
               class="stat-card p-4 {{ request('status', 'aktif') === $tab['status'] ? 'ring-2 ring-' . $tab['color'] . '-400' : '' }} hover:shadow-md transition-all">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">{{ $tab['label'] }}</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($tab['value']) }}</p>
            </a>
        @endforeach
    </div>

    {{-- ======================================================
         FILTER & SEARCH
    ====================================================== --}}
    <div class="card mb-5 p-4">
        <form method="GET" action="{{ route('admin.siswa.index') }}" id="filterForm">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama, NIS, NISN, nama orang tua..." class="form-input pl-10" id="searchSiswa">
                </div>

                <select name="kelas_id" class="form-select w-full sm:w-44" onchange="this.form.submit()">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $kls)
                        <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>
                            {{ $kls->name }} ({{ $kls->schoolYear?->name }})
                        </option>
                    @endforeach
                </select>

                <select name="status" class="form-select w-full sm:w-36" onchange="this.form.submit()">
                    <option value="aktif"        {{ request('status','aktif') === 'aktif'        ? 'selected' : '' }}>Aktif</option>
                    <option value="semua"        {{ request('status') === 'semua'        ? 'selected' : '' }}>Semua Status</option>
                    <option value="lulus"        {{ request('status') === 'lulus'        ? 'selected' : '' }}>Lulus</option>
                    <option value="pindah"       {{ request('status') === 'pindah'       ? 'selected' : '' }}>Pindah</option>
                    <option value="cuti"         {{ request('status') === 'cuti'         ? 'selected' : '' }}>Cuti</option>
                    <option value="dikeluarkan"  {{ request('status') === 'dikeluarkan'  ? 'selected' : '' }}>Dikeluarkan</option>
                </select>

                <select name="gender" class="form-select w-full sm:w-36" onchange="this.form.submit()">
                    <option value="">Semua JK</option>
                    <option value="L" {{ request('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ request('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>

                <button type="submit" class="btn btn-primary">Cari</button>
                @if(request()->hasAny(['cari', 'kelas_id', 'status', 'gender']))
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- ======================================================
         TABEL SISWA
    ====================================================== --}}
    <div class="card overflow-hidden">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="w-12">#</th>
                        <th>Siswa</th>
                        <th class="w-28">NIS</th>
                        <th class="w-28">Kelas</th>
                        <th class="w-24 text-center">JK</th>
                        <th>Orang Tua / HP</th>
                        <th class="w-24 text-center">Status</th>
                        <th class="w-28 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $siswa)
                        <tr>
                            <td class="text-slate-400 text-xs">{{ $students->firstItem() + $loop->index }}</td>

                            {{-- Siswa --}}
                            <td>
                                <div class="flex items-center gap-3">
                                    {{-- Avatar --}}
                                    <div class="w-9 h-9 rounded-full flex-shrink-0 overflow-hidden
                                        {{ $siswa->gender === 'P' ? 'bg-pink-100' : 'bg-blue-100' }}">
                                        @if($siswa->photo_path)
                                            <img src="{{ asset('storage/' . $siswa->photo_path) }}" alt="{{ $siswa->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <span class="text-sm font-bold {{ $siswa->gender === 'P' ? 'text-pink-600' : 'text-blue-600' }}">
                                                    {{ strtoupper(substr($siswa->name, 0, 1)) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.siswa.show', $siswa->id) }}" class="font-semibold text-slate-800 hover:text-blue-600 truncate block transition-colors">
                                            {{ $siswa->name }}
                                        </a>
                                        @if($siswa->nisn)
                                            <p class="text-xs text-slate-400 font-mono">NISN: {{ $siswa->nisn }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- NIS --}}
                            <td>
                                <span class="font-mono text-sm text-slate-700">{{ $siswa->nis }}</span>
                            </td>

                            {{-- Kelas --}}
                            <td>
                                @if($siswa->class)
                                    <span class="badge badge-info">{{ $siswa->class->name }}</span>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $siswa->class->schoolYear?->name }}</p>
                                @else
                                    <span class="text-slate-300 text-xs">—</span>
                                @endif
                            </td>

                            {{-- JK --}}
                            <td class="text-center">
                                <span class="text-lg" title="{{ $siswa->gender_label }}">
                                    {{ $siswa->gender === 'L' ? '👦' : '👧' }}
                                </span>
                            </td>

                            {{-- Orang Tua --}}
                            <td>
                                @if($siswa->parent_name)
                                    <p class="text-sm text-slate-700">{{ $siswa->parent_name }}</p>
                                @endif
                                @if($siswa->parent_phone)
                                    <a href="tel:{{ $siswa->parent_phone }}" class="text-xs text-blue-500 hover:underline font-mono">{{ $siswa->parent_phone }}</a>
                                @endif
                                @if(!$siswa->parent_name && !$siswa->parent_phone)
                                    <span class="text-slate-300 text-xs">—</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="text-center">
                                @php
                                    $statusBadge = match($siswa->status) {
                                        'aktif'       => 'badge-success',
                                        'lulus'       => 'badge-info',
                                        'pindah'      => 'badge-warning',
                                        'cuti'        => 'badge-secondary',
                                        'dikeluarkan' => 'badge-danger',
                                        default       => 'badge-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $statusBadge }}">{{ $siswa->status_label }}</span>
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.siswa.show', $siswa->id) }}"
                                       class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-blue-600 transition-colors"
                                       title="Lihat profil">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.siswa.edit', $siswa->id) }}"
                                       class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-amber-50 hover:text-amber-600 transition-colors"
                                       title="Edit data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.siswa.destroy', $siswa->id) }}"
                                          onsubmit="return confirm('Hapus data siswa {{ $siswa->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600 transition-colors"
                                                title="Hapus siswa">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <p class="font-semibold text-slate-600">Tidak ada siswa ditemukan</p>
                                    <p class="text-slate-400 text-sm">Coba ubah filter atau tambahkan siswa baru</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                <x-pagination :paginator="$students" />
            </div>
        @endif
    </div>

    {{-- ======================================================
         MODAL IMPORT EXCEL
    ====================================================== --}}
    <x-modal id="import-siswa" title="Import Data Siswa dari Excel" size="lg" :showFooter="false">
        <div x-data="importSiswa()" class="space-y-5">

            {{-- Download Template --}}
            <div class="flex items-center justify-between p-4 bg-blue-50 rounded-xl border border-blue-100">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-blue-800 text-sm">Gunakan Template Resmi</p>
                        <p class="text-blue-600 text-xs mt-0.5">Download template Excel yang sudah disiapkan, lalu isi data siswa sesuai format.</p>
                    </div>
                </div>
                <a href="{{ route('admin.siswa.download-template') }}" class="btn btn-sm btn-outline flex-shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Download Template
                </a>
            </div>

            {{-- Form Upload --}}
            <form method="POST" action="{{ route('admin.siswa.import') }}" enctype="multipart/form-data" id="formImport" @submit="isUploading = true">
                @csrf

                {{-- Drag & Drop Zone --}}
                <div
                    class="border-2 border-dashed rounded-2xl p-8 text-center transition-all cursor-pointer"
                    :class="isDragging ? 'border-blue-400 bg-blue-50' : (selectedFile ? 'border-emerald-300 bg-emerald-50' : 'border-slate-200 hover:border-blue-300 hover:bg-blue-50/50')"
                    @dragover.prevent="isDragging = true"
                    @dragleave.prevent="isDragging = false"
                    @drop.prevent="handleDrop($event)"
                    @click="$refs.fileInput.click()"
                >
                    <input
                        type="file"
                        name="file"
                        id="importFile"
                        accept=".xlsx,.xls,.csv"
                        class="hidden"
                        x-ref="fileInput"
                        @change="handleFileSelect($event)"
                    >

                    {{-- Icon & Text --}}
                    <template x-if="!selectedFile">
                        <div>
                            <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-slate-700">Drag & drop file di sini atau klik untuk pilih</p>
                            <p class="text-sm text-slate-400 mt-1">Format: XLSX, XLS, CSV · Maksimal 5 MB</p>
                        </div>
                    </template>

                    {{-- File Selected --}}
                    <template x-if="selectedFile">
                        <div>
                            <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center mx-auto mb-3">
                                <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-emerald-700" x-text="selectedFile.name"></p>
                            <p class="text-sm text-emerald-500 mt-0.5" x-text="formatFileSize(selectedFile.size)"></p>
                            <button type="button" @click.stop="clearFile()" class="mt-2 text-xs text-red-500 hover:underline">Ganti file</button>
                        </div>
                    </template>
                </div>

                {{-- Opsi Update --}}
                <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl mt-4">
                    <input type="checkbox" id="update_existing" name="update_existing" value="1" class="w-4 h-4 rounded text-blue-600">
                    <div>
                        <label for="update_existing" class="text-sm font-medium text-slate-700 cursor-pointer">Perbarui data yang sudah ada</label>
                        <p class="text-xs text-slate-400 mt-0.5">Jika NIS sudah ada, data siswa akan diperbarui dengan data dari file Excel</p>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <div class="flex items-center justify-end gap-3 mt-5">
                    <button type="button" @click="$dispatch('close-modal')" class="btn btn-outline">Batal</button>
                    <button
                        type="submit"
                        class="btn btn-primary"
                        :disabled="!selectedFile || isUploading"
                        id="btnSubmitImport"
                    >
                        <template x-if="!isUploading">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                                </svg>
                                Mulai Import
                            </span>
                        </template>
                        <template x-if="isUploading">
                            <span class="flex items-center gap-2">
                                <div class="spinner"></div>
                                Mengimpor...
                            </span>
                        </template>
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    @push('scripts')
    <script>
    function importSiswa() {
        return {
            selectedFile: null,
            isDragging:   false,
            isUploading:  false,

            handleFileSelect(event) {
                const file = event.target.files[0];
                this.validateAndSetFile(file);
            },

            handleDrop(event) {
                this.isDragging = false;
                const file = event.dataTransfer.files[0];
                this.validateAndSetFile(file);
            },

            validateAndSetFile(file) {
                if (!file) return;
                const allowed = ['xlsx', 'xls', 'csv'];
                const ext = file.name.split('.').pop().toLowerCase();
                if (!allowed.includes(ext)) {
                    alert('Format file tidak didukung. Gunakan XLSX, XLS, atau CSV.');
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 5 MB.');
                    return;
                }
                this.selectedFile = file;

                // Inject file ke input (untuk drag & drop)
                const dt = new DataTransfer();
                dt.items.add(file);
                this.$refs.fileInput.files = dt.files;
            },

            clearFile() {
                this.selectedFile = null;
                this.$refs.fileInput.value = '';
            },

            formatFileSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }
        }
    }
    </script>
    @endpush
</x-app-layout>
