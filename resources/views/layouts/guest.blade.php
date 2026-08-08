<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="CuanCerdas — Robo-advisor simulasi & edukasi finansial untuk Gen Z Indonesia">

        <title>{{ config('app.name', 'CuanCerdas') }}</title>

        <!-- Anti-flash script — must run BEFORE CSS parse (Design System §3) -->
        <script>
            (function() {
                var theme = localStorage.getItem('cuancerdas-theme');
                if (!theme) {
                    theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-theme', theme);
            })();
        </script>

        <!-- Fonts — Design System §4: Plus Jakarta Sans (heading) + Inter (body) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-mesh-gradient" style="font-family: var(--font-body); color: var(--color-text-primary);" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 transition-opacity duration-700 ease-out" :class="loaded ? 'opacity-100' : 'opacity-0'">
            <div class="animate-float-slow">
                <a href="/" wire:navigate>
                    <x-application-logo class="w-24 h-24 drop-shadow-xl" style="color: var(--color-interactive-primary);" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-8 px-8 py-8 overflow-hidden sm:rounded-2xl glass animate-float" style="box-shadow: var(--shadow-lg);">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
