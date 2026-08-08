<?php

namespace App\Livewire\Portfolio;

use App\Models\VirtualPortfolio;
use App\Services\PortfolioValuationService;
use Carbon\Carbon;
use Livewire\Component;

class PortfolioDashboard extends Component
{
    public VirtualPortfolio $portfolio;
    public array $chartData = [];
    public float $currentValue = 0;
    public float $returnPercentage = 0;
    public bool $isDataClamped = false;

    public function mount()
    {
        $user = auth()->user();
        if (!$user->virtualPortfolio) {
            $this->redirect(route('simulation.start'), navigate: true);
            return;
        }

        $this->portfolio = $user->virtualPortfolio->load('allocations.assetCategory');
        $this->calculateChartData();
    }

    private function calculateChartData()
    {
        $service = app(PortfolioValuationService::class);
        $startDate = Carbon::parse($this->portfolio->started_at);
        $endDate = Carbon::today();
        
        $dates = [];
        $values = [];
        
        // Populate data up to 30 days or since started
        $days = min($startDate->diffInDays($endDate), 30);
        $plotStart = $endDate->copy()->subDays($days);
        
        if ($plotStart->lessThan($startDate)) {
            $plotStart = $startDate->copy();
        }

        for ($date = $plotStart->copy(); $date->lessThanOrEqualTo($endDate); $date->addDay()) {
            $result = $service->valueOnDate($this->portfolio, $date);
            $dates[] = $date->format('d M');
            $values[] = $result['value'];
            
            // Check if latest date is clamped
            if ($date->isSameDay($endDate)) {
                $this->isDataClamped = $result['is_clamped'];
            }
        }

        $this->chartData = [
            'labels' => $dates,
            'data' => $values
        ];

        $this->currentValue = end($values) ?: $this->portfolio->initial_balance;
        
        if ($this->portfolio->initial_balance > 0) {
            $this->returnPercentage = (($this->currentValue - $this->portfolio->initial_balance) / $this->portfolio->initial_balance) * 100;
        }
    }

    public function render()
    {
        return view('livewire.portfolio.portfolio-dashboard')
            ->layout('layouts.app');
    }
}
