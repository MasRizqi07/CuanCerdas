<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\UserStreak;
use App\Services\StreakService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StreakServiceTest extends TestCase
{
    use RefreshDatabase;

    private StreakService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(StreakService::class);
    }

    public function test_record_activity_first_time(): void
    {
        $user = User::factory()->create();
        
        $this->service->recordActivity($user);

        $this->assertDatabaseHas('user_streaks', [
            'user_id' => $user->id,
            'current_streak' => 1,
            'longest_streak' => 1,
        ]);
    }

    public function test_record_activity_consecutive_days(): void
    {
        $user = User::factory()->create();
        
        UserStreak::create([
            'user_id' => $user->id,
            'current_streak' => 1,
            'longest_streak' => 1,
            'last_activity_date' => Carbon::yesterday(),
        ]);

        $this->service->recordActivity($user);

        $this->assertDatabaseHas('user_streaks', [
            'user_id' => $user->id,
            'current_streak' => 2,
            'longest_streak' => 2,
            'last_activity_date' => Carbon::today(),
        ]);
    }

    public function test_record_activity_idempotent_same_day(): void
    {
        $user = User::factory()->create();
        
        UserStreak::create([
            'user_id' => $user->id,
            'current_streak' => 5,
            'longest_streak' => 5,
            'last_activity_date' => Carbon::today(),
        ]);

        $this->service->recordActivity($user);

        $this->assertDatabaseHas('user_streaks', [
            'user_id' => $user->id,
            'current_streak' => 5,
        ]);
    }

    public function test_record_activity_streak_broken(): void
    {
        $user = User::factory()->create();
        
        UserStreak::create([
            'user_id' => $user->id,
            'current_streak' => 5,
            'longest_streak' => 5,
            'last_activity_date' => Carbon::today()->subDays(2),
        ]);

        $this->service->recordActivity($user);

        $this->assertDatabaseHas('user_streaks', [
            'user_id' => $user->id,
            'current_streak' => 1,
            'longest_streak' => 5,
        ]);
    }
}
