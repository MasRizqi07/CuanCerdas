<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="CuanCerdas — Robo-advisor simulasi & edukasi finansial untuk Gen Z Indonesia">
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%234f46e5'/%3E%3Cpath d='M32 14a12 12 0 0 0-7 21.7V40a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3v-4.3A12 12 0 0 0 32 14Zm-4 33a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2v-1h-8v1Z' fill='%23fff'/%3E%3C/svg%3E">

        <title>{{ $title ?? config('app.name', 'CuanCerdas') }}</title>

        <!-- Material Icons -->
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,1,0" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Anti-flash script for Dark Mode -->
        <script>
            (function() {
                var theme = localStorage.getItem('cuancerdas-theme');
                if (!theme) {
                    theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>
    </head>
    <body class="bg-slate-50 text-slate-900 dark:bg-dark-bg dark:text-slate-100 font-sans antialiased selection:bg-primary-500 selection:text-white min-h-screen flex flex-col relative overflow-x-clip">

        <!-- Background Ornaments -->
        <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" aria-hidden="true">
            <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-primary-500/10 dark:bg-primary-500/5 blur-[120px]"></div>
            <div class="absolute top-[40%] -right-[10%] w-[40%] h-[40%] rounded-full bg-accent-500/10 dark:bg-accent-500/5 blur-[100px]"></div>
        </div>

        <livewire:layout.navigation />
        <x-toast />

        <div class="min-h-screen flex flex-col lg:pl-64">
            <!-- Page Heading (Optional) -->
            @if (isset($header))
                <header class="glass border-b border-slate-200 dark:border-white/10 mt-16">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Main Content -->
            <main class="relative z-10 flex-grow {{ isset($header) ? 'pt-6' : 'pt-20 sm:pt-24' }} pb-24 lg:pb-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="relative z-10 bg-white dark:bg-dark-surface border-t border-slate-200 dark:border-white/10 pt-10 pb-24 lg:pb-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-8">
                        <div class="sm:col-span-2">
                            <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex items-center gap-2 mb-3">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white shadow-glow-primary">
                                    <span class="material-symbols-rounded text-sm">lightbulb</span>
                                </div>
                                <span class="font-display font-bold text-lg tracking-tight text-slate-900 dark:text-white">Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span></span>
                            </a>
                            <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed max-w-md">
                                Platform edukasi dan simulasi investasi berbasis data historis untuk Gen-Z Indonesia. Belajar cerdas tanpa risiko uang nyata.
                            </p>
                        </div>
                        <div>
                            <h4 class="font-display font-bold text-slate-900 dark:text-white mb-3 text-sm">Eksplorasi</h4>
                            <ul class="space-y-2 text-sm text-slate-500 dark:text-slate-400">
                                <li><a href="{{ route('simulation.dashboard') }}" wire:navigate class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Simulasi Portofolio</a></li>
                                <li><a href="{{ route('simulation.transactions') }}" wire:navigate class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Arus Kas Virtual</a></li>
                                <li><a href="{{ route('leaderboard') }}" wire:navigate class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Papan Peringkat</a></li>
                                <li><a href="{{ route('achievements') }}" wire:navigate class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Pencapaian &amp; Badge</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-display font-bold text-slate-900 dark:text-white mb-3 text-sm">Bantuan &amp; Legal</h4>
                            <ul class="space-y-2 text-sm text-slate-500 dark:text-slate-400">
                                <li><a href="{{ route('help') }}" wire:navigate class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Pusat Bantuan (FAQ)</a></li>
                                <li><a href="{{ route('terms') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Syarat &amp; Ketentuan</a></li>
                                <li><a href="{{ route('privacy') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Kebijakan Privasi</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="border-t border-slate-200 dark:border-white/10 pt-5">
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            &copy; {{ date('Y') }} CuanCerdas. Proyek simulasi &amp; edukasi finansial — tidak menyentuh transaksi uang riil atau layanan broker.
                        </p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
