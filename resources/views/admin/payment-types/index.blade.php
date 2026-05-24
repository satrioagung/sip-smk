<x-app-layout>
    <x-slot name="title">Jenis Pembayaran</x-slot>

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Jenis Pembayaran</h1>
            <p class="text-slate-500 text-sm mt-0.5">Kelola jenis pembayaran yang berlaku di lembaga ini</p>
        </div>
        <button type="button" @click="$dispatch('open-modal', 'tambah-jenis')" class="btn btn-primary self-start sm:self-auto" id="btnTambahJenis">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Jenis Pembayaran
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4"><x-alert type="success" :message="session('success')" /></div>
    @endif
    @if(session('error'))
        <div class="mb-4"><x-alert type="error" :message="session('error')" /></div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @php
            $statCards = [
                ['label' => 'Total Jenis', 'value' => $stats['total'],   'color' => 'blue'],
                ['label' => 'Aktif',       'value' => $stats['aktif'],   'color' => 'emerald'],
                ['label' => 'Bulanan',     'value' => $stats['bulanan'], 'color' => 'violet'],
                ['label' => 'Tahunan',     'value' => $stats['tahunan'], 'color' => 'amber'],
            ];
        @endphp
        @foreach($statCards as $card)
            <div class="stat-card p-5">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">{{ $card['label'] }}</p>
                <p class="text-3xl font-bold text-slate-800 mt-1">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- FILTER --}}
    <div class="card mb-5 p-4">
        <form method="GET" action="{{ route('admin.jenis-bayar.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau kode pembayaran..." class="form-input pl-10">
            </div>
            <select name="frekuensi" class="form-select w-full sm:w-40" onchange="this.form.submit()">
                <option value="">Semua Frekuensi</option>
                <option value="bulanan"  {{ request('frekuensi') === 'bulanan'  ? 'selected' : '' }}>Bulanan</option>
                <option value="tahunan"  {{ request('frekuensi') === 'tahunan'  ? 'selected' : '' }}>Tahunan</option>
                <option value="sekali"   {{ request('frekuensi') === 'sekali'   ? 'selected' : '' }}>Sekali Bayar</option>
                <option value="bebas"    {{ request('frekuensi') === 'bebas'    ? 'selected' : '' }}>Bebas</option>
            </select>
            <select name="status" class="form-select w-full sm:w-36" onchange="this.form.submit()">
                <option value=""        {{ request('status', '') === ''         ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif"{{ request('status') === 'nonaktif'    ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request()->hasAny(['cari', 'frekuensi', 'status']))
                <a href="{{ route('admin.jenis-bayar.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>

    {{-- TABEL --}}
    <div class="card overflow-hidden" x-data="jenisPaymentManager()">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="w-10">#</th>
                        <th>Nama Pembayaran</th>
                        <th class="w-24">Kode</th>
                        <th class="w-32 text-center">Frekuensi</th>
                        <th class="w-36 text-right">Nominal Default</th>
                        <th class="w-24 text-center">Tagihan</th>
                        <th class="w-28 text-center">Status</th>
                        <th class="w-28 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jenisPayment as $jenis)
                        <tr>
                            <td class="text-slate-400 text-xs">{{ $jenisPayment->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="flex items-center gap-3">
                                    {{-- Icon frekuensi --}}
                                    @php
                                        $iconColors = [
                                            'bulanan' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600'],
                                            'tahunan' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-600'],
                                            'sekali'  => ['bg' => 'bg-violet-100', 'text' => 'text-violet-600'],
                                            'bebas'   => ['bg' => 'bg-slate-100', 'text' => 'text-slate-600'],
                                        ];
                                        $ic = $iconColors[$jenis->frequency] ?? $iconColors['bebas'];
                                    @endphp
                                    <div class="w-9 h-9 rounded-xl {{ $ic['bg'] }} flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4.5 h-4.5 {{ $ic['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $jenis->name }}</p>
                                        @if($jenis->description)
                                            <p class="text-xs text-slate-400 truncate max-w-[200px]">{{ $jenis->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="badge badge-secondary font-mono text-xs">{{ $jenis->code }}</span>
                            </td>

                            <td class="text-center">
                                @php
                                    $freqBadge = [
                                        'bulanan' => 'badge-info',
                                        'tahunan' => 'badge-warning',
                                        'sekali'  => 'badge-secondary',
                                        'bebas'   => '',
                                    ][$jenis->frequency] ?? 'badge-secondary';
                                @endphp
                                <span class="badge {{ $freqBadge }}">{{ $jenis->frequency_label }}</span>
                                @if($jenis->is_recurring)
                                    <span class="block text-[10px] text-slate-400 mt-0.5">↻ Berulang</span>
                                @endif
                            </td>

                            <td class="text-right">
                                <span class="font-bold text-slate-800">{{ $jenis->formatted_amount }}</span>
                            </td>

                            <td class="text-center">
                                <span class="font-semibold text-slate-700">{{ number_format($jenis->bills_count) }}</span>
                            </td>

                            <td class="text-center">
                                @if($jenis->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="flex items-center justify-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="editJenis({{ $jenis->toJson() }})"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-amber-50 hover:text-amber-600 transition-colors"
                                        title="Edit"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form method="POST" action="{{ route('admin.jenis-bayar.destroy', $jenis->id) }}"
                                          onsubmit="return confirm('Hapus jenis pembayaran {{ $jenis->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600 transition-colors"
                                                title="Hapus">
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
                            <td colspan="8" class="py-14 text-center">
                                <p class="text-slate-400 font-medium">Belum ada jenis pembayaran</p>
                                <p class="text-slate-300 text-sm mt-0.5">Tambahkan jenis pembayaran menggunakan tombol di atas</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($jenisPayment->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                <x-pagination :paginator="$jenisPayment" />
            </div>
        @endif

        {{-- MODAL EDIT (Alpine driven, inside x-data scope) --}}
        <div
            x-show="editOpen"
            class="fixed inset-0 z-[200] flex items-center justify-center p-4"
            x-cloak
            @keydown.escape.window="editOpen = false"
        >
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="editOpen = false"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg"
                 @click.stop
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800">Edit Jenis Pembayaran</h3>
                    <button @click="editOpen = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form :action="'/admin/jenis-pembayaran/' + editData.id" method="POST" class="px-6 py-5">
                    @csrf
                    <input type="hidden" name="_method" value="PUT">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="form-label">Nama Jenis Pembayaran <span class="text-red-500">*</span></label>
                            <input type="text" name="name" :value="editData.name" class="form-input" required maxlength="100">
                        </div>
                        <div>
                            <label class="form-label">Kode <span class="text-red-500">*</span></label>
                            <input type="text" name="code" :value="editData.code" class="form-input font-mono uppercase" required maxlength="20">
                        </div>
                        <div>
                            <label class="form-label">Frekuensi <span class="text-red-500">*</span></label>
                            <select name="frequency" class="form-select" required>
                                <option value="bulanan" :selected="editData.frequency === 'bulanan'">Bulanan</option>
                                <option value="tahunan" :selected="editData.frequency === 'tahunan'">Tahunan</option>
                                <option value="sekali"  :selected="editData.frequency === 'sekali'">Sekali Bayar</option>
                                <option value="bebas"   :selected="editData.frequency === 'bebas'">Bebas</option>
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="form-label">Nominal Default (Rp)</label>
                            <input type="number" name="amount" :value="editData.amount" class="form-input" min="0" step="1000">
                        </div>
                        <div class="col-span-2">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" rows="2" class="form-textarea" x-text="editData.description"></textarea>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="hidden" name="is_recurring" value="0">
                            <input type="checkbox" id="is_recurring_edit" name="is_recurring" value="1" :checked="editData.is_recurring" class="w-4 h-4 rounded text-blue-600">
                            <label for="is_recurring_edit" class="text-sm text-slate-700">Berulang otomatis</label>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" id="is_active_edit" name="is_active" value="1" :checked="editData.is_active" class="w-4 h-4 rounded text-blue-600">
                            <label for="is_active_edit" class="text-sm text-slate-700">Aktif</label>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-5 pt-4 border-t border-slate-100">
                        <button type="button" @click="editOpen = false" class="btn btn-outline">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH JENIS --}}
    <x-modal id="tambah-jenis" title="Tambah Jenis Pembayaran" size="lg" :showFooter="false">
        <form method="POST" action="{{ route('admin.jenis-bayar.store') }}">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="form-label" for="nama_jenis">Nama Jenis Pembayaran <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_jenis" name="name" value="{{ old('name') }}"
                           class="form-input @error('name') border-red-400 @enderror"
                           placeholder="Contoh: SPP Bulanan, Uang Seragam" required maxlength="100">
                    @error('name')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="kode_jenis">Kode <span class="text-red-500">*</span></label>
                    <input type="text" id="kode_jenis" name="code" value="{{ old('code') }}"
                           class="form-input font-mono uppercase @error('code') border-red-400 @enderror"
                           placeholder="Contoh: SPP, SERAGAM" required maxlength="20"
                           style="text-transform: uppercase;">
                    @error('code')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="frekuensi">Frekuensi <span class="text-red-500">*</span></label>
                    <select id="frekuensi" name="frequency" class="form-select" required>
                        <option value="bulanan"  {{ old('frequency') === 'bulanan'  ? 'selected' : '' }}>Bulanan</option>
                        <option value="tahunan"  {{ old('frequency') === 'tahunan'  ? 'selected' : '' }}>Tahunan</option>
                        <option value="sekali"   {{ old('frequency', 'sekali') === 'sekali'   ? 'selected' : '' }}>Sekali Bayar</option>
                        <option value="bebas"    {{ old('frequency') === 'bebas'    ? 'selected' : '' }}>Bebas</option>
                    </select>
                </div>

                <div class="col-span-2">
                    <label class="form-label" for="nominal">Nominal Default (Rp) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 text-sm font-medium">Rp</span>
                        <input type="number" id="nominal" name="amount" value="{{ old('amount', 0) }}"
                               class="form-input pl-10 @error('amount') border-red-400 @enderror"
                               min="0" step="1000" required>
                    </div>
                    @error('amount')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="col-span-2">
                    <label class="form-label" for="deskripsi_jenis">Deskripsi</label>
                    <textarea id="deskripsi_jenis" name="description" rows="2" class="form-textarea"
                              placeholder="Keterangan singkat tentang jenis pembayaran ini">{{ old('description') }}</textarea>
                </div>

                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_recurring" value="0">
                    <input type="checkbox" id="is_recurring" name="is_recurring" value="1" {{ old('is_recurring') ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600">
                    <label for="is_recurring" class="text-sm text-slate-700">Pembayaran berulang otomatis</label>
                </div>
                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_active" value="1">
                    <input type="checkbox" id="is_active_baru" name="is_active" value="1" checked class="w-4 h-4 rounded text-blue-600">
                    <label for="is_active_baru" class="text-sm text-slate-700">Aktif langsung</label>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-5 pt-4 border-t border-slate-100">
                <button type="button" @click="$dispatch('close-modal')" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan
                </button>
            </div>
        </form>
    </x-modal>

    @push('scripts')
    <script>
    function jenisPaymentManager() {
        return {
            editOpen: false,
            editData: {},
            editJenis(data) {
                this.editData = data;
                this.editOpen = true;
            }
        }
    }
    </script>
    @endpush
</x-app-layout>
