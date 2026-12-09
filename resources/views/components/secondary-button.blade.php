<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-white dark:bg-dark-surface border border-slate-300 dark:border-dark-border rounded-lg font-bold text-xs text-slate-700 dark:text-slate-200 uppercase tracking-wider hover:bg-slate-100 dark:hover:bg-white/5 disabled:opacity-40 transition-colors duration-150']) }}>
    {{ $slot }}
</button>
