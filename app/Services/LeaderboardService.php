<?php

namespace App\Services;

use App\Models\VirtualPortfolio;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class LeaderboardService
{
    public function __construct(private PortfolioValuationService $valuationService) {}

    /**
     * Compute ranked simulation portfolios with privacy-safe display names.
     *
     * @return list<array{
     *     rank: int,
     *     user_id: int,
     *     display_name: string,
     *     initials: string,
     *     profile_type: string,
     *     current_value: float,
     *     return_percentage: float,
     *     badge_count: int,
     *     days_active: int
     * }>
     */
    public function getRankings(?string $profileFilter = null, int $limit = 50): array
    {
        $filterKey = in_array($profileFilter, ['konservatif', 'moderat', 'agresif'], true)
            ? $profileFilter
            : 'all';

        $allEntries = Cache::remember('cuancerdas.leaderboard.all', 300, function (): array {
            $today = Carbon::today();
            $portfolios = VirtualPortfolio::with([
                'user.riskProfile',
                'user.badges',
                'allocations',
            ])->get();

            $rows = [];

            foreach ($portfolios as $portfolio) {
                $user = $portfolio->user;

                if (! $user) {
                    continue;
                }

                $currentValue = $portfolio->effectiveCapital();

                if ($portfolio->allocations->isNotEmpty()) {
                    try {
                        $currentValue = (float) $this->valuationService->valueOnDate($portfolio, $today)['value'];
                    } catch (\RuntimeException) {
                        $currentValue = $portfolio->effectiveCapital();
                    }
                }

                $summary = $this->valuationService->returnSummary($portfolio, $currentValue);
                $startedAt = Carbon::parse($portfolio->started_at)->startOfDay();
                $daysActive = max(1, (int) $startedAt->diffInDays($today) + 1);

                $rows[] = [
                    'user_id' => $user->id,
                    'display_name' => $this->maskName($user->name),
                    'initials' => $this->extractInitials($user->name),
                    'profile_type' => $user->riskProfile->profile_type ?? 'moderat',
                    'current_value' => round($currentValue, 2),
                    'return_percentage' => $summary['return_percentage'],
                    'badge_count' => $user->badges->count(),
                    'days_active' => $daysActive,
                ];
            }

            usort($rows, function (array $a, array $b): int {
                $retCmp = $b['return_percentage'] <=> $a['return_percentage'];

                if ($retCmp !== 0) {
                    return $retCmp;
                }

                $valCmp = $b['current_value'] <=> $a['current_value'];

                if ($valCmp !== 0) {
                    return $valCmp;
                }

                return $b['badge_count'] <=> $a['badge_count'];
            });

            return $rows;
        });

        $filtered = $filterKey === 'all'
            ? $allEntries
            : array_values(array_filter(
                $allEntries,
                fn (array $entry): bool => $entry['profile_type'] === $filterKey
            ));

        $ranked = [];

        foreach (array_slice($filtered, 0, $limit) as $index => $entry) {
            $entry['rank'] = $index + 1;
            $ranked[] = $entry;
        }

        return $ranked;
    }

    public function clearCache(): void
    {
        Cache::forget('cuancerdas.leaderboard.all');
    }

    private function maskName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];

        if (empty($parts) || $parts[0] === '') {
            return 'Investor';
        }

        $first = ucfirst($parts[0]);

        if (count($parts) === 1) {
            return mb_strlen($first) > 2
                ? mb_substr($first, 0, 1).str_repeat('*', max(1, mb_strlen($first) - 2)).mb_substr($first, -1)
                : $first;
        }

        $lastInitial = mb_strtoupper(mb_substr($parts[count($parts) - 1], 0, 1));

        return "{$first} {$lastInitial}.";
    }

    private function extractInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            if ($part !== '') {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1));
            }
        }

        return $initials !== '' ? $initials : 'CC';
    }
}
