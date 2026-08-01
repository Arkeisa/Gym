<?php

namespace App\Services;

use App\Models\User;
use App\Models\Video;

class VideoPlaybackService
{
    const MODE_FULL_FREE = 'full_free';
    const MODE_FULL_HLS = 'full_hls';
    const MODE_FULL_PROGRESSIVE = 'full_progressive';
    const MODE_LOCKED = 'locked';
    const MODE_PROCESSING = 'processing';
    const MODE_FAILED = 'failed';
    const MODE_UNAVAILABLE = 'unavailable';

    const PLAYBACK_MODES = [
        self::MODE_FULL_FREE,
        self::MODE_FULL_HLS,
        self::MODE_FULL_PROGRESSIVE,
        self::MODE_LOCKED,
        self::MODE_PROCESSING,
        self::MODE_FAILED,
        self::MODE_UNAVAILABLE,
    ];

    public function __construct(
        protected PackageAccessService $packageAccessService,
        protected VideoPurchaseAccessService $videoPurchaseAccessService,
        protected MediaStorageService $mediaStorage
    ) {}

    public function resolve(Video $video, ?User $user): array
    {
        if ($video->publication_status !== Video::PUBLICATION_PUBLISHED) {
            return $this->mode(self::MODE_UNAVAILABLE, null, 'این ویدیو در دسترس نیست.');
        }

        $status = $video->processing_status;

        if ($status === Video::PROCESSING_PROCESSING) {
            return $this->mode(self::MODE_PROCESSING, null, 'ویدیو در حال پردازش است.');
        }

        if ($status === Video::PROCESSING_FAILED) {
            return $this->mode(self::MODE_FAILED, null, 'پردازش ویدیو با خطا مواجه شد.');
        }

        $sourceExists = $this->mediaStorage->exists($video->source_video_path);

        if (($status === Video::PROCESSING_PENDING || $status === Video::PROCESSING_COMPLETED) && !$sourceExists) {
            return $this->mode(self::MODE_UNAVAILABLE, null, 'فایل ویدیو در دسترس نیست.');
        }

        if ($video->is_free) {
            if ($this->mediaStorage->exists($video->hls_master_path)) {
                return $this->mode(self::MODE_FULL_HLS, $video->hls_master_path);
            }
            if ($sourceExists) {
                return $this->mode(self::MODE_FULL_PROGRESSIVE, $video->source_video_path);
            }
            return $this->mode(self::MODE_UNAVAILABLE, null, 'فایل ویدیو در دسترس نیست.');
        }

        if ($user && $user->isBlocked()) {
            return $this->mode(self::MODE_LOCKED, null, 'حساب شما به حالت تعلیق درآمده است.');
        }

        $isAdmin = $user && $user->isAdmin();

        if ($isAdmin) {
            return $this->grantAccess($video, $sourceExists);
        }

        $hasPackageAccess = $user && $this->packageAccessService->canAccessVideo($user, $video);

        if ($hasPackageAccess) {
            return $this->grantAccess($video, $sourceExists);
        }

        $hasPurchase = $user && $this->videoPurchaseAccessService->userOwnsVideo($user, $video);

        if ($hasPurchase) {
            return $this->grantAccess($video, $sourceExists);
        }

        return $this->mode(self::MODE_LOCKED, null, 'برای تماشا باید اشتراک پکیج مربوطه را داشته باشید.');
    }

    public function isPlayable(array $resolution): bool
    {
        return in_array($resolution['mode'], [
            self::MODE_FULL_FREE,
            self::MODE_FULL_HLS,
            self::MODE_FULL_PROGRESSIVE,
        ]);
    }

    protected function grantAccess(Video $video, bool $sourceExists): array
    {
        if ($this->mediaStorage->exists($video->hls_master_path)) {
            return $this->mode(self::MODE_FULL_HLS, $video->hls_master_path);
        }
        if ($sourceExists) {
            return $this->mode(self::MODE_FULL_PROGRESSIVE, $video->source_video_path);
        }
        return $this->mode(self::MODE_UNAVAILABLE, null, 'فایل ویدیو در دسترس نیست.');
    }

    protected function mode(string $mode, ?string $path = null, ?string $message = null): array
    {
        $result = [
            'mode' => $mode,
            'message' => $message,
        ];

        if ($path !== null) {
            $result['path'] = $path;
        }

        return $result;
    }
}
