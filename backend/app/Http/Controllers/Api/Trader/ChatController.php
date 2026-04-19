<?php

namespace App\Http\Controllers\Api\Trader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trader\StoreConversationRequest;
use App\Http\Requests\Trader\StoreMessageRequest;
use App\Http\Resources\ConversationResource;
use App\Http\Resources\MessageResource;
use App\Models\Conversation;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(private readonly ChatService $chatService) {}

    public function conversations(Request $request): JsonResponse
    {
        $conversations = $this->chatService->getConversations($request->user(), $request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => ConversationResource::collection(collect($conversations->items())),
            'meta'    => [
                'current_page' => $conversations->currentPage(),
                'per_page'     => $conversations->perPage(),
                'total'        => $conversations->total(),
            ],
        ]);
    }

    public function startConversation(StoreConversationRequest $request): JsonResponse
    {
        $data = $request->validated();

        $conversation = $this->chatService->findOrCreateConversation(
            $request->user(),
            $data['conversation_type'],
            $data['product_id'] ?? null,
            $data['order_id'] ?? null
        );

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => new ConversationResource($conversation->load(['trader', 'latestMessage.sender'])),
        ]);
    }

    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorize('view', $conversation);

        $messages = $this->chatService->getMessages($conversation, $request->user(), $request->integer('per_page', 30));
        $this->chatService->markAsRead($conversation, $request->user());

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => MessageResource::collection(collect($messages->items())),
            'meta'    => [
                'current_page' => $messages->currentPage(),
                'per_page'     => $messages->perPage(),
                'total'        => $messages->total(),
            ],
        ]);
    }

    public function sendMessage(StoreMessageRequest $request, Conversation $conversation): JsonResponse
    {
        $this->authorize('manage', $conversation);

        $data = $request->validated();
        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment');
        }

        $message = $this->chatService->sendMessage($conversation, $request->user(), $data);

        return response()->json([
            'success' => true,
            'message' => null,
            'data'    => new MessageResource($message),
        ], 201);
    }

    public function markRead(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorize('manage', $conversation);
        $this->chatService->markAsRead($conversation, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Marked as read.',
            'data'    => null,
        ]);
    }
}
