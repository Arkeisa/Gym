<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'status',
        'subtotal',
        'discount_amount',
        'delivery_cost',
        'final_total',
        'discount_code',
        'discount_code_id',
        'discount_percentage',
    ];

    const STATUSES = ['pending', 'preparing', 'delivering', 'canceled', 'delivered'];

    const VALID_TRANSITIONS = [
        'pending'    => ['preparing', 'canceled'],
        'preparing'  => ['delivering', 'canceled'],
        'delivering' => ['delivered', 'canceled'],
        'canceled'   => [],
        'delivered'  => [],
    ];

    const STATUS_LABELS = [
        'pending'    => 'در انتظار تایید',
        'preparing'  => 'در حال آماده‌سازی',
        'delivering' => 'در حال ارسال',
        'canceled'   => 'کنسل شده',
        'delivered'  => 'تحویل داده شده',
    ];

    const STATUS_BADGE_CLASSES = [
        'pending'    => 'bg-yellow-100 text-yellow-700',
        'preparing'  => 'bg-blue-100 text-blue-700',
        'delivering' => 'bg-green-100 text-green-700',
        'canceled'   => 'bg-red-100 text-red-700',
        'delivered'  => 'bg-emerald-100 text-emerald-700',
    ];

    const TERMINAL_STATUSES = ['canceled', 'delivered'];

    const DELETABLE_STATUSES = ['canceled', 'delivered'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function discount()
    {
        return $this->belongsTo(Discount::class, 'discount_code_id');
    }

    public static function statusLabel($status)
    {
        return self::STATUS_LABELS[$status] ?? $status;
    }

    public static function statusBadgeClass($status)
    {
        return self::STATUS_BADGE_CLASSES[$status] ?? 'bg-gray-100 text-gray-700';
    }

    public function canTransitionTo($newStatus)
    {
        return in_array($newStatus, self::VALID_TRANSITIONS[$this->status] ?? []);
    }

    public function isTerminal(): bool
    {
        return in_array($this->status, self::TERMINAL_STATUSES);
    }

    public function canBeDeleted(): bool
    {
        return in_array($this->status, self::DELETABLE_STATUSES);
    }

    public function getAllowedTransitionsAttribute(): array
    {
        $allowed = self::VALID_TRANSITIONS[$this->status] ?? [];
        return array_map(function ($status) {
            return [
                'status' => $status,
                'label' => self::STATUS_LABELS[$status] ?? $status,
            ];
        }, $allowed);
    }

    public function getItemsCountAttribute()
    {
        return $this->items->sum('quantity');
    }
}
