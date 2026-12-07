<?php

namespace Database\Seeders;

use App\Models\AssetCategory;
use Illuminate\Database\Seeder;

class AssetCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'code' => 'pasar_uang',
                'label' => 'Pasar Uang',
                'description' => 'Instrumen berisiko paling rendah berbasis deposito & surat berharga jangka pendek (< 1 tahun), likuid dan stabil untuk dana darurat.',
            ],
            [
                'code' => 'obligasi',
                'label' => 'Obligasi',
                'description' => 'Surat utang negara/korporasi berisiko menengah dengan potensi kupon lebih tinggi dari pasar uang dan volatilitas terjaga.',
            ],
            [
                'code' => 'saham_campuran',
                'label' => 'Saham & Campuran',
                'description' => 'Instrumen ekuitas dan campuran berpotensi return jangka panjang tertinggi dengan fluktuasi harian yang lebih dinamis.',
            ],
        ];

        foreach ($categories as $category) {
            AssetCategory::updateOrCreate(['code' => $category['code']], $category);
        }
    }
}
