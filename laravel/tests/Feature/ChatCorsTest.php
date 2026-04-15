<?php

namespace Tests\Feature;

use Tests\TestCase;

class ChatCorsTest extends TestCase
{
    public function test_options_preflight_reflects_allowed_origin_from_cors_config(): void
    {
        $response = $this->call('OPTIONS', '/api/chat', [], [], [], [
            'HTTP_ORIGIN' => 'http://localhost:8000',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
            'CONTENT_TYPE' => 'application/json',
        ]);

        $response->assertNoContent();
        $response->assertHeader('Access-Control-Allow-Origin', 'http://localhost:8000');
    }

    public function test_options_preflight_does_not_allow_arbitrary_origin(): void
    {
        $response = $this->call('OPTIONS', '/api/chat', [], [], [], [
            'HTTP_ORIGIN' => 'https://malicious.example',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
        ]);

        $allow = $response->headers->get('Access-Control-Allow-Origin');
        $this->assertNotSame('https://malicious.example', $allow);
    }
}
