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
        <div class="min-h-screen transition-opacity duration-700 ease-out" :class="loaded ? 'opacity-100' : 'opacity-0'">
            <livewire:layout.navigation />

            <!-- Page Heading -->
            @if (isset($header))
                <header class="glass sticky top-0 z-10" style="box-shadow: var(--shadow-sm);">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
