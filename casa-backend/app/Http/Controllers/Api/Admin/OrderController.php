<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['customer'])
            ->when($request->search, fn($q) => $q->where('reference', 'like', "%{$request->search}%"))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->payment_status, fn($q) => $q->where('payment_status', $request->payment_status))
            ->when($request->from, fn($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->until, fn($q) => $q->whereDate('created_at', '<=', $request->until));

        $orders = $query->orderBy('created_at', 'desc')->paginate($request->per_page ?? 20);

        return response()->json($orders);
    }

    public function show(Order $order): JsonResponse
    {
        $order->load(['customer', 'items', 'statusHistory', 'payment']);
        return response()->json($order);
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled,refunded',
            'tracking_number' => 'nullable|string',
            'carrier' => 'nullable|string',
            'comment' => 'nullable|string',
        ]);

        $order->update([
            'status' => $data['status'],
            'tracking_number' => $data['tracking_number'] ?? $order->tracking_number,
            'carrier' => $data['carrier'] ?? $order->carrier,
            'shipped_at' => $data['status'] === 'shipped' ? now() : $order->shipped_at,
            'delivered_at' => $data['status'] === 'delivered' ? now() : $order->delivered_at,
        ]);

        $order->statusHistory()->create([
            'status' => $data['status'],
            'comment' => $data['comment'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return response()->json($order->load(['customer', 'items', 'statusHistory']));
    }
}
