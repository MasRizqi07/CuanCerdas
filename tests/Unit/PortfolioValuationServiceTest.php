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
use Illuminate\Support\Facades\DB;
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
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);

        $user = User::factory()->create();
        $startedAt = Carbon::today()->subDays(5);
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => $startedAt->toDateString(),
        ]);

        $realDate = Carbon::today();
        $simulatedDate = $this->service->toSimulatedDate($portfolio, $realDate);

        $this->assertEquals('2023-01-07', $simulatedDate->toDateString());
    }

    public function test_to_simulated_date_clamps_date_before_started_at_to_anchor(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);

        $user = User::factory()->create();
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => Carbon::today()->toDateString(),
        ]);

        $simulatedDate = $this->service->toSimulatedDate($portfolio, Carbon::today()->subDays(3));

        $this->assertEquals('2023-01-02', $simulatedDate->toDateString());
    }

    public function test_value_on_date_computes_correctly(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2023-01-07', 'nav_value' => 1100]);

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

        $result = $this->service->valueOnDate($portfolio, Carbon::today());

        $this->assertEquals(1100000, $result['value']);
        $this->assertFalse($result['is_clamped']);
        $this->assertNull($result['clamped_to']);

        $this->assertDatabaseHas('portfolio_value_cache', [
            'portfolio_id' => $portfolio->id,
            'computed_value' => 1100000,
        ]);
    }

    public function test_value_on_date_handles_first_or_create_atomically_without_duplicate_row_exception(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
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
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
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

    public function test_value_on_date_range_avoids_n_plus_one_queries(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $pu = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        $ob = AssetCategory::create(['code' => 'obligasi', 'label' => 'Obligasi']);
        HistoricalNav::create(['asset_category_id' => $pu->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $ob->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);

        $user = User::factory()->create();
        $startedAt = Carbon::today()->subDays(14);
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => $startedAt->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $pu->id,
            'percentage' => 50,
            'amount_invested' => 500000,
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $ob->id,
            'percentage' => 50,
            'amount_invested' => 500000,
        ]);

        $portfolio->load('allocations');

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->service->valueOnDateRange($portfolio, $startedAt, Carbon::today());
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertLessThanOrEqual(6, count($queries), 'Bulk valuation must preload NAV series without per-day queries.');
    }

    public function test_clamped_valuation_exposes_clamped_to_cutoff_date(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2023-01-05', 'nav_value' => 1050]);

        $user = User::factory()->create();
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => Carbon::today()->subDays(10)->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $asset->id,
            'percentage' => 100,
            'amount_invested' => 1000000,
        ]);

        $res = $this->service->valueOnDate($portfolio, Carbon::today());

        $this->assertTrue($res['is_clamped']);
        $this->assertEquals('2023-01-05', $res['clamped_to']);
        $this->assertEquals(1050000, $res['value']);

        $cachedRes = $this->service->valueOnDate($portfolio, Carbon::today());
        $this->assertTrue($cachedRes['is_clamped']);
        $this->assertEquals('2023-01-05', $cachedRes['clamped_to']);
    }

    public function test_allocation_breakdown_on_date_computes_per_asset_drift(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $pu = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        $saham = AssetCategory::create(['code' => 'saham_campuran', 'label' => 'Saham & Campuran']);
        HistoricalNav::create(['asset_category_id' => $pu->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $pu->id, 'date' => '2023-01-05', 'nav_value' => 1100]);
        HistoricalNav::create(['asset_category_id' => $saham->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $saham->id, 'date' => '2023-01-05', 'nav_value' => 800]);

        $user = User::factory()->create();
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => Carbon::today()->subDays(3)->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $pu->id,
            'percentage' => 50,
            'amount_invested' => 500000,
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $saham->id,
            'percentage' => 50,
            'amount_invested' => 500000,
        ]);

        $breakdown = $this->service->allocationBreakdownOnDate($portfolio, Carbon::today());

        $this->assertEquals(550000.0, $breakdown[$pu->id]['current_value']);
        $this->assertEquals(10.0, $breakdown[$pu->id]['return_percentage']);
        $this->assertEquals(400000.0, $breakdown[$saham->id]['current_value']);
        $this->assertEquals(-20.0, $breakdown[$saham->id]['return_percentage']);
    }

    public function test_value_on_date_throws_clear_exception_when_category_missing_nav(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $pu = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        $ob = AssetCategory::create(['code' => 'obligasi', 'label' => 'Obligasi']);
        HistoricalNav::create(['asset_category_id' => $pu->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);

        $user = User::factory()->create();
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => Carbon::today()->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $ob->id,
            'percentage' => 100,
            'amount_invested' => 1000000,
        ]);

        $this->expectException(\RuntimeException::class);
        $this->service->valueOnDate($portfolio, Carbon::today());
    }
}
