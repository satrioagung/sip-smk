<x-app-layout>
    <x-slot name="title">Profil Saya</x-slot>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Profil Saya</h1>
        <p class="text-slate-500 text-sm mt-0.5">Informasi data diri siswa</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- CARD UTAMA: Data Siswa --}}
        <div class="lg:col-span-2 card p-6">
            <div class="flex items-center gap-4 mb-6 pb-5 border-b border-slate-100">
                {{-- Avatar --}}
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-2xl font-bold flex-shrink-0">
                    {{ strtoupper(substr($siswa?->name ?? 'S', 0, 1)) }}
                </div>
                <div>
                    <p class="text-xl font-bold text-slate-800">{{ $siswa?->name ?? '-' }}</p>
                    <p class="text-sm text-slate-400">{{ $siswa?->class?->name ?? 'Kelas tidak diketahui' }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="badge badge-success text-xs">Siswa Aktif</span>
                    </div>
                </div>
            </div>

            {{-- Data Fields --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @php
                    $fields = [
                        ['NIS',           $siswa?->nis ?? '-'],
                        ['NISN',          $siswa?->nisn ?? '-'],
                        ['Kelas',         $siswa?->class?->name ?? '-'],
                        ['Jenis Kelamin', $siswa?->gender === 'L' ? 'Laki-laki' : ($siswa?->gender === 'P' ? 'Perempuan' : '-')],
                        ['Tanggal Lahir', $siswa?->birth_date ? tanggal_indo($siswa->birth_date) : '-'],
                        ['Tempat Lahir',  $siswa?->birth_place ?? '-'],
                        ['Agama',         $siswa?->religion ?? '-'],
                        ['Alamat',        $siswa?->address ?? '-'],
                    ];
                @endphp
                @foreach($fields as [$label, $value])
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">{{ $label }}</p>
                        <p class="text-sm font-medium text-slate-800 mt-1">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- CARD KANAN: Akun & Kontak --}}
        <div class="space-y-5">
            {{-- Informasi Akun --}}
            <div class="card p-5">
                <h3 class="font-semibold text-slate-800 mb-4">Informasi Akun</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">Nama Pengguna</p>
                        <p class="text-sm font-medium text-slate-800 mt-0.5">{{ auth()->user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">Email</p>
                        <p class="text-sm font-medium text-slate-800 mt-0.5">{{ auth()->user()->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">Peran</p>
                        <span class="badge badge-info text-xs mt-0.5">{{ auth()->user()->role_label }}</span>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">Bergabung Sejak</p>
                        <p class="text-sm text-slate-700 mt-0.5">{{ tanggal_indo(auth()->user()->created_at) }}</p>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <a href="{{ route('password.request') }}" class="btn btn-outline btn-sm w-full justify-center text-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Ganti Kata Sandi
                    </a>
                </div>
            </div>

            {{-- Kontak Darurat / Orang Tua --}}
            @if($siswa?->parent_phone || $siswa?->parent_name)
                <div class="card p-5">
                    <h3 class="font-semibold text-slate-800 mb-4">Kontak Orang Tua</h3>
                    <div class="space-y-3">
                        @if($siswa?->parent_name)
                            <div>
                                <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">Nama</p>
                                <p class="text-sm font-medium text-slate-800 mt-0.5">{{ $siswa->parent_name }}</p>
                            </div>
                        @endif
                        @if($siswa?->parent_phone)
                            <div>
                                <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide">Nomor HP</p>
                                <a href="https://wa.me/{{ preg_replace('/\D/', '', $siswa->parent_phone) }}"
                                   target="_blank"
                                   class="text-sm font-medium text-green-600 hover:underline mt-0.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z M12.004 2C6.478 2 2 6.478 2 12.004a9.95 9.95 0 001.38 5.098L2 22l5.002-1.367A9.95 9.95 0 0012.004 22C17.53 22 22 17.522 22 12.004S17.53 2 12.004 2z"/>
                                    </svg>
                                    {{ $siswa->parent_phone }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Lembaga --}}
            @if($institution = current_institution())
                <div class="card p-5">
                    <h3 class="font-semibold text-slate-800 mb-3">Informasi Sekolah</h3>
                    <div class="flex items-center gap-3">
                        @if($institution->logo_path)
                            <img src="{{ Storage::url($institution->logo_path) }}" alt="Logo" class="w-10 h-10 object-contain rounded-lg">
                        @else
                            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $institution->name }}</p>
                            <p class="text-xs text-slate-400">{{ $institution->city }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
