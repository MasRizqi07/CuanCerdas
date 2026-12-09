<div class="py-4 sm:py-8">
    <div class="max-w-6xl mx-auto space-y-6 sm:space-y-8">
        @if (!$hasData)
            <div class="p-8 rounded-2xl text-center surface-card max-w-xl mx-auto">
                <span class="material-symbols-rounded text-4xl text-risk-600 dark:text-risk-400 mb-3" aria-hidden="true">warning</span>
                <p class="text-xl font-bold text-risk-700 dark:text-risk-400">Rekomendasi belum tersedia</p>
                <p class="mt-2 text-sm sm:text-base font-medium text-slate-600 dark:text-slate-400">
                    Data alokasi untuk profil kamu belum dikonfigurasi. Coba ulangi kuis profil risiko atau periksa kembali nanti.
                </p>
            </div>
        @else
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-primary-700 dark:text-primary-300 mb-2">
                        Robo-Advisor: Profil {{ ucfirst($profileType) }}
                    </p>
                    <h1 class="font-display heading-page font-bold mb-3 text-slate-900 dark:text-white">
                        Rekomendasi Portofolio
                    </h1>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 max-w-2xl leading-relaxed">
                        @if ($profileType === 'konservatif')
                            Kamu lebih nyaman dengan stabilitas. Alokasi ini fokus pada instrumen risiko rendah supaya nilai portofolio lebih terjaga dari gejolak pasar.
                        @elseif ($profileType === 'moderat')
                            Kamu mencari keseimbangan antara keamanan dan pertumbuhan. Alokasi ini menyebar dana secara merata supaya portofolio tetap stabil namun punya ruang bertumbuh.
                        @else
                            Kamu siap menghadapi volatilitas demi potensi imbal hasil jangka panjang. Alokasi ini menitikberatkan porsi saham, dengan fluktuasi besar namun potensi pertumbuhan paling tinggi.
                        @endif
                    </p>
                </div>

                <div class="flex gap-3 shrink-0">
                    <a href="{{ route('quiz.risk-profile') }}" wire:navigate class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg font-bold text-sm text-slate-700 dark:text-slate-200 bg-white dark:bg-dark-surface border border-slate-300 dark:border-dark-border hover:bg-slate-100 dark:hover:bg-white/5 transition-colors gap-2">
                        <span class="material-symbols-rounded text-[19px]" aria-hidden="true">refresh</span>
                        Ulangi Kuis
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="surface-card p-5 sm:p-8 rounded-2xl">
                        <h2 class="font-display font-bold text-xl mb-6 text-slate-900 dark:text-white">Target Alokasi Ideal</h2>

                        <div class="w-full h-9 rounded-lg overflow-hidden flex mb-8">
                            @foreach ($allocations as $index => $allocation)
                                @php
                                    $bgColors = [
                                        'bg-primary-600',
                                        'bg-accent-700',
                                        'bg-amber-800',
                                        'bg-risk-700',
                                        'bg-slate-700',
                                    ];
                                    $bg = $bgColors[$index % count($bgColors)];
                                @endphp
                                <div wire:key="alloc-bar-{{ $allocation['code'] }}" class="{{ $bg }} h-full flex items-center justify-center text-xs font-bold text-white tabular-nums" style="width: {{ $allocation['percentage'] }}%">
                                    @if($allocation['percentage'] > 10)
                                        {{ $allocation['percentage'] }}%
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-3.5">
                            @foreach ($allocations as $index => $allocation)
                                @php
                                    $colors = [
                                        ['text' => 'text-primary-700 dark:text-primary-300', 'bg' => 'bg-primary-100 dark:bg-primary-900/30', 'icon' => 'account_balance_wallet'],
                                        ['text' => 'text-accent-700 dark:text-accent-400', 'bg' => 'bg-accent-100 dark:bg-accent-900/30', 'icon' => 'account_balance'],
                                        ['text' => 'text-amber-800 dark:text-amber-400', 'bg' => 'bg-amber-50 dark:bg-amber-900/30', 'icon' => 'trending_up'],
                                        ['text' => 'text-risk-700 dark:text-risk-400', 'bg' => 'bg-risk-100 dark:bg-risk-900/30', 'icon' => 'show_chart'],
                                    ];
                                    $c = $colors[$index % count($colors)];
                                @endphp
                                <div wire:key="alloc-row-{{ $allocation['code'] }}" class="flex items-center justify-between gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-white/10">
                                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                        <div class="w-11 h-11 rounded-lg {{ $c['bg'] }} flex items-center justify-center {{ $c['text'] }} shrink-0">
                                            <span class="material-symbols-rounded" aria-hidden="true">{{ $c['icon'] }}</span>
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-bold text-slate-900 dark:text-white">{{ $allocation['category'] }}</h3>
                                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                                @if ($allocation['code'] === 'pasar_uang') Risiko rendah, likuid, dan stabil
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

                <div class="lg:col-span-1 space-y-6">
                    <div class="p-6 rounded-2xl bg-primary-700 text-white">
                        <h2 class="font-display font-bold text-lg mb-3 flex items-center gap-2">
                            <span class="material-symbols-rounded" aria-hidden="true">smart_toy</span>
                            Ringkasan Alokasi
                        </h2>
                        <p class="text-primary-100 text-sm leading-relaxed mb-6">
                            Berdasarkan profil <span class="font-bold text-white">{{ ucfirst($profileType) }}</span>, komposisi ini menyeimbangkan ketahanan dana dan ruang pertumbuhan sesuai hasil kuismu.
                        </p>

                        @if (auth()->user()->virtualPortfolio)
                            <a href="{{ route('simulation.dashboard') }}" wire:navigate class="w-full min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-lg font-bold text-sm text-primary-900 bg-white hover:bg-primary-50 transition-colors">
                                Lihat Simulasi Aktif
                            </a>
                        @else
                            <a href="{{ route('simulation.start') }}" wire:navigate class="w-full min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-lg font-bold text-sm text-primary-900 bg-white hover:bg-primary-50 transition-colors">
                                Mulai Simulasi dengan Alokasi Ini
                            </a>
                        @endif
                    </div>

                    <div class="surface-card p-5 sm:p-6 rounded-2xl block w-full">
                        <h2 class="font-display font-bold text-slate-900 dark:text-white mb-4 text-center text-base sm:text-lg">Distribusi Visual</h2>
                        <div class="relative w-full max-w-[180px] sm:max-w-[210px] mx-auto aspect-square" wire:ignore>
                            <canvas id="allocationChart" aria-label="Grafik donat rekomendasi alokasi aset" role="img"></canvas>
                        </div>

                        <div class="mt-5 space-y-2 border-t border-slate-200 dark:border-dark-border pt-4">
                            @foreach ($allocations as $index => $allocation)
                                @php
                                    $dotColors = ['bg-primary-600', 'bg-accent-700', 'bg-amber-700', 'bg-risk-600'];
                                    $dot = $dotColors[$index % count($dotColors)];
                                @endphp
                                <div wire:key="alloc-legend-{{ $allocation['code'] }}" class="flex items-center justify-between text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    <span class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full {{ $dot }}" aria-hidden="true"></span>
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
                                    <tr wire:key="alloc-sr-{{ $allocation['code'] }}">
                                        <td>{{ $allocation['category'] }}</td>
                                        <td>{{ $allocation['percentage'] }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <script>
                (function() {
                    if (typeof window.__cuancerdasAllocationChartCleanup === 'function') {
                        window.__cuancerdasAllocationChartCleanup();
                    }

                    let allocationChartInstance = null;

                    const readToken = (style, name) => style.getPropertyValue(name).trim();

                    const getTooltipColors = () => {
                        const style = getComputedStyle(document.documentElement);
                        return {
                            bg: readToken(style, '--color-chart-tooltip-bg'),
                            title: readToken(style, '--color-chart-tooltip-title'),
                            body: readToken(style, '--color-chart-tooltip-body'),
                            border: readToken(style, '--color-chart-tooltip-border'),
                        };
                    };

                    const renderChart = () => {
                        const canvas = document.getElementById('allocationChart');
                        if (!canvas || typeof window.Chart === 'undefined') return;

                        const existingChart = window.Chart.getChart(canvas);
                        if (existingChart) {
                            existingChart.destroy();
                        }

                        const ctx = canvas.getContext('2d');
                        const style = getComputedStyle(document.documentElement);
                        const tooltip = getTooltipColors();

                        allocationChartInstance = new window.Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: @json(array_column($allocations, 'category')),
                                datasets: [{
                                    data: @json(array_column($allocations, 'percentage')),
                                    backgroundColor: [
                                        readToken(style, '--color-chart-line'),
                                        readToken(style, '--color-chart-positive'),
                                        readToken(style, '--color-chart-amber'),
                                        readToken(style, '--color-chart-negative'),
                                        readToken(style, '--color-chart-accent-alt'),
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
                                        backgroundColor: tooltip.bg,
                                        titleColor: tooltip.title,
                                        bodyColor: tooltip.body,
                                        borderColor: tooltip.border,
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
                                const style = getComputedStyle(document.documentElement);
                                const tooltip = getTooltipColors();
                                allocationChartInstance.data.datasets[0].backgroundColor = [
                                    readToken(style, '--color-chart-line'),
                                    readToken(style, '--color-chart-positive'),
                                    readToken(style, '--color-chart-amber'),
                                    readToken(style, '--color-chart-negative'),
                                    readToken(style, '--color-chart-accent-alt'),
                                ];
                                allocationChartInstance.options.plugins.tooltip.backgroundColor = tooltip.bg;
                                allocationChartInstance.options.plugins.tooltip.titleColor = tooltip.title;
                                allocationChartInstance.options.plugins.tooltip.bodyColor = tooltip.body;
                                allocationChartInstance.options.plugins.tooltip.borderColor = tooltip.border;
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
