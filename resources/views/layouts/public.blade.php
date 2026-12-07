<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="{{ $description ?? 'CuanCerdas — Robo-advisor simulasi & edukasi finansial untuk Gen Z Indonesia' }}">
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

        <x-toast />

        <!-- Public Header -->
        <header class="fixed top-0 w-full z-50 transition-all duration-300">
            <div class="glass mx-2 sm:mx-4 mt-3 rounded-2xl px-4 sm:px-6 py-2.5 border border-slate-200/50 dark:border-white/10">
                <div class="max-w-7xl mx-auto flex items-center justify-between gap-2">
                    <a href="/" class="flex items-center gap-2 group shrink-0">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white shadow-glow-primary">
                            <span class="material-symbols-rounded text-xl">lightbulb</span>
                        </div>
                        <span class="font-display font-extrabold text-lg sm:text-xl tracking-tight text-slate-900 dark:text-white">Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span></span>
                    </a>

                    <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-slate-600 dark:text-slate-300">
                        <a href="/" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Beranda</a>
                        <a href="{{ route('help') }}" class="{{ request()->routeIs('help') ? 'text-primary-600 dark:text-primary-400' : 'hover:text-primary-600 dark:hover:text-primary-400' }} transition-colors">Pusat Bantuan</a>
                        <a href="{{ route('terms') }}" class="{{ request()->routeIs('terms') ? 'text-primary-600 dark:text-primary-400' : 'hover:text-primary-600 dark:hover:text-primary-400' }} transition-colors">Ketentuan</a>
                        <a href="{{ route('privacy') }}" class="{{ request()->routeIs('privacy') ? 'text-primary-600 dark:text-primary-400' : 'hover:text-primary-600 dark:hover:text-primary-400' }} transition-colors">Privasi</a>
                    </nav>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <x-theme-toggle />
                        @auth
                            <a href="{{ route('dashboard') }}" class="bg-primary-600 hover:bg-primary-500 text-white px-4 py-2 rounded-xl text-xs sm:text-sm font-bold shadow-md transition-all">Dashboard →</a>
                        @else
                            <a href="{{ route('login') }}" class="hidden sm:inline-block text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary-600 px-2">Masuk</a>
                            <a href="{{ route('register') }}" class="bg-primary-600 hover:bg-primary-500 text-white px-4 py-2 rounded-xl text-xs sm:text-sm font-bold shadow-md transition-all">Daftar Gratis</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <main class="relative z-10 flex-grow pt-24 sm:pt-28 pb-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
            {{ $slot }}
        </main>

        <footer class="relative z-10 bg-white dark:bg-dark-surface border-t border-slate-200 dark:border-white/10 pt-10 pb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    &copy; {{ date('Y') }} CuanCerdas. Proyek showcase edukasi &amp; simulasi finansial — bukan produk investasi berlisensi.
                </p>
                <div class="flex flex-wrap gap-4 text-xs font-semibold text-slate-500 dark:text-slate-400">
                    <a href="{{ route('help') }}" class="hover:text-primary-600 dark:hover:text-primary-400">Pusat Bantuan</a>
                    <a href="{{ route('terms') }}" class="hover:text-primary-600 dark:hover:text-primary-400">Syarat &amp; Ketentuan</a>
                    <a href="{{ route('privacy') }}" class="hover:text-primary-600 dark:hover:text-primary-400">Kebijakan Privasi</a>
                </div>
            </div>
        </footer>
    </body>
</html>
