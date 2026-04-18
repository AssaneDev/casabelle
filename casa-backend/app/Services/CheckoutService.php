<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ShippingRate;
use Illuminate\Support\Str;

class CheckoutService
{
    public function computeSummary(Cart $cart): array
    {
        $subtotal = $cart->items->sum(fn ($item) => $item->total_price);
        $discount = 0;

        if ($cart->coupon) {
            $discount = $cart->coupon->type === 'percentage'
                ? round($subtotal * $cart->coupon->value / 100, 2)
                : min($cart->coupon->value, $subtotal);
        }

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'items_count' => $cart->items->sum('quantity'),
        ];
    }

    public function process(Cart $cart, array $data, ?int $customerId): array
    {
        $shippingRate = ShippingRate::findOrFail($data['shipping_rate_id']);
        $summary = $this->computeSummary($cart);
        $shippingCost = $shippingRate->price;
        $total = max(0, $summary['subtotal'] - $summary['discount']) + $shippingCost;

        $billingAddress = $data['same_as_shipping'] ?? true
            ? $data['shipping_address']
            : ($data['billing_address'] ?? $data['shipping_address']);

        $order = Order::create([
            'reference' => 'CASA-' . strtoupper(Str::random(8)),
            'customer_id' => $customerId,
            'email' => $data['email'],
            'status' => 'pending',
            'subtotal' => $summary['subtotal'],
            'discount_amount' => $summary['discount'],
            'coupon_id' => $cart->coupon_id,
            'shipping_cost' => $shippingCost,
            'shipping_rate_id' => $shippingRate->id,
            'tax_amount' => 0,
            'total' => $total,
            'currency' => 'EUR',
            'shipping_address' => $data['shipping_address'],
            'billing_address' => $billingAddress,
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'variant_id' => $item->variant_id,
                'product_name' => $item->product->name,
                'product_sku' => $item->product->sku,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total_price' => $item->total_price,
            ]);
        }

        $order->statusHistory()->create(['status' => 'pending', 'note' => 'Commande créée.']);

        $paymentData = [
            'order_id' => $order->id,
            'method' => $data['payment_method'],
            'amount' => $total,
            'currency' => 'EUR',
            'status' => 'pending',
        ];

        $paymentResult = ['order_reference' => $order->reference, 'status' => 'pending'];

        if ($data['payment_method'] === 'stripe' && isset($data['payment_token'])) {
            $paymentData['transaction_id'] = $data['payment_token'];
            $paymentResult['payment_intent_client_secret'] = $data['payment_token'];
        }

        if ($data['payment_method'] === 'cod') {
            $paymentData['status'] = 'pending';
        }

        Payment::create($paymentData);
        $cart->items()->delete();
        $cart->update(['coupon_id' => null]);

        return $paymentResult;
    }
}
