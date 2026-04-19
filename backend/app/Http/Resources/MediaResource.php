<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'url'        => Storage::disk($this->disk ?? 'public')->url($this->file_path),
            'media_type' => $this->media_type,
            'is_primary' => $this->is_primary,
            'mime_type'  => $this->mime_type,
            'file_size'  => $this->file_size,
        ];
    }
}
