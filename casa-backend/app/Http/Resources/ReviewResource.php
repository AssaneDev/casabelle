<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'rating' => $this->rating,
            'title' => $this->title,
            'content' => $this->content,
            'customer_name' => $this->whenLoaded('customer', fn () => $this->customer
                ? $this->customer->first_name . ' ' . substr($this->customer->last_name, 0, 1) . '.'
                : 'Anonyme'),
            'created_at' => $this->created_at,
        ];
    }
}
