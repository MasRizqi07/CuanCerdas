<?php

namespace App\Livewire\Quiz;

use App\Services\RiskScoringService;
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
        $this->selectedAnswers[$questionId] = $score;
    }

    public function submit(): void
    {
        // Validate all questions answered
        $questionIds = array_column($this->questions, 'id');
        $answeredIds = array_keys($this->selectedAnswers);

        if (array_diff($questionIds, $answeredIds) !== []) {
            session()->flash('error', 'Jawab semua pertanyaan dulu sebelum submit ya!');
            return;
        }

        try {
            $service = app(RiskScoringService::class);
            $service->submitQuiz(auth()->user(), $this->selectedAnswers);

            // Phase 8: Gamification
            app(\App\Services\BadgeAwardService::class)->award(auth()->user(), 'first_quiz');
            app(\App\Services\StreakService::class)->recordActivity(auth()->user());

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
