<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'lastname',
        'email',
        'password',
        'status',
        'athlete_name',
        'email_verified_at',
        'blocked_at',
        'blocked_reason',
        'last_login_at',
        'timezone',
        'locale',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'display_name',
        'profile_photo_url',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'blocked_at' => 'datetime',
    ];

    protected $attributes = [
        'locale' => 'fa',
        'status' => 'active',
    ];

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role');
    }

    public function hasRole(string $roleSlug): bool
    {
        return $this->roles()->where('slug', $roleSlug)->exists();
    }

    public function hasAnyRole(array $roleSlugs): bool
    {
        return $this->roles()->whereIn('slug', $roleSlugs)->exists();
    }

    public function assignRole(string $roleSlug): bool
    {
        $role = Role::where('slug', $roleSlug)->first();
        if (!$role) return false;

        if ($this->roles()->where('slug', $roleSlug)->exists()) {
            return true;
        }

        $this->roles()->attach($role->id);
        return true;
    }

    public function removeRole(string $roleSlug): bool
    {
        $role = Role::where('slug', $roleSlug)->first();
        if (!$role) return false;

        $this->roles()->detach($role->id);
        return true;
    }

    public function hasPermission(string $permissionSlug): bool
    {
        return $this->roles()
            ->whereHas('permissions', function ($q) use ($permissionSlug) {
                $q->where('slug', $permissionSlug);
            })
            ->exists();
    }

    public function hasAnyPermission(array $permissionSlugs): bool
    {
        return $this->roles()
            ->whereHas('permissions', function ($q) use ($permissionSlugs) {
                $q->whereIn('slug', $permissionSlugs);
            })
            ->exists();
    }

    public function isAdmin(): bool
    {
        return $this->hasAnyRole(['super-admin', 'admin']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    public function isMember(): bool
    {
        return $this->hasRole('member') || !$this->roles()->exists();
    }

    public function isBlocked(): bool
    {
        return $this->status === 'blocked';
    }

    public function getDashboardRouteName(): string
    {
        if ($this->isSuperAdmin() || $this->isAdmin()) {
            return 'admin.dashboard';
        }

        return 'member.dashboard';
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscriptions()
    {
        return $this->subscriptions()->where('status', 'active');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function manualGrants()
    {
        return $this->hasMany(ManualAccessGrant::class);
    }

    public function watchHistories()
    {
        return $this->hasMany(WatchHistory::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(Video::class, 'user_favorite_videos');
    }

    public function photos()
    {
        return $this->hasMany(UserPhoto::class);
    }

    public function hasActiveAccess(): bool
    {
        return $this->activeSubscriptions()->exists()
            || $this->manualGrants()->where('is_active', true)->where('ends_at', '>', now())->exists();
    }

    public function hasAccessToPackage(int $packageId): bool
    {
        return $this->activeSubscriptions()->where('package_id', $packageId)->exists()
            || $this->manualGrants()
                ->where('package_id', $packageId)
                ->where('is_active', true)
                ->where('starts_at', '<=', now())
                ->where('ends_at', '>', now())
                ->exists();
    }

    public function accessiblePackageIds(): array
    {
        $subscriptionPackageIds = $this->activeSubscriptions()
            ->pluck('package_id')
            ->toArray();

        $manualPackageIds = $this->manualGrants()
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>', now())
            ->pluck('package_id')
            ->toArray();

        return array_unique(array_merge($subscriptionPackageIds, $manualPackageIds));
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->name . ' ' . $this->lastname);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->athlete_name ?: $this->full_name;
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if ($this->profile && $this->profile->profile_photo_path) {
            return asset('uploads/' . $this->profile->profile_photo_path);
        }
        return null;
    }
}
