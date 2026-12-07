<?php

namespace App\Livewire\Education;

use App\Models\EducationModule;
use App\Services\LiteracyQuizService;
use Livewire\Component;

class ModuleQuiz extends Component
{
    public EducationModule $module;

    public array $questions = [];

    public array $answers = [];

    public ?int $score = null;

    public bool $passed = false;

    public function mount(EducationModule $module): void
    {
        $this->module = $module->load('quiz');

        if (! $this->module->quiz) {
            abort(404, 'Kuis tidak ditemukan untuk modul ini.');
        }

        $rawQuestions = $this->module->quiz->questions ?? [];
        $this->questions = array_map(function (array $question): array {
            unset($question['correct_option']);

            return $question;
        }, $rawQuestions);
    }

    public function selectAnswer(int $questionId, int $value): void
    {
        foreach ($this->questions as $question) {
            if ((int) $question['id'] === $questionId) {
                $validValues = array_map(
                    fn (array $option): int => (int) $option['value'],
                    $question['options'] ?? []
                );

                if (in_array($value, $validValues, true)) {
                    $this->answers[$questionId] = $value;
                }

                return;
            }
        }
    }

    public function submit(LiteracyQuizService $service): void
    {
        try {
            $result = $service->submitQuiz(auth()->user(), $this->module, $this->questions, $this->answers);

            $this->score = $result['score'];
            $this->passed = $result['passed'];
        } catch (\InvalidArgumentException|\RuntimeException $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function retake(): void
    {
        $this->score = null;
        $this->passed = false;
        $this->answers = [];
    }

    public function render()
    {
        return view('livewire.education.module-quiz')
            ->layout('layouts.app');
    }
}
