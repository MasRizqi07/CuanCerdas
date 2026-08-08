<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoricalNav extends Model
{
    protected $fillable = [
        'asset_category_id',
        'date',
        'nav_value',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'nav_value' => 'decimal:4',
        ];
    }

    public function assetCategory(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class);
    }
}
