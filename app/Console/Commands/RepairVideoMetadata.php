<?php

namespace App\Console\Commands;

use App\Models\Video;
use App\Services\MediaStorageService;
use App\Services\VideoMetadataService;
use Illuminate\Console\Command;

class RepairVideoMetadata extends Command
{
    protected $signature = 'videos:repair-metadata
        {--invalid-only : Only process videos with invalid metadata}
        {--video= : Process a specific video by ID}
        {--dry-run : Show what would be done without making changes}';

    protected $description = 'Repair and backfill video metadata (duration, processing status)';

    public function handle(): int
    {
        $metadataService = app(VideoMetadataService::class);

        if (!$metadataService->isAvailable()) {
            $this->error('FFprobe is not available on this system.');
            return self::FAILURE;
        }

        $query = Video::query();

        if ($this->option('video')) {
            $query->where('id', $this->option('video'));
        } elseif ($this->option('invalid-only')) {
            $query->where(function ($q) {
                $q->whereNull('duration_seconds')
                    ->orWhere('duration_seconds', '<=', 0)
                    ->orWhere(function ($q2) {
                        $q2->where('processing_status', Video::PROCESSING_COMPLETED)
                            ->where(function ($q3) {
                                $q3->whereNull('duration_seconds')
                                    ->orWhere('duration_seconds', '<=', 0);
                            });
                    });
            });
        } else {
            $query->where(function ($q) {
                $q->whereNull('duration_seconds')
                    ->orWhere('duration_seconds', '<=', 0);
            });
        }

        $videos = $query->get();

        if ($videos->isEmpty()) {
            $this->info('No videos found matching the criteria.');
            return self::SUCCESS;
        }

        $this->info("Found {$videos->count()} video(s) to process.");

        $repaired = 0;
        $failed = 0;
        $alreadyValid = 0;

        foreach ($videos as $video) {
            $this->line("  Video #{$video->id}: \"{$video->title}\" (status={$video->processing_status}, duration={$video->duration_seconds})");

            if ($video->duration_seconds && $video->duration_seconds > 0 && $video->processing_status === Video::PROCESSING_COMPLETED) {
                $alreadyValid++;
                $this->info("    ✓ Already valid");
                continue;
            }

            if (!$video->source_video_path) {
                $this->warn("    ✗ No source video path");
                $failed++;
                continue;
            }

            $diskPath = app(MediaStorageService::class)->resolvePath($video->source_video_path);

            if ($diskPath === null) {
                $this->warn("    ✗ File not found: {$video->source_video_path}");
                $failed++;
                continue;
            }

            $duration = $metadataService->extractDurationFromPath($diskPath);

            if ($duration === null || $duration <= 0) {
                $this->warn("    ✗ Could not extract duration");
                $failed++;
                continue;
            }

            if ($this->option('dry-run')) {
                $this->info("    → Would set duration_seconds={$duration}, processing_status=completed");
                $repaired++;
                continue;
            }

            $video->update([
                'duration_seconds' => $duration,
                'processing_status' => Video::PROCESSING_COMPLETED,
            ]);

            $this->info("    ✓ Repaired: duration={$duration}s, status=completed");
            $repaired++;
        }

        $this->newLine();
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total found', $videos->count()],
                ['Already valid', $alreadyValid],
                ['Repaired', $repaired],
                ['Failed', $failed],
            ]
        );

        if ($this->option('dry-run')) {
            $this->warn('Dry run — no changes were made.');
        }

        return $failed > 0 ? self::SUCCESS : self::SUCCESS;
    }
}
