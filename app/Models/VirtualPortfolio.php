<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VirtualPortfolio extends Model
{
    protected $fillable = [
        'user_id',
        'initial_balance',
        'started_at',
    ];

    protected function casts(): array
    {
        return [
            'initial_balance' => 'decimal:2',
            'started_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(PortfolioAllocation::class, 'portfolio_id');
    }

    public function valueCache(): HasMany
    {
        return $this->hasMany(PortfolioValueCache::class, 'portfolio_id');
    }
}
