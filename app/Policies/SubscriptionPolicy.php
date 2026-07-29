<?php

namespace App\Policies;

use App\Models\User;

class SubscriptionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, $subscription): bool
    {
        return $user->isAdmin() || $subscription->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, $subscription): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, $subscription): bool
    {
        return $user->isAdmin();
    }
}
