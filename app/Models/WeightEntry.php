<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeightEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'weight_kg',
        'recorded_at',
        'note',
    ];

    protected $casts = [
        'weight_kg' => 'decimal:1',
        'recorded_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeChronological(Builder $query): Builder
    {
        return $query->orderBy('recorded_at')->orderBy('id');
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('recorded_at')->orderByDesc('id');
    }
}
