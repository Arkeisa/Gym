<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class MediaStorageService
{
    protected const MEDIA_DISK = 'media';

    // LEGACY COMPATIBILITY: pre-hardening uploads were stored under public/uploads
    // and their relative paths still resolve there. This fallback exists ONLY so
    // that legacy records keep working until the `media:migrate-private` command
    // has moved every protected file out of the public web root.
    //
    // It is NOT the security boundary: files here are only ever served through the
    // signed, authorized media.stream route. Legacy files are never exposed through
    // static URLs. Keep this constant until the migration is fully verified, then
    // consider removing the fallback so protected resolution is private-disk only.
    protected const LEGACY_ROOT = 'uploads';

    public function resolvePath(?string $relative): ?string
    {
        if ($relative === null || $relative === '') {
            return null;
        }

        // Preferred storage: private media disk outside the web root.
        if (Storage::disk(self::MEDIA_DISK)->exists($relative)) {
            return Storage::disk(self::MEDIA_DISK)->path($relative);
        }

        // Legacy compatibility fallback (see LEGACY_ROOT note above).
        $legacy = public_path(self::LEGACY_ROOT . DIRECTORY_SEPARATOR . $relative);

        if (is_file($legacy)) {
            return $legacy;
        }

        return null;
    }

    public function exists(?string $relative): bool
    {
        return $this->resolvePath($relative) !== null;
    }

    /**
     * Absolute path a relative path would map to in the legacy public location.
     * Existence is NOT checked. Used only by the migration tooling to find and
     * remove stale public copies.
     */
    public function legacyPublicPath(string $relative): string
    {
        return public_path(self::LEGACY_ROOT . DIRECTORY_SEPARATOR . str_replace('\\', '/', ltrim($relative, '/\\')));
    }

    /**
     * Absolute root of the private media disk (no trailing slash).
     */
    public function mediaDiskRoot(): string
    {
        return rtrim(str_replace('\\', '/', Storage::disk(self::MEDIA_DISK)->path('')), '/');
    }

    /**
     * Whether an absolute path lies inside the private media disk.
     */
    public function isInsideMediaDisk(string $absolutePath): bool
    {
        $path = str_replace('\\', '/', $absolutePath);
        $root = $this->mediaDiskRoot() . '/';

        return str_starts_with($path, $root);
    }
}
