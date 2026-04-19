<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdCampaignResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'service_request_id' => $this->service_request_id,
            'placement'          => $this->placement,
            'start_date'         => $this->start_date?->toDateString(),
            'end_date'           => $this->end_date?->toDateString(),
            'budget'             => $this->budget,
            'status'             => $this->status,
            'created_at'         => $this->created_at?->toIso8601String(),
        ];
    }
}
