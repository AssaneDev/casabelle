<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Review\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request, int $productId): JsonResponse
    {
        $product = Product::findOrFail($productId);
        $reviews = ProductReview::with('customer')
            ->where('product_id', $productId)
            ->approved()
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => ReviewResource::collection($reviews),
            'meta' => ['current_page' => $reviews->currentPage(), 'last_page' => $reviews->lastPage(), 'total' => $reviews->total()],
            'summary' => [
                'average' => round($product->reviews()->approved()->avg('rating') ?? 0, 1),
                'count' => $product->reviews()->approved()->count(),
            ],
        ]);
    }

    public function store(StoreReviewRequest $request, int $productId): JsonResponse
    {
        Product::findOrFail($productId);

        $review = ProductReview::create([
            'product_id' => $productId,
            'customer_id' => $request->user()->id,
            'rating' => $request->rating,
            'title' => $request->title,
            'content' => $request->content,
            'is_approved' => false,
        ]);

        return response()->json(['message' => 'Avis soumis, il sera publié après modération.'], 201);
    }
}
