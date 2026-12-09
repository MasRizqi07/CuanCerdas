<div class="py-4 sm:py-6">
    <div class="max-w-5xl mx-auto space-y-6 sm:space-y-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="font-display heading-page font-bold text-slate-900 dark:text-white mb-1.5">
                    Arus Kas &amp; Transaksi Virtual
                </h1>
                <p class="text-xs sm:text-sm font-medium text-slate-600 dark:text-slate-400">
                    Simulasikan top-up modal (DCA) atau penarikan dana virtual dan pantau seluruh riwayat transaksi.
                </p>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <button type="button" wire:click="exportTransactionsCsv" wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg text-sm font-bold bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 border border-primary-200 dark:border-primary-800 hover:bg-primary-100 dark:hover:bg-primary-900/50 transition-colors gap-2 disabled:opacity-50">
                    <span class="material-symbols-rounded text-[18px]" aria-hidden="true">download</span>
                    <span wire:loading.remove wire:target="exportTransactionsCsv">Unduh CSV</span>
                    <span wire:loading wire:target="exportTransactionsCsv">Menyiapkan...</span>
                </button>
                <a href="{{ route('simulation.dashboard') }}" wire:navigate
                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg text-sm font-bold bg-white dark:bg-dark-surface border border-slate-300 dark:border-white/15 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors gap-2">
                    <span class="material-symbols-rounded text-[18px]" aria-hidden="true">arrow_back</span>
                    Dashboard Portofolio
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="surface-card p-4 sm:p-5 rounded-xl">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Nilai Portofolio</p>
                <p class="font-display font-extrabold text-base sm:text-xl tabular-nums text-slate-900 dark:text-white break-words">
                    Rp {{ number_format($currentValue, 0, ',', '.') }}
                </p>
            </div>
            <div class="surface-card p-4 sm:p-5 rounded-xl">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Total Setoran</p>
                <p class="font-display font-extrabold text-base sm:text-xl tabular-nums text-accent-700 dark:text-accent-400 break-words">
                    Rp {{ number_format($summary['total_in'], 0, ',', '.') }}
                </p>
            </div>
            <div class="surface-card p-4 sm:p-5 rounded-xl">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Total Penarikan</p>
                <p class="font-display font-extrabold text-base sm:text-xl tabular-nums text-risk-600 dark:text-risk-400 break-words">
                    Rp {{ number_format($summary['total_out'], 0, ',', '.') }}
                </p>
            </div>
            <div class="surface-card p-4 sm:p-5 rounded-xl">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Modal Bersih</p>
                <p class="font-display font-extrabold text-base sm:text-xl tabular-nums text-slate-900 dark:text-white break-words">
                    Rp {{ number_format($summary['net_capital'], 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-start">
            <div class="lg:col-span-5 surface-card p-5 sm:p-7 rounded-2xl">
                <div class="grid grid-cols-2 gap-1 p-1 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-white/10 mb-6" role="group" aria-label="Jenis transaksi virtual">
                    <button type="button" wire:click="switchTab('top_up')"
                            aria-pressed="{{ $activeTab === 'top_up' ? 'true' : 'false' }}"
                            class="min-h-[44px] py-2 px-3 rounded-lg text-xs sm:text-sm font-bold transition-colors {{ $activeTab === 'top_up' ? 'bg-white dark:bg-dark-surface text-primary-700 dark:text-primary-300 shadow-sm' : 'text-slate-700 dark:text-slate-300' }}">
                        + Top Up Virtual
                    </button>
                    <button type="button" wire:click="switchTab('withdrawal')"
                            aria-pressed="{{ $activeTab === 'withdrawal' ? 'true' : 'false' }}"
                            class="min-h-[44px] py-2 px-3 rounded-lg text-xs sm:text-sm font-bold transition-colors {{ $activeTab === 'withdrawal' ? 'bg-white dark:bg-dark-surface text-risk-700 dark:text-risk-400 shadow-sm' : 'text-slate-700 dark:text-slate-300' }}">
                        - Tarik Dana
                    </button>
                </div>

                @if (session()->has('success'))
                    <div role="status" class="mb-5 p-3.5 rounded-xl bg-accent-50 dark:bg-accent-900/20 text-accent-700 dark:text-accent-300 border border-accent-200 dark:border-accent-800 text-xs sm:text-sm font-bold flex items-center gap-2">
                        <span class="material-symbols-rounded text-[18px] shrink-0" aria-hidden="true">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div role="alert" class="mb-5 p-3.5 rounded-xl bg-risk-50 dark:bg-risk-900/20 text-risk-700 dark:text-risk-400 border border-risk-200 dark:border-risk-800 text-xs sm:text-sm font-bold flex items-center gap-2">
                        <span class="material-symbols-rounded text-[18px] shrink-0" aria-hidden="true">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form wire:submit="submitCashflow" class="space-y-5">
                    <div>
                        <label for="cashflowAmount" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-2">
                            {{ $activeTab === 'top_up' ? 'Nominal Top Up Virtual (Rp)' : 'Nominal Penarikan Virtual (Rp)' }}
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center font-bold text-slate-600 dark:text-slate-400 text-sm" aria-hidden="true">Rp</span>
                            <input
                                type="number"
                                id="cashflowAmount"
                                wire:model="amount"
                                min="{{ $activeTab === 'top_up' ? 100000 : 50000 }}"
                                step="10000"
                                class="w-full min-h-[48px] pl-11 pr-4 py-3 rounded-lg font-bold text-base tabular-nums bg-white dark:bg-dark-bg border-2 border-slate-200 dark:border-white/15 focus:border-primary-600 text-slate-900 dark:text-white"
                            >
                        </div>

                        @if ($activeTab === 'top_up')
                            <div class="flex flex-wrap gap-2 mt-3">
                                @foreach ([100000 => 'Rp 100rb', 500000 => 'Rp 500rb', 1000000 => 'Rp 1 Jt', 5000000 => 'Rp 5 Jt'] as $val => $lbl)
                                    <button wire:key="topup-preset-{{ $val }}" type="button" wire:click="$set('amount', {{ $val }})"
                                            class="min-h-[44px] px-3 py-1.5 rounded-lg text-xs font-bold tabular-nums border transition-colors {{ (int) $amount === $val ? 'bg-primary-600 text-white border-primary-600' : 'bg-slate-100 dark:bg-white/5 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-white/10 hover:border-primary-500' }}">
                                        {{ $lbl }}
                                    </button>
                                @endforeach
                            </div>
                        @else
                            <div class="flex flex-wrap gap-2 mt-3">
                                @foreach ([25 => '25%', 50 => '50%', 75 => '75%', 100 => 'Maks'] as $pct => $lbl)
                                    <button wire:key="withdraw-preset-{{ $pct }}" type="button" wire:click="setWithdrawPercentage({{ $pct }})"
                                            class="min-h-[44px] px-3.5 py-1.5 rounded-lg text-xs font-bold tabular-nums bg-slate-100 dark:bg-white/5 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-white/10 hover:border-risk-600">
                                        {{ $lbl }}
                                    </button>
                                @endforeach
                            </div>
                            <p class="mt-2 text-xs text-slate-600 dark:text-slate-400 tabular-nums">
                                Maksimal penarikan: Rp {{ number_format(max(0, floor($currentValue - 100000)), 0, ',', '.') }} (sisa min. Rp 100.000)
                            </p>
                        @endif

                        @error('amount')
                            <p class="mt-2 text-xs font-bold text-risk-700 dark:text-risk-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cashflowNote" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-2">
                            Catatan (Opsional)
                        </label>
                        <input
                            type="text"
                            id="cashflowNote"
                            wire:model="note"
                            maxlength="120"
                            placeholder="{{ $activeTab === 'top_up' ? 'Contoh: DCA gajian bulan ini' : 'Contoh: Simulasi ambil profit' }}"
                            class="w-full min-h-[48px] px-4 py-3 rounded-lg text-sm bg-white dark:bg-dark-bg border-2 border-slate-200 dark:border-white/15 focus:border-primary-600 text-slate-900 dark:text-white"
                        >
                        @error('note')
                            <p class="mt-1.5 text-xs font-bold text-risk-700 dark:text-risk-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" wire:loading.attr="disabled"
                            class="w-full min-h-[48px] py-3 rounded-lg font-bold text-white transition-colors flex items-center justify-center gap-2 disabled:opacity-50 {{ $activeTab === 'top_up' ? 'bg-primary-600 hover:bg-primary-700' : 'bg-risk-600 hover:bg-risk-700' }}">
                        <span wire:loading.remove wire:target="submitCashflow">
                            {{ $activeTab === 'top_up' ? 'Konfirmasi Top Up Virtual' : 'Konfirmasi Penarikan Virtual' }}
                        </span>
                        <span wire:loading wire:target="submitCashflow" class="flex items-center gap-2">
                            <span class="material-symbols-rounded animate-spin text-[18px]" aria-hidden="true">refresh</span>
                            Memproses...
                        </span>
                    </button>

                    <p class="text-xs text-center text-slate-600 dark:text-slate-400">
                        100% transaksi virtual untuk simulasi edukasi, bukan dana riil.
                    </p>
                </form>
            </div>

            <div class="lg:col-span-7 surface-card rounded-2xl overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-200 dark:border-white/10 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">Riwayat Transaksi</h2>
                        <span wire:loading wire:target="setFilter" class="text-xs font-semibold text-primary-700 dark:text-primary-300">Memuat...</span>
                    </div>
                    <div class="flex flex-wrap gap-2 text-xs font-bold" role="group" aria-label="Filter riwayat transaksi">
                        @foreach (['all' => 'Semua', 'initial_deposit' => 'Modal Awal', 'top_up' => 'Top Up', 'withdrawal' => 'Penarikan'] as $key => $label)
                            <button wire:key="tx-filter-{{ $key }}" type="button" wire:click="setFilter('{{ $key }}')"
                                    aria-pressed="{{ $filterType === $key ? 'true' : 'false' }}"
                                    class="min-h-[44px] px-3 py-1.5 rounded-lg transition-colors {{ $filterType === $key ? 'bg-primary-600 text-white' : 'bg-slate-100 dark:bg-white/5 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-white/10' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                @if ($transactions->isEmpty())
                    <div class="p-10 text-center">
                        <span class="material-symbols-rounded text-4xl text-slate-500 dark:text-slate-400 mb-2" aria-hidden="true">receipt_long</span>
                        <p class="font-bold text-slate-800 dark:text-slate-200">Belum ada transaksi di kategori ini</p>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">Gunakan formulir di samping untuk mencatat top-up atau penarikan virtual.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-200 dark:divide-white/10">
                        @foreach ($transactions as $tx)
                            @php
                                $isWithdraw = $tx->type === \App\Models\PortfolioTransaction::TYPE_WITHDRAWAL;
                                $isInitial = $tx->type === \App\Models\PortfolioTransaction::TYPE_INITIAL_DEPOSIT;
                                $label = $isInitial ? 'Modal Awal' : ($isWithdraw ? 'Penarikan Virtual' : 'Top Up Virtual');
                                $icon = $isInitial ? 'flag' : ($isWithdraw ? 'arrow_upward' : 'arrow_downward');
                                $badgeClass = $isWithdraw
                                    ? 'bg-risk-100 dark:bg-risk-900/30 text-risk-700 dark:text-risk-400'
                                    : ($isInitial ? 'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300' : 'bg-accent-100 dark:bg-accent-900/30 text-accent-700 dark:text-accent-400');
                            @endphp
                            <div wire:key="tx-item-{{ $tx->id }}" class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50 dark:hover:bg-white/5 transition-colors">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 {{ $badgeClass }}">
                                        <span class="material-symbols-rounded text-[20px]" aria-hidden="true">{{ $icon }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-sm text-slate-900 dark:text-white">{{ $label }}</p>
                                        <p class="text-xs text-slate-600 dark:text-slate-400 truncate">
                                            {{ \Carbon\Carbon::parse($tx->occurred_at)->locale('id')->translatedFormat('d M Y, H:i') }}
                                            @if ($tx->note)
                                                · {{ $tx->note }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="text-left sm:text-right shrink-0">
                                    <p class="font-display font-bold tabular-nums text-sm sm:text-base {{ $isWithdraw ? 'text-risk-600 dark:text-risk-400' : 'text-accent-700 dark:text-accent-400' }}">
                                        {{ $isWithdraw ? '-' : '+' }}Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 tabular-nums">
                                        Saldo: Rp {{ number_format((float) $tx->balance_after, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($transactions->hasPages())
                        <div class="p-4 border-t border-slate-200 dark:border-white/10">
                            {{ $transactions->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
