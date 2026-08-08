<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if (!$hasData)
            {{-- Error state: US-C1 AC2 --}}
            <div class="p-8 rounded-3xl text-center glass transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'" style="box-shadow: var(--shadow-md);">
                <div class="text-5xl mb-4">⚠️</div>
                <p class="text-xl font-bold" style="color: var(--color-negative);">Rekomendasi belum tersedia</p>
                <p class="mt-2 text-base font-medium" style="color: var(--color-text-secondary);">Data alokasi untuk profil lo belum dikonfigurasi. Hubungi tim support.</p>
            </div>
        @else
            {{-- Profile Badge --}}
            <div class="text-center mb-10 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                <div class="inline-flex items-center px-6 py-2 rounded-full text-sm font-extrabold mb-6 shadow-sm uppercase tracking-wider"
                     style="background-color: var(--color-brand-50); color: var(--color-interactive-primary); border: 1px solid var(--color-brand-200);">
                    Profil Lo: {{ ucfirst($profileType) }}
                </div>
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4 leading-tight" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                    Rekomendasi Alokasi Aset 📊
                </h1>
                <p class="text-lg font-medium max-w-2xl mx-auto leading-relaxed" style="color: var(--color-text-secondary);">
                    @if ($profileType === 'konservatif')
                        Lo lebih nyaman dengan stabilitas. Alokasi ini fokus ke instrumen rendah risiko biar tidur lo nyenyak dan uang lo aman dari badai pasar.
                    @elseif ($profileType === 'moderat')
                        Lo cari keseimbangan antara aman dan cuan. Alokasi ini nyebar merata supaya portofolio lo stabil tapi tetap punya ruang buat tumbuh.
                    @else
                        Lo siap hadapi badai demi potensi cuan maksimal! Alokasi ini berat ke saham — fluktuasi besar, tapi return masa depannya bisa nendang.
                    @endif
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
                {{-- Left: Allocation Cards --}}
                <div class="space-y-4 transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                    @foreach ($allocations as $index => $allocation)
                        @php $delay = ($index * 100) + 200; @endphp
                        <div class="p-6 rounded-3xl flex items-center justify-between glass transition-all hover:scale-[1.02] hover:-translate-y-1" style="box-shadow: var(--shadow-md); transition-delay: {{ $delay }}ms;">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl shadow-sm"
                                     style="background-color: {{ $allocation['code'] === 'pasar_uang' ? 'var(--color-brand-50)' : ($allocation['code'] === 'obligasi' ? 'var(--color-growth-100)' : 'var(--color-risk-100)') }};">
                                    @if ($allocation['code'] === 'pasar_uang') 🏦
                                    @elseif ($allocation['code'] === 'obligasi') 📜
                                    @else 📈
                                    @endif
                                </div>
                                <div>
                                    <p class="font-extrabold text-lg" style="color: var(--color-text-primary);">{{ $allocation['category'] }}</p>
                                    <p class="text-sm font-medium mt-1" style="color: var(--color-text-secondary);">
                                        @if ($allocation['code'] === 'pasar_uang') Risiko rendah, cair kapan aja
                                        @elseif ($allocation['code'] === 'obligasi') Risiko menengah, kupon stabil
                                        @else Risiko tinggi, potensi cuan besar
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="text-right pl-4">
                                <p class="text-3xl font-extrabold tabular-nums" style="color: var(--color-interactive-primary); font-family: var(--font-heading);">
                                    {{ $allocation['percentage'] }}%
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Right: Pie Chart --}}
                <div class="p-6 sm:p-8 rounded-3xl glass transition-all duration-700 delay-300 transform flex flex-col justify-center" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'" style="box-shadow: var(--shadow-lg);">
                    <h2 class="text-xl font-bold mb-6 text-center" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                        Visualisasi Portofolio
                    </h2>
                    <div class="max-w-xs mx-auto w-full relative">
                        <canvas id="allocationChart"></canvas>
                        <!-- Center text for doughnut chart -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-sm font-bold text-gray-500 uppercase tracking-wider">Total</span>
                            <span class="text-2xl font-extrabold text-gray-900">100%</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center transition-all duration-700 delay-500 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                <a href="{{ route('quiz.risk-profile') }}" wire:navigate
                   class="px-8 py-4 rounded-2xl text-center font-bold transition-all hover:bg-brand-50"
                   style="border: 2px solid var(--color-interactive-primary); color: var(--color-interactive-primary);">
                    Ulangi Kuis
                </a>
                <a href="{{ route('simulation.start') }}" wire:navigate
                   class="px-8 py-4 rounded-2xl text-center font-extrabold text-white transition-all hover:-translate-y-1 hover:scale-105"
                   style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                    Mulai Simulasi Portofolio →
                </a>
            </div>

            {{-- Chart.js --}}
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('livewire:initialized', () => {
                    const ctx = document.getElementById('allocationChart').getContext('2d');
                    const style = getComputedStyle(document.documentElement);

                    // Grab tokens
                    const brandColor = style.getPropertyValue('--color-brand-500').trim() || '#6366f1';
                    const growthColor = style.getPropertyValue('--color-growth-500').trim() || '#10b981';
                    const riskColor = style.getPropertyValue('--color-risk-500').trim() || '#f43f5e';
                    const textColor = style.getPropertyValue('--color-text-primary').trim() || '#0f172a';

                    // Ensure font is loaded for chart
                    Chart.defaults.font.family = "'Inter', sans-serif";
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
                                ],
                                borderWidth: 0,
                                hoverOffset: 12,
                                borderRadius: 4, // Modern rounded slices
                            }]
                        },
                        options: {
                            responsive: true,
                            cutout: '70%', // Make it a thin ring
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        padding: 24,
                                        usePointStyle: true,
                                        pointStyle: 'circle',
                                        font: { size: 13, weight: 'bold' }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                                    titleFont: { size: 14, weight: 'bold', family: 'Plus Jakarta Sans' },
                                    bodyFont: { size: 14 },
                                    padding: 12,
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
                });
            </script>

            {{-- sr-only data table for accessibility --}}
            <table class="sr-only">
                <caption>Alokasi aset rekomendasi profil {{ ucfirst($profileType) }}</caption>
                <thead><tr><th>Kategori Aset</th><th>Persentase</th></tr></thead>
                <tbody>
                    @foreach ($allocations as $a)
                        <tr><td>{{ $a['category'] }}</td><td>{{ $a['percentage'] }}%</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
