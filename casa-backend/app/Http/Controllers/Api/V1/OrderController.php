<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderReturn;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $orders = Order::where('customer_id', $request->user()->id)
            ->with(['items.product.primaryImage', 'statusHistory'])
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => OrderResource::collection($orders),
            'meta' => ['current_page' => $orders->currentPage(), 'last_page' => $orders->lastPage(), 'total' => $orders->total()],
        ]);
    }

    public function show(Request $request, string $reference): JsonResponse
    {
        $order = Order::where('customer_id', $request->user()->id)
            ->where('reference', $reference)
            ->with(['items.product.primaryImage', 'items.variant', 'statusHistory', 'payment'])
            ->firstOrFail();

        return response()->json(new OrderResource($order));
    }

    public function cancel(Request $request, string $reference): JsonResponse
    {
        $order = Order::where('customer_id', $request->user()->id)
            ->where('reference', $reference)
            ->firstOrFail();

        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return response()->json(['message' => 'Cette commande ne peut pas être annulée.'], 422);
        }

        $order->update(['status' => 'cancelled']);
        $order->statusHistory()->create(['status' => 'cancelled', 'note' => 'Annulée par le client.']);

        return response()->json(['message' => 'Commande annulée.']);
    }

    public function createReturn(Request $request, string $reference): JsonResponse
    {
        $request->validate([
            'reason' => 'required|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.order_item_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $order = Order::where('customer_id', $request->user()->id)
            ->where('reference', $reference)
            ->where('status', 'delivered')
            ->firstOrFail();

        $return = OrderReturn::create([
            'order_id' => $order->id,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        foreach ($request->items as $item) {
            $return->items()->create([
                'order_item_id' => $item['order_item_id'],
                'quantity' => $item['quantity'],
            ]);
        }

        return response()->json(['message' => 'Demande de retour créée.', 'return_id' => $return->id], 201);
    }
}
