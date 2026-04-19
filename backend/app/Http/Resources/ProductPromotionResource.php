<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductPromotionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'service_request_id' => $this->service_request_id,
            'product_id'         => $this->product_id,
            'promotion_type'     => $this->promotion_type,
            'start_date'         => $this->start_date?->toDateString(),
            'end_date'           => $this->end_date?->toDateString(),
            'status'             => $this->status,
            'product'            => new ProductResource($this->whenLoaded('product')),
            'created_at'         => $this->created_at?->toIso8601String(),
        ];
    }
}
