@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'px-4 py-3 rounded-xl border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-surface text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-primary-500 dark:focus:border-primary-400 focus:ring focus:ring-primary-500/20 shadow-sm transition-colors']) }}>
