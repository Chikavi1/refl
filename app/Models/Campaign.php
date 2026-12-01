<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    protected $fillable = [
        'business_id',
        'name',
        'slug',
        'link',
        'description',
        'status',
        'starts_at',
        'ends_at',
        'conversion_type',
        'commission_type',
        'commission_value',
        'commission_scope',
        'commission_duration_months',
        'cookie_duration_days',
        'attribution_model',
        'approval_required',
        'visibility',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'approval_required' => 'boolean',
        'commission_value' => 'decimal:2',
        'commission_duration_months' => 'integer',
        'cookie_duration_days' => 'integer',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function affiliates(): HasMany
    {
        return $this->hasMany(Affiliate::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }
}
