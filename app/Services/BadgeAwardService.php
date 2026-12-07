<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\EducationModule;
use App\Models\User;
use App\Models\UserBadge;
use App\Models\UserModuleProgress;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class BadgeAwardService
{
    /**
     * Award a badge to a user if they don't already have it.
     * Idempotent and concurrency-safe operation (US-F1).
     *
     * @return bool True if badge was newly awarded, false if already owned or missing
     */
    public function award(User $user, string $badgeCode): bool
    {
        $badge = Badge::where('code', $badgeCode)->first();

        if (! $badge) {
            Log::warning("Mencoba memberikan badge yang tidak ada: {$badgeCode}");

            return false;
        }

        if (UserBadge::where('user_id', $user->id)->where('badge_id', $badge->id)->exists()) {
            return false;
        }

        try {
            $userBadge = UserBadge::firstOrCreate(
                ['user_id' => $user->id, 'badge_id' => $badge->id],
                ['earned_at' => now()]
            );

            return $userBadge->wasRecentlyCreated;
        } catch (QueryException) {
            return false;
        }
    }

    /**
     * Award the academy completion badge when all seeded modules are completed.
     */
    public function awardScholarIfAllModulesCompleted(User $user): bool
    {
        $totalModules = EducationModule::count();

        if ($totalModules === 0) {
            return false;
        }

        $completedCount = UserModuleProgress::where('user_id', $user->id)->count();

        if ($completedCount < $totalModules) {
            return false;
        }

        return $this->award($user, 'scholar_all');
    }
}
