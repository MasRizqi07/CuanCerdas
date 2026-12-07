<div class="py-4 sm:py-6">
    <div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

        <!-- Dashboard Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 sm:gap-6">
            <div>
                <h1 class="font-display text-2xl xs:text-3xl sm:text-4xl font-bold mb-1.5 text-slate-900 dark:text-white">
                    Halo, {{ explode(' ', $user->name)[0] }}! 👋
                </h1>
                <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400">
                    Siap buat cuan dan belajar finansial hari ini?
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                @if ($user->virtualPortfolio)
                    <a href="{{ route('simulation.transactions') }}" wire:navigate class="w-full sm:w-auto justify-center px-4 py-2.5 rounded-xl font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-dark-surface border border-slate-200 dark:border-white/10 hover:bg-slate-50 dark:hover:bg-white/5 transition-all shadow-sm flex items-center gap-2 text-sm">
                        <span class="material-symbols-rounded text-[19px] text-primary-500">swap_horiz</span>
                        Top Up / Tarik
                    </a>
                    <a href="{{ route('simulation.dashboard') }}" wire:navigate class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-md hover:shadow-glow-primary flex items-center gap-2 text-sm">
                        <span class="material-symbols-rounded text-[20px]">sim_card</span>
                        Dashboard Portofolio
                    </a>
                @else
                    <a href="{{ route('recommendation') }}" wire:navigate class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-md hover:shadow-glow-primary flex items-center gap-2 text-sm">
                        <span class="material-symbols-rounded text-[20px]">smart_toy</span>
                        Mulai Simulasi
                    </a>
                @endif
            </div>
        </div>

        <!-- Main Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">

            <!-- Total Balance -->
            <div class="md:col-span-2 glass-card p-5 sm:p-8 rounded-3xl relative overflow-hidden group">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-primary-500/10 rounded-full blur-3xl group-hover:bg-primary-500/20 transition-colors pointer-events-none"></div>
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    @if ($user->virtualPortfolio)
                        <div class="w-full md:w-auto min-w-0">
                            <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1.5 flex items-center gap-2 text-xs sm:text-sm tracking-wider uppercase">
                                Nilai Portofolio Virtual
                                <span class="material-symbols-rounded text-[16px] text-slate-400" title="Nilai portofolio dihitung dari data historis NAV">info</span>
                            </p>
                            <h2 class="font-display text-2xl xs:text-3xl sm:text-4xl md:text-5xl font-bold tabular-nums text-slate-900 dark:text-white mb-3 break-words">
                                Rp {{ number_format($portfolioCurrentValue, 0, ',', '.') }}
                            </h2>
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg font-bold tabular-nums text-xs sm:text-sm border {{ $portfolioReturnPercentage >= 0 ? 'bg-accent-50 text-accent-600 dark:bg-accent-500/10 dark:text-accent-400 border-accent-200 dark:border-accent-500/20' : 'bg-risk-50 text-risk-600 dark:bg-risk-500/10 dark:text-risk-400 border-risk-200 dark:border-risk-500/20' }}">
                                    <span class="material-symbols-rounded text-[16px]">{{ $portfolioReturnPercentage >= 0 ? 'trending_up' : 'trending_down' }}</span>
                                    {{ $portfolioReturnPercentage >= 0 ? '+' : '' }}{{ number_format($portfolioReturnPercentage, 2) }}%
                                    ({{ $portfolioReturnAmount >= 0 ? '+' : '-' }}Rp {{ number_format(abs($portfolioReturnAmount), 0, ',', '.') }})
                                </span>
                                <span class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm font-medium tabular-nums">
                                    Modal Bersih: Rp {{ number_format($portfolioCapital, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Mini Trend Chart (from real portfolio valuation series) -->
                        <div class="w-full md:w-1/3 h-20 sm:h-24 flex items-end gap-1.5" aria-hidden="true">
                            @php
                                $bars = ! empty($miniChartBars) ? $miniChartBars : [60, 65, 70, 72, 75, 78, 80];
                                $lastIndex = count($bars) - 1;
                            @endphp
                            @foreach ($bars as $barIndex => $height)
                                <div
                                    class="w-full rounded-t-sm transition-all {{ $barIndex === $lastIndex ? ($portfolioReturnPercentage >= 0 ? 'bg-accent-500 shadow-glow-accent' : 'bg-risk-500 shadow-glow-risk') : 'bg-primary-300 dark:bg-primary-700/70' }}"
                                    style="height: {{ $height }}%"
                                ></div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-6 w-full text-center sm:text-left">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-primary-100 dark:bg-primary-900/50 flex items-center justify-center text-primary-600 dark:text-primary-400 shrink-0">
                                <span class="material-symbols-rounded text-3xl sm:text-4xl">sim_card_alert</span>
                            </div>
                            <div>
                                <h3 class="font-display text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mb-1.5">Belum Mulai Simulasi</h3>
                                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-md">Lo belum punya portofolio virtual. Yuk, cek rekomendasi alokasi dan mulai simulasi pertamamu sekarang!</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Streak -->
            <div class="glass-card p-5 sm:p-8 rounded-3xl flex flex-col justify-center items-center text-center relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500/10 to-transparent pointer-events-none group-hover:opacity-100 opacity-60 transition-opacity"></div>
                <div class="relative z-10 flex flex-col items-center">
                    <div class="text-4xl sm:text-5xl mb-2 sm:mb-3 drop-shadow-md">🔥</div>
                    <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1 text-xs sm:text-sm tracking-widest uppercase">Streak Harian</p>
                    <h3 class="font-display text-3xl sm:text-4xl font-extrabold tabular-nums text-orange-500 dark:text-orange-400 drop-shadow-sm">
                        {{ $user->streak->current_streak ?? 0 }} Hari
                    </h3>
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-1.5 tabular-nums">
                        Rekor terbaik: {{ $user->streak->longest_streak ?? 0 }} hari
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Quick Actions -->
            <div class="lg:col-span-1 space-y-4">
                <a href="{{ route('learn') }}" wire:navigate class="glass-card p-5 rounded-3xl flex items-center justify-between gap-3 group hover:-translate-y-0.5 transition-transform">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                            <span class="material-symbols-rounded text-2xl">menu_book</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 dark:text-white text-base">Akademi Cuan</p>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 tabular-nums">
                                {{ $completedModulesCount }}/{{ $totalModulesCount }} modul selesai
                            </p>
                        </div>
                    </div>
                    <span class="material-symbols-rounded text-slate-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 group-hover:translate-x-1 transition-all shrink-0">chevron_right</span>
                </a>

                <a href="{{ route('quiz.risk-profile') }}" wire:navigate class="glass-card p-5 rounded-3xl flex items-center justify-between gap-3 group hover:-translate-y-0.5 transition-transform">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-accent-100 dark:bg-accent-900/30 text-accent-600 dark:text-accent-400 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                            <span class="material-symbols-rounded text-2xl">psychology</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 dark:text-white text-base">Profil Risiko</p>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                                Saat ini: <span class="font-bold text-slate-700 dark:text-slate-200">{{ ucfirst($user->riskProfile->profile_type ?? '-') }}</span>
                            </p>
                        </div>
                    </div>
                    <span class="material-symbols-rounded text-slate-400 group-hover:text-accent-600 dark:group-hover:text-accent-400 group-hover:translate-x-1 transition-all shrink-0">chevron_right</span>
                </a>

                <a href="{{ route('leaderboard') }}" wire:navigate class="glass-card p-5 rounded-3xl flex items-center justify-between gap-3 group hover:-translate-y-0.5 transition-transform">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                            <span class="material-symbols-rounded text-2xl">leaderboard</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 dark:text-white text-base">Papan Peringkat</p>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Lihat posisi simulasi portofoliomu</p>
                        </div>
                    </div>
                    <span class="material-symbols-rounded text-slate-400 group-hover:text-amber-600 dark:group-hover:text-amber-400 group-hover:translate-x-1 transition-all shrink-0">chevron_right</span>
                </a>
            </div>

            <!-- Badges (Earned & Locked states per Design System §6) -->
            <div class="lg:col-span-2 glass-card p-6 sm:p-8 rounded-3xl">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-6">
                    <h3 class="font-display font-bold text-xl text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="material-symbols-rounded text-amber-500">trophy</span>
                        Koleksi Badge
                    </h3>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold tabular-nums px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                            {{ count($earnedBadgeIds) }} / {{ $allBadges->count() }} Terkumpul
                        </span>
                        <a href="{{ route('achievements') }}" wire:navigate class="text-xs font-bold text-primary-600 dark:text-primary-400 hover:underline">
                            Detail →
                        </a>
                    </div>
                </div>

                @if ($allBadges->isEmpty())
                    <div class="text-center py-8">
                        <div class="text-5xl mb-3 grayscale opacity-40 inline-block">🏅</div>
                        <p class="text-sm text-slate-500 dark:text-slate-400 max-w-sm mx-auto">Belum ada badge yang tersedia.</p>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                        @foreach ($allBadges as $badge)
                            @php
                                $isEarned = in_array($badge->id, $earnedBadgeIds, true);
                            @endphp
                            <div
                                class="text-center p-4 rounded-2xl border transition-all {{ $isEarned ? 'bg-accent-50/70 dark:bg-accent-900/20 border-accent-200 dark:border-accent-800 shadow-sm' : 'bg-slate-100/70 dark:bg-slate-800/40 border-slate-200 dark:border-white/10 opacity-60' }}"
                                title="{{ $badge->description }}"
                            >
                                <div class="w-12 h-12 mx-auto mb-2.5 rounded-2xl flex items-center justify-center text-2xl shadow-inner {{ $isEarned ? 'bg-white dark:bg-dark-surface' : 'bg-slate-200/70 dark:bg-slate-700/50 grayscale opacity-60' }}">
                                    @if ($badge->code === 'first_quiz') 🎯
                                    @elseif ($badge->code === 'first_module') 📚
                                    @elseif ($badge->code === 'first_portfolio') 💼
                                    @elseif ($badge->code === 'streak_7') 🔥
                                    @elseif ($badge->code === 'active_investor') 💸
                                    @elseif ($badge->code === 'scholar_all') 🎓
                                    @else 🌟
                                    @endif
                                </div>
                                <p class="text-xs font-bold {{ $isEarned ? 'text-slate-900 dark:text-white' : 'text-slate-500 dark:text-slate-400' }}">
                                    {{ $badge->name }}
                                </p>
                                <span class="inline-block mt-1.5 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full {{ $isEarned ? 'bg-accent-100 dark:bg-accent-900/50 text-accent-700 dark:text-accent-300' : 'bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-400' }}">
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
