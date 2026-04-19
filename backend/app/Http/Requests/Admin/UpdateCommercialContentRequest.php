<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommercialContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'             => 'sometimes|array',
            'title.en'          => 'required_with:title|string|max:255',
            'title.fa'          => 'nullable|string|max:255',
            'title.ar'          => 'nullable|string|max:255',
            'content'           => 'sometimes|array',
            'content.en'        => 'required_with:content|string',
            'content.fa'        => 'nullable|string',
            'content.ar'        => 'nullable|string',
            'seo_keywords'      => 'nullable|array',
            'seo_keywords.*'    => 'nullable|string|max:255',
            'status'            => 'sometimes|in:draft,review,approved',
        ];
    }
}
