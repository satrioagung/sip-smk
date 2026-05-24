<x-app-layout>
    <x-slot name="title">Edit Lembaga: {{ $lembaga->name }}</x-slot>

    {{-- Header --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('super-admin.institutions.index') }}"
           class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 hover:border-slate-300 transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-slate-800 truncate">Edit: {{ $lembaga->name }}</h1>
                @if($lembaga->is_active)
                    <span class="badge badge-success flex-shrink-0">Aktif</span>
                @else
                    <span class="badge badge-secondary flex-shrink-0">Nonaktif</span>
                @endif
            </div>
            <p class="text-slate-500 text-sm mt-0.5">
                Kode: <span class="font-mono font-semibold text-slate-700">{{ $lembaga->code }}</span>
                · {{ $lembaga->type_label }}
                · Terakhir diperbarui: {{ tanggal_indo($lembaga->updated_at) }}
            </p>
        </div>

        {{-- Aksi Cepat --}}
        <div class="flex items-center gap-2 flex-shrink-0">
            <a href="{{ route('super-admin.institutions.show', $lembaga) }}" class="btn btn-outline btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Lihat Detail
            </a>
        </div>
    </div>

    {{-- Validasi Error Global --}}
    @if($errors->any())
        <div class="mb-5">
            <x-alert type="error" title="Data tidak valid!" :message="'Terdapat ' . $errors->count() . ' kesalahan. Silakan periksa kembali form di bawah.'" />
        </div>
    @endif

    {{-- Form --}}
    @include('super-admin.institutions._form', [
        'institution' => $lembaga,
        'action'      => route('super-admin.institutions.update', $lembaga),
        'method'      => 'PUT',
    ])
</x-app-layout>
