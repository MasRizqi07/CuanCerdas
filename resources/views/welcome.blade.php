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
<body class="bg-slate-50 text-slate-900 dark:bg-dark-bg dark:text-slate-100 font-sans antialiased selection:bg-primary-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)">

    <!-- Background Ornaments -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-primary-500/10 dark:bg-primary-500/5 blur-[120px]"></div>
        <div class="absolute top-[40%] -right-[10%] w-[40%] h-[40%] rounded-full bg-accent-500/10 dark:bg-accent-500/5 blur-[100px]"></div>
    </div>

    <!-- Navigation -->
    <header class="fixed top-0 w-full z-50 transition-opacity duration-1000" id="navbar" :class="loaded ? 'opacity-100' : 'opacity-0'" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 10)">
        <div :class="scrolled ? 'py-2 shadow-md mt-2' : 'py-3 mt-4'" class="glass mx-4 mb-2 rounded-2xl px-6 transition-all duration-300 border border-slate-200/50 dark:border-white/5">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-2 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white shadow-glow-primary group-hover:scale-105 transition-transform">
                        <span class="material-symbols-rounded">lightbulb</span>
                    </div>
                    <span class="font-display font-bold text-xl tracking-tight text-slate-900 dark:text-white">Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span></span>
                </a>

                <!-- Actions -->
                <div class="flex items-center gap-4">
                    <x-theme-toggle />
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="hidden md:block text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                Dashboard
                            </a>
                            <a href="{{ url('/dashboard') }}" class="bg-primary-600 hover:bg-primary-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all shadow-md hover:shadow-glow-primary transform hover:-translate-y-0.5">
                                Ke Dashboard →
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="hidden md:block text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-primary-600 hover:bg-primary-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all shadow-md hover:shadow-glow-primary transform hover:-translate-y-0.5">
                                    Daftar Gratis
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 flex-grow max-w-7xl mx-auto w-full transition-all duration-1000 transform ease-out px-4 md:px-8" :class="loaded ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'">
        
        <!-- Hero Section -->
        <section class="relative min-h-[85vh] flex items-center justify-center pt-32 pb-20">
            <div class="relative z-10 text-center flex flex-col items-center animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass mb-8 text-sm font-semibold text-primary-600 dark:text-primary-400 border border-primary-200 dark:border-primary-900/50">
                    <span class="w-2 h-2 rounded-full bg-primary-500 animate-pulse shadow-glow-primary"></span>
                    Platform Simulasi Investasi #1 Gen-Z
                </div>
                
                <h1 class="font-display text-5xl md:text-7xl font-extrabold tracking-tight mb-6 leading-tight">
                    Investasi Cerdas, <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-accent-500">Gaya Gen Z</span>
                </h1>
                
                <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Bangun kekayaan masa depanmu dengan panduan pintar dari CuanCerdas. Mulai dari simulasi tanpa risiko hingga robo-advisor personal, kami siap menemanimu.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto justify-center">
                    <a href="{{ route('register') }}" class="px-8 py-4 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-lg hover:shadow-glow-primary transform hover:-translate-y-1">
                        Mulai Gratis Sekarang
                    </a>
                    <a href="#features" class="px-8 py-4 rounded-xl font-bold text-primary-600 dark:text-primary-400 glass transition-all hover:bg-white/50 dark:hover:bg-dark-surface/50 border border-primary-200 dark:border-primary-900/50">
                        Pelajari Fitur
                    </a>
                </div>

                <!-- Trust Badges -->
                <div class="mt-16 flex flex-wrap justify-center gap-8 opacity-70">
                    <div class="flex items-center gap-2 font-medium text-sm text-slate-600 dark:text-slate-400">
                        <span class="material-symbols-rounded text-accent-500">verified_user</span>
                        Terdaftar OJK
                    </div>
                    <div class="flex items-center gap-2 font-medium text-sm text-slate-600 dark:text-slate-400">
                        <span class="material-symbols-rounded text-accent-500">shield</span>
                        Keamanan Bank-Grade
                    </div>
                    <div class="flex items-center gap-2 font-medium text-sm text-slate-600 dark:text-slate-400">
                        <span class="material-symbols-rounded text-primary-500">groups</span>
                        100k+ Pengguna
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Bento Grid -->
        <section class="mb-24" id="features">
            <div class="text-center mb-16">
                <h2 class="font-display text-3xl md:text-5xl font-bold mb-4">Fitur Andalan Kami</h2>
                <p class="text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">Semua yang kamu butuhkan untuk mulai berinvestasi dengan percaya diri, dirancang khusus untuk pemula.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-fr">
                <!-- Feature 1: Risk Profiling -->
                <div class="md:col-span-2 glass-card rounded-3xl p-8 flex flex-col justify-between group hover:-translate-y-1 transition-transform duration-300">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-primary-100 dark:bg-primary-900/50 flex items-center justify-center mb-6 text-primary-600 dark:text-primary-400 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-rounded text-3xl">psychology</span>
                        </div>
                        <h3 class="font-display text-2xl font-bold mb-3">Risk Profiling Cerdas</h3>
                        <p class="text-slate-600 dark:text-slate-400 max-w-md">Kuis interaktif untuk mengetahui seberapa besar toleransi risikomu. Kami akan menyesuaikan rekomendasi portofolio yang pas buat kamu, bukan buat orang lain.</p>
                    </div>
                    <div class="mt-8">
                        <a href="{{ route('register') }}" class="text-primary-600 dark:text-primary-400 font-semibold flex items-center gap-1 group/link hover:text-primary-700 transition-colors">
                            Coba Profiling Sekarang 
                            <span class="material-symbols-rounded text-sm group-hover/link:translate-x-1 transition-transform">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <!-- Feature 2: Robo-Advisor -->
                <div class="md:col-span-1 rounded-3xl p-8 flex flex-col justify-between bg-gradient-to-br from-primary-600 to-primary-900 text-white relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300 shadow-xl shadow-primary-500/20">
                    <!-- Abstract shape -->
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center mb-6 text-white group-hover:scale-110 transition-transform">
                            <span class="material-symbols-rounded text-3xl">smart_toy</span>
                        </div>
                        <h3 class="font-display text-2xl font-bold mb-3">Robo-Advisor</h3>
                        <p class="text-primary-50 text-sm leading-relaxed">Teknologi pintar yang memantau dan merekomendasikan portofolio investasi kamu secara otomatis, 24/7.</p>
                    </div>
                </div>

                <!-- Feature 3: Virtual Portfolio -->
                <div class="md:col-span-3 glass-card rounded-3xl p-8 grid grid-cols-1 md:grid-cols-2 gap-12 items-center group hover:-translate-y-1 transition-transform duration-300">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center mb-6 text-accent-600 dark:text-accent-400 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-rounded text-3xl">sim_card</span>
                        </div>
                        <h3 class="font-display text-2xl font-bold mb-3">Simulasi Tanpa Risiko</h3>
                        <p class="text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">Belajar investasi langsung dengan uang virtual. Rasakan sensasi pasar yang sesungguhnya tanpa takut kehilangan uang sungguhan. Sempurna untuk latihan sebelum terjun ke pasar nyata.</p>
                        <ul class="space-y-3 font-medium text-slate-700 dark:text-slate-300">
                            <li class="flex items-center gap-3">
                                <span class="material-symbols-rounded text-accent-500">check_circle</span> 
                                Real-time market data
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="material-symbols-rounded text-accent-500">check_circle</span> 
                                100M IDR Saldo Virtual awal
                            </li>
                        </ul>
                    </div>
                    <div class="bg-slate-50 dark:bg-dark-bg rounded-2xl p-6 shadow-inner border border-slate-200 dark:border-dark-border flex flex-col gap-4">
                        <!-- Mock UI Element -->
                        <div class="flex justify-between items-center pb-4 border-b border-slate-200 dark:border-dark-border">
                            <div>
                                <p class="font-bold text-slate-500 text-xs tracking-wider">TOTAL VIRTUAL ASSETS</p>
                                <p class="font-display text-3xl font-bold mt-1 text-slate-900 dark:text-white">Rp 105.240.000</p>
                            </div>
                            <div class="bg-accent-50 dark:bg-accent-900/30 text-accent-600 dark:text-accent-400 px-3 py-1.5 rounded-lg font-bold flex items-center gap-1 text-sm border border-accent-200 dark:border-accent-800">
                                <span class="material-symbols-rounded text-[18px]">trending_up</span>
                                +5.24%
                            </div>
                        </div>
                        <!-- Mock Chart Bar -->
                        <div class="h-28 w-full flex items-end gap-2 mt-2">
                            <div class="bg-primary-200 dark:bg-primary-900/50 w-1/6 rounded-t-md hover:bg-primary-300 transition-colors cursor-pointer" style="height: 40%"></div>
                            <div class="bg-primary-300 dark:bg-primary-800/50 w-1/6 rounded-t-md hover:bg-primary-400 transition-colors cursor-pointer" style="height: 30%"></div>
                            <div class="bg-primary-400 dark:bg-primary-700 w-1/6 rounded-t-md hover:bg-primary-500 transition-colors cursor-pointer" style="height: 60%"></div>
                            <div class="bg-primary-500 dark:bg-primary-600 w-1/6 rounded-t-md hover:bg-primary-600 transition-colors cursor-pointer" style="height: 50%"></div>
                            <div class="bg-primary-600 dark:bg-primary-500 w-1/6 rounded-t-md hover:bg-primary-700 transition-colors cursor-pointer" style="height: 85%"></div>
                            <div class="bg-accent-500 w-1/6 rounded-t-md shadow-glow-accent relative group cursor-pointer hover:bg-accent-400 transition-colors" style="height: 100%">
                                <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                                    Target Hit!
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 bg-white dark:bg-dark-surface border-t border-slate-200 dark:border-dark-border pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <a href="#" class="flex items-center gap-2 mb-4 group">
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
                        <li><a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Modul Edukasi</a></li>
                        <li><a href="#" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Kuis Profil Risiko</a></li>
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
</body>
</html>
