<?php

namespace App\Console\Commands;

use App\Models\Video;
use App\Services\MediaStorageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MigratePrivateMedia extends Command
{
    protected $signature = 'media:migrate-private
        {--video= : Migrate only a specific video by ID}
        {--dry-run : Show what would be moved without changing anything}';

    protected $description = 'Move legacy protected video files out of the public web root onto the private media disk';

    private const MEDIA_DIR = 'videos';

    public function handle(MediaStorageService $mediaStorage): int
    {
        $query = Video::whereNotNull('source_video_path')
            ->where('source_video_path', '!=', '');

        if ($this->option('video')) {
            $query->where('id', $this->option('video'));
        }

        $videos = $query->orderBy('id')->get();

        if ($videos->isEmpty()) {
            $this->info('No videos found with a source_video_path.');
            return self::SUCCESS;
        }

        $this->info("Checking {$videos->count()} video record(s)...");

        $counts = [
            'migrated' => 0,
            'already_private' => 0,
            'missing' => 0,
            'failed' => 0,
            'skipped' => 0,
            'conflict' => 0,
        ];

        foreach ($videos as $video) {
            $this->line("  Video #{$video->id}: \"{$video->title}\"");

            $status = $this->migrateVideo($video, $mediaStorage);

            $counts[$status] = ($counts[$status] ?? 0) + 1;
        }

        $this->newLine();
        $this->table(['Metric', 'Count'], [
            ['Migrated', $counts['migrated']],
            ['Already private', $counts['already_private']],
            ['Missing', $counts['missing']],
            ['Conflict', $counts['conflict']],
            ['Failed', $counts['failed']],
            ['Skipped', $counts['skipped']],
        ]);

        if ($this->option('dry-run')) {
            $this->warn('Dry run — no files were moved and no records were changed.');
        } elseif ($counts['failed'] > 0 || $counts['conflict'] > 0) {
            $this->warn('Some files require attention. Re-run the command after resolving conflicts.');
        }

        return ($counts['failed'] > 0 || $counts['conflict'] > 0) ? self::SUCCESS : self::SUCCESS;
    }

    private function migrateVideo(Video $video, MediaStorageService $mediaStorage): string
    {
        try {
            return $this->migrateVideoInner($video, $mediaStorage);
        } catch (\Throwable $e) {
            Log::error('media:migrate-private unexpected failure', ['video_id' => $video->id, 'error' => $e->getMessage()]);
            $this->error('    ✗ Failed: ' . $e->getMessage());
            return 'failed';
        }
    }

    private function migrateVideoInner(Video $video, MediaStorageService $mediaStorage): string
    {
        $stored = (string) $video->source_video_path;

        if ($stored === '') {
            $this->warn('    ≈ Skipped (no source_video_path)');
            return 'skipped';
        }

        $current = $mediaStorage->resolvePath($stored);

        $destRel = $this->canonicalRelativePath($stored, $current ?? $stored);
        $destAbs = Storage::disk('media')->path($destRel);

        // Already on the private media disk — nothing to migrate, but a stale copy
        // may still exist in the legacy public location and must be removed.
        if ($current !== null && $mediaStorage->isInsideMediaDisk($current)) {
            return $this->cleanupLegacyResidue($video, $current, $destRel, $mediaStorage);
        }

        // No file on the private disk and none in the legacy public location.
        if ($current === null) {
            $this->warn('    ✗ Missing (no private copy and no legacy public file)');
            return 'missing';
        }

        $legacySize = (int) filesize($current);

        if ($this->option('dry-run')) {
            $this->info("    → Would migrate: {$current} → {$destAbs}");
            return 'migrated';
        }

        // Collision safety: never silently overwrite an existing destination.
        if (is_file($destAbs)) {
            $destSize = (int) filesize($destAbs);

            if ($destSize !== $legacySize) {
                $this->warn("    ✗ Conflict: {$destRel} already exists with different size ({$destSize} vs {$legacySize}) — skipped");
                return 'conflict';
            }

            // Same size at the canonical destination: treat as already migrated,
            // then finalize the record and remove the legacy public source.
            $this->line("    → Private copy already present (same size)");
            return $this->finalize($video, $stored, $destRel, $current, $mediaStorage);
        }

        // Copy first, verify later, never delete before the private copy is safe.
        try {
            Storage::disk('media')->makeDirectory(dirname($destRel));

            if (!copy($current, $destAbs)) {
                throw new \RuntimeException('copy() returned false');
            }
        } catch (\Throwable $e) {
            $this->cleanupFailedCopy($destAbs);
            Log::error('media:migrate-private copy failed', ['video_id' => $video->id, 'source' => $current, 'error' => $e->getMessage()]);
            $this->error("    ✗ Failed: could not copy to private disk ({$e->getMessage()})");
            return 'failed';
        }

        if (!is_file($destAbs) || (int) filesize($destAbs) !== $legacySize) {
            $this->cleanupFailedCopy($destAbs);
            Log::error('media:migrate-private verification failed', ['video_id' => $video->id, 'dest' => $destAbs, 'expected' => $legacySize]);
            $this->error('    ✗ Failed: private copy verification failed (missing or size mismatch)');
            return 'failed';
        }

        return $this->finalize($video, $stored, $destRel, $current, $mediaStorage);
    }

    private function cleanupLegacyResidue(
        Video $video,
        string $privateCopy,
        string $destRel,
        MediaStorageService $mediaStorage
    ): string {
        $residue = $mediaStorage->legacyPublicPath($destRel);

        if (!is_file($residue)) {
            $this->info('    ✓ Already private');
            return 'already_private';
        }

        // Only remove the public copy when it matches the verified private copy.
        if ((int) filesize($residue) !== (int) filesize($privateCopy)) {
            $this->warn("    ✗ Conflict: {$residue} differs from the private copy — both kept, skipped");
            return 'conflict';
        }

        if (!@unlink($residue)) {
            Log::warning('media:migrate-private could not delete stale public copy', ['video_id' => $video->id, 'source' => $residue]);
            $this->warn("    ! Stale public copy could not be deleted: {$residue} (will retry on next run)");
        } else {
            $this->line("    → Removed stale public copy: {$residue}");
        }

        $this->info('    ✓ Already private');
        return 'already_private';
    }

    private function finalize(
        Video $video,
        string $stored,
        string $destRel,
        string $legacySource,
        MediaStorageService $mediaStorage
    ): string {
        // Update the record only when the current path model requires it.
        $needsDbUpdate = $stored !== $destRel;

        if ($needsDbUpdate) {
            $video->source_video_path = $destRel;
            $video->save();
        }

        // Verify MediaStorageService now resolves the private copy.
        $check = $mediaStorage->resolvePath($needsDbUpdate ? $destRel : $stored);

        if ($check === null || !$mediaStorage->isInsideMediaDisk($check)) {
            Log::error('media:migrate-private resolution failed after migration', ['video_id' => $video->id, 'path' => $destRel]);
            $this->error('    ✗ Failed: MediaStorageService could not resolve the private copy');
            return 'failed';
        }

        // Only now remove the legacy public source.
        if (is_file($legacySource) && !@unlink($legacySource)) {
            Log::warning('media:migrate-private could not delete legacy public source', ['video_id' => $video->id, 'source' => $legacySource]);
            $this->warn("    ! Public source could not be deleted: {$legacySource} (will retry on next run)");
        }

        $this->info('    ✓ Migrated');
        return 'migrated';
    }

    private function canonicalRelativePath(string $stored, string $legacyAbsolute): string
    {
        $normalized = str_replace('\\', '/', trim($stored, '/\\'));

        if (str_starts_with($normalized, 'uploads/')) {
            $normalized = substr($normalized, strlen('uploads/'));
        }

        if (!str_starts_with($normalized, self::MEDIA_DIR . '/')) {
            $normalized = self::MEDIA_DIR . '/' . basename($legacyAbsolute);
        }

        if ($normalized === self::MEDIA_DIR
            || str_contains($normalized, '..')
            || str_starts_with($normalized, '/')
            || preg_match('#^[A-Z]:/#i', $normalized)) {
            throw new \InvalidArgumentException('Refusing unsafe destination path: ' . $normalized);
        }

        return $normalized;
    }

    private function cleanupFailedCopy(string $destAbs): void
    {
        if (is_file($destAbs)) {
            @unlink($destAbs);
        }
    }
}
