<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\VideoResource;
use App\Models\Video;
use Illuminate\Http\Request;

class GymVideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::published()->with(['categories', 'tags']);

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $videos = $query->withCount('watchHistories')
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 12))
            ->withQueryString();

        return VideoResource::collection($videos);
    }

    public function show($slug)
    {
        $video = Video::where('slug', $slug)->published()
            ->with(['categories', 'tags', 'packages'])
            ->firstOrFail();

        $video->increment('views_count');

        return new VideoResource($video);
    }

    public function related($slug)
    {
        $video = Video::where('slug', $slug)->published()
            ->with(['packages', 'categories'])
            ->firstOrFail();

        $packageIds = $video->packages->pluck('id');
        $categoryIds = $video->categories->pluck('id');

        $related = Video::published()
            ->where('id', '!=', $video->id)
            ->where(function ($q) use ($packageIds, $categoryIds) {
                $q->whereHas('packages', fn($q2) => $q2->whereIn('packages.id', $packageIds))
                  ->orWhereHas('categories', fn($q2) => $q2->whereIn('video_categories.id', $categoryIds));
            })
            ->with(['categories'])
            ->inRandomOrder()
            ->limit(6)
            ->get();

        return VideoResource::collection($related);
    }
}
