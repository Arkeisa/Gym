<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function purge(User $actor, User $target): bool
    {
        if (! $actor->isAdmin()) {
            return false;
        }

        if ($actor->is($target)) {
            return false;
        }

        if ($target->isAdmin() && ! $actor->isSuperAdmin()) {
            return false;
        }

        return true;
    }
}
