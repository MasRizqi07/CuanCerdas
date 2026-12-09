<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="CuanCerdas: robo-advisor simulasi dan edukasi finansial berbasis data historis pasar Indonesia untuk Gen Z.">
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%234f46e5'/%3E%3Cpath d='M32 14a12 12 0 0 0-7 21.7V40a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3v-4.3A12 12 0 0 0 32 14Zm-4 33a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2v-1h-8v1Z' fill='%23fff'/%3E%3C/svg%3E">

        <title>{{ $title ?? config('app.name', 'CuanCerdas') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,1,0" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Inline theme and sidebar preference bootstrap prevents FOUC before Vite CSS executes. --}}
        <script>
            (function() {
                var theme = localStorage.getItem('cuancerdas-theme');
                if (!theme) {
                    theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                }
                if (localStorage.getItem('cuancerdas-sidebar') === 'collapsed') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            })();
        </script>
    </head>
    <body class="bg-slate-50 text-slate-900 dark:bg-dark-bg dark:text-slate-100 font-sans antialiased selection:bg-primary-600 selection:text-white min-h-screen flex flex-col relative overflow-x-clip">
        <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

        <livewire:layout.navigation />
        <x-toast />

        <div class="min-h-screen flex flex-col transition-[padding] duration-200 lg:pl-64 [.sidebar-collapsed_&]:lg:pl-20">
            @if (isset($header))
                <header class="bg-white dark:bg-dark-surface border-b border-slate-200 dark:border-white/10 mt-16">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main id="main-content" tabindex="-1" class="relative z-10 flex-grow {{ isset($header) ? 'pt-6' : 'pt-20 sm:pt-24' }} pb-28 lg:pb-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full focus:outline-none">
                {{ $slot }}
            </main>

            <footer class="relative z-10 bg-white dark:bg-dark-surface border-t border-slate-200 dark:border-white/10 pt-8 pb-24 lg:pb-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-6">
                        <div class="md:col-span-6">
                            <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex items-center gap-2.5 mb-3">
                                <span class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center text-white">
                                    <span class="material-symbols-rounded text-base" aria-hidden="true">lightbulb</span>
                                </span>
                                <span class="font-display font-bold text-lg tracking-tight text-slate-900 dark:text-white">
                                    Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span>
                                </span>
                            </a>
                            <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed max-w-md">
                                Simulasi portofolio virtual dan edukasi investasi berbasis data historis untuk Gen Z Indonesia. Tidak menyentuh transaksi uang riil atau layanan broker.
                            </p>
                        </div>
                        <div class="md:col-span-3">
                            <h4 class="font-display font-bold text-slate-900 dark:text-white mb-3 text-sm">Fitur Aplikasi</h4>
                            <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                                <li><a href="{{ route('simulation.dashboard') }}" wire:navigate class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Simulasi Portofolio</a></li>
                                <li><a href="{{ route('simulation.transactions') }}" wire:navigate class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Arus Kas Virtual</a></li>
                                <li><a href="{{ route('leaderboard') }}" wire:navigate class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Papan Peringkat</a></li>
                                <li><a href="{{ route('achievements') }}" wire:navigate class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Pencapaian &amp; Badge</a></li>
                            </ul>
                        </div>
                        <div class="md:col-span-3">
                            <h4 class="font-display font-bold text-slate-900 dark:text-white mb-3 text-sm">Bantuan &amp; Legal</h4>
                            <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                                <li><a href="{{ route('help') }}" wire:navigate class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Pusat Bantuan (FAQ)</a></li>
                                <li><a href="{{ route('terms') }}" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Syarat &amp; Ketentuan</a></li>
                                <li><a href="{{ route('privacy') }}" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Kebijakan Privasi</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="border-t border-slate-200 dark:border-white/10 pt-5">
                        <p class="text-xs text-slate-600 dark:text-slate-400">
                            &copy; {{ date('Y') }} CuanCerdas. Proyek simulasi dan edukasi finansial, bukan produk investasi berlisensi.
                        </p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
