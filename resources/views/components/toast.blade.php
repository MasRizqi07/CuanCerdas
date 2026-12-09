<div
    x-data="{
        toasts: [],
        add(type, message) {
            if (!message) return;
            const id = Date.now() + Math.random();
            this.toasts.push({ id, type: type || 'info', message });
            setTimeout(() => this.remove(id), 4500);
        },
        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }
    }"
    x-init="
        @if (session()->has('success')) add('success', @js(session('success'))); @endif
        @if (session()->has('error')) add('error', @js(session('error'))); @endif
        @if (session()->has('info')) add('info', @js(session('info'))); @endif
    "
    @notify.window="add($event.detail?.type || 'info', $event.detail?.message || '')"
    aria-live="polite"
    class="fixed bottom-20 lg:bottom-6 right-4 z-[60] flex flex-col gap-2.5 max-w-sm w-[calc(100%-2rem)] pointer-events-none"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            role="status"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="pointer-events-auto flex items-center gap-3 pl-4 pr-2 py-2.5 rounded-xl border shadow-lg surface-card"
            :class="{
                'border-accent-300 dark:border-accent-700 text-accent-800 dark:text-accent-300': toast.type === 'success',
                'border-risk-300 dark:border-risk-700 text-risk-700 dark:text-risk-300': toast.type === 'error',
                'border-primary-300 dark:border-primary-700 text-primary-800 dark:text-primary-300': toast.type === 'info'
            }"
        >
            <span class="material-symbols-rounded text-[20px] shrink-0" aria-hidden="true"
                  x-text="toast.type === 'success' ? 'check_circle' : (toast.type === 'error' ? 'error' : 'info')"></span>
            <p class="text-xs sm:text-sm font-bold flex-grow leading-snug" x-text="toast.message"></p>
            <button type="button" @click="remove(toast.id)" aria-label="Tutup notifikasi" class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10 shrink-0">
                <span class="material-symbols-rounded text-[18px]" aria-hidden="true">close</span>
            </button>
        </div>
    </template>
</div>
