<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $article = $this->route('article');
        $articleId = is_object($article) ? $article->id : $article;

        return [
            'title'        => 'sometimes|array',
            'title.en'     => 'required_with:title|string|max:255',
            'title.fa'     => 'nullable|string|max:255',
            'title.ar'     => 'nullable|string|max:255',
            'content'      => 'sometimes|array',
            'content.en'   => 'required_with:content|string',
            'content.fa'   => 'nullable|string',
            'content.ar'   => 'nullable|string',
            'slug'         => 'sometimes|string|unique:articles,slug,' . $articleId,
            'meta_tags'    => 'nullable|array',
            'status'       => 'sometimes|in:draft,published',
            'published_at' => 'nullable|date',
        ];
    }
}
