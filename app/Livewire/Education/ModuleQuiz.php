<?php

namespace App\Livewire\Education;

use App\Models\EducationModule;
use App\Models\LiteracyQuizAttempt;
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
        if (!$this->module->quiz) {
            abort(404, 'Kuis tidak ditemukan untuk modul ini.');
        }

        $this->questions = $this->module->quiz->questions;
    }

    public function selectAnswer(int $questionId, int $value): void
    {
        $this->answers[$questionId] = $value;
    }

    public function submit(): void
    {
        try {
            $service = app(\App\Services\LiteracyQuizService::class);
            $result = $service->submitQuiz(auth()->user(), $this->module, $this->questions, $this->answers);
            
            $this->score = $result['score'];
            $this->passed = $result['passed'];
            
        } catch (\InvalidArgumentException $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.education.module-quiz')
            ->layout('layouts.app');
    }
}
