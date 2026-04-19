<?php

namespace App\Http\Requests\Trader;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequestRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'product_id'      => 'nullable|exists:products,id',
            'service_type'    => 'required|in:promotion,advertising,content_creation',
            'request_details' => 'nullable|array',
            'languages'       => 'required_if:service_type,content_creation|array',
            'languages.*'     => 'string|in:en,fa,ar,ru,zh,tr',
        ];
    }
}
