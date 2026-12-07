<?php

namespace Tests\Feature\Portfolio;

use App\Livewire\Portfolio\StartSimulation;
use App\Models\AllocationPreset;
use App\Models\AssetCategory;
use App\Models\Badge;
use App\Models\RiskProfile;
use App\Models\User;
use App\Models\VirtualPortfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StartSimulationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Badge::create([
            'code' => 'first_portfolio',
            'name' => 'First Portfolio',
            'description' => 'Created first portfolio',
            'icon' => '💼',
        ]);
    }

    public function test_user_without_risk_profile_is_redirected_by_middleware(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('simulation.start'));

        $response->assertRedirect(route('quiz.risk-profile'));
    }

    public function test_user_with_risk_profile_can_create_portfolio_with_preset_allocations(): void
    {
        $user = User::factory()->create();
        RiskProfile::create([
            'user_id' => $user->id,
            'profile_type' => 'moderat',
            'score' => 15,
            'computed_at' => now(),
        ]);

        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang', 'description' => 'Desc']);
        AllocationPreset::create([
            'profile_type' => 'moderat',
            'asset_category_id' => $asset->id,
            'percentage' => 100,
        ]);

        Livewire::actingAs($user)
            ->test(StartSimulation::class)
            ->set('initialBalance', 5000000)
            ->call('start')
            ->assertRedirect(route('simulation.dashboard'));

        $this->assertDatabaseHas('virtual_portfolios', [
            'user_id' => $user->id,
            'initial_balance' => 5000000,
        ]);

        $portfolio = $user->fresh()->virtualPortfolio;
        $this->assertNotNull($portfolio);
        $this->assertDatabaseHas('portfolio_allocations', [
            'portfolio_id' => $portfolio->id,
            'asset_category_id' => $asset->id,
            'percentage' => 100,
            'amount_invested' => 5000000,
        ]);
    }

    public function test_user_with_existing_portfolio_is_redirected_to_dashboard_on_mount(): void
    {
        $user = User::factory()->create();
        RiskProfile::create([
            'user_id' => $user->id,
            'profile_type' => 'moderat',
            'score' => 15,
            'computed_at' => now(),
        ]);

        VirtualPortfolio::create([
            'user_id' => $user->id,
            'initial_balance' => 1000000,
            'started_at' => now()->toDateString(),
        ]);

        Livewire::actingAs($user)
            ->test(StartSimulation::class)
            ->assertRedirect(route('simulation.dashboard'));
    }

    public function test_start_simulation_validates_balance_bounds_and_empty_input(): void
    {
        $user = User::factory()->create();
        RiskProfile::create([
            'user_id' => $user->id,
            'profile_type' => 'moderat',
            'score' => 15,
            'computed_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test(StartSimulation::class)
            ->set('initialBalance', '')
            ->call('start')
            ->assertHasErrors(['initialBalance' => 'required']);

        Livewire::actingAs($user)
            ->test(StartSimulation::class)
            ->set('initialBalance', 50000)
            ->call('start')
            ->assertHasErrors(['initialBalance' => 'min']);
    }
}
