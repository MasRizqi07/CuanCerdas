<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserStreak;
use Carbon\Carbon;

class StreakService
{
    public function __construct(private BadgeAwardService $badgeService)
    {
    }

    /**
     * Track user activity for today and update streaks (US-F2).
     * Idempotent for the same day.
     *
     * @param User $user
     * @return void
     */
    public function recordActivity(User $user): void
    {
        $today = Carbon::today();
        
        $streak = UserStreak::firstOrCreate(
            ['user_id' => $user->id],
            [
                'current_streak' => 0,
                'longest_streak' => 0,
                'last_activity_date' => null,
            ]
        );

        if (!$streak->last_activity_date) {
            // Aktivitas pertama kali
            $streak->current_streak = 1;
            $streak->longest_streak = 1;
            $streak->last_activity_date = $today;
            $streak->save();
            return;
        }

        $lastActivity = Carbon::parse($streak->last_activity_date)->startOfDay();

        if ($lastActivity->isToday()) {
            // Sudah tercatat hari ini, tidak ada perubahan
            return;
        }

        if ($lastActivity->isYesterday()) {
            // Beruntun
            $streak->current_streak += 1;
        } else {
            // Gap lebih dari 1 hari, reset streak
            $streak->current_streak = 1;
        }

        if ($streak->current_streak > $streak->longest_streak) {
            $streak->longest_streak = $streak->current_streak;
        }

        $streak->last_activity_date = $today;
        $streak->save();

        // Cek badge streak 7 hari
        if ($streak->current_streak >= 7) {
            $this->badgeService->award($user, 'streak_7');
        }
    }
}
