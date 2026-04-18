<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\LoyaltyTransaction;
use App\Models\Order;

class LoyaltyService
{
    public const POINTS_PER_CURRENCY_UNIT = 1; // 1 point per 1 EUR spent
    public const POINTS_VALUE = 0.10; // 1 point = 0.10 EUR

    public function creditOrderPoints(Order $order): void
    {
        if (!$order->customer_id) return;

        $customer = Customer::findOrFail($order->customer_id);
        $points = (int) floor($order->total * self::POINTS_PER_CURRENCY_UNIT);

        if ($points <= 0) return;

        LoyaltyTransaction::create([
            'customer_id' => $customer->id,
            'type' => 'credit',
            'points' => $points,
            'description' => "Points gagnés pour la commande #{$order->reference}",
            'order_id' => $order->id,
        ]);

        $customer->increment('loyalty_points', $points);
    }

    public function redeemPoints(Customer $customer, int $points): float
    {
        if ($customer->loyalty_points < $points) {
            abort(422, 'Points insuffisants.');
        }

        $discount = round($points * self::POINTS_VALUE, 2);

        LoyaltyTransaction::create([
            'customer_id' => $customer->id,
            'type' => 'debit',
            'points' => $points,
            'description' => "Utilisation de {$points} points (−{$discount} €)",
        ]);

        $customer->decrement('loyalty_points', $points);

        return $discount;
    }
}
