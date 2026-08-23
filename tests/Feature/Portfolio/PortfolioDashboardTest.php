<?php

namespace Tests\Feature\Portfolio;

use App\Livewire\Portfolio\PortfolioDashboard;
use App\Models\AssetCategory;
use App\Models\HistoricalNav;
use App\Models\PortfolioAllocation;
use App\Models\RiskProfile;
use App\Models\User;
use App\Models\VirtualPortfolio;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PortfolioDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_portfolio_is_redirected_to_simulation_start(): void
    {
        $user = User::factory()->create();
        RiskProfile::create([
            'user_id' => $user->id,
            'profile_type' => 'moderat',
            'score' => 15,
            'computed_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test(PortfolioDashboard::class)
            ->assertRedirect(route('simulation.start'));
    }

    public function test_portfolio_dashboard_generates_chart_data_for_user_with_portfolio(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang', 'description' => 'Desc']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);

        $user = User::factory()->create();
        RiskProfile::create([
            'user_id' => $user->id,
            'profile_type' => 'moderat',
            'score' => 15,
            'computed_at' => now(),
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

        $testable = Livewire::actingAs($user)
            ->test(PortfolioDashboard::class);

        $chartData = $testable->get('chartData');

        $this->assertIsArray($chartData);
        $this->assertArrayHasKey('labels', $chartData);
        $this->assertArrayHasKey('data', $chartData);
        $this->assertNotEmpty($chartData['labels']);
        $this->assertNotEmpty($chartData['data']);
        $this->assertEquals(1000000, $testable->get('currentValue'));
    }

    public function test_portfolio_dashboard_can_export_csv(): void
    {
        $anchorDate = Carbon::parse('2023-01-02');
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang', 'description' => 'Desc']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => $anchorDate->toDateString(), 'nav_value' => 1000]);

        $user = User::factory()->create();
        RiskProfile::create([
            'user_id' => $user->id,
            'profile_type' => 'moderat',
            'score' => 15,
            'computed_at' => now(),
        ]);

        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => Carbon::today()->subDays(2)->toDateString(),
        ]);

        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $asset->id,
            'percentage' => 100,
            'amount_invested' => 1000000,
        ]);

        $response = Livewire::actingAs($user)
            ->test(PortfolioDashboard::class)
            ->call('exportCsv');

        $response->assertFileDownloaded();
    }
}

