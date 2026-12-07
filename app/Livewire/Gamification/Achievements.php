<?php

namespace App\Livewire\Gamification;

use App\Models\Badge;
use App\Models\EducationModule;
use App\Models\PortfolioTransaction;
use App\Models\UserModuleProgress;
use Livewire\Component;

class Achievements extends Component
{
    public function render()
    {
        $user = auth()->user()->load([
            'badges.badge',
            'streak',
            'riskProfile',
            'virtualPortfolio.transactions',
        ]);

        $allBadges = Badge::orderBy('id')->get();
        $earnedMap = $user->badges->keyBy('badge_id');
        $earnedCount = $earnedMap->count();
        $totalBadges = $allBadges->count();
        $completionPercent = $totalBadges > 0 ? (int) round(($earnedCount / $totalBadges) * 100) : 0;

        $totalModules = EducationModule::count();
        $completedModules = UserModuleProgress::where('user_id', $user->id)->count();
        $hasPortfolio = $user->virtualPortfolio !== null;
        $hasCashflowTx = $user->virtualPortfolio
            ? $user->virtualPortfolio->transactions()
                ->whereIn('type', [PortfolioTransaction::TYPE_TOP_UP, PortfolioTransaction::TYPE_WITHDRAWAL])
                ->exists()
            : false;
        $currentStreak = $user->streak->current_streak ?? 0;
        $longestStreak = $user->streak->longest_streak ?? 0;

        $missions = [
            [
                'title' => 'Kenali Profil Risiko',
                'description' => 'Selesaikan kuis toleransi risiko pertamamu.',
                'done' => $user->riskProfile !== null,
                'route' => route('quiz.risk-profile'),
                'cta' => 'Isi Kuis',
                'icon' => 'psychology',
            ],
            [
                'title' => 'Mulai Simulasi Portofolio',
                'description' => 'Aktifkan portofolio virtual berbasis data historis NAV.',
                'done' => $hasPortfolio,
                'route' => $hasPortfolio ? route('simulation.dashboard') : route('simulation.start'),
                'cta' => 'Mulai Simulasi',
                'icon' => 'monitoring',
            ],
            [
                'title' => 'Lulus Modul Edukasi Pertama',
                'description' => 'Baca materi dan capai skor minimal 70 di kuis modul.',
                'done' => $completedModules >= 1,
                'route' => route('learn'),
                'cta' => 'Buka Akademi',
                'icon' => 'school',
            ],
            [
                'title' => 'Simulasikan Arus Kas Virtual',
                'description' => 'Coba fitur top-up atau penarikan dana virtual di simulasi.',
                'done' => $hasCashflowTx,
                'route' => $hasPortfolio ? route('simulation.transactions') : route('simulation.start'),
                'cta' => 'Kelola Arus Kas',
                'icon' => 'swap_horiz',
            ],
            [
                'title' => 'Tuntaskan Semua Modul Akademi',
                'description' => "Selesaikan seluruh {$totalModules} modul literasi finansial.",
                'done' => $totalModules > 0 && $completedModules >= $totalModules,
                'route' => route('learn'),
                'cta' => 'Lanjut Belajar',
                'icon' => 'workspace_premium',
            ],
            [
                'title' => 'Pertahankan Streak 7 Hari',
                'description' => 'Kunjungi dashboard atau modul belajar 7 hari berturut-turut.',
                'done' => $longestStreak >= 7,
                'route' => route('dashboard'),
                'cta' => 'Ke Dashboard',
                'icon' => 'local_fire_department',
            ],
        ];

        return view('livewire.gamification.achievements', [
            'user' => $user,
            'allBadges' => $allBadges,
            'earnedMap' => $earnedMap,
            'earnedCount' => $earnedCount,
            'totalBadges' => $totalBadges,
            'completionPercent' => $completionPercent,
            'totalModules' => $totalModules,
            'completedModules' => $completedModules,
            'currentStreak' => $currentStreak,
            'longestStreak' => $longestStreak,
            'missions' => $missions,
        ])->layout('layouts.app');
    }
}
