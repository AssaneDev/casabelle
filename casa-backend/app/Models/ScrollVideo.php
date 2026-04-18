<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScrollVideo extends Model
{
    protected $fillable = [
        'cloudflare_video_id', 'cloudflare_thumbnail_id', 'title', 'description',
        'is_active', 'position', 'views_count', 'likes_count', 'created_by', 'published_at',
    ];
    protected $casts = ['is_active' => 'boolean', 'published_at' => 'datetime'];

    public function taggedProducts(): HasMany
    {
        return $this->hasMany(ScrollVideoProduct::class, 'video_id')
            ->with(['product.primaryImage', 'variant']);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(ScrollVideoLike::class, 'video_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
