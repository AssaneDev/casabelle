<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function rates(Request $request): JsonResponse
    {
        $country = strtoupper($request->get('country', 'FR'));
        $orderTotal = (float) $request->get('order_total', 0);

        $zone = ShippingZone::where('is_active', true)
            ->get()
            ->first(fn ($z) => in_array($country, $z->countries));

        if (!$zone) {
            return response()->json(['rates' => []]);
        }

        $rates = ShippingRate::where('shipping_zone_id', $zone->id)
            ->where('is_active', true)
            ->orderBy('price')
            ->get()
            ->filter(fn ($r) => $r->min_order_amount === null || $orderTotal >= $r->min_order_amount)
            ->values();

        return response()->json(['rates' => $rates->map(fn ($r) => [
            'id' => $r->id,
            'name' => $r->name,
            'price' => $r->price,
            'estimated_days' => $r->estimated_days,
            'is_free' => $r->price == 0,
        ])]);
    }
}
