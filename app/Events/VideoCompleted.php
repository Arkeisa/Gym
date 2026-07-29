<?php

namespace App\Events;

use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VideoCompleted
{
    use Dispatchable, SerializesModels;

    public User $user;
    public Video $video;

    public function __construct(User $user, Video $video)
    {
        $this->user = $user;
        $this->video = $video;
    }
}
