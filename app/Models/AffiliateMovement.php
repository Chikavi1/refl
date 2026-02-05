<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class AffiliateMovement extends Model
{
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

    public function affiliate()
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }
}
