<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Purchase extends Model
{
    protected $fillable = [
        'business_id',
        'affiliate_id',
        'external_id',
        'amount',
        'commission_amount',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function affiliate()
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function movement()
    {
        return $this->hasOne(AffiliateMovement::class);
    }
}
