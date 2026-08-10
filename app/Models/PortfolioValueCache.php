<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioValueCache extends Model
{
    protected $table = 'portfolio_value_cache';

    protected $fillable = [
        'portfolio_id',
        'date',
        'computed_value',
        'is_clamped',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
            'computed_value' => 'decimal:2',
            'is_clamped' => 'boolean',
        ];
    }

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(VirtualPortfolio::class, 'portfolio_id');
    }
}
