<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'service_type'    => $this->service_type->value,
            'status'          => $this->status->value,
            'request_details' => $this->request_details,
            'admin_notes'     => $this->admin_notes,
            'trader'          => new UserResource($this->whenLoaded('trader')),
            'product'         => new ProductResource($this->whenLoaded('product')),
            'languages'       => $this->whenLoaded('languages', fn() => $this->languages->pluck('language_code')),
            'ad_campaign'     => $this->whenLoaded('adCampaign'),
            'product_promotion' => $this->whenLoaded('productPromotion'),
            'commercial_content'=> $this->whenLoaded('commercialContent'),
            'created_at'      => $this->created_at?->toIso8601String(),
        ];
    }
}
