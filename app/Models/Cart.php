<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'userid',
        'food_id',
        'title',
        'details',
        'price',
        'image',
        'quantity'
    ];

    public function food()
    {
        return $this->belongsTo(Food::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    public function getLivePriceAttribute(): float
    {
        return $this->food ? (float) $this->food->price : (float) $this->price;
    }

    public function getSubtotalAttribute(): float
    {
        return $this->live_price * $this->quantity;
    }
}
