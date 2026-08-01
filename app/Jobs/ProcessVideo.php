<?php

namespace App\Jobs;

use App\Models\Video;
use App\Services\MediaStorageService;
use App\Services\VideoMetadataService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class ProcessVideo implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 3600;
    public bool $failOnTimeout = true;

    public function __construct(public int $videoId)
    {
        $this->onQueue(config('media.processing_queue', 'videos'));
    }

    public function backoff(): array
    {
        return [60, 300, 900];
    }

    public function handle(VideoMetadataService $metadataService, MediaStorageService $mediaStorage): void
    {
        $video = Video::find($this->videoId);

        if (!$video) {
            Log::warning('ProcessVideo: Video not found', ['video_id' => $this->videoId]);
            return;
        }

        if ($video->processing_status === Video::PROCESSING_COMPLETED) {
            Log::info('ProcessVideo: Already completed', ['video_id' => $this->videoId]);
            return;
        }

        if (!$video->source_video_path) {
            Log::info('ProcessVideo: No source video file; staying pending', ['video_id' => $this->videoId]);
            $video->update(['processing_status' => Video::PROCESSING_PENDING]);
            return;
        }

        $video->update(['processing_status' => Video::PROCESSING_PROCESSING]);

        try {
            $this->extractDuration($video, $metadataService, $mediaStorage);

            $video->refresh();

            if (!$video->duration_seconds || $video->duration_seconds <= 0) {
                throw new \RuntimeException('Duration extraction failed or returned zero');
            }

            $video->update(['processing_status' => Video::PROCESSING_COMPLETED]);

            Log::info('Video processing completed', ['video_id' => $video->id]);
        } catch (\Exception $e) {
            $video->update(['processing_status' => Video::PROCESSING_FAILED]);
            Log::error('Video processing failed', ['video_id' => $video->id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function extractDuration(Video $video, VideoMetadataService $metadataService, MediaStorageService $mediaStorage): void
    {
        if ($video->duration_seconds && $video->duration_seconds > 0) {
            return;
        }

        $videoPath = $mediaStorage->resolvePath($video->source_video_path);

        if ($videoPath === null) {
            throw new \RuntimeException('Video file not found at: ' . $video->source_video_path);
        }

        $duration = $metadataService->extractDurationFromPath($videoPath);

        if ($duration === null || $duration <= 0) {
            throw new \RuntimeException('FFprobe returned invalid duration for video');
        }

        $video->update(['duration_seconds' => $duration]);
        Log::info('Duration extracted', ['video_id' => $video->id, 'duration_seconds' => $duration]);
    }

    private function getFileDuration(string $path): ?int
    {
        $ffprobeBinary = config('services.ffprobe.path', 'ffprobe');

        try {
            $process = new Process([
                $ffprobeBinary,
                '-v', 'quiet',
                '-print_format', 'json',
                '-show_format',
                $path,
            ]);
            $process->setTimeout(15);
            $process->run();

            if (!$process->isSuccessful()) {
                return null;
            }

            $output = json_decode($process->getOutput(), true);
            if (isset($output['format']['duration'])) {
                return (int) round((float) $output['format']['duration']);
            }
        } catch (\Exception $e) {
            Log::warning('Failed to get video duration', ['path' => $path, 'error' => $e->getMessage()]);
        }

        return null;
    }

    public function failed(\Throwable $exception): void
    {
        $video = Video::find($this->videoId);
        if ($video) {
            $video->update(['processing_status' => Video::PROCESSING_FAILED]);
        }
    }
}
