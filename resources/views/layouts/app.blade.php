<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="CuanCerdas — Robo-advisor simulasi & edukasi finansial untuk Gen Z Indonesia">

        <title>{{ config('app.name', 'CuanCerdas') }}</title>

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
    <body class="bg-slate-50 text-slate-900 dark:bg-dark-bg dark:text-slate-100 font-sans antialiased selection:bg-primary-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden">
        
        <!-- Background Ornaments -->
        <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-primary-500/10 dark:bg-primary-500/5 blur-[120px]"></div>
            <div class="absolute top-[40%] -right-[10%] w-[40%] h-[40%] rounded-full bg-accent-500/10 dark:bg-accent-500/5 blur-[100px]"></div>
        </div>

        <div class="min-h-screen transition-opacity duration-700 ease-out flex flex-col" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)" :class="loaded ? 'opacity-100' : 'opacity-0'">
            <livewire:layout.navigation />

            <!-- Page Heading (Optional) -->
            @if (isset($header))
                <header class="glass sticky top-0 z-10 shadow-sm mt-32">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Main Content -->
            <main class="relative z-10 flex-grow pt-32 pb-16 px-4 md:px-8 max-w-7xl mx-auto w-full">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="relative z-10 bg-white dark:bg-dark-surface border-t border-slate-200 dark:border-dark-border pt-16 pb-8">
                <div class="max-w-7xl mx-auto px-4 md:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                        <div class="col-span-1 md:col-span-1">
                            <a href="/" class="flex items-center gap-2 mb-4 group">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white shadow-glow-primary group-hover:scale-105 transition-transform">
                                    <span class="material-symbols-rounded text-sm">lightbulb</span>
                                </div>
                                <span class="font-display font-bold text-lg tracking-tight">Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span></span>
                            </a>
                            <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-6">
                                Platform edukasi dan simulasi investasi nomor satu untuk Gen-Z. Belajar cerdas, cuan mantap.
                            </p>
                        </div>
                        <div>
                            <h4 class="font-display font-bold text-slate-900 dark:text-white mb-4">Produk</h4>
                            <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                                <li><a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Simulasi Portofolio</a></li>
                                <li><a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Robo-Advisor</a></li>
                                <li><a href="{{ route('learn') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Modul Edukasi</a></li>
                                <li><a href="{{ route('quiz.risk-profile') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Kuis Profil Risiko</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-display font-bold text-slate-900 dark:text-white mb-4">Perusahaan</h4>
                            <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                                <li><a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Tentang Kami</a></li>
                                <li><a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Karir</a></li>
                                <li><a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Blog</a></li>
                                <li><a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Pusat Bantuan</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-display font-bold text-slate-900 dark:text-white mb-4">Legal</h4>
                            <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                                <li><a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Syarat & Ketentuan</a></li>
                                <li><a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Kebijakan Privasi</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="border-t border-slate-200 dark:border-dark-border pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            &copy; {{ date('Y') }} CuanCerdas. Hak Cipta Dilindungi.<br/>
                            Terdaftar dan diawasi secara simulasi (untuk tujuan edukasi).
                        </p>
                        <div class="flex gap-4 text-slate-400">
                            <a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors"><span class="material-symbols-rounded">share</span></a>
                            <a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors"><span class="material-symbols-rounded">mail</span></a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
