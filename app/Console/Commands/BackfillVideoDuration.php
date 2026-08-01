<?php

namespace App\Console\Commands;

use App\Models\Video;
use App\Services\MediaStorageService;
use App\Services\VideoMetadataService;
use Illuminate\Console\Command;

class BackfillVideoDuration extends Command
{
    protected $signature = 'videos:backfill-duration {--force : Re-extract duration even if already set}';

    protected $description = 'Backfill duration_seconds for videos missing duration data using FFprobe';

    public function handle(): int
    {
        $query = Video::whereNull('source_video_path')->orWhere('duration_seconds', 0);

        if (!$this->option('force')) {
            $query->where(function ($q) {
                $q->where('duration_seconds', 0)
                    ->orWhereNull('duration_seconds');
            });
        }

        $videos = $query->get();

        if ($videos->isEmpty()) {
            $this->info('No videos found that need duration backfill.');
            return self::SUCCESS;
        }

        $metadataService = app(VideoMetadataService::class);

        if (!$metadataService->isAvailable()) {
            $this->error('FFprobe is not available on this system. Cannot extract duration.');
            return self::FAILURE;
        }

        $bar = $this->output->createProgressBar($videos->count());
        $bar->start();

        $success = 0;
        $failed = 0;

        foreach ($videos as $video) {
            if (!$video->source_video_path) {
                $failed++;
                $bar->advance();
                continue;
            }

            $diskPath = app(MediaStorageService::class)->resolvePath($video->source_video_path);

            if ($diskPath === null) {
                $failed++;
                $bar->advance();
                continue;
            }

            try {
                $tempFile = tempnam(sys_get_temp_dir(), 'video_');
                copy($diskPath, $tempFile);

                $fakeFile = new \Illuminate\Http\UploadedFile($tempFile, basename($video->source_video_path));

                $duration = $metadataService->extractDuration($fakeFile);

                @unlink($tempFile);

                if ($duration !== null && $duration > 0) {
                    $video->update(['duration_seconds' => $duration]);
                    $success++;
                } else {
                    $failed++;
                }
            } catch (\Exception $e) {
                $failed++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Done. {$success} updated, {$failed} failed/skipped.");

        return self::SUCCESS;
    }
}
