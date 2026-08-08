<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo 'Total Count: ' . App\Models\HistoricalNav::count() . PHP_EOL;
foreach (['pasar_uang', 'obligasi', 'saham_campuran'] as $cat) {
    $catId = App\Models\AssetCategory::where('code', $cat)->first()->id;
    $min = App\Models\HistoricalNav::where('asset_category_id', $catId)->min('date');
    $max = App\Models\HistoricalNav::where('asset_category_id', $catId)->max('date');
    echo $cat . ' Min Date: ' . $min . ' Max Date: ' . $max . PHP_EOL;
}
