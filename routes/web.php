<?php

use App\Http\Middleware\EnsureRiskProfileExists;
use App\Livewire\Quiz\RiskProfileQuiz;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

// --- Auth-required routes ---

Route::middleware(['auth'])->group(function () {
    // Profile
    Route::view('profile', 'profile')->name('profile');

    // Risk Profile Quiz (accessible without RiskProfile — that's the whole point)
    Route::get('quiz/risk-profile', RiskProfileQuiz::class)->name('quiz.risk-profile');

    // Routes that REQUIRE a completed risk profile (US-B1 AC2)
    Route::middleware([EnsureRiskProfileExists::class])->group(function () {
        Route::get('dashboard', \App\Livewire\DashboardMain::class)
            ->name('dashboard');

        Route::get('recommendation', \App\Livewire\Recommendation\AllocationSummary::class)->name('recommendation');

        // Phase 6: Simulation
        Route::get('simulation/start', \App\Livewire\Portfolio\StartSimulation::class)->name('simulation.start');
        Route::get('simulation/dashboard', \App\Livewire\Portfolio\PortfolioDashboard::class)->name('simulation.dashboard');

        // Phase 7: Education
        Route::get('learn', \App\Livewire\Education\ModuleList::class)->name('learn');
        Route::get('learn/{module}', \App\Livewire\Education\ModuleDetail::class)->name('learn.show');
        Route::get('learn/{module}/quiz', \App\Livewire\Education\ModuleQuiz::class)->name('learn.quiz');
    });
});

require __DIR__.'/auth.php';
