<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Video;
use App\Models\OwnerProfile;
use App\Models\PageContent;
use App\Models\VideoCategory;
use App\Models\User;
use App\Models\Discount;
use App\Presenters\VideoPresenter;
use App\Services\CartService;
use App\Services\PackageAccessService;
use Illuminate\Http\Request;

class GymHomeController extends Controller
{
    public function index(Request $request)
    {
        $featuredPackages = Package::active()->featured()
            ->whereNotNull('homepage_order')
            ->whereBetween('homepage_order', [1, 6])
            ->orderBy('homepage_order')
            ->withCount([
                'videos as published_videos_count' => fn ($q) => $q->where('publication_status', 'published'),
            ])
            ->get();

        $popularVideos = Video::published()
            ->with(['categories', 'packages'])
            ->withCount(['watchHistories as views_count'])
            ->orderByDesc('views_count')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        if ($popularVideos->count() < 6) {
            $existingIds = $popularVideos->pluck('id');
            $fillCount = 6 - $popularVideos->count();
            $fallbackVideos = Video::published()
                ->when($existingIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $existingIds))
                ->with(['categories', 'packages'])
                ->latest('created_at')
                ->limit($fillCount)
                ->get();
            $popularVideos = $popularVideos->concat($fallbackVideos);
        }

        $ownerProfile = OwnerProfile::first();

        $stats = [
            'members_count' => User::whereHas('roles', fn ($q) => $q->where('slug', 'member'))->count(),
            'videos_count' => Video::published()->count(),
            'packages_count' => Package::active()->count(),
        ];

        $activeDiscount = Discount::valid()->first();

        $cartService = app(CartService::class);
        $cartCount = $cartService->getCount();
        $cartPackageIds = $cartService->getPackageIds();

        $accessiblePackageIds = [];
        if (auth()->check()) {
            $accessiblePackageIds = auth()->user()->accessiblePackageIds();
        }

        $presenter = app(VideoPresenter::class);
        $popularVideoAccess = $popularVideos->mapWithKeys(
            fn ($v) => [$v->id => $presenter->forCard($v, auth()->user())]
        );

        return view('gym.home.index', compact(
            'featuredPackages',
            'popularVideos',
            'ownerProfile',
            'stats',
            'activeDiscount',
            'cartCount',
            'cartPackageIds',
            'accessiblePackageIds',
            'popularVideoAccess',
        ));
    }
}
