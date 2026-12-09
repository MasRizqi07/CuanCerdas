<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="CuanCerdas: robo-advisor simulasi portofolio dan edukasi finansial berbasis data historis pasar Indonesia untuk Gen Z.">
    <meta property="og:title" content="CuanCerdas | Simulasi Portofolio & Edukasi Investasi Gen Z">
    <meta property="og:description" content="Kenali profil risiko, lihat alokasi aset ala robo-advisor, dan latih strategi investasi dengan uang virtual berbasis data historis.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%234f46e5'/%3E%3Cpath d='M32 14a12 12 0 0 0-7 21.7V40a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3v-4.3A12 12 0 0 0 32 14Zm-4 33a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2v-1h-8v1Z' fill='%23fff'/%3E%3C/svg%3E">

    <title>{{ config('app.name', 'CuanCerdas') }} | Robo-Advisor Simulasi &amp; Edukasi Finansial Gen Z</title>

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

    <header class="sticky top-0 w-full z-40 glass border-b border-slate-200 dark:border-white/10" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="/" class="flex items-center gap-2.5 shrink-0">
                <span class="w-9 h-9 rounded-lg bg-primary-600 flex items-center justify-center text-white">
                    <span class="material-symbols-rounded text-xl" aria-hidden="true">lightbulb</span>
                </span>
                <span class="font-display font-extrabold text-lg sm:text-xl tracking-tight text-slate-900 dark:text-white">
                    Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span>
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-700 dark:text-slate-300" aria-label="Navigasi Utama">
                <a href="#how-it-works" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Cara Kerja</a>
                <a href="#features" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Fitur</a>
                <a href="{{ route('help') }}" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Pusat Bantuan</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                <x-theme-toggle />
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center min-h-[44px] bg-primary-600 hover:bg-primary-700 text-white px-4 sm:px-5 py-2 rounded-lg text-xs sm:text-sm font-bold transition-colors whitespace-nowrap">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center min-h-[44px] px-3 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:text-primary-700 dark:hover:text-primary-300 transition-colors">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[44px] bg-primary-600 hover:bg-primary-700 text-white px-4 sm:px-5 py-2 rounded-lg text-xs sm:text-sm font-bold transition-colors whitespace-nowrap">
                                Buat Akun
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="relative z-10 flex-grow focus:outline-none">

        {{-- Asymmetric Hero: value proposition left, bold color-block portfolio preview right --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-16 sm:pt-16 sm:pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7">
                    <p class="text-xs font-bold uppercase tracking-wider text-primary-700 dark:text-primary-300 mb-4">
                        Simulasi Investasi &amp; Literasi Finansial
                    </p>

                    <h1 class="font-display heading-hero font-extrabold text-slate-900 dark:text-white mb-5">
                        Latih strategi investasi sebelum pakai uang sungguhan.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 mb-8 max-w-xl leading-relaxed">
                        Kenali toleransi risikomu lewat kuis 6 pertanyaan, pahami pembagian aset ala robo-advisor, dan uji portofolio virtual menggunakan data historis pasar Indonesia.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center min-h-[48px] px-7 py-3 rounded-lg font-bold text-sm sm:text-base text-white bg-primary-600 hover:bg-primary-700 transition-colors">
                                Lanjut ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[48px] px-7 py-3 rounded-lg font-bold text-sm sm:text-base text-white bg-primary-600 hover:bg-primary-700 transition-colors">
                                Cek Profil Risiko Gratis
                            </a>
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="sm:hidden inline-flex items-center justify-center min-h-[48px] px-7 py-3 rounded-lg font-bold text-sm text-slate-800 dark:text-slate-100 bg-white dark:bg-dark-surface border border-slate-300 dark:border-white/15">
                                    Masuk ke Akun
                                </a>
                            @endif
                        @endauth
                        <a href="#how-it-works" class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 rounded-lg font-bold text-sm sm:text-base text-primary-700 dark:text-primary-300 bg-white dark:bg-dark-surface border-2 border-primary-600 dark:border-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-colors">
                            Lihat Alur Simulasi
                        </a>
                    </div>

                    <dl class="mt-10 pt-8 border-t border-slate-200 dark:border-white/10 grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-rounded text-accent-700 dark:text-accent-400 text-[20px] mt-0.5 shrink-0" aria-hidden="true">shield</span>
                            <div>
                                <dt class="text-sm font-bold text-slate-900 dark:text-white">Uang Virtual</dt>
                                <dd class="text-xs text-slate-600 dark:text-slate-400">Bebas risiko kehilangan dana riil</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-rounded text-primary-700 dark:text-primary-400 text-[20px] mt-0.5 shrink-0" aria-hidden="true">analytics</span>
                            <div>
                                <dt class="text-sm font-bold text-slate-900 dark:text-white">Data Historis NAV</dt>
                                <dd class="text-xs text-slate-600 dark:text-slate-400">BI Rate, Obligasi, dan IHSG</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-rounded text-primary-700 dark:text-primary-400 text-[20px] mt-0.5 shrink-0" aria-hidden="true">school</span>
                            <div>
                                <dt class="text-sm font-bold text-slate-900 dark:text-white">6 Modul Akademi</dt>
                                <dd class="text-xs text-slate-600 dark:text-slate-400">Lengkap dengan kuis dan badge</dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-slate-900 dark:bg-dark-surface text-white rounded-2xl p-6 sm:p-7 border border-slate-800 dark:border-white/15">
                        <div class="flex items-center justify-between gap-2 pb-4 border-b border-white/10">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-300">
                                Contoh Ilustrasi Portofolio
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-primary-600 text-white">
                                Profil Moderat
                            </span>
                        </div>

                        <div class="mt-5 flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <p class="text-xs text-slate-300 font-medium">Estimasi Saldo Virtual</p>
                                <p class="font-display text-3xl sm:text-4xl font-extrabold tabular-nums mt-1 text-white">
                                    Rp 10.524.000
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-accent-400/15 text-accent-300 border border-accent-400/30 font-bold text-sm tabular-nums">
                                <span class="material-symbols-rounded text-[17px]" aria-hidden="true">trending_up</span>
                                +5,24%
                            </span>
                        </div>

                        <div class="mt-6 space-y-3.5">
                            <div>
                                <div class="flex justify-between text-xs font-semibold mb-1.5">
                                    <span class="text-slate-200">Pasar Uang</span>
                                    <span class="tabular-nums text-slate-300">30%</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-white/10 overflow-hidden">
                                    <div class="h-full bg-primary-400 rounded-full" style="width: 30%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-semibold mb-1.5">
                                    <span class="text-slate-200">Obligasi (Pendapatan Tetap)</span>
                                    <span class="tabular-nums text-slate-300">40%</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-white/10 overflow-hidden">
                                    <div class="h-full bg-accent-400 rounded-full" style="width: 40%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-semibold mb-1.5">
                                    <span class="text-slate-200">Saham &amp; Campuran</span>
                                    <span class="tabular-nums text-slate-300">30%</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-white/10 overflow-hidden">
                                    <div class="h-full bg-amber-400 rounded-full" style="width: 30%;"></div>
                                </div>
                            </div>
                        </div>

                        <p class="mt-6 pt-4 border-t border-white/10 text-[11px] text-slate-300 leading-relaxed">
                            Angka di atas adalah ilustrasi tampilan simulasi untuk profil Moderat, bukan janji atau proyeksi imbal hasil nyata.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Editorial Numbered Flow Strip --}}
        <section class="bg-white dark:bg-dark-surface border-y border-slate-200 dark:border-white/10 py-14 sm:py-16" id="how-it-works">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-primary-700 dark:text-primary-300 mb-2">Alur Penggunaan</p>
                        <h2 class="font-display heading-page font-extrabold text-slate-900 dark:text-white">
                            Pahami risikonya dulu, baru praktikkan alokasinya.
                        </h2>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 max-w-md">
                        Setiap akun melewati tiga tahapan berurutan agar simulasi selalu sesuai profil risiko pribadi.
                    </p>
                </div>

                <ol class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-slate-200 dark:divide-white/10 border-t border-slate-200 dark:border-white/10">
                    <li class="pt-6 pb-6 md:pt-8 md:pb-2 md:pr-8">
                        <span class="font-display text-3xl font-extrabold tabular-nums text-primary-600 dark:text-primary-400 block mb-3">01</span>
                        <h3 class="font-display text-lg font-bold text-slate-900 dark:text-white mb-2">Isi Kuis Profil Risiko</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Jawab 6 pertanyaan tentang tujuan keuangan, horizon waktu, dan kesiapan menghadapi fluktuasi untuk menentukan profil Konservatif, Moderat, atau Agresif.
                        </p>
                    </li>
                    <li class="pt-6 pb-6 md:pt-8 md:pb-2 md:px-8">
                        <span class="font-display text-3xl font-extrabold tabular-nums text-primary-600 dark:text-primary-400 block mb-3">02</span>
                        <h3 class="font-display text-lg font-bold text-slate-900 dark:text-white mb-2">Tinjau Split Robo-Advisor</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Pelajari alasan persentase Pasar Uang, Obligasi, dan Saham yang direkomendasikan sebelum memilih saldo awal virtual.
                        </p>
                    </li>
                    <li class="pt-6 pb-2 md:pt-8 md:pl-8">
                        <span class="font-display text-3xl font-extrabold tabular-nums text-primary-600 dark:text-primary-400 block mb-3">03</span>
                        <h3 class="font-display text-lg font-bold text-slate-900 dark:text-white mb-2">Simulasikan &amp; Uji Pemahaman</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Pantau grafik pertumbuhan NAV historis, catat top-up rutin (DCA) atau penarikan virtual, dan selesaikan 6 modul di Akademi Cuan.
                        </p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- Alternating Feature Deep-Dives --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 space-y-16 sm:space-y-24" id="features">

            {{-- Block A: Risk Profiling & Robo-Advisor --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-5 bg-primary-700 text-white rounded-2xl p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-11 h-11 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                            <span class="material-symbols-rounded text-2xl" aria-hidden="true">smart_toy</span>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-primary-100">3 Profil Tersedia</p>
                            <h3 class="font-display text-xl font-bold">Preset Alokasi Robo-Advisor</h3>
                        </div>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between p-3.5 rounded-lg bg-white/10">
                            <span class="font-bold">Konservatif</span>
                            <span class="tabular-nums text-primary-100 font-semibold">60% PU · 30% Obl · 10% Shm</span>
                        </div>
                        <div class="flex items-center justify-between p-3.5 rounded-lg bg-white/15 border border-white/25">
                            <span class="font-bold">Moderat</span>
                            <span class="tabular-nums text-white font-semibold">30% PU · 40% Obl · 30% Shm</span>
                        </div>
                        <div class="flex items-center justify-between p-3.5 rounded-lg bg-white/10">
                            <span class="font-bold">Agresif</span>
                            <span class="tabular-nums text-primary-100 font-semibold">10% PU · 20% Obl · 70% Shm</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <p class="text-xs font-bold uppercase tracking-wider text-primary-700 dark:text-primary-300 mb-2">
                        Pemetaan Risiko
                    </p>
                    <h2 class="font-display heading-page font-extrabold text-slate-900 dark:text-white mb-4">
                        Alokasi aset dihitung dari jawabanmu, bukan tebakan acak.
                    </h2>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed mb-6 max-w-2xl">
                        Setiap jawaban pada kuis profil risiko diberi bobot skor transparan (6 sampai 24) yang langsung memetakan komposisi Pasar Uang, Obligasi, serta Saham dan Campuran. Kamu bisa mengulang kuis kapan saja jika tujuan keuangan berubah.
                    </p>
                    <a href="{{ auth()->check() ? route('quiz.risk-profile') : route('register') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg font-bold text-sm text-white bg-primary-600 hover:bg-primary-700 transition-colors">
                        Mulai Kuis Profil Risiko
                    </a>
                </div>
            </div>

            {{-- Block B: Cashflow Ledger & Education Academy --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-6 order-2 lg:order-1">
                    <p class="text-xs font-bold uppercase tracking-wider text-accent-700 dark:text-accent-400 mb-2">
                        Simulasi &amp; Akademi
                    </p>
                    <h2 class="font-display heading-page font-extrabold text-slate-900 dark:text-white mb-4">
                        Uji disiplin top-up bulanan sambil tuntaskan 6 modul dasar.
                    </h2>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed mb-6">
                        Catat simulasi setoran (Dollar Cost Averaging) maupun penarikan dana virtual di ledger arus kas, unduh riwayat transaksi ke format CSV, lalu kumpulkan 6 badge pencapaian dan streak belajar harian.
                    </p>
                    <ul class="space-y-3 text-sm font-medium text-slate-700 dark:text-slate-300">
                        <li class="flex items-start gap-2.5">
                            <span class="material-symbols-rounded text-accent-700 dark:text-accent-400 text-[20px] shrink-0" aria-hidden="true">check_circle</span>
                            <span>Replay valuasi portofolio harian dengan rentang 7 hari, 30 hari, hingga seluruh periode.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="material-symbols-rounded text-accent-700 dark:text-accent-400 text-[20px] shrink-0" aria-hidden="true">check_circle</span>
                            <span>Ekspor riwayat valuasi dan catatan arus kas virtual ke file CSV siap olah.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="material-symbols-rounded text-accent-700 dark:text-accent-400 text-[20px] shrink-0" aria-hidden="true">check_circle</span>
                            <span>6 modul literasi (Reksadana, Diversifikasi, Risiko vs Return, Dana Darurat, DCA, dan Anti Investasi Bodong).</span>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-6 order-1 lg:order-2 surface-card rounded-2xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-200 dark:border-white/10 flex items-center justify-between">
                        <span class="font-display font-bold text-sm text-slate-900 dark:text-white">Contoh Ledger Arus Kas Virtual</span>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Simulasi</span>
                    </div>
                    <div class="divide-y divide-slate-200 dark:divide-white/10 text-sm">
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">Modal Awal Simulasi</p>
                                <p class="text-xs text-slate-600 dark:text-slate-400">Setoran awal virtual</p>
                            </div>
                            <span class="font-display font-bold tabular-nums text-accent-700 dark:text-accent-400">+Rp 10.000.000</span>
                        </div>
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">Top Up Virtual (DCA)</p>
                                <p class="text-xs text-slate-600 dark:text-slate-400">Latihan rutin bulanan</p>
                            </div>
                            <span class="font-display font-bold tabular-nums text-accent-700 dark:text-accent-400">+Rp 500.000</span>
                        </div>
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">Penarikan Virtual</p>
                                <p class="text-xs text-slate-600 dark:text-slate-400">Uji likuiditas portofolio</p>
                            </div>
                            <span class="font-display font-bold tabular-nums text-risk-600 dark:text-risk-400">-Rp 250.000</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Help Callout --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 sm:pb-20">
            <div class="surface-card rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <h2 class="font-display text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mb-1.5">
                        Ingin tahu sumber data NAV historis dan aturan simulasi?
                    </h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 max-w-2xl">
                        Baca penjelasan lengkap mengenai perhitungan portofolio virtual, streak harian, dan batas simulasi di Pusat Bantuan.
                    </p>
                </div>
                <a href="{{ route('help') }}" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-lg font-bold text-sm text-white bg-primary-600 hover:bg-primary-700 transition-colors shrink-0">
                    <span class="material-symbols-rounded text-[18px]" aria-hidden="true">help</span>
                    Buka Pusat Bantuan
                </a>
            </div>
        </section>
    </main>

    <footer class="relative z-10 bg-white dark:bg-dark-surface border-t border-slate-200 dark:border-white/10 pt-10 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8">
                <div class="md:col-span-6">
                    <a href="/" class="inline-flex items-center gap-2.5 mb-3">
                        <span class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center text-white">
                            <span class="material-symbols-rounded text-base" aria-hidden="true">lightbulb</span>
                        </span>
                        <span class="font-display font-bold text-lg tracking-tight text-slate-900 dark:text-white">
                            Cuan<span class="text-primary-600 dark:text-primary-400">Cerdas</span>
                        </span>
                    </a>
                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed max-w-md">
                        Platform edukasi dan simulasi portofolio virtual berbasis data historis untuk Gen Z Indonesia. Seluruh dana bersifat simulasi tanpa transaksi uang nyata.
                    </p>
                </div>
                <div class="md:col-span-3">
                    <h4 class="font-display font-bold text-slate-900 dark:text-white mb-3 text-sm">Produk</h4>
                    <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                        <li><a href="#how-it-works" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Cara Kerja</a></li>
                        <li><a href="#features" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Fitur Utama</a></li>
                        <li><a href="{{ route('help') }}" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Pusat Bantuan (FAQ)</a></li>
                        <li><a href="{{ auth()->check() ? route('leaderboard') : route('register') }}" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Papan Peringkat</a></li>
                    </ul>
                </div>
                <div class="md:col-span-3">
                    <h4 class="font-display font-bold text-slate-900 dark:text-white mb-3 text-sm">Akun &amp; Legal</h4>
                    <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Dashboard Saya</a></li>
                        @else
                            <li><a href="{{ route('register') }}" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Buat Akun</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Masuk</a></li>
                        @endauth
                        <li><a href="{{ route('terms') }}" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Syarat &amp; Ketentuan</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-primary-700 dark:hover:text-primary-300 transition-colors">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-200 dark:border-white/10 pt-5">
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    &copy; {{ date('Y') }} CuanCerdas. Proyek showcase edukasi dan simulasi finansial, bukan produk investasi berlisensi.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
