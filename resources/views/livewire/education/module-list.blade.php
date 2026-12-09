<div class="py-4 sm:py-8">
    <div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-6 sm:mb-8">
            <div>
                <h1 class="font-display heading-page font-bold mb-2 text-slate-900 dark:text-white">Akademi Cuan</h1>
                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400">
                    Pelajari dasar investasi secara bertahap dan kumpulkan badge setelah menuntaskan materi serta kuis.
                </p>
            </div>

            @php
                $completedCount = $modules->filter(fn($m) => $m->userProgress->isNotEmpty())->count();
                $percent = $modules->count() > 0 ? round(($completedCount / $modules->count()) * 100) : 0;
            @endphp
            <div class="surface-card p-4 rounded-xl flex items-center gap-4 w-full sm:w-auto sm:min-w-[260px]">
                <div class="w-11 h-11 rounded-lg bg-accent-100 dark:bg-accent-900/30 text-accent-700 dark:text-accent-400 flex items-center justify-center shrink-0">
                    <span class="material-symbols-rounded" aria-hidden="true">school</span>
                </div>
                <div class="flex-grow">
                    <div class="flex justify-between text-sm font-bold text-slate-900 dark:text-white mb-1.5">
                        <span>Progress Belajar</span>
                        <span class="text-primary-700 dark:text-primary-300 tabular-nums">{{ $completedCount }}/{{ $modules->count() }}</span>
                    </div>
                    <div class="w-full h-2 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-primary-600 rounded-full transition-all duration-300" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        @if ($modules->isEmpty())
            <div class="surface-card p-10 rounded-2xl text-center">
                <span class="material-symbols-rounded text-4xl text-slate-500 dark:text-slate-400 mb-3" aria-hidden="true">menu_book</span>
                <h2 class="font-display text-xl font-bold text-slate-900 dark:text-white mb-2">Belum Ada Modul Edukasi</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400">Materi edukasi belum tersedia saat ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($modules as $index => $module)
                    @php
                        $isCompleted = $module->userProgress->isNotEmpty();
                        $headers = [
                            'bg-primary-700',
                            'bg-slate-800',
                            'bg-accent-700',
                            'bg-amber-800',
                            'bg-risk-700',
                            'bg-primary-800',
                        ];
                        $headerBg = $headers[$index % count($headers)];
                    @endphp

                    <a
                        wire:key="edu-module-{{ $module->id }}"
                        href="{{ route('learn.show', $module->id) }}"
                        wire:navigate
                        class="surface-card rounded-2xl overflow-hidden group transition-colors flex flex-col {{ $isCompleted ? 'border-accent-400 dark:border-accent-700' : 'hover:border-primary-500 dark:hover:border-primary-400' }}"
                    >
                        <div class="min-h-[144px] {{ $headerBg }} p-6 flex flex-col justify-between">
                            <div class="flex justify-between items-start gap-2">
                                <span class="px-2.5 py-1 bg-white/15 rounded-md text-white text-xs font-bold uppercase tracking-wider tabular-nums">
                                    Modul {{ $module->order }}
                                </span>
                                @if($isCompleted)
                                    <span class="w-7 h-7 rounded-full bg-white text-accent-700 flex items-center justify-center shrink-0" aria-label="Sudah selesai">
                                        <span class="material-symbols-rounded text-[18px]" aria-hidden="true">check</span>
                                    </span>
                                @endif
                            </div>
                            <h2 class="font-display text-xl font-bold text-white leading-snug mt-4">{{ $module->title }}</h2>
                        </div>

                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <p class="text-slate-600 dark:text-slate-400 text-sm mb-6 line-clamp-2 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($module->content)), 110) }}
                            </p>

                            @if($isCompleted)
                                <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-white/5">
                                    <span class="text-xs font-bold text-slate-600 dark:text-slate-400 inline-flex items-center gap-1">
                                        <span class="material-symbols-rounded text-[16px]" aria-hidden="true">task_alt</span>
                                        Selesai
                                    </span>
                                    <span class="text-xs font-bold text-accent-700 dark:text-accent-400">Baca Ulang</span>
                                </div>
                            @else
                                <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-white/5">
                                    <span class="text-xs font-bold text-slate-600 dark:text-slate-400 inline-flex items-center gap-1">
                                        <span class="material-symbols-rounded text-[16px]" aria-hidden="true">schedule</span>
                                        ~5 menit
                                    </span>
                                    <span class="text-xs font-bold text-primary-700 dark:text-primary-300">Buka Materi</span>
                                </div>
                            @endif
                        </div>

                        <div class="h-1 w-full {{ $isCompleted ? 'bg-accent-700 dark:bg-accent-400' : 'bg-transparent group-hover:bg-primary-600 transition-colors' }}"></div>
                    </a>
                @endforeach
            </div>
        @endif

    </div>
</div>
