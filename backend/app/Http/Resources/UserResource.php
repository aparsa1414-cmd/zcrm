<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'email'              => $this->email,
            'role'               => $this->role->value,
            'status'             => $this->status->value,
            'company_name'       => $this->company_name,
            'country'            => $this->country,
            'phone'              => $this->phone,
            'tax_id'             => $this->tax_id,
            'preferred_language' => $this->preferred_language,
            'created_at'         => $this->created_at?->toIso8601String(),
        ];
    }
}
