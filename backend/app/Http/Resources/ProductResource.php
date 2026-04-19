<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->header('Accept-Language', 'en');

        return [
            'id'             => $this->id,
            'trader_id'      => $this->trader_id,
            'category_id'    => $this->category_id,
            'title'          => $this->title[$locale] ?? $this->title['en'] ?? '',
            'title_all'      => $this->title,
            'description'    => $this->description ? ($this->description[$locale] ?? $this->description['en'] ?? '') : null,
            'base_price'     => $this->when(
                $request->user()?->isAdmin(),
                fn() => $this->base_price
            ),
            'final_price'    => $this->final_price,
            'currency'       => $this->currency,
            'moq'            => $this->moq,
            'unit'           => $this->unit[$locale] ?? $this->unit['en'] ?? '',
            'specifications' => $this->specifications,
            'origin_country' => $this->origin_country,
            'status'         => $this->status->value,
            'category'       => new CategoryResource($this->whenLoaded('category')),
            'media'          => MediaResource::collection($this->whenLoaded('media')),
            'primary_media'  => new MediaResource($this->whenLoaded('primaryMedia')),
            'trader'         => new UserResource($this->whenLoaded('trader')),
            'created_at'     => $this->created_at?->toIso8601String(),
        ];
    }
}
