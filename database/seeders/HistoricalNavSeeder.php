<?php

namespace Database\Seeders;

use App\Models\AssetCategory;
use App\Models\HistoricalNav;
use Illuminate\Database\Seeder;

class HistoricalNavSeeder extends Seeder
{
    public function run(): void
    {
        $csvPath = database_path('seeders/data/historical_navs.csv');

        if (!file_exists($csvPath)) {
            throw new \RuntimeException(
                'historical_navs.csv tidak ditemukan di ' . $csvPath . '. ' .
                'File ini harus disiapkan manual dari data publik (Bareksa/OJK/BI) — lihat PRD §9. ' .
                'Skema CSV: asset_category,date,nav_value'
            );
        }

        $handle = fopen($csvPath, 'r');
        $header = fgetcsv($handle); // skip header row

        $categoryCache = [];

        while (($row = fgetcsv($handle)) !== false) {
            [$categoryCode, $date, $navValue] = $row;

            if (!isset($categoryCache[$categoryCode])) {
                $categoryCache[$categoryCode] = AssetCategory::where('code', $categoryCode)->firstOrFail()->id;
            }

            HistoricalNav::firstOrCreate(
                ['asset_category_id' => $categoryCache[$categoryCode], 'date' => $date],
                ['nav_value' => $navValue]
            );
        }

        fclose($handle);
    }
}
