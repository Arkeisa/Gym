<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'media_items';

    protected $fillable = [
        'details',
        'image',
        'title',
        'subtitle',
        'gradient',
        'link',
        'category_slug',
    ];

    public function getFrontendLinkAttribute(): string
    {
        if ($this->category_slug) {
            return '/category/' . $this->category_slug;
        }
        if ($this->link) {
            return $this->link;
        }
        return '/products';
    }
}
