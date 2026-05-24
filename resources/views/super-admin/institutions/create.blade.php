<x-app-layout>
    <x-slot name="title">Tambah Lembaga Baru</x-slot>

    {{-- Header --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('super-admin.institutions.index') }}"
           class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-slate-700 hover:border-slate-300 transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tambah Lembaga Baru</h1>
            <p class="text-slate-500 text-sm mt-0.5">Daftarkan sekolah atau lembaga pendidikan baru ke dalam sistem</p>
        </div>
    </div>

    {{-- Validasi Error Global --}}
    @if($errors->any())
        <div class="mb-5">
            <x-alert type="error" title="Data tidak valid!" :message="'Terdapat ' . $errors->count() . ' kesalahan yang perlu diperbaiki. Silakan periksa kembali form di bawah.'" />
        </div>
    @endif

    {{-- Form --}}
    @include('super-admin.institutions._form', [
        'institution' => null,
        'action'      => route('super-admin.institutions.store'),
        'method'      => 'POST',
    ])
</x-app-layout>
