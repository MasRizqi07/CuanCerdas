<?php

namespace App\Services;

use App\Models\HistoricalNav;
use App\Models\PortfolioAllocation;
use App\Models\PortfolioValueCache;
use App\Models\VirtualPortfolio;
use Carbon\Carbon;

class PortfolioValuationService
{
    private ?string $cachedAnchorDate = null;

    /**
     * Compute or retrieve cached portfolio valuation for a given real date.
     *
     * @return array{value: float, is_clamped: bool, clamped_to: ?string}
     */
    public function valueOnDate(VirtualPortfolio $portfolio, Carbon $realDate): array
    {
        $portfolio->loadMissing('allocations');
        $dateStr = $realDate->toDateString();

        $cached = $portfolio->valueCache()->where('date', $dateStr)->first();

        if ($cached) {
            return [
                'value' => (float) $cached->computed_value,
                'is_clamped' => (bool) $cached->is_clamped,
                'clamped_to' => $cached->is_clamped ? $this->latestAvailableDate($portfolio) : null,
            ];
        }

        $simulatedDate = $this->toSimulatedDate($portfolio, $realDate);
        $navSeriesByCategory = $this->loadNavSeriesForPortfolio($portfolio);
        $result = $this->computeValueFromSeries($portfolio, $simulatedDate, $navSeriesByCategory);
        $now = now();

        PortfolioValueCache::insertOrIgnore([[
            'portfolio_id' => $portfolio->id,
            'date' => $dateStr,
            'computed_value' => $result['value'],
            'is_clamped' => $result['is_clamped'] ? 1 : 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]]);

        $cached = $portfolio->valueCache()->where('date', $dateStr)->firstOrFail();

        return [
            'value' => (float) $cached->computed_value,
            'is_clamped' => (bool) $cached->is_clamped,
            'clamped_to' => $result['clamped_to'],
        ];
    }

