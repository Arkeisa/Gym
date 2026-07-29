<?php

namespace App\Events;

use App\Models\User;
use App\Models\UserPhoto;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PhotoUploaded
{
    use Dispatchable, SerializesModels;

    public UserPhoto $userPhoto;
    public User $user;

    public function __construct(UserPhoto $userPhoto, User $user)
    {
        $this->userPhoto = $userPhoto;
        $this->user = $user;
    }
}
