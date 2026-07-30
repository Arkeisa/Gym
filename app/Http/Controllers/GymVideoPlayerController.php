<?php

namespace App\Http\Controllers;

use App\Models\Package;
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

        $video->load(['categories', 'packages', 'uploader.profile']);

        $comments = VideoComment::where('video_id', $video->id)
            ->with('user')
            ->latest()
            ->paginate(10);

        $commentsCount = VideoComment::where('video_id', $video->id)->count();

        $packageEpisodes = $this->loadPackageEpisodes($video);
        $relatedVideos = $this->loadRelatedVideos($video);

        $commentsData = $comments->map(function ($comment) {
            $user = $comment->user;
            $displayName = $user->displayName ?? 'کاربر';
            $initial = mb_substr($displayName, 0, 1);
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
                'user' => $user,
                'user_name' => $displayName,
                'user_initial' => $initial,
                'user_color' => $colors[$colorIndex],
                'time_ago' => $comment->created_at ? $comment->created_at->diffForHumans() : 'اکنون',
            ];
        });

        return view('gym.videos.player', compact(
            'video', 'playback', 'resumePosition',
            'comments', 'commentsData', 'commentsCount',
            'packageEpisodes', 'relatedVideos'
        ));
    }

    protected function loadPackageEpisodes(Video $video): \Illuminate\Support\Collection
    {
        $packageIds = $video->packages->pluck('id');

        if ($packageIds->isEmpty()) {
            return collect();
        }

        $hasMultiVideoPackage = Package::whereIn('id', $packageIds)
            ->whereHas('videos', fn ($q) => $q->published()->ready())
            ->get()
            ->contains(fn ($p) => $p->videos()->published()->ready()->count() > 1);

        if (!$hasMultiVideoPackage) {
            return collect();
        }

        return Video::published()->ready()
            ->where('id', '!=', $video->id)
            ->whereHas('packages', fn ($q) => $q->whereIn('packages.id', $packageIds))
            ->with(['categories', 'packages' => fn ($q) => $q->whereIn('packages.id', $packageIds)])
            ->get()
            ->sortBy(fn ($v) => $v->packages->first()?->pivot?->episode_number ?? 999)
            ->values();
    }

    protected function loadRelatedVideos(Video $video): \Illuminate\Support\Collection
    {
        $categoryIds = $video->categories->pluck('id');

        if ($categoryIds->isEmpty()) {
            return collect();
        }

        return Video::published()->ready()
            ->where('id', '!=', $video->id)
            ->whereHas('categories', fn ($q) => $q->whereIn('video_categories.id', $categoryIds))
            ->with('categories')
            ->inRandomOrder()
            ->limit(8)
            ->get();
    }

    public function manifest(Video $video)
    {
        $user = Auth::user();

        $resolution = $this->playbackService->resolve($video, $user);

        if (!in_array($resolution['mode'], [VideoPlaybackService::MODE_FULL_HLS])) {
            abort(403);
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
