<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — @yield('title') | CuanCerdas</title>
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
    <div class="max-w-md w-full glass-card p-8 rounded-3xl text-center space-y-5">
        <div class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-primary-100 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300 font-display font-extrabold text-sm tabular-nums">
            Error @yield('code')
        </div>
        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
            @yield('title')
        </h1>
        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
            @yield('message')
        </p>
        <div class="pt-2 flex flex-wrap justify-center gap-3">
            <a href="{{ url('/') }}" class="px-6 py-3 rounded-xl font-bold text-sm text-white bg-primary-600 hover:bg-primary-500 shadow-md transition-colors">
                Kembali ke Beranda
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-xl font-bold text-sm text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-white/10 hover:bg-slate-200 dark:hover:bg-white/20 transition-colors">
                    Dashboard
                </a>
            @endauth
        </div>
    </div>
</body>
</html>
