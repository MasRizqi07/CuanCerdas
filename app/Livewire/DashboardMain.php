<?php

namespace App\Livewire;

use App\Models\Badge;
use App\Models\EducationModule;
use App\Models\UserModuleProgress;
use App\Services\PortfolioValuationService;
use App\Services\StreakService;
use Carbon\Carbon;
use Livewire\Component;

class DashboardMain extends Component
{
    public function mount(StreakService $streakService): void
    {
        $streakService->recordActivity(auth()->user());
    }

    public function render(PortfolioValuationService $valuationService)
    {
        $user = auth()->user()->load([
            'streak',
            'badges.badge',
            'virtualPortfolio.allocations',
            'riskProfile',
        ]);

        $portfolioCurrentValue = 0.0;
        $portfolioCapital = 0.0;
        $portfolioReturnAmount = 0.0;
        $portfolioReturnPercentage = 0.0;
        $miniChartBars = [];

        if ($user->virtualPortfolio) {
            $portfolioCapital = $user->virtualPortfolio->effectiveCapital();
            $portfolioCurrentValue = $portfolioCapital;

            if ($user->virtualPortfolio->allocations->isNotEmpty()) {
                try {
                    $today = Carbon::today();
                    $valuation = $valuationService->valueOnDate($user->virtualPortfolio, $today);
                    $portfolioCurrentValue = (float) $valuation['value'];

                    $summary = $valuationService->returnSummary($user->virtualPortfolio, $portfolioCurrentValue);
                    $portfolioCapital = $summary['capital'];
                    $portfolioReturnAmount = $summary['return_amount'];
                    $portfolioReturnPercentage = $summary['return_percentage'];

                    $startedAt = Carbon::parse($user->virtualPortfolio->started_at)->startOfDay();
                    $daysSinceStart = max(0, (int) $startedAt->diffInDays($today));
                    $rangeStart = $today->copy()->subDays(min($daysSinceStart, 6));
                    $series = $valuationService->valueOnDateRange($user->virtualPortfolio, $rangeStart, $today);
                    $values = array_map(fn (array $item): float => (float) $item['value'], array_values($series));

                    if (! empty($values)) {
                        $minVal = min($values);
                        $maxVal = max($values);
                        $spread = $maxVal - $minVal;

                        foreach ($values as $val) {
                            $miniChartBars[] = $spread > 0
                                ? (int) round(35 + (($val - $minVal) / $spread) * 65)
                                : 75;
                        }
                    }
                } catch (\RuntimeException) {
                    $portfolioCurrentValue = $portfolioCapital;
                    $portfolioReturnAmount = 0.0;
                    $portfolioReturnPercentage = 0.0;
                }
            }
        }

        $allBadges = Badge::orderBy('id')->get();
        $earnedBadgeIds = $user->badges->pluck('badge_id')->all();
        $totalModulesCount = EducationModule::count();
        $completedModulesCount = UserModuleProgress::where('user_id', $user->id)->count();

        return view('livewire.dashboard-main', [
            'user' => $user,
            'portfolioCurrentValue' => $portfolioCurrentValue,
            'portfolioCapital' => $portfolioCapital,
            'portfolioReturnAmount' => $portfolioReturnAmount,
            'portfolioReturnPercentage' => $portfolioReturnPercentage,
            'miniChartBars' => $miniChartBars,
            'allBadges' => $allBadges,
            'earnedBadgeIds' => $earnedBadgeIds,
            'totalModulesCount' => $totalModulesCount,
            'completedModulesCount' => $completedModulesCount,
        ])->layout('layouts.app');
    }
}
