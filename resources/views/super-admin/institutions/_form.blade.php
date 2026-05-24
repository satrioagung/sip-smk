{{--
    Partial: Form Lembaga
    Digunakan oleh create.blade.php dan edit.blade.php
    
    Variabel yang dibutuhkan:
    - $institution : null (create) | Institution (edit)
    - $types       : array jenis sekolah
    - $provinces   : array provinsi Indonesia
    - $action      : URL form submit
    - $method      : 'POST' (create) | 'PUT' (edit)
--}}

@php
    $inst = $institution ?? null;
    $isEdit = !is_null($inst);
@endphp

<form
    method="POST"
    action="{{ $action }}"
    enctype="multipart/form-data"
    x-data="institutionForm()"
    @submit.prevent="submitForm()"
    id="institutionForm"
>
    @csrf
    @if($isEdit) @method('PUT') @endif

    {{-- ============================================================
         GRID LAYOUT: 2 KOLOM (KIRI: form utama, KANAN: logo & config)
    ============================================================ --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- =====================================================
             KOLOM KIRI (2/3): Informasi Lembaga
        ===================================================== --}}
        <div class="xl:col-span-2 space-y-6">

            {{-- Kartu: Informasi Dasar --}}
            <div class="card p-6">
                <h2 class="text-base font-semibold text-slate-800 mb-5 flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md bg-blue-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    Informasi Dasar
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Nama Lembaga --}}
                    <div class="sm:col-span-2">
                        <label class="form-label" for="name">
                            Nama Lembaga <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $inst?->name) }}"
                            class="form-input @error('name') border-red-400 @enderror"
                            placeholder="Contoh: SDN 001 Cendekia Utama"
                            required
                            maxlength="100"
                        >
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kode Lembaga --}}
                    <div>
                        <label class="form-label" for="code">
                            Kode Lembaga
                            <span class="text-slate-400 font-normal text-xs">(otomatis jika kosong)</span>
                        </label>
                        <input
                            type="text"
                            id="code"
                            name="code"
                            value="{{ old('code', $inst?->code) }}"
                            class="form-input font-mono uppercase @error('code') border-red-400 @enderror"
                            placeholder="Contoh: SDN001"
                            maxlength="20"
                            style="text-transform: uppercase;"
                        >
                        <p class="form-hint">Hanya huruf dan angka, akan diubah ke huruf kapital</p>
                        @error('code')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenjang Sekolah --}}
                    <div>
                        <label class="form-label" for="type">
                            Jenjang Sekolah <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="type"
                            name="type"
                            class="form-select @error('type') border-red-400 @enderror"
                            required
                        >
                            <option value="">— Pilih Jenjang —</option>
                            @foreach($types as $key => $label)
                                <option value="{{ $key }}" {{ old('type', $inst?->type) === $key ? 'selected' : '' }}>
                                    {{ $key }} — {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NPSN --}}
                    <div>
                        <label class="form-label" for="npsn">NPSN</label>
                        <input
                            type="text"
                            id="npsn"
                            name="npsn"
                            value="{{ old('npsn', $inst?->npsn) }}"
                            class="form-input font-mono @error('npsn') border-red-400 @enderror"
                            placeholder="Contoh: 20401234"
                            maxlength="20"
                        >
                        <p class="form-hint">Nomor Pokok Sekolah Nasional</p>
                        @error('npsn')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Kepala Sekolah --}}
                    <div>
                        <label class="form-label" for="principal_name">Nama Kepala Sekolah</label>
                        <input
                            type="text"
                            id="principal_name"
                            name="principal_name"
                            value="{{ old('principal_name', $inst?->principal_name) }}"
                            class="form-input"
                            placeholder="Contoh: Drs. H. Ahmad Fauzi, M.Pd."
                            maxlength="100"
                        >
                        @error('principal_name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="sm:col-span-2">
                        <label class="form-label" for="description">Deskripsi</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            class="form-textarea"
                            placeholder="Deskripsi singkat tentang lembaga..."
                            maxlength="1000"
                        >{{ old('description', $inst?->description) }}</textarea>
                        @error('description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Kartu: Kontak & Lokasi --}}
            <div class="card p-6">
                <h2 class="text-base font-semibold text-slate-800 mb-5 flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md bg-emerald-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    Kontak & Lokasi
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Alamat --}}
                    <div class="sm:col-span-2">
                        <label class="form-label" for="address">Alamat Lengkap</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="2"
                            class="form-textarea"
                            placeholder="Jl. Pendidikan No. 1, RT 01/RW 02, Kel. Cendekia..."
                        >{{ old('address', $inst?->address) }}</textarea>
                        @error('address')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kota --}}
                    <div>
                        <label class="form-label" for="city">Kota / Kabupaten</label>
                        <input
                            type="text"
                            id="city"
                            name="city"
                            value="{{ old('city', $inst?->city) }}"
                            class="form-input"
                            placeholder="Contoh: Kab. Bandung"
                            maxlength="50"
                        >
                        @error('city')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Provinsi --}}
                    <div>
                        <label class="form-label" for="province">Provinsi</label>
                        <select id="province" name="province" class="form-select @error('province') border-red-400 @enderror">
                            <option value="">— Pilih Provinsi —</option>
                            @foreach($provinces as $prov)
                                <option value="{{ $prov }}" {{ old('province', $inst?->province) === $prov ? 'selected' : '' }}>
                                    {{ $prov }}
                                </option>
                            @endforeach
                        </select>
                        @error('province')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kode Pos --}}
                    <div>
                        <label class="form-label" for="postal_code">Kode Pos</label>
                        <input
                            type="text"
                            id="postal_code"
                            name="postal_code"
                            value="{{ old('postal_code', $inst?->postal_code) }}"
                            class="form-input font-mono"
                            placeholder="Contoh: 40256"
                            maxlength="5"
                            pattern="\d{5}"
                        >
                        @error('postal_code')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label class="form-label" for="phone">Nomor Telepon</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $inst?->phone) }}"
                            class="form-input"
                            placeholder="Contoh: (022) 1234567 / 08123456789"
                            maxlength="20"
                        >
                        @error('phone')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="form-label" for="email">Email Lembaga</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $inst?->email) }}"
                            class="form-input @error('email') border-red-400 @enderror"
                            placeholder="Contoh: info@sdn001cendekia.sch.id"
                            maxlength="100"
                        >
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Website --}}
                    <div>
                        <label class="form-label" for="website">Website</label>
                        <input
                            type="url"
                            id="website"
                            name="website"
                            value="{{ old('website', $inst?->website) }}"
                            class="form-input"
                            placeholder="https://sdn001cendekia.sch.id"
                            maxlength="100"
                        >
                        @error('website')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- =====================================================
             KOLOM KANAN (1/3): Logo, Tema, & Konfigurasi
        ===================================================== --}}
        <div class="space-y-6">

            {{-- Kartu: Logo Lembaga --}}
            <div class="card p-6">
                <h2 class="text-base font-semibold text-slate-800 mb-4 flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md bg-violet-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-violet-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    Logo Lembaga
                </h2>

                {{-- Preview Logo --}}
                <div
                    class="w-full aspect-square max-h-48 rounded-2xl border-2 border-dashed border-slate-200 flex items-center justify-center mb-4 overflow-hidden bg-slate-50 cursor-pointer hover:border-blue-300 transition-colors"
                    @click="$refs.logoInput.click()"
                    x-ref="logoPreviewContainer"
                >
                    <template x-if="logoPreview">
                        <img :src="logoPreview" alt="Preview Logo" class="w-full h-full object-contain p-3">
                    </template>
                    <template x-if="!logoPreview">
                        @if($isEdit && $inst->logo_path)
                            <img src="{{ asset('storage/' . $inst->logo_path) }}" alt="Logo {{ $inst->name }}" class="w-full h-full object-contain p-3">
                        @else
                            <div class="text-center p-4">
                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-xs text-slate-400 font-medium">Klik untuk upload logo</p>
                                <p class="text-xs text-slate-300 mt-0.5">JPG, PNG, WebP, SVG · Maks. 2 MB</p>
                            </div>
                        @endif
                    </template>
                </div>

                <input
                    type="file"
                    id="logo"
                    name="logo"
                    accept="image/jpeg,image/png,image/webp,image/svg+xml"
                    class="hidden"
                    x-ref="logoInput"
                    @change="previewLogo($event)"
                >

                <div class="flex gap-2">
                    <button
                        type="button"
                        @click="$refs.logoInput.click()"
                        class="flex-1 btn btn-outline btn-sm"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        Upload Logo
                    </button>
                    @if($isEdit && $inst->logo_path)
                        <button
                            type="button"
                            @click="removeLogo()"
                            class="btn btn-sm btn-outline text-red-500 hover:bg-red-50 border-red-200"
                            title="Hapus logo"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        <input type="hidden" name="remove_logo" x-ref="removeLogoInput" value="0">
                    @endif
                </div>

                @error('logo')
                    <p class="form-error mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kartu: Warna Tema --}}
            <div class="card p-6">
                <h2 class="text-base font-semibold text-slate-800 mb-4 flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md bg-pink-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-pink-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 2a2 2 0 00-2 2v11a3 3 0 106 0V4a2 2 0 00-2-2H4zm1 14a1 1 0 100-2 1 1 0 000 2zm5-1.757l4.9-4.9a2 2 0 000-2.828L13.485 5.1a2 2 0 00-2.828 0L10 5.757v8.486zM16 18H9.071l6-6H16a2 2 0 012 2v2a2 2 0 01-2 2z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    Warna Tema
                </h2>

                {{-- Color Picker + Preview --}}
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <input
                            type="color"
                            id="theme_color_picker"
                            x-model="themeColor"
                            @input="syncColor()"
                            class="w-14 h-10 rounded-xl border border-slate-200 cursor-pointer p-1"
                            title="Pilih warna tema"
                        >
                        <div class="flex-1 relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-mono">#</span>
                            <input
                                type="text"
                                id="theme_color"
                                name="theme_color"
                                x-model="themeColorHex"
                                @input="syncHex()"
                                class="form-input pl-7 font-mono uppercase"
                                placeholder="2563eb"
                                maxlength="7"
                                pattern="^#?[0-9A-Fa-f]{6}$"
                            >
                        </div>
                    </div>

                    {{-- Palet Warna Preset --}}
                    <div>
                        <p class="text-xs text-slate-400 mb-2">Warna Preset:</p>
                        <div class="grid grid-cols-8 gap-1.5">
                            @foreach(['#2563eb','#7c3aed','#059669','#dc2626','#d97706','#0891b2','#be185d','#334155','#1d4ed8','#4f46e5','#047857','#b91c1c','#b45309','#0e7490','#9d174d','#475569'] as $color)
                                <button
                                    type="button"
                                    @click="setColor('{{ $color }}')"
                                    class="w-full aspect-square rounded-lg border-2 transition-all hover:scale-110"
                                    :class="themeColor === '{{ $color }}' ? 'border-slate-800 scale-110' : 'border-transparent'"
                                    style="background-color: {{ $color }};"
                                    title="{{ $color }}"
                                ></button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Preview Badge --}}
                    <div class="rounded-xl p-3 border border-slate-100 bg-slate-50">
                        <p class="text-xs text-slate-400 mb-2">Preview:</p>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                                 :style="'background-color: ' + themeColor">
                                {{ strtoupper(substr($inst?->name ?? 'AB', 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-800">{{ $inst?->name ?? 'Nama Lembaga' }}</p>
                                <p class="text-xs" :style="'color: ' + themeColor">Warna tema aktif</p>
                            </div>
                        </div>
                    </div>
                </div>

                @error('theme_color')
                    <p class="form-error mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kartu: Konfigurasi Kwitansi --}}
            <div class="card p-6">
                <h2 class="text-base font-semibold text-slate-800 mb-4 flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md bg-amber-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    Konfigurasi Kwitansi
                </h2>

                <div class="space-y-4">
                    {{-- Prefix Nomor Kwitansi --}}
                    <div>
                        <label class="form-label" for="receipt_prefix">Prefix Nomor Kwitansi</label>
                        <input
                            type="text"
                            id="receipt_prefix"
                            name="receipt_prefix"
                            value="{{ old('receipt_prefix', $inst?->receipt_prefix ?? 'KWT') }}"
                            class="form-input font-mono uppercase @error('receipt_prefix') border-red-400 @enderror"
                            placeholder="KWT"
                            maxlength="10"
                            style="text-transform: uppercase;"
                        >
                        <p class="form-hint">Contoh: KWT → KWT-SDN001-20250124-0001</p>
                        @error('receipt_prefix')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Footer Kwitansi --}}
                    <div>
                        <label class="form-label" for="receipt_footer">Footer Kwitansi / Struk</label>
                        <textarea
                            id="receipt_footer"
                            name="receipt_footer"
                            rows="4"
                            class="form-textarea text-sm @error('receipt_footer') border-red-400 @enderror"
                            placeholder="Contoh:&#10;Terima kasih atas kepercayaan Anda.&#10;Kwitansi ini sah tanpa tanda tangan basah.&#10;&#10;SDN 001 Cendekia - Unggul Berkarakter"
                            maxlength="500"
                        >{{ old('receipt_footer', $inst?->receipt_footer) }}</textarea>
                        <p class="form-hint">Teks yang muncul di bagian bawah kwitansi cetak</p>
                        @error('receipt_footer')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Preview Struk Mini --}}
                    <div class="rounded-xl border border-slate-200 overflow-hidden text-xs">
                        <div class="p-2 text-white text-center font-semibold" :style="'background-color: ' + themeColor">
                            KWITANSI PEMBAYARAN
                        </div>
                        <div class="p-3 bg-white space-y-1.5">
                            <div class="flex justify-between text-slate-600">
                                <span>No. Kwitansi:</span>
                                <span class="font-mono font-semibold">KWT-SDN001-001</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Nama Siswa:</span>
                                <span>Budi Santoso</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Total Bayar:</span>
                                <span class="font-bold text-emerald-600">Rp 150.000</span>
                            </div>
                            <div class="border-t border-dashed border-slate-200 pt-2 text-center text-slate-400 text-[10px]">
                                Footer kwitansi muncul di sini
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         TOMBOL AKSI
    ============================================================ --}}
    <div class="flex items-center justify-between mt-6 pt-6 border-t border-slate-200">
        <a href="{{ route('super-admin.institutions.index') }}" class="btn btn-outline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar
        </a>

        <div class="flex gap-3">
            <button type="reset" class="btn btn-outline" @click="resetForm()">
                Reset Form
            </button>
            <button
                type="submit"
                class="btn btn-primary"
                :disabled="isSubmitting"
            >
                <template x-if="!isSubmitting">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Lembaga' }}
                    </span>
                </template>
                <template x-if="isSubmitting">
                    <span class="flex items-center gap-2">
                        <div class="spinner"></div>
                        Menyimpan...
                    </span>
                </template>
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
function institutionForm() {
    return {
        themeColor: '{{ old('theme_color', $inst?->theme_color ?? '#2563eb') }}',
        themeColorHex: '{{ ltrim(old('theme_color', $inst?->theme_color ?? '#2563eb'), '#') }}',
        logoPreview: null,
        isSubmitting: false,

        init() {
            // Sync input color picker
            document.getElementById('theme_color_picker').value = this.themeColor;
        },

        syncColor() {
            this.themeColor = document.getElementById('theme_color_picker').value;
            this.themeColorHex = this.themeColor.replace('#', '');
            document.getElementById('theme_color').value = this.themeColor;
        },

        syncHex() {
            let hex = this.themeColorHex.replace('#', '');
            if (/^[0-9A-Fa-f]{6}$/.test(hex)) {
                this.themeColor = '#' + hex;
                document.getElementById('theme_color_picker').value = this.themeColor;
                document.getElementById('theme_color').value = this.themeColor;
            }
        },

        setColor(color) {
            this.themeColor = color;
            this.themeColorHex = color.replace('#', '');
            document.getElementById('theme_color_picker').value = color;
            document.getElementById('theme_color').value = color;
        },

        previewLogo(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Validasi ukuran (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file logo maksimal 2 MB!');
                event.target.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                this.logoPreview = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        removeLogo() {
            this.logoPreview = null;
            if (this.$refs.removeLogoInput) {
                this.$refs.removeLogoInput.value = '1';
            }
            if (this.$refs.logoInput) {
                this.$refs.logoInput.value = '';
            }
            // Ganti preview container agar tampil placeholder
            const container = this.$refs.logoPreviewContainer;
            if (container) {
                container.innerHTML = `
                    <div class="text-center p-4">
                        <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs text-slate-400 font-medium">Klik untuk upload logo</p>
                        <p class="text-xs text-slate-300 mt-0.5">JPG, PNG, WebP, SVG · Maks. 2 MB</p>
                    </div>
                `;
            }
        },

        submitForm() {
            this.isSubmitting = true;
            document.getElementById('institutionForm').submit();
        },

        resetForm() {
            this.logoPreview = null;
            this.themeColor = '#2563eb';
            this.themeColorHex = '2563eb';
        }
    }
}
</script>
@endpush
