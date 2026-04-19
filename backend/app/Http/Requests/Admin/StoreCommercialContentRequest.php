<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommercialContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'             => 'required|array',
            'title.en'          => 'required|string|max:255',
            'title.fa'          => 'nullable|string|max:255',
            'title.ar'          => 'nullable|string|max:255',
            'content'           => 'required|array',
            'content.en'        => 'required|string',
            'content.fa'        => 'nullable|string',
            'content.ar'        => 'nullable|string',
            'seo_keywords'      => 'nullable|array',
            'seo_keywords.*'    => 'nullable|string|max:255',
        ];
    }
}
