<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class GymPackageController extends Controller
{
    public function index()
    {
        $packages = Package::active()->ordered()->with('videos')->paginate(12);

        return view('gym.packages.index', compact('packages'));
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
            $isFree = $video->is_free_preview;
            $hasAccess = $user && $user->hasAccessToPackage($package->id);
            $videoAccess[$video->id] = [
                'canWatch' => $isFree || $hasAccess,
                'progress' => $user ? optional($video->watchHistories()->where('user_id', $user->id)->first())->progress_percentage : null,
            ];
        }

        return view('gym.packages.show', compact('package', 'videoAccess'));
    }
}
