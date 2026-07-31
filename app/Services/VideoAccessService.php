<?php
namespace App\Services;

use App\Models\User;
use App\Models\Video;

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

        return route('media.stream', $video);
    }

    public function authorizePlayback(User $user, Video $video): array
    {
        $resolution = $this->playbackService->resolve($video, $user);

        if (!$this->playbackService->isPlayable($resolution)) {
            return ['authorized' => false, 'message' => 'You do not have access to this video.'];
        }

        return [
            'authorized' => true,
            'url' => route('media.stream', $video),
            'watermark' => $user->name . ' ' . $user->lastname,
        ];
    }
}
