<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tenant_id',
        'phone',
        'birth_date',
        'gender',
        'height',
        'starting_weight',
        'current_weight',
        'fitness_goal',
        'experience_level',
        'profile_photo_path',
        'bio',
        'profile_completed_at',
        'privacy_consent_at',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'profile_completed_at' => 'datetime',
        'privacy_consent_at' => 'datetime',
        'height' => 'decimal:1',
        'starting_weight' => 'decimal:1',
        'current_weight' => 'decimal:1',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photos()
    {
        return $this->hasMany(UserPhoto::class);
    }
}
