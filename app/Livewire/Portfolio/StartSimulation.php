<?php

namespace App\Livewire\Portfolio;

use App\Models\AllocationPreset;
use App\Models\PortfolioAllocation;
use App\Models\VirtualPortfolio;
use App\Services\BadgeAwardService;
use App\Services\LeaderboardService;
use App\Services\PortfolioTransactionService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class StartSimulation extends Component
{
    /** @var int|float|string|null */
    public $initialBalance = 1000000;

    public function mount(): void
    {
        if (auth()->user()->virtualPortfolio) {
            $this->redirect(route('simulation.dashboard'), navigate: true);
        }
    }

    public function start(
        BadgeAwardService $badgeService,
        PortfolioTransactionService $transactionService,
        LeaderboardService $leaderboardService,
    ): void {
        $this->validate([
            'initialBalance' => 'required|numeric|min:100000|max:100000000',
        ], [
            'initialBalance.required' => 'Modal awal wajib diisi.',
            'initialBalance.numeric' => 'Modal awal harus berupa angka.',
            'initialBalance.min' => 'Modal awal minimal Rp 100.000.',
            'initialBalance.max' => 'Modal awal maksimal Rp 100.000.000.',
        ]);

        $user = auth()->user();

        if (! $user->riskProfile) {
            $this->redirect(route('quiz.risk-profile'), navigate: true);

            return;
        }

        $balance = round((float) $this->initialBalance, 2);
        $presets = AllocationPreset::forProfile($user->riskProfile->profile_type)->get();

        if ($presets->isEmpty()) {
            session()->flash('error', 'Rekomendasi alokasi tidak ditemukan untuk profil Anda.');

            return;
        }

        try {
            $portfolio = DB::transaction(function () use ($user, $presets, $balance, $transactionService): VirtualPortfolio {
                $portfolio = VirtualPortfolio::create([
                    'user_id' => $user->id,
                    'initial_balance' => $balance,
                    'net_contributed' => $balance,
                    'started_at' => now()->toDateString(),
                ]);

                foreach ($presets as $preset) {
                    PortfolioAllocation::create([
                        'portfolio_id' => $portfolio->id,
                        'asset_category_id' => $preset->asset_category_id,
                        'percentage' => $preset->percentage,
                        'amount_invested' => round(($balance * $preset->percentage) / 100, 2),
                    ]);
                }

                $transactionService->ensureInitialTransaction($portfolio);

                return $portfolio;
            });

            $user->unsetRelation('virtualPortfolio');
            $badgeService->award($user, 'first_portfolio');
            $leaderboardService->clearCache();

            $this->redirect(route('simulation.dashboard'), navigate: true);
        } catch (QueryException) {
            session()->flash('info', 'Anda sudah memiliki portofolio aktif.');
            $this->redirect(route('simulation.dashboard'), navigate: true);
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memulai simulasi: '.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.portfolio.start-simulation')
            ->layout('layouts.app');
    }
}
