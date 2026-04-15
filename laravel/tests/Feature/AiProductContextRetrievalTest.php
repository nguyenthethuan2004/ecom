<?php

namespace Tests\Feature;

use App\Models\AiChatSetting;
use App\Models\Product;
use App\Services\AiProductContextService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * @requires extension pdo_sqlite
 */
class AiProductContextRetrievalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['ai.product_context.enabled' => true]);
        config(['ai.product_retrieval.enabled' => true]);
        config(['ai.product_context.overview_limit' => 15]);
    }

    public function test_overview_excludes_low_view_product_but_relevant_includes_it(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Product::query()->create([
                'name' => "Fill Product {$i}",
                'slug' => "fill-product-{$i}",
                'description' => null,
                'short_description' => null,
                'category_id' => null,
                'brand_id' => null,
                'base_price' => 99_000 + $i,
                'cost_price' => 0,
                'is_active' => true,
                'is_featured' => false,
                'views' => 100 + $i,
            ]);
        }

        Product::query()->create([
            'name' => 'ZZZ Unique Retrieval Marker',
            'slug' => 'zzz-unique-retrieval-marker',
            'description' => null,
            'short_description' => 'Chỉ dùng test retrieval.',
            'category_id' => null,
            'brand_id' => null,
            'base_price' => 1_234_567,
            'cost_price' => 0,
            'is_active' => true,
            'is_featured' => false,
            'views' => 0,
        ]);

        Cache::flush();

        $service = app(AiProductContextService::class);
        $overview = $service->buildOverviewUncached();

        $this->assertStringNotContainsString('ZZZ Unique Retrieval Marker', $overview);

        $relevant = $service->buildRelevantForUserText('Cho mình hỏi ZZZ Unique Retrieval Marker giá bao nhiêu');

        $this->assertStringContainsString('ZZZ Unique Retrieval Marker', $relevant);
        $this->assertStringContainsString('1.234.567', $relevant);
    }

    public function test_chat_api_system_prompt_includes_relevant_product(): void
    {
        putenv('AI_API_KEY=test-ai-key');
        putenv('AI_BASE_URL=http://ai.test');
        putenv('AI_MODEL=test-model');
        putenv('AI_MODEL_FALLBACKS=');
        putenv('AI_CHAT_RATE_MAX=0');
        $_ENV['AI_API_KEY'] = 'test-ai-key';
        $_ENV['AI_BASE_URL'] = 'http://ai.test';
        $_ENV['AI_MODEL'] = 'test-model';
        $_ENV['AI_MODEL_FALLBACKS'] = '';
        $_ENV['AI_CHAT_RATE_MAX'] = '0';

        for ($i = 1; $i <= 15; $i++) {
            Product::query()->create([
                'name' => "Api Fill {$i}",
                'slug' => "api-fill-{$i}",
                'description' => null,
                'short_description' => null,
                'category_id' => null,
                'brand_id' => null,
                'base_price' => 10_000,
                'cost_price' => 0,
                'is_active' => true,
                'is_featured' => false,
                'views' => 200 + $i,
            ]);
        }

        Product::query()->create([
            'name' => 'ChatApi UniqueMarkerProduct',
            'slug' => 'chat-api-uniquemarkerproduct',
            'description' => null,
            'short_description' => null,
            'category_id' => null,
            'brand_id' => null,
            'base_price' => 555_000,
            'cost_price' => 0,
            'is_active' => true,
            'is_featured' => false,
            'views' => 0,
        ]);

        $setting = AiChatSetting::current();
        $setting->use_product_catalog = true;
        $setting->use_product_retrieval = true;
        $setting->save();

        Cache::flush();

        Http::fake([
            'http://ai.test/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Đã nhận.']],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/api/chat', [
            'messages' => [
                ['role' => 'user', 'content' => 'ChatApi UniqueMarkerProduct còn hàng không?'],
            ],
            'stream' => false,
        ]);

        $response->assertOk();

        Http::assertSent(function ($request) {
            if (! str_contains($request->url(), 'chat/completions')) {
                return false;
            }
            $body = $request->data();
            $messages = $body['messages'] ?? [];
            $system = '';
            foreach ($messages as $m) {
                if (($m['role'] ?? '') === 'system') {
                    $system = (string) ($m['content'] ?? '');
                    break;
                }
            }

            return str_contains($system, 'ChatApi UniqueMarkerProduct')
                && str_contains($system, 'SẢN PHẨM LIÊN QUAN TỚI CÂU HỎI GẦN NHẤT');
        });
    }
}
