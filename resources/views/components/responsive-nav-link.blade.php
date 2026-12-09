@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full min-h-[44px] ps-3 pe-4 py-2.5 rounded-lg text-start text-base font-semibold text-primary-700 dark:text-primary-300 bg-primary-50 dark:bg-primary-900/30 transition-colors'
            : 'block w-full min-h-[44px] ps-3 pe-4 py-2.5 rounded-lg text-start text-base font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
