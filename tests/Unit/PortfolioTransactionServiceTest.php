<?php

namespace Tests\Unit;

use App\Models\AssetCategory;
use App\Models\Badge;
use App\Models\HistoricalNav;
use App\Models\PortfolioAllocation;
use App\Models\PortfolioTransaction;
use App\Models\User;
use App\Models\VirtualPortfolio;
use App\Services\PortfolioTransactionService;
use App\Services\PortfolioValuationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTransactionServiceTest extends TestCase
{
    use RefreshDatabase;

    private PortfolioTransactionService $txService;

    private PortfolioValuationService $valuationService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->txService = app(PortfolioTransactionService::class);
        $this->valuationService = app(PortfolioValuationService::class);

        Badge::create([
            'code' => 'active_investor',
            'name' => 'Simulasi Aktif',
            'description' => 'Transaksi pertama',
            'icon' => 'wallet.svg',
        ]);
    }

    public function test_ensure_initial_transaction_creates_single_idempotent_record(): void
    {
        $user = User::factory()->create();
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => Carbon::today()->toDateString(),
        ]);

        $this->txService->ensureInitialTransaction($portfolio);
        $this->txService->ensureInitialTransaction($portfolio);

        $this->assertDatabaseCount('portfolio_transactions', 1);
        $this->assertDatabaseHas('portfolio_transactions', [
            'portfolio_id' => $portfolio->id,
            'type' => PortfolioTransaction::TYPE_INITIAL_DEPOSIT,
            'amount' => 1000000,
        ]);
    }

    public function test_top_up_increases_current_day_valuation_by_exact_amount_and_awards_badge(): void
    {
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2025-01-01', 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2025-01-06', 'nav_value' => 1100]);

        $user = User::factory()->create();
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'net_contributed' => 1000000,
            'started_at' => Carbon::today()->subDays(5)->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $asset->id,
            'percentage' => 100,
            'amount_invested' => 1000000,
        ]);

        $tx = $this->txService->topUp($portfolio, 500000, 'DCA rutin');

        $portfolio->refresh();
        $valuation = $this->valuationService->valueOnDate($portfolio, Carbon::today());

        $this->assertEquals(1600000.0, $valuation['value']);
        $this->assertEquals(1500000.0, $portfolio->effectiveCapital());
        $this->assertEquals(1600000.0, (float) $tx->balance_after);
        $this->assertDatabaseHas('user_badges', ['user_id' => $user->id]);
    }

    public function test_withdraw_scales_portfolio_preserving_return_rate_and_validates_minimum_remaining(): void
    {
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2025-01-01', 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2025-01-06', 'nav_value' => 1200]);

        $user = User::factory()->create();
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'net_contributed' => 1000000,
            'started_at' => Carbon::today()->subDays(5)->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $asset->id,
            'percentage' => 100,
            'amount_invested' => 1000000,
        ]);

        $tx = $this->txService->withdraw($portfolio, 300000, 'Ambil sebagian');

        $portfolio->refresh();
        $valuation = $this->valuationService->valueOnDate($portfolio, Carbon::today());
        $summary = $this->valuationService->returnSummary($portfolio, $valuation['value']);

        $this->assertEquals(900000.0, $valuation['value']);
        $this->assertEquals(900000.0, (float) $tx->balance_after);
        $this->assertEquals(20.0, $summary['return_percentage']);

        $this->expectException(\InvalidArgumentException::class);
        $this->txService->withdraw($portfolio, 850000);
    }
}
