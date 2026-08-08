<?php

$file = fopen(__DIR__ . '/database/seeders/data/historical_navs.csv', 'w');
fputcsv($file, ['asset_category', 'date', 'nav_value']);

$startDate = new DateTime('-1 year');
$endDate = new DateTime('now');

$categories = [
    'pasar_uang' => ['base' => 1000, 'volatility' => 0.0005, 'drift' => 0.0001], // Low risk, slow steady growth
    'obligasi' => ['base' => 1000, 'volatility' => 0.002, 'drift' => 0.0002],    // Medium risk
    'saham_campuran' => ['base' => 1000, 'volatility' => 0.01, 'drift' => 0.0003] // High risk
];

$navs = [
    'pasar_uang' => $categories['pasar_uang']['base'],
    'obligasi' => $categories['obligasi']['base'],
    'saham_campuran' => $categories['saham_campuran']['base']
];

while ($startDate <= $endDate) {
    $dateStr = $startDate->format('Y-m-d');
    
    foreach ($categories as $cat => $params) {
        // Simple random walk with drift
        $random = mt_rand() / mt_getrandmax(); // 0 to 1
        $normal = sqrt(-2 * log($random)) * cos(2 * pi() * (mt_rand() / mt_getrandmax())); // Box-Muller transform for normal distribution
        
        $change = $params['drift'] + $params['volatility'] * $normal;
        $navs[$cat] = $navs[$cat] * (1 + $change);
        
        fputcsv($file, [$cat, $dateStr, round($navs[$cat], 4)]);
    }
    
    $startDate->modify('+1 day');
}

fclose($file);
echo "CSV generated successfully.\n";
