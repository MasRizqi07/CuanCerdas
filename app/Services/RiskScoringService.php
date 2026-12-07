<?php

namespace App\Services;

use App\Models\RiskProfile;
use App\Models\User;

class RiskScoringService
{
    /**
     * Calculate total score from answers.
     *
     * @param  array<int, int>  $answers  [question_id => selected_score]
     */
    public function score(array $answers): int
    {
        return (int) array_sum($answers);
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
     * Submit quiz answers, validate completeness and option validity, compute score, and persist RiskProfile.
     *
     * @param  array<int, int>  $answers  [question_id => selected_score]
     *
     * @throws \InvalidArgumentException if not all questions answered or invalid option provided
     */
    public function submitQuiz(User $user, array $answers): RiskProfile
    {
        $questions = config('risk_scoring.questions');
        $questionIds = array_column($questions, 'id');

        if (array_diff($questionIds, array_keys($answers)) !== []) {
            throw new \InvalidArgumentException('Belum semua pertanyaan dijawab.');
        }

        $sanitizedAnswers = [];

        foreach ($questions as $question) {
            $questionId = $question['id'];
            $validScores = array_column($question['options'], 'score');
            $submitted = $answers[$questionId] ?? null;

            if (! is_numeric($submitted) || ! in_array((int) $submitted, $validScores, true)) {
                throw new \InvalidArgumentException("Pilihan jawaban untuk pertanyaan #{$questionId} tidak valid.");
            }

            $sanitizedAnswers[$questionId] = (int) $submitted;
        }

        $score = $this->score($sanitizedAnswers);
        $profileType = $this->mapToProfile($score);

        return RiskProfile::create([
            'user_id' => $user->id,
            'profile_type' => $profileType,
            'score' => $score,
            'computed_at' => now(),
        ]);
    }
}
