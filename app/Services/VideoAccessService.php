<?php
namespace App\Services;

use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Facades\URL;

class VideoAccessService
{
    protected VideoPlaybackService $playbackService;

    public function __construct(VideoPlaybackService $playbackService)
    {
        $this->playbackService = $playbackService;
    }

    public function canPlay(User $user, Video $video): bool
    {
        $resolution = $this->playbackService->resolve($video, $user);
        return $this->playbackService->isPlayable($resolution);
    }

    public function getPlaybackUrl(Video $video, User $user): ?string
    {
        if (!$this->canPlay($user, $video)) return null;

        return $this->signedStreamUrl($video);
    }

    public function authorizePlayback(User $user, Video $video): array
    {
        $resolution = $this->playbackService->resolve($video, $user);

        if (!$this->playbackService->isPlayable($resolution)) {
            return ['authorized' => false, 'message' => 'You do not have access to this video.'];
        }

        return [
            'authorized' => true,
            'url' => $this->signedStreamUrl($video),
            'watermark' => $user->name . ' ' . $user->lastname,
        ];
    }

    protected function signedStreamUrl(Video $video): string
    {
        return URL::temporarySignedRoute(
            'media.stream',
            now()->addMinutes(config('media.stream_url_ttl_minutes', 60)),
            ['video' => $video->id]
        );
    }
}
