<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="{{ $description ?? 'CuanCerdas: robo-advisor simulasi dan edukasi finansial untuk Gen Z Indonesia.' }}">
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%234f46e5'/%3E%3Cpath d='M32 14a12 12 0 0 0-7 21.7V40a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3v-4.3A12 12 0 0 0 32 14Zm-4 33a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2v-1h-8v1Z' fill='%23fff'/%3E%3C/svg%3E">

        <title>{{ $title ?? config('app.name', 'CuanCerdas') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,1,0" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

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
    <body class="bg-slate-50 text-slate-900 dark:bg-dark-bg dark:text-slate-100 font-sans antialiased selection:bg-primary-600 selection:text-white min-h-screen flex flex-col relative overflow-x-clip">
        <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

        <x-toast />

        <header class="sticky top-0 w-full z-40 glass border-b border-slate-200 dark:border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
                <a href="/" class="flex items-center gap-2.5 shrink-0">
                    <span class="w-9 h-9 rounded-lg bg-primary-600 flex items-center justify-center text-white">
                        <span class="material-symbols-rounded text-xl" aria-hidden="true">lightbulb</span>
                    </span>
                    <span class="font-display font-extrabold text-lg sm:text-xl tracking-tight text-slate-900 dark:text-white">
                        Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span>
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-slate-700 dark:text-slate-300" aria-label="Navigasi Halaman Publik">
                    <a href="/" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Beranda</a>
                    <a href="{{ route('help') }}" @if(request()->routeIs('help')) aria-current="page" @endif class="{{ request()->routeIs('help') ? 'text-primary-700 dark:text-primary-300 font-bold' : 'hover:text-primary-700 dark:hover:text-primary-300' }} transition-colors">Pusat Bantuan</a>
                    <a href="{{ route('terms') }}" @if(request()->routeIs('terms')) aria-current="page" @endif class="{{ request()->routeIs('terms') ? 'text-primary-700 dark:text-primary-300 font-bold' : 'hover:text-primary-700 dark:hover:text-primary-300' }} transition-colors">Ketentuan</a>
                    <a href="{{ route('privacy') }}" @if(request()->routeIs('privacy')) aria-current="page" @endif class="{{ request()->routeIs('privacy') ? 'text-primary-700 dark:text-primary-300 font-bold' : 'hover:text-primary-700 dark:hover:text-primary-300' }} transition-colors">Privasi</a>
                </nav>

                <div class="flex items-center gap-2 sm:gap-3">
                    <x-theme-toggle />
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center min-h-[44px] bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition-colors whitespace-nowrap">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center min-h-[44px] text-sm font-semibold text-slate-700 dark:text-slate-300 hover:text-primary-700 dark:hover:text-primary-300 px-2">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[44px] bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition-colors whitespace-nowrap">
                            Daftar Akun
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <main id="main-content" tabindex="-1" class="relative z-10 flex-grow pt-8 sm:pt-12 pb-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full focus:outline-none">
            {{ $slot }}
        </main>

        <footer class="relative z-10 bg-white dark:bg-dark-surface border-t border-slate-200 dark:border-white/10 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <p class="text-xs text-slate-600 dark:text-slate-400">
                    &copy; {{ date('Y') }} CuanCerdas. Proyek showcase edukasi dan simulasi finansial, bukan produk investasi berlisensi.
                </p>
                <div class="flex flex-wrap gap-5 text-xs font-semibold text-slate-600 dark:text-slate-400">
                    <a href="{{ route('help') }}" class="hover:text-primary-700 dark:hover:text-primary-300">Pusat Bantuan</a>
                    <a href="{{ route('terms') }}" class="hover:text-primary-700 dark:hover:text-primary-300">Syarat &amp; Ketentuan</a>
                    <a href="{{ route('privacy') }}" class="hover:text-primary-700 dark:hover:text-primary-300">Kebijakan Privasi</a>
                </div>
            </div>
        </footer>
    </body>
</html>
