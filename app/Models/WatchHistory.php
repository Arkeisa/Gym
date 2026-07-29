<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class WatchHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'video_id',
        'subscription_id',
        'last_position_seconds',
        'total_watched_seconds',
        'highest_watched_percentage',
        'first_watched_at',
        'last_watched_at',
        'completed_at',
        'playback_count',
        'last_device_metadata',
    ];

    protected $casts = [
        'last_position_seconds' => 'decimal:2',
        'total_watched_seconds' => 'decimal:2',
        'highest_watched_percentage' => 'decimal:2',
        'first_watched_at' => 'datetime',
        'last_watched_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_device_metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->whereNotNull('completed_at');
    }
}
