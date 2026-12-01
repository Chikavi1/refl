<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Affiliate extends Model
{
    protected $fillable = [
        'user_id',
        'business_id',
        'campaign_id',
        'code',
        'commission_type',
        'commission_value',
        'payment_info',
        'balance',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'commission_value' => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function movements()
    {
        return $this->hasMany(\App\Models\Movement::class, 'affiliate_id');
    }

    public function getBalanceAttribute()
    {
        return $this->movements()->latest()->value('balance_after') ?? 0;
    }


}
