<?php

namespace App\Policies;

use App\Models\User;

class UserPhotoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, $photo): bool
    {
        return $user->isAdmin() || $photo->user_id === $user->id;
    }

    public function update(User $user, $photo): bool
    {
        return $user->isAdmin() || $photo->user_id === $user->id;
    }

    public function delete(User $user, $photo): bool
    {
        return $user->isAdmin() || $photo->user_id === $user->id;
    }
}
