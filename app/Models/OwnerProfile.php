<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'title',
        'bio',
        'image_path',
        'qualifications',
        'specialties',
        'experience_years',
        'stats',
        'contact_email',
        'contact_phone',
        'social_links',
    ];

    protected $casts = [
        'qualifications' => 'array',
        'specialties' => 'array',
        'stats' => 'array',
        'social_links' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
