<?php

namespace App\Livewire\Education;

use App\Models\EducationModule;
use Livewire\Component;

class ModuleList extends Component
{
    public function render()
    {
        $modules = EducationModule::with(['userProgress' => function ($query) {
            $query->where('user_id', auth()->id());
        }])->orderBy('order')->get();

        return view('livewire.education.module-list', compact('modules'))
            ->layout('layouts.app');
    }
}
