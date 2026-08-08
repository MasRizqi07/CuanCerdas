<?php

namespace App\Services;

use App\Models\RiskProfile;
use App\Models\User;

class RiskScoringService
{
    /**
     * Calculate total score from answers.
     *
     * @param array<int, int> $answers [question_id => selected_score]
     */
    public function score(array $answers): int
    {
        return array_sum($answers);
    }

    /**
     * Map a total score to a profile type string.
     *
     * @throws \OutOfRangeException
     */
    public function mapToProfile(int $score): string
    {
        foreach (config('risk_scoring.tiers') as $tier => $range) {
            if ($score >= $range['min'] && $score <= $range['max']) {
                return $tier;
            }
        }

        throw new \OutOfRangeException("Skor {$score} tidak masuk tier manapun.");
    }

    /**
     * Submit quiz answers, validate completeness, compute score, persist RiskProfile.
     *
     * @param array<int, int> $answers [question_id => selected_score]
     * @throws \InvalidArgumentException if not all questions answered
     */
    public function submitQuiz(User $user, array $answers): RiskProfile
    {
        $questionIds = array_column(config('risk_scoring.questions'), 'id');

        if (array_diff($questionIds, array_keys($answers)) !== []) {
            throw new \InvalidArgumentException('Belum semua pertanyaan dijawab.');
        }

        $score = $this->score($answers);
        $profileType = $this->mapToProfile($score);

        return RiskProfile::create([
            'user_id' => $user->id,
            'profile_type' => $profileType,
            'score' => $score,
            'computed_at' => now(),
        ]);
    }
}
