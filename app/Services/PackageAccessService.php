<?php
namespace App\Services;

use App\Models\User;
use App\Models\Package;
use App\Models\Subscription;
use App\Models\ManualAccessGrant;
use Carbon\Carbon;

class PackageAccessService
{
    public function userHasAccessToPackage(User $user, int $packageId): bool
    {
        return $this->getActiveAccess($user, $packageId)->isNotEmpty();
    }

    public function getActiveAccess(User $user, ?int $packageId = null)
    {
        $subscriptions = Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->where(function ($q) use ($packageId) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', Carbon::now());
            });
        if ($packageId) $subscriptions->where('package_id', $packageId);

        $grants = ManualAccessGrant::where('user_id', $user->id)
            ->where('is_active', true)
            ->where(function ($q) use ($packageId) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', Carbon::now());
            });
        if ($packageId) $grants->where('package_id', $packageId);

        $subResults = $subscriptions->get()->map(fn($s) => ['type' => 'subscription', 'id' => $s->id, 'package_id' => $s->package_id, 'ends_at' => $s->ends_at]);
        $grantResults = $grants->get()->map(fn($g) => ['type' => 'manual', 'id' => $g->id, 'package_id' => $g->package_id, 'ends_at' => $g->ends_at]);

        return $subResults->concat($grantResults);
    }

    public function getAccessiblePackageIds(User $user): array
    {
        $access = $this->getActiveAccess($user);
        return $access->pluck('package_id')->unique()->values()->all();
    }

    public function canAccessVideo(?User $user, $video): bool
    {
        if ($video->is_free) return true;
        if ($user === null) return false;
        if ($user->status === 'blocked') return false;
        $packageIds = $video->packages->pluck('id')->all();
        if (!empty($packageIds)) {
            $accessible = $this->getAccessiblePackageIds($user);
            if (count(array_intersect($packageIds, $accessible)) > 0) {
                return true;
            }
        }
        return $this->userHasVideoGrant($user, $video->id);
    }

    public function userHasVideoGrant(User $user, int $videoId): bool
    {
        return ManualAccessGrant::where('user_id', $user->id)
            ->where('video_id', $videoId)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', Carbon::now());
            })
            ->exists();
    }

    public function getVideoAccessStatus($video, ?User $user): string
    {
        if ($video->is_free) return 'free';
        if ($this->canAccessVideo($user, $video)) return 'accessible_paid';
        return 'locked';
    }

    public function getAccessExpiration(User $user, int $packageId): ?Carbon
    {
        $access = $this->getActiveAccess($user, $packageId);
        return $access->pluck('ends_at')->filter()->sort()->first();
    }
}