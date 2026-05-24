<x-app-layout>
    <x-slot name="title">Template Kwitansi</x-slot>

    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Template Kwitansi</h1>
            <p class="text-slate-500 text-sm mt-0.5">Kelola tampilan struk/kwitansi pembayaran lembaga</p>
        </div>
        <a href="{{ route('admin.template.create') }}" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Template
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4"><x-alert type="success" :message="session('success')" /></div>
    @endif
    @if(session('error'))
        <div class="mb-4"><x-alert type="error" :message="session('error')" /></div>
    @endif

    @if($templates->isEmpty())
        <div class="card p-14 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <p class="font-semibold text-slate-600 text-lg">Belum Ada Template</p>
            <p class="text-slate-400 text-sm mt-1">Buat template kwitansi pertama untuk lembaga ini</p>
            <a href="{{ route('admin.template.create') }}" class="btn btn-primary mt-4">Buat Template Sekarang</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($templates as $tpl)
                <div class="card overflow-hidden hover:shadow-lg transition-shadow">
                    {{-- Color Preview --}}
                    <div class="h-2" style="background: {{ $tpl->primary_color }};"></div>
                    <div class="p-5">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="font-bold text-slate-800">{{ $tpl->name }}</h3>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $tpl->paper_size === 'a4' ? 'A4 (210×297mm)' : ($tpl->paper_size === 'thermal-80' ? 'Thermal 80mm' : 'Thermal 58mm') }}</p>
                            </div>
                            @if($tpl->is_default)
                                <span class="badge badge-success text-xs flex-shrink-0">Default</span>
                            @endif
                        </div>

                        {{-- Mini Preview --}}
                        <div class="bg-slate-50 rounded-xl p-4 mb-4">
                            <div class="border-b-2 pb-2 mb-2" style="border-color: {{ $tpl->primary_color }};"></div>
                            <div class="h-2 w-3/4 rounded bg-slate-200 mb-1.5"></div>
                            <div class="h-2 w-1/2 rounded bg-slate-200 mb-3"></div>
                            <div class="h-6 rounded-md mb-2" style="background: {{ $tpl->primary_color }}22;"></div>
                            <div class="flex justify-between">
                                <div class="h-2 w-1/3 rounded bg-slate-200"></div>
                                <div class="h-2 w-1/4 rounded" style="background: {{ $tpl->primary_color }}66;"></div>
                            </div>
                        </div>

                        {{-- Fitur --}}
                        <div class="flex gap-2 flex-wrap mb-4">
                            @if($tpl->show_qrcode)
                                <span class="badge badge-secondary text-xs">📱 QR Code</span>
                            @endif
                            @if($tpl->show_watermark)
                                <span class="badge badge-secondary text-xs">💧 Watermark</span>
                            @endif
                            <span class="badge badge-secondary text-xs">{{ $tpl->font_family ?? 'DejaVu' }}</span>
                        </div>

                        {{-- Aksi --}}
                        <div class="flex gap-2">
                            <a href="{{ route('admin.template.edit', $tpl->id) }}" class="btn btn-outline btn-sm flex-1 justify-center">Edit</a>
                            @if(!$tpl->is_default)
                                <form method="POST" action="{{ route('admin.template.destroy', $tpl->id) }}"
                                      onsubmit="return confirm('Hapus template ini?')" class="flex-1">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm w-full text-red-500 hover:bg-red-50 border border-slate-200 rounded-xl justify-center">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Placeholder Reference Card --}}
    <div class="card p-5 mt-6">
        <h3 class="font-semibold text-slate-800 mb-3">📋 Daftar Placeholder yang Tersedia</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2">
            @foreach([
                '{{school_name}}'    => 'Nama Sekolah',
                '{{student_name}}'   => 'Nama Siswa',
                '{{nis}}'            => 'NIS',
                '{{class}}'          => 'Kelas',
                '{{payment_type}}'   => 'Jenis Pembayaran',
                '{{amount}}'         => 'Total Tagihan',
                '{{paid_amount}}'    => 'Jumlah Dibayar',
                '{{change_amount}}'  => 'Kembalian',
                '{{period}}'         => 'Periode',
                '{{payment_date}}'   => 'Tanggal Bayar',
                '{{receipt_number}}' => 'No. Kwitansi',
                '{{cashier_name}}'   => 'Nama Kasir',
                '{{method}}'         => 'Metode Bayar',
                '{{year}}'           => 'Tahun',
            ] as $ph => $label)
                <div class="p-2 bg-slate-50 rounded-lg">
                    <p class="text-[10px] font-mono text-blue-600 break-all">{{ $ph }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
