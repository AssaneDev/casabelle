<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoyaltyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $customer = $request->user();
        $transactions = LoyaltyTransaction::where('customer_id', $customer->id)
            ->latest()
            ->paginate(20);

        return response()->json([
            'points_balance' => $customer->loyalty_points,
            'data' => $transactions->map(fn ($t) => [
                'id' => $t->id,
                'type' => $t->type,
                'points' => $t->points,
                'description' => $t->description,
                'created_at' => $t->created_at,
            ]),
            'meta' => ['current_page' => $transactions->currentPage(), 'last_page' => $transactions->lastPage(), 'total' => $transactions->total()],
        ]);
    }
}
