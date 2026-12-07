<div class="py-4 sm:py-8">
    <div class="max-w-6xl mx-auto space-y-6 sm:space-y-8">
        @if (!$hasData)
            {{-- Error state --}}
            <div class="p-8 rounded-3xl text-center glass-card max-w-xl mx-auto">
                <div class="text-5xl mb-4">⚠️</div>
                <p class="text-xl font-bold text-risk-600 dark:text-risk-400">Rekomendasi belum tersedia</p>
                <p class="mt-2 text-base font-medium text-slate-500 dark:text-slate-400">Data alokasi untuk profil lo belum dikonfigurasi. Hubungi tim support.</p>
            </div>
        @else
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8 sm:mb-10">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 font-bold text-xs uppercase tracking-wider mb-3 shadow-inner">
                        <span class="material-symbols-rounded text-[16px]">smart_toy</span>
                        Robo-Advisor: Profil {{ ucfirst($profileType) }}
                    </div>
                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold mb-3 text-slate-900 dark:text-white">Rekomendasi Portofolio 📊</h1>
                    <p class="text-base sm:text-lg text-slate-500 dark:text-slate-400 max-w-2xl leading-relaxed">
                        @if ($profileType === 'konservatif')
                            Lo lebih nyaman dengan stabilitas. Alokasi ini fokus ke instrumen rendah risiko biar tidur lo nyenyak dan uang lo aman dari badai pasar.
                        @elseif ($profileType === 'moderat')
                            Lo cari keseimbangan antara aman dan cuan. Alokasi ini nyebar merata supaya portofolio lo stabil tapi tetap punya ruang buat tumbuh.
                        @else
                            Lo siap hadapi badai demi potensi cuan maksimal! Alokasi ini berat ke saham — fluktuasi besar, tapi return masa depannya bisa nendang.
                        @endif
                    </p>
                </div>

                <div class="flex gap-3 shrink-0">
                    <a href="{{ route('quiz.risk-profile') }}" wire:navigate class="px-5 py-3 rounded-xl font-bold text-sm text-slate-700 dark:text-slate-300 bg-white dark:bg-dark-surface border border-slate-200 dark:border-dark-border hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors shadow-sm inline-flex items-center gap-2">
                        <span class="material-symbols-rounded text-[20px]">refresh</span>
                        Ulangi Kuis
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                <!-- Rekomendasi Alokasi -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="glass-card p-5 sm:p-8 rounded-3xl relative overflow-hidden">
                        <h3 class="font-display font-bold text-xl mb-6 text-slate-900 dark:text-white">Target Alokasi Ideal</h3>

                        <!-- Visual Bar -->
                        <div class="w-full h-8 rounded-xl overflow-hidden flex mb-8 shadow-inner">
                            @foreach ($allocations as $index => $allocation)
                                @php
                                    $bgColors = [
                                        'bg-primary-500',
                                        'bg-accent-500',
                                        'bg-amber-500',
                                        'bg-rose-500',
                                        'bg-indigo-500',
                                    ];
                                    $bg = $bgColors[$index % count($bgColors)];
                                @endphp
                                <div class="{{ $bg }} h-full flex items-center justify-center text-xs font-bold text-white tabular-nums transition-all hover:brightness-110" style="width: {{ $allocation['percentage'] }}%">
                                    @if($allocation['percentage'] > 10)
                                        {{ $allocation['percentage'] }}%
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <!-- Detail List -->
                        <div class="space-y-4">
                            @foreach ($allocations as $index => $allocation)
                                @php
                                    $colors = [
                                        ['text' => 'text-primary-600 dark:text-primary-400', 'bg' => 'bg-primary-100 dark:bg-primary-900/30', 'icon' => 'account_balance_wallet'],
                                        ['text' => 'text-accent-600 dark:text-accent-400', 'bg' => 'bg-accent-100 dark:bg-accent-900/30', 'icon' => 'account_balance'],
                                        ['text' => 'text-amber-600 dark:text-amber-400', 'bg' => 'bg-amber-100 dark:bg-amber-900/30', 'icon' => 'trending_up'],
                                        ['text' => 'text-rose-600 dark:text-rose-400', 'bg' => 'bg-rose-100 dark:bg-rose-900/30', 'icon' => 'show_chart'],
                                    ];
                                    $c = $colors[$index % count($colors)];
                                @endphp
                                <div class="flex items-center justify-between gap-3 p-4 rounded-2xl bg-white/60 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/50 hover:bg-white dark:hover:bg-slate-800 transition-colors group">
                                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl {{ $c['bg'] }} flex items-center justify-center {{ $c['text'] }} shrink-0 transition-transform group-hover:scale-105">
                                            <span class="material-symbols-rounded">{{ $c['icon'] }}</span>
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="font-bold text-slate-900 dark:text-white">{{ $allocation['category'] }}</h4>
                                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                                                @if ($allocation['code'] === 'pasar_uang') Risiko rendah, likuid &amp; stabil
                                                @elseif ($allocation['code'] === 'obligasi') Risiko menengah, kupon stabil
                                                @else Risiko tinggi, potensi pertumbuhan jangka panjang
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right pl-2 shrink-0">
                                        <span class="font-display font-bold tabular-nums text-xl sm:text-2xl {{ $c['text'] }}">{{ $allocation['percentage'] }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Prediksi & AI Insight -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Insight Card -->
                    <div class="glass-card p-6 rounded-3xl bg-gradient-to-br from-primary-600 to-primary-900 text-white relative overflow-hidden shadow-lg shadow-primary-500/20">
                        <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                        <h3 class="font-display font-bold text-lg mb-3 flex items-center gap-2 relative z-10">
                            <span class="material-symbols-rounded">auto_awesome</span>
                            Insight Alokasi
                        </h3>
                        <p class="text-primary-100 text-sm leading-relaxed mb-6 relative z-10">
                            Berdasarkan profil <span class="font-bold text-white">{{ ucfirst($profileType) }}</span>, komposisi ini dirancang untuk menyeimbangkan stabilitas dan potensi pertumbuhan sesuai toleransi risikomu.
                        </p>

                        @if (auth()->user()->virtualPortfolio)
                            <a href="{{ route('simulation.dashboard') }}" wire:navigate class="relative z-10 w-full inline-flex items-center justify-center px-6 py-3 rounded-xl font-bold text-primary-900 bg-white hover:bg-primary-50 transition-colors shadow-sm gap-2 group">
                                Lihat Simulasi Aktif
                                <span class="material-symbols-rounded text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </a>
                        @else
                            <a href="{{ route('simulation.start') }}" wire:navigate class="relative z-10 w-full inline-flex items-center justify-center px-6 py-3 rounded-xl font-bold text-primary-900 bg-white hover:bg-primary-50 transition-colors shadow-sm gap-2 group">
                                Mulai Simulasi
                                <span class="material-symbols-rounded text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </a>
                        @endif
                    </div>

                    <!-- Chart visualizer -->
                    <div class="glass-card p-5 sm:p-6 rounded-3xl block w-full">
                        <h3 class="font-bold text-slate-900 dark:text-white mb-4 text-center text-base sm:text-lg">Distribusi Visual</h3>
                        <div class="relative w-full max-w-[180px] sm:max-w-[210px] mx-auto aspect-square" wire:ignore>
                            <canvas id="allocationChart" aria-label="Grafik donat rekomendasi alokasi aset" role="img"></canvas>
                        </div>

                        <div class="mt-5 space-y-2 border-t border-slate-200 dark:border-dark-border pt-4">
                            @foreach ($allocations as $index => $allocation)
                                @php
                                    $dotColors = ['bg-primary-500', 'bg-accent-500', 'bg-amber-500', 'bg-rose-500'];
                                    $dot = $dotColors[$index % count($dotColors)];
                                @endphp
                                <div class="flex items-center justify-between text-xs font-semibold text-slate-600 dark:text-slate-300">
                                    <span class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full {{ $dot }}"></span>
                                        {{ $allocation['category'] }}
                                    </span>
                                    <span class="tabular-nums font-bold text-slate-900 dark:text-white">{{ $allocation['percentage'] }}%</span>
                                </div>
                            @endforeach
                        </div>

                        <table class="sr-only">
                            <caption>Rekomendasi Alokasi Aset</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Kategori Aset</th>
                                    <th scope="col">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($allocations as $allocation)
                                    <tr>
                                        <td>{{ $allocation['category'] }}</td>
                                        <td>{{ $allocation['percentage'] }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Chart.js Integration via Vite bundle --}}
            <script>
                (function() {
                    if (typeof window.__cuancerdasAllocationChartCleanup === 'function') {
                        window.__cuancerdasAllocationChartCleanup();
                    }

                    let allocationChartInstance = null;

                    const renderChart = () => {
                        const canvas = document.getElementById('allocationChart');
                        if (!canvas || typeof window.Chart === 'undefined') return;

                        const existingChart = window.Chart.getChart(canvas);
                        if (existingChart) {
                            existingChart.destroy();
                        }

                        const ctx = canvas.getContext('2d');
                        const style = getComputedStyle(document.documentElement);
                        const isDark = document.documentElement.classList.contains('dark');

                        const primaryColor = style.getPropertyValue('--color-primary-500').trim() || '#6366f1';
                        const accentColor = style.getPropertyValue('--color-accent-500').trim() || '#22c55e';
                        const amberColor = '#f59e0b';

                        allocationChartInstance = new window.Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: @json(array_column($allocations, 'category')),
                                datasets: [{
                                    data: @json(array_column($allocations, 'percentage')),
                                    backgroundColor: [
                                        primaryColor,
                                        accentColor,
                                        amberColor,
                                        '#f43f5e',
                                        '#8b5cf6',
                                    ],
                                    borderWidth: 0,
                                    hoverOffset: 4,
                                    borderRadius: 4,
                                }],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                cutout: '72%',
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: isDark ? 'rgba(15, 23, 42, 0.95)' : 'rgba(255, 255, 255, 0.95)',
                                        titleColor: isDark ? '#f8fafc' : '#0f172a',
                                        bodyColor: isDark ? '#cbd5e1' : '#475569',
                                        borderColor: isDark ? '#334155' : '#e2e8f0',
                                        borderWidth: 1,
                                        titleFont: { size: 12, weight: 'bold' },
                                        bodyFont: { size: 12 },
                                        padding: 10,
                                        cornerRadius: 8,
                                        callbacks: {
                                            label: function(context) {
                                                return ' ' + context.label + ': ' + context.parsed + '%';
                                            },
                                        },
                                    },
                                },
                            },
                        });
                    };

                    const observer = new MutationObserver((mutations) => {
                        for (const mutation of mutations) {
                            if (mutation.attributeName === 'class' && allocationChartInstance) {
                                const isDark = document.documentElement.classList.contains('dark');
                                allocationChartInstance.options.plugins.tooltip.backgroundColor = isDark ? 'rgba(15, 23, 42, 0.95)' : 'rgba(255, 255, 255, 0.95)';
                                allocationChartInstance.options.plugins.tooltip.titleColor = isDark ? '#f8fafc' : '#0f172a';
                                allocationChartInstance.options.plugins.tooltip.bodyColor = isDark ? '#cbd5e1' : '#475569';
                                allocationChartInstance.options.plugins.tooltip.borderColor = isDark ? '#334155' : '#e2e8f0';
                                allocationChartInstance.update('none');
                            }
                        }
                    });
                    observer.observe(document.documentElement, { attributes: true });

                    const onLoad = () => renderChart();
                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', onLoad, { once: true });
                    } else if (typeof window.Chart !== 'undefined') {
                        renderChart();
                    } else {
                        window.addEventListener('load', onLoad, { once: true });
                    }

                    document.addEventListener('livewire:navigated', onLoad);

                    window.__cuancerdasAllocationChartCleanup = () => {
                        observer.disconnect();
                        document.removeEventListener('livewire:navigated', onLoad);
                        if (allocationChartInstance) {
                            allocationChartInstance.destroy();
                            allocationChartInstance = null;
                        }
                    };
                })();
            </script>
        @endif
    </div>
</div>
