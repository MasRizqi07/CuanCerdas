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
        $dbQuiz = $module->quiz()->first();
        if (!$dbQuiz || empty($dbQuiz->questions)) {
            throw new \RuntimeException('Data kuis tidak ditemukan atau rusak untuk module ini.');
        }
        $sourceQuestions = $dbQuiz->questions;

        $questionIds = array_column($sourceQuestions, 'id');
        $answeredIds = array_keys($answers);

        if (array_diff($questionIds, $answeredIds) !== []) {
            throw new \InvalidArgumentException('Jawab semua pertanyaan dulu ya!');
        }

        $correctCount = 0;
        foreach ($sourceQuestions as $q) {
            if (isset($answers[$q['id']]) && (int) $answers[$q['id']] === (int) ($q['correct_option'] ?? null)) {
                $correctCount++;
            }
        }

        $score = count($sourceQuestions) > 0 ? (int) round(($correctCount / count($sourceQuestions)) * 100) : 0;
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
