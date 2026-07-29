<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Http\Resources\WatchHistoryResource;
use App\Services\PackageAccessService;
use App\Models\Package;
use Illuminate\Http\Request;

class GymDashboardController extends Controller
{
    protected PackageAccessService $accessService;

    public function __construct(PackageAccessService $accessService)
    {
        $this->accessService = $accessService;
    }

    public function index()
    {
        $user = auth()->user();
        $user->load('profile');

        $activePackageIds = $this->accessService->getAccessiblePackageIds($user);
        $activeSubscription = $user->activeSubscriptions()->with('package')->first();

        $continueWatching = $user->watchHistories()
            ->whereNull('completed_at')
            ->with('video')
            ->orderByDesc('last_watched_at')
            ->limit(5)
            ->get();

        $totalWatched = $user->watchHistories()->completed()->count();

        return response()->json([
            'success' => true,
            'data' => [
                'active_subscription' => $activeSubscription ? new \App\Http\Resources\SubscriptionResource($activeSubscription) : null,
                'continue_watching' => WatchHistoryResource::collection($continueWatching),
                'stats' => [
                    'total_watched' => $totalWatched,
                ],
            ],
        ]);
    }
}
