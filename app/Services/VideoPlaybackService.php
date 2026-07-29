<?php

namespace App\Services;

use App\Models\User;
use App\Models\Video;

class VideoPlaybackService
{
    const MODE_FULL_HLS = 'full_hls';
    const MODE_FULL_PROGRESSIVE = 'full_progressive';
    const MODE_PREVIEW = 'preview';
    const MODE_LOCKED = 'locked';
    const MODE_PROCESSING = 'processing';
    const MODE_FAILED = 'failed';
    const MODE_UNAVAILABLE = 'unavailable';

    public function __construct(
        protected PackageAccessService $packageAccessService
    ) {}

    public function resolve(Video $video, ?User $user): array
    {
        $status = $video->processing_status;

        if ($status === Video::PROCESSING_PROCESSING) {
            return $this->mode(self::MODE_PROCESSING, null, 'ویدیو در حال پردازش است.');
        }

        if ($status === Video::PROCESSING_FAILED) {
            return $this->mode(self::MODE_FAILED, null, 'پردازش ویدیو با خطا مواجه شد.');
        }

        $sourceExists = $video->source_video_path && file_exists(public_path('uploads/' . $video->source_video_path));

        if ($status === Video::PROCESSING_PENDING && !$sourceExists) {
            return $this->mode(self::MODE_PROCESSING, null, 'ویدیو در حال پردازش است.');
        }

        $isAdmin = $user && $user->isAdmin();
        $hasAccess = $user && $this->packageAccessService->canAccessVideo($user, $video);

        if ($isAdmin || $hasAccess) {
            if ($video->hls_master_path && file_exists(public_path('uploads/' . $video->hls_master_path))) {
                return $this->mode(self::MODE_FULL_HLS, $video->hls_master_path);
            }
            if ($sourceExists) {
                return $this->mode(self::MODE_FULL_PROGRESSIVE, $video->source_video_path);
            }
            return $this->mode(self::MODE_UNAVAILABLE, null, 'فایل ویدیو در دسترس نیست.');
        }

        if ($video->is_free_preview) {
            if ($video->preview_video_path && file_exists(public_path('uploads/' . $video->preview_video_path))) {
                return $this->mode(self::MODE_PREVIEW, $video->preview_video_path, null, 'پیش‌نمایش');
            }
            if ($status === Video::PROCESSING_PENDING) {
                return $this->mode(self::MODE_PROCESSING, null, 'ویدیو در حال پردازش است.');
            }
            return $this->mode(self::MODE_LOCKED, null, 'پیش‌نمایش در دسترس نیست.');
        }

        return $this->mode(self::MODE_LOCKED, null, 'برای تماشا باید اشتراک پکیج مربوطه را داشته باشید.');
    }

    protected function mode(string $mode, ?string $path = null, ?string $message = null, ?string $badge = null): array
    {
        $result = [
            'mode' => $mode,
            'message' => $message,
            'badge' => $badge,
        ];

        if ($path !== null) {
            $result['path'] = $path;
        }

        return $result;
    }
}
