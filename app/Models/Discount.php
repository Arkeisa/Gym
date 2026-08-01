<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description',
        'percentage',
        'start_date',
        'end_date',
        'is_active',
        'min_order_amount',
        'max_uses',
        'per_user_limit',
        'used_count',
    ];

    protected $casts = [
        'percentage' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'min_order_amount' => 'decimal:2',
        'max_uses' => 'integer',
        'per_user_limit' => 'integer',
        'used_count' => 'integer',
    ];

    public function isValid(): bool
    {
        $now = Carbon::now();
        if (!$this->is_active) return false;
        if ($this->start_date->gt($now)) return false;
        if ($this->end_date->lt($now)) return false;
        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) return false;
        return true;
    }

    public function canBeUsed(): bool
    {
        return $this->isValid();
    }

    public function isExpired(): bool
    {
        return $this->end_date->lt(Carbon::now());
    }

    public function isUpcoming(): bool
    {
        return $this->start_date->gt(Carbon::now());
    }

    public function statusLabel(): string
    {
        if (!$this->is_active) return 'غیرفعال';
        if ($this->isExpired()) return 'منقضی شده';
        if ($this->isUpcoming()) return 'آینده';
        return 'فعال';
    }

    public function statusColor(): string
    {
        if (!$this->is_active) return 'gray';
        if ($this->isExpired()) return 'red';
        if ($this->isUpcoming()) return 'yellow';
        return 'green';
    }

    public function scopeValid($query)
    {
        $now = Carbon::now();
        return $query->where('is_active', true)
                     ->where('start_date', '<=', $now)
                     ->where('end_date', '>=', $now);
    }

    public function usages()
    {
        return $this->hasMany(DiscountUsage::class);
    }

    public function usageCountForUser(int $userId): int
    {
        return DiscountUsage::query()
            ->where('discount_id', $this->id)
            ->where('user_id', $userId)
            ->whereIn('status', [DiscountUsage::STATUS_RESERVED, DiscountUsage::STATUS_CONSUMED])
            ->count();
    }

    public function perUserLimitExceeded(int $userId): bool
    {
        return $this->per_user_limit !== null
            && $this->usageCountForUser($userId) >= (int) $this->per_user_limit;
    }

    public function activeReservedCount(): int
    {
        return DiscountUsage::query()
            ->where('discount_id', $this->id)
            ->where('status', DiscountUsage::STATUS_RESERVED)
            ->count();
    }
}
