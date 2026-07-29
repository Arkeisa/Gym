<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Services\VideoPlaybackService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MediaStreamController extends Controller
{
    public function __construct(
        protected VideoPlaybackService $playbackService
    ) {}

    public function stream(Video $video)
    {
        $user = Auth::user();
        $resolution = $this->playbackService->resolve($video, $user);

        if (!in_array($resolution['mode'], [VideoPlaybackService::MODE_FULL_HLS, VideoPlaybackService::MODE_FULL_PROGRESSIVE])) {
            abort(403, 'شما به این ویدیو دسترسی ندارید.');
        }

        $path = public_path('uploads/' . $resolution['path']);

        if (!file_exists($path)) {
            abort(404, 'فایل ویدیو یافت نشد.');
        }

        return $this->streamFile($path, $this->getMimeType($path));
    }

    public function preview(Video $video)
    {
        $user = Auth::user();
        $resolution = $this->playbackService->resolve($video, $user);

        if ($resolution['mode'] !== VideoPlaybackService::MODE_PREVIEW) {
            if ($resolution['mode'] === VideoPlaybackService::MODE_LOCKED) {
                abort(403, 'پیش‌نمایش برای این ویدیو فعال نیست.');
            }
            abort(403, 'شما به پیش‌نمایش دسترسی ندارید.');
        }

        $path = public_path('uploads/' . $resolution['path']);

        if (!file_exists($path)) {
            abort(404, 'فایل پیش‌نمایش یافت نشد.');
        }

        return $this->streamFile($path, $this->getMimeType($path));
    }

    protected function streamFile(string $path, string $contentType)
    {
        $fileSize = filesize($path);

        $headers = [
            'Content-Type' => $contentType,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'no-cache, must-revalidate',
        ];

        if (isset($_SERVER['HTTP_RANGE'])) {
            return $this->streamRange($path, $fileSize, $contentType, $_SERVER['HTTP_RANGE']);
        }

        return response()->stream(function () use ($path) {
            $this->readFileChunked($path);
        }, 200, $headers);
    }

    protected function streamRange(string $path, int $fileSize, string $contentType, string $rangeHeader)
    {
        if (!preg_match('/bytes=\h*(\d+)-(\d*)/i', $rangeHeader, $matches)) {
            return response()->make('', 416, [
                'Content-Range' => 'bytes */' . $fileSize,
            ]);
        }

        $start = (int) $matches[1];
        $end = $matches[2] !== '' ? (int) $matches[2] : $fileSize - 1;

        if ($start >= $fileSize) {
            return response()->make('', 416, [
                'Content-Range' => 'bytes */' . $fileSize,
            ]);
        }

        $end = min($end, $fileSize - 1);
        $length = $end - $start + 1;

        $headers = [
            'Content-Type' => $contentType,
            'Content-Range' => sprintf('bytes %d-%d/%d', $start, $end, $fileSize),
            'Content-Length' => $length,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'no-cache, must-revalidate',
        ];

        return response()->stream(function () use ($path, $start, $length) {
            $handle = fopen($path, 'rb');
            if ($handle) {
                fseek($handle, $start);
                $sent = 0;
                while ($sent < $length && !feof($handle)) {
                    $chunk = min(8192 * 16, $length - $sent);
                    echo fread($handle, $chunk);
                    $sent += $chunk;
                    flush();
                }
                fclose($handle);
            }
        }, 206, $headers);
    }

    protected function readFileChunked(string $path): void
    {
        $handle = fopen($path, 'rb');
        if ($handle) {
            while (!feof($handle)) {
                echo fread($handle, 8192 * 16);
                flush();
            }
            fclose($handle);
        }
    }

    protected function getMimeType(string $path): string
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return match ($ext) {
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'mov' => 'video/quicktime',
            'm3u8' => 'application/vnd.apple.mpegurl',
            'ts' => 'video/mp2t',
            default => 'application/octet-stream',
        };
    }
}
