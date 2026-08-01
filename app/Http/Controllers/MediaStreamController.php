<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Services\MediaStorageService;
use App\Services\VideoPlaybackService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MediaStreamController extends Controller
{
    public function __construct(
        protected VideoPlaybackService $playbackService,
        protected MediaStorageService $mediaStorage
    ) {}

    public function stream(Video $video)
    {
        $user = Auth::user();
        $resolution = $this->playbackService->resolve($video, $user);

        if ($user && $user->status !== 'active' && $resolution['mode'] !== VideoPlaybackService::MODE_FULL_FREE) {
            abort(403, 'شما به این ویدیو دسترسی ندارید.');
        }

        if (!in_array($resolution['mode'], [VideoPlaybackService::MODE_FULL_HLS, VideoPlaybackService::MODE_FULL_PROGRESSIVE, VideoPlaybackService::MODE_FULL_FREE])) {
            abort(403, 'شما به این ویدیو دسترسی ندارید.');
        }

        $path = $this->mediaStorage->resolvePath($resolution['path'] ?? null);

        if ($path === null) {
            abort(404, 'فایل ویدیو یافت نشد.');
        }

        return $this->streamFile($path, $this->getMimeType($path));
    }

    protected function streamFile(string $path, string $contentType)
    {
        $fileSize = filesize($path);

        $headers = [
            'Content-Type' => $contentType,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'private, no-store',
        ];

        // A single-range request is served as 206. Multi-range requests fall back
        // to a full 200 response because multipart/byteranges is not supported.
        if (isset($_SERVER['HTTP_RANGE']) && !str_contains($_SERVER['HTTP_RANGE'], ',')) {
            return $this->streamRange($path, $fileSize, $contentType, $_SERVER['HTTP_RANGE']);
        }

        $headers['Content-Length'] = $fileSize;

        return response()->stream(function () use ($path) {
            $this->readFileChunked($path);
        }, 200, $headers);
    }

    protected function streamRange(string $path, int $fileSize, string $contentType, string $rangeHeader)
    {
        if (preg_match('/bytes=(\d+)-(\d*)/i', $rangeHeader, $matches)) {
            $start = (int) $matches[1];
            $end = $matches[2] !== '' ? (int) $matches[2] : $fileSize - 1;
        } elseif (preg_match('/bytes=-(\d+)/i', $rangeHeader, $matches)) {
            $suffixLength = (int) $matches[1];
            $start = max(0, $fileSize - $suffixLength);
            $end = $fileSize - 1;
        } else {
            return response()->make('', 416, [
                'Content-Range' => 'bytes */' . $fileSize,
            ]);
        }

        if ($start >= $fileSize || $start > $end) {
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
            'Cache-Control' => 'private, no-store',
        ];

        return response()->stream(function () use ($path, $start, $length) {
            $handle = fopen($path, 'rb');
            if ($handle) {
                fseek($handle, $start);
                $sent = 0;
                while ($sent < $length && !feof($handle)) {
                    if (connection_aborted()) {
                        break;
                    }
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
                if (connection_aborted()) {
                    break;
                }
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
