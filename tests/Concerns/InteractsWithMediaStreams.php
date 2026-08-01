<?php

namespace Tests\Concerns;

use App\Models\Video;
use Illuminate\Support\Facades\URL;

trait InteractsWithMediaStreams
{
    protected function streamUrl(Video $video, int $ttlMinutes = 60): string
    {
        return URL::temporarySignedRoute(
            'media.stream',
            now()->addMinutes($ttlMinutes),
            ['video' => $video->id]
        );
    }

    protected function expiredStreamUrl(Video $video): string
    {
        return URL::temporarySignedRoute(
            'media.stream',
            now()->subMinute(),
            ['video' => $video->id]
        );
    }
}
