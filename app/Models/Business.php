<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Business extends Model
{
    protected $fillable = [
        'name',
        'owner_user_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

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
}
