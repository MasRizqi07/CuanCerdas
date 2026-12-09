<div class="py-4 sm:py-8">
    <div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="font-display heading-page font-bold text-slate-900 dark:text-white mb-1.5">
                    Dashboard Portofolio
                </h1>
                <p class="text-xs sm:text-sm font-medium text-slate-600 dark:text-slate-400">
                    Simulasi Dimulai: {{ \Carbon\Carbon::parse($portfolio->started_at)->locale('id')->translatedFormat('d F Y') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 w-full md:w-auto">
                <a href="{{ route('simulation.transactions') }}" wire:navigate class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg text-sm font-bold bg-primary-600 hover:bg-primary-700 text-white transition-colors gap-2">
                    <span class="material-symbols-rounded text-[18px]" aria-hidden="true">swap_horiz</span>
                    Top Up / Tarik
                </a>

                <button type="button" wire:click="exportCsv" wire:loading.attr="disabled" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg text-sm font-bold bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 border border-primary-200 dark:border-primary-800 hover:bg-primary-100 dark:hover:bg-primary-900/50 transition-colors gap-2 disabled:opacity-50">
                    <span class="material-symbols-rounded text-[18px]" aria-hidden="true">download</span>
                    <span wire:loading.remove wire:target="exportCsv">Export CSV</span>
                    <span wire:loading wire:target="exportCsv">Menyiapkan...</span>
                </button>

                <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg text-sm font-bold bg-white dark:bg-dark-surface border border-slate-300 dark:border-dark-border text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors gap-2">
                    <span class="material-symbols-rounded text-[18px]" aria-hidden="true">arrow_back</span>
                    Utama
                </a>
            </div>
        </div>

        @if ($isDataClamped)
            <div role="status" class="p-4 rounded-xl flex items-start gap-3 bg-amber-50 dark:bg-amber-900/20 text-amber-800 dark:text-amber-300 border border-amber-300 dark:border-amber-800/60">
                <span class="material-symbols-rounded mt-0.5 text-[20px] shrink-0" aria-hidden="true">warning</span>
                <div>
                    <p class="text-sm font-bold">
                        Data historis terbatas{{ $clampedUntilDate ? ' sampai ' . \Carbon\Carbon::parse($clampedUntilDate)->locale('id')->translatedFormat('d F Y') : '' }}
                    </p>
                    <p class="text-xs sm:text-sm mt-1">
                        Periode simulasi melebihi rentang dataset historis yang tersedia, sehingga valuasi setelah tanggal tersebut menggunakan data NAV terakhir yang tersedia.
                    </p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            <div class="lg:col-span-2 space-y-6 sm:space-y-8">

                <div class="surface-card p-5 sm:p-8 rounded-2xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 sm:gap-6">
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm font-bold mb-1.5 text-slate-600 dark:text-slate-400 uppercase tracking-wider">Total Nilai Portofolio (Virtual)</p>
                        <h2 class="font-display text-2xl xs:text-3xl sm:text-4xl md:text-5xl font-extrabold tabular-nums text-slate-900 dark:text-white break-words">
                            Rp {{ number_format($currentValue, 0, ',', '.') }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1.5 tabular-nums">
                            Modal Bersih: Rp {{ number_format($effectiveCapital, 0, ',', '.') }}
                            · Selisih:
                            <span class="font-bold {{ $returnAmount >= 0 ? 'text-accent-700 dark:text-accent-400' : 'text-risk-600 dark:text-risk-400' }}">
                                {{ $returnAmount >= 0 ? '+' : '-' }}Rp {{ number_format(abs($returnAmount), 0, ',', '.') }}
                            </span>
                        </p>
                    </div>

                    <div class="text-left sm:text-right shrink-0">
                        <p class="text-xs sm:text-sm font-bold mb-1.5 text-slate-600 dark:text-slate-400 uppercase tracking-wider">Return Total</p>
                        <div class="inline-flex items-center px-3.5 py-2 rounded-lg text-base sm:text-lg font-bold tabular-nums {{ $returnPercentage >= 0 ? 'bg-accent-100 dark:bg-accent-900/30 text-accent-700 dark:text-accent-400 border border-accent-200 dark:border-accent-800' : 'bg-risk-100 dark:bg-risk-900/30 text-risk-700 dark:text-risk-400 border border-risk-200 dark:border-risk-800' }}">
                            <span class="material-symbols-rounded mr-1 text-[18px] sm:text-[20px]" aria-hidden="true">{{ $returnPercentage >= 0 ? 'trending_up' : 'trending_down' }}</span>
                            {{ $returnPercentage >= 0 ? '+' : '' }}{{ number_format($returnPercentage, 2) }}%
                        </div>
                    </div>
                </div>

                <div class="surface-card p-4 sm:p-8 rounded-2xl">
                    <div class="flex flex-wrap justify-between items-center gap-3 mb-4 sm:mb-6">
                        <h3 class="font-display text-lg sm:text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-rounded text-primary-600 dark:text-primary-400" aria-hidden="true">monitoring</span>
                            Pertumbuhan Nilai
                            <span wire:loading wire:target="setRange" class="text-xs font-semibold text-primary-700 dark:text-primary-300">Memuat...</span>
                        </h3>

                        <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-dark-border text-xs font-bold" role="group" aria-label="Rentang waktu grafik">
                            @foreach (['7d' => '7 Hari', '30d' => '30 Hari', 'all' => 'Semua'] as $key => $label)
                                <button
                                    wire:key="range-{{ $key }}"
                                    type="button"
                                    wire:click="setRange('{{ $key }}')"
                                    aria-pressed="{{ $range === $key ? 'true' : 'false' }}"
                                    class="min-h-[44px] px-3.5 py-2 rounded-lg transition-colors {{ $range === $key ? 'bg-white dark:bg-dark-surface text-primary-700 dark:text-primary-300 shadow-sm' : 'text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}"
                                >
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="relative h-[220px] xs:h-[250px] sm:h-[300px] w-full" wire:ignore>
                        <canvas id="portfolioChart" aria-label="Grafik pertumbuhan nilai portofolio virtual" role="img"></canvas>
                    </div>

                    <table class="sr-only">
                        <caption>Data Nilai Harian Portofolio Virtual</caption>
                        <thead>
                            <tr>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Nilai Portofolio (IDR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($chartData['rows'] ?? [] as $row)
                                <tr wire:key="chart-row-{{ $loop->index }}">
                                    <td>{{ $row['label'] }}</td>
                                    <td>Rp {{ number_format($row['value'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-6">
                <div class="surface-card p-5 sm:p-8 rounded-2xl">
                    <h3 class="font-display text-xl font-bold mb-6 text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="material-symbols-rounded text-primary-600 dark:text-primary-400" aria-hidden="true">donut_large</span>
                        Komposisi Aset
                    </h3>

                    <div class="space-y-5">
                        @foreach ($portfolio->allocations as $index => $allocation)
                            @php
                                $colors = [
                                    ['bg' => 'bg-primary-100 dark:bg-primary-900/30', 'text' => 'text-primary-700 dark:text-primary-300', 'bar' => 'bg-primary-600'],
                                    ['bg' => 'bg-accent-100 dark:bg-accent-900/30', 'text' => 'text-accent-700 dark:text-accent-400', 'bar' => 'bg-accent-700 dark:bg-accent-500'],
                                    ['bg' => 'bg-amber-50 dark:bg-amber-900/30', 'text' => 'text-amber-800 dark:text-amber-400', 'bar' => 'bg-amber-600'],
                                ];
                                $c = $colors[$index % count($colors)];
                                $assetDetail = $allocationBreakdown[$allocation->asset_category_id] ?? null;
                                $assetValue = $assetDetail ? $assetDetail['current_value'] : (($currentValue * $allocation->percentage) / 100);
                                $assetWeight = $assetDetail ? $assetDetail['actual_percentage'] : $allocation->percentage;
                                $assetReturn = $assetDetail ? $assetDetail['return_percentage'] : 0;
                            @endphp
                            <div wire:key="portfolio-alloc-{{ $allocation->id }}">
                                <div class="flex justify-between items-start gap-2 mb-2.5">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-lg flex items-center justify-center font-bold shrink-0 {{ $c['bg'] }} {{ $c['text'] }}" aria-hidden="true">
                                            {{ mb_substr($allocation->assetCategory->label, 0, 1) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-sm text-slate-900 dark:text-white truncate">{{ $allocation->assetCategory->label }}</p>
                                            <p class="text-xs font-medium text-slate-600 dark:text-slate-400 tabular-nums">
                                                Target: {{ $allocation->percentage }}% · Aktual: {{ number_format($assetWeight, 1) }}%
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="font-display font-bold tabular-nums text-sm sm:text-base text-slate-900 dark:text-white">
                                            Rp {{ number_format($assetValue, 0, ',', '.') }}
                                        </p>
                                        @if ($assetDetail !== null)
                                            <p class="text-xs font-bold tabular-nums {{ $assetReturn >= 0 ? 'text-accent-700 dark:text-accent-400' : 'text-risk-600 dark:text-risk-400' }}">
                                                {{ $assetReturn >= 0 ? '+' : '' }}{{ number_format($assetReturn, 2) }}%
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <div class="w-full rounded-full h-2 bg-slate-100 dark:bg-slate-700 overflow-hidden">
                                    <div class="h-2 rounded-full transition-all duration-500 ease-out {{ $c['bar'] }}"
                                         style="width: {{ min(100, max(0, $assetWeight)) }}%;">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="p-6 rounded-2xl bg-primary-700 text-white">
                    <div class="flex items-start gap-3.5">
                        <span class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                            <span class="material-symbols-rounded text-[22px]" aria-hidden="true">school</span>
                        </span>
                        <div>
                            <p class="font-display font-bold text-base mb-1.5">Kenapa diversifikasi penting?</p>
                            <p class="text-sm text-primary-100 leading-relaxed">
                                Membagi modal ke beberapa kelas aset meredam dampak saat satu instrumen turun.
                            </p>
                            <a href="{{ route('learn') }}" wire:navigate class="inline-flex items-center min-h-[44px] mt-2 text-sm font-bold text-white underline underline-offset-4 hover:text-primary-100">
                                Buka Modul Diversifikasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        (function() {
            if (typeof window.__cuancerdasPortfolioCleanup === 'function') {
                window.__cuancerdasPortfolioCleanup();
            }

            let portfolioChartInstance = null;
            let currentPayload = @json($chartData);
            let isPositiveReturn = @json($returnPercentage >= 0);

            const readToken = (style, name) => style.getPropertyValue(name).trim();

            const getThemeColors = () => {
                const style = getComputedStyle(document.documentElement);
                const lineColor = readToken(style, '--color-chart-line');
                const positiveColor = readToken(style, '--color-chart-positive');
                const negativeColor = readToken(style, '--color-chart-negative');

                return {
                    lineColor,
                    fillColor: isPositiveReturn ? positiveColor : negativeColor,
                    pointBg: readToken(style, '--color-chart-point-bg'),
                    textColor: readToken(style, '--color-chart-text'),
                    gridColor: readToken(style, '--color-chart-grid'),
                    tooltipBg: readToken(style, '--color-chart-tooltip-bg'),
                    tooltipTitle: readToken(style, '--color-chart-tooltip-title'),
                    tooltipBody: readToken(style, '--color-chart-tooltip-body'),
                    tooltipBorder: readToken(style, '--color-chart-tooltip-border'),
                };
            };

            const hexToRgba = (hex, alpha) => {
                const clean = hex.replace('#', '');
                if (clean.length !== 6) {
                    return hex;
                }
                const r = parseInt(clean.slice(0, 2), 16);
                const g = parseInt(clean.slice(2, 4), 16);
                const b = parseInt(clean.slice(4, 6), 16);
                return `rgba(${r}, ${g}, ${b}, ${alpha})`;
            };

            const buildGradient = (ctx, fillHex) => {
                const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                gradient.addColorStop(0, hexToRgba(fillHex, 0.24));
                gradient.addColorStop(1, hexToRgba(fillHex, 0));
                return gradient;
            };

            const renderChart = () => {
                const canvas = document.getElementById('portfolioChart');
                if (!canvas || typeof window.Chart === 'undefined') return;

                const existingChart = window.Chart.getChart(canvas);
                if (existingChart) {
                    existingChart.destroy();
                }

                const ctx = canvas.getContext('2d');
                const theme = getThemeColors();

                window.Chart.defaults.font.family = "'Inter', sans-serif";

                portfolioChartInstance = new window.Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: currentPayload.labels || [],
                        datasets: [{
                            label: 'Nilai Portofolio (Rp)',
                            data: currentPayload.data || [],
                            borderColor: theme.lineColor,
                            backgroundColor: buildGradient(ctx, theme.fillColor),
                            borderWidth: 2.5,
                            pointBackgroundColor: theme.lineColor,
                            pointBorderColor: theme.pointBg,
                            pointHoverBackgroundColor: theme.pointBg,
                            pointHoverBorderColor: theme.lineColor,
                            pointRadius: (currentPayload.data || []).length <= 1 ? 5 : 0,
                            pointHoverRadius: 6,
                            fill: true,
                            tension: 0.3,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: theme.tooltipBg,
                                titleColor: theme.tooltipTitle,
                                bodyColor: theme.tooltipBody,
                                borderColor: theme.tooltipBorder,
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 10,
                                callbacks: {
                                    label: function(context) {
                                        const val = context.parsed.y;
                                        if (val === null || val === undefined) return '';
                                        return ' Nilai: ' + new Intl.NumberFormat('id-ID', {
                                            style: 'currency',
                                            currency: 'IDR',
                                            maximumFractionDigits: 0,
                                        }).format(val);
                                    },
                                },
                            },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: theme.textColor,
                                    font: { size: 11, weight: '600' },
                                    maxTicksLimit: 8,
                                },
                            },
                            y: {
                                grid: { color: theme.gridColor, drawBorder: false },
                                ticks: {
                                    color: theme.textColor,
                                    font: { size: 11, weight: '600' },
                                    maxTicksLimit: 6,
                                    callback: function(value) {
                                        return 'Rp ' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
                                    },
                                },
                            },
                        },
                    },
                });
            };

            const onChartUpdated = (newData, positiveFlag) => {
                if (newData && typeof newData === 'object') {
                    currentPayload = newData;
                }
                if (typeof positiveFlag === 'boolean') {
                    isPositiveReturn = positiveFlag;
                }
                if (portfolioChartInstance) {
                    const theme = getThemeColors();
                    const ctx = portfolioChartInstance.ctx;
                    portfolioChartInstance.data.labels = currentPayload.labels || [];
                    portfolioChartInstance.data.datasets[0].data = currentPayload.data || [];
                    portfolioChartInstance.data.datasets[0].borderColor = theme.lineColor;
                    portfolioChartInstance.data.datasets[0].backgroundColor = buildGradient(ctx, theme.fillColor);
                    portfolioChartInstance.data.datasets[0].pointRadius = (currentPayload.data || []).length <= 1 ? 5 : 0;
                    portfolioChartInstance.update();
                } else {
                    renderChart();
                }
            };

            const observer = new MutationObserver((mutations) => {
                for (const mutation of mutations) {
                    if (mutation.attributeName === 'class' && portfolioChartInstance) {
                        const theme = getThemeColors();
                        const ctx = portfolioChartInstance.ctx;
                        portfolioChartInstance.data.datasets[0].borderColor = theme.lineColor;
                        portfolioChartInstance.data.datasets[0].pointBackgroundColor = theme.lineColor;
                        portfolioChartInstance.data.datasets[0].pointBorderColor = theme.pointBg;
                        portfolioChartInstance.data.datasets[0].pointHoverBackgroundColor = theme.pointBg;
                        portfolioChartInstance.data.datasets[0].pointHoverBorderColor = theme.lineColor;
                        portfolioChartInstance.data.datasets[0].backgroundColor = buildGradient(ctx, theme.fillColor);
                        portfolioChartInstance.options.scales.x.ticks.color = theme.textColor;
                        portfolioChartInstance.options.scales.y.ticks.color = theme.textColor;
                        portfolioChartInstance.options.scales.y.grid.color = theme.gridColor;
                        portfolioChartInstance.options.plugins.tooltip.backgroundColor = theme.tooltipBg;
                        portfolioChartInstance.options.plugins.tooltip.titleColor = theme.tooltipTitle;
                        portfolioChartInstance.options.plugins.tooltip.bodyColor = theme.tooltipBody;
                        portfolioChartInstance.options.plugins.tooltip.borderColor = theme.tooltipBorder;
                        portfolioChartInstance.update('none');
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
            let unsubscribeLivewire = null;
            if (typeof Livewire !== 'undefined' && typeof Livewire.on === 'function') {
                unsubscribeLivewire = Livewire.on('chartDataUpdated', (params) => {
                    const dataObj = Array.isArray(params) ? params[0] : params;
                    const positiveObj = Array.isArray(params) ? params[1] : undefined;
                    onChartUpdated(dataObj, positiveObj);
                });
            }

            window.__cuancerdasPortfolioCleanup = () => {
                observer.disconnect();
                document.removeEventListener('livewire:navigated', onLoad);
                if (typeof unsubscribeLivewire === 'function') {
                    unsubscribeLivewire();
                }
                if (portfolioChartInstance) {
                    portfolioChartInstance.destroy();
                    portfolioChartInstance = null;
                }
            };
        })();
    </script>
</div>
