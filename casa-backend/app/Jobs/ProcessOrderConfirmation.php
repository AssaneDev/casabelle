<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\LoyaltyService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessOrderConfirmation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function handle(LoyaltyService $loyaltyService): void
    {
        if ($this->order->customer_id) {
            $loyaltyService->creditOrderPoints($this->order);
        }

        // Mail::to($this->order->email)->send(new OrderConfirmationMail($this->order));
    }
}
