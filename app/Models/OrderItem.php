<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'package_id',
        'video_id',
        'title',
        'quantity',
        'price',
        'original_price',
        'discount_percentage',
        'image',
        'package_name',
        'package_description',
        'package_price',
        'package_duration_days',
        'package_benefits',
    ];

    protected $casts = [
        'package_benefits' => 'array',
        'package_price' => 'decimal:2',
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
