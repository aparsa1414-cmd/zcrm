<?php

namespace App\Http\Requests\Trader;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'category_id'    => 'nullable|exists:categories,id',
            'title'          => 'required|array',
            'title.en'       => 'required|string|max:255',
            'title.fa'       => 'nullable|string|max:255',
            'title.ar'       => 'nullable|string|max:255',
            'description'    => 'nullable|array',
            'description.en' => 'nullable|string',
            'description.fa' => 'nullable|string',
            'description.ar' => 'nullable|string',
            'base_price'     => 'required|numeric|min:0',
            'currency'       => 'required|string|max:10',
            'moq'            => 'required|integer|min:1',
            'unit'           => 'required|array',
            'unit.en'        => 'required|string|max:50',
            'specifications' => 'nullable|array',
            'origin_country' => 'nullable|string|max:100',
            'media'          => 'nullable|array',
            'media.*'        => 'file|mimes:jpg,jpeg,png,webp,mp4|max:10240',
        ];
    }
}
