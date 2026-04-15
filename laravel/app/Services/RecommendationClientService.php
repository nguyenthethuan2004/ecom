<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class RecommendationClientService
{
    private const EMPTY_RESULT_TTL = 60;

    public function homeRecommendations(?int $userId, ?string $sessionId, int $limit = 8): array
    {
        $recommendedIds = [];

        if (config('recommendation.enabled', true)) {
            $cacheKey = $this->homeCacheKey($userId, $sessionId);
            $recommendedIds = $this->cachedRecommendationIds($cacheKey, function () use ($userId, $sessionId, $limit) {
                return $this->fetchUserRecommendationIds($userId, $sessionId, $limit);
            });
        }

        $recommended = $this->loadProductsByIds($recommendedIds);
        // Nếu recsys trả ID nhưng sau khi lọc "còn hàng" bị rỗng, vẫn nên có block "Dành cho bạn" cho user đã đăng nhập.
        if ($userId && $recommended->isEmpty()) {
            $recommended = $this->topSellingProducts($limit, []);
        }

        $topSelling = $this->topSellingProducts($limit, $recommended->pluck('id')->all());

        return [
            'recommended' => $recommended,
            'top_selling' => $topSelling,
        ];
    }

    public function invalidateHomeCache(?int $userId, ?string $sessionId): void
    {
        Cache::forget($this->homeCacheKey($userId, $sessionId));
    }

    public function detailRecommendations(Product $product, ?int $userId, ?string $sessionId, int $limit = 4): array
    {
        $similarIds = [];
        if (config('recommendation.enabled', true)) {
            $cacheKey = 'rec:item:'.$product->id;
            $similarIds = Cache::remember($cacheKey, (int) config('recommendation.cache_ttl', 900), function () use ($product, $userId, $sessionId, $limit) {
                return $this->fetchItemRecommendationIds($product->id, $userId, $sessionId, $limit);
            });
        }

        $similar = $this->loadProductsByIds($similarIds);
        if ($similar->isEmpty()) {
            $similar = $this->fallbackRelated($product, $limit);
        }

        $exclude = array_unique([$product->id, ...$similar->pluck('id')->all()]);
        $alsoBought = $this->coPurchasedProducts($product->id, $limit, $exclude);

        return [
            'similar' => $similar,
            'also_bought' => $alsoBought,
        ];
    }

    /** @return array<int, int> */
    private function fetchUserRecommendationIds(?int $userId, ?string $sessionId, int $limit): array
    {
        $query = ['k' => $limit];
        if ($sessionId) {
            $query['session_id'] = $sessionId;
        }

        if ($userId) {
            $items = $this->requestRecommendationIds('/recommend/user/'.$userId, $query);
            if (! empty($items)) {
                return $items;
            }
        }

        if ($sessionId) {
            return $this->requestRecommendationIds('/recommend/session', $query);
        }

        return [];
    }

    /** @return array<int, int> */
    private function requestRecommendationIds(string $path, array $query): array
    {
        $serviceUrl = (string) config('recommendation.service_url', '');
        if ($serviceUrl === '') {
            return [];
        }

        try {
            $response = Http::connectTimeout((int) config('recommendation.timeout_seconds', 2))
                ->timeout((int) config('recommendation.timeout_seconds', 2))
                ->retry([200, 400], throw: false)
                ->acceptJson()
                ->withToken((string) config('recommendation.internal_token', ''))
                ->get($serviceUrl.$path, $query);

            if (! $response->successful()) {
                return [];
            }

            return $this->extractProductIds($response->json('items'));
        } catch (\Throwable) {
            return [];
        }
    }

    /** @return array<int, int> */
    private function cachedRecommendationIds(string $cacheKey, callable $resolver): array
    {
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $ids = $resolver();
        $ttl = empty($ids) ? self::EMPTY_RESULT_TTL : (int) config('recommendation.cache_ttl', 900);
        Cache::put($cacheKey, $ids, $ttl);

        return $ids;
    }

    private function homeCacheKey(?int $userId, ?string $sessionId): string
    {
        return 'rec:user:'.($userId ? 'u:'.$userId : 's:'.md5((string) $sessionId));
    }

    /** @return array<int, int> */
    private function fetchItemRecommendationIds(int $itemId, ?int $userId, ?string $sessionId, int $limit): array
    {
        $serviceUrl = (string) config('recommendation.service_url', '');
        if ($serviceUrl === '') {
            return [];
        }

        $query = ['k' => $limit];
        if ($userId) {
            $query['user_id'] = $userId;
        }
        if ($sessionId) {
            $query['session_id'] = $sessionId;
        }

        try {
            $response = Http::timeout((int) config('recommendation.timeout_seconds', 2))
                ->acceptJson()
                ->withToken((string) config('recommendation.internal_token', ''))
                ->get($serviceUrl.'/recommend/item/'.$itemId, $query);

            if (! $response->successful()) {
                return [];
            }

            return $this->extractProductIds($response->json('items'));
        } catch (\Throwable) {
            return [];
        }
    }

    /** @param mixed $items @return array<int, int> */
    private function extractProductIds(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $ids = [];
        foreach ($items as $item) {
            if (is_array($item) && isset($item['product_id'])) {
                $id = (int) $item['product_id'];
                if ($id > 0) {
                    $ids[] = $id;
                }
            } elseif (is_numeric($item)) {
                $id = (int) $item;
                if ($id > 0) {
                    $ids[] = $id;
                }
            }
        }

        return array_values(array_unique($ids));
    }

    /** @param array<int, int> $ids */
    private function loadProductsByIds(array $ids): Collection
    {
        if (empty($ids)) {
            return collect();
        }

        $products = Product::active()
            ->inStock()
            ->whereIn('id', $ids)
            ->with(['category', 'brand', 'primaryImage', 'coverImage', 'variants.inventory'])
            ->get()
            ->keyBy('id');

        return collect($ids)
            ->map(fn (int $id) => $products->get($id))
            ->filter()
            ->values();
    }

    /** @param array<int, int> $exclude */
    public function topSellingProducts(int $limit = 8, array $exclude = []): Collection
    {
        $days = (int) config('recommendation.fallback.top_selling_days', 90);
        $from = now()->subDays($days);

        $ids = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->join('inventories', 'inventories.product_variant_id', '=', 'product_variants.id')
            ->whereNull('orders.deleted_at')
            ->where('orders.created_at', '>=', $from)
            ->where('inventories.quantity', '>', 0)
            ->when(! empty($exclude), fn ($q) => $q->whereNotIn('product_variants.product_id', $exclude))
            ->groupBy('product_variants.product_id')
            ->orderByRaw('SUM(order_items.quantity) DESC')
            ->limit($limit)
            ->pluck('product_variants.product_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (empty($ids)) {
            $ids = Product::active()
                ->inStock()
                ->when(! empty($exclude), fn ($q) => $q->whereNotIn('id', $exclude))
                ->orderByDesc('views')
                ->limit($limit)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        return $this->loadProductsByIds($ids);
    }

    private function fallbackRelated(Product $product, int $limit): Collection
    {
        $ids = Product::active()
            ->inStock()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->orderByDesc('is_featured')
            ->orderByDesc('views')
            ->limit($limit)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return $this->loadProductsByIds($ids);
    }

    /** @param array<int, int> $exclude */
    private function coPurchasedProducts(int $productId, int $limit = 4, array $exclude = []): Collection
    {
        $ids = DB::table('order_items as base')
            ->join('order_items as peer', 'base.order_id', '=', 'peer.order_id')
            ->join('product_variants as base_pv', 'base_pv.id', '=', 'base.product_variant_id')
            ->join('product_variants as pv', 'pv.id', '=', 'peer.product_variant_id')
            ->join('inventories', 'inventories.product_variant_id', '=', 'pv.id')
            ->where('base_pv.product_id', $productId)
            ->whereColumn('base.id', '!=', 'peer.id')
            ->where('inventories.quantity', '>', 0)
            ->when(! empty($exclude), fn ($q) => $q->whereNotIn('pv.product_id', $exclude))
            ->groupBy('pv.product_id')
            ->orderByRaw('COUNT(*) DESC')
            ->limit($limit)
            ->pluck('pv.product_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return $this->loadProductsByIds($ids);
    }
}
