<?php

namespace App\Http\Requests\Checkout;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'cart_uuid' => 'required|string',
            'email' => 'required|email',
            'shipping_address' => 'required|array',
            'shipping_address.first_name' => 'required|string|max:100',
            'shipping_address.last_name' => 'required|string|max:100',
            'shipping_address.phone' => 'required|string|max:20',
            'shipping_address.address_line_1' => 'required|string|max:255',
            'shipping_address.address_line_2' => 'nullable|string|max:255',
            'shipping_address.city' => 'required|string|max:100',
            'shipping_address.state' => 'nullable|string|max:100',
            'shipping_address.postal_code' => 'nullable|string|max:20',
            'shipping_address.country' => 'required|string|size:2',
            'billing_address' => 'nullable|array',
            'same_as_shipping' => 'boolean',
            'shipping_rate_id' => 'required|integer|exists:shipping_rates,id',
            'payment_method' => 'required|in:stripe,paypal,cod',
            'payment_token' => 'nullable|string',
            'notes' => 'nullable|string|max:500',
        ];
    }
}
