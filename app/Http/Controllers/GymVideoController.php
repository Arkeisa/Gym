<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoCategory;
use App\Models\VideoComment;
use App\Models\Package;
use App\Services\VideoProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class GymVideoController extends Controller
{
    protected VideoProgressService $progressService;

    protected array $validSorts = [
        'newest' => ['column' => 'published_at', 'direction' => 'desc'],
        'oldest' => ['column' => 'published_at', 'direction' => 'asc'],
        'shortest' => ['column' => 'duration_seconds', 'direction' => 'asc'],
        'longest' => ['column' => 'duration_seconds', 'direction' => 'desc'],
        'title_az' => ['column' => 'title', 'direction' => 'asc'],
        'title_za' => ['column' => 'title', 'direction' => 'desc'],
        'sort_order' => ['column' => 'sort_order', 'direction' => 'asc'],
    ];

    protected array $validDurations = [
        '0-10' => [0, 600],
        '10-20' => [600, 1200],
        '20-60' => [1200, 3600],
        '60+' => [3600, 86400],
    ];

    protected array $validDifficulties = ['beginner', 'intermediate', 'advanced'];

    public function __construct(VideoProgressService $progressService)
    {
        $this->progressService = $progressService;
    }

    public function index(Request $request)
    {
        $validated = $this->validateFilters($request);

        $query = Video::published()->ready()->with(['categories', 'packages']);

        $this->applyAccessScope($query);

        $this->applyFilters($query, $validated);

        $sort = $validated['sort'] ?? 'sort_order';
        $sortConfig = $this->validSorts[$sort] ?? $this->validSorts['sort_order'];
        $query->orderBy($sortConfig['column'], $sortConfig['direction']);

        $videos = $query->paginate(12)->withQueryString();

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
            'totalPublished'
        ));
    }

    public function show(Video $video)
    {
        if (!$video->is_free_preview && Auth::check()) {
            $user = Auth::user();
            $accessiblePackageIds = $user->accessiblePackageIds();
            $videoPackageIds = $video->packages->pluck('id')->toArray();

            if (empty(array_intersect($accessiblePackageIds, $videoPackageIds))) {
                abort(403, 'شما به این ویدیو دسترسی ندارید.');
            }
        } elseif (!$video->is_free_preview) {
            abort(403, 'برای مشاهده این ویدیو وارد شوید.');
        }

        $video->load(['categories', 'packages']);
        $resumePosition = auth()->check() ? $this->progressService->getResumePosition(Auth::user(), $video) : null;

        $watchHistory = auth()->check() ? Auth::user()->watchHistories()
            ->where('video_id', $video->id)
            ->first() : null;

        $comments = VideoComment::where('video_id', $video->id)
            ->with('user')
            ->latest()
            ->paginate(10);

        $commentsCount = VideoComment::where('video_id', $video->id)->count();

        return view('gym.videos.show', compact('video', 'resumePosition', 'watchHistory', 'comments', 'commentsCount'));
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
                $query->where(function ($q) use ($accessiblePackageIds) {
                    $q->whereHas('packages', function ($pq) use ($accessiblePackageIds) {
                        $pq->whereIn('packages.id', $accessiblePackageIds);
                    })->orWhere('is_free_preview', true);
                });
            } else {
                $query->where('is_free_preview', true);
            }
        } else {
            $query->where('is_free_preview', true);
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
            'free' => ['nullable', 'boolean'],
        ]);
    }

    protected function applyAccessScope($query): void
    {
        if (!Auth::check()) {
            $query->where('is_free_preview', true);
        }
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

        if (isset($validated['free']) && $validated['free']) {
            $query->where('is_free_preview', true);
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

        if (!empty($validated['free'])) {
            $filters[] = [
                'key' => 'free',
                'label' => 'پیش‌نمایش رایگان',
                'value' => '1',
            ];
        }

        return $filters;
    }

    protected function getAvailablePackages()
    {
        return Package::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug']);
    }
}
