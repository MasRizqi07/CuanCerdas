<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\User;
use App\Models\UserBadge;
use Illuminate\Support\Facades\Log;

class BadgeAwardService
{
    /**
     * Award a badge to a user if they don't already have it.
     * Idempotent operation (US-F1).
     *
     * @param User $user
     * @param string $badgeCode
     * @return bool True if badge was awarded, false if they already had it or it doesn't exist
     */
    public function award(User $user, string $badgeCode): bool
    {
        $badge = Badge::where('code', $badgeCode)->first();
        
        if (!$badge) {
            Log::warning("Mencoba memberikan badge yang tidak ada: {$badgeCode}");
            return false;
        }

        // Cek apakah sudah punya (idempotent check)
        $exists = UserBadge::where('user_id', $user->id)
            ->where('badge_id', $badge->id)
            ->exists();

        if ($exists) {
            return false;
        }

        UserBadge::create([
            'user_id' => $user->id,
            'badge_id' => $badge->id,
            'earned_at' => now(),
        ]);

        return true;
    }
}
