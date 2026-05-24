{{--
    Komponen: Modal
    -----------------------------------------------
    Props:
    - id: string (unik, untuk trigger)
    - title: string
    - size: 'sm' | 'md' | 'lg' | 'xl' (default: 'md')
    - confirmText: string (default: 'Konfirmasi')
    - confirmClass: string (default: 'btn-primary')
    - cancelText: string (default: 'Batal')

    Penggunaan:
    <x-modal id="hapus-siswa" title="Konfirmasi Hapus" confirmText="Ya, Hapus" confirmClass="btn-danger">
        <p>Apakah Anda yakin ingin menghapus data siswa ini?</p>
    </x-modal>

    Trigger via Alpine:
    <button @click="$dispatch('open-modal', 'hapus-siswa')">Hapus</button>
--}}

@props([
    'id'           => 'modal-' . uniqid(),
    'title'        => 'Konfirmasi',
    'size'         => 'md',
    'confirmText'  => 'Konfirmasi',
    'confirmClass' => 'btn-primary',
    'cancelText'   => 'Batal',
    'showFooter'   => true,
])

@php
    $sizeClass = match($size) {
        'sm' => 'max-w-sm',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
        default => 'max-w-lg',
    };
@endphp

<div
    x-data="{ open: false }"
    @open-modal.window="if($event.detail === '{{ $id }}') open = true"
    @close-modal.window="open = false"
    x-show="open"
    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
    x-cloak
>
    {{-- Overlay --}}
    <div
        class="absolute inset-0 bg-black/50 backdrop-blur-sm"
        @click="open = false"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    ></div>

    {{-- Modal Card --}}
    <div
        class="relative bg-white rounded-2xl shadow-2xl w-full {{ $sizeClass }} overflow-hidden"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.stop
    >
        {{-- Header Modal --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">{{ $title }}</h3>
            <button
                @click="open = false"
                class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors"
                aria-label="Tutup modal"
            >
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Body Modal --}}
        <div class="px-6 py-5">
            {{ $slot }}
        </div>

        {{-- Footer Modal --}}
        @if($showFooter)
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $footer ?? '' }}
                @if(!isset($footer))
                    <button
                        @click="open = false"
                        class="btn btn-outline"
                    >
                        {{ $cancelText }}
                    </button>
                    <button
                        @click="$dispatch('modal-confirmed', '{{ $id }}'); open = false"
                        class="btn {{ $confirmClass }}"
                    >
                        {{ $confirmText }}
                    </button>
                @endif
            </div>
        @endif
    </div>
</div>
