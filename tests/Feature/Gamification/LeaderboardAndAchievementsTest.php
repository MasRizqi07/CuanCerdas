<?php

namespace Tests\Feature\Gamification;

use App\Livewire\Education\ModuleDetail;
use App\Models\AssetCategory;
use App\Models\Badge;
use App\Models\EducationModule;
use App\Models\HistoricalNav;
use App\Models\PortfolioAllocation;
use App\Models\RiskProfile;
use App\Models\User;
use App\Models\VirtualPortfolio;
use Carbon\Carbon;
use Database\Seeders\BadgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LeaderboardAndAchievementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_leaderboard_and_achievements_pages_render_and_award_scholar_badge(): void
    {
        $this->seed(BadgeSeeder::class);

        $asset = AssetCategory::create(['code' => 'pasar_uang', 'label' => 'Pasar Uang']);
        HistoricalNav::create(['asset_category_id' => $asset->id, 'date' => '2025-01-01', 'nav_value' => 1000]);

        $user = User::factory()->create(['name' => 'Andi Wijaya']);
        RiskProfile::create(['user_id' => $user->id, 'profile_type' => 'moderat', 'score' => 15, 'computed_at' => now()]);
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

        $module = EducationModule::create([
            'title' => 'Single Test Module',
            'content' => 'Content',
            'category' => 'investasi_dasar',
            'order' => 1,
        ]);

        Livewire::actingAs($user)
            ->test(ModuleDetail::class, ['module' => $module])
            ->call('markAsCompleted');

        $scholarBadge = Badge::where('code', 'scholar_all')->firstOrFail();
        $this->assertDatabaseHas('user_badges', [
            'user_id' => $user->id,
            'badge_id' => $scholarBadge->id,
        ]);

        $this->actingAs($user)
            ->get(route('leaderboard'))
            ->assertOk()
            ->assertSee('Andi W.');

        $this->actingAs($user)
            ->get(route('achievements'))
            ->assertOk()
            ->assertSee('Lulusan Akademi')
            ->assertSee('Misi Investasi');
    }
}
