<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

@php
    $user = auth()->user();
    $simulationRoute = $user?->virtualPortfolio ? route('simulation.dashboard') : route('simulation.start');
    $currentStreak = $user?->streak?->current_streak ?? 0;
@endphp

<div x-data="{ mobileDrawerOpen: false }" @click.outside="mobileDrawerOpen = false">
    <!-- Desktop Collapsible/Fixed Sidebar (lg+) -->
    <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 lg:left-0 z-40 bg-white dark:bg-dark-surface border-r border-slate-200 dark:border-white/10">
        <!-- Brand Logo -->
        <div class="h-18 px-6 flex items-center border-b border-slate-200 dark:border-white/10 shrink-0">
            <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white shadow-glow-primary group-hover:scale-105 transition-transform">
                    <span class="material-symbols-rounded text-xl">lightbulb</span>
                </div>
                <span class="font-display font-extrabold text-xl tracking-tight text-slate-900 dark:text-white">
                    Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span>
                </span>
            </a>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto" aria-label="Navigasi Utama">
            <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Menu Utama</p>

            <a href="{{ route('dashboard') }}" wire:navigate
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">
                <span class="material-symbols-rounded text-[20px]">space_dashboard</span>
                Dashboard
            </a>

            <a href="{{ $simulationRoute }}" wire:navigate
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('simulation.start', 'simulation.dashboard') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">
                <span class="material-symbols-rounded text-[20px]">monitoring</span>
                Simulasi Portofolio
            </a>

            <a href="{{ route('simulation.transactions') }}" wire:navigate
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('simulation.transactions') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">
                <span class="material-symbols-rounded text-[20px]">swap_horiz</span>
                Arus Kas Virtual
            </a>

            <a href="{{ route('recommendation') }}" wire:navigate
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('recommendation') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">
                <span class="material-symbols-rounded text-[20px]">smart_toy</span>
                Robo-Advisor
            </a>

            <a href="{{ route('learn') }}" wire:navigate
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('learn*') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">
                <span class="material-symbols-rounded text-[20px]">school</span>
                Akademi Cuan
            </a>

            <div class="pt-4 pb-1">
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">Gamifikasi &amp; Bantuan</p>
            </div>

            <a href="{{ route('achievements') }}" wire:navigate
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('achievements') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">
                <span class="material-symbols-rounded text-[20px]">workspace_premium</span>
                Pencapaian &amp; Badge
            </a>

            <a href="{{ route('leaderboard') }}" wire:navigate
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('leaderboard') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">
                <span class="material-symbols-rounded text-[20px]">leaderboard</span>
                Papan Peringkat
            </a>

            <a href="{{ route('help') }}" wire:navigate
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('help') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">
                <span class="material-symbols-rounded text-[20px]">help</span>
                Pusat Bantuan
            </a>
        </nav>

        <!-- Sidebar Bottom Account Footer -->
        <div class="p-3 border-t border-slate-200 dark:border-white/10 space-y-1">
            <a href="{{ route('profile') }}" wire:navigate
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('profile') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">
                <span class="material-symbols-rounded text-[20px]">settings</span>
                Pengaturan Akun
            </a>
            <button type="button" wire:click="logout"
                    class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-risk-600 dark:text-risk-400 hover:bg-risk-50 dark:hover:bg-risk-900/20 transition-colors cursor-pointer">
                <span class="material-symbols-rounded text-[20px]">logout</span>
                Keluar
            </button>
        </div>
    </aside>

    <!-- Top Utility Bar -->
    <header class="fixed top-0 left-0 right-0 lg:left-64 z-30 h-16 glass border-b border-slate-200/80 dark:border-white/10">
        <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
            <!-- Mobile Logo -->
            <a href="{{ route('dashboard') }}" wire:navigate class="flex lg:hidden items-center gap-2 group shrink-0">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white shadow-glow-primary">
                    <span class="material-symbols-rounded text-lg">lightbulb</span>
                </div>
                <span class="font-display font-extrabold text-lg tracking-tight text-slate-900 dark:text-white">
                    Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span>
                </span>
            </a>

            <!-- Desktop Contextual Status -->
            <div class="hidden lg:flex items-center gap-3 text-xs font-semibold text-slate-500 dark:text-slate-400">
                @if ($user?->riskProfile)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 border border-primary-200/60 dark:border-primary-700/40">
                        <span class="material-symbols-rounded text-[15px]">psychology</span>
                        Profil {{ ucfirst($user->riskProfile->profile_type) }}
                    </span>
                @endif
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-300">
                    <span class="material-symbols-rounded text-[15px] text-accent-500">verified_user</span>
                    Mode Simulasi Virtual
                </span>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2 sm:gap-3 ml-auto">
                <a href="{{ route('achievements') }}" wire:navigate title="Streak Harian"
                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800/50 text-orange-600 dark:text-orange-400 text-xs font-bold tabular-nums">
                    <span>🔥</span>
                    <span>{{ $currentStreak }}</span>
                </a>

                <x-theme-toggle />

                <div class="hidden sm:block">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-white/5 transition-colors text-sm font-semibold text-slate-700 dark:text-slate-200 cursor-pointer">
                                <span x-data="{{ json_encode(['name' => $user?->name ?? '']) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name" class="max-w-[140px] truncate"></span>
                                <span class="material-symbols-rounded text-[18px]">expand_more</span>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile')" wire:navigate>
                                Profil &amp; Pengaturan
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('quiz.risk-profile')" wire:navigate>
                                Ulangi Kuis Risiko
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('help')" wire:navigate>
                                Pusat Bantuan
                            </x-dropdown-link>
                            <button type="button" wire:click="logout" class="w-full text-start cursor-pointer">
                                <x-dropdown-link>
                                    Keluar
                                </x-dropdown-link>
                            </button>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Mobile Secondary Menu Drawer Button -->
                <button type="button" @click="mobileDrawerOpen = ! mobileDrawerOpen" aria-label="Buka menu tambahan" :aria-expanded="mobileDrawerOpen.toString()"
                        class="lg:hidden p-1.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 cursor-pointer">
                    <span class="material-symbols-rounded text-2xl" x-text="mobileDrawerOpen ? 'close' : 'menu'"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Slide-down Secondary Drawer -->
        <div x-show="mobileDrawerOpen" x-transition class="lg:hidden glass border-b border-slate-200 dark:border-white/10 px-4 py-4 shadow-xl" style="display: none;">
            <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                <a href="{{ route('simulation.transactions') }}" wire:navigate @click="mobileDrawerOpen = false"
                   class="flex items-center gap-2 p-3 rounded-xl bg-white/80 dark:bg-white/5 text-slate-700 dark:text-slate-200 border border-slate-200/60 dark:border-white/10">
                    <span class="material-symbols-rounded text-primary-500 text-[18px]">swap_horiz</span>
                    Arus Kas Virtual
                </a>
                <a href="{{ route('recommendation') }}" wire:navigate @click="mobileDrawerOpen = false"
                   class="flex items-center gap-2 p-3 rounded-xl bg-white/80 dark:bg-white/5 text-slate-700 dark:text-slate-200 border border-slate-200/60 dark:border-white/10">
                    <span class="material-symbols-rounded text-primary-500 text-[18px]">smart_toy</span>
                    Robo-Advisor
                </a>
                <a href="{{ route('achievements') }}" wire:navigate @click="mobileDrawerOpen = false"
                   class="flex items-center gap-2 p-3 rounded-xl bg-white/80 dark:bg-white/5 text-slate-700 dark:text-slate-200 border border-slate-200/60 dark:border-white/10">
                    <span class="material-symbols-rounded text-amber-500 text-[18px]">workspace_premium</span>
                    Pencapaian
                </a>
                <a href="{{ route('quiz.risk-profile') }}" wire:navigate @click="mobileDrawerOpen = false"
                   class="flex items-center gap-2 p-3 rounded-xl bg-white/80 dark:bg-white/5 text-slate-700 dark:text-slate-200 border border-slate-200/60 dark:border-white/10">
                    <span class="material-symbols-rounded text-accent-500 text-[18px]">psychology</span>
                    Kuis Risiko
                </a>
                <a href="{{ route('help') }}" wire:navigate @click="mobileDrawerOpen = false"
                   class="flex items-center gap-2 p-3 rounded-xl bg-white/80 dark:bg-white/5 text-slate-700 dark:text-slate-200 border border-slate-200/60 dark:border-white/10">
                    <span class="material-symbols-rounded text-primary-500 text-[18px]">help</span>
                    Pusat Bantuan
                </a>
                <button type="button" wire:click="logout" @click="mobileDrawerOpen = false"
                        class="flex items-center gap-2 p-3 rounded-xl bg-risk-50 dark:bg-risk-900/20 text-risk-600 dark:text-risk-400 border border-risk-200 dark:border-risk-800/40 text-left cursor-pointer">
                    <span class="material-symbols-rounded text-[18px]">logout</span>
                    Keluar
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Persistent Bottom Navigation Bar (< lg) -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 glass border-t border-slate-200/80 dark:border-white/10 px-1 py-1.5" aria-label="Navigasi Bawah Mobile">
        <div class="grid grid-cols-5 gap-1 max-w-md mx-auto">
            <a href="{{ route('dashboard') }}" wire:navigate
               class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-bold transition-colors {{ request()->routeIs('dashboard') ? 'text-primary-600 dark:text-primary-400 bg-primary-50/80 dark:bg-primary-900/30' : 'text-slate-500 dark:text-slate-400' }}">
                <span class="material-symbols-rounded text-[21px]">space_dashboard</span>
                <span class="mt-0.5 truncate">Home</span>
            </a>
            <a href="{{ $simulationRoute }}" wire:navigate
               class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-bold transition-colors {{ request()->routeIs('simulation.*') ? 'text-primary-600 dark:text-primary-400 bg-primary-50/80 dark:bg-primary-900/30' : 'text-slate-500 dark:text-slate-400' }}">
                <span class="material-symbols-rounded text-[21px]">monitoring</span>
                <span class="mt-0.5 truncate">Simulasi</span>
            </a>
            <a href="{{ route('learn') }}" wire:navigate
               class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-bold transition-colors {{ request()->routeIs('learn*') ? 'text-primary-600 dark:text-primary-400 bg-primary-50/80 dark:bg-primary-900/30' : 'text-slate-500 dark:text-slate-400' }}">
                <span class="material-symbols-rounded text-[21px]">school</span>
                <span class="mt-0.5 truncate">Edukasi</span>
            </a>
            <a href="{{ route('leaderboard') }}" wire:navigate
               class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-bold transition-colors {{ request()->routeIs('leaderboard') ? 'text-primary-600 dark:text-primary-400 bg-primary-50/80 dark:bg-primary-900/30' : 'text-slate-500 dark:text-slate-400' }}">
                <span class="material-symbols-rounded text-[21px]">leaderboard</span>
                <span class="mt-0.5 truncate">Ranking</span>
            </a>
            <a href="{{ route('profile') }}" wire:navigate
               class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-bold transition-colors {{ request()->routeIs('profile') ? 'text-primary-600 dark:text-primary-400 bg-primary-50/80 dark:bg-primary-900/30' : 'text-slate-500 dark:text-slate-400' }}">
                <span class="material-symbols-rounded text-[21px]">person</span>
                <span class="mt-0.5 truncate">Profil</span>
            </a>
        </div>
    </nav>
</div>
