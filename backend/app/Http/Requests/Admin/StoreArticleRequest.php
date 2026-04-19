<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'        => 'required|array',
            'title.en'     => 'required|string|max:255',
            'title.fa'     => 'nullable|string|max:255',
            'title.ar'     => 'nullable|string|max:255',
            'content'      => 'required|array',
            'content.en'   => 'required|string',
            'content.fa'   => 'nullable|string',
            'content.ar'   => 'nullable|string',
            'slug'         => 'required|string|unique:articles,slug',
            'meta_tags'    => 'nullable|array',
            'status'       => 'sometimes|in:draft,published',
            'published_at' => 'nullable|date',
        ];
    }
}
