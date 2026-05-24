<x-app-layout>
    <x-slot name="title">Generate Tagihan Massal</x-slot>

    {{-- HEADER --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.tagihan.index') }}"
           class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Generate Tagihan Massal</h1>
            <p class="text-slate-500 text-sm mt-0.5">Buat tagihan sekaligus untuk banyak siswa</p>
        </div>
    </div>

    {{-- ======================================================
         WIZARD Alpine.js (3 Langkah)
    ====================================================== --}}
    <div
        x-data="generateWizard()"
        x-init="init()"
        class="space-y-6"
    >
        {{-- PROGRESS BAR LANGKAH --}}
        <div class="card p-5">
            <div class="flex items-center">
                @foreach(['Pilih Jenis & Periode', 'Pilih Kelas & Siswa', 'Konfirmasi'] as $i => $stepLabel)
                    <div class="flex items-center {{ $i < 2 ? 'flex-1' : '' }}">
                        <div class="flex items-center gap-2">
                            <div
                                class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold transition-all"
                                :class="step > {{ $i }} ? 'bg-emerald-500 text-white' :
                                         (step === {{ $i + 1 }} ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-400')"
                            >
                                <template x-if="step > {{ $i + 1 }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </template>
                                <template x-if="step <= {{ $i + 1 }}">
                                    <span>{{ $i + 1 }}</span>
                                </template>
                            </div>
                            <span
                                class="text-sm font-medium hidden sm:block"
                                :class="step === {{ $i + 1 }} ? 'text-blue-700' : (step > {{ $i + 1 }} ? 'text-emerald-600' : 'text-slate-400')"
                            >{{ $stepLabel }}</span>
                        </div>
                        @if($i < 2)
                            <div class="flex-1 mx-3 h-0.5 transition-all"
                                 :class="{{ $i + 2 }} <= step ? 'bg-emerald-400' : 'bg-slate-200'"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ======================================
             LANGKAH 1: Jenis Pembayaran & Periode
        ====================================== --}}
        <div x-show="step === 1" x-cloak class="card p-6">
            <h2 class="text-base font-semibold text-slate-800 mb-5">Langkah 1 — Pilih Jenis Pembayaran & Periode</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                {{-- Jenis Pembayaran --}}
                <div class="sm:col-span-2">
                    <label class="form-label">Jenis Pembayaran <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($jenisList as $jenis)
                            <label
                                class="flex items-center gap-4 p-4 rounded-xl border-2 cursor-pointer transition-all"
                                :class="selectedJenis?.id === {{ $jenis->id }}
                                    ? 'border-blue-500 bg-blue-50'
                                    : 'border-slate-200 hover:border-blue-300 hover:bg-slate-50'"
                                @click="selectJenis({{ $jenis->toJson() }})"
                            >
                                <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-slate-800">{{ $jenis->name }}</p>
                                    <p class="text-sm text-blue-600 font-bold">{{ $jenis->formatted_amount }}</p>
                                    <p class="text-xs text-slate-400">{{ $jenis->frequency_label }}</p>
                                </div>
                                <div class="w-5 h-5 rounded-full border-2 flex-shrink-0 transition-all"
                                     :class="selectedJenis?.id === {{ $jenis->id }}
                                         ? 'border-blue-500 bg-blue-500'
                                         : 'border-slate-300'">
                                    <div class="w-full h-full flex items-center justify-center">
                                        <div class="w-2 h-2 rounded-full bg-white"
                                             x-show="selectedJenis?.id === {{ $jenis->id }}"></div>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    <p class="form-error mt-2" x-show="errors.jenis" x-text="errors.jenis"></p>
                </div>

                {{-- Nominal Custom --}}
                <div>
                    <label class="form-label">Nominal Kustom (opsional)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 text-sm">Rp</span>
                        <input type="number" x-model="customAmount" class="form-input pl-10"
                               placeholder="Kosongkan = pakai nominal default" min="0" step="1000">
                    </div>
                    <p class="form-hint">
                        Jika diisi, akan menimpa nominal default jenis pembayaran.
                    </p>
                </div>

                {{-- Bulan --}}
                <div>
                    <label class="form-label">Bulan Tagihan</label>
                    <select x-model="selectedMonth" class="form-select">
                        <option value="">— Pilih (opsional untuk non-bulanan) —</option>
                        @foreach(['Januari'=>1,'Februari'=>2,'Maret'=>3,'April'=>4,'Mei'=>5,'Juni'=>6,'Juli'=>7,'Agustus'=>8,'September'=>9,'Oktober'=>10,'November'=>11,'Desember'=>12] as $nama => $val)
                            <option value="{{ $val }}">{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tahun --}}
                <div>
                    <label class="form-label">Tahun Tagihan <span class="text-red-500">*</span></label>
                    <select x-model="selectedYear" class="form-select">
                        @for($y = date('Y') + 1; $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <p class="form-error mt-1" x-show="errors.year" x-text="errors.year"></p>
                </div>

                {{-- Jatuh Tempo --}}
                <div>
                    <label class="form-label">Tanggal Jatuh Tempo <span class="text-red-500">*</span></label>
                    <input type="date" x-model="dueDate" class="form-input"
                           :min="new Date().toISOString().split('T')[0]">
                    <p class="form-error mt-1" x-show="errors.dueDate" x-text="errors.dueDate"></p>
                </div>
            </div>

            {{-- Preview Nominal --}}
            <div x-show="selectedJenis" class="mt-5 p-4 bg-blue-50 rounded-xl border border-blue-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-blue-800" x-text="selectedJenis?.name ?? ''"></p>
                        <p class="text-blue-600 text-sm mt-0.5">
                            Nominal per siswa:
                            <strong x-text="customAmount ? 'Rp ' + Number(customAmount).toLocaleString('id-ID') : (selectedJenis?.formatted_amount ?? '—')"></strong>
                        </p>
                    </div>
                    <div class="text-right text-sm text-blue-600">
                        Periode: <strong x-text="periodeLabel"></strong>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button type="button" @click="goStep2()" class="btn btn-primary">
                    Lanjut Pilih Kelas
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- ======================================
             LANGKAH 2: Pilih Kelas & Siswa
        ====================================== --}}
        <div x-show="step === 2" x-cloak class="space-y-5">

            {{-- Pilih Kelas --}}
            <div class="card p-6">
                <h2 class="text-base font-semibold text-slate-800 mb-4">Langkah 2 — Pilih Kelas yang Akan Digenerate</h2>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 mb-4">
                    <label
                        class="flex items-center gap-3 p-3 rounded-xl border-2 cursor-pointer transition-all hover:border-blue-300"
                        :class="selectedKelasIds.length === {{ count($kelasList) }} ? 'border-blue-500 bg-blue-50' : 'border-slate-200'"
                        @click="toggleAllKelas()"
                    >
                        <input type="checkbox" :checked="selectedKelasIds.length === {{ count($kelasList) }}" class="w-4 h-4 rounded text-blue-600" @click.prevent>
                        <span class="text-sm font-medium text-slate-700">Semua Kelas</span>
                    </label>

                    @foreach($kelasList as $kls)
                        <label
                            class="flex items-center gap-3 p-3 rounded-xl border-2 cursor-pointer transition-all hover:border-blue-300"
                            :class="selectedKelasIds.includes({{ $kls->id }}) ? 'border-blue-500 bg-blue-50' : 'border-slate-200'"
                            @click="toggleKelas({{ $kls->id }})"
                        >
                            <input type="checkbox" :checked="selectedKelasIds.includes({{ $kls->id }})" class="w-4 h-4 rounded text-blue-600" @click.prevent>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $kls->name }}</p>
                                <p class="text-xs text-slate-400">{{ $kls->students_count }} siswa aktif</p>
                            </div>
                        </label>
                    @endforeach
                </div>

                <p class="form-error" x-show="errors.kelas" x-text="errors.kelas"></p>

                <button
                    type="button"
                    @click="loadPreview()"
                    class="btn btn-outline"
                    :disabled="selectedKelasIds.length === 0 || isLoadingPreview"
                >
                    <template x-if="!isLoadingPreview">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Preview Daftar Siswa
                        </span>
                    </template>
                    <template x-if="isLoadingPreview">
                        <span class="flex items-center gap-2"><div class="spinner"></div> Memuat...</span>
                    </template>
                </button>
            </div>

            {{-- Preview Tabel Siswa --}}
            <div class="card overflow-hidden" x-show="previewStudents.length > 0">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-slate-800">Pratinjau Siswa</h3>
                        <p class="text-sm text-slate-500 mt-0.5">
                            <span class="text-emerald-600 font-semibold" x-text="jumlahBaru"></span> akan digenerate ·
                            <span class="text-amber-600 font-semibold" x-text="jumlahDilewati"></span> dilewati (sudah ada)
                        </p>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input type="checkbox" x-model="selectAllStudents" @change="toggleSelectAll()" class="w-4 h-4 rounded text-blue-600">
                        Pilih Semua
                    </label>
                </div>
                <div class="max-h-80 overflow-y-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 sticky top-0">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500 w-10"></th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500">NIS</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500">Nama Siswa</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500">Kelas</th>
                                <th class="px-4 py-2 text-center text-xs font-semibold text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="s in previewStudents" :key="s.id">
                                <tr class="border-t border-slate-50"
                                    :class="s.sudah_ada ? 'opacity-50' : ''">
                                    <td class="px-4 py-2">
                                        <input type="checkbox"
                                               :value="s.id"
                                               :checked="!s.sudah_ada && selectedStudentIds.includes(s.id)"
                                               :disabled="s.sudah_ada"
                                               @change="toggleStudent(s.id)"
                                               class="w-4 h-4 rounded text-blue-600">
                                    </td>
                                    <td class="px-4 py-2 font-mono text-slate-600" x-text="s.nis"></td>
                                    <td class="px-4 py-2 font-medium text-slate-800" x-text="s.nama"></td>
                                    <td class="px-4 py-2 text-slate-600" x-text="s.kelas"></td>
                                    <td class="px-4 py-2 text-center">
                                        <template x-if="s.sudah_ada">
                                            <span class="inline-flex items-center gap-1 text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                                Sudah Ada
                                            </span>
                                        </template>
                                        <template x-if="!s.sudah_ada">
                                            <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                Akan Dibuat
                                            </span>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <button type="button" @click="step = 1" class="btn btn-outline">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </button>
                <button
                    type="button"
                    @click="goStep3()"
                    class="btn btn-primary"
                    :disabled="selectedStudentIds.length === 0"
                >
                    Lanjut Konfirmasi (<span x-text="selectedStudentIds.length"></span> siswa)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- ======================================
             LANGKAH 3: Konfirmasi & Generate
        ====================================== --}}
        <div x-show="step === 3" x-cloak class="card p-6">
            <h2 class="text-base font-semibold text-slate-800 mb-5">Langkah 3 — Konfirmasi & Generate</h2>

            {{-- Ringkasan --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                <div class="p-4 bg-blue-50 rounded-xl">
                    <p class="text-xs text-blue-400 font-semibold uppercase">Jenis Pembayaran</p>
                    <p class="font-bold text-blue-800 mt-1" x-text="selectedJenis?.name ?? '—'"></p>
                </div>
                <div class="p-4 bg-violet-50 rounded-xl">
                    <p class="text-xs text-violet-400 font-semibold uppercase">Periode</p>
                    <p class="font-bold text-violet-800 mt-1" x-text="periodeLabel"></p>
                </div>
                <div class="p-4 bg-emerald-50 rounded-xl">
                    <p class="text-xs text-emerald-400 font-semibold uppercase">Nominal / Siswa</p>
                    <p class="font-bold text-emerald-800 mt-1" x-text="customAmount ? 'Rp ' + Number(customAmount).toLocaleString('id-ID') : (selectedJenis?.formatted_amount ?? '—')"></p>
                </div>
                <div class="p-4 bg-amber-50 rounded-xl">
                    <p class="text-xs text-amber-400 font-semibold uppercase">Jumlah Siswa</p>
                    <p class="font-bold text-amber-800 mt-1" x-text="selectedStudentIds.length + ' siswa'"></p>
                </div>
            </div>

            {{-- Total Estimasi --}}
            <div class="p-4 bg-slate-800 rounded-xl text-white mb-5">
                <div class="flex items-center justify-between">
                    <p class="text-slate-300">Total Tagihan yang Akan Dibuat:</p>
                    <p class="text-2xl font-bold" x-text="'Rp ' + estimasiTotal.toLocaleString('id-ID')"></p>
                </div>
                <p class="text-slate-400 text-xs mt-1">
                    Jatuh Tempo: <span class="text-white" x-text="dueDate ? new Date(dueDate).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) : '—'"></span>
                </p>
            </div>

            {{-- Peringatan --}}
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-800 mb-5">
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>Tagihan yang sudah ada untuk periode ini akan <strong>dilewati secara otomatis</strong>. Proses ini tidak dapat dibatalkan massal setelah dilakukan.</span>
                </div>
            </div>

            {{-- Form Generate --}}
            <form
                method="POST"
                action="{{ route('admin.tagihan.generate.store') }}"
                id="formGenerate"
                @submit.prevent="submitGenerate()"
            >
                @csrf
                <input type="hidden" name="payment_type_id" :value="selectedJenis?.id">
                <input type="hidden" name="month" :value="selectedMonth ?? ''">
                <input type="hidden" name="year" :value="selectedYear">
                <input type="hidden" name="due_date" :value="dueDate">
                <input type="hidden" name="custom_amount" :value="customAmount ?? ''">
                <template x-for="sid in selectedStudentIds">
                    <input type="hidden" name="student_ids[]" :value="sid">
                </template>

                <div class="flex items-center justify-between">
                    <button type="button" @click="step = 2" class="btn btn-outline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Kembali
                    </button>
                    <button type="submit" class="btn btn-primary" :disabled="isSubmitting">
                        <template x-if="!isSubmitting">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Generate <span x-text="selectedStudentIds.length"></span> Tagihan
                            </span>
                        </template>
                        <template x-if="isSubmitting">
                            <span class="flex items-center gap-2">
                                <div class="spinner"></div>
                                Sedang Memproses...
                            </span>
                        </template>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
    function generateWizard() {
        return {
            step: 1,
            selectedJenis:     null,
            customAmount:      '',
            selectedMonth:     {{ date('n') }},
            selectedYear:      {{ date('Y') }},
            dueDate:           '{{ date('Y-m-t') }}',  // Akhir bulan ini
            selectedKelasIds:  [],
            selectedStudentIds:[],
            previewStudents:   [],
            selectAllStudents: false,
            jumlahBaru:        0,
            jumlahDilewati:    0,
            isLoadingPreview:  false,
            isSubmitting:      false,
            errors: {},

            init() {
                // Set due date ke akhir bulan berjalan secara default
                const now = new Date();
                const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                this.dueDate = lastDay.toISOString().split('T')[0];
                this.selectedMonth = now.getMonth() + 1;
                this.selectedYear  = now.getFullYear();
            },

            get periodeLabel() {
                const bulan = ['','Januari','Februari','Maret','April','Mei','Juni',
                               'Juli','Agustus','September','Oktober','November','Desember'];
                if (this.selectedMonth) {
                    return (bulan[this.selectedMonth] || '') + ' ' + this.selectedYear;
                }
                return String(this.selectedYear);
            },

            get estimasiTotal() {
                const nominal = this.customAmount
                    ? parseFloat(this.customAmount)
                    : parseFloat(this.selectedJenis?.amount ?? 0);
                return nominal * this.selectedStudentIds.length;
            },

            selectJenis(jenis) {
                this.selectedJenis = jenis;
                // Auto-set bulan jika frekuensi bulanan
                if (jenis.frequency === 'bulanan' && !this.selectedMonth) {
                    this.selectedMonth = new Date().getMonth() + 1;
                }
            },

            goStep2() {
                this.errors = {};
                if (!this.selectedJenis) {
                    this.errors.jenis = 'Pilih salah satu jenis pembayaran.';
                    return;
                }
                if (!this.selectedYear) {
                    this.errors.year = 'Tahun wajib dipilih.';
                    return;
                }
                if (!this.dueDate) {
                    this.errors.dueDate = 'Tanggal jatuh tempo wajib diisi.';
                    return;
                }
                this.step = 2;
            },

            goStep3() {
                if (this.selectedStudentIds.length === 0) return;
                this.step = 3;
            },

            toggleKelas(id) {
                const idx = this.selectedKelasIds.indexOf(id);
                if (idx > -1) this.selectedKelasIds.splice(idx, 1);
                else this.selectedKelasIds.push(id);
                // Reset preview
                this.previewStudents = [];
                this.selectedStudentIds = [];
            },

            toggleAllKelas() {
                const allIds = {{ $kelasList->pluck('id')->toJson() }};
                if (this.selectedKelasIds.length === allIds.length) {
                    this.selectedKelasIds = [];
                } else {
                    this.selectedKelasIds = [...allIds];
                }
                this.previewStudents = [];
                this.selectedStudentIds = [];
            },

            async loadPreview() {
                if (this.selectedKelasIds.length === 0 || this.isLoadingPreview) return;
                this.isLoadingPreview = true;

                try {
                    const params = new URLSearchParams({
                        payment_type_id: this.selectedJenis.id,
                        year:            this.selectedYear,
                    });
                    if (this.selectedMonth) params.append('month', this.selectedMonth);
                    this.selectedKelasIds.forEach(id => params.append('kelas_ids[]', id));

                    const res = await fetch('{{ route('admin.tagihan.generate.preview') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept':       'application/json',
                        },
                        body: params.toString(),
                    });
                    const data = await res.json();

                    this.previewStudents    = data.students;
                    this.jumlahBaru         = data.jumlah_baru;
                    this.jumlahDilewati     = data.jumlah_dilewati;
                    // Auto-select siswa yang belum ada tagihannya
                    this.selectedStudentIds = data.students.filter(s => !s.sudah_ada).map(s => s.id);
                    this.selectAllStudents  = true;
                } catch (e) {
                    alert('Gagal memuat data siswa. Silakan coba lagi.');
                } finally {
                    this.isLoadingPreview = false;
                }
            },

            toggleStudent(id) {
                const idx = this.selectedStudentIds.indexOf(id);
                if (idx > -1) this.selectedStudentIds.splice(idx, 1);
                else this.selectedStudentIds.push(id);
            },

            toggleSelectAll() {
                if (this.selectAllStudents) {
                    this.selectedStudentIds = this.previewStudents.filter(s => !s.sudah_ada).map(s => s.id);
                } else {
                    this.selectedStudentIds = [];
                }
            },

            submitGenerate() {
                this.isSubmitting = true;
                document.getElementById('formGenerate').submit();
            }
        }
    }
    </script>
    @endpush
</x-app-layout>
