<div class="py-4 sm:py-6">
    <div class="max-w-5xl mx-auto space-y-8">

        <!-- Header -->
        <div class="text-center">
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mb-2">
                Pencapaian &amp; Misi Belajar 🏅
            </h1>
            <p class="text-sm sm:text-base text-slate-500 dark:text-slate-400">
                Pantau badge, streak harian, dan misi investasi yang bisa kamu selesaikan.
            </p>
        </div>

        <!-- Overall Summary Ring -->
        @php
            $circumference = 282.7;
            $dashOffset = $circumference - (($completionPercent / 100) * $circumference);
        @endphp
        <div class="glass-card p-6 sm:p-8 rounded-3xl flex flex-col md:flex-row items-center gap-6 sm:gap-8">
            <div class="relative w-28 h-28 sm:w-32 sm:h-32 shrink-0">
                <svg viewBox="0 0 100 100" class="w-full h-full transform -rotate-90" aria-hidden="true">
                    <circle cx="50" cy="50" r="45" fill="transparent" stroke="currentColor" class="text-slate-200 dark:text-slate-700" stroke-width="10"></circle>
                    <circle cx="50" cy="50" r="45" fill="transparent" stroke="currentColor" class="text-primary-500" stroke-width="10" stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $dashOffset }}" stroke-linecap="round"></circle>
                </svg>
                <div class="absolute inset-0 flex items-center justify-center flex-col">
                    <span class="font-display font-extrabold text-2xl tabular-nums text-slate-900 dark:text-white">{{ $completionPercent }}%</span>
                    <span class="text-[10px] font-bold uppercase text-slate-500 dark:text-slate-400">Badge</span>
                </div>
            </div>

            <div class="flex-grow text-center md:text-left">
                <h2 class="font-display text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mb-2">
                    {{ $earnedCount }} dari {{ $totalBadges }} Badge Terkumpul
                </h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
                    Selesaikan modul edukasi dan aktif berlatih simulasi untuk membuka seluruh pencapaian.
                </p>
                <div class="flex flex-wrap gap-3 justify-center md:justify-start">
                    <div class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-white/5 text-xs sm:text-sm font-bold flex items-center gap-2 tabular-nums text-slate-700 dark:text-slate-200">
                        <span class="material-symbols-rounded text-orange-500 text-[18px]">local_fire_department</span>
                        Streak: {{ $currentStreak }} Hari (Rekor: {{ $longestStreak }})
                    </div>
                    <div class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-white/5 text-xs sm:text-sm font-bold flex items-center gap-2 tabular-nums text-slate-700 dark:text-slate-200">
                        <span class="material-symbols-rounded text-primary-500 text-[18px]">school</span>
                        Akademi: {{ $completedModules }}/{{ $totalModules }} Modul
                    </div>
                </div>
            </div>
        </div>

        <!-- Misi Real-Time -->
        <div>
            <h2 class="font-display text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mb-4">Misi Investasi &amp; Belajar</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                @foreach ($missions as $mission)
                    <div class="glass-card p-5 rounded-3xl flex flex-col justify-between border {{ $mission['done'] ? 'border-accent-400/50 bg-accent-50/40 dark:bg-accent-900/10' : 'border-slate-200 dark:border-white/10' }}">
                        <div>
                            <div class="flex items-start justify-between mb-3">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center {{ $mission['done'] ? 'bg-accent-500 text-white' : 'bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400' }}">
                                    <span class="material-symbols-rounded">{{ $mission['icon'] }}</span>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $mission['done'] ? 'bg-accent-100 dark:bg-accent-900/40 text-accent-700 dark:text-accent-300' : 'bg-slate-100 dark:bg-white/10 text-slate-500 dark:text-slate-400' }}">
                                    {{ $mission['done'] ? 'Selesai ✓' : 'Aktif' }}
                                </span>
                            </div>
                            <h3 class="font-bold text-base text-slate-900 dark:text-white mb-1">{{ $mission['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mb-4">{{ $mission['description'] }}</p>
                        </div>

                        @if (! $mission['done'])
                            <a href="{{ $mission['route'] }}" wire:navigate
                               class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-primary-600 hover:bg-primary-500 transition-colors">
                                {{ $mission['cta'] }}
                                <span class="material-symbols-rounded text-[15px]">arrow_forward</span>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-accent-600 dark:text-accent-400">
                                <span class="material-symbols-rounded text-[16px]">verified</span>
                                Tercapai
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Koleksi Badge Lengkap -->
        <div>
            <h2 class="font-display text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mb-4">Semua Badge</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach ($allBadges as $badge)
                    @php
                        $userBadge = $earnedMap->get($badge->id);
                        $isEarned = $userBadge !== null;
                    @endphp
                    <div class="glass-card p-5 rounded-3xl text-center border transition-all {{ $isEarned ? 'border-accent-300 dark:border-accent-700' : 'opacity-55 grayscale' }}">
                        <div class="w-14 h-14 mx-auto mb-3 rounded-2xl flex items-center justify-center text-3xl {{ $isEarned ? 'bg-accent-100 dark:bg-accent-900/30' : 'bg-slate-200 dark:bg-slate-700' }}">
                            @if ($badge->code === 'first_quiz') 🎯
                            @elseif ($badge->code === 'first_module') 📚
                            @elseif ($badge->code === 'first_portfolio') 💼
                            @elseif ($badge->code === 'streak_7') 🔥
                            @elseif ($badge->code === 'active_investor') 💸
                            @elseif ($badge->code === 'scholar_all') 🎓
                            @else 🌟
                            @endif
                        </div>
                        <h3 class="font-bold text-sm text-slate-900 dark:text-white mb-1">{{ $badge->name }}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">{{ $badge->description }}</p>
                        @if ($isEarned)
                            <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-accent-100 dark:bg-accent-900/40 text-accent-700 dark:text-accent-300">
                                Diraih {{ \Carbon\Carbon::parse($userBadge->earned_at)->locale('id')->translatedFormat('d M Y') }}
                            </span>
                        @else
                            <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                                Terkunci
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
