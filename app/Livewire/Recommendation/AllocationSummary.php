<?php

namespace App\Livewire\Recommendation;

use App\Models\AllocationPreset;
use Livewire\Component;

class AllocationSummary extends Component
{
    public array $allocations = [];

    public string $profileType = '';

    public bool $hasData = false;

    public function mount(): void
    {
        $user = auth()->user();
        $this->profileType = $user->riskProfile->profile_type ?? '';

        if ($this->profileType) {
            $presets = AllocationPreset::forProfile($this->profileType)
                ->with('assetCategory')
                ->get();

            if ($presets->isNotEmpty()) {
                $this->hasData = true;
                $this->allocations = $presets->map(fn (AllocationPreset $preset): array => [
                    'category' => $preset->assetCategory->label,
                    'code' => $preset->assetCategory->code,
                    'percentage' => $preset->percentage,
                ])->toArray();
            }
        }
    }

    public function render()
    {
        return view('livewire.recommendation.allocation-summary')
            ->layout('layouts.app');
    }
}
