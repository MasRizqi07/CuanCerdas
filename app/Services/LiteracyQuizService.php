<?php

namespace App\Services;

use App\Models\EducationModule;
use App\Models\LiteracyQuizAttempt;
use App\Models\User;

class LiteracyQuizService
{
    public function __construct(private BadgeAwardService $badgeService)
    {
    }

    public function submitQuiz(User $user, EducationModule $module, array $questions, array $answers): array
    {
        $questionIds = array_column($questions, 'id');
        $answeredIds = array_keys($answers);

        if (array_diff($questionIds, $answeredIds) !== []) {
            throw new \InvalidArgumentException('Jawab semua pertanyaan dulu ya!');
        }

        $correctCount = 0;
        foreach ($questions as $q) {
            if (isset($answers[$q['id']]) && $answers[$q['id']] === $q['correct_option']) {
                $correctCount++;
            }
        }

        $score = (int) round(($correctCount / count($questions)) * 100);
        $passed = $score >= 70;

        LiteracyQuizAttempt::create([
            'user_id' => $user->id,
            'quiz_id' => $module->quiz->id,
            'score' => $score,
            'passed' => $passed,
            'attempted_at' => now(),
        ]);

        if ($passed) {
            // Mark module as completed
            \App\Models\UserModuleProgress::firstOrCreate(
                ['user_id' => $user->id, 'module_id' => $module->id],
                ['completed_at' => now()]
            );

            // Award badge
            $this->badgeService->award($user, 'first_module');
        }

        return ['score' => $score, 'passed' => $passed];
    }
}
