<?php

namespace App\Services;

use App\Models\HistoricalNav;
use App\Models\PortfolioValueCache;
use App\Models\VirtualPortfolio;
use Carbon\Carbon;

class PortfolioValuationService
{
    private ?string $cachedAnchorDate = null;

    public function valueOnDate(VirtualPortfolio $portfolio, Carbon $realDate): array
    {
        $cached = $portfolio->valueCache()->where('date', $realDate->toDateString())->first();
        if ($cached) {
            return ['value' => $cached->computed_value, 'is_clamped' => $cached->is_clamped, 'clamped_to' => null];
        }

        $simulatedDate = $this->toSimulatedDate($portfolio, $realDate);
        $result = $this->computeValue($portfolio, $simulatedDate);

        $cached = PortfolioValueCache::firstOrCreate(
            [
                'portfolio_id' => $portfolio->id,
                'date' => $realDate->toDateString(),
            ],
            [
                'computed_value' => $result['value'],
                'is_clamped' => $result['is_clamped'],
            ]
        );

        return [
            'value' => $cached->computed_value,
            'is_clamped' => $cached->is_clamped,
            'clamped_to' => $result['clamped_to'],
        ];
    }

    public function valueOnDateRange(VirtualPortfolio $portfolio, Carbon $start, Carbon $end): array
    {
        $existingCaches = $portfolio->valueCache()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(function ($item) {
                return Carbon::parse($item->date)->toDateString();
            });

        $missingDates = [];
        for ($date = $start->copy(); $date->lessThanOrEqualTo($end); $date->addDay()) {
            $dateStr = $date->toDateString();
            if (!$existingCaches->has($dateStr)) {
                $missingDates[] = $date->copy();
            }
        }

        if (!empty($missingDates)) {
            $now = now();
            $newRecords = [];
            foreach ($missingDates as $mDate) {
                $simulatedDate = $this->toSimulatedDate($portfolio, $mDate);
                $result = $this->computeValue($portfolio, $simulatedDate);
                $newRecords[] = [
                    'portfolio_id' => $portfolio->id,
                    'date' => $mDate->toDateString(),
                    'computed_value' => $result['value'],
                    'is_clamped' => $result['is_clamped'] ? 1 : 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            PortfolioValueCache::insertOrIgnore($newRecords);

            $existingCaches = $portfolio->valueCache()
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->date)->toDateString();
                });
        }

        $results = [];
        for ($date = $start->copy(); $date->lessThanOrEqualTo($end); $date->addDay()) {
            $dateStr = $date->toDateString();
            $cached = $existingCaches->get($dateStr);
            $results[$dateStr] = [
                'value' => $cached ? (float) $cached->computed_value : (float) $portfolio->initial_balance,
                'is_clamped' => $cached ? (bool) $cached->is_clamped : false,
            ];
        }

        return $results;
    }

    /** Anchor = tanggal paling awal di seluruh dataset historis. Hari replay = anchor + (hari sejak user mulai simulasi). */
    public function toSimulatedDate(VirtualPortfolio $portfolio, Carbon $realDate): Carbon
    {
        $anchor = $this->getAnchorDate();
        $daysElapsed = Carbon::parse($portfolio->started_at)->diffInDays($realDate);
        return Carbon::parse($anchor)->addDays($daysElapsed);
    }

    private function getAnchorDate(): string
    {
        if ($this->cachedAnchorDate === null) {
            $anchor = HistoricalNav::min('date');
            if (!$anchor) {
                throw new \RuntimeException('historical_navs kosong — seeder belum dijalankan.');
            }
            $this->cachedAnchorDate = $anchor;
        }
        return $this->cachedAnchorDate;
    }

    private function computeValue(VirtualPortfolio $portfolio, Carbon $simulatedDate): array
    {
        $anchor = $this->getAnchorDate();
        $total = 0;
        $anyClamped = false;
        $clampedTo = null;

        foreach ($portfolio->allocations as $allocation) {
            $startNav = HistoricalNav::where('asset_category_id', $allocation->asset_category_id)
                ->where('date', '<=', $anchor)->orderByDesc('date')->first();

            $latestAvailable = HistoricalNav::where('asset_category_id', $allocation->asset_category_id)
                ->orderByDesc('date')->first();

            $effectiveDate = $simulatedDate->gt($latestAvailable->date) ? $latestAvailable->date : $simulatedDate;
            if ($simulatedDate->gt($latestAvailable->date)) {
                $anyClamped = true;
                $clampedTo = $latestAvailable->date->toDateString();
            }

            $targetNav = HistoricalNav::where('asset_category_id', $allocation->asset_category_id)
                ->where('date', '<=', $effectiveDate)->orderByDesc('date')->first();

            if (!$startNav || !$targetNav) {
                throw new \RuntimeException("Data historis tidak cukup untuk kategori {$allocation->asset_category_id}.");
            }

            $total += $allocation->amount_invested * ($targetNav->nav_value / $startNav->nav_value);
        }

        return ['value' => round($total, 2), 'is_clamped' => $anyClamped, 'clamped_to' => $clampedTo];
    }
}
