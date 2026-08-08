<?php

namespace Tests\Unit;

use App\Models\Badge;
use App\Models\User;
use App\Models\UserBadge;
use App\Services\BadgeAwardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BadgeAwardServiceTest extends TestCase
{
    use RefreshDatabase;

    private BadgeAwardService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(BadgeAwardService::class);
    }

    public function test_award_badge_successfully(): void
    {
        $user = User::factory()->create();
        $badge = Badge::create(['code' => 'first_quiz', 'name' => 'First Quiz', 'description' => 'Did a quiz', 'icon' => '🎯']);

        $result = $this->service->award($user, 'first_quiz');

        $this->assertTrue($result);
        $this->assertDatabaseHas('user_badges', [
            'user_id' => $user->id,
            'badge_id' => $badge->id,
        ]);
    }

    public function test_award_badge_idempotent(): void
    {
        $user = User::factory()->create();
        $badge = Badge::create(['code' => 'first_quiz', 'name' => 'First Quiz', 'description' => 'Did a quiz', 'icon' => '🎯']);
        
        UserBadge::create([
            'user_id' => $user->id,
            'badge_id' => $badge->id,
            'earned_at' => now(),
        ]);

        $result = $this->service->award($user, 'first_quiz');

        $this->assertFalse($result); // Should return false because already awarded
        $this->assertEquals(1, UserBadge::where('user_id', $user->id)->count());
    }
}
