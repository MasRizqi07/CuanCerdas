<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass-card p-5 xs:p-6 sm:p-10 rounded-3xl relative overflow-hidden transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            <!-- Decorative blur -->
            <div class="absolute -top-20 -right-20 w-48 h-48 rounded-full bg-primary-500/20 blur-3xl pointer-events-none"></div>

            <div class="text-center mb-6 sm:mb-10 relative z-10">
                <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-full mb-4 sm:mb-6 bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 shadow-inner">
                    <span class="material-symbols-rounded text-3xl sm:text-4xl">account_balance_wallet</span>
                </div>
                <h1 class="font-display text-2xl xs:text-3xl sm:text-4xl font-bold mb-2 sm:mb-3 text-slate-900 dark:text-white">
                    Mulai Simulasi Portofolio
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium leading-relaxed">
                    Yuk latihan investasi! Tentukan modal awal virtual lo. Tenang, ini bukan uang beneran kok.
                </p>
            </div>

            @if (session()->has('error'))
                <div class="mb-6 p-4 rounded-2xl flex items-center shadow-sm bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-900/50">
                    <span class="material-symbols-rounded mr-3 flex-shrink-0">error</span>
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
                               placeholder="1.000.000">
                    </div>
                    @error('initialBalance')
                        <p class="mt-2 text-xs sm:text-sm font-bold text-red-500 flex items-center gap-1">
                            <span class="material-symbols-rounded text-[16px]">cancel</span>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2.5 text-xs font-medium text-slate-500 flex items-center gap-1">
                        <span class="material-symbols-rounded text-[14px]">info</span>
                        Min: Rp 100.000, Max: Rp 100.000.000
                    </p>
                </div>

                <div class="pt-4 sm:pt-6">
                    <button wire:click="start" wire:loading.attr="disabled" class="w-full py-3.5 sm:py-4 rounded-2xl font-bold text-white text-base sm:text-lg transition-all shadow-md flex items-center justify-center gap-2 group bg-primary-600 hover:bg-primary-500 hover:shadow-glow-primary hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                        <span wire:loading.remove class="flex items-center gap-2">
                            Mulai Simulasi
                            <span class="material-symbols-rounded group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </span>
                        <span wire:loading class="flex items-center gap-2">
                            <span class="material-symbols-rounded animate-spin">refresh</span>
                            Memproses...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
