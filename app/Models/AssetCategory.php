<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssetCategory extends Model
{
    protected $fillable = [
        'code',
        'label',
        'description',
    ];

    public function allocationPresets(): HasMany
    {
        return $this->hasMany(AllocationPreset::class);
    }

    public function historicalNavs(): HasMany
    {
        return $this->hasMany(HistoricalNav::class);
    }
}
