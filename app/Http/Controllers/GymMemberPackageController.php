<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Services\PackageAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GymMemberPackageController extends Controller
{
    public function show(Request $request, $slug)
    {
        $user = Auth::user();

        $package = Package::active()
            ->where('slug', $slug)
            ->with(['videos' => function ($query) {
                $query->published()->orderBy('sort_order');
            }])
            ->firstOrFail();

        $access = app(PackageAccessService::class)->getActiveAccess($user, $package->id);
        $hasAccess = $access->isNotEmpty();
        $accessSource = $hasAccess ? ($access->first()['type'] ?? null) : null;
        $accessEndsAt = $hasAccess ? ($access->pluck('ends_at')->filter()->min()) : null;

        $videoIds = $package->videos->pluck('id');
        $histories = $user->watchHistories()
            ->whereIn('video_id', $videoIds)
            ->get()
            ->keyBy('video_id');

        $videoAccess = [];
        foreach ($package->videos as $video) {
            $history = $histories->get($video->id);
            $videoAccess[$video->id] = [
                'canWatch' => $hasAccess || $video->is_free,
                'progress' => $history ? round((float) ($history->highest_watched_percentage ?? 0)) : 0,
                'completed' => $history && $history->completed_at !== null,
            ];
        }

        $total = $package->videos->count();
        $completed = $package->videos->filter(fn ($v) => ($videoAccess[$v->id]['completed'] ?? false))->count();
        $packageProgress = [
            'total' => $total,
            'completed' => $completed,
            'percent' => $total > 0 ? round(($completed / $total) * 100) : 0,
        ];

        $firstUnwatched = $package->videos
            ->filter(fn ($v) => !($videoAccess[$v->id]['completed'] ?? false))
            ->sortBy(fn ($v) => $v->pivot->episode_number ?? PHP_INT_MAX)
            ->first();

        return view('member.packages.show', compact(
            'package',
            'hasAccess',
            'accessSource',
            'accessEndsAt',
            'videoAccess',
            'packageProgress',
            'firstUnwatched'
        ));
    }
}
