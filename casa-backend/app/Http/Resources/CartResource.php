<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $subtotal = $this->items->sum(fn ($item) => $item->total_price);
        $discount = 0;

        if ($this->coupon) {
            if ($this->coupon->type === 'percentage') {
                $discount = round($subtotal * $this->coupon->value / 100, 2);
            } else {
                $discount = min($this->coupon->value, $subtotal);
            }
        }

        $total = max(0, $subtotal - $discount);

        return [
            'uuid' => $this->uuid,
            'items' => CartItemResource::collection($this->whenLoaded('items')),
            'items_count' => $this->items->sum('quantity'),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'coupon' => $this->whenLoaded('coupon', fn () => $this->coupon ? [
                'code' => $this->coupon->code,
                'type' => $this->coupon->type,
                'value' => $this->coupon->value,
                'description' => "Code {$this->coupon->code} appliqué",
            ] : null),
        ];
    }
}
