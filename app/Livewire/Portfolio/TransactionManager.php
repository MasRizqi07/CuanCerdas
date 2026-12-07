<?php

namespace App\Livewire\Portfolio;

use App\Models\VirtualPortfolio;
use App\Services\PortfolioTransactionService;
use App\Services\PortfolioValuationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionManager extends Component
{
    use WithPagination;

    public VirtualPortfolio $portfolio;

    public string $activeTab = 'top_up';

    /** @var int|float|string|null */
    public $amount = 500000;

    public string $note = '';

    public string $filterType = 'all';

    public float $currentValue = 0.0;

    public array $summary = [
        'total_in' => 0.0,
        'total_out' => 0.0,
        'net_capital' => 0.0,
        'count' => 0,
    ];

    public function mount(
        PortfolioTransactionService $transactionService,
        PortfolioValuationService $valuationService,
    ): void {
        $user = auth()->user();

        if (! $user->virtualPortfolio) {
            $this->redirect(route('simulation.start'), navigate: true);

            return;
        }

        $this->portfolio = $user->virtualPortfolio->load('allocations');
        $transactionService->ensureInitialTransaction($this->portfolio);
        $this->refreshStats($transactionService, $valuationService);
    }

    public function switchTab(string $tab): void
    {
        if (! in_array($tab, ['top_up', 'withdrawal'], true)) {
            return;
        }

        $this->activeTab = $tab;
        $this->amount = $tab === 'top_up' ? 500000 : 100000;
        $this->resetValidation();
    }

    public function setFilter(string $type): void
    {
        if (! in_array($type, ['all', 'initial_deposit', 'top_up', 'withdrawal'], true)) {
            return;
        }

        $this->filterType = $type;
        $this->resetPage();
    }

    public function setWithdrawPercentage(int $percentage): void
    {
        $maxWithdrawable = max(0, (int) floor($this->currentValue - 100000));

        if ($maxWithdrawable < 50000) {
            $this->amount = 0;

            return;
        }

        $computed = (int) floor(($maxWithdrawable * $percentage) / 100);
        $this->amount = max(50000, $computed);
    }

    public function submitCashflow(
        PortfolioTransactionService $transactionService,
        PortfolioValuationService $valuationService,
    ): void {
        $rateKey = 'tx:'.auth()->id();

        if (RateLimiter::tooManyAttempts($rateKey, 20)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $msg = "Terlalu banyak transaksi. Coba lagi dalam {$seconds} detik.";
            session()->flash('error', $msg);
            $this->dispatch('notify', type: 'error', message: $msg);

            return;
        }

        RateLimiter::hit($rateKey, 60);

        $minRule = $this->activeTab === 'top_up' ? 100000 : 50000;
        $maxRule = $this->activeTab === 'top_up' ? 50000000 : 100000000;

        $this->validate([
            'amount' => "required|numeric|min:{$minRule}|max:{$maxRule}",
            'note' => 'nullable|string|max:120',
        ], [
            'amount.required' => 'Nominal wajib diisi.',
            'amount.numeric' => 'Nominal harus berupa angka.',
            'amount.min' => 'Nominal minimal Rp '.number_format($minRule, 0, ',', '.').'.',
            'amount.max' => 'Nominal maksimal Rp '.number_format($maxRule, 0, ',', '.').'.',
            'note.max' => 'Catatan maksimal 120 karakter.',
        ]);

        try {
            $numericAmount = (float) $this->amount;
            $cleanNote = trim($this->note) !== '' ? trim($this->note) : null;

            if ($this->activeTab === 'top_up') {
                $transactionService->topUp($this->portfolio, $numericAmount, $cleanNote);
                $msg = 'Top-up virtual Rp '.number_format($numericAmount, 0, ',', '.').' berhasil dicatat!';
            } else {
                $transactionService->withdraw($this->portfolio, $numericAmount, $cleanNote);
                $msg = 'Penarikan dana virtual Rp '.number_format($numericAmount, 0, ',', '.').' berhasil dicatat!';
            }

            $this->portfolio->refresh()->load('allocations');
            $this->refreshStats($transactionService, $valuationService);
            $this->note = '';
            $this->resetPage();

            session()->flash('success', $msg);
            $this->dispatch('notify', type: 'success', message: $msg);
        } catch (\InvalidArgumentException $e) {
            $this->addError('amount', $e->getMessage());
            $this->dispatch('notify', type: 'error', message: $e->getMessage());
        }
    }

    public function exportTransactionsCsv(): StreamedResponse
    {
        $transactions = $this->portfolio->transactions()
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->get();

        $fileName = 'cuancerdas-transaksi-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($transactions): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Tipe', 'Nominal (IDR)', 'Saldo Setelah (IDR)', 'Catatan']);

            foreach ($transactions as $tx) {
                fputcsv($handle, [
                    Carbon::parse($tx->occurred_at)->format('Y-m-d H:i:s'),
                    $tx->type,
                    number_format((float) $tx->amount, 2, '.', ''),
                    number_format((float) $tx->balance_after, 2, '.', ''),
                    $tx->note ?? '',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    public function render()
    {
        $query = $this->portfolio->transactions()
            ->orderByDesc('occurred_at')
            ->orderByDesc('id');

        if ($this->filterType !== 'all') {
            $query->where('type', $this->filterType);
        }

        return view('livewire.portfolio.transaction-manager', [
            'transactions' => $query->paginate(10),
        ])->layout('layouts.app');
    }

    private function refreshStats(
        PortfolioTransactionService $transactionService,
        PortfolioValuationService $valuationService,
    ): void {
        $this->summary = $transactionService->summarize($this->portfolio);

        try {
            $this->currentValue = $this->portfolio->allocations->isNotEmpty()
                ? (float) $valuationService->valueOnDate($this->portfolio, Carbon::today())['value']
                : $this->portfolio->effectiveCapital();
        } catch (\RuntimeException) {
            $this->currentValue = $this->portfolio->effectiveCapital();
        }
    }
}
