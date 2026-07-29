<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Video;
use App\Services\PackageAccessService;

class VideoPolicy
{
    public function __construct(private PackageAccessService $packageAccessService) {}

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Video $video): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Video $video): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Video $video): bool
    {
        return $user->isAdmin();
    }

    public function play(User $user, Video $video): bool
    {
        return $this->packageAccessService->userCanAccess($user, $video);
    }
}
