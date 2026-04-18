<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductDetailResource;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['category', 'brand', 'primaryImage', 'tags'])->active();

        if ($request->category_slug) {
            $cat = Category::where('slug', $request->category_slug)->first();
            if ($cat) $query->where('category_id', $cat->id);
        }
        if ($request->brand_slug) {
            $brand = Brand::where('slug', $request->brand_slug)->first();
            if ($brand) $query->where('brand_id', $brand->id);
        }
        if ($request->min_price) $query->where('price', '>=', $request->min_price);
        if ($request->max_price) $query->where('price', '<=', $request->max_price);
        if ($request->boolean('in_stock')) $query->inStock();
        if ($request->boolean('is_new')) $query->new();
        if ($request->boolean('is_featured')) $query->featured();

        match($request->get('sort', 'newest')) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'popular' => $query->orderBy('id', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(24);

        return response()->json([
            'data' => ProductResource::collection($products),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $product = Product::with([
            'category', 'brand', 'images', 'tags',
            'variants.attributeValues.attribute',
            'reviews' => fn ($q) => $q->approved()->with('customer')->latest()->limit(10),
        ])->where('slug', $slug)->active()->firstOrFail();

        return response()->json(new ProductDetailResource($product));
    }

    public function related(int $id): JsonResponse
    {
        $product = Product::findOrFail($id);

        $related = Product::with(['primaryImage', 'category'])
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->limit(8)
            ->get();

        return response()->json(ProductResource::collection($related));
    }
}
