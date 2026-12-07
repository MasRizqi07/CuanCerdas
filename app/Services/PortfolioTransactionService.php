<?php

namespace App\Services;

use App\Models\PortfolioAllocation;
use App\Models\PortfolioTransaction;
use App\Models\VirtualPortfolio;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PortfolioTransactionService
{
    public function __construct(
        private PortfolioValuationService $valuationService,
        private BadgeAwardService $badgeService,
        private LeaderboardService $leaderboardService,
    ) {}

    /**
     * Ensure an initial deposit transaction exists for the portfolio (idempotent backfill).
     */
    public function ensureInitialTransaction(VirtualPortfolio $portfolio): void
    {
        if ($portfolio->transactions()->exists()) {
            return;
        }

        PortfolioTransaction::create([
            'portfolio_id' => $portfolio->id,
            'type' => PortfolioTransaction::TYPE_INITIAL_DEPOSIT,
            'amount' => (float) $portfolio->initial_balance,
            'balance_after' => (float) $portfolio->initial_balance,
            'note' => 'Modal awal simulasi portofolio',
            'occurred_at' => $portfolio->created_at ?? now(),
        ]);

        if ($portfolio->net_contributed === null) {
            $portfolio->forceFill(['net_contributed' => (float) $portfolio->initial_balance])->save();
        }
    }

    /**
     * Add virtual capital to an active portfolio according to its allocation split.
     *
     * @throws \InvalidArgumentException
     */
    public function topUp(VirtualPortfolio $portfolio, float $amount, ?string $note = null): PortfolioTransaction
    {
        $amount = round($amount, 2);

        if ($amount < 100000 || $amount > 50000000) {
            throw new \InvalidArgumentException('Nominal top-up virtual harus antara Rp 100.000 hingga Rp 50.000.000.');
        }

        $transaction = DB::transaction(function () use ($portfolio, $amount, $note): PortfolioTransaction {
            /** @var VirtualPortfolio $locked */
            $locked = VirtualPortfolio::with('allocations')
                ->where('id', $portfolio->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureInitialTransaction($locked);
            $today = Carbon::today();

            $currentValue = $this->resolveCurrentValue($locked, $today);
            $multipliers = $this->resolveMultipliers($locked, $today);

            foreach ($locked->allocations as $allocation) {
                $categoryAmount = ($amount * (float) $allocation->percentage) / 100;
                $multiplier = $multipliers[(int) $allocation->asset_category_id] ?? 1.0;
                $scaledAddition = $multiplier > 0 ? ($categoryAmount / $multiplier) : $categoryAmount;

                $allocation->forceFill([
                    'amount_invested' => round((float) $allocation->amount_invested + $scaledAddition, 2),
                ])->save();
            }

            $newCapital = round($locked->effectiveCapital() + $amount, 2);
            $locked->forceFill(['net_contributed' => $newCapital])->save();

            $this->valuationService->invalidateDateCache($locked, $today);

            return PortfolioTransaction::create([
                'portfolio_id' => $locked->id,
                'type' => PortfolioTransaction::TYPE_TOP_UP,
                'amount' => $amount,
                'balance_after' => round($currentValue + $amount, 2),
                'note' => $note ?: 'Top-up saldo virtual',
                'occurred_at' => now(),
            ]);
        });

        if ($portfolio->user) {
            $this->badgeService->award($portfolio->user, 'active_investor');
        }

        $this->leaderboardService->clearCache();

        return $transaction;
    }

    /**
     * Simulate a virtual withdrawal while keeping minimum Rp 100.000 active simulation balance.
     *
     * @throws \InvalidArgumentException
     */
    public function withdraw(VirtualPortfolio $portfolio, float $amount, ?string $note = null): PortfolioTransaction
    {
        $amount = round($amount, 2);

        if ($amount < 50000) {
            throw new \InvalidArgumentException('Minimal penarikan dana virtual adalah Rp 50.000.');
        }

        $transaction = DB::transaction(function () use ($portfolio, $amount, $note): PortfolioTransaction {
            /** @var VirtualPortfolio $locked */
            $locked = VirtualPortfolio::with('allocations')
                ->where('id', $portfolio->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureInitialTransaction($locked);
            $today = Carbon::today();
            $currentValue = $this->resolveCurrentValue($locked, $today);

            if ($amount > $currentValue) {
                throw new \InvalidArgumentException('Nominal penarikan melebihi nilai portofolio saat ini.');
            }

            $remainingValue = round($currentValue - $amount, 2);

            if ($remainingValue < 100000) {
                $maxWithdraw = max(0, floor($currentValue - 100000));

                throw new \InvalidArgumentException(
                    'Sisa saldo simulasi minimal Rp 100.000. Maksimal penarikan saat ini: Rp '.number_format($maxWithdraw, 0, ',', '.').'.'
                );
            }

            $ratio = $currentValue > 0 ? ($remainingValue / $currentValue) : 1.0;

            /** @var PortfolioAllocation $allocation */
            foreach ($locked->allocations as $allocation) {
                $allocation->forceFill([
                    'amount_invested' => round((float) $allocation->amount_invested * $ratio, 2),
                ])->save();
            }

            $locked->forceFill([
                'net_contributed' => round($locked->effectiveCapital() * $ratio, 2),
            ])->save();

            $this->valuationService->invalidateDateCache($locked, $today);

            return PortfolioTransaction::create([
                'portfolio_id' => $locked->id,
                'type' => PortfolioTransaction::TYPE_WITHDRAWAL,
                'amount' => $amount,
                'balance_after' => $remainingValue,
                'note' => $note ?: 'Penarikan dana virtual',
                'occurred_at' => now(),
            ]);
        });

        if ($portfolio->user) {
            $this->badgeService->award($portfolio->user, 'active_investor');
        }

        $this->leaderboardService->clearCache();

        return $transaction;
    }

    /**
     * Summarize portfolio transaction flows.
     *
     * @return array{total_in: float, total_out: float, net_capital: float, count: int}
     */
    public function summarize(VirtualPortfolio $portfolio): array
    {
        $this->ensureInitialTransaction($portfolio);

        $totalIn = (float) $portfolio->transactions()
            ->whereIn('type', [PortfolioTransaction::TYPE_INITIAL_DEPOSIT, PortfolioTransaction::TYPE_TOP_UP])
            ->sum('amount');

        $totalOut = (float) $portfolio->transactions()
            ->where('type', PortfolioTransaction::TYPE_WITHDRAWAL)
            ->sum('amount');

        return [
            'total_in' => round($totalIn, 2),
            'total_out' => round($totalOut, 2),
            'net_capital' => round($portfolio->effectiveCapital(), 2),
            'count' => $portfolio->transactions()->count(),
        ];
    }

    private function resolveCurrentValue(VirtualPortfolio $portfolio, Carbon $date): float
    {
        try {
            if ($portfolio->allocations->isEmpty()) {
                return $portfolio->effectiveCapital();
            }

            return (float) $this->valuationService->valueOnDate($portfolio, $date)['value'];
        } catch (\RuntimeException) {
            return $portfolio->effectiveCapital();
        }
    }

    /**
     * @return array<int, float>
     */
    private function resolveMultipliers(VirtualPortfolio $portfolio, Carbon $date): array
    {
        try {
            if ($portfolio->allocations->isEmpty()) {
                return [];
            }

            return $this->valuationService->currentNavMultipliers($portfolio, $date);
        } catch (\RuntimeException) {
            return [];
        }
    }
}
