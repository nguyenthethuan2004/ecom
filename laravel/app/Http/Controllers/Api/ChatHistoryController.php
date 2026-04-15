<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatHistoryController extends Controller
{
    public function latest(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user, 401);

        $conversation = ChatConversation::query()
            ->where('user_id', $user->id)
            ->with(['messages' => fn ($q) => $q->orderBy('id')])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->first();

        if (! $conversation) {
            return response()->json([
                'conversation_id' => null,
                'messages' => [],
            ]);
        }

        return response()->json([
            'conversation_id' => (int) $conversation->id,
            'messages' => $conversation->messages->map(fn ($message) => [
                'id' => (int) $message->id,
                'role' => (string) $message->role,
                'content' => (string) $message->content,
                'created_at' => optional($message->created_at)->toIso8601String(),
            ])->values(),
        ]);
    }
}

