<x-app-layout>
    <x-slot name="title">Input Pembayaran</x-slot>

    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.pembayaran.index') }}"
           class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Catat Pembayaran</h1>
            <p class="text-slate-500 text-sm mt-0.5">Input transaksi pembayaran tagihan siswa</p>
        </div>
    </div>

    @if(session('error'))
        <div class="mb-5"><x-alert type="error" :message="session('error')" /></div>
    @endif

    {{-- ============================================================
         ALPINE.JS FORM CONTROLLER
    ============================================================ --}}
    <form
        method="POST"
        action="{{ route('admin.pembayaran.store') }}"
        enctype="multipart/form-data"
        x-data="paymentForm()"
        x-init="init()"
        @submit.prevent="submitForm()"
        id="formPembayaran"
    >
        @csrf
        <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

            {{-- ================================================
                 KIRI (3/5): Siswa & Tagihan
            ================================================ --}}
            <div class="xl:col-span-3 space-y-5">

                {{-- STEP 1: Cari Siswa --}}
                <div class="card p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center">1</div>
                        <h2 class="font-semibold text-slate-800">Cari Siswa</h2>
                    </div>

                    {{-- Jika ada tagihan pre-selected --}}
                    @if($selectedStudent)
                        <input type="hidden" name="bill_id" :value="selectedBill?.id ?? '{{ $selectedBill?->id }}'">
                        <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-xl border border-blue-100">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <span class="font-bold text-blue-600">{{ strtoupper(substr($selectedStudent->name, 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="font-semibold text-blue-800">{{ $selectedStudent->name }}</p>
                                <p class="text-xs text-blue-600">NIS: {{ $selectedStudent->nis }} · Kelas {{ $selectedStudent->class?->name }}</p>
                            </div>
                        </div>
                    @else
                        {{-- Autocomplete Search --}}
                        <div class="relative" x-ref="searchWrapper">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input
                                    type="text"
                                    x-model="searchQuery"
                                    @input.debounce.300ms="searchStudents()"
                                    @focus="showDropdown = students.length > 0"
                                    @keydown.escape="showDropdown = false"
                                    @keydown.arrow-down.prevent="highlightNext()"
                                    @keydown.arrow-up.prevent="highlightPrev()"
                                    @keydown.enter.prevent="selectHighlighted()"
                                    placeholder="Ketik nama atau NIS siswa..."
                                    class="form-input pl-10 pr-10"
                                    id="searchSiswa"
                                    autocomplete="off"
                                >
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <div class="spinner" x-show="isSearching"></div>
                                    <button type="button" x-show="selectedStudent && !isSearching" @click="clearStudent()" class="text-slate-400 hover:text-red-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Dropdown Hasil Pencarian --}}
                            <div
                                x-show="showDropdown && students.length > 0"
                                x-cloak
                                class="absolute top-full left-0 right-0 mt-1 bg-white border border-slate-200 rounded-xl shadow-lg z-50 overflow-hidden"
                            >
                                <template x-for="(s, idx) in students" :key="s.id">
                                    <div
                                        @click="selectStudent(s)"
                                        @mouseenter="highlighted = idx"
                                        class="flex items-center gap-3 px-4 py-3 cursor-pointer transition-colors"
                                        :class="highlighted === idx ? 'bg-blue-50' : 'hover:bg-slate-50'"
                                    >
                                        <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                            <template x-if="s.photo">
                                                <img :src="s.photo" :alt="s.name" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!s.photo">
                                                <span class="text-sm font-bold text-blue-600" x-text="s.name.charAt(0).toUpperCase()"></span>
                                            </template>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800" x-text="s.name"></p>
                                            <p class="text-xs text-slate-400"><span x-text="s.nis"></span> · Kelas <span x-text="s.kelas"></span></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    @endif

                    {{-- Info siswa terpilih --}}
                    <div x-show="selectedStudent" x-cloak class="mt-3 p-3 bg-blue-50 rounded-xl border border-blue-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="font-bold text-blue-600" x-text="selectedStudent?.name?.charAt(0)?.toUpperCase()"></span>
                            </div>
                            <div>
                                <p class="font-semibold text-blue-800" x-text="selectedStudent?.name"></p>
                                <p class="text-xs text-blue-600">NIS: <span x-text="selectedStudent?.nis"></span> · Kelas <span x-text="selectedStudent?.kelas"></span></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- STEP 2: Pilih Tagihan --}}
                <div class="card p-6" x-show="bills.length > 0" x-cloak>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center">2</div>
                        <h2 class="font-semibold text-slate-800">Pilih Tagihan</h2>
                    </div>

                    <div class="space-y-3">
                        <template x-for="bill in bills" :key="bill.id">
                            <label
                                class="flex items-center gap-4 p-4 rounded-xl border-2 cursor-pointer transition-all"
                                :class="selectedBill?.id === bill.id
                                    ? 'border-blue-500 bg-blue-50'
                                    : 'border-slate-200 hover:border-blue-300'"
                                @click="selectBill(bill)"
                            >
                                <div class="w-5 h-5 rounded-full border-2 flex-shrink-0"
                                     :class="selectedBill?.id === bill.id ? 'border-blue-500 bg-blue-500' : 'border-slate-300'">
                                    <div class="w-full h-full flex items-center justify-center">
                                        <div class="w-2 h-2 rounded-full bg-white" x-show="selectedBill?.id === bill.id"></div>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <p class="font-semibold text-slate-800" x-text="bill.payment_type"></p>
                                        <span
                                            class="text-xs font-medium px-2 py-0.5 rounded-full"
                                            :class="bill.is_overdue ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600'"
                                            x-text="bill.periode"
                                        ></span>
                                    </div>
                                    <div class="flex items-center gap-4 mt-1">
                                        <p class="text-xs text-slate-500">Total: <span class="font-semibold text-slate-700" x-text="bill.formatted_total"></span></p>
                                        <p class="text-xs text-slate-500">Jatuh Tempo: <span :class="bill.is_overdue ? 'text-red-600 font-semibold' : ''" x-text="bill.due_date"></span></p>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-xs text-slate-500">Sisa</p>
                                    <p class="font-bold text-lg" :class="bill.is_overdue ? 'text-red-600' : 'text-slate-800'" x-text="bill.formatted_remaining"></p>
                                </div>
                            </label>
                        </template>
                    </div>

                    <p class="form-error mt-2" x-show="errors.bill" x-text="errors.bill"></p>
                </div>

                {{-- Siswa tidak punya tagihan aktif --}}
                <div class="card p-8 text-center" x-show="selectedStudent && bills.length === 0 && !isLoadingBills" x-cloak>
                    <svg class="w-12 h-12 mx-auto text-emerald-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="font-semibold text-slate-600">Tidak Ada Tagihan Aktif</p>
                    <p class="text-slate-400 text-sm mt-0.5">Siswa ini tidak memiliki tagihan yang perlu dibayar saat ini</p>
                </div>
            </div>

            {{-- ================================================
                 KANAN (2/5): Detail Transaksi
            ================================================ --}}
            <div class="xl:col-span-2 space-y-5">

                {{-- STEP 3: Detail Pembayaran --}}
                <div class="card p-6" x-show="selectedBill" x-cloak>
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center">3</div>
                        <h2 class="font-semibold text-slate-800">Detail Transaksi</h2>
                    </div>

                    <input type="hidden" name="bill_id" :value="selectedBill?.id">

                    <div class="space-y-4">

                        {{-- Nominal Dibayar --}}
                        <div>
                            <label class="form-label">Jumlah Dibayar (Rp) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 text-sm font-semibold">Rp</span>
                                <input
                                    type="number"
                                    name="amount_paid"
                                    x-model="amountPaid"
                                    @input="calcChange()"
                                    class="form-input pl-10 text-lg font-bold"
                                    :max="selectedBill?.remaining"
                                    min="1000"
                                    step="500"
                                    placeholder="0"
                                    required
                                    id="inputNominal"
                                >
                            </div>
                            {{-- Tombol cepat --}}
                            <div class="flex gap-2 mt-2">
                                <button type="button" @click="setFullAmount()" class="flex-1 btn btn-sm btn-outline text-xs">
                                    Bayar Penuh (<span x-text="selectedBill?.formatted_remaining"></span>)
                                </button>
                            </div>
                            <p class="form-error mt-1" x-show="errors.amount" x-text="errors.amount"></p>
                        </div>

                        {{-- Info Kembalian --}}
                        <div class="p-3 bg-slate-50 rounded-xl" x-show="changeAmount > 0">
                            <p class="text-sm text-slate-600">Kembalian:
                                <strong class="text-emerald-600" x-text="'Rp ' + Number(changeAmount).toLocaleString('id-ID')"></strong>
                            </p>
                        </div>

                        {{-- Metode Pembayaran --}}
                        <div>
                            <label class="form-label">Metode Pembayaran <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach([
                                    ['value' => 'tunai',    'label' => 'Tunai',    'icon' => '💵'],
                                    ['value' => 'transfer', 'label' => 'Transfer', 'icon' => '🏦'],
                                    ['value' => 'qris',     'label' => 'QRIS',     'icon' => '📱'],
                                ] as $m)
                                    <label
                                        class="flex flex-col items-center p-3 rounded-xl border-2 cursor-pointer transition-all text-center"
                                        :class="paymentMethod === '{{ $m['value'] }}'
                                            ? 'border-blue-500 bg-blue-50'
                                            : 'border-slate-200 hover:border-blue-300'"
                                    >
                                        <input type="radio" name="payment_method" value="{{ $m['value'] }}"
                                               x-model="paymentMethod" class="sr-only">
                                        <span class="text-2xl">{{ $m['icon'] }}</span>
                                        <span class="text-xs font-semibold text-slate-700 mt-1">{{ $m['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Field Transfer --}}
                        <div x-show="paymentMethod === 'transfer' || paymentMethod === 'qris'" x-cloak class="space-y-3">
                            <div>
                                <label class="form-label">No. Referensi</label>
                                <input type="text" name="reference_number" class="form-input font-mono"
                                       placeholder="Contoh: TRF123456789">
                            </div>
                            <div x-show="paymentMethod === 'transfer'">
                                <label class="form-label">Nama Bank</label>
                                <input type="text" name="bank_name" class="form-input"
                                       placeholder="Contoh: BCA, BRI, Mandiri">
                            </div>
                        </div>

                        {{-- Tanggal Pembayaran --}}
                        <div>
                            <label class="form-label">Tanggal Pembayaran <span class="text-red-500">*</span></label>
                            <input type="date" name="payment_date" x-model="paymentDate"
                                   class="form-input" :max="today" required>
                        </div>

                        {{-- Bukti Transfer --}}
                        <div x-show="paymentMethod !== 'tunai'" x-cloak>
                            <label class="form-label">Bukti Transfer (opsional)</label>
                            <input type="file" name="proof_file" id="proofFile"
                                   accept="image/jpeg,image/png,application/pdf"
                                   @change="proofFileName = $event.target.files[0]?.name ?? ''"
                                   class="form-input py-2 text-sm">
                            <p class="form-hint">JPG, PNG, PDF · Maks. 2 MB</p>
                        </div>

                        {{-- Catatan --}}
                        <div>
                            <label class="form-label">Catatan (opsional)</label>
                            <textarea name="notes" rows="2" class="form-textarea"
                                      placeholder="Catatan transaksi..."></textarea>
                        </div>
                    </div>
                </div>

                {{-- Preview Struk Mini --}}
                <div class="card p-5" x-show="selectedBill && amountPaid > 0" x-cloak>
                    <h3 class="font-semibold text-slate-800 mb-3 text-sm">Preview Struk</h3>
                    <div class="bg-slate-800 rounded-xl p-4 font-mono text-xs text-slate-200 space-y-1.5">
                        <p class="text-center text-slate-300 font-bold text-sm mb-2">KWITANSI PEMBAYARAN</p>
                        <div class="border-t border-slate-600 mb-2"></div>
                        <div class="flex justify-between"><span class="text-slate-400">Siswa</span><span x-text="selectedStudent?.name ?? '—'"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">NIS</span><span x-text="selectedStudent?.nis ?? '—'"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Tagihan</span><span x-text="selectedBill?.payment_type ?? '—'"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Periode</span><span x-text="selectedBill?.periode ?? '—'"></span></div>
                        <div class="border-t border-slate-600 my-1"></div>
                        <div class="flex justify-between"><span class="text-slate-400">Dibayar</span><strong class="text-emerald-400" x-text="'Rp ' + Number(amountPaid || 0).toLocaleString('id-ID')"></strong></div>
                        <div class="flex justify-between" x-show="changeAmount > 0"><span class="text-slate-400">Kembalian</span><span x-text="'Rp ' + Number(changeAmount).toLocaleString('id-ID')"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Metode</span><span x-text="methodLabel"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Tanggal</span><span x-text="paymentDate"></span></div>
                        <div class="border-t border-slate-600 mt-2"></div>
                        <p class="text-center text-slate-400 text-[10px] mt-2">Terima kasih atas pembayaran Anda</p>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <div x-show="selectedBill && amountPaid > 0" x-cloak>
                    <button
                        type="submit"
                        class="w-full btn btn-primary py-3.5 text-base"
                        :disabled="isSubmitting"
                        id="btnSimpanPembayaran"
                    >
                        <template x-if="!isSubmitting">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Simpan & Cetak Kwitansi
                            </span>
                        </template>
                        <template x-if="isSubmitting">
                            <span class="flex items-center justify-center gap-2">
                                <div class="spinner border-white"></div>
                                Menyimpan...
                            </span>
                        </template>
                    </button>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
    function paymentForm() {
        return {
            // Search
            searchQuery:    '{{ $selectedStudent?->name ?? '' }}',
            students:       [],
            showDropdown:   false,
            isSearching:    false,
            highlighted:    -1,

            // Selected
            selectedStudent: @json($selectedStudent ? ['id' => $selectedStudent->id, 'name' => $selectedStudent->name, 'nis' => $selectedStudent->nis, 'kelas' => $selectedStudent->class?->name] : null),
            selectedBill:   @json($selectedBill ? ['id' => $selectedBill->id, 'payment_type' => $selectedBill->paymentType?->name, 'periode' => $selectedBill->month ? $selectedBill->month_name . ' ' . $selectedBill->year : 'Tahun ' . $selectedBill->year, 'formatted_total' => $selectedBill->formatted_total, 'formatted_remaining' => 'Rp ' . number_format($selectedBill->remaining_amount, 0, ',', '.'), 'remaining' => $selectedBill->remaining_amount, 'due_date' => $selectedBill->due_date?->format('d/m/Y'), 'is_overdue' => now() > $selectedBill->due_date && $selectedBill->status !== 'lunas'] : null),

            // Bills
            bills:          [],
            isLoadingBills: false,

            // Transaction
            amountPaid:    @json($selectedBill ? $selectedBill->remaining_amount : ''),
            changeAmount:  0,
            paymentMethod: 'tunai',
            paymentDate:   new Date().toISOString().split('T')[0],
            today:         new Date().toISOString().split('T')[0],
            proofFileName: '',
            isSubmitting:  false,
            errors:        {},

            init() {
                if (this.selectedStudent) {
                    this.loadBills(this.selectedStudent.id);
                }
            },

            get methodLabel() {
                const labels = { tunai: 'Tunai', transfer: 'Transfer Bank', qris: 'QRIS', kartu_debit: 'Kartu Debit', lainnya: 'Lainnya' };
                return labels[this.paymentMethod] || this.paymentMethod;
            },

            async searchStudents() {
                if (this.searchQuery.length < 2) { this.showDropdown = false; return; }
                this.isSearching = true;
                try {
                    const res = await fetch(`{{ route('admin.pembayaran.search-student') }}?q=${encodeURIComponent(this.searchQuery)}`, {
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                    });
                    this.students    = await res.json();
                    this.showDropdown = this.students.length > 0;
                    this.highlighted = -1;
                } finally {
                    this.isSearching = false;
                }
            },

            selectStudent(s) {
                this.selectedStudent = s;
                this.searchQuery     = s.name;
                this.showDropdown    = false;
                this.selectedBill    = null;
                this.bills           = [];
                this.amountPaid      = '';
                this.loadBills(s.id);
            },

            clearStudent() {
                this.selectedStudent = null;
                this.searchQuery     = '';
                this.bills           = [];
                this.selectedBill    = null;
                this.amountPaid      = '';
            },

            async loadBills(studentId) {
                this.isLoadingBills = true;
                try {
                    const res = await fetch(`/admin/pembayaran/tagihan-siswa/${studentId}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    this.bills = data.bills;
                    if (this.bills.length === 1) this.selectBill(this.bills[0]);
                } finally {
                    this.isLoadingBills = false;
                }
            },

            selectBill(bill) {
                this.selectedBill = bill;
                this.amountPaid   = bill.remaining;
                this.calcChange();
            },

            setFullAmount() {
                this.amountPaid  = this.selectedBill?.remaining ?? 0;
                this.changeAmount = 0;
            },

            calcChange() {
                const paid      = parseFloat(this.amountPaid) || 0;
                const remaining = parseFloat(this.selectedBill?.remaining) || 0;
                this.changeAmount = Math.max(0, paid - remaining);
            },

            highlightNext() { this.highlighted = Math.min(this.highlighted + 1, this.students.length - 1); },
            highlightPrev() { this.highlighted = Math.max(this.highlighted - 1, 0); },
            selectHighlighted() {
                if (this.highlighted >= 0 && this.students[this.highlighted]) {
                    this.selectStudent(this.students[this.highlighted]);
                }
            },

            submitForm() {
                this.errors = {};
                if (!this.selectedBill?.id) { this.errors.bill = 'Pilih tagihan terlebih dahulu.'; return; }
                if (!this.amountPaid || this.amountPaid <= 0) { this.errors.amount = 'Jumlah pembayaran wajib diisi.'; return; }
                this.isSubmitting = true;
                document.getElementById('formPembayaran').submit();
            }
        }
    }
    </script>
    @endpush
</x-app-layout>
