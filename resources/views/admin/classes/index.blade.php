<x-app-layout>
    <x-slot name="title">Manajemen Kelas</x-slot>

    {{-- ======================================================
         HEADER
    ====================================================== --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Kelas</h1>
            <p class="text-slate-500 text-sm mt-0.5">Kelola kelas dan rombongan belajar lembaga Anda</p>
        </div>
        <button
            type="button"
            @click="$dispatch('open-modal', 'tambah-kelas')"
            class="btn btn-primary"
            id="btnTambahKelas"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kelas
        </button>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4"><x-alert type="success" :message="session('success')" /></div>
    @endif
    @if(session('error'))
        <div class="mb-4"><x-alert type="error" :message="session('error')" /></div>
    @endif

    {{-- ======================================================
         FILTER
    ====================================================== --}}
    <div class="card mb-5 p-4">
        <form method="GET" action="{{ route('admin.kelas.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama kelas atau wali kelas..." class="form-input pl-10">
            </div>
            <select name="tahun_ajaran_id" class="form-select w-full sm:w-52" onchange="this.form.submit()">
                <option value="">Semua Tahun Ajaran</option>
                @foreach($tahunAjaran as $tahun)
                    <option value="{{ $tahun->id }}" {{ request('tahun_ajaran_id') == $tahun->id ? 'selected' : '' }}>
                        {{ $tahun->name }} {{ $tahun->is_active ? '(Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
            <select name="status" class="form-select w-full sm:w-36" onchange="this.form.submit()">
                <option value="aktif"   {{ request('status','aktif') === 'aktif'   ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif"{{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                <option value="semua"   {{ request('status') === 'semua'   ? 'selected' : '' }}>Semua</option>
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request()->hasAny(['cari','tahun_ajaran_id','status']))
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>

    {{-- ======================================================
         GRID KELAS
    ====================================================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-6">
        @forelse($kelas as $cls)
            <div class="card p-5 hover:shadow-md transition-shadow group">
                <div class="flex items-start justify-between mb-3">
                    {{-- Avatar Kelas --}}
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                        <span class="text-lg font-bold text-blue-600">{{ $cls->grade }}</span>
                    </div>

                    {{-- Status Badge --}}
                    @if($cls->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-secondary">Nonaktif</span>
                    @endif
                </div>

                <h3 class="font-bold text-slate-800 text-lg">{{ $cls->name }}</h3>
                @if($cls->major)
                    <p class="text-slate-500 text-sm">{{ $cls->major }}</p>
                @endif
                <p class="text-xs text-slate-400 mt-0.5">{{ $cls->schoolYear?->name ?? '—' }}</p>

                <div class="mt-3 pt-3 border-t border-slate-100 space-y-1.5">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-500">Siswa</span>
                        <span class="font-semibold text-slate-800">
                            {{ $cls->students_count }}
                            @if($cls->capacity)
                                <span class="text-slate-400 font-normal">/ {{ $cls->capacity }}</span>
                            @endif
                        </span>
                    </div>
                    @if($cls->homeroom_teacher)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-500">Wali Kelas</span>
                            <span class="font-medium text-slate-700 text-right max-w-[120px] truncate">{{ $cls->homeroom_teacher }}</span>
                        </div>
                    @endif
                </div>

                {{-- Aksi --}}
                <div class="mt-4 flex gap-2">
                    <button
                        type="button"
                        class="flex-1 btn btn-sm btn-outline"
                        @click="editKelas({{ $cls->toJson() }})"
                        id="edit-kelas-{{ $cls->id }}"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </button>
                    <form method="POST" action="{{ route('admin.kelas.destroy', $cls->id) }}" onsubmit="return confirm('Hapus kelas {{ $cls->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline text-red-500 hover:bg-red-50 border-red-200 px-3">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 lg:col-span-3 xl:col-span-4">
                <div class="card p-10 text-center">
                    <svg class="w-14 h-14 mx-auto text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <p class="text-slate-500 font-semibold">Belum ada kelas</p>
                    <p class="text-slate-400 text-sm mt-0.5">Tambahkan kelas baru menggunakan tombol di atas</p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($kelas->hasPages())
        <x-pagination :paginator="$kelas" />
    @endif

    {{-- ======================================================
         MODAL TAMBAH KELAS
    ====================================================== --}}
    <x-modal id="tambah-kelas" title="Tambah Kelas Baru" confirmText="Simpan" size="md" :showFooter="false">
        <form method="POST" action="{{ route('admin.kelas.store') }}" id="formTambahKelas">
            @csrf
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="form-label" for="nama_kelas">Nama Kelas <span class="text-red-500">*</span></label>
                        <input type="text" id="nama_kelas" name="name" class="form-input" placeholder="Contoh: 7A, VIII-B, X IPA 1" required>
                    </div>
                    <div>
                        <label class="form-label" for="tingkat">Tingkat <span class="text-red-500">*</span></label>
                        <select id="tingkat" name="grade" class="form-select" required>
                            <option value="">— Pilih —</option>
                            @for($i = 1; $i <= 13; $i++)
                                <option value="{{ $i }}">Tingkat {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="tahun_ajaran">Tahun Ajaran <span class="text-red-500">*</span></label>
                        <select id="tahun_ajaran" name="school_year_id" class="form-select" required>
                            <option value="">— Pilih —</option>
                            @foreach($tahunAjaran as $tahun)
                                <option value="{{ $tahun->id }}" {{ $tahunAktif?->id === $tahun->id ? 'selected' : '' }}>
                                    {{ $tahun->name }}{{ $tahun->is_active ? ' ✓' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="form-label" for="wali_kelas">Wali Kelas</label>
                        <input type="text" id="wali_kelas" name="homeroom_teacher" class="form-input" placeholder="Contoh: Dra. Hj. Siti Rahayu, M.Pd.">
                    </div>
                    <div>
                        <label class="form-label" for="jurusan">Jurusan / Peminatan</label>
                        <input type="text" id="jurusan" name="major" class="form-input" placeholder="Contoh: IPA, IPS, TKJ">
                    </div>
                    <div>
                        <label class="form-label" for="kapasitas">Kapasitas Siswa</label>
                        <input type="number" id="kapasitas" name="capacity" class="form-input" value="40" min="1" max="100">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                <button type="button" @click="$dispatch('close-modal')" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Kelas
                </button>
            </div>
        </form>
    </x-modal>

    {{-- ======================================================
         MODAL EDIT KELAS (Alpine driven)
    ====================================================== --}}
    <div
        x-data="kelasManager()"
        @open-edit-kelas.window="openEdit($event.detail)"
    >
        <div
            x-show="editOpen"
            class="fixed inset-0 z-[200] flex items-center justify-center p-4"
            x-cloak
        >
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="editOpen = false"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg" @click.stop
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-90"
                 x-transition:enter-end="opacity-100 scale-100">

                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800">Edit Kelas</h3>
                    <button @click="editOpen = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form :action="'/admin/kelas/' + editData.id" method="POST" class="px-6 py-5 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="form-label">Nama Kelas <span class="text-red-500">*</span></label>
                            <input type="text" name="name" :value="editData.name" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Tingkat <span class="text-red-500">*</span></label>
                            <select name="grade" class="form-select" required>
                                @for($i = 1; $i <= 13; $i++)
                                    <option value="{{ $i }}" :selected="editData.grade == {{ $i }}">Tingkat {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Tahun Ajaran <span class="text-red-500">*</span></label>
                            <select name="school_year_id" class="form-select" required>
                                @foreach($tahunAjaran as $tahun)
                                    <option value="{{ $tahun->id }}" :selected="editData.school_year_id == {{ $tahun->id }}">
                                        {{ $tahun->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="form-label">Wali Kelas</label>
                            <input type="text" name="homeroom_teacher" :value="editData.homeroom_teacher" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="major" :value="editData.major" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Kapasitas</label>
                            <input type="number" name="capacity" :value="editData.capacity" class="form-input" min="1" max="100">
                        </div>
                        <div class="col-span-2 flex items-center gap-3">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" id="is_active_edit" name="is_active" value="1" :checked="editData.is_active" class="w-4 h-4 rounded text-blue-600">
                            <label for="is_active_edit" class="text-sm text-slate-700">Kelas aktif</label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="editOpen = false" class="btn btn-outline">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function kelasManager() {
        return {
            editOpen: false,
            editData: {},

            openEdit(data) {
                this.editData = data;
                this.editOpen = true;
            }
        }
    }

    function editKelas(data) {
        window.dispatchEvent(new CustomEvent('open-edit-kelas', { detail: data }));
    }
    </script>
    @endpush
</x-app-layout>
