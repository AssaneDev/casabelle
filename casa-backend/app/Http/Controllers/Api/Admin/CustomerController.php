<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Customer::withCount('orders')
            ->when($request->search, fn($q) => $q->where('email', 'like', "%{$request->search}%")
                ->orWhere('first_name', 'like', "%{$request->search}%")
                ->orWhere('last_name', 'like', "%{$request->search}%"))
            ->when($request->is_active !== null, fn($q) => $q->where('is_active', $request->boolean('is_active')));

        $customers = $query->orderBy('created_at', 'desc')->paginate($request->per_page ?? 20);

        return response()->json($customers);
    }

    public function show(Customer $customer): JsonResponse
    {
        $customer->load(['orders' => fn($q) => $q->latest()->limit(10), 'addresses']);
        $customer->loadCount('orders');
        return response()->json($customer);
    }

    public function update(Request $request, Customer $customer): JsonResponse
    {
        $data = $request->validate([
            'first_name' => 'sometimes|string',
            'last_name' => 'sometimes|string',
            'email' => "sometimes|email|unique:customers,email,{$customer->id}",
            'phone' => 'nullable|string',
            'is_active' => 'boolean',
            'loyalty_points' => 'sometimes|integer|min:0',
        ]);

        $customer->update($data);

        return response()->json($customer);
    }
}
