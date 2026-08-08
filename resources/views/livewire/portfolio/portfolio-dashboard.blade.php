<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white mb-2">
                    Dashboard Portofolio 📈
                </h1>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    Simulasi Dimulai: {{ \Carbon\Carbon::parse($portfolio->started_at)->translatedFormat('d F Y') }}
                </p>
            </div>
            
            <a href="{{ route('dashboard') }}" wire:navigate class="px-5 py-2.5 rounded-xl text-sm font-bold bg-white dark:bg-dark-surface border border-slate-200 dark:border-dark-border text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors shadow-sm flex items-center gap-2">
                <span class="material-symbols-rounded text-[18px]">arrow_back</span>
                Kembali ke Utama
            </a>
        </div>

        @if ($isDataClamped)
            <div class="p-4 rounded-2xl flex items-start gap-3 bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-900/50 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                <span class="material-symbols-rounded mt-0.5 text-[20px]">warning</span>
                <div>
                    <p class="text-sm font-bold">Data Historis Terbatas</p>
                    <p class="text-sm mt-1 opacity-90">
                        Nilai portofolio terbaru mungkin belum menggunakan data market terupdate karena keterbatasan dataset CSV.
                    </p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left/Top: Chart & Summary --}}
            <div class="lg:col-span-2 space-y-8 transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                
                {{-- Total Value Card --}}
                <div class="glass-card p-6 sm:p-8 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 relative overflow-hidden group">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-primary-500/10 rounded-full blur-3xl pointer-events-none group-hover:bg-primary-500/20 transition-all"></div>
                    
                    <div class="relative z-10">
                        <p class="text-sm font-bold mb-2 text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Nilai Portofolio (Virtual)</p>
                        <h2 class="font-display text-4xl sm:text-5xl font-extrabold tabular-nums text-slate-900 dark:text-white drop-shadow-sm">
                            Rp {{ number_format($currentValue, 0, ',', '.') }}
                        </h2>
                    </div>
                    
                    <div class="text-left sm:text-right relative z-10">
                        <p class="text-sm font-bold mb-2 text-slate-500 dark:text-slate-400 uppercase tracking-wider">Return Total</p>
                        <div class="inline-flex items-center px-4 py-2 rounded-xl text-lg font-bold tabular-nums {{ $returnPercentage >= 0 ? 'bg-accent-100 dark:bg-accent-900/30 text-accent-700 dark:text-accent-400 border border-accent-200 dark:border-accent-800' : 'bg-risk-100 dark:bg-risk-900/30 text-risk-700 dark:text-risk-400 border border-risk-200 dark:border-risk-800' }} shadow-sm">
                            <span class="material-symbols-rounded mr-1 text-[20px]">{{ $returnPercentage >= 0 ? 'trending_up' : 'trending_down' }}</span>
                            {{ $returnPercentage >= 0 ? '+' : '' }}{{ number_format($returnPercentage, 2) }}%
                        </div>
                    </div>
                </div>

                {{-- Chart Card --}}
                <div class="glass-card p-6 sm:p-8 rounded-3xl">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-display text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-rounded text-primary-500">monitoring</span>
                            Pertumbuhan Nilai
                        </h3>
                    </div>
                    <div class="relative h-[300px] w-full">
                        <canvas id="portfolioChart"></canvas>
                    </div>
                </div>
                
            </div>

            {{-- Right: Allocations --}}
            <div class="space-y-6 transition-all duration-700 delay-200 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                <div class="glass-card p-6 sm:p-8 rounded-3xl">
                    <h3 class="font-display text-xl font-bold mb-6 text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="material-symbols-rounded text-primary-500">donut_large</span>
                        Komposisi Aset
                    </h3>
                    
                    <div class="space-y-5">
                        @foreach ($portfolio->allocations as $index => $allocation)
                            @php
                                $colors = [
                                    ['bg' => 'bg-primary-100 dark:bg-primary-900/30', 'text' => 'text-primary-600 dark:text-primary-400', 'bar' => 'bg-primary-500'],
                                    ['bg' => 'bg-accent-100 dark:bg-accent-900/30', 'text' => 'text-accent-600 dark:text-accent-400', 'bar' => 'bg-accent-500'],
                                    ['bg' => 'bg-amber-100 dark:bg-amber-900/30', 'text' => 'text-amber-600 dark:text-amber-400', 'bar' => 'bg-amber-500'],
                                ];
                                $c = $colors[$index % count($colors)];
                            @endphp
                            <div class="group">
                                <div class="flex justify-between items-center mb-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold shadow-sm {{ $c['bg'] }} {{ $c['text'] }} transition-transform group-hover:scale-110">
                                            {{ substr($allocation->assetCategory->label, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900 dark:text-white">{{ $allocation->assetCategory->label }}</p>
                                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Target: {{ $allocation->percentage }}%</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-display font-bold tabular-nums text-slate-900 dark:text-white">Rp {{ number_format(($currentValue * $allocation->percentage) / 100, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                {{-- Progress bar for visual allocation --}}
                                <div class="w-full rounded-full h-2 bg-slate-100 dark:bg-slate-700 overflow-hidden shadow-inner">
                                    <div class="h-2 rounded-full transition-all duration-1000 ease-out {{ $c['bar'] }}" 
                                         style="width: {{ $allocation->percentage }}%;">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                {{-- Quick Tip / Education hook --}}
                <div class="glass-card p-6 rounded-3xl bg-gradient-to-br from-primary-600 to-primary-900 text-white relative overflow-hidden shadow-lg shadow-primary-500/20 hover:shadow-primary-500/40 transition-all hover:-translate-y-1">
                    <div class="absolute -right-8 -top-8 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
                    <div class="flex items-start gap-4 relative z-10">
                        <div class="text-3xl drop-shadow-md">💡</div>
                        <div>
                            <p class="font-display font-bold mb-2">Kenapa diversifikasi?</p>
                            <p class="text-sm text-primary-100 leading-relaxed">Membagi uang ke berbagai jenis aset membantu mengurangi risiko jika salah satu pasar sedang turun.</p>
                            <a href="{{ route('learn') }}" wire:navigate class="inline-flex items-center gap-1 mt-4 text-sm font-bold text-white hover:text-accent-300 transition-colors group">
                                Pelajari lebih lanjut 
                                <span class="material-symbols-rounded text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js Integration -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            const ctx = document.getElementById('portfolioChart').getContext('2d');
            
            // Access CSS variables for theming
            const style = getComputedStyle(document.documentElement);
            const brandColor = style.getPropertyValue('--color-primary-500').trim() || '#6366f1';
            const textColor = style.getPropertyValue('--color-slate-500').trim() || '#64748b';
            const gridColor = style.getPropertyValue('--color-slate-200').trim() || '#e2e8f0';
            const bodyColor = style.getPropertyValue('--color-slate-900').trim() || '#0f172a';
            
            // Dark mode overrides
            const isDarkMode = document.documentElement.classList.contains('dark');
            const actualGridColor = isDarkMode ? '#334155' : gridColor;
            const actualTextColor = isDarkMode ? '#94a3b8' : textColor;

            const data = @json($chartData);
            
            Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
            
            // Optional: Create a gradient for the line chart fill
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, brandColor + '40'); // 25% opacity
            gradient.addColorStop(1, brandColor + '00'); // 0% opacity

            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Nilai Portofolio (Rp)',
                        data: data.values,
                        borderColor: brandColor,
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: brandColor,
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: brandColor,
                        pointRadius: 0, 
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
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
                            backgroundColor: isDarkMode ? 'rgba(15, 23, 42, 0.9)' : 'rgba(255, 255, 255, 0.9)',
                            titleColor: isDarkMode ? '#fff' : '#0f172a',
                            bodyColor: isDarkMode ? '#cbd5e1' : '#475569',
                            borderColor: isDarkMode ? '#334155' : '#e2e8f0',
                            borderWidth: 1,
                            titleFont: { family: 'Plus Jakarta Sans', size: 13, weight: 'bold' },
                            bodyFont: { family: 'Inter', size: 13, weight: '500' },
                            padding: 12,
                            cornerRadius: 12,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: actualTextColor, font: { family: 'Inter', size: 11, weight: '600' } }
                        },
                        y: {
                            grid: { color: actualGridColor, drawBorder: false },
                            border: { dash: [4, 4] },
                            ticks: { 
                                color: actualTextColor,
                                font: { family: 'Inter', size: 11, weight: '600' },
                                maxTicksLimit: 6,
                                callback: function(value) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
                                }
                            }
                        }
                    }
                }
            });

            // Listen for Livewire updates
            Livewire.on('chartDataUpdated', (newData) => {
                const dataObj = newData[0];
                chart.data.labels = dataObj.labels;
                chart.data.datasets[0].data = dataObj.values;
                chart.update();
            });
            
            // Watch for dark mode changes to update chart colors dynamically if needed
            const observer = new MutationObserver((mutations) => {
                mutations.forEach((mutation) => {
                    if (mutation.attributeName === 'class') {
                        const isDark = document.documentElement.classList.contains('dark');
                        chart.options.scales.x.ticks.color = isDark ? '#94a3b8' : textColor;
                        chart.options.scales.y.ticks.color = isDark ? '#94a3b8' : textColor;
                        chart.options.scales.y.grid.color = isDark ? '#334155' : gridColor;
                        
                        chart.options.plugins.tooltip.backgroundColor = isDark ? 'rgba(15, 23, 42, 0.9)' : 'rgba(255, 255, 255, 0.9)';
                        chart.options.plugins.tooltip.titleColor = isDark ? '#fff' : '#0f172a';
                        chart.options.plugins.tooltip.bodyColor = isDark ? '#cbd5e1' : '#475569';
                        chart.options.plugins.tooltip.borderColor = isDark ? '#334155' : '#e2e8f0';
                        
                        chart.update();
                    }
                });
            });
            observer.observe(document.documentElement, { attributes: true });
        });
    </script>
</div>
