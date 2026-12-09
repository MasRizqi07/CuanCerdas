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

Route::view('/', 'welcome')->name('home');
Route::get('help', HelpCenter::class)->name('help');
Route::view('terms', 'legal.terms')->name('terms');
Route::view('privacy', 'legal.privacy')->name('privacy');
Route::get('health', [PublicController::class, 'health'])->name('health');
Route::get('sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');

Route::middleware(['auth'])->group(function () {
    Route::view('profile', 'profile')->name('profile');

    // Risk profile quiz remains accessible before a profile exists (US-B1).
    Route::get('quiz/risk-profile', RiskProfileQuiz::class)->name('quiz.risk-profile');

    Route::middleware([EnsureRiskProfileExists::class])->group(function () {
        Route::get('dashboard', DashboardMain::class)->name('dashboard');
        Route::get('recommendation', AllocationSummary::class)->name('recommendation');

        Route::get('simulation/start', StartSimulation::class)->name('simulation.start');
        Route::get('simulation/dashboard', PortfolioDashboard::class)->name('simulation.dashboard');
        Route::get('simulation/transactions', TransactionManager::class)->name('simulation.transactions');

        Route::get('learn', ModuleList::class)->name('learn');
        Route::get('learn/{module}', ModuleDetail::class)->name('learn.show');
        Route::get('learn/{module}/quiz', ModuleQuiz::class)->name('learn.quiz');

        Route::get('achievements', Achievements::class)->name('achievements');
        Route::get('leaderboard', Leaderboard::class)->name('leaderboard');
    });
});

require __DIR__.'/auth.php';
