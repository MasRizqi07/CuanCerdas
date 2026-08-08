<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-6 sm:p-8 rounded-3xl glass transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'" style="box-shadow: var(--shadow-lg);">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                    Halo, {{ explode(' ', $user->name)[0] }}! 👋
                </h1>
                <p class="mt-2 text-lg font-medium" style="color: var(--color-text-secondary);">
                    Siap buat cuan dan belajar hari ini?
                </p>
            </div>
            
            {{-- Streak Badge --}}
            <div class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-transform hover:scale-105 hover:rotate-1" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                <div class="text-4xl animate-pulse">🔥</div>
                <div>
                    <p class="text-sm font-bold text-white/80">Streak Harian</p>
                    <p class="text-2xl font-extrabold text-white tabular-nums drop-shadow-md">
                        {{ $user->streak->current_streak ?? 0 }} Hari
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            
            {{-- Left Column: Navigation & Portfolio Summary --}}
            <div class="lg:col-span-2 space-y-6 sm:space-y-8">
                
                {{-- Portfolio Summary --}}
                <div class="p-6 sm:p-8 rounded-3xl glass transition-all duration-700 delay-100 transform relative overflow-hidden" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'" style="box-shadow: var(--shadow-lg);">
                    <!-- Decorative background element -->
                    <div class="absolute -top-24 -right-24 w-48 h-48 rounded-full blur-3xl opacity-20 pointer-events-none" style="background-color: var(--color-growth-500);"></div>

                    <div class="flex justify-between items-center mb-8 relative z-10">
                        <h2 class="text-2xl font-bold tracking-tight" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                            Portofolio Virtual 📈
                        </h2>
                        <a href="{{ route('recommendation') }}" wire:navigate class="text-sm font-bold px-4 py-2 rounded-full glass hover:bg-white/10 transition-colors" style="color: var(--color-interactive-primary);">
                            Lihat Rekomendasi →
                        </a>
                    </div>
                    
                    @if ($user->virtualPortfolio)
                        <div class="text-center py-8 relative z-10">
                            <p class="text-sm font-medium mb-3 uppercase tracking-wider" style="color: var(--color-text-secondary);">Total Nilai Portofolio</p>
                            <!-- Animated Number Counter via Alpine -->
                            <div x-data="{ val: 0, target: {{ $user->virtualPortfolio->initial_balance }} }" 
                                 x-init="let start = null; const step = (timestamp) => { if(!start) start = timestamp; let progress = timestamp - start; val = Math.min(Math.floor(progress/1000 * target), target); if(progress < 1000) window.requestAnimationFrame(step); else val = target; }; window.requestAnimationFrame(step);">
                                <h3 class="text-5xl font-extrabold tabular-nums tracking-tight" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                                    Rp <span x-text="new Intl.NumberFormat('id-ID').format(val)"></span>
                                </h3>
                            </div>
                            <div class="mt-8">
                                <a href="{{ route('simulation.dashboard') }}" wire:navigate class="inline-flex items-center gap-2 px-8 py-3 rounded-2xl font-bold text-white transition-all hover:-translate-y-1 hover:scale-105" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                                    Ke Dashboard Portofolio
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-10 relative z-10">
                            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl mb-6 animate-float" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand); color: white;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </div>
                            <p class="text-lg font-bold mb-6" style="color: var(--color-text-primary);">Lo belum mulai simulasi portofolio nih.</p>
                            <a href="{{ route('recommendation') }}" wire:navigate class="inline-flex px-8 py-3 rounded-2xl font-bold text-white transition-all hover:-translate-y-1 hover:scale-105" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                                Mulai Simulasi Sekarang
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Quick Actions --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                    <a href="{{ route('learn') }}" wire:navigate class="p-6 rounded-3xl flex items-center justify-between transition-all duration-700 delay-200 transform hover:-translate-y-2 hover:scale-[1.02] group glass" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'" style="box-shadow: var(--shadow-md);">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl shadow-sm transition-transform group-hover:rotate-6" style="background-color: var(--color-growth-100);">📚</div>
                            <div>
                                <p class="font-extrabold text-lg" style="color: var(--color-text-primary);">Modul Edukasi</p>
                                <p class="text-sm font-medium mt-1" style="color: var(--color-text-secondary);">Belajar dasar investasi</p>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transition-transform group-hover:translate-x-1" style="color: var(--color-interactive-primary);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ route('quiz.risk-profile') }}" wire:navigate class="p-6 rounded-3xl flex items-center justify-between transition-all duration-700 delay-300 transform hover:-translate-y-2 hover:scale-[1.02] group glass" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'" style="box-shadow: var(--shadow-md);">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl shadow-sm transition-transform group-hover:-rotate-6" style="background-color: var(--color-risk-100);">🎯</div>
                            <div>
                                <p class="font-extrabold text-lg" style="color: var(--color-text-primary);">Profil Risiko</p>
                                <p class="text-sm font-medium mt-1" style="color: var(--color-text-secondary);">Cek ulang toleransi lo</p>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transition-transform group-hover:translate-x-1" style="color: var(--color-interactive-primary);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Right Column: Badges Collection --}}
            <div class="space-y-6 sm:space-y-8">
                <div class="p-6 sm:p-8 rounded-3xl glass transition-all duration-700 delay-400 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'" style="box-shadow: var(--shadow-lg);">
                    <h2 class="text-2xl font-bold mb-6 tracking-tight" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                        Koleksi Badge 🏆
                    </h2>
                    
                    @if ($user->badges->isEmpty())
                        <div class="text-center py-10">
                            <div class="text-5xl mb-4 grayscale opacity-50">🏅</div>
                            <p class="text-sm font-medium" style="color: var(--color-text-secondary);">Belum ada badge yang terkumpul. Selesaikan kuis atau modul buat dapetin badge pertamamu!</p>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-4">
                            @foreach ($user->badges as $userBadge)
                                <div class="text-center p-5 rounded-2xl transition-all hover:scale-105 hover:-translate-y-1" style="background-color: var(--color-bg-secondary); border: 1px solid var(--color-border-default);">
                                    <div class="w-16 h-16 mx-auto mb-3 rounded-full flex items-center justify-center text-3xl shadow-sm" style="background-color: var(--color-brand-100);">
                                        @if ($userBadge->badge->code === 'first_quiz') 🎯
                                        @elseif ($userBadge->badge->code === 'first_module') 📚
                                        @elseif ($userBadge->badge->code === 'first_portfolio') 💼
                                        @elseif ($userBadge->badge->code === 'streak_7') 🔥
                                        @else 🌟
                                        @endif
                                    </div>
                                    <p class="text-xs font-bold uppercase tracking-wide" style="color: var(--color-text-primary);">{{ $userBadge->badge->name }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
