<?php

namespace App\Services;

use App\Models\EducationModule;
use App\Models\LiteracyQuizAttempt;
use App\Models\User;
use App\Models\UserModuleProgress;
use Illuminate\Support\Facades\DB;

class LiteracyQuizService
{
    public function __construct(private BadgeAwardService $badgeService) {}

    public function submitQuiz(User $user, EducationModule $module, array $questions, array $answers): array
    {
        $dbQuiz = $module->quiz()->first();

        if (! $dbQuiz || empty($dbQuiz->questions)) {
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
            $questionId = $q['id'];
            $validValues = array_map(
                fn (array $opt): int => (int) $opt['value'],
                $q['options'] ?? []
            );
            $submitted = $answers[$questionId] ?? null;

            if (! is_numeric($submitted) || (! empty($validValues) && ! in_array((int) $submitted, $validValues, true))) {
                throw new \InvalidArgumentException('Pilihan jawaban tidak valid.');
            }

            if ((int) $submitted === (int) ($q['correct_option'] ?? -1)) {
                $correctCount++;
            }
        }

        $score = count($sourceQuestions) > 0
            ? (int) round(($correctCount / count($sourceQuestions)) * 100)
            : 0;
        $passed = $score >= 70;

        DB::transaction(function () use ($user, $module, $dbQuiz, $score, $passed): void {
            LiteracyQuizAttempt::create([
                'user_id' => $user->id,
                'quiz_id' => $dbQuiz->id,
                'score' => $score,
                'passed' => $passed,
                'attempted_at' => now(),
            ]);

            if ($passed) {
                UserModuleProgress::firstOrCreate(
                    ['user_id' => $user->id, 'module_id' => $module->id],
                    ['completed_at' => now()]
                );

                $this->badgeService->award($user, 'first_module');
                $this->badgeService->awardScholarIfAllModulesCompleted($user);
            }
        });

        return ['score' => $score, 'passed' => $passed];
    }
}
