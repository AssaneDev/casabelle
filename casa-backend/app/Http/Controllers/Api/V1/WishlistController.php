<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $items = Wishlist::with(['product.primaryImage', 'product.brand', 'product.category'])
            ->where('customer_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'data' => $items->map(fn ($w) => [
                'id' => $w->id,
                'product' => new ProductResource($w->product),
                'added_at' => $w->created_at,
            ]),
        ]);
    }

    public function toggle(Request $request, int $productId): JsonResponse
    {
        $customerId = $request->user()->id;
        $existing = Wishlist::where('customer_id', $customerId)->where('product_id', $productId)->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['in_wishlist' => false]);
        }

        Wishlist::create(['customer_id' => $customerId, 'product_id' => $productId]);
        return response()->json(['in_wishlist' => true], 201);
    }

    public function destroy(Request $request, int $productId): JsonResponse
    {
        Wishlist::where('customer_id', $request->user()->id)->where('product_id', $productId)->delete();
        return response()->json(['message' => 'Retiré de la liste de souhaits.']);
    }
}
