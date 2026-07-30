<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Package extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'duration_days',
        'trial_days',
        'level',
        'featured',
        'homepage_order',
        'is_active',
        'sort_order',
        'thumbnail_path',
        'banner_path',
        'benefits',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'featured' => 'boolean',
        'benefits' => 'array',
        'duration_days' => 'integer',
        'trial_days' => 'integer',
        'level' => 'integer',
        'sort_order' => 'integer',
        'homepage_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Package $package) {
            if (empty($package->slug)) {
                $package->slug = static::generateUniqueSlug($package->name);
            }
        });

        static::updating(function (Package $package) {
            if ($package->isDirty('name') && !$package->isDirty('slug')) {
                $package->slug = static::generateUniqueSlug($package->name, $package->id);
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);

        if (empty($slug)) {
            $slug = Str::random(16);
        }

        $originalSlug = $slug;
        $counter = 1;

        $query = static::where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        while ($query->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $query = static::where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
            $counter++;
        }

        return $slug;
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function videos()
    {
        return $this->belongsToMany(Video::class, 'package_video', 'package_id', 'video_id')
            ->withPivot(['episode_number', 'sort_order', 'is_featured', 'available_from', 'available_until'])
            ->orderByRaw('CASE WHEN package_video.episode_number IS NULL THEN 1 ELSE 0 END')
            ->orderBy('package_video.episode_number')
            ->orderBy('package_video.sort_order')
            ->orderBy('videos.id');
    }

    public function sortedVideos()
    {
        return $this->videos();
    }

    public function categories()
    {
        return $this->belongsToMany(VideoCategory::class, 'category_package', 'package_id', 'category_id');
    }

    public function manualGrants()
    {
        return $this->hasMany(ManualAccessGrant::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getIsFeaturedAttribute(): bool
    {
        return (bool) $this->featured;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path ? asset('uploads/' . $this->thumbnail_path) : null;
    }

    public function getFormattedDurationAttribute(): ?string
    {
        if (!$this->duration_days) {
            return null;
        }

        $weeks = floor($this->duration_days / 7);
        $days = $this->duration_days % 7;

        if ($weeks > 0) {
            return $weeks . ' هفته';
        }

        return $days . ' روز';
    }

    public function getLevelLabelAttribute(): ?string
    {
        return match($this->level) {
            1 => 'مبتدی',
            2 => 'متوسط',
            3 => 'پیشرفته',
            default => null,
        };
    }

    public function getShortDescriptionOrFallbackAttribute(): string
    {
        return $this->short_description ?: 'توضیحی ثبت نشده است.';
    }
}
