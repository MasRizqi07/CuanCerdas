<?php

namespace Tests\Unit;

use App\Models\AssetCategory;
use App\Models\HistoricalNav;
use App\Models\PortfolioAllocation;
use App\Models\RiskProfile;
use App\Models\User;
use App\Models\VirtualPortfolio;
use App\Services\LeaderboardService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaderboardServiceTest extends TestCase
{
    use RefreshDatabase;

    private LeaderboardService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(LeaderboardService::class);
    }

    public function test_leaderboard_ranks_portfolios_by_return_and_masks_user_names(): void
    {
        $pu = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        $saham = AssetCategory::create(['code' => 'saham_campuran', 'label' => 'Saham']);
        HistoricalNav::create(['asset_category_id' => $pu->id, 'date' => '2025-01-01', 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $pu->id, 'date' => '2025-01-04', 'nav_value' => 1020]);
        HistoricalNav::create(['asset_category_id' => $saham->id, 'date' => '2025-01-01', 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $saham->id, 'date' => '2025-01-04', 'nav_value' => 1200]);

        $userA = User::factory()->create(['name' => 'Rizqi Pratama']);
        RiskProfile::create(['user_id' => $userA->id, 'profile_type' => 'konservatif', 'score' => 8, 'computed_at' => now()]);
        $pA = VirtualPortfolio::create(['user_id' => $userA->id, 'initial_balance' => 1000000, 'started_at' => Carbon::today()->subDays(3)->toDateString()]);
        PortfolioAllocation::create(['portfolio_id' => $pA->id, 'asset_category_id' => $pu->id, 'percentage' => 100, 'amount_invested' => 1000000]);

        $userB = User::factory()->create(['name' => 'Siti Aisyah']);
        RiskProfile::create(['user_id' => $userB->id, 'profile_type' => 'agresif', 'score' => 22, 'computed_at' => now()]);
        $pB = VirtualPortfolio::create(['user_id' => $userB->id, 'initial_balance' => 1000000, 'started_at' => Carbon::today()->subDays(3)->toDateString()]);
        PortfolioAllocation::create(['portfolio_id' => $pB->id, 'asset_category_id' => $saham->id, 'percentage' => 100, 'amount_invested' => 1000000]);

        $this->service->clearCache();
        $rankings = $this->service->getRankings();

        $this->assertCount(2, $rankings);
        $this->assertEquals(1, $rankings[0]['rank']);
        $this->assertEquals('Siti A.', $rankings[0]['display_name']);
        $this->assertEquals(20.0, $rankings[0]['return_percentage']);
        $this->assertEquals('Rizqi P.', $rankings[1]['display_name']);
        $this->assertEquals(2.0, $rankings[1]['return_percentage']);

        $agresifOnly = $this->service->getRankings('agresif');
        $this->assertCount(1, $agresifOnly);
        $this->assertEquals('Siti A.', $agresifOnly[0]['display_name']);
    }
}
