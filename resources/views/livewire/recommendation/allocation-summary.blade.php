<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (!$hasData)
            {{-- Error state --}}
            <div class="p-8 rounded-3xl text-center glass transition-all duration-700 transform max-w-xl mx-auto" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'" style="box-shadow: var(--shadow-md);">
                <div class="text-5xl mb-4">⚠️</div>
                <p class="text-xl font-bold text-red-600 dark:text-red-400">Rekomendasi belum tersedia</p>
                <p class="mt-2 text-base font-medium text-slate-500 dark:text-slate-400">Data alokasi untuk profil lo belum dikonfigurasi. Hubungi tim support.</p>
            </div>
        @else
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-primary-100 dark:bg-primary-900/50 text-primary-600 dark:text-primary-400 font-bold text-xs uppercase tracking-wider mb-3 shadow-inner">
                        <span class="material-symbols-rounded text-[16px]">smart_toy</span>
                        Robo-Advisor: Profil {{ ucfirst($profileType) }}
                    </div>
                    <h1 class="font-display text-4xl sm:text-5xl font-bold mb-4 text-slate-900 dark:text-white">Rekomendasi Portofolio 📊</h1>
                    <p class="text-lg text-slate-500 dark:text-slate-400 max-w-2xl leading-relaxed">
                        @if ($profileType === 'konservatif')
                            Lo lebih nyaman dengan stabilitas. Alokasi ini fokus ke instrumen rendah risiko biar tidur lo nyenyak dan uang lo aman dari badai pasar.
                        @elseif ($profileType === 'moderat')
                            Lo cari keseimbangan antara aman dan cuan. Alokasi ini nyebar merata supaya portofolio lo stabil tapi tetap punya ruang buat tumbuh.
                        @else
                            Lo siap hadapi badai demi potensi cuan maksimal! Alokasi ini berat ke saham — fluktuasi besar, tapi return masa depannya bisa nendang.
                        @endif
                    </p>
                </div>
                
                <div class="flex gap-3">
                    <a href="{{ route('quiz.risk-profile') }}" wire:navigate class="px-6 py-3 rounded-xl font-bold text-slate-700 dark:text-slate-300 bg-white dark:bg-dark-surface border border-slate-200 dark:border-dark-border hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors shadow-sm flex items-center gap-2">
                        <span class="material-symbols-rounded text-[20px]">refresh</span>
                        Ulangi Kuis
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Rekomendasi Alokasi -->
                <div class="lg:col-span-2 space-y-6 transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                    <div class="glass-card p-6 sm:p-8 rounded-3xl relative overflow-hidden">
                        <h3 class="font-display font-bold text-xl mb-6 text-slate-900 dark:text-white">Target Alokasi Ideal</h3>
                        
                        <!-- Visual Bar -->
                        <div class="w-full h-8 rounded-xl overflow-hidden flex mb-8 shadow-inner">
                            @foreach ($allocations as $index => $allocation)
                                @php
                                    $bgColors = [
                                        'bg-primary-500 shadow-glow-primary',
                                        'bg-accent-500 shadow-glow-accent',
                                        'bg-amber-500 shadow-glow-amber',
                                        'bg-rose-500',
                                        'bg-indigo-500'
                                    ];
                                    $bg = $bgColors[$index % count($bgColors)];
                                @endphp
                                <div class="{{ $bg }} h-full flex items-center justify-center text-xs font-bold text-white transition-all hover:brightness-110" style="width: {{ $allocation['percentage'] }}%">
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
                                        ['text' => 'text-primary-600 dark:text-primary-400', 'bg' => 'bg-primary-100 dark:bg-primary-900/30', 'icon' => 'trending_up'],
                                        ['text' => 'text-accent-600 dark:text-accent-400', 'bg' => 'bg-accent-100 dark:bg-accent-900/30', 'icon' => 'pie_chart'],
                                        ['text' => 'text-amber-600 dark:text-amber-400', 'bg' => 'bg-amber-100 dark:bg-amber-900/30', 'icon' => 'account_balance'],
                                        ['text' => 'text-rose-600 dark:text-rose-400', 'bg' => 'bg-rose-100 dark:bg-rose-900/30', 'icon' => 'show_chart'],
                                    ];
                                    $c = $colors[$index % count($colors)];
                                @endphp
                                <div class="flex items-center justify-between p-4 rounded-2xl bg-white/50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/50 hover:bg-white dark:hover:bg-slate-800 transition-colors group">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-xl {{ $c['bg'] }} flex items-center justify-center {{ $c['text'] }} transition-transform group-hover:scale-110">
                                            <span class="material-symbols-rounded">{{ $c['icon'] }}</span>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-900 dark:text-white">{{ $allocation['category'] }}</h4>
                                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                                @if ($allocation['code'] === 'pasar_uang') Risiko rendah, cair kapan aja
                                                @elseif ($allocation['code'] === 'obligasi') Risiko menengah, kupon stabil
                                                @else Risiko tinggi, potensi cuan besar
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right pl-4">
                                        <span class="font-display font-bold text-xl sm:text-2xl {{ $c['text'] }}">{{ $allocation['percentage'] }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Prediksi & AI Insight -->
                <div class="lg:col-span-1 space-y-6 transition-all duration-700 delay-200 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                    <!-- Insight Card -->
                    <div class="glass-card p-6 rounded-3xl bg-gradient-to-br from-primary-600 to-primary-900 text-white relative overflow-hidden shadow-lg shadow-primary-500/20 hover:shadow-primary-500/30 transition-shadow">
                        <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                        <h3 class="font-display font-bold text-lg mb-4 flex items-center gap-2">
                            <span class="material-symbols-rounded">auto_awesome</span>
                            AI Insight
                        </h3>
                        <p class="text-primary-100 text-sm leading-relaxed mb-6">
                            Berdasarkan tren pasar historis, portofolio ini cocok untuk mengalahkan inflasi tanpa membuatmu panik saat pasar turun. Siap untuk simulasi nyata?
                        </p>
                        
                        <a href="{{ route('simulation.start') }}" wire:navigate class="w-full inline-flex items-center justify-center px-6 py-3 rounded-xl font-bold text-primary-900 bg-white hover:bg-primary-50 transition-colors shadow-sm gap-2 group">
                            Mulai Simulasi
                            <span class="material-symbols-rounded text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </a>
                    </div>
                    
                    <!-- Chart visualizer -->
                    <div class="glass-card p-5 sm:p-6 rounded-3xl block w-full">
                        <h3 class="font-bold text-slate-900 dark:text-white mb-4 text-center text-base sm:text-lg">Distribusi Visual</h3>
                        <div class="relative w-full max-w-[180px] xs:max-w-[200px] sm:max-w-[220px] mx-auto aspect-square" wire:ignore>
                            <canvas id="allocationChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Chart.js Integration via Vite bundle --}}
            <script>
                (function() {
                    const renderChart = () => {
                        const canvas = document.getElementById('allocationChart');
                        if (!canvas || typeof Chart === 'undefined') return;

                        const existingChart = Chart.getChart(canvas);
                        if (existingChart) {
                            existingChart.destroy();
                        }

                        const ctx = canvas.getContext('2d');
                        const style = getComputedStyle(document.documentElement);

                        const brandColor = style.getPropertyValue('--color-brand-500').trim() || '#6366f1';
                        const growthColor = style.getPropertyValue('--color-growth-500').trim() || '#22c55e';
                        const riskColor = style.getPropertyValue('--color-risk-500').trim() || '#f59e0b';
                        const textColor = style.getPropertyValue('--color-text-primary').trim() || '#0f172a';

                        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
                        Chart.defaults.color = textColor;

                        new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: @json(array_column($allocations, 'category')),
                                datasets: [{
                                    data: @json(array_column($allocations, 'percentage')),
                                    backgroundColor: [
                                        brandColor,
                                        growthColor,
                                        riskColor,
                                        '#f43f5e',
                                        '#8b5cf6'
                                    ],
                                    borderWidth: 0,
                                    hoverOffset: 4,
                                    borderRadius: 4,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                cutout: '75%',
                                plugins: {
                                    legend: {
                                        display: false
                                    },
                                    tooltip: {
                                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                                        titleFont: { size: 12, weight: 'bold' },
                                        bodyFont: { size: 12 },
                                        padding: 8,
                                        cornerRadius: 8,
                                        callbacks: {
                                            label: function(context) {
                                                return ' ' + context.label + ': ' + context.parsed + '%';
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    };

                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', renderChart);
                    } else {
                        renderChart();
                    }
                    document.addEventListener('livewire:navigated', renderChart);
                })();
            </script>
        @endif
    </div>
</div>
