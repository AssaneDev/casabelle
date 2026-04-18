<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\AddCartItemRequest;
use App\Http\Requests\Cart\ApplyCouponRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function store(Request $request): JsonResponse
    {
        $uuid = $request->input('uuid', (string) Str::uuid());
        $cart = $this->cartService->getOrCreateCart($uuid, $request->user()?->id);
        return response()->json(new CartResource($cart->load(['items.product.primaryImage', 'items.variant', 'coupon'])));
    }

    public function show(string $uuid): JsonResponse
    {
        $cart = Cart::where('uuid', $uuid)->with(['items.product.primaryImage', 'items.variant', 'coupon'])->firstOrFail();
        return response()->json(new CartResource($cart));
    }

    public function addItem(AddCartItemRequest $request, string $uuid): JsonResponse
    {
        $cart = Cart::where('uuid', $uuid)->firstOrFail();
        $this->cartService->addItem($cart, $request->product_id, $request->variant_id, $request->quantity);
        $cart->load(['items.product.primaryImage', 'items.variant', 'coupon']);
        return response()->json(new CartResource($cart), 201);
    }

    public function updateItem(UpdateCartItemRequest $request, string $uuid, int $id): JsonResponse
    {
        $cart = Cart::where('uuid', $uuid)->firstOrFail();
        $item = CartItem::where('cart_id', $cart->id)->findOrFail($id);
        $this->cartService->updateItem($item, $request->quantity);
        $cart->load(['items.product.primaryImage', 'items.variant', 'coupon']);
        return response()->json(new CartResource($cart));
    }

    public function removeItem(string $uuid, int $id): JsonResponse
    {
        $cart = Cart::where('uuid', $uuid)->firstOrFail();
        $item = CartItem::where('cart_id', $cart->id)->findOrFail($id);
        $this->cartService->removeItem($item);
        $cart->load(['items.product.primaryImage', 'items.variant', 'coupon']);
        return response()->json(new CartResource($cart));
    }

    public function applyCoupon(ApplyCouponRequest $request, string $uuid): JsonResponse
    {
        $cart = Cart::where('uuid', $uuid)->firstOrFail();
        $cart = $this->cartService->applyCoupon($cart, $request->code);
        $cart->load(['items.product.primaryImage', 'items.variant', 'coupon']);
        return response()->json(new CartResource($cart));
    }

    public function removeCoupon(string $uuid): JsonResponse
    {
        $cart = Cart::where('uuid', $uuid)->firstOrFail();
        $cart = $this->cartService->removeCoupon($cart);
        $cart->load(['items.product.primaryImage', 'items.variant', 'coupon']);
        return response()->json(new CartResource($cart));
    }
}
