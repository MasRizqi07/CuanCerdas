<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\RiskProfile;
use App\Models\VirtualPortfolio;
use App\Models\PortfolioAllocation;
use Carbon\Carbon;

$user = User::where('email', 'test@example.com')->first();
if (!$user) {
    $user = User::factory()->create(['email' => 'test@example.com', 'password' => bcrypt('password')]);
} else {
    // reset password just in case
    $user->password = bcrypt('password');
    $user->save();
}

$risk = RiskProfile::firstOrCreate(
    ['user_id' => $user->id],
    ['profile_type' => 'agresif', 'score' => 25, 'computed_at' => now()]
);

$portfolio = VirtualPortfolio::firstOrCreate(
    ['user_id' => $user->id],
    ['initial_balance' => 10000000, 'started_at' => Carbon::now()->subDays(15)->toDateString()]
);

// clear existing allocations
PortfolioAllocation::where('portfolio_id', $portfolio->id)->delete();

$cats = \App\Models\AssetCategory::all();
foreach ($cats as $cat) {
    PortfolioAllocation::create([
        'portfolio_id' => $portfolio->id,
        'asset_category_id' => $cat->id,
        'percentage' => 33.33,
        'amount_invested' => 3333333,
    ]);
}
echo "Test user setup complete.\n";
