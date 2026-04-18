<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 2) {
            return response()->json(['data' => [], 'meta' => ['total' => 0]]);
        }

        $query = Product::with(['primaryImage', 'brand', 'category'])->active()
            ->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%")
                  ->orWhere('short_description', 'like', "%{$q}%")
                  ->orWhere('sku', 'like', "%{$q}%");
            });

        if ($request->min_price) $query->where('price', '>=', $request->min_price);
        if ($request->max_price) $query->where('price', '<=', $request->max_price);
        if ($request->boolean('in_stock')) $query->inStock();

        $products = $query->paginate(24);

        $suggestions = [];
        if ($products->isEmpty()) {
            $suggestions = Product::active()
                ->where('name', 'like', "%{$q}%")
                ->limit(5)
                ->pluck('name');
        }

        return response()->json([
            'data' => ProductResource::collection($products),
            'meta' => ['current_page' => $products->currentPage(), 'last_page' => $products->lastPage(), 'per_page' => $products->perPage(), 'total' => $products->total(), 'query' => $q],
            'suggestions' => $suggestions,
        ]);
    }
}
