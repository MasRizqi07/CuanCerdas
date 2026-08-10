<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">
        
        <!-- Dashboard Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 sm:gap-6 mb-6 sm:mb-10 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            <div>
                <h1 class="font-display text-2xl xs:text-3xl sm:text-4xl font-bold mb-2 text-slate-900 dark:text-white">Halo, {{ explode(' ', $user->name)[0] }}! 👋</h1>
                <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400">Siap buat cuan dan belajar hari ini?</p>
            </div>
            <div class="flex gap-3">
                @if ($user->virtualPortfolio)
                    <a href="{{ route('simulation.dashboard') }}" wire:navigate class="w-full sm:w-auto justify-center px-4 sm:px-5 py-2.5 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-md hover:shadow-glow-primary flex items-center gap-2 text-sm">
                        <span class="material-symbols-rounded text-[20px]">sim_card</span>
                        Dashboard Portofolio
                    </a>
                @else
                    <a href="{{ route('recommendation') }}" wire:navigate class="w-full sm:w-auto justify-center px-4 sm:px-5 py-2.5 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-md hover:shadow-glow-primary flex items-center gap-2 text-sm">
                        <span class="material-symbols-rounded text-[20px]">smart_toy</span>
                        Mulai Simulasi
                    </a>
                @endif
            </div>
        </div>

        <!-- Main Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 mb-8 transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            
            <!-- Total Balance -->
            <div class="md:col-span-2 glass-card p-5 sm:p-8 rounded-3xl relative overflow-hidden group">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-primary-500/10 rounded-full blur-3xl group-hover:bg-primary-500/20 transition-colors pointer-events-none"></div>
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6 sm:gap-8">
                    @if ($user->virtualPortfolio)
                        <div class="w-full md:w-auto">
                            <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1 sm:mb-2 flex items-center gap-2 text-xs sm:text-sm tracking-wider">
                                TOTAL SALDO VIRTUAL
                                <span class="material-symbols-rounded text-[16px] text-slate-400 cursor-help" title="Total nilai aset saat ini">info</span>
                            </p>
                            <!-- Animated Number Counter via Alpine -->
                            <div x-data="{ val: 0, target: {{ $user->virtualPortfolio->initial_balance }} }" 
                                 x-init="let start = null; const step = (timestamp) => { if(!start) start = timestamp; let progress = timestamp - start; val = Math.min(Math.floor(progress/1000 * target), target); if(progress < 1000) window.requestAnimationFrame(step); else val = target; }; window.requestAnimationFrame(step);">
                                <h2 class="font-display text-2xl xs:text-3xl sm:text-4xl md:text-5xl font-bold text-slate-900 dark:text-white mb-3 sm:mb-4">
                                    Rp <span x-text="new Intl.NumberFormat('id-ID').format(val)"></span>
                                </h2>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-accent-50 text-accent-600 dark:bg-accent-500/10 dark:text-accent-400 font-bold text-xs sm:text-sm border border-accent-200 dark:border-accent-500/20">
                                    <span class="material-symbols-rounded text-[16px]">trending_up</span>
                                    Aktif
                                </span>
                                <span class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm font-medium">Simulasi sedang berjalan</span>
                            </div>
                        </div>
                        <!-- Mini Chart Mockup -->
                        <div class="w-full md:w-1/3 h-20 sm:h-24 flex items-end gap-1.5 opacity-80 group-hover:opacity-100 transition-opacity">
                            <div class="w-full bg-primary-200 dark:bg-primary-900/50 rounded-t-sm" style="height: 30%"></div>
                            <div class="w-full bg-primary-200 dark:bg-primary-900/50 rounded-t-sm" style="height: 45%"></div>
                            <div class="w-full bg-primary-300 dark:bg-primary-800/50 rounded-t-sm" style="height: 40%"></div>
                            <div class="w-full bg-primary-400 dark:bg-primary-700/50 rounded-t-sm" style="height: 65%"></div>
                            <div class="w-full bg-primary-500 dark:bg-primary-600/50 rounded-t-sm" style="height: 55%"></div>
                            <div class="w-full bg-primary-600 dark:bg-primary-500/80 rounded-t-sm" style="height: 80%"></div>
                            <div class="w-full bg-accent-500 rounded-t-sm relative shadow-glow-accent" style="height: 100%">
                                <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-2 h-2 bg-white rounded-full shadow"></div>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-6 w-full text-center sm:text-left">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-primary-100 dark:bg-primary-900/50 flex items-center justify-center text-primary-600 dark:text-primary-400 shrink-0">
                                <span class="material-symbols-rounded text-3xl sm:text-4xl">sim_card_alert</span>
                            </div>
                            <div>
                                <h3 class="font-display text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mb-1.5">Belum Mulai Simulasi</h3>
                                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-md">Lo belum punya portofolio virtual. Yuk, cek profil risiko dan dapetin rekomendasi portofolio terbaik buat lo sekarang!</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Streak -->
            <div class="glass-card p-5 sm:p-8 rounded-3xl flex flex-col justify-center items-center text-center relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500/10 to-transparent pointer-events-none group-hover:opacity-100 opacity-50 transition-opacity"></div>
                <div class="relative z-10 flex flex-col items-center">
                    <div class="text-4xl sm:text-6xl mb-2 sm:mb-4 animate-bounce drop-shadow-md">🔥</div>
                    <p class="text-slate-500 dark:text-slate-400 font-semibold mb-1 text-xs sm:text-sm tracking-widest uppercase">Streak Harian</p>
                    <h3 class="font-display text-3xl xs:text-4xl sm:text-5xl font-extrabold text-orange-500 dark:text-orange-400 drop-shadow-sm">
                        {{ $user->streak->current_streak ?? 0 }} Hari
                    </h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 transition-all duration-700 delay-200 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            
            <!-- Quick Actions -->
            <div class="lg:col-span-1 space-y-6">
                <a href="{{ route('learn') }}" wire:navigate class="glass-card p-6 rounded-3xl flex items-center justify-between group hover:-translate-y-1 transition-transform">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="material-symbols-rounded text-3xl">menu_book</span>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 dark:text-white text-lg">Modul Edukasi</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Belajar dasar investasi</p>
                        </div>
                    </div>
                    <span class="material-symbols-rounded text-slate-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 group-hover:translate-x-1 transition-all">chevron_right</span>
                </a>

                <a href="{{ route('quiz.risk-profile') }}" wire:navigate class="glass-card p-6 rounded-3xl flex items-center justify-between group hover:-translate-y-1 transition-transform">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-accent-100 dark:bg-accent-900/30 text-accent-600 dark:text-accent-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="material-symbols-rounded text-3xl">psychology</span>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 dark:text-white text-lg">Profil Risiko</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Cek toleransi risikomu</p>
                        </div>
                    </div>
                    <span class="material-symbols-rounded text-slate-400 group-hover:text-accent-600 dark:group-hover:text-accent-400 group-hover:translate-x-1 transition-all">chevron_right</span>
                </a>
            </div>

            <!-- Badges -->
            <div class="lg:col-span-2 glass-card p-8 rounded-3xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-display font-bold text-xl text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="material-symbols-rounded text-amber-500">trophy</span>
                        Koleksi Badge
                    </h3>
                </div>
                
                @if ($user->badges->isEmpty())
                    <div class="text-center py-8">
                        <div class="text-6xl mb-4 grayscale opacity-40 inline-block filter animate-pulse">🏅</div>
                        <p class="text-slate-500 dark:text-slate-400 max-w-sm mx-auto">Belum ada badge yang terkumpul. Selesaikan kuis atau modul buat dapetin badge pertamamu!</p>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        @foreach ($user->badges as $userBadge)
                            <div class="text-center p-4 rounded-2xl bg-white dark:bg-dark-surface border border-slate-200 dark:border-dark-border hover:shadow-lg transition-all group">
                                <div class="w-16 h-16 mx-auto mb-3 rounded-2xl flex items-center justify-center text-4xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-900 shadow-inner group-hover:scale-110 transition-transform">
                                    @if ($userBadge->badge->code === 'first_quiz') 🎯
                                    @elseif ($userBadge->badge->code === 'first_module') 📚
                                    @elseif ($userBadge->badge->code === 'first_portfolio') 💼
                                    @elseif ($userBadge->badge->code === 'streak_7') 🔥
                                    @else 🌟
                                    @endif
                                </div>
                                <p class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ $userBadge->badge->name }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
