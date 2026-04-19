<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'body'            => $this->body,
            'is_read'         => $this->is_read,
            'attachment_url'  => $this->attachment_path
                ? Storage::disk('public')->url($this->attachment_path)
                : null,
            'attachment_type' => $this->attachment_type,
            'attachment_name' => $this->attachment_name,
            'sender'          => new UserResource($this->whenLoaded('sender')),
            'created_at'      => $this->created_at?->toIso8601String(),
        ];
    }
}
