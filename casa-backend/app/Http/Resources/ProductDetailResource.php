<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'short_description' => $this->short_description,
            'price' => $this->price,
            'compare_price' => $this->compare_price,
            'is_on_sale' => $this->is_on_sale,
            'discount_percentage' => $this->discount_percentage,
            'is_in_stock' => $this->is_in_stock,
            'stock_quantity' => $this->stock_quantity,
            'sku' => $this->sku,
            'weight' => $this->weight,
            'is_featured' => $this->is_featured,
            'is_new' => $this->is_new,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'rating_average' => $this->rating_average,
            'review_count' => $this->review_count,
            'images' => $this->whenLoaded('images', fn () => $this->images->map(fn ($img) => [
                'id' => $img->id,
                'url' => $img->url,
                'alt' => $img->alt,
                'position' => $img->position,
                'is_primary' => $img->is_primary,
            ])),
            'brand' => $this->whenLoaded('brand', fn () => [
                'id' => $this->brand?->id,
                'name' => $this->brand?->name,
                'slug' => $this->brand?->slug,
                'logo_url' => $this->brand?->logo_url,
            ]),
            'category' => $this->whenLoaded('category', fn () => new CategoryResource($this->category)),
            'variants' => $this->whenLoaded('variants', fn () => $this->variants->map(fn ($v) => [
                'id' => $v->id,
                'sku' => $v->sku,
                'price' => $v->price,
                'effective_price' => $v->effective_price,
                'stock_quantity' => $v->stock_quantity,
                'is_in_stock' => $v->is_in_stock,
                'attribute_values' => $v->attributeValues->map(fn ($av) => [
                    'attribute' => $av->attribute?->name,
                    'value' => $av->value,
                    'color_code' => $av->color_code,
                ]),
            ])),
            'tags' => $this->whenLoaded('tags', fn () => $this->tags->pluck('name')),
            'reviews' => $this->whenLoaded('reviews', fn () => ReviewResource::collection($this->reviews)),
        ];
    }
}
