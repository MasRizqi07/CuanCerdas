<div class="py-4 sm:py-8">
    <div class="max-w-4xl mx-auto">

        <!-- Breadcrumb & Back -->
        <div class="flex items-center gap-3 sm:gap-4 mb-6 sm:mb-8">
            <a href="{{ route('learn') }}" wire:navigate aria-label="Kembali ke daftar modul" class="w-10 h-10 rounded-full glass flex items-center justify-center text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors shadow-sm shrink-0">
                <span class="material-symbols-rounded">arrow_back</span>
            </a>
            <div class="text-xs sm:text-sm font-semibold text-slate-500 dark:text-slate-400">
                <a href="{{ route('learn') }}" wire:navigate class="hover:text-primary-600 transition-colors">Akademi</a> <span class="mx-1">/</span>
                <span class="text-slate-900 dark:text-white">Modul {{ $module->order }}</span>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="mb-6 sm:mb-8 p-4 sm:p-5 rounded-2xl flex items-center shadow-sm border border-accent-500/20 bg-accent-50 dark:bg-accent-900/20 text-accent-700 dark:text-accent-400">
                <span class="material-symbols-rounded mr-3 shrink-0 text-accent-500">check_circle</span>
                <span class="font-bold text-sm sm:text-base">{{ session('success') }}</span>
            </div>
        @endif

        <div class="glass-card p-5 xs:p-6 sm:p-10 rounded-3xl relative overflow-hidden">
            <!-- Decorative background element -->
            <div class="absolute -top-32 -right-32 w-64 h-64 rounded-full bg-primary-500/10 blur-3xl pointer-events-none"></div>

            <div class="mb-8 sm:mb-10 pb-6 sm:pb-8 border-b border-slate-200 dark:border-dark-border relative z-10">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                    <span class="px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider rounded-full shadow-sm bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400">
                        Modul {{ $module->order }}
                    </span>
                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 capitalize">
                        {{ str_replace('_', ' ', $module->category) }}
                    </span>
                </div>
                <h1 class="text-2xl xs:text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight mt-2 leading-tight font-display text-slate-900 dark:text-white">
                    {{ $module->title }}
                </h1>
            </div>

            <!-- Content Area -->
            <div class="prose prose-slate dark:prose-invert prose-base sm:prose-lg max-w-none prose-headings:font-display prose-headings:font-bold prose-a:text-primary-600 dark:prose-a:text-primary-400 prose-img:rounded-2xl relative z-10 prose-p:leading-relaxed">
                {!! \Illuminate\Support\Str::markdown($module->content) !!}
            </div>

            <!-- Bottom Actions -->
            <div class="mt-12 sm:mt-16 pt-6 sm:pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-slate-200 dark:border-dark-border relative z-10">
                @if ($isCompleted)
                    <div class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-2xl font-bold bg-accent-50 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400 border border-accent-200 dark:border-accent-500/30">
                        <span class="material-symbols-rounded mr-2 text-[20px]">verified</span>
                        Selesai ✓
                    </div>
                @else
                    <button type="button" wire:click="markAsCompleted" wire:loading.attr="disabled" class="w-full sm:w-auto px-8 py-3 rounded-2xl font-bold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-md hover:shadow-glow-primary flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50">
                        <span wire:loading.remove wire:target="markAsCompleted" class="flex items-center gap-2">
                            <span class="material-symbols-rounded text-[20px]">done_all</span>
                            Tandai Selesai
                        </span>
                        <span wire:loading wire:target="markAsCompleted" class="flex items-center gap-2">
                            <span class="material-symbols-rounded animate-spin text-[20px]">refresh</span>
                            Menyimpan...
                        </span>
                    </button>
                @endif

                @if ($module->quiz)
                    <a href="{{ route('learn.quiz', $module->id) }}" wire:navigate class="w-full sm:w-auto text-center px-8 py-3 rounded-2xl font-bold transition-all border-2 border-primary-600 text-primary-600 hover:bg-primary-50 dark:border-primary-500 dark:text-primary-400 dark:hover:bg-primary-900/20 flex items-center justify-center gap-2 group">
                        Ikuti Kuis Modul Ini
                        <span class="material-symbols-rounded text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
