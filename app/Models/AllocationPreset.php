<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AllocationPreset extends Model
{
    protected $fillable = [
        'profile_type',
        'asset_category_id',
        'percentage',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'integer',
        ];
    }

    public function assetCategory(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class);
    }

    /**
     * Scope: filter presets by profile type.
     * Used by Fase 5 AllocationSummary.
     */
    public function scopeForProfile(Builder $query, string $profileType): Builder
    {
        return $query->where('profile_type', $profileType);
    }
}
