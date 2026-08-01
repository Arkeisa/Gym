<?php

namespace App\Services;

use App\Models\Video;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MediaDeletionService
{
    private FilesystemAdapter $publicDisk;
    private FilesystemAdapter $mediaDisk;

    private const ALLOWED_PUBLIC_DIRS = [
        'videos',
        'thumbnails',
        'packages',
        'profile-photos',
    ];

    private const UPLOADS_ROOT = 'uploads';

    public function __construct()
    {
        $this->publicDisk = Storage::disk('public');
        $this->mediaDisk = Storage::disk('media');
    }

    public function deletePublicFile(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        $path = $this->normalizePath($path);

        if (!$this->isPathSafe($path, 'public')) {
            Log::warning('MediaDeletionService: Unsafe public path rejected', ['path' => $path]);
            return false;
        }

        if ($this->isDefaultPlaceholder($path)) {
            Log::warning('MediaDeletionService: Refusing to delete default placeholder', ['path' => $path]);
            return false;
        }

        if (!$this->publicDisk->exists($path)) {
            return false;
        }

        try {
            $this->publicDisk->delete($path);
            $this->tryRemoveEmptyParentDir(dirname($path), 'public');
            return true;
        } catch (\Exception $e) {
            Log::error('MediaDeletionService: Failed to delete public file', [
                'path' => $path,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function deleteMediaFile(string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        $path = $this->normalizePath($path);

        if (!$this->isPathSafe($path, 'media')) {
            Log::warning('MediaDeletionService: Unsafe media path rejected', ['path' => $path]);
            return false;
        }

        if (!$this->mediaDisk->exists($path)) {
            return false;
        }

        try {
            $this->mediaDisk->delete($path);
            $this->tryRemoveEmptyParentDir(dirname($path), 'media');
            return true;
        } catch (\Exception $e) {
            Log::error('MediaDeletionService: Failed to delete media file', [
                'path' => $path,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function deletePublicDirectory(string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        $path = $this->normalizePath($path);

        if (!$this->isPathSafe($path, 'public')) {
            Log::warning('MediaDeletionService: Unsafe public directory path rejected', ['path' => $path]);
            return false;
        }

        if (in_array($path, self::ALLOWED_PUBLIC_DIRS) || $path === self::UPLOADS_ROOT) {
            Log::warning('MediaDeletionService: Refusing to delete shared root directory', ['path' => $path]);
            return false;
        }

        if (!$this->publicDisk->exists($path)) {
            return false;
        }

        try {
            $this->publicDisk->deleteDirectory($path);
            return true;
        } catch (\Exception $e) {
            Log::error('MediaDeletionService: Failed to delete public directory', [
                'path' => $path,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function deleteHlsForVideo(int $videoId): bool
    {
        $dir = 'hls/video_' . $videoId;

        if (!$this->mediaDisk->exists($dir)) {
            return false;
        }

        try {
            $this->mediaDisk->deleteDirectory($dir);
            return true;
        } catch (\Exception $e) {
            Log::error('MediaDeletionService: Failed to delete HLS directory', [
                'video_id' => $videoId,
                'dir' => $dir,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function deleteSourceFile(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        $deleted = false;

        if ($this->mediaDisk->exists($path)) {
            $deleted = $this->deleteMediaFile($path) || $deleted;
        }

        if ($this->publicDisk->exists($path)) {
            $deleted = $this->deletePublicFile($path) || $deleted;
        }

        return $deleted;
    }

    public function deleteVideoSourceAndDerivatives(Video $video): void
    {
        if ($video->source_video_path) {
            $this->deleteSourceFile($video->source_video_path);
        }
        if ($video->hls_master_path) {
            $this->deleteMediaFile($video->hls_master_path);
        }
        $this->deleteHlsForVideo($video->id);
    }

    private function normalizePath(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#/+#', '/', $path);
        return trim($path, '/');
    }

    private function isPathSafe(string $path, string $disk): bool
    {
        if (str_contains($path, '..')) {
            return false;
        }

        if (str_starts_with($path, '/') || preg_match('#^[A-Z]:/#i', $path)) {
            return false;
        }

        if ($disk === 'public') {
            $parts = explode('/', $path);
            $topDir = $parts[0] ?? '';

            if (in_array($topDir, self::ALLOWED_PUBLIC_DIRS)) {
                return true;
            }

            foreach (self::ALLOWED_PUBLIC_DIRS as $allowed) {
                if (str_starts_with($path, $allowed . '/') || $path === $allowed) {
                    return true;
                }
            }

            return false;
        }

        return true;
    }

    private function isDefaultPlaceholder(string $path): bool
    {
        $basename = basename($path);
        $defaultNames = [
            'default.png',
            'default.jpg',
            'default.svg',
            'placeholder.png',
            'placeholder.jpg',
            'avatar.png',
            'avatar.jpg',
            'no-image.png',
        ];

        return in_array($basename, $defaultNames, true);
    }

    private function tryRemoveEmptyParentDir(string $dir, string $disk): void
    {
        if (empty($dir) || $dir === '.' || $dir === self::UPLOADS_ROOT) {
            return;
        }

        $diskObj = $disk === 'media' ? $this->mediaDisk : $this->publicDisk;
        $contents = $diskObj->files($dir);
        $directories = $diskObj->directories($dir);

        if (empty($contents) && empty($directories)) {
            try {
                $diskObj->deleteDirectory($dir);
            } catch (\Exception $e) {
                Log::warning('MediaDeletionService: Failed to remove empty dir', [
                    'dir' => $dir,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
