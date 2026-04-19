<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class ChatService
{
    public function __construct(private readonly MediaService $mediaService) {}

    public function findOrCreateConversation(User $trader, string $type = 'general', ?int $productId = null, ?int $orderId = null): Conversation
    {
        $query = Conversation::where('trader_id', $trader->id)
            ->where('conversation_type', $type);

        if ($productId) $query->where('product_id', $productId);
        if ($orderId) $query->where('order_id', $orderId);

        return $query->firstOrCreate([
            'trader_id'         => $trader->id,
            'conversation_type' => $type,
            'product_id'        => $productId,
            'order_id'          => $orderId,
        ]);
    }

    public function sendMessage(Conversation $conversation, User $sender, array $data): Message
    {
        $messageData = [
            'conversation_id' => $conversation->id,
            'sender_id'       => $sender->id,
            'body'            => $data['body'] ?? null,
            'is_read'         => false,
        ];

        if (!empty($data['attachment'])) {
            $file            = $data['attachment'];
            $uploaded        = $this->mediaService->upload($file, 'chat/attachments');
            $messageData += [
                'attachment_path' => $uploaded['file_path'],
                'attachment_type' => $this->mediaService->getAttachmentType($file),
                'attachment_name' => $file->getClientOriginalName(),
                'attachment_mime' => $uploaded['mime_type'],
            ];
        }

        $message = Message::create($messageData);

        $conversation->update(['last_message_at' => now()]);

        return $message->load('sender:id,name,role');
    }

    public function markAsRead(Conversation $conversation, User $reader): void
    {
        $conversation->messages()
            ->where('sender_id', '!=', $reader->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function getConversations(User $user, int $perPage = 20): LengthAwarePaginator
    {
        $query = Conversation::with(['latestMessage', 'trader:id,name,company_name'])
            ->latest('last_message_at');

        if ($user->isTrader()) {
            $query->where('trader_id', $user->id);
        }

        return $query->paginate($perPage);
    }

    public function getMessages(Conversation $conversation, User $user, int $perPage = 30): LengthAwarePaginator
    {
        $this->authorizeConversationAccess($conversation, $user);

        return $conversation->messages()
            ->with('sender:id,name,role')
            ->latest()
            ->paginate($perPage);
    }

    public function authorizeConversationAccess(Conversation $conversation, User $user): void
    {
        if ($user->isTrader() && $conversation->trader_id !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException('Access denied to this conversation.');
        }
    }
}
