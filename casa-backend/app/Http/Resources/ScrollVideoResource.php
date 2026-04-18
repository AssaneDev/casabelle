<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScrollVideoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'cloudflare_video_id' => $this->cloudflare_video_id,
            'thumbnail_url' => $this->thumbnail_url,
            'duration' => $this->duration,
            'likes_count' => $this->likes_count,
            'views_count' => $this->views_count,
            'published_at' => $this->published_at,
            'products' => $this->whenLoaded('products', fn () => $this->products->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'price' => $p->price,
                'primary_image' => $p->primaryImage ? [
                    'url' => $p->primaryImage->url,
                    'alt' => $p->primaryImage->alt,
                ] : null,
            ])),
        ];
    }
}
