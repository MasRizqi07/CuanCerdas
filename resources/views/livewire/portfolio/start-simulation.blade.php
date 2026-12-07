<div class="py-4 sm:py-8">
    <div class="max-w-xl mx-auto">
        <div class="glass-card p-5 xs:p-6 sm:p-10 rounded-3xl relative overflow-hidden">
            <!-- Decorative blur -->
            <div class="absolute -top-20 -right-20 w-48 h-48 rounded-full bg-primary-500/20 blur-3xl pointer-events-none"></div>

            <div class="text-center mb-6 sm:mb-8 relative z-10">
                <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-full mb-4 sm:mb-5 bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 shadow-inner">
                    <span class="material-symbols-rounded text-3xl sm:text-4xl">account_balance_wallet</span>
                </div>
                <h1 class="font-display text-2xl xs:text-3xl sm:text-4xl font-bold mb-2 sm:mb-3 text-slate-900 dark:text-white">
                    Mulai Simulasi Portofolio
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium leading-relaxed">
                    Yuk latihan investasi! Tentukan modal awal virtual lo — simulasi mengikuti alokasi profil <span class="font-bold text-primary-600 dark:text-primary-400">{{ ucfirst(auth()->user()->riskProfile->profile_type ?? 'moderat') }}</span>.
                </p>
            </div>

            @if (session()->has('error'))
                <div class="mb-6 p-4 rounded-2xl flex items-center shadow-sm bg-risk-50 dark:bg-risk-900/20 text-risk-600 dark:text-risk-400 border border-risk-200 dark:border-risk-900/50">
                    <span class="material-symbols-rounded mr-3 shrink-0">error</span>
                    <span class="font-bold text-sm">{{ session('error') }}</span>
                </div>
            @endif

            <div class="space-y-6 relative z-10">
                <div>
                    <label for="initialBalance" class="block text-sm font-bold mb-2 sm:mb-3 text-slate-700 dark:text-slate-300">
                        Modal Awal (Rp)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-slate-500 font-bold text-sm sm:text-base">Rp</span>
                        </div>
                        <input type="number" wire:model="initialBalance" id="initialBalance" min="100000" max="100000000" step="100000"
                               class="w-full pl-12 pr-4 py-3.5 sm:py-4 rounded-2xl font-bold text-base sm:text-lg tabular-nums bg-white dark:bg-dark-surface border-2 border-slate-200 dark:border-dark-border focus:border-primary-500 dark:focus:border-primary-500 focus:ring focus:ring-primary-500/20 text-slate-900 dark:text-white transition-colors"
                               placeholder="1000000">
                    </div>

                    <div class="flex flex-wrap gap-2 mt-3">
                        @foreach ([500000 => 'Rp 500rb', 1000000 => 'Rp 1 Jt', 5000000 => 'Rp 5 Jt', 10000000 => 'Rp 10 Jt'] as $presetAmount => $presetLabel)
                            <button
                                type="button"
                                wire:click="$set('initialBalance', {{ $presetAmount }})"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold tabular-nums border transition-colors cursor-pointer {{ (int) $initialBalance === $presetAmount ? 'bg-primary-600 text-white border-primary-600' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-dark-border hover:border-primary-400' }}"
                            >
                                {{ $presetLabel }}
                            </button>
                        @endforeach
                    </div>

                    @error('initialBalance')
                        <p class="mt-2 text-xs sm:text-sm font-bold text-risk-600 dark:text-risk-400 flex items-center gap-1">
                            <span class="material-symbols-rounded text-[16px]">cancel</span>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2.5 text-xs font-medium text-slate-500 dark:text-slate-400 flex items-center gap-1">
                        <span class="material-symbols-rounded text-[14px]">info</span>
                        Min: Rp 100.000, Max: Rp 100.000.000
                    </p>
                </div>

                <div class="pt-2 sm:pt-4">
                    <button type="button" wire:click="start" wire:loading.attr="disabled" class="w-full py-3.5 sm:py-4 rounded-2xl font-bold text-white text-base sm:text-lg transition-all shadow-md flex items-center justify-center gap-2 group bg-primary-600 hover:bg-primary-500 hover:shadow-glow-primary disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                        <span wire:loading.remove wire:target="start" class="flex items-center gap-2">
                            Mulai Simulasi
                            <span class="material-symbols-rounded group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </span>
                        <span wire:loading wire:target="start" class="flex items-center gap-2">
                            <span class="material-symbols-rounded animate-spin">refresh</span>
                            Memproses...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
