<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserPhoto;
use App\Models\WatchHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class MemberDashboardService
{
    protected PackageAccessService $accessService;
    protected PhotoScheduleService $photoScheduleService;

    public function __construct(
        PackageAccessService $accessService,
        PhotoScheduleService $photoScheduleService
    ) {
        $this->accessService = $accessService;
        $this->photoScheduleService = $photoScheduleService;
    }

    public function getDashboardData(User $user): array
    {
        $user->load('profile');

        $activePackageIds = $this->accessService->getAccessiblePackageIds($user);
        $activePackages = collect();
        $packagesProgress = [];
        if (!empty($activePackageIds)) {
            $activePackages = \App\Models\Package::whereIn('id', $activePackageIds)
                ->with(['videos' => function ($q) {
                    $q->published()->orderBy('sort_order');
                }])->get();

            $completedVideoIds = $user->watchHistories()
                ->whereNotNull('completed_at')
                ->pluck('video_id')
                ->toArray();

            foreach ($activePackages as $pkg) {
                $totalVideos = $pkg->videos->count();
                $completedVideos = $pkg->videos->filter(fn($v) => in_array($v->id, $completedVideoIds))->count();
                $packagesProgress[$pkg->id] = [
                    'total' => $totalVideos,
                    'completed' => $completedVideos,
                    'percent' => $totalVideos > 0 ? round(($completedVideos / $totalVideos) * 100) : 0,
                ];
            }
        }

        $activeSubscription = $user->activeSubscriptions()
            ->with('package')
            ->orderByDesc('created_at')
            ->first();

        $continueWatching = $user->watchHistories()
            ->whereNull('completed_at')
            ->with('video')
            ->orderByDesc('last_watched_at')
            ->limit(5)
            ->get();

        $overduePhotos = false;
        try {
            $overduePhotos = $this->photoScheduleService->getOverduePhotos($user);
        } catch (\Exception $e) {
            $overduePhotos = false;
        }

        $profile = $user->profile;
        $completedVideosCount = $user->watchHistories()->whereNotNull('completed_at')->count();
        $startedVideosCount = $user->watchHistories()->whereNull('completed_at')->count();
        $totalPhotosCount = $user->photos()->whereNotNull('uploaded_at')->count();
        $latestPhoto = $user->photos()->whereNotNull('uploaded_at')->latest('uploaded_at')->first();

        $totalAccessibleVideos = 0;
        foreach ($activePackages as $pkg) {
            $totalAccessibleVideos += $pkg->videos->count();
        }

        $profileCompletion = $this->calculateProfileCompletion($user, $profile);

        $nextBestAction = $this->determineNextBestAction(
            $profileCompletion, $activeSubscription, $overduePhotos, $continueWatching, $startedVideosCount
        );

        $sub = $activeSubscription;
        $daysRemaining = null;
        $totalDays = null;
        $elapsed = 0;
        $subscriptionProgress = 0;
        if ($sub) {
            $daysRemaining = $sub->ends_at ? max(0, (int) \Carbon\Carbon::now()->diffInDays($sub->ends_at, false)) : null;
            $totalDays = ($sub->ends_at && $sub->starts_at) ? max(1, (int) $sub->starts_at->diffInDays($sub->ends_at, false)) : null;
            $elapsed = $sub->starts_at ? (int) $sub->starts_at->diffInDays(now(), false) : 0;
            $subscriptionProgress = $totalDays ? min(100, max(0, ($elapsed / $totalDays) * 100)) : 0;
        }

        $weightDiff = null;
        if ($profile && !empty($profile->starting_weight) && !empty($profile->current_weight)) {
            $weightDiff = round($profile->current_weight - $profile->starting_weight, 1);
        }

        return [
            'user' => $user,
            'profile' => $profile,
            'activePackages' => $activePackages,
            'packagesProgress' => $packagesProgress,
            'activeSubscription' => $activeSubscription,
            'continueWatching' => $continueWatching,
            'overduePhotos' => $overduePhotos,
            'completedVideosCount' => $completedVideosCount,
            'startedVideosCount' => $startedVideosCount,
            'totalPhotosCount' => $totalPhotosCount,
            'latestPhoto' => $latestPhoto,
            'totalAccessibleVideos' => $totalAccessibleVideos,
            'profileCompletion' => $profileCompletion,
            'nextBestAction' => $nextBestAction,
            'daysRemaining' => $daysRemaining,
            'totalDays' => $totalDays,
            'subscriptionProgress' => $subscriptionProgress,
            'weightDiff' => $weightDiff,
        ];
    }

    protected function calculateProfileCompletion($user, $profile): array
    {
        $fields = [
            'name' => !empty($user->name),
            'email' => !empty($user->email),
            'phone' => $profile && !empty($profile->phone),
            'birth_date' => $profile && !empty($profile->birth_date),
            'gender' => $profile && !empty($profile->gender),
            'height' => $profile && !empty($profile->height),
            'current_weight' => $profile && !empty($profile->current_weight),
            'fitness_goal' => $profile && !empty($profile->fitness_goal),
            'experience_level' => $profile && !empty($profile->experience_level),
            'bio' => $profile && !empty($profile->bio),
            'profile_photo' => $profile && !empty($profile->profile_photo_path),
        ];

        $filled = collect($fields)->filter()->count();
        $total = count($fields);
        $percent = $total > 0 ? round(($filled / $total) * 100) : 0;

        $missingFields = collect($fields)->filter()->isEmpty()
            ? []
            : collect($fields)->filter(fn($v) => !$v)->keys()->all();

        return [
            'fields' => $fields,
            'filled' => $filled,
            'total' => $total,
            'percent' => $percent,
            'is_complete' => $percent >= 90,
            'missing_fields' => $missingFields,
        ];
    }

    protected function determineNextBestAction(
        array $profileCompletion,
        $activeSubscription,
        $overduePhotos,
        Collection $continueWatching,
        int $startedVideosCount
    ): ?array {
        if (!$profileCompletion['is_complete']) {
            return [
                'type' => 'profile',
                'title' => 'پروفایل ورزشی خود را کامل کنید',
                'desc' => 'تکمیل اطلاعات به شخصی‌سازی بهتر برنامه‌های شما کمک می‌کند.',
                'route' => route('member.profile.edit'),
                'routeLabel' => 'تکمیل پروفایل',
                'color' => 'info',
                'priority' => 1,
            ];
        }

        if ($continueWatching->count() > 0) {
            $first = $continueWatching->first();
            if ($first->video) {
                return [
                    'type' => 'continue_watching',
                    'title' => 'ادامه تماشای ' . $first->video->title,
                    'desc' => round($first->highest_watched_percentage ?? 0) . '% مشاهده شده',
                    'route' => route('videos.show', $first->video->slug),
                    'routeLabel' => 'ادامه تماشا',
                    'color' => 'brand',
                    'priority' => 2,
                ];
            }
        }

        if ($overduePhotos) {
            return [
                'type' => 'photo',
                'title' => 'زمان ثبت عکس پیشرفت است',
                'desc' => 'برای مقایسه روند بدنی، عکس دوره جدید را ثبت کنید.',
                'route' => route('member.profile.photos'),
                'routeLabel' => 'آپلود عکس',
                'color' => 'warning',
                'priority' => 3,
            ];
        }

        if (!$activeSubscription) {
            return [
                'type' => 'package',
                'title' => 'پکیج تمرینی انتخاب کنید',
                'desc' => 'دسترسی به ویدیوها و برنامه‌های تمرینی با انتخاب پکیج فعال می‌شود.',
                'route' => route('packages.index'),
                'routeLabel' => 'مشاهده پکیج‌ها',
                'color' => 'brand',
                'priority' => 4,
            ];
        }

        return null;
    }
}
