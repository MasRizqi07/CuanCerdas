<?php

namespace Database\Seeders;

use App\Models\AssetCategory;
use Illuminate\Database\Seeder;

class AssetCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['code' => 'pasar_uang', 'label' => 'Pasar Uang'],
            ['code' => 'obligasi', 'label' => 'Obligasi'],
            ['code' => 'saham_campuran', 'label' => 'Saham & Campuran'],
        ];

        foreach ($categories as $category) {
            AssetCategory::firstOrCreate(['code' => $category['code']], $category);
        }
    }
}
