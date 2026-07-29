<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class VideoMetadataService
{
    protected ?string $ffprobeBinary;

    public function __construct()
    {
        $this->ffprobeBinary = config('services.ffprobe.path', 'ffprobe');
    }

    public function extractDuration(UploadedFile $file): ?int
    {
        return $this->extractDurationFromPath($file->getRealPath());
    }

    public function extractDurationFromPath(string $path): ?int
    {
        if (!$this->isAvailable()) {
            Log::warning('FFprobe not available for metadata extraction');
            return null;
        }

        if (!file_exists($path)) {
            Log::warning('File not found for duration extraction', ['path' => $path]);
            return null;
        }

        try {
            $process = new Process([
                $this->ffprobeBinary,
                '-v', 'quiet',
                '-print_format', 'json',
                '-show_format',
                $path,
            ]);

            $process->setTimeout(30);
            $process->run();

            if (!$process->isSuccessful()) {
                Log::warning('FFprobe process failed', ['error' => $process->getErrorOutput()]);
                return null;
            }

            $output = json_decode($process->getOutput(), true);

            if (isset($output['format']['duration'])) {
                return (int) round((float) $output['format']['duration']);
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Metadata extraction failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function isAvailable(): bool
    {
        try {
            $process = new Process([$this->ffprobeBinary, '-version']);
            $process->setTimeout(5);
            $process->run();
            return $process->isSuccessful();
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function formatDuration(?int $seconds): ?string
    {
        if ($seconds === null || $seconds <= 0) {
            return null;
        }

        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
        }

        return sprintf('%02d:%02d', $minutes, $secs);
    }
}
