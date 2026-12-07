<?php

namespace App\Livewire\Gamification;

use App\Services\LeaderboardService;
use Livewire\Component;

class Leaderboard extends Component
{
    public string $profileFilter = 'all';

    public function setFilter(string $filter): void
    {
        if (in_array($filter, ['all', 'konservatif', 'moderat', 'agresif'], true)) {
            $this->profileFilter = $filter;
        }
    }

    public function render(LeaderboardService $leaderboardService)
    {
        $rankings = $leaderboardService->getRankings(
            $this->profileFilter === 'all' ? null : $this->profileFilter,
            50
        );

        $currentUserId = auth()->id();
        $myEntry = collect($rankings)->firstWhere('user_id', $currentUserId);

        return view('livewire.gamification.leaderboard', [
            'rankings' => $rankings,
            'topThree' => array_slice($rankings, 0, 3),
            'myEntry' => $myEntry,
            'currentUserId' => $currentUserId,
        ])->layout('layouts.app');
    }
}
