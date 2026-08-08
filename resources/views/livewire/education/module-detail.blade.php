<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb & Back -->
        <div class="flex items-center gap-4 mb-8 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
            <a href="{{ route('learn') }}" wire:navigate class="w-10 h-10 rounded-full glass flex items-center justify-center text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors shadow-sm">
                <span class="material-symbols-rounded">arrow_back</span>
            </a>
            <div class="text-sm font-semibold text-slate-500 dark:text-slate-400">
                <a href="{{ route('learn') }}" wire:navigate class="hover:text-primary-600 transition-colors">Akademi</a> <span class="mx-1">/</span>
                <span class="text-slate-900 dark:text-white">Modul {{ $module->order }}</span>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="mb-8 p-4 sm:p-5 rounded-2xl flex items-center shadow-sm border border-accent-500/20 bg-accent-50 dark:bg-accent-900/20 text-accent-700 dark:text-accent-400 transition-all duration-500 transform animate-fade-in-up">
                <span class="material-symbols-rounded mr-3 flex-shrink-0 text-accent-500">check_circle</span>
                <span class="font-bold text-sm sm:text-base">{{ session('success') }}</span>
            </div>
        @endif

        <div class="glass-card p-6 sm:p-10 rounded-3xl transition-all duration-700 delay-100 transform relative overflow-hidden" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            <!-- Decorative background element -->
            <div class="absolute -top-32 -right-32 w-64 h-64 rounded-full bg-primary-500/10 blur-3xl pointer-events-none"></div>

            <div class="mb-10 pb-8 border-b border-slate-200 dark:border-dark-border relative z-10">
                <div class="flex justify-between items-start mb-4">
                    <span class="px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider rounded-full shadow-sm bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400">
                        Modul {{ $module->order }}
                    </span>
                    <button class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 transition-colors">
                        <span class="material-symbols-rounded">bookmark</span>
                    </button>
                </div>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight mt-2 leading-tight font-display text-slate-900 dark:text-white">
                    {{ $module->title }}
                </h1>
            </div>

            <!-- Content Area -->
            <div class="prose prose-slate dark:prose-invert prose-lg max-w-none prose-headings:font-display prose-headings:font-bold prose-a:text-primary-600 dark:prose-a:text-primary-400 prose-img:rounded-2xl relative z-10 prose-p:leading-relaxed">
                {!! Str::markdown($module->content) !!}
            </div>
            
            <!-- Bottom Actions -->
            <div class="mt-16 pt-8 flex flex-col sm:flex-row items-center justify-between gap-6 border-t border-slate-200 dark:border-dark-border relative z-10">
                @if ($isCompleted)
                    <div class="inline-flex items-center px-6 py-3 rounded-2xl font-bold bg-accent-50 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400 border border-accent-200 dark:border-accent-500/30">
                        <span class="material-symbols-rounded mr-2 text-[20px]">verified</span>
                        Selesai
                    </div>
                @else
                    <button wire:click="markAsCompleted" class="w-full sm:w-auto px-8 py-3 rounded-2xl font-bold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-md hover:shadow-glow-primary transform hover:-translate-y-1 flex items-center justify-center gap-2">
                        <span class="material-symbols-rounded text-[20px]">done_all</span>
                        Tandai Selesai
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
