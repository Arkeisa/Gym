<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VideoCategory;

class VideoCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('categories.view');
    }

    public function view(User $user, VideoCategory $model): bool
    {
        return $user->hasPermission('categories.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('categories.create');
    }

    public function update(User $user, VideoCategory $model): bool
    {
        return $user->hasPermission('categories.update');
    }

    public function delete(User $user, VideoCategory $model): bool
    {
        return $user->hasPermission('categories.delete');
    }
}