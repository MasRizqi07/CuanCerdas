<div class="py-4 sm:py-8">
    <div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

        <!-- Header Edukasi -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-6 sm:mb-10">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold mb-2 text-slate-900 dark:text-white">Akademi Cuan</h1>
                <p class="text-sm sm:text-base text-slate-500 dark:text-slate-400">Belajar dari dasar sampai jago investasi. Kumpulkan badge dan selesaikan semua modul!</p>
            </div>

            <!-- Progress Ringkasan -->
            @php
                $completedCount = $modules->filter(fn($m) => $m->userProgress->isNotEmpty())->count();
                $percent = $modules->count() > 0 ? round(($completedCount / $modules->count()) * 100) : 0;
            @endphp
            <div class="glass p-4 rounded-2xl flex items-center gap-4 w-full sm:w-auto sm:min-w-[260px] shadow-sm">
                <div class="w-12 h-12 rounded-full bg-accent-100 dark:bg-accent-900/30 text-accent-600 dark:text-accent-400 flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-rounded">school</span>
                </div>
                <div class="flex-grow">
                    <div class="flex justify-between text-sm font-bold text-slate-900 dark:text-white mb-1.5">
                        <span>Progress Belajar</span>
                        <span class="text-primary-600 dark:text-primary-400 tabular-nums">{{ $completedCount }}/{{ $modules->count() }}</span>
                    </div>
                    <div class="w-full h-2 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-primary-400 to-primary-600 rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        @if ($modules->isEmpty())
            <div class="glass-card p-10 rounded-3xl text-center">
                <div class="text-5xl mb-4">📚</div>
                <h2 class="font-display text-xl font-bold text-slate-900 dark:text-white mb-2">Belum Ada Modul Edukasi</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Materi edukasi belum tersedia saat ini.</p>
            </div>
        @else
            <!-- Grid Modul -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($modules as $index => $module)
                    @php
                        $isCompleted = $module->userProgress->isNotEmpty();
                        $gradients = [
                            'from-primary-600 to-primary-900',
                            'from-indigo-500 to-purple-700',
                            'from-accent-600 to-emerald-800',
                            'from-amber-500 to-orange-700',
                            'from-rose-500 to-red-700',
                        ];
                        $bg = $gradients[$index % count($gradients)];
                    @endphp

                    <a href="{{ route('learn.show', $module->id) }}" wire:navigate
                       class="glass-card rounded-3xl overflow-hidden group hover:-translate-y-1 transition-all duration-300 relative flex flex-col {{ $isCompleted ? 'border border-accent-500/30' : 'border border-transparent hover:border-primary-500/30 shadow-md' }}">

                        @if(!$isCompleted && $index === 0)
                            <div class="absolute top-4 right-4 z-20 w-3 h-3 rounded-full bg-primary-400 animate-pulse shadow-glow-primary"></div>
                        @endif

                        <div class="h-40 bg-gradient-to-br {{ $bg }} relative p-6 flex flex-col justify-between">
                            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_2px_2px,white_1px,transparent_0)] bg-[length:20px_20px]"></div>
                            <div class="relative z-10 flex justify-between items-start">
                                <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-lg text-white text-xs font-bold uppercase tracking-wider">Modul {{ $module->order }}</span>
                                @if($isCompleted)
                                    <div class="w-8 h-8 rounded-full bg-accent-500 text-white flex items-center justify-center shadow-glow-accent">
                                        <span class="material-symbols-rounded text-[18px]">check</span>
                                    </div>
                                @endif
                            </div>
                            <h3 class="relative z-10 font-display text-xl sm:text-2xl font-bold text-white leading-tight drop-shadow-md">{{ $module->title }}</h3>
                        </div>

                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 line-clamp-2">
                                {{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($module->content)), 110) }}
                            </p>

                            @if($isCompleted)
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-slate-500 dark:text-slate-400 flex items-center gap-1"><span class="material-symbols-rounded text-[16px]">task_alt</span> Selesai</span>
                                    <span class="text-xs font-bold text-accent-600 dark:text-accent-400 flex items-center gap-1">Baca Ulang <span class="material-symbols-rounded text-[16px]">arrow_forward</span></span>
                                </div>
                            @else
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-slate-500 dark:text-slate-400 flex items-center gap-1"><span class="material-symbols-rounded text-[16px]">schedule</span> ~5 Min</span>
                                    <span class="text-xs font-bold text-primary-600 dark:text-primary-400 flex items-center gap-1">Mulai Belajar <span class="material-symbols-rounded text-[16px]">arrow_forward</span></span>
                                </div>
                            @endif
                        </div>

                        @if($isCompleted)
                            <div class="h-1.5 w-full bg-accent-500"></div>
                        @else
                            <div class="h-1.5 w-0 group-hover:w-full bg-primary-500 transition-all duration-300"></div>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif

    </div>
</div>
