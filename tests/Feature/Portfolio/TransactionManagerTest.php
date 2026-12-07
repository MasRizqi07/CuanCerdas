<?php

namespace Tests\Feature\Portfolio;

use App\Livewire\Portfolio\TransactionManager;
use App\Models\AssetCategory;
use App\Models\Badge;
use App\Models\HistoricalNav;
use App\Models\PortfolioAllocation;
use App\Models\RiskProfile;
use App\Models\User;
use App\Models\VirtualPortfolio;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TransactionManagerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Badge::create([
            'code' => 'active_investor',
            'name' => 'Simulasi Aktif',
            'description' => 'Transaksi pertama',
            'icon' => 'wallet.svg',
        ]);
    }

    public function test_transaction_manager_handles_top_up_withdrawal_filter_and_csv_export(): void
    {
        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2025-01-01', 'nav_value' => 1000]);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2025-01-03', 'nav_value' => 1100]);

        $user = User::factory()->create();
        RiskProfile::create(['user_id' => $user->id, 'profile_type' => 'moderat', 'score' => 15, 'computed_at' => now()]);
        $portfolio = VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'net_contributed' => 1000000,
            'started_at' => Carbon::today()->subDays(2)->toDateString(),
        ]);
        PortfolioAllocation::create([
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $asset->id,
            'percentage' => 100,
            'amount_invested' => 1000000,
        ]);

        $this->actingAs($user)->get(route('simulation.transactions'))->assertOk();

        $component = Livewire::actingAs($user)
            ->test(TransactionManager::class)
            ->set('amount', 400000)
            ->set('note', 'Tambah modal')
            ->call('submitCashflow')
            ->assertHasNoErrors();

        $this->assertEquals(1500000.0, $component->get('currentValue'));

        $component->call('switchTab', 'withdrawal')
            ->set('amount', 200000)
            ->set('note', 'Tarik profit')
            ->call('submitCashflow')
            ->assertHasNoErrors();

        $this->assertEquals(1300000.0, $component->get('currentValue'));
        $this->assertDatabaseCount('portfolio_transactions', 3);

        $component->call('setFilter', 'top_up')->assertSee('Tambah modal');
        $component->call('exportTransactionsCsv')->assertFileDownloaded();
    }
}
