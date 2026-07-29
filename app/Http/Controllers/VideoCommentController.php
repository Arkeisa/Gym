<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoComment;
use App\Http\Requests\StoreCommentRequest;
use App\Services\PackageAccessService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VideoCommentController extends Controller
{
    protected PackageAccessService $accessService;

    public function __construct(PackageAccessService $accessService)
    {
        $this->accessService = $accessService;
    }

    public function index(Video $video): JsonResponse
    {
        $comments = VideoComment::where('video_id', $video->id)
            ->with('user')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'comments' => $comments,
        ]);
    }

    public function store(StoreCommentRequest $request, Video $video): JsonResponse
    {
        $user = auth()->user();

        if (!$this->accessService->canAccessVideo($user, $video)) {
            return response()->json(['success' => false, 'message' => 'شما به این ویدیو دسترسی ندارید.'], 403);
        }

        if (!$video->comments_enabled) {
            return response()->json(['success' => false, 'message' => 'نظرات این ویدیو بسته است.'], 422);
        }

        $comment = VideoComment::create([
            'video_id' => $video->id,
            'user_id' => auth()->id(),
            'body' => $request->validated('body'),
        ]);

        $comment->load('user');

        return response()->json([
            'success' => true,
            'message' => 'نظر شما ثبت شد.',
            'comment' => $comment,
        ]);
    }

    public function destroy(Video $video, VideoComment $comment): JsonResponse
    {
        $user = auth()->user();
        if (!$user || (!$user->isAdmin() && $comment->user_id !== $user->id)) {
            return response()->json(['success' => false, 'message' => 'دسترسی غیرمجاز.'], 403);
        }

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'نظر حذف شد.',
        ]);
    }
}
