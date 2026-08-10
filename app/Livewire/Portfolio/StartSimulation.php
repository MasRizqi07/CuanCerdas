<?php

namespace App\Livewire\Portfolio;

use App\Models\AllocationPreset;
use App\Models\PortfolioAllocation;
use App\Models\VirtualPortfolio;
use Livewire\Component;

class StartSimulation extends Component
{
    public int $initialBalance = 1000000;
    
    public function mount()
    {
        // Redirect jika sudah punya portofolio (US-D1 AC2)
        if (auth()->user()->virtualPortfolio) {
            $this->redirect(route('simulation.dashboard'), navigate: true);
        }
    }

    public function start()
    {
        $this->validate([
            'initialBalance' => 'required|numeric|min:100000|max:100000000',
        ]);

        $user = auth()->user();
        
        // Ambil rekomendasi alokasi
        $presets = AllocationPreset::forProfile($user->riskProfile->profile_type)->get();
        
        if ($presets->isEmpty()) {
            session()->flash('error', 'Rekomendasi alokasi tidak ditemukan untuk profil Anda.');
            return;
        }

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($user, $presets) {
                // Buat portofolio
                $portfolio = VirtualPortfolio::create([
                    'user_id' => $user->id,
                    'initial_balance' => $this->initialBalance,
                    'started_at' => now()->toDateString(),
                ]);

                // Buat alokasi
                foreach ($presets as $preset) {
                    PortfolioAllocation::create([
                        'portfolio_id' => $portfolio->id,
                        'asset_category_id' => $preset->asset_category_id,
                        'percentage' => $preset->percentage,
                        'amount_invested' => ($this->initialBalance * $preset->percentage) / 100,
                    ]);
                }
            });

            // Phase 8: Badge portofolio pertama
            app(\App\Services\BadgeAwardService::class)->award($user, 'first_portfolio');

            $this->redirect(route('simulation.dashboard'), navigate: true);
        } catch (\Illuminate\Database\QueryException $e) {
            session()->flash('info', 'Anda sudah memiliki portofolio aktif.');
            $this->redirect(route('simulation.dashboard'), navigate: true);
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memulai simulasi: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.portfolio.start-simulation')
            ->layout('layouts.app');
    }
}
