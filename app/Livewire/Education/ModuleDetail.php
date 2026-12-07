<?php

namespace App\Livewire\Education;

use App\Models\EducationModule;
use App\Models\UserModuleProgress;
use App\Services\BadgeAwardService;
use App\Services\StreakService;
use Livewire\Component;

class ModuleDetail extends Component
{
    public EducationModule $module;

    public bool $isCompleted = false;

    public function mount(EducationModule $module, StreakService $streakService): void
    {
        $this->module = $module->load('quiz');

        $this->isCompleted = UserModuleProgress::where('user_id', auth()->id())
            ->where('module_id', $this->module->id)
            ->exists();

        $streakService->recordActivity(auth()->user());
    }

    public function markAsCompleted(BadgeAwardService $badgeService): void
    {
        UserModuleProgress::firstOrCreate(
            ['user_id' => auth()->id(), 'module_id' => $this->module->id],
            ['completed_at' => now()]
        );

        $this->isCompleted = true;

        $badgeService->award(auth()->user(), 'first_module');
        $badgeService->awardScholarIfAllModulesCompleted(auth()->user());

        session()->flash('success', 'Modul berhasil diselesaikan!');
    }

    public function render()
    {
        return view('livewire.education.module-detail')
            ->layout('layouts.app');
    }
}
