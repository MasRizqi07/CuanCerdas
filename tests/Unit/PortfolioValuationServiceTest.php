<?php

namespace Tests\Unit;

use App\Models\AssetCategory;
use App\Models\HistoricalNav;
use App\Models\PortfolioAllocation;
use App\Models\User;
use App\Models\VirtualPortfolio;
use App\Services\PortfolioValuationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioValuationServiceTest extends TestCase
{
    use RefreshDatabase;

    private PortfolioValuationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(PortfolioValuationService::class);
    }

    public function test_to_simulated_date_anchor_logic(): void
    {
        // Setup historical nav anchor
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang', 'description' => 'Desc']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);

        $user = User::factory()->create();
        $startedAt = Carbon::today()->subDays(5);
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => $startedAt->toDateString(),
        ]);

        $realDate = Carbon::today(); // 5 days elapsed

        $simulatedDate = $this->service->toSimulatedDate($portfolio, $realDate);

        // 2023-01-02 + 5 days = 2023-01-07
        $this->assertEquals('2023-01-07', $simulatedDate->toDateString());
    }

    public function test_value_on_date_computes_correctly(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang', 'description' => 'Desc']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2023-01-07', 'nav_value' => 1100]); // +10%

        $user = User::factory()->create();
        $startedAt = Carbon::today()->subDays(5);
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => $startedAt->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $asset->id,
            'percentage' => 100,
            'amount_invested' => 1000000,
        ]);

        $realDate = Carbon::today(); // 5 days elapsed => simulated date 2023-01-07
        
        $result = $this->service->valueOnDate($portfolio, $realDate);

        $this->assertEquals(1100000, $result['value']);
        $this->assertFalse($result['is_clamped']);
        
        // Assert it is cached
        $this->assertDatabaseHas('portfolio_value_cache', [
            'portfolio_id' => $portfolio->id,
            'computed_value' => 1100000,
        ]);
    }

    public function test_value_on_date_handles_first_or_create_atomically_without_duplicate_row_exception(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang', 'description' => 'Desc']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);

        $user = User::factory()->create();
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => Carbon::today()->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $asset->id,
            'percentage' => 100,
            'amount_invested' => 1000000,
        ]);

        $realDate = Carbon::today();

        $res1 = $this->service->valueOnDate($portfolio, $realDate);
        $res2 = $this->service->valueOnDate($portfolio, $realDate);

        $this->assertEquals($res1['value'], $res2['value']);
        $this->assertDatabaseCount('portfolio_value_cache', 1);
    }

    public function test_value_on_date_range_calculates_and_caches_bulk_range(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang', 'description' => 'Desc']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);

        $user = User::factory()->create();
        $startedAt = Carbon::today()->subDays(4);
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => $startedAt->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $asset->id,
            'percentage' => 100,
            'amount_invested' => 1000000,
        ]);

        $start = Carbon::today()->subDays(4);
        $end = Carbon::today();

        $rangeResults = $this->service->valueOnDateRange($portfolio, $start, $end);

        $this->assertCount(5, $rangeResults);
        $this->assertDatabaseCount('portfolio_value_cache', 5);
    }
}
