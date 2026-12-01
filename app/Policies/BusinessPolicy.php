<?php

namespace App\Policies;

use App\Models\Business;
use App\Models\User;

class BusinessPolicy
{
    public function viewAny(User $user)
    {
        return in_array($user->role, ['admin', 'business']);
    }

    public function view(User $user, Business $business)
    {
        return $user->role === 'admin' || $business->owner_user_id === $user->id;
    }

    public function create(User $user)
    {
        return in_array($user->role, ['admin', 'business']);
    }

    public function update(User $user, Business $business)
    {
        return $user->role === 'admin' || $business->owner_user_id === $user->id;
    }

    public function delete(User $user, Business $business)
    {
        return $user->role === 'admin' || $business->owner_user_id === $user->id;
    }
}
