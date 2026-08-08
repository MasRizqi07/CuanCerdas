<?php

namespace Database\Seeders;

use App\Models\AllocationPreset;
use App\Models\AssetCategory;
use Illuminate\Database\Seeder;

class AllocationPresetSeeder extends Seeder
{
    public function run(): void
    {
        $presets = [
            'konservatif' => ['pasar_uang' => 70, 'obligasi' => 20, 'saham_campuran' => 10],
            'moderat'     => ['pasar_uang' => 30, 'obligasi' => 40, 'saham_campuran' => 30],
            'agresif'     => ['pasar_uang' => 10, 'obligasi' => 20, 'saham_campuran' => 70],
        ];

        foreach ($presets as $profileType => $allocations) {
            foreach ($allocations as $categoryCode => $percentage) {
                $category = AssetCategory::where('code', $categoryCode)->firstOrFail();

                AllocationPreset::firstOrCreate(
                    ['profile_type' => $profileType, 'asset_category_id' => $category->id],
                    ['percentage' => $percentage]
                );
            }
        }
    }
}
