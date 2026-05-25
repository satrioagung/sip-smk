{{--
    Komponen: Toast Notification
    Auto-dismiss setelah 4 detik.
    Mendukung type: success, error, warning, info
    Cara pakai: <x-toast message="Berhasil!" type="success"/>
    Atau dispatch event: $dispatch('toast', {message:'...', type:'success'})
--}}
<div
    x-data="toastManager()"
    x-cloak
    class="fixed bottom-5 right-5 z-[200] flex flex-col gap-2 pointer-events-none"
    aria-live="polite"
>
    <template x-for="(t, idx) in toasts" :key="t.id">
        <div
            class="pointer-events-auto flex items-start gap-3 px-4 py-3 rounded-2xl shadow-2xl border text-sm font-medium max-w-sm transition-all"
            :class="{
                'bg-white border-emerald-200 text-emerald-800': t.type === 'success',
                'bg-white border-red-200   text-red-800'     : t.type === 'error',
                'bg-white border-amber-200 text-amber-800'   : t.type === 'warning',
                'bg-white border-blue-200  text-blue-800'    : t.type === 'info',
            }"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
        >
            {{-- Icon --}}
            <div class="flex-shrink-0 mt-0.5">
                <template x-if="t.type === 'success'">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
                <template x-if="t.type === 'error'">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
                <template x-if="t.type === 'warning'">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </template>
                <template x-if="t.type === 'info'">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
            </div>

            {{-- Pesan --}}
            <div class="flex-1 min-w-0">
                <p x-text="t.message" class="break-words"></p>
            </div>

            {{-- Tombol tutup --}}
            <button @click="remove(t.id)" class="flex-shrink-0 text-slate-400 hover:text-slate-600 transition-colors ml-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </template>
</div>

{{-- Session Flash → Toast otomatis --}}
@if(session('success') || session('error') || session('warning') || session('info'))
<script>
    document.addEventListener('alpine:init', () => {
        @if(session('success'))
            Alpine.store && Alpine.store('toastStore')
                ? Alpine.store('toastStore').add("{{ addslashes(session('success')) }}", 'success')
                : window.dispatchEvent(new CustomEvent('toast', { detail: { message: "{{ addslashes(session('success')) }}", type: 'success' } }));
        @endif
        @if(session('error'))
            window.dispatchEvent(new CustomEvent('toast', { detail: { message: "{{ addslashes(session('error')) }}", type: 'error' } }));
        @endif
        @if(session('warning'))
            window.dispatchEvent(new CustomEvent('toast', { detail: { message: "{{ addslashes(session('warning')) }}", type: 'warning' } }));
        @endif
        @if(session('info'))
            window.dispatchEvent(new CustomEvent('toast', { detail: { message: "{{ addslashes(session('info')) }}", type: 'info' } }));
        @endif
    });
</script>
@endif

<script>
function toastManager() {
    return {
        toasts: [],
        _id: 0,

        init() {
            // Dengarkan event global 'toast'
            window.addEventListener('toast', (e) => {
                this.add(e.detail.message, e.detail.type || 'info');
            });
        },

        add(message, type = 'info') {
            const id = ++this._id;
            this.toasts.push({ id, message, type });
            // Auto dismiss 4 detik
            setTimeout(() => this.remove(id), 4000);
        },

        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }
    };
}
</script>
