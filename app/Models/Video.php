<?php

namespace App\Models;

use App\Services\VideoMetadataService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Video extends Model
{
    use HasFactory;

    const PROCESSING_PENDING = 'pending';
    const PROCESSING_PROCESSING = 'processing';
    const PROCESSING_COMPLETED = 'completed';
    const PROCESSING_FAILED = 'failed';

    const PROCESSING_STATUSES = [
        self::PROCESSING_PENDING,
        self::PROCESSING_PROCESSING,
        self::PROCESSING_COMPLETED,
        self::PROCESSING_FAILED,
    ];

    const PUBLICATION_DRAFT = 'draft';
    const PUBLICATION_PUBLISHED = 'published';
    const PUBLICATION_UNPUBLISHED = 'unpublished';

    const PUBLICATION_STATUSES = [
        self::PUBLICATION_DRAFT,
        self::PUBLICATION_PUBLISHED,
        self::PUBLICATION_UNPUBLISHED,
    ];

    const SALE_MODE_FREE = 'free';
    const SALE_MODE_STANDALONE = 'standalone_paid';
    const SALE_MODE_PACKAGE = 'package_video';

    const SALE_MODES = [
        self::SALE_MODE_FREE,
        self::SALE_MODE_STANDALONE,
        self::SALE_MODE_PACKAGE,
    ];

    protected $fillable = [
        'tenant_id',
        'uploader_id',
        'title',
        'slug',
        'short_description',
        'description',
        'trainer_name',
        'difficulty',
        'goal',
        'equipment',
        'duration_seconds',
        'thumbnail_path',
        'source_video_path',
        'hls_master_path',
        'processing_status',
        'publication_status',
        'comments_enabled',
        'minimum_completion_percentage',
        'minimum_watch_seconds',
        'is_free',
        'is_package_only',
        'price',
        'metadata',
    ];

    protected $casts = [
        'duration_seconds' => 'integer',

        'comments_enabled' => 'boolean',
        'is_free' => 'boolean',
        'is_package_only' => 'boolean',
        'price' => 'decimal:2',
        'minimum_completion_percentage' => 'decimal:2',
        'minimum_watch_seconds' => 'integer',
        'metadata' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (Video $video) {
            if (empty($video->slug)) {
                $video->slug = static::generateUniqueSlug($video->title);
            }
        });

        static::updating(function (Video $video) {
            if ($video->isDirty('title') && !$video->isDirty('slug')) {
                $video->slug = static::generateUniqueSlug($video->title, $video->id);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);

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

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    public function categories()
    {
        return $this->belongsToMany(VideoCategory::class, 'category_video', 'video_id', 'category_id');
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_video', 'video_id', 'package_id')
            ->withPivot(['episode_number', 'is_featured', 'available_from', 'available_until']);
    }

    public function watchHistories()
    {
        return $this->hasMany(WatchHistory::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'user_favorite_videos');
    }

    public function comments()
    {
        return $this->hasMany(VideoComment::class)->latest();
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('publication_status', self::PUBLICATION_PUBLISHED);
    }

    public function scopeReady(Builder $query): Builder
    {
        return $query->where('processing_status', self::PROCESSING_COMPLETED)
            ->orWhere('processing_status', self::PROCESSING_PENDING);
    }

    public function scopeForPackage(Builder $query, int $packageId): Builder
    {
        return $query->whereHas('packages', function ($q) use ($packageId) {
            $q->where('packages.id', $packageId);
        });
    }

    public function getIsPublishedAttribute(): bool
    {
        return $this->publication_status === self::PUBLICATION_PUBLISHED;
    }

    public function saleMode(): string
    {
        if ($this->is_free) {
            return self::SALE_MODE_FREE;
        }

        if ($this->is_package_only) {
            return self::SALE_MODE_PACKAGE;
        }

        return self::SALE_MODE_STANDALONE;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path ? asset('uploads/' . $this->thumbnail_path) : null;
    }

    public function getFormattedDurationAttribute(): ?string
    {
        return VideoMetadataService::formatDuration($this->duration_seconds);
    }

    public function getDurationFormattedAttribute(): ?string
    {
        return $this->formatted_duration;
    }

    public function getTrainerDisplayNameAttribute(): ?string
    {
        return $this->uploader?->displayName ?? $this->trainer_name ?? 'مربی باشگاه';
    }
}
