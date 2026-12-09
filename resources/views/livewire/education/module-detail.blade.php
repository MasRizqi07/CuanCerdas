<div class="py-4 sm:py-8">
    <div class="max-w-4xl mx-auto">

        <nav class="flex items-center gap-3 mb-6 sm:mb-8" aria-label="Breadcrumb">
            <a href="{{ route('learn') }}" wire:navigate aria-label="Kembali ke daftar modul" class="min-h-[44px] min-w-[44px] rounded-lg bg-white dark:bg-dark-surface border border-slate-200 dark:border-white/10 inline-flex items-center justify-center text-slate-700 dark:text-slate-200 hover:border-primary-500 transition-colors shrink-0">
                <span class="material-symbols-rounded" aria-hidden="true">arrow_back</span>
            </a>
            <div class="text-xs sm:text-sm font-semibold text-slate-600 dark:text-slate-400">
                <a href="{{ route('learn') }}" wire:navigate class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Akademi</a>
                <span class="mx-1.5" aria-hidden="true">/</span>
                <span class="text-slate-900 dark:text-white">Modul {{ $module->order }}</span>
            </div>
        </nav>

        @if (session()->has('success'))
            <div role="status" class="mb-6 p-4 rounded-xl flex items-center border border-accent-300 dark:border-accent-700 bg-accent-50 dark:bg-accent-900/20 text-accent-800 dark:text-accent-300">
                <span class="material-symbols-rounded mr-3 shrink-0 text-accent-700 dark:text-accent-400" aria-hidden="true">check_circle</span>
                <span class="font-bold text-sm sm:text-base">{{ session('success') }}</span>
            </div>
        @endif

        <article class="surface-card p-5 xs:p-6 sm:p-10 rounded-2xl">
            <header class="mb-8 pb-6 border-b border-slate-200 dark:border-dark-border">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                    <span class="px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider rounded-full bg-primary-100 text-primary-700 dark:bg-primary-900/40 dark:text-primary-300">
                        Modul {{ $module->order }}
                    </span>
                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 capitalize">
                        {{ str_replace('_', ' ', $module->category) }}
                    </span>
                </div>
                <h1 class="heading-page font-extrabold font-display text-slate-900 dark:text-white">
                    {{ $module->title }}
                </h1>
            </header>

            <div class="prose prose-slate dark:prose-invert prose-base sm:prose-lg max-w-[65ch] prose-headings:font-display prose-headings:font-bold prose-a:text-primary-700 dark:prose-a:text-primary-300 prose-img:rounded-xl prose-p:leading-relaxed">
                {!! \Illuminate\Support\Str::markdown($module->content) !!}
            </div>

            <div class="mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-slate-200 dark:border-dark-border">
                @if ($isCompleted)
                    <div class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-6 py-2.5 rounded-lg font-bold bg-accent-100 text-accent-700 dark:bg-accent-900/30 dark:text-accent-300 border border-accent-200 dark:border-accent-700">
                        <span class="material-symbols-rounded mr-2 text-[20px]" aria-hidden="true">verified</span>
                        Selesai
                    </div>
                @else
                    <button type="button" wire:click="markAsCompleted" wire:loading.attr="disabled" class="w-full sm:w-auto min-h-[44px] px-7 py-2.5 rounded-lg font-bold text-white bg-primary-600 hover:bg-primary-700 transition-colors flex items-center justify-center gap-2 disabled:opacity-50">
                        <span wire:loading.remove wire:target="markAsCompleted" class="flex items-center gap-2">
                            <span class="material-symbols-rounded text-[20px]" aria-hidden="true">done_all</span>
                            Tandai Selesai
                        </span>
                        <span wire:loading wire:target="markAsCompleted" class="flex items-center gap-2">
                            <span class="material-symbols-rounded animate-spin text-[20px]" aria-hidden="true">refresh</span>
                            Menyimpan...
                        </span>
                    </button>
                @endif

                @if ($module->quiz)
                    <a href="{{ route('learn.quiz', $module->id) }}" wire:navigate class="w-full sm:w-auto min-h-[44px] text-center px-7 py-2.5 rounded-lg font-bold transition-colors border-2 border-primary-600 text-primary-700 hover:bg-primary-50 dark:border-primary-400 dark:text-primary-300 dark:hover:bg-primary-900/20 inline-flex items-center justify-center">
                        Ikuti Kuis Modul Ini
                    </a>
                @endif
            </div>
        </article>
    </div>
</div>
