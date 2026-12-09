<?php

namespace Tests\Feature;

use App\Models\RiskProfile;
use App\Models\User;
use App\Models\VirtualPortfolio;
use Database\Seeders\AllocationPresetSeeder;
use Database\Seeders\AssetCategorySeeder;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\EducationModuleSeeder;
use Database\Seeders\HistoricalNavSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AntiSlopAndAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            AssetCategorySeeder::class,
            AllocationPresetSeeder::class,
            BadgeSeeder::class,
            EducationModuleSeeder::class,
            HistoricalNavSeeder::class,
        ]);
    }

    public function test_public_pages_have_skip_links_landmarks_and_zero_em_dashes(): void
    {
        foreach (['/', '/help', '/terms', '/privacy', '/login', '/register'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertSee('id="main-content"', false);
            $response->assertSee('href="#main-content"', false);
            $response->assertSee('role="switch"', false);
            $response->assertDontSee("\u{2014}");
        }
    }

    public function test_authenticated_pages_render_collapsible_sidebar_accessibility_and_zero_em_dashes(): void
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
            'initial_balance' => 5000000,
            'net_contributed' => 5000000,
            'started_at' => now()->subDays(10)->toDateString(),
        ]);

        $routes = [
            '/dashboard',
            '/quiz/risk-profile',
            '/recommendation',
            '/simulation/dashboard',
            '/simulation/transactions',
            '/learn',
            '/leaderboard',
            '/achievements',
            '/profile',
        ];

        foreach ($routes as $uri) {
            $response = $this->actingAs($user)->get($uri);

            $response->assertOk();
            $response->assertSee('id="main-content"', false);
            $response->assertSee('href="#main-content"', false);
            $response->assertSee('aria-controls="mobile-secondary-drawer"', false);
            $response->assertDontSee("\u{2014}");
            $response->assertDontSee('shadow-glow-');

            if ($uri !== '/quiz/risk-profile') {
                $response->assertSee('aria-current="page"', false);
            }
        }
    }
}
