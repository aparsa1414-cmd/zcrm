<?php

namespace App\Http\Requests\Trader;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'type'                     => 'required|in:purchase,free_request',
            'notes'                    => 'nullable|string',
            'preferred_delivery_date'  => 'nullable|date|after:today',
            'items'                    => 'required_if:type,purchase|array|min:1',
            'items.*.product_id'       => 'required_if:type,purchase|exists:products,id',
            'items.*.quantity'         => 'required_if:type,purchase|integer|min:1',
            'free_request_product_name' => 'required_if:type,free_request|string|max:255',
            'free_request_description'  => 'nullable|string',
        ];
    }
}
