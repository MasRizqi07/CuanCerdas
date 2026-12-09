@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center min-h-[44px] px-2 pt-1 border-b-2 border-primary-600 text-sm font-semibold leading-5 text-slate-900 dark:text-white transition-colors'
            : 'inline-flex items-center min-h-[44px] px-2 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:border-slate-300 transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
