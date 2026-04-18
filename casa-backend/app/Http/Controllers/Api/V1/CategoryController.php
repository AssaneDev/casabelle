<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::active()->roots()->with('children')->orderBy('position')->get();
        return response()->json(CategoryResource::collection($categories));
    }

    public function products(Request $request, string $slug): JsonResponse
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();
        $query = Product::with(['primaryImage', 'brand', 'category'])->active()->where('category_id', $category->id);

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
            'category' => new CategoryResource($category),
            'data' => ProductResource::collection($products),
            'meta' => ['current_page' => $products->currentPage(), 'last_page' => $products->lastPage(), 'per_page' => $products->perPage(), 'total' => $products->total()],
        ]);
    }
}
