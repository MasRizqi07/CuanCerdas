<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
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

    $mainLinks = [
        [
            'label' => 'Dashboard',
            'href' => route('dashboard'),
            'icon' => 'space_dashboard',
            'active' => request()->routeIs('dashboard'),
        ],
        [
            'label' => 'Simulasi Portofolio',
            'href' => $simulationRoute,
            'icon' => 'monitoring',
            'active' => request()->routeIs('simulation.start', 'simulation.dashboard'),
        ],
        [
            'label' => 'Arus Kas Virtual',
            'href' => route('simulation.transactions'),
            'icon' => 'swap_horiz',
            'active' => request()->routeIs('simulation.transactions'),
        ],
        [
            'label' => 'Robo-Advisor',
            'href' => route('recommendation'),
            'icon' => 'smart_toy',
            'active' => request()->routeIs('recommendation'),
        ],
        [
            'label' => 'Akademi Cuan',
            'href' => route('learn'),
            'icon' => 'school',
            'active' => request()->routeIs('learn*'),
        ],
    ];

    $secondaryLinks = [
        [
            'label' => 'Pencapaian & Badge',
            'href' => route('achievements'),
            'icon' => 'workspace_premium',
            'active' => request()->routeIs('achievements'),
        ],
        [
            'label' => 'Papan Peringkat',
            'href' => route('leaderboard'),
            'icon' => 'leaderboard',
            'active' => request()->routeIs('leaderboard'),
        ],
        [
            'label' => 'Pusat Bantuan',
            'href' => route('help'),
            'icon' => 'help',
            'active' => request()->routeIs('help'),
        ],
    ];
@endphp

<div
    x-data="{
        mobileDrawerOpen: false,
        sidebarCollapsed: document.documentElement.classList.contains('sidebar-collapsed'),
        toggleSidebar() {
            this.sidebarCollapsed = !this.sidebarCollapsed;
            document.documentElement.classList.toggle('sidebar-collapsed', this.sidebarCollapsed);
            localStorage.setItem('cuancerdas-sidebar', this.sidebarCollapsed ? 'collapsed' : 'expanded');
        },
        closeMobileDrawer(restoreFocus = false) {
            if (!this.mobileDrawerOpen) return;
            this.mobileDrawerOpen = false;
            if (restoreFocus) {
                this.$nextTick(() => this.$refs.mobileMenuBtn?.focus());
            }
        }
    }"
    @click.outside="closeMobileDrawer(false)"
    @keydown.escape.window="closeMobileDrawer(true)"
