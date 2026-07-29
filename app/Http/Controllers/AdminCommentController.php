<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AdminCommentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function toggleComments(Request $request, Video $video): JsonResponse
    {
        $request->validate([
            'comments_enabled' => 'required|boolean',
        ]);

        $video->update(['comments_enabled' => $request->boolean('comments_enabled')]);

        return response()->json([
            'success' => true,
            'comments_enabled' => $video->comments_enabled,
            'message' => $video->comments_enabled ? 'نظرات فعال شد.' : 'نظرات بسته شد.',
        ]);
    }
}
