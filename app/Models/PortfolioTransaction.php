<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioTransaction extends Model
{
    public const TYPE_INITIAL_DEPOSIT = 'initial_deposit';

    public const TYPE_TOP_UP = 'top_up';

    public const TYPE_WITHDRAWAL = 'withdrawal';

    protected $fillable = [
        'portfolio_id',
        'type',
        'amount',
        'balance_after',
        'note',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'balance_after' => 'decimal:2',
            'occurred_at' => 'datetime',
        ];
    }

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(VirtualPortfolio::class, 'portfolio_id');
    }
}
