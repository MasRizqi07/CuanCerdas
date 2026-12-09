<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="CuanCerdas: robo-advisor simulasi dan edukasi finansial berbasis data historis untuk Gen Z Indonesia.">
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

        <div class="fixed top-4 right-4 z-20">
            <x-theme-toggle />
        </div>

        <main id="main-content" tabindex="-1" class="min-h-screen flex flex-col sm:justify-center items-center pt-16 sm:pt-6 px-4 pb-8 relative z-10 focus:outline-none">
            <a href="/" wire:navigate class="flex items-center gap-2.5 group">
                <span class="w-11 h-11 rounded-xl bg-primary-600 flex items-center justify-center text-white transition-colors group-hover:bg-primary-700">
                    <span class="material-symbols-rounded text-2xl" aria-hidden="true">lightbulb</span>
                </span>
                <span class="font-display font-extrabold text-3xl tracking-tight text-slate-900 dark:text-white">
                    Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span>
                </span>
            </a>

            <div class="w-full sm:max-w-md mt-8 px-6 sm:px-8 py-8 surface-card rounded-2xl">
                {{ $slot }}
            </div>
        </main>
    </body>
</html>
