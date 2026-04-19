<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                      => $this->id,
            'type'                    => $this->type->value,
            'status'                  => $this->status->value,
            'notes'                   => $this->notes,
            'admin_response'          => $this->admin_response,
            'preferred_delivery_date' => $this->preferred_delivery_date?->toDateString(),
            'trader'                  => new UserResource($this->whenLoaded('trader')),
            'items'                   => OrderItemResource::collection($this->whenLoaded('items')),
            'receipts'                => OrderReceiptResource::collection($this->whenLoaded('receipts')),
            'created_at'              => $this->created_at?->toIso8601String(),
        ];
    }
}
