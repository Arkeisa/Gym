<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoCategory;
use App\Models\VideoComment;
use App\Models\Package;
use App\Presenters\VideoPresenter;
use App\Services\PackageAccessService;
use App\Services\VideoPlaybackService;
use App\Services\VideoProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class GymVideoController extends Controller
{
    protected VideoProgressService $progressService;
    protected VideoPlaybackService $playbackService;

    protected array $validSorts = [
        'newest' => ['column' => 'created_at', 'direction' => 'desc'],
        'oldest' => ['column' => 'created_at', 'direction' => 'asc'],
        'shortest' => ['column' => 'duration_seconds', 'direction' => 'asc'],
        'longest' => ['column' => 'duration_seconds', 'direction' => 'desc'],
        'title_az' => ['column' => 'title', 'direction' => 'asc'],
        'title_za' => ['column' => 'title', 'direction' => 'desc'],
        'newest_first' => ['column' => 'created_at', 'direction' => 'desc'],
    ];

    protected array $validDurations = [
        '0-10' => [0, 600],
        '10-20' => [600, 1200],
        '20-60' => [1200, 3600],
        '60+' => [3600, 86400],
    ];

    protected array $validDifficulties = ['beginner', 'intermediate', 'advanced'];

    public function __construct(VideoProgressService $progressService, VideoPlaybackService $playbackService)
    {
        $this->progressService = $progressService;
        $this->playbackService = $playbackService;
    }

    public function index(Request $request)
    {
        $validated = $this->validateFilters($request);

        $query = Video::published()->ready()->with(['categories', 'packages']);

        $this->applyAccessScope($query);

        $this->applyFilters($query, $validated);

        $sort = $validated['sort'] ?? 'newest_first';
        $sortConfig = $this->validSorts[$sort] ?? $this->validSorts['newest_first'];
        $query->orderBy($sortConfig['column'], $sortConfig['direction']);

        $videos = $query->paginate(12)->withQueryString();

        $user = Auth::user();
        $presenter = app(VideoPresenter::class);
        $cardData = $videos->mapWithKeys(
            fn ($v) => [$v->id => $presenter->forCard($v, $user)]
        );

        $categories = VideoCategory::where('is_active', true)
            ->withCount(['videos' => function ($q) {
                $q->published()->ready();
            }])
            ->orderBy('sort_order')
            ->get();

        $packages = $this->getAvailablePackages();

        $activeFilters = $this->getActiveFilters($validated);

        $totalPublished = Video::published()->ready()->count();

        return view('gym.videos.index', compact(
            'videos',
            'categories',
            'packages',
            'activeFilters',
            'validated',
            'totalPublished',
            'cardData'
        ));
    }

    public function show(Video $video)
    {
        $user = Auth::user();
        $playback = $this->playbackService->resolve($video, $user);

        $video->load(['categories', 'packages', 'uploader.profile']);
        $resumePosition = auth()->check() ? $this->progressService->getResumePosition($user, $video) : null;

        $watchHistory = auth()->check() ? $user->watchHistories()
            ->where('video_id', $video->id)
            ->first() : null;

        $comments = VideoComment::where('video_id', $video->id)
            ->with('user')
            ->latest()
            ->paginate(10);

        $commentsCount = VideoComment::where('video_id', $video->id)->count();

        $packageEpisodes = $this->loadPackageEpisodes($video);
        $relatedVideos = $this->loadRelatedVideos($video);

        $isPlayable = $this->playbackService->isPlayable($playback);

        $presenter = app(VideoPresenter::class);
        $saleInfo = $presenter->forDetail($video, $user);

        $packageAccessService = app(PackageAccessService::class);
        $episodeAccess = $packageEpisodes->mapWithKeys(fn ($e) => [$e->id => $packageAccessService->getVideoAccessStatus($e, $user)]);
        $relatedAccess = $relatedVideos->mapWithKeys(fn ($r) => [$r->id => $packageAccessService->getVideoAccessStatus($r, $user)]);

        $response = response()->view('gym.videos.show', compact(
            'video', 'resumePosition', 'watchHistory', 'comments', 'commentsCount',
            'playback', 'packageEpisodes', 'relatedVideos', 'isPlayable',
            'episodeAccess', 'relatedAccess', 'saleInfo'
        ));

        // A playable page embeds a temporary signed stream URL. It must never
        // be cached, so a browser-restored (BFCache) or expired copy cannot
        // keep replaying a stale signature. Unplayable pages stay untouched.
        if ($isPlayable) {
            $response->header('Cache-Control', 'private, no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        return $response;
    }

    public function related(Video $video)
    {
        $packageIds = $video->packages->pluck('id');
        $categoryIds = $video->categories->pluck('id');

        $query = Video::published()->ready()
            ->where('id', '!=', $video->id)
            ->where(function ($q) use ($packageIds, $categoryIds) {
                $q->whereHas('packages', fn($q2) => $q2->whereIn('packages.id', $packageIds))
                  ->orWhereHas('categories', fn($q2) => $q2->whereIn('video_categories.id', $categoryIds));
            });

        if (Auth::check()) {
            $accessiblePackageIds = Auth::user()->accessiblePackageIds();
            if (!empty($accessiblePackageIds)) {
                $query->whereHas('packages', function ($pq) use ($accessiblePackageIds) {
                    $pq->whereIn('packages.id', $accessiblePackageIds);
                });
            } else {
                $query->whereRaw('1=0');
            }
        } else {
            $query->whereRaw('1=0');
        }

        $related = $query->with(['categories'])
            ->inRandomOrder()
            ->limit(6)
            ->get();

        return response()->json(['success' => true, 'videos' => $related]);
    }

    protected function validateFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'array'],
            'category.*' => ['string', 'max:100'],
            'difficulty' => ['nullable', 'string', Rule::in($this->validDifficulties)],
            'duration' => ['nullable', 'string', Rule::in(array_keys($this->validDurations))],
            'package' => ['nullable', 'array'],
            'package.*' => ['integer', 'exists:packages,id'],
            'sort' => ['nullable', 'string', Rule::in(array_keys($this->validSorts))],
        ]);
    }

    protected function applyAccessScope($query): void
    {
    }

    protected function applyFilters($query, array $validated): void
    {
        if (!empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('trainer_name', 'like', "%{$search}%");
            });
        }

        if (!empty($validated['category'])) {
            $query->whereHas('categories', function ($q) use ($validated) {
                $q->whereIn('slug', $validated['category']);
            });
        }

        if (!empty($validated['difficulty'])) {
            $query->where('difficulty', $validated['difficulty']);
        }

        if (!empty($validated['duration']) && isset($this->validDurations[$validated['duration']])) {
            [$min, $max] = $this->validDurations[$validated['duration']];
            $query->whereBetween('duration_seconds', [$min, $max]);
        }

        if (!empty($validated['package'])) {
            $query->whereHas('packages', function ($q) use ($validated) {
                $q->whereIn('packages.id', $validated['package']);
            });
        }

    }
    protected function getActiveFilters(array $validated): array
    {
        $filters = [];

        if (!empty($validated['search'])) {
            $filters[] = [
                'key' => 'search',
                'label' => 'جستجو: ' . $validated['search'],
                'value' => $validated['search'],
            ];
        }

        if (!empty($validated['category']) && is_array($validated['category'])) {
            $catNames = VideoCategory::whereIn('slug', $validated['category'])->pluck('name', 'slug');
            foreach ($validated['category'] as $slug) {
                $filters[] = [
                    'key' => 'category[]',
                    'label' => $catNames[$slug] ?? $slug,
                    'value' => $slug,
                    'param' => 'category[]',
                ];
            }
        }

        if (!empty($validated['difficulty'])) {
            $labels = ['beginner' => 'مبتدی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته'];
            $filters[] = [
                'key' => 'difficulty',
                'label' => 'سطح: ' . ($labels[$validated['difficulty']] ?? $validated['difficulty']),
                'value' => $validated['difficulty'],
            ];
        }

        if (!empty($validated['duration'])) {
            $labels = [
                '0-10' => 'زیر ۱۰ دقیقه',
                '10-20' => '۱۰ تا ۲۰ دقیقه',
                '20-60' => '۲۰ تا ۶۰ دقیقه',
                '60+' => 'بالای ۶۰ دقیقه',
            ];
            $filters[] = [
                'key' => 'duration',
                'label' => 'مدت: ' . ($labels[$validated['duration']] ?? $validated['duration']),
                'value' => $validated['duration'],
            ];
        }

        if (!empty($validated['package']) && is_array($validated['package'])) {
            $pkgNames = Package::whereIn('id', $validated['package'])->pluck('name', 'id');
            foreach ($validated['package'] as $id) {
                $filters[] = [
                    'key' => 'package[]',
                    'label' => $pkgNames[$id] ?? $id,
                    'value' => $id,
                    'param' => 'package[]',
                ];
            }
        }

        return $filters;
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
            ->orderBy('created_at', 'desc')
            ->get();
    }

    protected function loadRelatedVideos(Video $video): \Illuminate\Support\Collection
    {
        $categoryIds = $video->categories->pluck('id');

        if ($categoryIds->isEmpty()) {
            return collect();
        }

        $query = Video::published()->ready()
            ->where('id', '!=', $video->id)
            ->whereHas('categories', fn ($q) => $q->whereIn('video_categories.id', $categoryIds))
            ->with('categories');

        $video->packages->pluck('id')->filter()->each(function ($pid) use ($query) {
            $query->orWhereHas('packages', fn ($q) => $q->where('packages.id', $pid));
        });

        return $query->inRandomOrder()
            ->limit(6)
            ->get();
    }

    protected function getAvailablePackages()
    {
        return Package::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug']);
    }
}
