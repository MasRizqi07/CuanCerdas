<?php

namespace App\Livewire\Portfolio;

use App\Models\VirtualPortfolio;
use App\Services\PortfolioValuationService;
use App\Services\StreakService;
use Carbon\Carbon;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortfolioDashboard extends Component
{
    public VirtualPortfolio $portfolio;

    public array $chartData = [];

    public float $currentValue = 0;

    public float $returnAmount = 0;

    public float $returnPercentage = 0;

    public float $effectiveCapital = 0;

    public bool $isDataClamped = false;

    public ?string $clampedUntilDate = null;

    public string $range = '30d';

    public array $allocationBreakdown = [];

    public function mount(StreakService $streakService): void
    {
        $user = auth()->user();

        if (! $user->virtualPortfolio) {
            $this->redirect(route('simulation.start'), navigate: true);

            return;
        }

        $streakService->recordActivity($user);

        $this->portfolio = $user->virtualPortfolio->load('allocations.assetCategory');
        $this->calculateChartData();
    }

    public function setRange(string $range): void
    {
        if (! in_array($range, ['7d', '30d', 'all'], true)) {
            return;
        }

        $this->range = $range;
        $this->calculateChartData();
        $this->dispatch('chartDataUpdated', $this->chartData, $this->returnPercentage >= 0);
    }

    private function calculateChartData(): void
    {
        $service = app(PortfolioValuationService::class);
        $startDate = Carbon::parse($this->portfolio->started_at)->startOfDay();
        $endDate = Carbon::today();

        if ($startDate->gt($endDate)) {
            $startDate = $endDate->copy();
        }

        $totalElapsed = max(0, (int) $startDate->diffInDays($endDate));
        $maxWindow = match ($this->range) {
            '7d' => 6,
            'all' => $totalElapsed,
            default => 30,
        };

        $days = min($totalElapsed, $maxWindow);
        $plotStart = $endDate->copy()->subDays($days);

        if ($plotStart->lessThan($startDate)) {
            $plotStart = $startDate->copy();
        }

        $dates = [];
        $values = [];
        $tableRows = [];

        $rangeResults = $service->valueOnDateRange($this->portfolio, $plotStart, $endDate);

        foreach ($rangeResults as $dateStr => $result) {
            $date = Carbon::parse($dateStr);
            $val = round((float) $result['value'], 2);

            $dates[] = $date->locale('id')->translatedFormat('d M');
            $values[] = $val;
            $tableRows[] = [
                'date' => $dateStr,
                'label' => $date->locale('id')->translatedFormat('d M Y'),
                'value' => $val,
            ];

            if ($date->isSameDay($endDate)) {
                $this->isDataClamped = (bool) $result['is_clamped'];
            }
        }

        $this->chartData = [
            'labels' => $dates,
            'data' => $values,
            'rows' => $tableRows,
        ];

        $this->currentValue = ! empty($values) ? (float) end($values) : $this->portfolio->effectiveCapital();

        $summary = $service->returnSummary($this->portfolio, $this->currentValue);
        $this->effectiveCapital = $summary['capital'];
        $this->returnAmount = $summary['return_amount'];
        $this->returnPercentage = $summary['return_percentage'];

        $this->clampedUntilDate = $this->isDataClamped
            ? $service->latestAvailableDate($this->portfolio)
            : null;

        try {
            $this->allocationBreakdown = $service->allocationBreakdownOnDate($this->portfolio, $endDate);
        } catch (\RuntimeException) {
            $this->allocationBreakdown = [];
        }
    }

    public function exportCsv(): StreamedResponse
    {
        $service = app(PortfolioValuationService::class);
        $startDate = Carbon::parse($this->portfolio->started_at)->startOfDay();
        $endDate = Carbon::today();

        if ($startDate->gt($endDate)) {
            $startDate = $endDate->copy();
        }

        $rangeResults = $service->valueOnDateRange($this->portfolio, $startDate, $endDate);
        $capital = $this->portfolio->effectiveCapital();

        $fileName = 'cuancerdas-simulasi-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rangeResults, $capital): void {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Tanggal', 'Nilai Portofolio (IDR)', 'Pertumbuhan / Return (%)', 'Status Data']);

            foreach ($rangeResults as $date => $data) {
                $val = (float) $data['value'];
                $ret = $capital > 0 ? round((($val - $capital) / $capital) * 100, 2) : 0;
                $status = $data['is_clamped'] ? 'Clamped (Data Historis Maksimum)' : 'Normal NAV';

                fputcsv($handle, [
                    $date,
                    number_format($val, 2, '.', ''),
                    $ret.'%',
                    $status,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    public function render()
    {
        return view('livewire.portfolio.portfolio-dashboard')
            ->layout('layouts.app');
    }
}
