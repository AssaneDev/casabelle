<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Checkout\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutService $checkoutService) {}

    public function initiate(Request $request): JsonResponse
    {
        $request->validate(['cart_uuid' => 'required|string']);
        $cart = Cart::where('uuid', $request->cart_uuid)
            ->with(['items.product', 'items.variant', 'coupon'])
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return response()->json(['message' => 'Le panier est vide.'], 422);
        }

        $summary = $this->checkoutService->computeSummary($cart);

        return response()->json($summary);
    }

    public function process(CheckoutRequest $request): JsonResponse
    {
        $cart = Cart::where('uuid', $request->cart_uuid)
            ->with(['items.product', 'items.variant', 'coupon'])
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return response()->json(['message' => 'Le panier est vide.'], 422);
        }

        $result = $this->checkoutService->process($cart, $request->validated(), $request->user()?->id);

        return response()->json($result, 201);
    }
}
