<x-app-layout>
    <x-slot name="title">Tambah Siswa Baru</x-slot>

    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.siswa.index') }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tambah Siswa Baru</h1>
            <p class="text-slate-500 text-sm mt-0.5">Daftarkan siswa baru ke dalam sistem</p>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-5"><x-alert type="error" title="Data tidak valid!" :message="'Terdapat ' . $errors->count() . ' kesalahan. Periksa kembali form di bawah.'" /></div>
    @endif

    <form method="POST" action="{{ route('admin.siswa.store') }}" enctype="multipart/form-data" x-data="siswaForm()">
        @csrf
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- KIRI: Data Identitas --}}
            <div class="xl:col-span-2 space-y-6">

                {{-- Identitas Siswa --}}
                <div class="card p-6">
                    <h2 class="text-base font-semibold text-slate-800 mb-5">Identitas Siswa</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <label class="form-label" for="nis">NIS <span class="text-red-500">*</span></label>
                            <input type="text" id="nis" name="nis" value="{{ old('nis', $nextNis) }}"
                                   class="form-input font-mono @error('nis') border-red-400 @enderror"
                                   placeholder="Contoh: 2024001" required maxlength="20">
                            <p class="form-hint">Nomor Induk Siswa, unik per lembaga</p>
                            @error('nis')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="form-label" for="nisn">NISN</label>
                            <input type="text" id="nisn" name="nisn" value="{{ old('nisn') }}"
                                   class="form-input font-mono @error('nisn') border-red-400 @enderror"
                                   placeholder="Contoh: 0012345678" maxlength="10">
                            <p class="form-hint">10 digit Nomor Induk Siswa Nasional</p>
                            @error('nisn')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="form-label" for="name">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   class="form-input @error('name') border-red-400 @enderror"
                                   placeholder="Contoh: Budi Santoso" required maxlength="100">
                            @error('name')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="form-label" for="gender">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select id="gender" name="gender" class="form-select @error('gender') border-red-400 @enderror" required>
                                <option value="">— Pilih —</option>
                                <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('gender')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="form-label" for="class_id">Kelas</label>
                            <select id="class_id" name="class_id" class="form-select">
                                <option value="">— Belum Ada Kelas —</option>
                                @foreach($kelasList as $kls)
                                    <option value="{{ $kls->id }}" {{ old('class_id') == $kls->id ? 'selected' : '' }}>
                                        {{ $kls->name }} ({{ $kls->schoolYear?->name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('class_id')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="form-label" for="birth_place">Tempat Lahir</label>
                            <input type="text" id="birth_place" name="birth_place" value="{{ old('birth_place') }}"
                                   class="form-input" placeholder="Contoh: Bandung" maxlength="50">
                        </div>

                        <div>
                            <label class="form-label" for="birth_date">Tanggal Lahir</label>
                            <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                                   class="form-input @error('birth_date') border-red-400 @enderror"
                                   max="{{ date('Y-m-d') }}">
                            @error('birth_date')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="form-label" for="entry_date">Tanggal Masuk</label>
                            <input type="date" id="entry_date" name="entry_date" value="{{ old('entry_date', date('Y-m-d')) }}"
                                   class="form-input">
                        </div>

                        <div>
                            <label class="form-label" for="status">Status <span class="text-red-500">*</span></label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="aktif"       {{ old('status','aktif') === 'aktif'       ? 'selected' : '' }}>Aktif</option>
                                <option value="cuti"        {{ old('status') === 'cuti'        ? 'selected' : '' }}>Cuti</option>
                                <option value="pindah"      {{ old('status') === 'pindah'      ? 'selected' : '' }}>Pindah Sekolah</option>
                                <option value="lulus"       {{ old('status') === 'lulus'       ? 'selected' : '' }}>Lulus</option>
                                <option value="dikeluarkan" {{ old('status') === 'dikeluarkan' ? 'selected' : '' }}>Dikeluarkan</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="form-label" for="address">Alamat</label>
                            <textarea id="address" name="address" rows="2" class="form-textarea"
                                      placeholder="Alamat lengkap siswa">{{ old('address') }}</textarea>
                        </div>

                        <div>
                            <label class="form-label" for="phone">No. Telepon Siswa</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                   class="form-input" placeholder="Contoh: 082112345678" maxlength="20">
                        </div>
                    </div>
                </div>

                {{-- Data Orang Tua --}}
                <div class="card p-6">
                    <h2 class="text-base font-semibold text-slate-800 mb-5">Data Orang Tua / Wali</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label class="form-label" for="parent_name">Nama Orang Tua / Wali</label>
                            <input type="text" id="parent_name" name="parent_name" value="{{ old('parent_name') }}"
                                   class="form-input" placeholder="Contoh: Bapak Ahmad Santoso" maxlength="100">
                        </div>
                        <div>
                            <label class="form-label" for="parent_phone">No. HP Orang Tua</label>
                            <input type="text" id="parent_phone" name="parent_phone" value="{{ old('parent_phone') }}"
                                   class="form-input @error('parent_phone') border-red-400 @enderror"
                                   placeholder="Contoh: 081234567890" maxlength="20">
                            @error('parent_phone')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="parent_email">Email Orang Tua</label>
                            <input type="email" id="parent_email" name="parent_email" value="{{ old('parent_email') }}"
                                   class="form-input @error('parent_email') border-red-400 @enderror"
                                   placeholder="Contoh: ortu@gmail.com" maxlength="100">
                            @error('parent_email')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        {{-- Buat akun portal --}}
                        <div class="sm:col-span-2 p-4 bg-blue-50 rounded-xl border border-blue-100">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="create_account" id="create_account" value="1"
                                       {{ old('create_account') ? 'checked' : '' }}
                                       class="w-4 h-4 rounded text-blue-600 mt-0.5">
                                <div>
                                    <p class="text-sm font-semibold text-blue-800">Buat akun portal siswa/orang tua</p>
                                    <p class="text-xs text-blue-600 mt-0.5">Sistem akan membuat akun login otomatis menggunakan email orang tua. Password default: NIS siswa.</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="card p-6">
                    <h2 class="text-base font-semibold text-slate-800 mb-4">Catatan Tambahan</h2>
                    <textarea id="notes" name="notes" rows="3" class="form-textarea"
                              placeholder="Catatan khusus tentang siswa ini...">{{ old('notes') }}</textarea>
                </div>
            </div>

            {{-- KANAN: Foto --}}
            <div class="space-y-5">
                <div class="card p-6">
                    <h2 class="text-base font-semibold text-slate-800 mb-4">Foto Siswa</h2>

                    <div
                        class="w-full aspect-square max-h-56 rounded-2xl border-2 border-dashed border-slate-200 flex items-center justify-center mb-4 overflow-hidden bg-slate-50 cursor-pointer hover:border-blue-300 transition-colors"
                        @click="$refs.photoInput.click()"
                    >
                        <template x-if="photoPreview">
                            <img :src="photoPreview" alt="Preview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!photoPreview">
                            <div class="text-center p-4">
                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <p class="text-xs text-slate-400">Klik untuk upload foto</p>
                                <p class="text-xs text-slate-300 mt-0.5">JPG, PNG, WebP · Maks. 2 MB</p>
                            </div>
                        </template>
                    </div>

                    <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp"
                           class="hidden" x-ref="photoInput"
                           @change="previewPhoto($event)">

                    <button type="button" @click="$refs.photoInput.click()" class="w-full btn btn-outline btn-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        Upload Foto
                    </button>
                    @error('photo')<p class="form-error mt-2">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex items-center justify-between mt-6 pt-6 border-t border-slate-200">
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline">Kembali</a>
            <button type="submit" class="btn btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Data Siswa
            </button>
        </div>
    </form>

    @push('scripts')
    <script>
    function siswaForm() {
        return {
            photoPreview: null,

            previewPhoto(event) {
                const file = event.target.files[0];
                if (!file) return;
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran foto maksimal 2 MB!');
                    event.target.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = (e) => { this.photoPreview = e.target.result; };
                reader.readAsDataURL(file);
            }
        }
    }
    </script>
    @endpush
</x-app-layout>
