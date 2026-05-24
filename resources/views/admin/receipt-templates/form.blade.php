<x-app-layout>
    <x-slot name="title">{{ $isEdit ? 'Edit Template Kwitansi' : 'Buat Template Kwitansi' }}</x-slot>

    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.template.index') }}"
           class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                {{ $isEdit ? 'Edit Template Kwitansi' : 'Buat Template Kwitansi Baru' }}
            </h1>
            <p class="text-slate-500 text-sm mt-0.5">Kustomisasi tampilan struk/kwitansi lembaga Anda</p>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-5"><x-alert type="error" title="Data tidak valid!" :message="'Periksa kembali ' . $errors->count() . ' kesalahan berikut.'" /></div>
    @endif

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.template.update', $template->id) : route('admin.template.store') }}"
        x-data="templateEditor()"
        x-init="initPreview()"
    >
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

            {{-- =============================== KIRI: FORM =============================== --}}
            <div class="space-y-5">

                <div class="card p-6">
                    <h2 class="font-semibold text-slate-800 mb-4">Pengaturan Dasar</h2>
                    <div class="space-y-4">

                        <div>
                            <label class="form-label" for="nama_template">Nama Template <span class="text-red-500">*</span></label>
                            <input type="text" id="nama_template" name="name"
                                   value="{{ old('name', $template?->name) }}"
                                   class="form-input @error('name') border-red-400 @enderror"
                                   placeholder="Contoh: Kwitansi Utama A4" required>
                            @error('name')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="form-label" for="paper_size">Ukuran Kertas <span class="text-red-500">*</span></label>
                                <select id="paper_size" name="paper_size" class="form-select" x-model="paperSize" required>
                                    <option value="a4"         {{ old('paper_size', $template?->paper_size ?? 'a4') === 'a4' ? 'selected' : '' }}>A4 (210 × 297 mm)</option>
                                    <option value="thermal-80" {{ old('paper_size', $template?->paper_size) === 'thermal-80' ? 'selected' : '' }}>Thermal 80mm</option>
                                    <option value="thermal-58" {{ old('paper_size', $template?->paper_size) === 'thermal-58' ? 'selected' : '' }}>Thermal 58mm</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="primary_color">Warna Utama</label>
                                <div class="flex gap-2">
                                    <input type="color" id="primary_color" name="primary_color"
                                           value="{{ old('primary_color', $template?->primary_color ?? '#1e40af') }}"
                                           class="h-10 w-16 rounded-lg border border-slate-200 cursor-pointer"
                                           x-model="primaryColor"
                                           @input="updatePreview()">
                                    <input type="text" x-model="primaryColor" @input="updatePreview()"
                                           class="form-input font-mono flex-1" maxlength="7" placeholder="#1e40af">
                                </div>
                                @error('primary_color')<p class="form-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="form-label" for="font_family">Font</label>
                                <select id="font_family" name="font_family" class="form-select">
                                    @foreach(['DejaVu Sans', 'Arial', 'Times New Roman', 'Courier New'] as $font)
                                        <option value="{{ $font }}" {{ old('font_family', $template?->font_family ?? 'DejaVu Sans') === $font ? 'selected' : '' }}>{{ $font }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex flex-col gap-3 justify-end pb-1">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="show_qrcode" value="0">
                                    <input type="checkbox" name="show_qrcode" value="1"
                                           {{ old('show_qrcode', $template?->show_qrcode ?? true) ? 'checked' : '' }}
                                           class="w-4 h-4 rounded text-blue-600">
                                    <span class="text-sm text-slate-700">Tampilkan QR Code</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="show_watermark" value="0">
                                    <input type="checkbox" name="show_watermark" value="1"
                                           {{ old('show_watermark', $template?->show_watermark ?? false) ? 'checked' : '' }}
                                           class="w-4 h-4 rounded text-blue-600">
                                    <span class="text-sm text-slate-700">Watermark "LUNAS"</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="is_default" value="0">
                                    <input type="checkbox" name="is_default" value="1"
                                           {{ old('is_default', $template?->is_default ?? false) ? 'checked' : '' }}
                                           class="w-4 h-4 rounded text-blue-600">
                                    <span class="text-sm text-slate-700">Jadikan template default</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Header & Footer --}}
                <div class="card p-6">
                    <h2 class="font-semibold text-slate-800 mb-2">Teks Header & Footer</h2>
                    <p class="text-xs text-slate-400 mb-4">
                        Gunakan placeholder:
                        <code class="bg-slate-100 px-1 rounded text-xs">{{school_name}}</code>
                        <code class="bg-slate-100 px-1 rounded text-xs">{{student_name}}</code>
                        <code class="bg-slate-100 px-1 rounded text-xs">{{receipt_number}}</code>
                        <code class="bg-slate-100 px-1 rounded text-xs">{{payment_date}}</code>
                        <code class="bg-slate-100 px-1 rounded text-xs">{{amount}}</code>
                        <code class="bg-slate-100 px-1 rounded text-xs">{{cashier_name}}</code>
                    </p>
                    <div class="space-y-4">
                        <div>
                            <label class="form-label" for="header_text">Teks Header (opsional)</label>
                            <textarea id="header_text" name="header_text" rows="3" class="form-textarea"
                                      placeholder="Misal: Selamat datang di {{school_name}}. Bayarkan SPP sebelum tanggal 10!"
                                      @input="updatePreview()">{{ old('header_text', $template?->header_text) }}</textarea>
                        </div>
                        <div>
                            <label class="form-label" for="footer_text">Teks Footer</label>
                            <textarea id="footer_text" name="footer_text" rows="3" class="form-textarea"
                                      @input="updatePreview()">{{ old('footer_text', $template?->footer_text ?? 'Terima kasih atas kepercayaan Anda. Kwitansi ini merupakan bukti pembayaran yang sah.') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- CSS Custom --}}
                <div class="card p-6" x-data="{ showCss: false }">
                    <button type="button" @click="showCss = !showCss" class="flex items-center justify-between w-full">
                        <h2 class="font-semibold text-slate-800">CSS Kustom (Lanjutan)</h2>
                        <svg class="w-4 h-4 text-slate-400 transition-transform" :class="showCss ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="showCss" x-cloak class="mt-4">
                        <textarea name="custom_css" rows="6" class="form-textarea font-mono text-xs"
                                  placeholder=".header { font-size: 14px; }">{{ old('custom_css', $template?->custom_css) }}</textarea>
                        <p class="form-hint mt-1">CSS akan diterapkan langsung pada template PDF kwitansi.</p>
                    </div>
                </div>
            </div>

            {{-- =============================== KANAN: PREVIEW =============================== --}}
            <div class="xl:sticky xl:top-6 xl:self-start">
                <div class="card overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="font-semibold text-slate-800">Preview Live</h3>
                        <span class="text-xs text-slate-400" x-text="paperSize === 'a4' ? 'Format A4' : (paperSize === 'thermal-80' ? 'Thermal 80mm' : 'Thermal 58mm')"></span>
                    </div>

                    {{-- Mock Preview --}}
                    <div class="p-5 bg-slate-100 min-h-[500px]">
                        <div
                            class="bg-white shadow-lg mx-auto transition-all duration-300 font-mono overflow-hidden"
                            :style="`max-width: ${paperSize === 'a4' ? '520px' : (paperSize === 'thermal-80' ? '240px' : '175px')};`"
                        >
                            {{-- Simulasi header kwitansi --}}
                            <div class="p-5">
                                <div class="flex justify-between items-start pb-4 mb-4" :style="`border-bottom: 2.5px solid ${primaryColor};`">
                                    <div>
                                        <p class="font-bold text-sm" :style="`color: ${primaryColor};`">Nama Sekolah</p>
                                        <p class="text-xs text-slate-400">Jl. Pendidikan No. 1, Kota</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-slate-400 uppercase tracking-wider">Kwitansi</p>
                                        <p class="font-bold text-xs font-mono" :style="`color: ${primaryColor};`">KWT-XXX-2024-0001</p>
                                        <p class="text-xs text-slate-400">24/01/2024</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2 mb-4">
                                    <div class="bg-slate-50 p-3 rounded-lg">
                                        <p class="text-[9px] font-bold text-slate-400 uppercase mb-1.5">Data Siswa</p>
                                        <p class="text-xs font-semibold text-slate-800">Budi Santoso</p>
                                        <p class="text-xs text-slate-500">NIS: 20240001</p>
                                        <p class="text-xs text-slate-500">Kelas 7A</p>
                                    </div>
                                    <div class="bg-slate-50 p-3 rounded-lg">
                                        <p class="text-[9px] font-bold text-slate-400 uppercase mb-1.5">Tagihan</p>
                                        <p class="text-xs font-semibold text-slate-800">SPP Bulanan</p>
                                        <p class="text-xs text-slate-500">Januari 2024</p>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <div class="text-white text-xs py-2 px-3 flex justify-between rounded-t-lg"
                                         :style="`background-color: ${primaryColor};`">
                                        <span>Keterangan</span><span>Dibayar</span>
                                    </div>
                                    <div class="border border-slate-100 px-3 py-2 flex justify-between text-xs">
                                        <span>SPP — Januari 2024</span>
                                        <strong :style="`color: ${primaryColor};`">Rp 300.000</strong>
                                    </div>
                                </div>

                                <div class="text-right text-xs text-slate-500">
                                    Kembalian: <strong class="text-emerald-600">Rp 0</strong><br>
                                    Sisa: <strong class="text-emerald-600">LUNAS</strong>
                                </div>

                                {{-- Preview footer --}}
                                <div class="mt-4 pt-3 border-t border-dashed border-slate-200 text-center text-[10px] text-slate-400">
                                    <p x-text="document.getElementById('footer_text')?.value || 'Terima kasih atas pembayaran Anda.'"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Aksi --}}
        <div class="flex items-center justify-between mt-6 pt-6 border-t border-slate-200">
            <a href="{{ route('admin.template.index') }}" class="btn btn-outline">Kembali</a>
            <button type="submit" class="btn btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ $isEdit ? 'Simpan Perubahan' : 'Buat Template' }}
            </button>
        </div>
    </form>

    @push('scripts')
    <script>
    function templateEditor() {
        return {
            primaryColor: '{{ old('primary_color', $template?->primary_color ?? '#1e40af') }}',
            paperSize:    '{{ old('paper_size', $template?->paper_size ?? 'a4') }}',

            initPreview() { /* preview dihitung reactive via Alpine */ },
            updatePreview() { /* Reactive sudah via x-model */ },
        }
    }
    </script>
    @endpush
</x-app-layout>
