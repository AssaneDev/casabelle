<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index(): JsonResponse
    {
        $brands = Brand::active()->orderBy('name')->get();
        return response()->json($brands->map(fn ($b) => [
            'id' => $b->id,
            'name' => $b->name,
            'slug' => $b->slug,
            'logo_url' => $b->logo_url,
            'description' => $b->description,
        ]));
    }

    public function products(Request $request, string $slug): JsonResponse
    {
        $brand = Brand::where('slug', $slug)->active()->firstOrFail();
        $query = Product::with(['primaryImage', 'brand', 'category'])->active()->where('brand_id', $brand->id);

        if ($request->min_price) $query->where('price', '>=', $request->min_price);
        if ($request->max_price) $query->where('price', '<=', $request->max_price);
        if ($request->boolean('in_stock')) $query->inStock();

        match($request->get('sort', 'newest')) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(24);

        return response()->json([
            'brand' => [
                'id' => $brand->id,
                'name' => $brand->name,
                'slug' => $brand->slug,
                'logo_url' => $brand->logo_url,
                'description' => $brand->description,
            ],
            'data' => ProductResource::collection($products),
            'meta' => ['current_page' => $products->currentPage(), 'last_page' => $products->lastPage(), 'per_page' => $products->perPage(), 'total' => $products->total()],
        ]);
    }
}
