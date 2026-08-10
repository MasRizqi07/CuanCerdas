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

<header x-data="{ open: false, scrolled: false }" 
        @scroll.window="scrolled = (window.pageYOffset > 10)" 
        class="fixed top-0 w-full z-50 transition-all duration-300">
        
    <nav :class="scrolled ? 'py-2 shadow-md mt-2' : 'py-2.5 sm:py-3 mt-2 sm:mt-4'" 
         class="glass mx-2 sm:mx-4 rounded-2xl px-3.5 sm:px-6 transition-all duration-300 border border-slate-200/50 dark:border-white/5">
        
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2 group">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white shadow-glow-primary group-hover:scale-105 transition-transform">
                    <span class="material-symbols-rounded text-xl sm:text-2xl">lightbulb</span>
                </div>
                <span class="font-display font-bold text-lg sm:text-xl tracking-tight text-slate-900 dark:text-white">Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span></span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-8 font-medium text-sm text-slate-600 dark:text-slate-300">
                <a href="{{ route('dashboard') }}" wire:navigate class="{{ request()->routeIs('dashboard') ? 'text-primary-600 dark:text-primary-400 font-bold' : 'hover:text-primary-600 dark:hover:text-primary-400' }} transition-colors">Portofolio</a>
                <a href="{{ route('learn') }}" wire:navigate class="{{ request()->routeIs('learn*') ? 'text-primary-600 dark:text-primary-400 font-bold' : 'hover:text-primary-600 dark:hover:text-primary-400' }} transition-colors">Edukasi</a>
                <a href="{{ route('recommendation') }}" wire:navigate class="{{ request()->routeIs('recommendation') ? 'text-primary-600 dark:text-primary-400 font-bold' : 'hover:text-primary-600 dark:hover:text-primary-400' }} transition-colors">Robo-Advisor</a>
            </div>

            <!-- Actions -->
            <div class="hidden md:flex items-center gap-4">
                <x-theme-toggle />

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors text-sm font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
                            <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                            <span class="material-symbols-rounded text-[18px]">expand_more</span>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            Profil
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <button wire:click="logout" class="w-full text-start cursor-pointer">
                            <x-dropdown-link>
                                Keluar
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Menu Toggle -->
            <div class="flex items-center gap-2 sm:gap-4 md:hidden">
                <x-theme-toggle />
                <button @click="open = ! open" aria-label="Toggle Navigation" class="p-1.5 rounded-xl text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 focus:outline-none cursor-pointer">
                    <span class="material-symbols-rounded text-2xl" x-text="open ? 'close' : 'menu'"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" class="md:hidden pt-4 pb-2 border-t border-slate-200/50 dark:border-white/5 mt-4" style="display: none;">
            <div class="flex flex-col gap-2 font-medium text-sm text-slate-600 dark:text-slate-300">
                <a href="{{ route('dashboard') }}" wire:navigate class="py-2 px-4 rounded-xl hover:bg-primary-50 dark:hover:bg-primary-900/30 {{ request()->routeIs('dashboard') ? 'text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20' : '' }}">Portofolio</a>
                <a href="{{ route('learn') }}" wire:navigate class="py-2 px-4 rounded-xl hover:bg-primary-50 dark:hover:bg-primary-900/30 {{ request()->routeIs('learn*') ? 'text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20' : '' }}">Edukasi</a>
                <a href="{{ route('recommendation') }}" wire:navigate class="py-2 px-4 rounded-xl hover:bg-primary-50 dark:hover:bg-primary-900/30 {{ request()->routeIs('recommendation') ? 'text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20' : '' }}">Robo-Advisor</a>
                <a href="{{ route('profile') }}" wire:navigate class="py-2 px-4 rounded-xl hover:bg-primary-50 dark:hover:bg-primary-900/30">Profil</a>
                <button wire:click="logout" class="py-2 px-4 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/30 text-red-600 text-left">Keluar</button>
            </div>
        </div>
    </nav>
</header>
