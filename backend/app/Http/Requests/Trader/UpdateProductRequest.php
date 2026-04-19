<?php

namespace App\Http\Requests\Trader;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'category_id'    => 'nullable|exists:categories,id',
            'title'          => 'sometimes|array',
            'title.en'       => 'required_with:title|string|max:255',
            'description'    => 'nullable|array',
            'base_price'     => 'sometimes|numeric|min:0',
            'currency'       => 'sometimes|string|max:10',
            'moq'            => 'sometimes|integer|min:1',
            'unit'           => 'sometimes|array',
            'specifications' => 'nullable|array',
            'origin_country' => 'nullable|string|max:100',
        ];
    }
}
