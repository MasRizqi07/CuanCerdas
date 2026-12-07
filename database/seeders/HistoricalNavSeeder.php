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

        if (! file_exists($csvPath)) {
            throw new \RuntimeException(
                'historical_navs.csv tidak ditemukan di '.$csvPath.'. '.
                'File ini harus disiapkan manual dari data publik (Bareksa/OJK/BI) — lihat PRD §9. '.
                'Skema CSV: asset_category,date,nav_value'
            );
        }

        $handle = fopen($csvPath, 'r');

        if ($handle === false) {
            throw new \RuntimeException('Gagal membuka file CSV historical_navs.');
        }

        try {
            fgetcsv($handle); // skip header row

            $categoryCache = [];
            $records = [];
            $now = now();

            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < 3) {
                    continue;
                }

                [$categoryCode, $date, $navValue] = array_map('trim', $row);

                if ($categoryCode === '' || $date === '' || ! is_numeric($navValue)) {
                    continue;
                }

                if (! isset($categoryCache[$categoryCode])) {
                    $categoryCache[$categoryCode] = AssetCategory::where('code', $categoryCode)->firstOrFail()->id;
                }

                $records[] = [
                    'asset_category_id' => $categoryCache[$categoryCode],
                    'date' => $date,
                    'nav_value' => (float) $navValue,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($records, 250) as $chunk) {
                HistoricalNav::upsert(
                    $chunk,
                    ['asset_category_id', 'date'],
                    ['nav_value', 'updated_at']
                );
            }
        } finally {
            fclose($handle);
        }
    }
}
