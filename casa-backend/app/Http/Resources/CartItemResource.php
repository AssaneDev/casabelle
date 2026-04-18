<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'unit_price' => $this->unit_price,
            'total_price' => $this->total_price,
            'product' => $this->whenLoaded('product', fn () => [
                'id' => $this->product->id,
                'name' => $this->product->name,
                'slug' => $this->product->slug,
                'primary_image' => $this->product->primaryImage ? [
                    'url' => $this->product->primaryImage->url,
                    'alt' => $this->product->primaryImage->alt,
                ] : null,
            ]),
            'variant' => $this->whenLoaded('variant', fn () => $this->variant ? [
                'id' => $this->variant->id,
                'sku' => $this->variant->sku,
                'attribute_values' => $this->variant->attributeValues->map(fn ($av) => [
                    'attribute' => $av->attribute?->name,
                    'value' => $av->value,
                ])->toArray(),
            ] : null),
        ];
    }
}
