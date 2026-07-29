<?php

namespace App\Jobs;

use App\Models\Video;
use App\Services\VideoMetadataService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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

    public function handle(VideoMetadataService $metadataService): void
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
            $this->extractDuration($video, $metadataService);

            $video->refresh();

            if (!$video->duration_seconds || $video->duration_seconds <= 0) {
                throw new \RuntimeException('Duration extraction failed or returned zero');
            }

            $this->generatePreview($video);

            $video->update(['processing_status' => Video::PROCESSING_COMPLETED]);

            Log::info('Video processing completed', ['video_id' => $video->id]);
        } catch (\Exception $e) {
            $video->update(['processing_status' => Video::PROCESSING_FAILED]);
            Log::error('Video processing failed', ['video_id' => $video->id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function extractDuration(Video $video, VideoMetadataService $metadataService): void
    {
        if ($video->duration_seconds && $video->duration_seconds > 0) {
            return;
        }

        $videoPath = Storage::disk('public')->path($video->source_video_path);

        if (!file_exists($videoPath)) {
            throw new \RuntimeException('Video file not found at: ' . $videoPath);
        }

        $duration = $metadataService->extractDurationFromPath($videoPath);

        if ($duration === null || $duration <= 0) {
            throw new \RuntimeException('FFprobe returned invalid duration for video');
        }

        $video->update(['duration_seconds' => $duration]);
        Log::info('Duration extracted', ['video_id' => $video->id, 'duration_seconds' => $duration]);
    }

    private function generatePreview(Video $video): void
    {
        if (!$video->source_video_path) {
            return;
        }

        $isPreviewEnabled = $video->is_free_preview && $video->preview_duration_seconds;

        if (!$isPreviewEnabled) {
            if ($video->preview_video_path) {
                $oldPreview = Storage::disk('public')->path($video->preview_video_path);
                if (file_exists($oldPreview)) {
                    unlink($oldPreview);
                }
                $video->update(['preview_video_path' => null]);
                Log::info('Preview removed (not enabled)', ['video_id' => $video->id]);
            }
            return;
        }

        $ffmpegBinary = config('services.ffmpeg.path', 'ffmpeg');

        try {
            $versionCheck = new Process([$ffmpegBinary, '-version']);
            $versionCheck->setTimeout(5);
            $versionCheck->run();

            if (!$versionCheck->isSuccessful()) {
                Log::info('FFmpeg not available, skipping preview generation', ['video_id' => $video->id]);
                return;
            }
        } catch (\Exception $e) {
            Log::info('FFmpeg not available, skipping preview generation', ['video_id' => $video->id]);
            return;
        }

        $sourcePath = Storage::disk('public')->path($video->source_video_path);

        if (!file_exists($sourcePath)) {
            Log::warning('Source video not found for preview generation', ['video_id' => $video->id]);
            return;
        }

        $previewFilename = 'previews/' . $video->id . '_preview.mp4';
        $previewFullPath = Storage::disk('public')->path($previewFilename);

        Storage::disk('public')->makeDirectory('previews');

        try {
            $duration = min($video->preview_duration_seconds, $video->duration_seconds ?: PHP_INT_MAX);

            $process = new Process([
                $ffmpegBinary,
                '-i', $sourcePath,
                '-t', (string) $duration,
                '-c:v', 'libx264',
                '-preset', 'fast',
                '-crf', '28',
                '-c:a', 'aac',
                '-b:a', '64k',
                '-y',
                $previewFullPath,
            ]);

            $process->setTimeout(120);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \RuntimeException('Preview generation failed: ' . $process->getErrorOutput());
            }

            if (!file_exists($previewFullPath) || filesize($previewFullPath) === 0) {
                throw new \RuntimeException('Preview file was not created or is empty');
            }

            $actualDuration = $this->getFileDuration($previewFullPath);
            if ($actualDuration !== null && $actualDuration < 1) {
                unlink($previewFullPath);
                throw new \RuntimeException('Preview has invalid duration: ' . $actualDuration . 's');
            }

            $video->update(['preview_video_path' => $previewFilename]);

            Log::info('Preview generated', [
                'video_id' => $video->id,
                'path' => $previewFilename,
                'duration_seconds' => $duration,
                'actual_duration' => $actualDuration,
            ]);
        } catch (\Exception $e) {
            if (file_exists($previewFullPath)) {
                unlink($previewFullPath);
            }
            $video->update(['preview_video_path' => null]);
            Log::warning('Preview generation exception', ['video_id' => $video->id, 'error' => $e->getMessage()]);
            throw $e;
        }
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
            Log::warning('Failed to check preview duration', ['path' => $path, 'error' => $e->getMessage()]);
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
