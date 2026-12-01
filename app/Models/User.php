<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens,HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relaciones
    public function affiliates()
    {
        return $this->hasMany(Affiliate::class);
    }

    // Keep for backward compatibility
    public function affiliate()
    {
        return $this->hasOne(Affiliate::class, 'user_id');
    }

    public function ownedBusinesses()
    {
        return $this->hasMany(Business::class, 'owner_user_id');
    }

    public function business()
    {
        return $this->hasOne(Business::class, 'owner_user_id');
    }

    public function businessReviews()
    {
        return $this->hasMany(BusinessReview::class);
    }

    // Helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
