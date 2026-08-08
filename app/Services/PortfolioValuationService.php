<?php

namespace App\Services;

use App\Models\HistoricalNav;
use App\Models\PortfolioValueCache;
use App\Models\VirtualPortfolio;
use Carbon\Carbon;

class PortfolioValuationService
{
    public function valueOnDate(VirtualPortfolio $portfolio, Carbon $realDate): array
    {
        $cached = $portfolio->valueCache()->where('date', $realDate->toDateString())->first();
        if ($cached) {
            return ['value' => $cached->computed_value, 'is_clamped' => $cached->is_clamped, 'clamped_to' => null];
        }

        $simulatedDate = $this->toSimulatedDate($portfolio, $realDate);
        $result = $this->computeValue($portfolio, $simulatedDate);

        PortfolioValueCache::create([
            'portfolio_id' => $portfolio->id,
            'date' => $realDate->toDateString(), // cache key TETAP tanggal real (kapan user buka)
            'computed_value' => $result['value'],
            'is_clamped' => $result['is_clamped'],
        ]);

        return $result;
    }

    /** Anchor = tanggal paling awal di seluruh dataset historis. Hari replay = anchor + (hari sejak user mulai simulasi). */
    public function toSimulatedDate(VirtualPortfolio $portfolio, Carbon $realDate): Carbon
    {
        $anchor = HistoricalNav::min('date');
        if (!$anchor) {
            throw new \RuntimeException('historical_navs kosong — seeder belum dijalankan.');
        }
        $daysElapsed = Carbon::parse($portfolio->started_at)->diffInDays($realDate);
        return Carbon::parse($anchor)->addDays($daysElapsed);
    }

    private function computeValue(VirtualPortfolio $portfolio, Carbon $simulatedDate): array
    {
        $anchor = HistoricalNav::min('date');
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
