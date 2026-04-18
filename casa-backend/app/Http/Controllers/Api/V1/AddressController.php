<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\StoreAddressRequest;
use App\Models\CustomerAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $addresses = CustomerAddress::where('customer_id', $request->user()->id)->orderByDesc('is_default')->get();
        return response()->json($addresses);
    }

    public function store(StoreAddressRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['customer_id'] = $request->user()->id;

        if ($data['is_default'] ?? false) {
            CustomerAddress::where('customer_id', $data['customer_id'])->update(['is_default' => false]);
        }

        $address = CustomerAddress::create($data);
        return response()->json($address, 201);
    }

    public function update(StoreAddressRequest $request, int $id): JsonResponse
    {
        $address = CustomerAddress::where('customer_id', $request->user()->id)->findOrFail($id);
        $data = $request->validated();

        if ($data['is_default'] ?? false) {
            CustomerAddress::where('customer_id', $request->user()->id)->update(['is_default' => false]);
        }

        $address->update($data);
        return response()->json($address);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $address = CustomerAddress::where('customer_id', $request->user()->id)->findOrFail($id);
        $address->delete();
        return response()->json(['message' => 'Adresse supprimée.']);
    }
}
