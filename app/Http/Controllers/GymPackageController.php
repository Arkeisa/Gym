<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\VideoCategory;
use Illuminate\Http\Request;

class GymPackageController extends Controller
{
    public function index(Request $request)
    {
        $categories = VideoCategory::where('is_active', true)->orderBy('sort_order')->get();

        $categorySlug = $request->query('category');
        $selectedCategory = null;

        $packages = Package::active()->ordered()->with('videos');

        if ($categorySlug) {
            $selectedCategory = VideoCategory::where('is_active', true)
                ->where('slug', $categorySlug)
                ->firstOrFail();

            $packages->whereHas('categories', fn ($q) => $q->where('video_categories.id', $selectedCategory->id));
        }

        $packages = $packages->withCount('videos')->paginate(12)->withQueryString();

        return view('gym.packages.index', compact('packages', 'categories', 'selectedCategory'));
    }

    public function show($slug)
    {
        $package = Package::active()->where('slug', $slug)
            ->with(['videos' => function ($query) {
                $query->published();
            }])->firstOrFail();

        $user = auth()->user();

        $videoAccess = [];
        foreach ($package->videos as $video) {
            $hasAccess = $user && $user->hasAccessToPackage($package->id);
            $videoAccess[$video->id] = [
                'canWatch' => $hasAccess,
                'progress' => $user ? optional($video->watchHistories()->where('user_id', $user->id)->first())->progress_percentage : null,
            ];
        }

        return view('gym.packages.show', compact('package', 'videoAccess'));
    }
}