>
    <aside
        :class="sidebarCollapsed ? 'lg:w-20' : 'lg:w-64'"
        class="hidden lg:flex lg:flex-col lg:fixed lg:inset-y-0 lg:left-0 z-40 bg-white dark:bg-dark-surface border-r border-slate-200 dark:border-white/10 transition-[width] duration-200"
    >
        <div class="h-16 px-4 flex items-center justify-between border-b border-slate-200 dark:border-white/10 shrink-0">
            <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5 min-w-0">
                <span class="w-9 h-9 rounded-lg bg-primary-600 flex items-center justify-center text-white shrink-0">
                    <span class="material-symbols-rounded text-xl" aria-hidden="true">lightbulb</span>
                </span>
                <span x-show="!sidebarCollapsed" class="font-display font-extrabold text-xl tracking-tight text-slate-900 dark:text-white truncate">
                    Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span>
                </span>
            </a>

            <button
                type="button"
                @click="toggleSidebar()"
                :aria-expanded="(!sidebarCollapsed).toString()"
                :aria-label="sidebarCollapsed ? 'Perluas bilah navigasi' : 'Ciutkan bilah navigasi'"
                :title="sidebarCollapsed ? 'Perluas bilah navigasi' : 'Ciutkan bilah navigasi'"
                class="min-h-[44px] min-w-[44px] -mr-2 inline-flex items-center justify-center rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors"
            >
                <span class="material-symbols-rounded text-[20px]" aria-hidden="true" x-text="sidebarCollapsed ? 'chevron_right' : 'chevron_left'"></span>
            </button>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Navigasi Utama">
            <p x-show="!sidebarCollapsed" class="px-3 pt-1 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                Menu Utama
            </p>

            @foreach ($mainLinks as $item)
                <a
                    wire:key="sidebar-main-{{ $loop->index }}"
                    href="{{ $item['href'] }}"
                    wire:navigate
                    @if ($item['active']) aria-current="page" @endif
                    :title="sidebarCollapsed ? @js($item['label']) : ''"
                    :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3.5'"
                    class="flex items-center gap-3 min-h-[44px] py-2 rounded-lg text-sm font-semibold transition-colors {{ $item['active'] ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}"
                >
                    <span class="material-symbols-rounded text-[20px] shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span :class="sidebarCollapsed ? 'sr-only' : 'truncate'">{{ $item['label'] }}</span>
                </a>
            @endforeach

            <div class="pt-4 pb-1">
                <p x-show="!sidebarCollapsed" class="px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                    Gamifikasi &amp; Bantuan
                </p>
                <div x-show="sidebarCollapsed" class="border-t border-slate-200 dark:border-white/10 my-2" aria-hidden="true"></div>
            </div>

            @foreach ($secondaryLinks as $item)
                <a
                    wire:key="sidebar-sec-{{ $loop->index }}"
                    href="{{ $item['href'] }}"
                    wire:navigate
                    @if ($item['active']) aria-current="page" @endif
                    :title="sidebarCollapsed ? @js($item['label']) : ''"
                    :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3.5'"
                    class="flex items-center gap-3 min-h-[44px] py-2 rounded-lg text-sm font-semibold transition-colors {{ $item['active'] ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}"
                >
                    <span class="material-symbols-rounded text-[20px] shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span :class="sidebarCollapsed ? 'sr-only' : 'truncate'">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="p-3 border-t border-slate-200 dark:border-white/10 space-y-1">
            <a
                href="{{ route('profile') }}"
                wire:navigate
                @if (request()->routeIs('profile')) aria-current="page" @endif
                :title="sidebarCollapsed ? 'Pengaturan Akun' : ''"
                :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3.5'"
                class="flex items-center gap-3 min-h-[44px] py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('profile') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 font-bold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}"
            >
                <span class="material-symbols-rounded text-[20px] shrink-0" aria-hidden="true">settings</span>
                <span :class="sidebarCollapsed ? 'sr-only' : 'truncate'">Pengaturan Akun</span>
            </a>
            <button
                type="button"
                wire:click="logout"
                :title="sidebarCollapsed ? 'Keluar' : ''"
                :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3.5'"
                class="w-full flex items-center gap-3 min-h-[44px] py-2 rounded-lg text-sm font-semibold text-risk-700 dark:text-risk-400 hover:bg-risk-50 dark:hover:bg-risk-900/20 transition-colors"
            >
                <span class="material-symbols-rounded text-[20px] shrink-0" aria-hidden="true">logout</span>
                <span :class="sidebarCollapsed ? 'sr-only' : 'truncate'">Keluar</span>
            </button>
        </div>
    </aside>

    <header class="fixed top-0 left-0 right-0 z-30 h-16 glass border-b border-slate-200 dark:border-white/10 transition-[left] duration-200 lg:left-64 [.sidebar-collapsed_&]:lg:left-20">
        <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" wire:navigate class="flex lg:hidden items-center gap-2 shrink-0">
                <span class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center text-white">
                    <span class="material-symbols-rounded text-lg" aria-hidden="true">lightbulb</span>
                </span>
                <span class="font-display font-extrabold text-lg tracking-tight text-slate-900 dark:text-white">
                    Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span>
                </span>
            </a>

            <div class="hidden lg:flex items-center gap-3 text-xs font-semibold text-slate-600 dark:text-slate-400">
                @if ($user?->riskProfile)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 border border-primary-200 dark:border-primary-700/40">
                        <span class="material-symbols-rounded text-[15px]" aria-hidden="true">psychology</span>
                        Profil {{ ucfirst($user->riskProfile->profile_type) }}
                    </span>
                @endif
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 dark:bg-white/5 text-slate-700 dark:text-slate-300">
                    <span class="material-symbols-rounded text-[15px] text-accent-700 dark:text-accent-400" aria-hidden="true">verified_user</span>
                    Mode Simulasi Virtual
                </span>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2.5 ml-auto">
                <a
                    href="{{ route('achievements') }}"
                    wire:navigate
                    aria-label="Streak harian {{ $currentStreak }} hari"
                    class="inline-flex items-center justify-center gap-1 min-h-[44px] px-3 rounded-lg bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800/50 text-orange-700 dark:text-orange-400 text-xs font-bold tabular-nums hover:bg-orange-100 dark:hover:bg-orange-900/30 transition-colors"
                >
                    <span class="material-symbols-rounded text-[17px]" aria-hidden="true">local_fire_department</span>
                    <span>{{ $currentStreak }}</span>
                </a>

                <x-theme-toggle />

                <div class="hidden sm:block">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="flex items-center gap-1.5 min-h-[44px] px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5 transition-colors text-sm font-semibold text-slate-700 dark:text-slate-200">
                                <span x-data="{{ json_encode(['name' => $user?->name ?? '']) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name" class="max-w-[140px] truncate"></span>
                                <span class="material-symbols-rounded text-[18px]" aria-hidden="true">expand_more</span>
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
                            <button type="button" wire:click="logout" class="w-full text-start">
                                <x-dropdown-link>
                                    Keluar
                                </x-dropdown-link>
                            </button>
                        </x-slot>
                    </x-dropdown>
                </div>

                <button
                    x-ref="mobileMenuBtn"
                    type="button"
                    @click="mobileDrawerOpen = ! mobileDrawerOpen"
                    aria-label="Buka menu tambahan"
                    aria-controls="mobile-secondary-drawer"
                    :aria-expanded="mobileDrawerOpen.toString()"
                    class="lg:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/5"
                >
                    <span class="material-symbols-rounded text-2xl" aria-hidden="true" x-text="mobileDrawerOpen ? 'close' : 'menu'"></span>
                </button>
            </div>
        </div>

        <div
            id="mobile-secondary-drawer"
            x-show="mobileDrawerOpen"
            x-transition
            class="lg:hidden bg-white dark:bg-dark-surface border-b border-slate-200 dark:border-white/10 px-4 py-4 shadow-lg"
            style="display: none;"
        >
            <div class="grid grid-cols-2 gap-2.5 text-xs font-bold">
                <a href="{{ route('simulation.transactions') }}" wire:navigate @click="closeMobileDrawer(false)"
                   class="flex items-center gap-2 min-h-[44px] px-3 py-2.5 rounded-lg bg-slate-50 dark:bg-white/5 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-white/10">
                    <span class="material-symbols-rounded text-primary-600 dark:text-primary-400 text-[18px]" aria-hidden="true">swap_horiz</span>
                    Arus Kas Virtual
                </a>
                <a href="{{ route('recommendation') }}" wire:navigate @click="closeMobileDrawer(false)"
                   class="flex items-center gap-2 min-h-[44px] px-3 py-2.5 rounded-lg bg-slate-50 dark:bg-white/5 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-white/10">
                    <span class="material-symbols-rounded text-primary-600 dark:text-primary-400 text-[18px]" aria-hidden="true">smart_toy</span>
                    Robo-Advisor
                </a>
                <a href="{{ route('achievements') }}" wire:navigate @click="closeMobileDrawer(false)"
                   class="flex items-center gap-2 min-h-[44px] px-3 py-2.5 rounded-lg bg-slate-50 dark:bg-white/5 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-white/10">
                    <span class="material-symbols-rounded text-amber-800 dark:text-amber-400 text-[18px]" aria-hidden="true">workspace_premium</span>
                    Pencapaian
                </a>
                <a href="{{ route('quiz.risk-profile') }}" wire:navigate @click="closeMobileDrawer(false)"
                   class="flex items-center gap-2 min-h-[44px] px-3 py-2.5 rounded-lg bg-slate-50 dark:bg-white/5 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-white/10">
                    <span class="material-symbols-rounded text-accent-700 dark:text-accent-400 text-[18px]" aria-hidden="true">psychology</span>
                    Kuis Risiko
                </a>
                <a href="{{ route('help') }}" wire:navigate @click="closeMobileDrawer(false)"
                   class="flex items-center gap-2 min-h-[44px] px-3 py-2.5 rounded-lg bg-slate-50 dark:bg-white/5 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-white/10">
                    <span class="material-symbols-rounded text-primary-600 dark:text-primary-400 text-[18px]" aria-hidden="true">help</span>
                    Pusat Bantuan
                </a>
                <button type="button" wire:click="logout" @click="closeMobileDrawer(false)"
                        class="flex items-center gap-2 min-h-[44px] px-3 py-2.5 rounded-lg bg-risk-50 dark:bg-risk-900/20 text-risk-700 dark:text-risk-400 border border-risk-200 dark:border-risk-800/40 text-left">
                    <span class="material-symbols-rounded text-[18px]" aria-hidden="true">logout</span>
                    Keluar
                </button>
            </div>
        </div>
    </header>

    <nav
        class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white dark:bg-dark-surface border-t border-slate-200 dark:border-white/10 px-1 pt-1.5 pb-[max(0.375rem,env(safe-area-inset-bottom))]"
        aria-label="Navigasi Bawah Mobile"
    >
        <div class="grid grid-cols-5 gap-1 max-w-md mx-auto">
            <a href="{{ route('dashboard') }}" wire:navigate @if (request()->routeIs('dashboard')) aria-current="page" @endif
               class="flex flex-col items-center justify-center min-h-[48px] py-1 rounded-lg text-[11px] font-bold transition-colors {{ request()->routeIs('dashboard') ? 'text-primary-700 dark:text-primary-300 bg-primary-50 dark:bg-primary-900/30' : 'text-slate-600 dark:text-slate-400' }}">
                <span class="material-symbols-rounded text-[21px]" aria-hidden="true">space_dashboard</span>
                <span class="mt-0.5 truncate">Home</span>
            </a>
            <a href="{{ $simulationRoute }}" wire:navigate @if (request()->routeIs('simulation.*')) aria-current="page" @endif
               class="flex flex-col items-center justify-center min-h-[48px] py-1 rounded-lg text-[11px] font-bold transition-colors {{ request()->routeIs('simulation.*') ? 'text-primary-700 dark:text-primary-300 bg-primary-50 dark:bg-primary-900/30' : 'text-slate-600 dark:text-slate-400' }}">
                <span class="material-symbols-rounded text-[21px]" aria-hidden="true">monitoring</span>
                <span class="mt-0.5 truncate">Simulasi</span>
            </a>
            <a href="{{ route('learn') }}" wire:navigate @if (request()->routeIs('learn*')) aria-current="page" @endif
               class="flex flex-col items-center justify-center min-h-[48px] py-1 rounded-lg text-[11px] font-bold transition-colors {{ request()->routeIs('learn*') ? 'text-primary-700 dark:text-primary-300 bg-primary-50 dark:bg-primary-900/30' : 'text-slate-600 dark:text-slate-400' }}">
                <span class="material-symbols-rounded text-[21px]" aria-hidden="true">school</span>
                <span class="mt-0.5 truncate">Edukasi</span>
            </a>
            <a href="{{ route('leaderboard') }}" wire:navigate @if (request()->routeIs('leaderboard')) aria-current="page" @endif
               class="flex flex-col items-center justify-center min-h-[48px] py-1 rounded-lg text-[11px] font-bold transition-colors {{ request()->routeIs('leaderboard') ? 'text-primary-700 dark:text-primary-300 bg-primary-50 dark:bg-primary-900/30' : 'text-slate-600 dark:text-slate-400' }}">
                <span class="material-symbols-rounded text-[21px]" aria-hidden="true">leaderboard</span>
                <span class="mt-0.5 truncate">Ranking</span>
            </a>
            <a href="{{ route('profile') }}" wire:navigate @if (request()->routeIs('profile')) aria-current="page" @endif
               class="flex flex-col items-center justify-center min-h-[48px] py-1 rounded-lg text-[11px] font-bold transition-colors {{ request()->routeIs('profile') ? 'text-primary-700 dark:text-primary-300 bg-primary-50 dark:bg-primary-900/30' : 'text-slate-600 dark:text-slate-400' }}">
                <span class="material-symbols-rounded text-[21px]" aria-hidden="true">person</span>
                <span class="mt-0.5 truncate">Profil</span>
            </a>
        </div>
    </nav>
</div>
