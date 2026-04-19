<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class OrderReceiptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'url'        => Storage::disk($this->disk ?? 'public')->url($this->file_path),
            'amount'     => $this->amount,
            'currency'   => $this->currency,
            'status'     => $this->status instanceof \BackedEnum ? $this->status->value : $this->status,
            'admin_note' => $this->admin_note,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
