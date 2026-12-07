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
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
            class="pointer-events-auto flex items-start gap-3 p-4 rounded-2xl border shadow-xl glass-card"
            :class="{
                'border-accent-300 dark:border-accent-700 text-accent-800 dark:text-accent-300': toast.type === 'success',
                'border-risk-300 dark:border-risk-700 text-risk-700 dark:text-risk-300': toast.type === 'error',
                'border-primary-300 dark:border-primary-700 text-primary-800 dark:text-primary-300': toast.type === 'info'
            }"
        >
            <span class="material-symbols-rounded text-[20px] shrink-0 mt-0.5"
                  x-text="toast.type === 'success' ? 'check_circle' : (toast.type === 'error' ? 'error' : 'info')"></span>
            <p class="text-xs sm:text-sm font-bold flex-grow leading-snug" x-text="toast.message"></p>
            <button type="button" @click="remove(toast.id)" aria-label="Tutup notifikasi" class="text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 shrink-0 cursor-pointer">
                <span class="material-symbols-rounded text-[18px]">close</span>
            </button>
        </div>
    </template>
</div>
