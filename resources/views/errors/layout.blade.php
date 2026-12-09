<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') | @yield('title') | CuanCerdas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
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
<body class="bg-slate-50 text-slate-900 dark:bg-dark-bg dark:text-slate-100 font-sans antialiased min-h-screen flex items-center justify-center px-4">
    <main id="main-content" class="max-w-md w-full surface-card p-8 rounded-2xl text-center space-y-5">
        <div class="inline-flex items-center justify-center px-3.5 py-1 rounded-full bg-primary-100 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300 font-display font-extrabold text-xs tracking-wide uppercase tabular-nums">
            Kode @yield('code')
        </div>
        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
            @yield('title')
        </h1>
        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
            @yield('message')
        </p>
        <div class="pt-2 flex flex-wrap justify-center gap-3">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-lg font-bold text-sm text-white bg-primary-600 hover:bg-primary-700 transition-colors">
                Kembali ke Beranda
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-lg font-bold text-sm text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-white/10 hover:bg-slate-200 dark:hover:bg-white/20 transition-colors">
                    Buka Dashboard
                </a>
            @endauth
        </div>
    </main>
</body>
</html>
