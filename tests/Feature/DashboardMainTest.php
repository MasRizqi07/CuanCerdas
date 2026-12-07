<?php

namespace Tests\Feature;

use App\Livewire\DashboardMain;
use App\Models\AssetCategory;
use App\Models\Badge;
use App\Models\HistoricalNav;
use App\Models\PortfolioAllocation;
use App\Models\RiskProfile;
use App\Models\User;
use App\Models\UserBadge;
use App\Models\VirtualPortfolio;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardMainTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_main_displays_real_portfolio_valuation_and_all_badges(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2023-01-05', 'nav_value' => 1120]);

        $earnedBadge = Badge::create([
            'code' => 'first_quiz',
            'name' => 'Kuis Profil Pertama',
            'description' => 'Quiz done',
            'icon' => 'quiz.svg',
        ]);
        Badge::create([
            'code' => 'streak_7',
            'name' => 'Streak 7 Hari',
            'description' => '7 day streak',
            'icon' => 'streak.svg',
        ]);

        $user = User::factory()->create();
        RiskProfile::create([
            'user_id' => $user->id,
            'profile_type' => 'moderat',
            'score' => 15,
            'computed_at' => now(),
        ]);
        UserBadge::create([
            'user_id' => $user->id,
            'badge_id' => $earnedBadge->id,
            'earned_at' => now(),
        ]);

        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => Carbon::today()->subDays(3)->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $asset->id,
            'percentage' => 100,
            'amount_invested' => 1000000,
        ]);

        Livewire::actingAs($user)
            ->test(DashboardMain::class)
            ->assertSee('Rp 1.120.000')
            ->assertSee('+12.00%')
            ->assertSee('Kuis Profil Pertama')
            ->assertSee('Tercapai')
            ->assertSee('Streak 7 Hari')
            ->assertSee('Terkunci');
    }
}
