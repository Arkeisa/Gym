<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoComment;
use App\Services\VideoPlaybackService;
use App\Services\VideoProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GymVideoPlayerController extends Controller
{
    protected VideoPlaybackService $playbackService;
    protected VideoProgressService $progressService;

    public function __construct(
        VideoPlaybackService $playbackService,
        VideoProgressService $progressService
    ) {
        $this->playbackService = $playbackService;
        $this->progressService = $progressService;
    }

    public function play(Video $video)
    {
        $user = Auth::user();

        $playback = $this->playbackService->resolve($video, $user);

        if (in_array($playback['mode'], [VideoPlaybackService::MODE_LOCKED])) {
            abort(403, $playback['message'] ?? 'شما به این ویدیو دسترسی ندارید.');
        }

        $resumePosition = $user ? $this->progressService->getResumePosition($user, $video) : 0;

        $comments = VideoComment::where('video_id', $video->id)
            ->with('user')
            ->latest()
            ->paginate(10);

        $commentsCount = VideoComment::where('video_id', $video->id)->count();

        $relatedVideos = Video::published()->ready()
            ->where('id', '!=', $video->id)
            ->where(function ($q) use ($video) {
                $q->whereHas('packages', fn($q2) => $q2->whereIn('packages.id', $video->packages->pluck('id')))
                  ->orWhereHas('categories', fn($q2) => $q2->whereIn('video_categories.id', $video->categories->pluck('id')));
            })
            ->with(['categories'])
            ->inRandomOrder()
            ->limit(8)
            ->get();

        $video->load(['categories', 'packages']);

        $commentsData = $comments->map(function ($comment) {
            $user = $comment->user;
            $initial = mb_substr($user->name ?? 'ک', 0, 1);
            $colors = [
                'bg-gradient-to-br from-red-400 to-red-600',
                'bg-gradient-to-br from-blue-400 to-blue-600',
                'bg-gradient-to-br from-emerald-400 to-emerald-600',
                'bg-gradient-to-br from-purple-400 to-purple-600',
                'bg-gradient-to-br from-amber-400 to-amber-600',
                'bg-gradient-to-br from-cyan-400 to-cyan-600',
            ];
            $colorIndex = ($user->id ?? 0) % count($colors);

            return [
                'id' => $comment->id,
                'body' => $comment->body,
                'user_name' => $user->name ?? 'کاربر',
                'user_initial' => $initial,
                'user_color' => $colors[$colorIndex],
                'time_ago' => $comment->created_at ? $comment->created_at->diffForHumans() : 'اکنون',
            ];
        });

        return view('gym.videos.player', compact(
            'video', 'playback', 'resumePosition',
            'comments', 'commentsData', 'commentsCount', 'relatedVideos'
        ));
    }

    public function manifest(Video $video)
    {
        $user = Auth::user();

        if (!$this->accessService->canPlay($user, $video)) {
            abort(403);
        }

        if ($video->is_free_preview) {
            abort(403, 'Free preview videos do not have HLS streaming.');
        }

        if (!$video->hls_master_path) {
            abort(404, 'Video stream not available.');
        }

        $path = public_path('uploads/' . $video->hls_master_path);

        if (!file_exists($path)) {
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
