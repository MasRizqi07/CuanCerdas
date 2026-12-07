<?php

namespace App\Livewire\Quiz;

use App\Services\BadgeAwardService;
use App\Services\RiskScoringService;
use App\Services\StreakService;
use Livewire\Component;

class RiskProfileQuiz extends Component
{
    public array $selectedAnswers = [];

    public array $questions = [];

    public bool $submitted = false;

    public function mount(): void
    {
        $this->questions = config('risk_scoring.questions');
    }

    public function selectAnswer(int $questionId, int $score): void
    {
        foreach ($this->questions as $question) {
            if ($question['id'] === $questionId) {
                $validScores = array_column($question['options'], 'score');

                if (in_array($score, $validScores, true)) {
                    $this->selectedAnswers[$questionId] = $score;
                }

                return;
            }
        }
    }

    public function submit(
        RiskScoringService $scoringService,
        BadgeAwardService $badgeService,
        StreakService $streakService,
    ): void {
        $questionIds = array_column($this->questions, 'id');
        $answeredIds = array_keys($this->selectedAnswers);

        if (array_diff($questionIds, $answeredIds) !== []) {
            session()->flash('error', 'Jawab semua pertanyaan dulu sebelum submit ya!');

            return;
        }

        try {
            $scoringService->submitQuiz(auth()->user(), $this->selectedAnswers);
            auth()->user()?->unsetRelation('riskProfile');
            $badgeService->award(auth()->user(), 'first_quiz');
            $streakService->recordActivity(auth()->user());

            $this->redirect(route('recommendation'), navigate: true);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.quiz.risk-profile-quiz')
            ->layout('layouts.app');
    }
}
