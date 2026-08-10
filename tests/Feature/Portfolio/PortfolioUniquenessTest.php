<?php

namespace Tests\Feature\Portfolio;

use App\Livewire\Portfolio\StartSimulation;
use App\Models\AllocationPreset;
use App\Models\AssetCategory;
use App\Models\RiskProfile;
use App\Models\User;
use App\Models\VirtualPortfolio;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PortfolioUniquenessTest extends TestCase
{
    use RefreshDatabase;

    public function test_db_blocks_duplicate_virtual_portfolio_for_same_user(): void
    {
        $user = User::factory()->create();

        VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => now()->toDateString(),
        ]);

        $this->expectException(QueryException::class);

        VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 2000000,
            'started_at' => now()->toDateString(),
        ]);
    }

    public function test_start_simulation_handles_race_condition_gracefully(): void
    {
        $user = User::factory()->create();
        RiskProfile::create([
            'user_id' => $user->id,
            'profile_type' => 'moderate',
            'score' => 15,
            'computed_at' => now(),
        ]);

        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang', 'description' => 'Desc']);
        AllocationPreset::create([
            'profile_type' => 'moderate',
            'asset_category_id' => $asset->id,
            'percentage' => 100,
        ]);

        // Mount component before race occurs
        $testable = Livewire::actingAs($user)->test(StartSimulation::class);

        // Create portfolio concurrently simulating race condition right before submit
        VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => now()->toDateString(),
        ]);

        $testable->call('start')
            ->assertRedirect(route('simulation.dashboard'))
            ->assertSessionHas('info', 'Anda sudah memiliki portofolio aktif.');

        $this->assertDatabaseCount('virtual_portfolios', 1);
    }
}
