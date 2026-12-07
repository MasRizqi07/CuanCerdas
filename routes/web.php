<?php

use App\Http\Controllers\PublicController;
use App\Http\Middleware\EnsureRiskProfileExists;
use App\Livewire\DashboardMain;
use App\Livewire\Education\ModuleDetail;
use App\Livewire\Education\ModuleList;
use App\Livewire\Education\ModuleQuiz;
use App\Livewire\Gamification\Achievements;
use App\Livewire\Gamification\Leaderboard;
use App\Livewire\Portfolio\PortfolioDashboard;
use App\Livewire\Portfolio\StartSimulation;
use App\Livewire\Portfolio\TransactionManager;
use App\Livewire\Quiz\RiskProfileQuiz;
use App\Livewire\Recommendation\AllocationSummary;
use App\Livewire\Support\HelpCenter;
use Illuminate\Support\Facades\Route;

// --- Public routes ---
Route::view('/', 'welcome')->name('home');
Route::get('help', HelpCenter::class)->name('help');
Route::view('terms', 'legal.terms')->name('terms');
Route::view('privacy', 'legal.privacy')->name('privacy');
Route::get('health', [PublicController::class, 'health'])->name('health');
Route::get('sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');

// --- Auth-required routes ---
Route::middleware(['auth'])->group(function () {
    Route::view('profile', 'profile')->name('profile');

    // Risk Profile Quiz (accessible without RiskProfile — US-B1)
    Route::get('quiz/risk-profile', RiskProfileQuiz::class)->name('quiz.risk-profile');

    // Routes that REQUIRE a completed risk profile (US-B1 AC2)
    Route::middleware([EnsureRiskProfileExists::class])->group(function () {
        Route::get('dashboard', DashboardMain::class)->name('dashboard');
        Route::get('recommendation', AllocationSummary::class)->name('recommendation');

        // Simulation
        Route::get('simulation/start', StartSimulation::class)->name('simulation.start');
        Route::get('simulation/dashboard', PortfolioDashboard::class)->name('simulation.dashboard');
        Route::get('simulation/transactions', TransactionManager::class)->name('simulation.transactions');

        // Education
        Route::get('learn', ModuleList::class)->name('learn');
        Route::get('learn/{module}', ModuleDetail::class)->name('learn.show');
        Route::get('learn/{module}/quiz', ModuleQuiz::class)->name('learn.quiz');

        // Gamification
        Route::get('achievements', Achievements::class)->name('achievements');
        Route::get('leaderboard', Leaderboard::class)->name('leaderboard');
    });
});

require __DIR__.'/auth.php';
