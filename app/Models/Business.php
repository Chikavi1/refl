<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'owner_user_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($business) {
            $slug = Str::slug($business->name);
            $count = static::where('slug', 'LIKE', "{$slug}%")->count();
            $business->slug = $count ? "{$slug}-{$count}" : $slug;
        });
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function affiliates()
    {
        return $this->hasMany(Affiliate::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }

    public function reviews()
    {
        return $this->hasMany(BusinessReview::class);
    }
}
