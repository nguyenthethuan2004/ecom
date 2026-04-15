<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\UserItemEvent;
use App\Services\RecommendationClientService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function __construct(private RecommendationClientService $recommendationService) {}

    public function user(Request $request, int $userId): JsonResponse
    {
        $k = max(1, min(50, (int) $request->query('k', config('recommendation.top_k', 8))));
        $result = $this->recommendationService->homeRecommendations($userId, null, $k);

        return response()->json([
            'items' => $result['recommended']->pluck('id')->values(),
            'fallback_items' => $result['top_selling']->pluck('id')->values(),
        ]);
    }

    public function item(Request $request, int $productId): JsonResponse
    {
        $k = max(1, min(50, (int) $request->query('k', config('recommendation.top_k', 8))));
        $product = Product::active()->findOrFail($productId);
        $result = $this->recommendationService->detailRecommendations($product, null, null, $k);

        return response()->json([
            'items' => $result['similar']->pluck('id')->values(),
            'also_bought' => $result['also_bought']->pluck('id')->values(),
        ]);
    }

    public function exportInteractions(Request $request): JsonResponse
    {
        $this->authorizeInternal($request);

        $days = max(1, min(365, (int) $request->query('days', 180)));
        $from = now()->subDays($days);

        $rows = UserItemEvent::query()
            ->where('occurred_at', '>=', $from)
            ->orderBy('occurred_at')
            ->get(['user_id', 'session_id', 'product_id', 'event_type', 'weight', 'occurred_at'])
            ->map(fn (UserItemEvent $e) => [
                'user_id' => $e->user_id,
                'session_id' => $e->session_id,
                'product_id' => (int) $e->product_id,
                'event_type' => (string) $e->event_type,
                'weight' => (float) $e->weight,
                'occurred_at' => optional($e->occurred_at)->toIso8601String(),
            ])
            ->values();

        return response()->json(['items' => $rows]);
    }

    public function exportProducts(Request $request): JsonResponse
    {
        $this->authorizeInternal($request);

        $products = Product::active()
            ->with(['category:id,name', 'brand:id,name'])
            ->get(['id', 'name', 'category_id', 'brand_id', 'base_price', 'views', 'is_featured'])
            ->map(fn (Product $p) => [
                'product_id' => (int) $p->id,
                'name' => (string) $p->name,
                'category' => (string) ($p->category?->name ?? ''),
                'brand' => (string) ($p->brand?->name ?? ''),
                'price' => (float) $p->base_price,
                'views' => (int) $p->views,
                'is_featured' => (bool) $p->is_featured,
            ])
            ->values();

        return response()->json(['items' => $products]);
    }

    private function authorizeInternal(Request $request): void
    {
        $expected = (string) config('recommendation.internal_token', '');
        if ($expected === '') {
            return;
        }

        $provided = (string) $request->bearerToken();
        abort_unless(hash_equals($expected, $provided), 403, 'Forbidden');
    }
}
