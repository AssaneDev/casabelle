<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'price' => $this->price,
            'compare_price' => $this->compare_price,
            'is_on_sale' => $this->is_on_sale,
            'discount_percentage' => $this->discount_percentage,
            'is_in_stock' => $this->is_in_stock,
            'stock_quantity' => $this->stock_quantity,
            'is_featured' => $this->is_featured,
            'is_new' => $this->is_new,
            'rating_average' => $this->rating_average,
            'review_count' => $this->review_count,
            'primary_image' => $this->whenLoaded('primaryImage', fn () => [
                'url' => $this->primaryImage?->url,
                'alt' => $this->primaryImage?->alt,
            ]),
            'brand' => $this->whenLoaded('brand', fn () => [
                'id' => $this->brand?->id,
                'name' => $this->brand?->name,
                'slug' => $this->brand?->slug,
            ]),
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
                'slug' => $this->category?->slug,
            ]),
        ];
    }
}
