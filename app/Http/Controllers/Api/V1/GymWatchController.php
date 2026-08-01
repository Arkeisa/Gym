<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\WatchHistoryResource;
use App\Models\Video;
use App\Services\VideoAccessService;
use App\Services\VideoProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class GymWatchController extends Controller
{
    protected VideoAccessService $accessService;
    protected VideoProgressService $progressService;

    public function __construct(VideoAccessService $accessService, VideoProgressService $progressService)
    {
        $this->accessService = $accessService;
        $this->progressService = $progressService;
    }

    public function manifest(Video $video)
    {
        $user = auth()->user();

        if (!$this->accessService->canPlay($user, $video)) {
            return response()->json(['message' => 'You do not have access to this video.'], 403);
        }

        return response()->json([
            'url' => URL::temporarySignedRoute(
                'media.stream',
                now()->addMinutes(config('media.stream_url_ttl_minutes', 60)),
                ['video' => $video->id]
            ),
            'hls_url' => null,
            'duration' => $video->duration_seconds,
            'thumbnail' => $video->thumbnail_path,
        ]);
    }

    public function updateProgress(Request $request, Video $video)
    {
        $request->validate([
            'position' => 'required|numeric|min:0',
            'total_watched' => 'required|numeric|min:0',
        ]);

        $history = $this->progressService->updateProgress(
            $request->user(),
            $video,
            $request->position,
            $request->total_watched
        );

        return new WatchHistoryResource($history);
    }
}
