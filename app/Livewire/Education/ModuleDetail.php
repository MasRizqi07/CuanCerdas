<?php

namespace App\Livewire\Education;

use App\Models\EducationModule;
use App\Models\UserModuleProgress;
use Livewire\Component;

class ModuleDetail extends Component
{
    public EducationModule $module;
    public bool $isCompleted = false;

    public function mount(EducationModule $module): void
    {
        $this->module = $module;
        
        $this->isCompleted = UserModuleProgress::where('user_id', auth()->id())
            ->where('module_id', $this->module->id)
            ->exists();
            
        // Track streak when opening a module
        app(\App\Services\StreakService::class)->recordActivity(auth()->user());
    }

    public function markAsCompleted(): void
    {
        UserModuleProgress::firstOrCreate(
            ['user_id' => auth()->id(), 'module_id' => $this->module->id],
            ['completed_at' => now()]
        );
        
        $this->isCompleted = true;
        
        // Phase 8: Gamification - First module badge
        app(\App\Services\BadgeAwardService::class)->award(auth()->user(), 'first_module');
        
        session()->flash('success', 'Modul berhasil diselesaikan!');
    }

    public function render()
    {
        return view('livewire.education.module-detail')
            ->layout('layouts.app');
    }
}
