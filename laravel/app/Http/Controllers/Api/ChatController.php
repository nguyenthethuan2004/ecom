<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiChatSetting;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Services\AiProductContextService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatController extends Controller
{
    private const MAX_MESSAGES = 40;

    private const MAX_MESSAGE_LENGTH = 2000;

    public function __invoke(Request $request): JsonResponse|StreamedResponse
    {
        // Validate dữ liệu đầu vào của phiên chat (số lượng, độ dài, định dạng message)
        $validated = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:'.self::MAX_MESSAGES],
            'messages.*.role' => ['required', 'string', 'in:system,user,assistant'],
            'messages.*.content' => ['required', 'string', 'min:1', 'max:'.self::MAX_MESSAGE_LENGTH],
            'stream' => ['nullable', 'boolean'],
            'conversation_id' => ['nullable', 'integer', 'min:1'],
            'guest_token' => ['nullable', 'string', 'max:120'],
        ]);

        $apiKey = (string) env('AI_API_KEY', '');
        if ($apiKey === '') {
            return response()->json([
                'message' => 'Dịch vụ AI chưa được cấu hình (thiếu AI_API_KEY).',
            ], 503);
        }

        $provider = strtolower((string) env('AI_PROVIDER', 'openai'));

        $websiteName = config('app.name', 'website');
        $systemPrompt = 'Bạn là trợ lý chăm sóc khách hàng cho website '.$websiteName
            .'. Trả lời ngắn gọn, lịch sự, dễ hiểu; hỏi lại khi thiếu thông tin. Ưu tiên thông tin trong ngữ cảnh được cung cấp (nếu có).';

        $combinedSystem = $systemPrompt;
        // Bổ sung ngữ cảnh sản phẩm để AI trả lời bám dữ liệu nghiệp vụ thực tế.
        if ($this->shouldAttachProductCatalog()) {
            $service = app(AiProductContextService::class);
            $lastUserContent = $this->lastUserMessageContent($validated['messages']);

            $blocks = [];
            if ($this->shouldAttachProductRetrieval()) {
                $relevant = $service->buildRelevantForUserText($lastUserContent);
                if ($relevant !== '') {
                    $blocks[] = $relevant;
                }
            }

            $overview = $service->buildOverview();
            if ($overview !== '') {
                $blocks[] = $overview;
            }

            if ($blocks !== []) {
                $combinedSystem .= "\n\n".implode("\n\n---\n\n", $blocks);
            }
        }

        $messages = $validated['messages'];
        $lastUserContent = $this->lastUserMessageContent($messages);
        $hasSystem = collect($messages)->contains(fn (array $m) => $m['role'] === 'system');
        if (! $hasSystem) {
            array_unshift($messages, [
                'role' => 'system',
                'content' => $combinedSystem,
            ]);
        } else {
            foreach ($messages as $i => $m) {
                if (($m['role'] ?? '') === 'system') {
                    $messages[$i]['content'] = $combinedSystem."\n\n".($m['content'] ?? '');
                    break;
                }
            }
        }

        // Resolve phiên hội thoại hiện tại và lưu lượt hỏi của người dùng.
        $conversation = $this->resolveConversation($request, $validated);
        if ($lastUserContent !== null) {
            $this->persistMessage($conversation, ChatMessage::ROLE_USER, $lastUserContent);
        }

        if ($provider === 'gemini') {
            $geminiResponse = $this->handleGemini($messages, $apiKey);
            if ($geminiResponse->getStatusCode() === 200) {
                $payload = $geminiResponse->getData(true);
                $reply = (string) ($payload['reply'] ?? '');
                if ($reply !== '') {
                    $this->persistMessage($conversation, ChatMessage::ROLE_ASSISTANT, $reply);
                }
                $payload['conversation_id'] = (int) $conversation->id;

                return response()->json($payload);
            }

            return $geminiResponse;
        }

        $payload = [
            'model' => env('AI_MODEL', 'GLM-5'),
            'messages' => $messages,
            'max_tokens' => 800,
            'temperature' => 0.4,
            'stream' => (bool) ($validated['stream'] ?? false),
        ];

        // Hỗ trợ 2 chế độ trả lời: streaming theo thời gian thực hoặc JSON thông thường.
        if ($payload['stream']) {
            return $this->streamChat($payload, $apiKey, $conversation);
        }

        $verifySsl = filter_var(env('AI_HTTP_VERIFY', true), FILTER_VALIDATE_BOOL);

        try {
            $response = $this->requestOpenAiWithFallback($payload, $apiKey, $verifySsl);
        } catch (ConnectionException $e) {
            report($e);

            return response()->json([
                'message' => 'Không kết nối được dịch vụ AI. Vui lòng kiểm tra SSL/mạng.',
            ], 503);
        }

        if (! $response->successful()) {
            $errorMessage = data_get($response->json(), 'error.message');
            $message = 'Hệ thống tạm bận, vui lòng thử lại sau.';

            logger()->warning('Gemini error response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if (config('app.debug')) {
                if (is_string($errorMessage) && $errorMessage !== '') {
                    $message = $errorMessage;
                } else {
                    $raw = trim((string) $response->body());
                    if ($raw !== '') {
                        $message = substr($raw, 0, 300);
                    }
                }
            }

            return response()->json([
                'message' => $message,
            ], $response->status() >= 400 ? $response->status() : 500);
        }

        $reply = data_get($response->json(), 'choices.0.message.content');
        $replyText = is_string($reply) && $reply !== '' ? $reply : 'Xin lỗi, mình chưa thể trả lời lúc này.';

        // Lưu phản hồi AI để người dùng có thể xem lại lịch sử hội thoại.
        $this->persistMessage($conversation, ChatMessage::ROLE_ASSISTANT, $replyText);

        return response()->json([
            'reply' => $replyText,
            'conversation_id' => (int) $conversation->id,
        ]);
    }

    private function requestOpenAiWithFallback(array $payload, string $apiKey, bool $verifySsl): Response
    {
        $baseUrl = rtrim((string) env('AI_BASE_URL', 'https://api.openadapter.in/v1'), '/');
        $modelCandidates = $this->modelCandidates();
        $lastResponse = null;

        foreach ($modelCandidates as $model) {
            $payload['model'] = $model;

            $response = Http::timeout(45)
                ->acceptJson()
                ->withOptions(['verify' => $verifySsl])
                ->withToken($apiKey)
                ->post($baseUrl.'/chat/completions', $payload);

            if ($response->successful()) {
                return $response;
            }

            $lastResponse = $response;

            if (! $this->isRateLimitResponse($response)) {
                return $response;
            }

            logger()->warning('AI model rate limited, trying fallback model', [
                'model' => $model,
                'status' => $response->status(),
            ]);
        }

        return $lastResponse ?? Http::response([
            'error' => ['message' => 'Không có phản hồi từ dịch vụ AI.'],
        ], 503);
    }

    /** @return array<int, string> */
    private function modelCandidates(): array
    {
        $primary = trim((string) env('AI_MODEL', 'GLM-5'));
        $fallbackRaw = trim((string) env('AI_MODEL_FALLBACKS', ''));
        $fallbacks = $fallbackRaw === ''
            ? []
            : array_map('trim', explode(',', $fallbackRaw));

        $models = array_filter([$primary, ...$fallbacks], static fn ($model) => is_string($model) && $model !== '');

        return array_values(array_unique($models));
    }

    private function isRateLimitResponse(Response $response): bool
    {
        if ($response->status() === 429) {
            return true;
        }

        $errorMessage = strtolower((string) data_get($response->json(), 'error.message', ''));
        if ($errorMessage !== '' && str_contains($errorMessage, 'rate limit')) {
            return true;
        }

        $rawBody = strtolower(trim((string) $response->body()));

        return $rawBody !== '' && str_contains($rawBody, 'rate limit');
    }

    private function handleGemini(array $messages, string $apiKey): JsonResponse
    {
        $model = (string) env('AI_MODEL', 'gemini-1.5-flash');
        $baseUrl = rtrim((string) env('AI_GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $verifySsl = filter_var(env('AI_HTTP_VERIFY', true), FILTER_VALIDATE_BOOL);

        $systemInstruction = null;
        $contents = [];
        foreach ($messages as $message) {
            $role = (string) ($message['role'] ?? 'user');
            $content = (string) ($message['content'] ?? '');

            if ($role === 'system') {
                $systemInstruction = $content !== '' ? $content : $systemInstruction;

                continue;
            }

            $contents[] = [
                'role' => $role === 'assistant' ? 'model' : 'user',
                'parts' => [
                    ['text' => $content],
                ],
            ];
        }

        $payload = [
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.4,
                'maxOutputTokens' => 800,
            ],
        ];

        if (is_string($systemInstruction) && $systemInstruction !== '') {
            $payload['systemInstruction'] = [
                'parts' => [
                    ['text' => $systemInstruction],
                ],
            ];
        }

        $response = Http::timeout(45)
            ->acceptJson()
            ->withOptions(['verify' => $verifySsl])
            ->post($baseUrl.'/models/'.$model.':generateContent?key='.$apiKey, $payload);

        if (! $response->successful()) {
            $errorMessage = data_get($response->json(), 'error.message');
            $message = 'Hệ thống tạm bận, vui lòng thử lại sau.';

            logger()->warning('Gemini error response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if (config('app.debug')) {
                if (is_string($errorMessage) && $errorMessage !== '') {
                    $message = $errorMessage;
                } else {
                    $raw = trim((string) $response->body());
                    if ($raw !== '') {
                        $message = substr($raw, 0, 300);
                    }
                }
            }

            return response()->json([
                'message' => $message,
            ], $response->status() >= 400 ? $response->status() : 500);
        }

        $reply = data_get($response->json(), 'candidates.0.content.parts.0.text');

        return response()->json([
            'reply' => is_string($reply) && $reply !== '' ? $reply : 'Xin lỗi, mình chưa thể trả lời lúc này.',
        ]);
    }

    private function streamChat(array $payload, string $apiKey, ChatConversation $conversation): StreamedResponse
    {
        $baseUrl = rtrim((string) env('AI_BASE_URL', 'https://api.openadapter.in/v1'), '/');
        $verifySsl = filter_var(env('AI_HTTP_VERIFY', true), FILTER_VALIDATE_BOOL);
        $assistantText = '';
        $streamBuffer = '';

        return response()->stream(function () use ($payload, $apiKey, $baseUrl, $verifySsl, $conversation, &$assistantText, &$streamBuffer): void {
            $ch = curl_init($baseUrl.'/chat/completions');

            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => false,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer '.$apiKey,
                    'Content-Type: application/json',
                    'Accept: text/event-stream',
                    'Cache-Control: no-cache',
                ],
                CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
                CURLOPT_TIMEOUT => 60,
                CURLOPT_SSL_VERIFYPEER => $verifySsl,
                CURLOPT_SSL_VERIFYHOST => $verifySsl ? 2 : 0,
                CURLOPT_WRITEFUNCTION => function ($curl, $data) use (&$assistantText, &$streamBuffer) {
                    $streamBuffer .= (string) $data;
                    $streamBuffer = $this->consumeSseBuffer($streamBuffer, $assistantText);

                    echo $data;
                    if (function_exists('ob_flush')) {
                        @ob_flush();
                    }
                    flush();

                    return strlen($data);
                },
            ]);

            $ok = curl_exec($ch);
            if ($ok === false) {
                echo "event: error\n";
                echo 'data: '.json_encode(['message' => 'Không thể kết nối đến dịch vụ AI.'])."\n\n";
                flush();
            }

            curl_close($ch);

            if ($assistantText !== '') {
                $this->persistMessage($conversation, ChatMessage::ROLE_ASSISTANT, $assistantText);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-transform',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
            'X-Conversation-Id' => (string) $conversation->id,
        ]);
    }

    private function resolveConversation(Request $request, array $validated): ChatConversation
    {
        $conversationId = (int) ($validated['conversation_id'] ?? 0);
        $guestToken = trim((string) ($validated['guest_token'] ?? ''));
        $user = $request->user();

        if ($user) {
            $conversation = null;
            if ($conversationId > 0) {
                $conversation = ChatConversation::query()
                    ->where('id', $conversationId)
                    ->where('user_id', $user->id)
                    ->first();
            }

            if (! $conversation) {
                $conversation = ChatConversation::query()
                    ->where('user_id', $user->id)
                    ->orderByDesc('last_message_at')
                    ->orderByDesc('id')
                    ->first();
            }

            return $conversation ?? ChatConversation::query()->create([
                'user_id' => $user->id,
                'guest_token' => $guestToken !== '' ? $guestToken : null,
            ]);
        }

        $guestToken = $guestToken !== '' ? $guestToken : (string) Str::uuid();
        $conversation = null;
        if ($conversationId > 0) {
            $conversation = ChatConversation::query()
                ->where('id', $conversationId)
                ->where('guest_token', $guestToken)
                ->first();
        }

        if (! $conversation) {
            $conversation = ChatConversation::query()
                ->whereNull('user_id')
                ->where('guest_token', $guestToken)
                ->orderByDesc('last_message_at')
                ->orderByDesc('id')
                ->first();
        }

        return $conversation ?? ChatConversation::query()->create([
            'guest_token' => $guestToken,
        ]);
    }

    private function persistMessage(ChatConversation $conversation, string $role, string $content): void
    {
        $text = trim($content);
        if ($text === '') {
            return;
        }

        ChatMessage::query()->create([
            'conversation_id' => $conversation->id,
            'role' => $role,
            'content' => $text,
        ]);

        $conversation->last_message_at = now();
        if ($role === ChatMessage::ROLE_USER && ! $conversation->title) {
            $conversation->title = Str::limit($text, 80);
        }
        $conversation->save();
    }

    private function consumeSseBuffer(string $buffer, string &$assistantText): string
    {
        $blocks = preg_split("/\r?\n\r?\n/", $buffer);
        if (! is_array($blocks)) {
            return '';
        }

        $remain = (string) array_pop($blocks);
        foreach ($blocks as $block) {
            $lines = preg_split("/\r?\n/", $block) ?: [];
            foreach ($lines as $line) {
                if (! str_starts_with((string) $line, 'data:')) {
                    continue;
                }

                $payload = trim(substr((string) $line, 5));
                if ($payload === '' || $payload === '[DONE]') {
                    continue;
                }

                $json = json_decode($payload, true);
                if (! is_array($json)) {
                    continue;
                }

                $delta = data_get($json, 'choices.0.delta.content');
                if (is_string($delta) && $delta !== '') {
                    $assistantText .= $delta;
                }
            }
        }

        return $remain;
    }

    private function shouldAttachProductCatalog(): bool
    {
        if (! config('ai.product_context.enabled', true)) {
            return false;
        }

        return (bool) AiChatSetting::current()->use_product_catalog;
    }

    /**
     * @param  list<array{role: string, content: string}>  $messages
     */
    private function lastUserMessageContent(array $messages): ?string
    {
        for ($i = count($messages) - 1; $i >= 0; $i--) {
            if (($messages[$i]['role'] ?? '') === 'user') {
                return (string) ($messages[$i]['content'] ?? '');
            }
        }

        return null;
    }

    private function shouldAttachProductRetrieval(): bool
    {
        if (! config('ai.product_retrieval.enabled', true)) {
            return false;
        }

        return (bool) AiChatSetting::current()->use_product_retrieval;
    }
}
