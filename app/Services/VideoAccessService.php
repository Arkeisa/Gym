<?php
namespace App\Services;

use App\Models\User;
use App\Models\Video;

class VideoAccessService
{
    protected PackageAccessService $accessService;

    public function __construct(PackageAccessService $accessService)
    {
        $this->accessService = $accessService;
    }

    public function canPlay(User $user, Video $video): bool
    {
        if ($video->is_free_preview) return true;
        if ($video->publication_status !== 'published') return false;
        return $this->accessService->canAccessVideo($user, $video);
    }

    public function getPlaybackUrl(Video $video, User $user): ?string
    {
        if (!$this->canPlay($user, $video)) return null;

        if ($video->is_free_preview) {
            return $video->preview_video_path
                ? asset('uploads/' . $video->preview_video_path)
                : null;
        }

        if ($video->hls_master_path) {
            return asset('uploads/' . $video->hls_master_path);
        }

        if ($video->preview_video_path) {
            return asset('uploads/' . $video->preview_video_path);
        }

        return $video->source_video_path
            ? asset('uploads/' . $video->source_video_path)
            : null;
    }

    public function authorizePlayback(User $user, Video $video): array
    {
        if (!$this->canPlay($user, $video)) {
            return ['authorized' => false, 'message' => 'You do not have access to this video.'];
        }
        return ['authorized' => true, 'url' => $this->getPlaybackUrl($video, $user), 'watermark' => $user->name . ' ' . $user->lastname];
    }
}
