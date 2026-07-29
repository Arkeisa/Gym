<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tenant_id',
        'package_id',
        'subscription_id',
        'type',
        'sequence_number',
        'due_date',
        'uploaded_at',
        'taken_at',
        'storage_path',
        'file_size',
        'mime_type',
        'review_status',
        'review_note',
        'reviewed_by',
        'reviewed_at',
        'consent_at',
        'metadata',
    ];

    protected $casts = [
        'due_date' => 'date',
        'uploaded_at' => 'datetime',
        'taken_at' => 'date',
        'reviewed_at' => 'datetime',
        'consent_at' => 'datetime',
        'file_size' => 'integer',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('review_status', 'pending');
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('due_date', '<', now())->whereNull('uploaded_at');
    }

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->storage_path ? asset('uploads/' . $this->storage_path) : null;
    }

    public function getWeightAttribute()
    {
        return $this->metadata['weight'] ?? null;
    }

    public function getBodyFatAttribute()
    {
        return $this->metadata['body_fat'] ?? null;
    }

    public function getNotesAttribute()
    {
        return $this->metadata['notes'] ?? null;
    }
}
