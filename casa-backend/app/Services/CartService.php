<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Str;

class CartService
{
    public function getOrCreateCart(string $uuid, ?int $customerId = null): Cart
    {
        $cart = Cart::firstOrCreate(
            ['uuid' => $uuid],
            ['customer_id' => $customerId]
        );

        if ($customerId && $cart->customer_id !== $customerId) {
            $cart->update(['customer_id' => $customerId]);
        }

        return $cart;
    }

    public function addItem(Cart $cart, int $productId, ?int $variantId, int $quantity): CartItem
    {
        $product = Product::findOrFail($productId);

        $price = $variantId
            ? ($product->variants()->findOrFail($variantId)->effective_price)
            : $product->price;

        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->where('variant_id', $variantId)
            ->first();

        if ($existing) {
            $existing->increment('quantity', $quantity);
            return $existing;
        }

        return CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $productId,
            'variant_id' => $variantId,
            'quantity' => $quantity,
            'unit_price' => $price,
        ]);
    }

    public function updateItem(CartItem $item, int $quantity): void
    {
        if ($quantity <= 0) {
            $item->delete();
            return;
        }

        $item->update(['quantity' => $quantity]);
    }

    public function removeItem(CartItem $item): void
    {
        $item->delete();
    }

    public function applyCoupon(Cart $cart, string $code): Cart
    {
        $coupon = Coupon::where('code', strtoupper($code))->firstOrFail();

        if (!$coupon->isValid()) {
            abort(422, 'Ce code promo n\'est pas valide ou a expiré.');
        }

        $cart->update(['coupon_id' => $coupon->id]);
        return $cart->fresh();
    }

    public function removeCoupon(Cart $cart): Cart
    {
        $cart->update(['coupon_id' => null]);
        return $cart->fresh();
    }
}
