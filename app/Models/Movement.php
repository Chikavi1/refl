<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movement extends AffiliateMovement
{
    protected $table = 'affiliate_movements';

    protected $fillable = [
        'affiliate_id',
        'purchase_id',
        'type',
        'amount',
        'balance_after',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }
}
