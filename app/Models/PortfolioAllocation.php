<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioAllocation extends Model
{
    protected $fillable = [
        'portfolio_id',
        'asset_category_id',
        'percentage',
        'amount_invested',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'integer',
            'amount_invested' => 'decimal:2',
        ];
    }

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(VirtualPortfolio::class, 'portfolio_id');
    }

    public function assetCategory(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class);
    }
}
