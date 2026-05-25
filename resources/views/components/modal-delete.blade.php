{{--
    Komponen: Modal Konfirmasi Delete Universal
    
    Cara pakai:
    1. Tambahkan di halaman: <x-modal-delete/>
    2. Pada tombol hapus: @click="confirmDelete('{{ route('...', $id) }}')"
    3. Alpine.js harus aktif di halaman.
    
    Contoh tombol:
    <button @click="$dispatch('confirm-delete', { url: '{{ route('admin.siswa.destroy', $siswa->id) }}', nama: '{{ $siswa->name }}' })" class="btn btn-danger btn-sm">Hapus</button>
--}}

<div
    x-data="deleteModal()"
    @confirm-delete.window="open($event.detail)"
    x-show="isOpen"
    class="fixed inset-0 z-[150] flex items-center justify-center p-4"
    x-cloak
>
    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="close()"></div>

    {{-- Dialog --}}
    <div
        class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90"
    >
        {{-- Icon --}}
        <div class="flex flex-col items-center text-center">
            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>

            <h3 class="text-lg font-bold text-slate-800 mb-2">Konfirmasi Hapus</h3>
            <p class="text-slate-500 text-sm mb-1">Apakah Anda yakin ingin menghapus</p>
            <p class="text-slate-700 font-semibold mb-4" x-text="'\"' + nama + '\"?'"></p>
            <p class="text-xs text-slate-400 mb-6">Data yang dihapus akan dipindahkan ke Recycle Bin dan dapat dipulihkan.</p>

            {{-- Tombol --}}
            <div class="flex gap-3 w-full">
                <button @click="close()" class="flex-1 btn btn-outline">Batal</button>
                <form :action="url" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full btn btn-danger" :disabled="submitting" @click="submitting = true">
                        <template x-if="!submitting">
                            <span>Ya, Hapus</span>
                        </template>
                        <template x-if="submitting">
                            <span class="flex items-center gap-2 justify-center"><div class="spinner border-white"></div> Menghapus...</span>
                        </template>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deleteModal() {
    return {
        isOpen:    false,
        submitting: false,
        url:       '',
        nama:      'item ini',

        open(detail) {
            this.url       = detail.url  || '#';
            this.nama      = detail.nama || 'item ini';
            this.submitting = false;
            this.isOpen    = true;
        },

        close() {
            this.isOpen = false;
        }
    };
}
</script>
