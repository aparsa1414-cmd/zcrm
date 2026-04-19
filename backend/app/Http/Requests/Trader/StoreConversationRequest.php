<?php

namespace App\Http\Requests\Trader;

use Illuminate\Foundation\Http\FormRequest;

class StoreConversationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'conversation_type' => 'required|in:product,order,general',
            'product_id'        => 'required_if:conversation_type,product|exists:products,id',
            'order_id'          => 'required_if:conversation_type,order|exists:orders,id',
        ];
    }
}
