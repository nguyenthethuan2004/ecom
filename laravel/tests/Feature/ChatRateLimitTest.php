<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * @requires extension pdo_sqlite
 */
class ChatRateLimitTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        putenv('AI_CHAT_RATE_MAX');
        putenv('AI_CHAT_RATE_SECONDS');
        unset($_ENV['AI_CHAT_RATE_MAX'], $_ENV['AI_CHAT_RATE_SECONDS']);

        parent::tearDown();
    }

    public function test_chat_second_request_returns_429_when_rate_max_is_one(): void
    {
        putenv('AI_CHAT_RATE_MAX=1');
        putenv('AI_CHAT_RATE_SECONDS=3600');
        $_ENV['AI_CHAT_RATE_MAX'] = '1';
        $_ENV['AI_CHAT_RATE_SECONDS'] = '3600';

        $payload = [
            'messages' => [['role' => 'user', 'content' => 'xin chào']],
        ];

        $this->postJson('/api/chat', $payload)->assertStatus(503);

        $this->postJson('/api/chat', $payload)->assertStatus(429);
    }
}
