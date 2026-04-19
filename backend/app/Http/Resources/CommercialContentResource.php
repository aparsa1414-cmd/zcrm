<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommercialContentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->header('Accept-Language', 'en');

        return [
            'id'                 => $this->id,
            'service_request_id' => $this->service_request_id,
            'title'              => $this->title[$locale] ?? $this->title['en'] ?? '',
            'title_all'          => $this->title,
            'content'            => $this->content[$locale] ?? $this->content['en'] ?? '',
            'content_all'        => $this->content,
            'seo_keywords'       => $this->seo_keywords,
            'status'             => $this->status,
            'created_at'         => $this->created_at?->toIso8601String(),
        ];
    }
}