    /**
     * Compute or retrieve cached portfolio valuations across an inclusive date range.
     *
     * @return array<string, array{value: float, is_clamped: bool}>
     */
    public function valueOnDateRange(VirtualPortfolio $portfolio, Carbon $start, Carbon $end): array
    {
        $startDay = $start->copy()->startOfDay();
        $endDay = $end->copy()->startOfDay();

        if ($startDay->gt($endDay)) {
            return [];
        }

        $portfolio->loadMissing('allocations');

        $existingCaches = $portfolio->valueCache()
            ->whereBetween('date', [$startDay->toDateString(), $endDay->toDateString()])
            ->get()
            ->keyBy(fn (PortfolioValueCache $item): string => Carbon::parse($item->date)->toDateString());

        $missingDates = [];

        for ($date = $startDay->copy(); $date->lessThanOrEqualTo($endDay); $date->addDay()) {
            $dateStr = $date->toDateString();

            if (! $existingCaches->has($dateStr)) {
                $missingDates[] = $date->copy();
            }
        }

        if (! empty($missingDates)) {
            $navSeriesByCategory = $this->loadNavSeriesForPortfolio($portfolio);
            $now = now();
            $newRecords = [];

            foreach ($missingDates as $missingDate) {
                $simulatedDate = $this->toSimulatedDate($portfolio, $missingDate);
                $result = $this->computeValueFromSeries($portfolio, $simulatedDate, $navSeriesByCategory);
                $newRecords[] = [
                    'portfolio_id' => $portfolio->id,
                    'date' => $missingDate->toDateString(),
                    'computed_value' => $result['value'],
                    'is_clamped' => $result['is_clamped'] ? 1 : 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($newRecords, 250) as $chunk) {
                PortfolioValueCache::insertOrIgnore($chunk);
            }

            $existingCaches = $portfolio->valueCache()
                ->whereBetween('date', [$startDay->toDateString(), $endDay->toDateString()])
                ->get()
                ->keyBy(fn (PortfolioValueCache $item): string => Carbon::parse($item->date)->toDateString());
        }

        $results = [];

        for ($date = $startDay->copy(); $date->lessThanOrEqualTo($endDay); $date->addDay()) {
            $dateStr = $date->toDateString();
            $cached = $existingCaches->get($dateStr);
            $results[$dateStr] = [
                'value' => $cached ? (float) $cached->computed_value : (float) $portfolio->initial_balance,
                'is_clamped' => $cached ? (bool) $cached->is_clamped : false,
            ];
        }

        return $results;
    }

    /**
     * Compute per-allocation valuation breakdown for a given real date.
     *
     * @return array<int, array{current_value: float, return_percentage: float, actual_percentage: float}>
     */
    public function allocationBreakdownOnDate(VirtualPortfolio $portfolio, Carbon $realDate): array
    {
        $portfolio->loadMissing('allocations');

        if ($portfolio->allocations->isEmpty()) {
            return [];
        }

        $simulatedDate = $this->toSimulatedDate($portfolio, $realDate);
        $navSeriesByCategory = $this->loadNavSeriesForPortfolio($portfolio);
        $result = $this->computeValueFromSeries($portfolio, $simulatedDate, $navSeriesByCategory);
        $total = $result['value'];

        $breakdown = [];

        foreach ($result['allocations'] as $categoryId => $item) {
            $actualPercentage = $total > 0 ? round(($item['current_value'] / $total) * 100, 1) : 0.0;
            $breakdown[$categoryId] = [
                'current_value' => $item['current_value'],
                'return_percentage' => $item['return_percentage'],
                'actual_percentage' => $actualPercentage,
            ];
        }

        return $breakdown;
    }

    /**
     * Return the earliest maximum historical NAV date across the portfolio's allocations.
     */
    public function latestAvailableDate(VirtualPortfolio $portfolio): ?string
    {
        $portfolio->loadMissing('allocations');
        $categoryIds = $portfolio->allocations->pluck('asset_category_id')->unique()->values();

        if ($categoryIds->isEmpty()) {
            $maxDate = HistoricalNav::max('date');

            return $maxDate ? Carbon::parse($maxDate)->toDateString() : null;
        }

        $maxDates = HistoricalNav::whereIn('asset_category_id', $categoryIds)
            ->selectRaw('asset_category_id, MAX(date) as max_date')
            ->groupBy('asset_category_id')
            ->pluck('max_date');

        if ($maxDates->isEmpty()) {
            return null;
        }

        $earliestCutoff = $maxDates->map(fn ($date): string => Carbon::parse($date)->toDateString())->min();

        return $earliestCutoff ?: null;
    }

    /**
     * Invalidate cached valuation for a specific date (used after virtual top-up or withdrawal).
     */
    public function invalidateDateCache(VirtualPortfolio $portfolio, Carbon $date): void
    {
        $portfolio->valueCache()->where('date', $date->toDateString())->delete();
    }

    /**
     * Compute return amount and percentage against effective contributed capital.
     *
     * @return array{capital: float, return_amount: float, return_percentage: float}
     */
    public function returnSummary(VirtualPortfolio $portfolio, float $currentValue): array
    {
        $capital = $portfolio->effectiveCapital();
        $returnAmount = round($currentValue - $capital, 2);
        $returnPercentage = $capital > 0 ? round(($returnAmount / $capital) * 100, 2) : 0.0;

        return [
            'capital' => $capital,
            'return_amount' => $returnAmount,
            'return_percentage' => $returnPercentage,
        ];
    }

    /**
     * Return current NAV growth multiplier per asset_category_id for accurate virtual cashflow scaling.
     *
     * @return array<int, float>
     */
    public function currentNavMultipliers(VirtualPortfolio $portfolio, Carbon $realDate): array
    {
        $portfolio->loadMissing('allocations');
        $simulatedDate = $this->toSimulatedDate($portfolio, $realDate);
        $navSeriesByCategory = $this->loadNavSeriesForPortfolio($portfolio);
        $result = $this->computeValueFromSeries($portfolio, $simulatedDate, $navSeriesByCategory);

        $multipliers = [];

        foreach ($result['allocations'] as $categoryId => $data) {
            $multipliers[$categoryId] = $data['multiplier'];
        }

        return $multipliers;
    }

    /**
     * Anchor = earliest date across the historical NAV dataset.
     * Replay date = anchor + days elapsed since portfolio started.
     */
    public function toSimulatedDate(VirtualPortfolio $portfolio, Carbon $realDate): Carbon
    {
        $anchor = $this->getAnchorDate();
        $startedAt = Carbon::parse($portfolio->started_at)->startOfDay();
        $targetDate = $realDate->copy()->startOfDay();
        $daysElapsed = max(0, (int) $startedAt->diffInDays($targetDate));

        return Carbon::parse($anchor)->startOfDay()->addDays($daysElapsed);
    }

    private function getAnchorDate(): string
    {
        if ($this->cachedAnchorDate === null) {
            $anchor = HistoricalNav::min('date');

            if (! $anchor) {
                throw new \RuntimeException('historical_navs kosong — seeder belum dijalankan.');
            }

            $this->cachedAnchorDate = Carbon::parse($anchor)->toDateString();
        }

        return $this->cachedAnchorDate;
    }

    /**
     * Load historical NAV rows for all allocated categories in a single query.
     *
     * @return array<int, list<array{date: string, nav_value: float}>>
     */
    private function loadNavSeriesForPortfolio(VirtualPortfolio $portfolio): array
    {
        $categoryIds = $portfolio->allocations->pluck('asset_category_id')->unique()->values();

        if ($categoryIds->isEmpty()) {
            return [];
        }

        $rows = HistoricalNav::whereIn('asset_category_id', $categoryIds)
            ->orderBy('date')
            ->get(['asset_category_id', 'date', 'nav_value']);

        $grouped = [];

        foreach ($rows as $row) {
            $grouped[(int) $row->asset_category_id][] = [
                'date' => Carbon::parse($row->date)->toDateString(),
                'nav_value' => (float) $row->nav_value,
            ];
        }

        return $grouped;
    }

    /**
     * @param  array<int, list<array{date: string, nav_value: float}>>  $navSeriesByCategory
     * @return array{
     *     value: float,
     *     is_clamped: bool,
     *     clamped_to: ?string,
     *     allocations: array<int, array{current_value: float, return_percentage: float}>
     * }
     */
    private function computeValueFromSeries(VirtualPortfolio $portfolio, Carbon $simulatedDate, array $navSeriesByCategory): array
    {
        $anchorDateStr = $this->getAnchorDate();
        $simulatedDateStr = $simulatedDate->toDateString();
        $total = 0.0;
        $anyClamped = false;
        $clampedTo = null;
        $perAllocation = [];

        /** @var PortfolioAllocation $allocation */
        foreach ($portfolio->allocations as $allocation) {
            $categoryId = (int) $allocation->asset_category_id;
            $series = $navSeriesByCategory[$categoryId] ?? [];

            if (empty($series)) {
                throw new \RuntimeException("Data historis tidak cukup untuk kategori {$allocation->asset_category_id}.");
            }

            $latestAvailable = $series[count($series) - 1];
            $startNav = $this->findLatestNavOnOrBefore($series, $anchorDateStr);

            $effectiveDateStr = $simulatedDateStr > $latestAvailable['date']
                ? $latestAvailable['date']
                : $simulatedDateStr;

            if ($simulatedDateStr > $latestAvailable['date']) {
                $anyClamped = true;
                $clampedTo = $clampedTo === null
                    ? $latestAvailable['date']
                    : min($clampedTo, $latestAvailable['date']);
            }

            $targetNav = $this->findLatestNavOnOrBefore($series, $effectiveDateStr);

            if (! $startNav || ! $targetNav) {
                throw new \RuntimeException("Data historis tidak cukup untuk kategori {$allocation->asset_category_id}.");
            }

            if ($startNav['nav_value'] <= 0) {
                throw new \RuntimeException("Nilai NAV awal tidak valid untuk kategori {$allocation->asset_category_id}.");
            }

            $amountInvested = (float) $allocation->amount_invested;
            $multiplier = $targetNav['nav_value'] / $startNav['nav_value'];
            $currentAllocationValue = round($amountInvested * $multiplier, 2);
            $allocationReturn = $amountInvested > 0
                ? round((($currentAllocationValue - $amountInvested) / $amountInvested) * 100, 2)
                : 0.0;

            $perAllocation[$categoryId] = [
                'current_value' => $currentAllocationValue,
                'return_percentage' => $allocationReturn,
                'multiplier' => $multiplier,
            ];

            $total += $amountInvested * $multiplier;
        }

        return [
            'value' => round($total, 2),
            'is_clamped' => $anyClamped,
            'clamped_to' => $clampedTo,
            'allocations' => $perAllocation,
        ];
    }

    /**
     * Binary search for the latest NAV entry whose date <= $targetDate.
     *
     * @param  list<array{date: string, nav_value: float}>  $series
     * @return ?array{date: string, nav_value: float}
     */
    private function findLatestNavOnOrBefore(array $series, string $targetDate): ?array
    {
        $low = 0;
        $high = count($series) - 1;
        $matchIndex = -1;

        while ($low <= $high) {
            $mid = intdiv($low + $high, 2);

            if ($series[$mid]['date'] <= $targetDate) {
                $matchIndex = $mid;
                $low = $mid + 1;
            } else {
                $high = $mid - 1;
            }
        }

        return $matchIndex >= 0 ? $series[$matchIndex] : null;
    }
}
