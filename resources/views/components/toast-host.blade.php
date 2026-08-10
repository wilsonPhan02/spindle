{{--
    Tempat munculnya semua toast di aplikasi. Dipasang sekali per layout.

    Cara pakai dari komponen Livewire:
        $this->dispatch('show-toast', message: __('Saved'));                       // sukses (default)
        $this->dispatch('show-toast', message: __('Saved'), debounce: 1200);       // autosave saat mengetik
        $this->dispatch('show-toast', message: __('Something went wrong.'), type: 'error');
        $this->dispatch('show-toast', message: __('Text edited.'), action: 'request-undo', actionLabel: __('Undo'), duration: 7000);

    Cara pakai dari Alpine / JS:
        $dispatch('show-toast', { message: '...' })
        window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: '...' } }))

    Toast dengan pesan yang sama tidak ditumpuk — timernya di-reset saja, supaya
    autosave yang tersimpan berkali-kali tidak membanjiri layar.
--}}
<div
    x-data="{
        toasts: [],
        pending: {},
        nextId: 1,
        push(detail) {
            const message = (detail?.message || '').toString().trim();
            if (message === '') return;

            const type = detail?.type || 'success';
            const action = detail?.action || null;
            const duration = detail?.duration ?? (action ? 7000 : 2500);
            const debounce = detail?.debounce ?? 0;

            // Autosave saat mengetik mengirim event ini terus-menerus. Dengan debounce,
            // toast baru muncul setelah user berhenti mengetik — sekali, bukan tiap simpan.
            if (debounce > 0) {
                const key = type + '|' + action + '|' + message;
                clearTimeout(this.pending[key]);
                this.pending[key] = setTimeout(() => {
                    delete this.pending[key];
                    this.show(message, type, action, detail?.actionLabel || null, duration);
                }, debounce);
                return;
            }

            this.show(message, type, action, detail?.actionLabel || null, duration);
        },
        show(message, type, action, actionLabel, duration) {
            // Pesan yang sama & masih tampil: cukup perpanjang umurnya.
            const existing = this.toasts.find(t => !t.leaving && t.message === message && t.type === type && t.action === action);
            if (existing) {
                this.arm(existing, duration);
                return;
            }

            const toast = {
                id: this.nextId++,
                message,
                type,
                action,
                actionLabel,
                leaving: false,
                timeout: null,
            };

            this.toasts.push(toast);
            this.arm(toast, duration);

            // Maksimal 3 toast sekaligus; yang paling lama didorong keluar.
            const alive = this.toasts.filter(t => !t.leaving);
            if (alive.length > 3) this.dismiss(alive[0].id);
        },
        arm(toast, duration) {
            clearTimeout(toast.timeout);
            if (duration > 0) {
                toast.timeout = setTimeout(() => this.dismiss(toast.id), duration);
            }
        },
        dismiss(id) {
            const toast = this.toasts.find(t => t.id === id);
            if (!toast || toast.leaving) return;
            clearTimeout(toast.timeout);
            toast.leaving = true;
            // Tunggu animasi keluar selesai sebelum benar-benar dibuang dari DOM.
            setTimeout(() => {
                const index = this.toasts.findIndex(t => t.id === id);
                if (index !== -1) this.toasts.splice(index, 1);
            }, 200);
        },
        runAction(toast) {
            if (toast.action) window.dispatchEvent(new CustomEvent(toast.action));
            this.dismiss(toast.id);
        },
    }"
    {{-- WAJIB pakai x-on:, bukan @show-toast — Blade menganggap "@show" sebagai
         direktif @show dan mengubahnya jadi yieldSection(), sehingga listener-nya hilang. --}}
    x-on:show-toast.window="push($event.detail)"
    class="fixed bottom-6 right-6 z-[70] flex flex-col items-end gap-2 pointer-events-none"
    aria-live="polite"
    aria-atomic="true"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            class="toast-item pointer-events-auto max-w-sm flex items-center gap-3 rounded-xl border bg-brand-10 px-4 py-3 shadow-xl"
            :class="[
                toast.type === 'error' ? 'border-danger-100/40' : 'border-brand-150',
                toast.leaving ? 'is-leaving' : ''
            ]"
        >
            {{-- Ikon status --}}
            <span
                class="shrink-0 w-6 h-6 rounded-full flex items-center justify-center"
                :class="toast.type === 'error' ? 'bg-danger-100/15 text-danger-100' : 'bg-success-100/15 text-success-100'"
            >
                <template x-if="toast.type !== 'error'">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </template>
                <template x-if="toast.type === 'error'">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007M12 3a9 9 0 1 1 0 18 9 9 0 0 1 0-18Z" />
                    </svg>
                </template>
            </span>

            <span class="flex-1 text-app-body-medium text-text-80" x-text="toast.message"></span>

            {{-- Tombol aksi opsional, mis. Undo --}}
            <template x-if="toast.action">
                <button
                    type="button"
                    @click="runAction(toast)"
                    x-text="toast.actionLabel"
                    class="shrink-0 text-app-feature text-secondary-200 hover:text-secondary-100 hover:bg-secondary-200/10 px-3 py-1.5 rounded-lg border border-secondary-200 transition-colors"
                ></button>
            </template>

            <button
                type="button"
                @click="dismiss(toast.id)"
                title="{{ __('Close') }}"
                class="shrink-0 w-5 h-5 rounded-md flex items-center justify-center text-text-60 hover:bg-black/5 hover:text-text-100 transition-colors"
            >
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </template>
</div>
