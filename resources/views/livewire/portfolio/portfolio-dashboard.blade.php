<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                    Dashboard Portofolio 📈
                </h1>
                <p class="mt-2 text-sm" style="color: var(--color-text-secondary);">
                    Mulai: {{ \Carbon\Carbon::parse($portfolio->started_at)->translatedFormat('d F Y') }}
                </p>
            </div>
            
            <a href="{{ route('dashboard') }}" wire:navigate class="px-4 py-2 rounded-lg text-sm font-semibold" style="border: 1px solid var(--color-border-default); background-color: var(--card-bg); color: var(--color-text-primary);">
                ← Kembali ke Utama
            </a>
        </div>

        @if ($isDataClamped)
            <div class="p-4 rounded-lg flex items-start gap-3" style="background-color: var(--color-brand-50); border: 1px solid var(--color-brand-200);">
                <div class="mt-0.5" style="color: var(--color-interactive-primary);">⚠️</div>
                <div>
                    <p class="text-sm font-semibold" style="color: var(--color-interactive-primary);">Data Historis Terbatas</p>
                    <p class="text-sm mt-1" style="color: var(--color-text-secondary);">
                        Nilai portofolio terbaru mungkin belum menggunakan data market terupdate karena keterbatasan dataset CSV.
                    </p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left/Top: Chart & Summary --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- Total Value Card --}}
                <div class="p-6 rounded-xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4" style="background-color: var(--card-bg); box-shadow: var(--card-shadow); border: 1px solid var(--color-border-default);">
                    <div>
                        <p class="text-sm font-medium mb-1" style="color: var(--color-text-secondary);">Total Nilai Portofolio (Virtual)</p>
                        <h2 class="text-4xl font-bold tabular-nums" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                            Rp {{ number_format($currentValue, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium mb-1" style="color: var(--color-text-secondary);">Return Total</p>
                        <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold tabular-nums"
                             style="background-color: {{ $returnPercentage >= 0 ? 'var(--color-growth-100)' : 'var(--color-risk-100)' }}; color: {{ $returnPercentage >= 0 ? 'var(--color-growth-700)' : 'var(--color-risk-700)' }};">
                            {{ $returnPercentage >= 0 ? '+' : '' }}{{ number_format($returnPercentage, 2) }}%
                        </div>
                    </div>
                </div>

                {{-- Chart Card --}}
                <div class="p-6 rounded-xl" style="background-color: var(--card-bg); box-shadow: var(--card-shadow); border: 1px solid var(--color-border-default);">
                    <h3 class="text-lg font-bold mb-6" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                        Pertumbuhan Nilai
                    </h3>
                    <div class="relative h-72 w-full">
                        <canvas id="portfolioChart"></canvas>
                    </div>
                </div>
                
            </div>

            {{-- Right: Allocations --}}
            <div class="space-y-6">
                <div class="p-6 rounded-xl" style="background-color: var(--card-bg); box-shadow: var(--card-shadow); border: 1px solid var(--color-border-default);">
                    <h3 class="text-lg font-bold mb-6" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                        Komposisi Aset
                    </h3>
                    
                    <div class="space-y-4">
                        @foreach ($portfolio->allocations as $allocation)
                            <div class="mb-4">
                                <div class="flex justify-between items-center mb-2">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-sm" style="background-color: var(--color-brand-50); color: var(--color-brand-700);">
                                            {{ substr($allocation->assetCategory->label, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-extrabold text-sm uppercase tracking-wide" style="color: var(--color-text-primary);">{{ $allocation->assetCategory->label }}</p>
                                            <p class="text-xs font-medium" style="color: var(--color-text-secondary);">Target: {{ $allocation->percentage }}%</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold tabular-nums" style="color: var(--color-text-primary);">Rp {{ number_format(($currentValue * $allocation->percentage) / 100, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                {{-- Progress bar for visual allocation --}}
                                <div class="w-full rounded-full h-2 mt-2 overflow-hidden" style="background-color: var(--color-bg-secondary);">
                                    <div class="h-2 rounded-full transition-all duration-1000 ease-out" 
                                         style="width: {{ $allocation->percentage }}%; background-color: {{ $allocation->assetCategory->code === 'pasar_uang' ? 'var(--color-brand-400)' : ($allocation->assetCategory->code === 'obligasi' ? 'var(--color-growth-400)' : 'var(--color-risk-400)') }};">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                {{-- Quick Tip / Education hook --}}
                <div class="p-6 rounded-3xl" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                    <div class="flex items-start gap-4">
                        <div class="text-3xl">💡</div>
                        <div>
                            <p class="font-bold text-white mb-2">Kenapa diversifikasi?</p>
                            <p class="text-sm text-white/90">Membagi uang ke berbagai jenis aset membantu mengurangi risiko jika salah satu pasar sedang turun.</p>
                            <a href="{{ route('learn') }}" wire:navigate class="inline-block mt-4 text-sm font-bold text-white hover:underline">Pelajari lebih lanjut →</a>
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
            const brandColor = style.getPropertyValue('--chart-line-portfolio').trim() || '#6366f1';
            const textColor = style.getPropertyValue('--color-text-secondary').trim() || '#64748b';
            const gridColor = style.getPropertyValue('--color-border-default').trim() || '#e2e8f0';

            const data = @json($chartData);
            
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
                        pointRadius: 0, // Hide points unless hovered for a cleaner look
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4 // Smooth curves (Bezier)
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
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleFont: { family: 'Plus Jakarta Sans', size: 14, weight: 'bold' },
                            bodyFont: { family: 'Inter', size: 14 },
                            padding: 12,
                            cornerRadius: 8,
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
                            ticks: { color: textColor, font: { family: 'Inter', size: 11 } }
                        },
                        y: {
                            grid: { color: gridColor, drawBorder: false },
                            ticks: { 
                                color: textColor,
                                font: { family: 'Inter', size: 11 },
                                callback: function(value) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
                                }
                            }
                        }
                    }
                }
            });

            // Listen for Livewire updates (e.g. time travel)
            Livewire.on('chartDataUpdated', (newData) => {
                const dataObj = newData[0];
                chart.data.labels = dataObj.labels;
                chart.data.datasets[0].data = dataObj.values;
                chart.update();
            });
        });
    </script>
</div>
