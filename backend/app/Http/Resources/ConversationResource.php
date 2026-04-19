<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'conversation_type' => $this->conversation_type->value,
            'trader'            => new UserResource($this->whenLoaded('trader')),
            'product_id'        => $this->product_id,
            'order_id'          => $this->order_id,
            'last_message_at'   => $this->last_message_at?->toIso8601String(),
            'latest_message'    => new MessageResource($this->whenLoaded('latestMessage')),
            'unread_count'      => $this->when(
                $request->user() !== null,
                fn() => $this->unreadMessagesFor($request->user())
            ),
        ];
    }
}
