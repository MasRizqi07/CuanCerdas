<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="CuanCerdas — Robo-advisor simulasi portofolio & edukasi finansial berbasis data historis pasar Indonesia untuk Gen Z.">
    <meta property="og:title" content="CuanCerdas — Investasi Cerdas, Gaya Gen Z">
    <meta property="og:description" content="Kenali profil risiko, dapatkan rekomendasi alokasi aset, dan latih simulasi portofolio bebas risiko dengan uang virtual.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%234f46e5'/%3E%3Cpath d='M32 14a12 12 0 0 0-7 21.7V40a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3v-4.3A12 12 0 0 0 32 14Zm-4 33a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2v-1h-8v1Z' fill='%23fff'/%3E%3C/svg%3E">

    <title>{{ config('app.name', 'CuanCerdas') }} — Robo-Advisor Simulasi &amp; Edukasi Finansial Gen Z</title>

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

    <!-- Navigation -->
    <header class="fixed top-0 w-full z-50 transition-all duration-300" id="navbar" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 10)">
        <div :class="scrolled ? 'py-2 shadow-md mt-2' : 'py-3 mt-3 sm:mt-4'" class="glass mx-2 sm:mx-4 mb-2 rounded-2xl px-4 sm:px-6 transition-all duration-300 border border-slate-200/50 dark:border-white/10">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-2">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-2 group shrink-0">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white shadow-glow-primary group-hover:scale-105 transition-transform">
                        <span class="material-symbols-rounded text-xl sm:text-2xl">lightbulb</span>
                    </div>
                    <span class="font-display font-extrabold text-lg sm:text-xl tracking-tight text-slate-900 dark:text-white">Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span></span>
                </a>

                <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600 dark:text-slate-300">
                    <a href="#features" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Fitur</a>
                    <a href="#how-it-works" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Cara Kerja</a>
                    <a href="{{ route('help') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Pusat Bantuan</a>
                </nav>

                <!-- Actions -->
                <div class="flex items-center gap-2 sm:gap-4">
                    <x-theme-toggle />
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}" class="bg-primary-600 hover:bg-primary-500 text-white px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all shadow-md hover:shadow-glow-primary whitespace-nowrap">
                                Ke Dashboard →
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="hidden sm:block text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-primary-600 hover:bg-primary-500 text-white px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all shadow-md hover:shadow-glow-primary whitespace-nowrap">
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
    <main class="relative z-10 flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 md:px-8">

        <!-- Hero Section -->
        <section class="relative min-h-[78vh] flex items-center justify-center pt-28 sm:pt-32 pb-16 sm:pb-20">
            <div class="relative z-10 text-center flex flex-col items-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass mb-6 sm:mb-8 text-xs sm:text-sm font-semibold text-primary-600 dark:text-primary-400 border border-primary-200 dark:border-primary-900/50">
                    <span class="w-2 h-2 rounded-full bg-primary-500 animate-pulse shadow-glow-primary"></span>
                    Simulasi Investasi &amp; Literasi Finansial Gen-Z
                </div>

                <h1 class="font-display text-4xl xs:text-5xl md:text-7xl font-extrabold tracking-tight mb-6 leading-tight text-slate-900 dark:text-white">
                    Investasi Cerdas, <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-accent-500">Gaya Gen Z</span>
                </h1>

                <p class="text-base sm:text-lg md:text-xl text-slate-600 dark:text-slate-400 mb-8 sm:mb-10 max-w-2xl mx-auto leading-relaxed">
                    Kenali profil risikomu, pahami alokasi aset ala robo-advisor, dan latih keputusan investasimu dengan uang virtual berbasis data historis pasar Indonesia.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto justify-center">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-8 py-4 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-lg hover:shadow-glow-primary transform hover:-translate-y-0.5">
                            Lanjut ke Dashboard →
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-8 py-4 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-lg hover:shadow-glow-primary transform hover:-translate-y-0.5">
                            Mulai Gratis Sekarang
                        </a>
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="sm:hidden px-8 py-4 rounded-xl font-bold text-slate-700 dark:text-slate-200 glass border border-slate-200 dark:border-white/10">
                                Sudah Punya Akun? Masuk
                            </a>
                        @endif
                    @endauth
                    <a href="#how-it-works" class="px-8 py-4 rounded-xl font-bold text-primary-600 dark:text-primary-400 glass transition-all hover:bg-white/60 dark:hover:bg-dark-surface/60 border border-primary-200 dark:border-primary-900/50">
                        Lihat Cara Kerja
                    </a>
                </div>

                <!-- Highlight Badges -->
                <div class="mt-12 sm:mt-16 flex flex-wrap justify-center gap-6 sm:gap-8 opacity-90">
                    <div class="flex items-center gap-2 font-semibold text-sm text-slate-600 dark:text-slate-400">
                        <span class="material-symbols-rounded text-accent-500">shield</span>
                        100% Uang Virtual Bebas Risiko
                    </div>
                    <div class="flex items-center gap-2 font-semibold text-sm text-slate-600 dark:text-slate-400">
                        <span class="material-symbols-rounded text-accent-500">analytics</span>
                        Data Historis BI Rate &amp; IDX
                    </div>
                    <div class="flex items-center gap-2 font-semibold text-sm text-slate-600 dark:text-slate-400">
                        <span class="material-symbols-rounded text-primary-500">military_tech</span>
                        6 Modul Akademi + Badge
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works (3 Steps) -->
        <section class="mb-20 sm:mb-24" id="how-it-works">
            <div class="text-center mb-12">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-primary-100 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300 mb-3">Alur Simulasi</span>
                <h2 class="font-display text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white mb-3">3 Langkah Mulai Belajar Investasi</h2>
                <p class="text-slate-600 dark:text-slate-400 max-w-xl mx-auto text-sm sm:text-base">Dirancang khusus supaya pemula paham dulu risikonya sebelum mempraktikkan alokasi aset.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="glass-card rounded-3xl p-6 sm:p-8 relative">
                    <div class="w-10 h-10 rounded-xl bg-primary-600 text-white font-display font-extrabold flex items-center justify-center mb-5 tabular-nums shadow-glow-primary">1</div>
                    <h3 class="font-display text-xl font-bold text-slate-900 dark:text-white mb-2">Jawab Kuis Profil Risiko</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">6 pertanyaan singkat memetakan gaya investasimu ke tipe Konservatif, Moderat, atau Agresif.</p>
                </div>
                <div class="glass-card rounded-3xl p-6 sm:p-8 relative">
                    <div class="w-10 h-10 rounded-xl bg-accent-600 text-white font-display font-extrabold flex items-center justify-center mb-5 tabular-nums shadow-glow-accent">2</div>
                    <h3 class="font-display text-xl font-bold text-slate-900 dark:text-white mb-2">Dapatkan Split Robo-Advisor</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">Lihat komposisi ideal Pasar Uang, Obligasi, dan Saham lengkap dengan grafik alokasi visual.</p>
                </div>
                <div class="glass-card rounded-3xl p-6 sm:p-8 relative">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white font-display font-extrabold flex items-center justify-center mb-5 tabular-nums">3</div>
                    <h3 class="font-display text-xl font-bold text-slate-900 dark:text-white mb-2">Simulasi, Top-Up &amp; Kumpulkan Badge</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">Pantau pergerakan nilai portofolio virtualmu, simulasikan arus kas, dan selesaikan akademi.</p>
                </div>
            </div>
        </section>

        <!-- Features Bento Grid -->
        <section class="mb-20 sm:mb-24" id="features">
            <div class="text-center mb-12 sm:mb-16">
                <h2 class="font-display text-3xl md:text-5xl font-bold mb-4 text-slate-900 dark:text-white">Fitur Andalan Kami</h2>
                <p class="text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">Semua yang kamu butuhkan untuk belajar diversifikasi dan membangun kebiasaan investasi dengan percaya diri.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-fr">
                <!-- Feature 1: Risk Profiling -->
                <div class="md:col-span-2 glass-card rounded-3xl p-6 sm:p-8 flex flex-col justify-between group hover:-translate-y-1 transition-transform duration-300">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-primary-100 dark:bg-primary-900/50 flex items-center justify-center mb-6 text-primary-600 dark:text-primary-400 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-rounded text-3xl">psychology</span>
                        </div>
                        <h3 class="font-display text-2xl font-bold mb-3 text-slate-900 dark:text-white">Risk Profiling Cerdas</h3>
                        <p class="text-slate-600 dark:text-slate-400 max-w-md">Kuis 6 pertanyaan interaktif untuk memetakan toleransi risikomu ke profil Konservatif, Moderat, atau Agresif secara akurat.</p>
                    </div>
                    <div class="mt-8">
                        <a href="{{ auth()->check() ? route('quiz.risk-profile') : route('register') }}" class="text-primary-600 dark:text-primary-400 font-semibold inline-flex items-center gap-1 group/link hover:text-primary-700 transition-colors">
                            Coba Profiling Sekarang
                            <span class="material-symbols-rounded text-sm group-hover/link:translate-x-1 transition-transform">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <!-- Feature 2: Robo-Advisor -->
                <div class="md:col-span-1 rounded-3xl p-6 sm:p-8 flex flex-col justify-between bg-gradient-to-br from-primary-600 to-primary-900 text-white relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300 shadow-xl shadow-primary-500/20">
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center mb-6 text-white group-hover:scale-110 transition-transform">
                            <span class="material-symbols-rounded text-3xl">smart_toy</span>
                        </div>
                        <h3 class="font-display text-2xl font-bold mb-3">Robo-Advisor</h3>
                        <p class="text-primary-50 text-sm leading-relaxed">Rekomendasi split aset otomatis antara Pasar Uang, Obligasi, dan Saham &amp; Campuran sesuai profil risikomu.</p>
                    </div>
                </div>

                <!-- Feature 3: Virtual Portfolio -->
                <div class="md:col-span-3 glass-card rounded-3xl p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center group hover:-translate-y-1 transition-transform duration-300">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center mb-6 text-accent-600 dark:text-accent-400 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-rounded text-3xl">sim_card</span>
                        </div>
                        <h3 class="font-display text-2xl font-bold mb-3 text-slate-900 dark:text-white">Simulasi Tanpa Risiko &amp; Arus Kas Virtual</h3>
                        <p class="text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">Latih strategi Dollar Cost Averaging dengan top-up atau penarikan dana virtual serta laporan CSV lengkap dari data historis NAV pasar Indonesia.</p>
                        <ul class="space-y-3 font-medium text-slate-700 dark:text-slate-300">
                            <li class="flex items-center gap-3">
                                <span class="material-symbols-rounded text-accent-500">check_circle</span>
                                Replay data historis BI Rate, Obligasi, &amp; IHSG
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="material-symbols-rounded text-accent-500">check_circle</span>
                                Simulasi top-up &amp; penarikan virtual dengan ledger transaksi
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="material-symbols-rounded text-accent-500">check_circle</span>
                                6 modul akademi interaktif, kuis literasi, badge &amp; papan peringkat
                            </li>
                        </ul>
                    </div>
                    <div class="bg-slate-50 dark:bg-dark-bg rounded-2xl p-6 shadow-inner border border-slate-200 dark:border-white/10 flex flex-col gap-4">
                        <div class="flex flex-wrap justify-between items-center gap-2 pb-4 border-b border-slate-200 dark:border-white/10">
                            <div>
                                <p class="font-bold text-slate-500 dark:text-slate-400 text-xs tracking-wider">CONTOH ASET VIRTUAL</p>
                                <p class="font-display text-2xl sm:text-3xl font-bold tabular-nums mt-1 text-slate-900 dark:text-white">Rp 10.524.000</p>
                            </div>
                            <div class="bg-accent-50 dark:bg-accent-900/30 text-accent-600 dark:text-accent-400 px-3 py-1.5 rounded-lg font-bold tabular-nums flex items-center gap-1 text-sm border border-accent-200 dark:border-accent-800">
                                <span class="material-symbols-rounded text-[18px]">trending_up</span>
                                +5.24%
                            </div>
                        </div>
                        <div class="h-28 w-full flex items-end gap-2 mt-2">
                            <div class="bg-primary-200 dark:bg-primary-900/50 w-1/6 rounded-t-md" style="height: 40%"></div>
                            <div class="bg-primary-300 dark:bg-primary-800/50 w-1/6 rounded-t-md" style="height: 30%"></div>
                            <div class="bg-primary-400 dark:bg-primary-700 w-1/6 rounded-t-md" style="height: 60%"></div>
                            <div class="bg-primary-500 dark:bg-primary-600 w-1/6 rounded-t-md" style="height: 50%"></div>
                            <div class="bg-primary-600 dark:bg-primary-500 w-1/6 rounded-t-md" style="height: 85%"></div>
                            <div class="bg-accent-500 w-1/6 rounded-t-md shadow-glow-accent" style="height: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Help CTA Strip -->
        <section class="mb-20">
            <div class="glass-card rounded-3xl p-6 sm:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white mb-2">Masih Ada Pertanyaan Soal Cara Simulasi?</h2>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400">Cek Pusat Bantuan untuk penjelasan NAV historis, skor profil risiko, hingga cara kerja gamifikasi.</p>
                </div>
                <a href="{{ route('help') }}" class="px-6 py-3.5 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-md hover:shadow-glow-primary shrink-0 inline-flex items-center gap-2">
                    <span class="material-symbols-rounded text-[20px]">help</span>
                    Buka Pusat Bantuan
                </a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 bg-white dark:bg-dark-surface border-t border-slate-200 dark:border-white/10 pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 md:gap-12 mb-10">
                <div class="col-span-1 sm:col-span-2 md:col-span-2">
                    <a href="/" class="inline-flex items-center gap-2 mb-4 group">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-primary-600 flex items-center justify-center text-white shadow-glow-primary group-hover:scale-105 transition-transform">
                            <span class="material-symbols-rounded text-sm">lightbulb</span>
                        </div>
                        <span class="font-display font-bold text-lg tracking-tight text-slate-900 dark:text-white">Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span></span>
                    </a>
                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed max-w-md">
                        Platform edukasi dan simulasi investasi berbasis data historis untuk Gen-Z Indonesia. Belajar cerdas, paham risiko, tanpa uang nyata.
                    </p>
                </div>
                <div>
                    <h4 class="font-display font-bold text-slate-900 dark:text-white mb-4">Jelajahi</h4>
                    <ul class="space-y-2.5 text-sm text-slate-500 dark:text-slate-400">
                        <li><a href="#features" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Fitur Utama</a></li>
                        <li><a href="#how-it-works" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Cara Kerja</a></li>
                        <li><a href="{{ route('help') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Pusat Bantuan (FAQ)</a></li>
                        <li><a href="{{ auth()->check() ? route('leaderboard') : route('register') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Papan Peringkat</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-display font-bold text-slate-900 dark:text-white mb-4">Legal &amp; Akun</h4>
                    <ul class="space-y-2.5 text-sm text-slate-500 dark:text-slate-400">
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Dashboard Saya</a></li>
                        @else
                            <li><a href="{{ route('register') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Daftar Akun Baru</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Masuk</a></li>
                        @endauth
                        <li><a href="{{ route('terms') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Syarat &amp; Ketentuan</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-200 dark:border-white/10 pt-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                    &copy; {{ date('Y') }} CuanCerdas. Proyek showcase edukasi &amp; simulasi finansial — bukan produk investasi berlisensi.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
