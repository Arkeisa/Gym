<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'domain',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
    ];

    public function theme()
    {
        return $this->hasOne(Theme::class);
    }

    public function ownerProfile()
    {
        return $this->hasOne(OwnerProfile::class);
    }

    public function siteSettings()
    {
        return $this->hasMany(SiteSetting::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }
}
