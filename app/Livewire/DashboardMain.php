<?php

namespace App\Livewire;

use Livewire\Component;

class DashboardMain extends Component
{
    public function mount()
    {
        // Record streak activity when visiting dashboard
        app(\App\Services\StreakService::class)->recordActivity(auth()->user());
    }

    public function render()
    {
        $user = auth()->user()->load(['streak', 'badges.badge', 'virtualPortfolio', 'riskProfile']);
        
        return view('livewire.dashboard-main', [
            'user' => $user,
        ])->layout('layouts.app');
    }
}
