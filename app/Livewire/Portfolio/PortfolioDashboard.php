<?php

namespace App\Livewire\Portfolio;

use App\Models\VirtualPortfolio;
use App\Services\PortfolioValuationService;
use Carbon\Carbon;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

        $rangeResults = $service->valueOnDateRange($this->portfolio, $plotStart, $endDate);

        foreach ($rangeResults as $dateStr => $result) {
            $date = Carbon::parse($dateStr);
            $dates[] = $date->format('d M');
            $values[] = round((float) $result['value'], 2);

            if ($date->isSameDay($endDate)) {
                $this->isDataClamped = (bool) $result['is_clamped'];
            }
        }

        $this->chartData = [
            'labels' => $dates,
            'data' => $values
        ];

        $this->currentValue = end($values) ?: (float) $this->portfolio->initial_balance;
        
        if ($this->portfolio->initial_balance > 0) {
            $this->returnPercentage = round((($this->currentValue - (float) $this->portfolio->initial_balance) / (float) $this->portfolio->initial_balance) * 100, 2);
        }
    }

    public function exportCsv(): StreamedResponse
    {
        $service = app(PortfolioValuationService::class);
        $startDate = Carbon::parse($this->portfolio->started_at);
        $endDate = Carbon::today();

        $rangeResults = $service->valueOnDateRange($this->portfolio, $startDate, $endDate);
        $initialBalance = (float) $this->portfolio->initial_balance;

        $fileName = 'cuancerdas-simulasi-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rangeResults, $initialBalance) {
            $handle = fopen('php://output', 'w');
            
            // Header
            fputcsv($handle, ['Tanggal', 'Nilai Portofolio (IDR)', 'Pertumbuhan / Return (%)', 'Status Data']);

            foreach ($rangeResults as $date => $data) {
                $val = (float) $data['value'];
                $ret = $initialBalance > 0 ? round((($val - $initialBalance) / $initialBalance) * 100, 2) : 0;
                $status = $data['is_clamped'] ? 'Clamped (Data Historis Maksimum)' : 'Normal NAV';

                fputcsv($handle, [
                    $date,
                    number_format($val, 2, '.', ''),
                    $ret . '%',
                    $status,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    public function render()
    {
        return view('livewire.portfolio.portfolio-dashboard')
            ->layout('layouts.app');
    }
}
