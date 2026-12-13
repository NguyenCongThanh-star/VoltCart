<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\SendMessageRequest;
use App\Models\Conversation;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(private readonly ChatService $chat) {}

    // Only admin routes supply a bound conversation. Members always use their own.
    public function messages(Request $request, ?Conversation $conversation = null): JsonResponse
    {
        $data = $request->validate(['after_id' => ['sometimes', 'integer', 'min:0']]);
        $viewer = $request->user();
        $conversation ??= $this->chat->existingConversationFor($viewer);

        return response()->json([
            'ok' => true,
            'messages' => $conversation
                ? $this->chat->messages($viewer, $conversation, (int) ($data['after_id'] ?? 0))
                : [],
        ]);
    }

    public function store(SendMessageRequest $request, ?Conversation $conversation = null): JsonResponse
    {
        $sender = $request->user();
        $conversation ??= $this->chat->conversationFor($sender);
        $message = $this->chat->sendMessage($sender, $conversation, $request->validated('body'));

        return response()->json([
            'ok' => true,
            'message' => $message->refresh()->load($this->chat->senderColumns($sender)),
        ], 201);
    }

    public function markAsRead(Request $request, ?Conversation $conversation = null): JsonResponse
    {
        $data = $request->validate(['through_id' => ['required', 'integer', 'min:1']]);
        $viewer = $request->user();
        $conversation ??= $this->chat->existingConversationFor($viewer);

        return response()->json([
            'ok' => true,
            'updated' => $conversation ? $this->chat->markAsRead($viewer, $conversation, (int) $data['through_id']) : 0,
        ]);
    }
}
