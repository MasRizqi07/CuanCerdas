<div class="py-4 sm:py-8">
    <div class="max-w-xl mx-auto">
        <div class="surface-card p-5 xs:p-6 sm:p-10 rounded-2xl">
            <div class="text-center mb-6 sm:mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-xl mb-4 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300">
                    <span class="material-symbols-rounded text-3xl" aria-hidden="true">account_balance_wallet</span>
                </div>
                <h1 class="font-display heading-page font-bold mb-2 text-slate-900 dark:text-white">
                    Mulai Simulasi Portofolio
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 font-medium leading-relaxed">
                    Tentukan modal awal virtual untuk memulai latihan. Simulasi mengikuti alokasi profil <span class="font-bold text-primary-700 dark:text-primary-300">{{ ucfirst(auth()->user()->riskProfile->profile_type ?? 'moderat') }}</span>.
                </p>
            </div>

            @if (session()->has('error'))
                <div role="alert" class="mb-6 p-4 rounded-xl flex items-center bg-risk-50 dark:bg-risk-900/20 text-risk-700 dark:text-risk-400 border border-risk-200 dark:border-risk-900/50">
                    <span class="material-symbols-rounded mr-3 shrink-0" aria-hidden="true">error</span>
                    <span class="font-bold text-sm">{{ session('error') }}</span>
                </div>
            @endif

            <div class="space-y-6">
                <div>
                    <label for="initialBalance" class="block text-sm font-bold mb-2 text-slate-800 dark:text-slate-200">
                        Modal Awal (Rp)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none" aria-hidden="true">
                            <span class="text-slate-600 dark:text-slate-400 font-bold text-sm sm:text-base">Rp</span>
                        </div>
                        <input
                            type="number"
                            wire:model="initialBalance"
                            id="initialBalance"
                            min="100000"
                            max="100000000"
                            step="100000"
                            class="w-full min-h-[48px] pl-12 pr-4 py-3.5 rounded-lg font-bold text-base sm:text-lg tabular-nums bg-white dark:bg-dark-bg border-2 border-slate-200 dark:border-dark-border focus:border-primary-600 text-slate-900 dark:text-white transition-colors"
                            placeholder="1000000"
                        >
                    </div>

                    <div class="flex flex-wrap gap-2 mt-3">
                        @foreach ([500000 => 'Rp 500rb', 1000000 => 'Rp 1 Jt', 5000000 => 'Rp 5 Jt', 10000000 => 'Rp 10 Jt'] as $presetAmount => $presetLabel)
                            <button
                                wire:key="start-preset-{{ $presetAmount }}"
                                type="button"
                                wire:click="$set('initialBalance', {{ $presetAmount }})"
                                class="min-h-[44px] px-3.5 py-2 rounded-lg text-xs font-bold tabular-nums border transition-colors {{ (int) $initialBalance === $presetAmount ? 'bg-primary-600 text-white border-primary-600' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-dark-border hover:border-primary-500' }}"
                            >
                                {{ $presetLabel }}
                            </button>
                        @endforeach
                    </div>

                    @error('initialBalance')
                        <p class="mt-2 text-xs sm:text-sm font-bold text-risk-700 dark:text-risk-400 flex items-center gap-1">
                            <span class="material-symbols-rounded text-[16px]" aria-hidden="true">cancel</span>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2.5 text-xs font-medium text-slate-600 dark:text-slate-400 flex items-center gap-1">
                        <span class="material-symbols-rounded text-[15px]" aria-hidden="true">info</span>
                        Batas modal virtual: Rp 100.000 sampai Rp 100.000.000
                    </p>
                </div>

                <div class="pt-2">
                    <button
                        type="button"
                        wire:click="start"
                        wire:loading.attr="disabled"
                        class="w-full min-h-[48px] py-3.5 rounded-lg font-bold text-white text-base transition-colors flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 disabled:opacity-50"
                    >
                        <span wire:loading.remove wire:target="start">Mulai Simulasi</span>
                        <span wire:loading wire:target="start" class="flex items-center gap-2">
                            <span class="material-symbols-rounded animate-spin text-[18px]" aria-hidden="true">refresh</span>
                            Memproses...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
