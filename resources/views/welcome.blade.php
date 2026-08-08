<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="CuanCerdas — Robo-advisor simulasi & edukasi finansial untuk Gen Z Indonesia">

        <title>{{ config('app.name', 'CuanCerdas') }}</title>

        <!-- Anti-flash script -->
        <script>
            (function() {
                var theme = localStorage.getItem('cuancerdas-theme');
                if (!theme) {
                    theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-theme', theme);
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-mesh-gradient overflow-x-hidden" style="font-family: var(--font-body); color: var(--color-text-primary);" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)">
        
        <!-- Navigation -->
        <nav class="glass sticky top-4 z-50 mx-4 sm:mx-6 lg:mx-8 rounded-2xl mb-8 transition-opacity duration-1000" style="box-shadow: var(--shadow-md);" :class="loaded ? 'opacity-100' : 'opacity-0'">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="shrink-0 flex items-center">
                        <span class="text-2xl font-extrabold tracking-tight" style="font-family: var(--font-heading); color: var(--color-interactive-primary);">Cuan<span style="color: var(--color-text-primary);">Cerdas</span></span>
                    </div>
                    <div class="flex items-center gap-4">
                        <x-theme-toggle />
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-semibold hover:text-brand-600 transition-colors">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-brand-600 transition-colors">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="hidden sm:inline-block px-5 py-2 text-sm font-bold text-white rounded-xl transition-transform hover:scale-105" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                                        Mulai Sekarang
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="relative pt-12 pb-24 lg:pt-20 lg:pb-32 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 min-h-[80vh] flex flex-col justify-center">
            <div class="text-center transition-all duration-1000 transform ease-out" :class="loaded ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass mb-8 animate-float-slow">
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" style="background-color: var(--color-growth-500);"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2" style="background-color: var(--color-growth-500);"></span>
                    </span>
                    <span class="text-sm font-medium">Investasi Virtual & Edukasi Finansial Gen Z</span>
                </div>
                
                <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight mb-8" style="font-family: var(--font-heading);">
                    Mulai Belajar Investasi,<br>
                    <span style="background-image: var(--gradient-brand); -webkit-background-clip: text; color: transparent;">Tanpa Takut Rugi.</span>
                </h1>
                
                <p class="mt-4 max-w-2xl text-lg sm:text-xl mx-auto mb-10" style="color: var(--color-text-secondary);">
                    Robo-advisor pintar yang merekomendasikan alokasi aset sesuai profil risikomu, ditambah simulasi portofolio virtual dengan data historis riil.
                </p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('register') }}" class="px-8 py-4 text-lg font-bold text-white rounded-2xl transition-all duration-300 hover:scale-105 hover:-translate-y-1" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                        Buat Akun Gratis
                    </a>
                    <a href="#features" class="px-8 py-4 text-lg font-bold rounded-2xl glass transition-all duration-300 hover:scale-105 hover:-translate-y-1">
                        Pelajari Fitur ↓
                    </a>
                </div>
            </div>

            <!-- Floating 3D Cards Decoration -->
            <div class="mt-20 relative max-w-4xl mx-auto h-64 sm:h-80 lg:h-96 w-full hidden md:block">
                <!-- Center Main Dashboard Card -->
                <div class="absolute inset-0 flex items-center justify-center z-20 transition-all duration-1000 delay-300 ease-out transform" :class="loaded ? 'translate-y-0 opacity-100 scale-100' : 'translate-y-24 opacity-0 scale-95'">
                    <div class="w-full max-w-2xl h-full rounded-3xl glass p-6 animate-float" style="box-shadow: var(--shadow-lg);">
                        <div class="h-6 w-1/3 rounded-md mb-4 bg-gray-200 dark:bg-gray-700 opacity-50"></div>
                        <div class="h-40 w-full rounded-xl bg-gray-100 dark:bg-gray-800 opacity-30 mb-4"></div>
                        <div class="flex gap-4">
                            <div class="h-10 w-1/2 rounded-lg bg-gray-200 dark:bg-gray-700 opacity-50"></div>
                            <div class="h-10 w-1/2 rounded-lg bg-gray-200 dark:bg-gray-700 opacity-50"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Floating Card Left -->
                <div class="absolute left-0 top-12 z-10 transition-all duration-1000 delay-500 ease-out transform" :class="loaded ? 'translate-x-0 opacity-100 rotate-[-5deg]' : '-translate-x-24 opacity-0 rotate-0'">
                    <div class="w-64 h-48 rounded-2xl glass p-5 animate-float-slow" style="background-color: var(--color-brand-100); box-shadow: var(--shadow-glow-brand);">
                        <div class="text-4xl mb-2">🎯</div>
                        <div class="font-bold text-lg" style="color: var(--color-brand-900);">Profil Risiko</div>
                        <div class="text-sm mt-1" style="color: var(--color-brand-700);">Ketahui seberapa besar toleransi risiko kamu.</div>
                    </div>
                </div>

                <!-- Floating Card Right -->
                <div class="absolute right-0 bottom-12 z-30 transition-all duration-1000 delay-700 ease-out transform" :class="loaded ? 'translate-x-0 opacity-100 rotate-[5deg]' : 'translate-x-24 opacity-0 rotate-0'">
                    <div class="w-64 h-48 rounded-2xl glass p-5 animate-float-fast" style="background-color: var(--color-growth-100); box-shadow: var(--shadow-glow-positive);">
                        <div class="text-4xl mb-2">📈</div>
                        <div class="font-bold text-lg text-green-900">Virtual Portfolio</div>
                        <div class="text-sm mt-1 text-green-800">Simulasi investasi dengan data pergerakan pasar riil.</div>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>
