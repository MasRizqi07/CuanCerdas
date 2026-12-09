<div class="py-4 sm:py-6">
    <div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 sm:gap-6">
            <div>
                <h1 class="font-display heading-page font-bold mb-1.5 text-slate-900 dark:text-white">
                    Halo, {{ explode(' ', $user->name)[0] }}
                </h1>
                <p class="text-xs sm:text-sm font-medium text-slate-600 dark:text-slate-400">
                    Pantau portofolio virtual, streak harian, dan progres Akademi Cuan dari satu layar.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                @if ($user->virtualPortfolio)
                    <a href="{{ route('simulation.transactions') }}" wire:navigate class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg font-bold text-slate-800 dark:text-slate-200 bg-white dark:bg-dark-surface border border-slate-300 dark:border-white/15 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors gap-2 text-sm">
                        <span class="material-symbols-rounded text-[19px] text-primary-600 dark:text-primary-400" aria-hidden="true">swap_horiz</span>
                        Top Up / Tarik
                    </a>
                    <a href="{{ route('simulation.dashboard') }}" wire:navigate class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg font-bold text-white bg-primary-600 hover:bg-primary-700 transition-colors gap-2 text-sm">
                        <span class="material-symbols-rounded text-[20px]" aria-hidden="true">monitoring</span>
                        Dashboard Portofolio
                    </a>
                @else
                    <a href="{{ route('recommendation') }}" wire:navigate class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg font-bold text-white bg-primary-600 hover:bg-primary-700 transition-colors gap-2 text-sm">
                        <span class="material-symbols-rounded text-[20px]" aria-hidden="true">smart_toy</span>
                        Lihat Rekomendasi &amp; Mulai
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            <div class="md:col-span-2 surface-card p-5 sm:p-8 rounded-2xl">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    @if ($user->virtualPortfolio)
                        <div class="w-full md:w-auto min-w-0">
                            <p class="text-slate-600 dark:text-slate-400 font-bold mb-1.5 text-xs tracking-wider uppercase">
                                Nilai Portofolio Virtual
                            </p>
                            <h2 class="font-display text-2xl xs:text-3xl sm:text-4xl md:text-5xl font-extrabold tabular-nums text-slate-900 dark:text-white mb-3 break-words">
                                Rp {{ number_format($portfolioCurrentValue, 0, ',', '.') }}
                            </h2>
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg font-bold tabular-nums text-xs sm:text-sm border {{ $portfolioReturnPercentage >= 0 ? 'bg-accent-50 text-accent-700 dark:bg-accent-500/10 dark:text-accent-400 border-accent-200 dark:border-accent-500/20' : 'bg-risk-50 text-risk-700 dark:bg-risk-500/10 dark:text-risk-400 border-risk-200 dark:border-risk-500/20' }}">
                                    <span class="material-symbols-rounded text-[16px]" aria-hidden="true">{{ $portfolioReturnPercentage >= 0 ? 'trending_up' : 'trending_down' }}</span>
                                    {{ $portfolioReturnPercentage >= 0 ? '+' : '' }}{{ number_format($portfolioReturnPercentage, 2) }}%
                                    ({{ $portfolioReturnAmount >= 0 ? '+' : '-' }}Rp {{ number_format(abs($portfolioReturnAmount), 0, ',', '.') }})
                                </span>
                                <span class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm font-medium tabular-nums">
                                    Modal Bersih: Rp {{ number_format($portfolioCapital, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="w-full md:w-1/3 h-20 sm:h-24 flex items-end gap-1.5" aria-hidden="true">
                            @php
                                $bars = ! empty($miniChartBars) ? $miniChartBars : [60, 65, 70, 72, 75, 78, 80];
                                $lastIndex = count($bars) - 1;
                            @endphp
                            @foreach ($bars as $barIndex => $height)
                                <div
                                    wire:key="mini-bar-{{ $barIndex }}"
                                    class="w-full rounded-t-sm transition-colors {{ $barIndex === $lastIndex ? ($portfolioReturnPercentage >= 0 ? 'bg-accent-700 dark:bg-accent-400' : 'bg-risk-600 dark:bg-risk-400') : 'bg-primary-300 dark:bg-primary-700/70' }}"
                                    style="height: {{ $height }}%"
                                ></div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-6 w-full text-center sm:text-left">
                            <div class="w-16 h-16 rounded-xl bg-primary-100 dark:bg-primary-900/50 flex items-center justify-center text-primary-700 dark:text-primary-300 shrink-0">
                                <span class="material-symbols-rounded text-3xl" aria-hidden="true">account_balance_wallet</span>
                            </div>
                            <div>
                                <h2 class="font-display text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mb-1.5">Belum Mulai Simulasi</h2>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-md">
                                    Kamu belum memiliki portofolio virtual. Tinjau rekomendasi alokasi dari profil risikomu lalu mulai simulasi pertama.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="surface-card p-5 sm:p-8 rounded-2xl flex flex-col justify-center items-center text-center">
                <div class="w-12 h-12 rounded-xl bg-orange-50 dark:bg-orange-900/25 text-orange-700 dark:text-orange-400 border border-orange-200 dark:border-orange-800/50 flex items-center justify-center mb-3">
                    <span class="material-symbols-rounded text-3xl" aria-hidden="true">local_fire_department</span>
                </div>
                <p class="text-slate-600 dark:text-slate-400 font-bold mb-1 text-xs tracking-wider uppercase">Streak Harian</p>
                <p class="font-display text-3xl sm:text-4xl font-extrabold tabular-nums text-orange-700 dark:text-orange-400">
                    {{ $user->streak->current_streak ?? 0 }} Hari
                </p>
                <p class="text-xs font-medium text-slate-600 dark:text-slate-400 mt-1.5 tabular-nums">
                    Rekor terbaik: {{ $user->streak->longest_streak ?? 0 }} hari
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-4">
                <a href="{{ route('learn') }}" wire:navigate class="surface-card p-5 rounded-2xl flex items-center justify-between gap-3 group hover:border-primary-500 dark:hover:border-primary-400 transition-colors">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-12 h-12 rounded-xl bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 flex items-center justify-center shrink-0">
                            <span class="material-symbols-rounded text-2xl" aria-hidden="true">menu_book</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 dark:text-white text-base">Akademi Cuan</p>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 tabular-nums">
                                {{ $completedModulesCount }}/{{ $totalModulesCount }} modul selesai
                            </p>
                        </div>
                    </div>
                    <span class="material-symbols-rounded text-slate-500 dark:text-slate-400 group-hover:text-primary-700 dark:group-hover:text-primary-300 shrink-0" aria-hidden="true">chevron_right</span>
                </a>

                <a href="{{ route('quiz.risk-profile') }}" wire:navigate class="surface-card p-5 rounded-2xl flex items-center justify-between gap-3 group hover:border-accent-700 dark:hover:border-accent-400 transition-colors">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-12 h-12 rounded-xl bg-accent-100 dark:bg-accent-900/30 text-accent-700 dark:text-accent-400 flex items-center justify-center shrink-0">
                            <span class="material-symbols-rounded text-2xl" aria-hidden="true">psychology</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 dark:text-white text-base">Profil Risiko</p>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                Saat ini: <span class="font-bold text-slate-800 dark:text-slate-200">{{ ucfirst($user->riskProfile->profile_type ?? '-') }}</span>
                            </p>
                        </div>
                    </div>
                    <span class="material-symbols-rounded text-slate-500 dark:text-slate-400 group-hover:text-accent-700 dark:group-hover:text-accent-400 shrink-0" aria-hidden="true">chevron_right</span>
                </a>

                <a href="{{ route('leaderboard') }}" wire:navigate class="surface-card p-5 rounded-2xl flex items-center justify-between gap-3 group hover:border-amber-700 dark:hover:border-amber-400 transition-colors">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-800 dark:text-amber-400 flex items-center justify-center shrink-0">
                            <span class="material-symbols-rounded text-2xl" aria-hidden="true">leaderboard</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 dark:text-white text-base">Papan Peringkat</p>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">Lihat posisi simulasi portofoliomu</p>
                        </div>
                    </div>
                    <span class="material-symbols-rounded text-slate-500 dark:text-slate-400 group-hover:text-amber-800 dark:group-hover:text-amber-400 shrink-0" aria-hidden="true">chevron_right</span>
                </a>
            </div>

            <div class="lg:col-span-2 surface-card p-6 sm:p-8 rounded-2xl">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                    <h3 class="font-display font-bold text-xl text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="material-symbols-rounded text-amber-800 dark:text-amber-400" aria-hidden="true">workspace_premium</span>
                        Koleksi Badge
                    </h3>
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold tabular-nums px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                            {{ count($earnedBadgeIds) }} / {{ $allBadges->count() }} Terkumpul
                        </span>
                        <a href="{{ route('achievements') }}" wire:navigate class="inline-flex items-center min-h-[44px] px-2 text-xs font-bold text-primary-700 dark:text-primary-300 hover:underline">
                            Lihat Semua
                        </a>
                    </div>
                </div>

                @if ($allBadges->isEmpty())
                    <div class="text-center py-8">
                        <span class="material-symbols-rounded text-4xl text-slate-400 mb-2" aria-hidden="true">military_tech</span>
                        <p class="text-sm text-slate-600 dark:text-slate-400 max-w-sm mx-auto">Belum ada badge yang tersedia.</p>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                        @foreach ($allBadges as $badge)
                            @php
                                $isEarned = in_array($badge->id, $earnedBadgeIds, true);
                                $badgeIcon = match ($badge->code) {
                                    'first_quiz' => 'psychology',
                                    'first_module' => 'menu_book',
                                    'first_portfolio' => 'work',
                                    'streak_7' => 'local_fire_department',
                                    'active_investor' => 'savings',
                                    'scholar_all' => 'school',
                                    default => 'workspace_premium',
                                };
                            @endphp
                            <div
                                wire:key="dash-badge-{{ $badge->id }}"
                                class="text-center p-4 rounded-xl border transition-colors {{ $isEarned ? 'bg-accent-50 dark:bg-accent-900/20 border-accent-200 dark:border-accent-800' : 'bg-slate-50 dark:bg-slate-800/40 border-slate-200 dark:border-white/10' }}"
                                title="{{ $badge->description }}"
                            >
                                <div class="w-12 h-12 mx-auto mb-2.5 rounded-xl flex items-center justify-center {{ $isEarned ? 'bg-white dark:bg-dark-surface text-accent-700 dark:text-accent-400 border border-accent-200 dark:border-accent-800' : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-400' }}">
                                    <span class="material-symbols-rounded text-2xl" aria-hidden="true">{{ $isEarned ? $badgeIcon : 'lock' }}</span>
                                </div>
                                <p class="text-xs font-bold {{ $isEarned ? 'text-slate-900 dark:text-white' : 'text-slate-600 dark:text-slate-400' }}">
                                    {{ $badge->name }}
                                </p>
                                <span class="inline-block mt-1.5 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $isEarned ? 'bg-accent-100 dark:bg-accent-900/50 text-accent-700 dark:text-accent-300' : 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300' }}">
                                    {{ $isEarned ? 'Tercapai' : 'Terkunci' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
