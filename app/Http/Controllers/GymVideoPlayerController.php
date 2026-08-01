<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Services\MediaStorageService;
use App\Services\VideoPlaybackService;
use App\Services\VideoProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GymVideoPlayerController extends Controller
{
    protected VideoPlaybackService $playbackService;
    protected VideoProgressService $progressService;
    protected MediaStorageService $mediaStorage;

    public function __construct(
        VideoPlaybackService $playbackService,
        VideoProgressService $progressService,
        MediaStorageService $mediaStorage
    ) {
        $this->playbackService = $playbackService;
        $this->progressService = $progressService;
        $this->mediaStorage = $mediaStorage;
    }

    public function play(Video $video)
    {
        return redirect()->route('videos.show', $video->slug, 301);
    }

    public function manifest(Video $video)
    {
        $user = Auth::user();

        $resolution = $this->playbackService->resolve($video, $user);

        if (!in_array($resolution['mode'], [VideoPlaybackService::MODE_FULL_HLS, VideoPlaybackService::MODE_FULL_PROGRESSIVE])) {
            abort(403);
        }

        if (!$video->hls_master_path) {
            abort(404, 'Video stream not available.');
        }

        $path = $this->mediaStorage->resolvePath($video->hls_master_path);

        if ($path === null) {
            abort(404, 'Video file not found.');
        }

        return response()->file($path, [
            'Content-Type' => 'application/vnd.apple.mpegurl',
            'Cache-Control' => 'no-cache',
        ]);
    }

    public function updateProgress(Request $request, Video $video)
    {
        try {
            $request->validate([
                'position' => 'required|numeric|min:0',
                'total_watched' => 'required|numeric|min:0',
            ]);

            $history = $this->progressService->updateProgress(
                Auth::user(),
                $video,
                $request->position,
                $request->total_watched
            );

            return response()->json([
                'success' => true,
                'completed' => $history->completed_at !== null,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Invalid progress data.'], 422);
        } catch (\Exception $e) {
            Log::error('Error updating video progress: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error updating progress.'], 500);
        }
    }

    public function complete(Video $video)
    {
        try {
            $user = Auth::user();
            $history = $this->progressService->markCompleted($user, $video);

            return response()->json(['success' => true, 'completed_at' => $history->completed_at]);
        } catch (\Exception $e) {
            Log::error('Error marking video complete: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error completing video.'], 500);
        }
    }
}
