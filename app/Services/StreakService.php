<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserStreak;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StreakService
{
    public function __construct(private BadgeAwardService $badgeService) {}

    /**
     * Track user activity for today and update streaks (US-F2).
     * Idempotent for the same day.
     */
    public function recordActivity(User $user): void
    {
        $today = Carbon::today();
        $currentStreak = 0;

        DB::transaction(function () use ($user, $today, &$currentStreak): void {
            $streak = UserStreak::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'current_streak' => 0,
                    'longest_streak' => 0,
                    'last_activity_date' => null,
                ]
            );

            if (! $streak->last_activity_date) {
                $streak->current_streak = 1;
                $streak->longest_streak = 1;
                $streak->last_activity_date = $today;
                $streak->save();
                $currentStreak = 1;

                return;
            }

            $lastActivity = Carbon::parse($streak->last_activity_date)->startOfDay();

            if ($lastActivity->isToday()) {
                $currentStreak = (int) $streak->current_streak;

                return;
            }

            if ($lastActivity->isYesterday()) {
                $streak->current_streak += 1;
            } else {
                $streak->current_streak = 1;
            }

            if ($streak->current_streak > $streak->longest_streak) {
                $streak->longest_streak = $streak->current_streak;
            }

            $streak->last_activity_date = $today;
            $streak->save();
            $currentStreak = (int) $streak->current_streak;
        });

        if ($currentStreak >= 7) {
            $this->badgeService->award($user, 'streak_7');
        }
    }
}
