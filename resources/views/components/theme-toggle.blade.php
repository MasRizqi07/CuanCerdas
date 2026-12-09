<div
    x-data="{
        get currentTheme() {
            if (typeof $store !== 'undefined' && $store.theme) {
                return $store.theme.current;
            }
            return localStorage.getItem('cuancerdas-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        },
        toggle() {
            if (typeof $store !== 'undefined' && $store.theme) {
                $store.theme.toggle();
            } else {
                const next = this.currentTheme === 'light' ? 'dark' : 'light';
                localStorage.setItem('cuancerdas-theme', next);
                document.documentElement.classList.toggle('dark', next === 'dark');
            }
        }
    }"
    class="inline-flex items-center"
>
    <button
        @click="toggle()"
        type="button"
        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg p-1.5 transition-colors hover:bg-slate-100 dark:hover:bg-white/5"
        :aria-label="currentTheme === 'dark' ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'"
        role="switch"
        :aria-checked="currentTheme === 'dark' ? 'true' : 'false'"
    >
        <span class="sr-only" x-text="currentTheme === 'dark' ? 'Mode gelap aktif' : 'Mode terang aktif'"></span>
        <span
            class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors duration-200"
            :class="currentTheme === 'dark' ? 'bg-primary-600' : 'bg-slate-300 dark:bg-slate-700'"
            aria-hidden="true"
        >
            <span
                class="inline-flex h-5 w-5 transform items-center justify-center rounded-full bg-white shadow-sm transition-transform duration-200"
                :class="currentTheme === 'dark' ? 'translate-x-6 bg-slate-900' : 'translate-x-1 bg-white'"
            >
                <svg x-show="currentTheme === 'light'" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-amber-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                </svg>
                <svg x-show="currentTheme === 'dark'" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-primary-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" x-cloak>
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                </svg>
            </span>
        </span>
    </button>
</div>
