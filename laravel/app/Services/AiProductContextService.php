<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Tạo văn bản ngữ cảnh sản phẩm cho AI chat (chỉ dữ liệu tương đương thông tin public trên shop).
 *
 * Cột đưa vào prompt: products (id, name, slug, base_price, short_description, is_featured, views),
 * category name, tổng tồn (variants/inventories), bán 30 ngày, đánh giá. Không truy vấn cost_price,
 * PII khách, hay bảng đơn hàng chi tiết — mở rộng sau này phải giữ nguyên tắc tối thiểu hóa dữ liệu.
 */
class AiProductContextService
{
    /** @var list<string> */
    private const VI_STOPWORDS = [
        'và', 'có', 'cho', 'của', 'không', 'được', 'các', 'một', 'những', 'là', 'về', 'với',
        'khi', 'này', 'đó', 'em', 'anh', 'chị', 'shop', 'mua', 'bán', 'giá', 'bao', 'nhiêu',
        'ạ', 'ơi', 'nhỉ', 'xin', 'chào', 'hỏi', 'cho', 'hỏi', 'giúp', 'mình', 'tôi', 'bạn',
        'sản', 'phẩm', 'hàng', 'còn', 'hay', 'hoặc', 'theo', 'nào', 'được', 'không',
    ];

    /**
     * @deprecated Use buildOverview() — giữ tương thích gọi cũ.
     */
    public function build(): string
    {
        return $this->buildOverview();
    }

    public function buildOverview(): string
    {
        if (! config('ai.product_context.enabled', true)) {
            return '';
        }

        $key = (string) config('ai.product_context.overview_cache_key', 'ai_chat_product_overview_v1');
        $ttl = (int) config('ai.product_context.cache_seconds', 600);

        return Cache::remember($key, $ttl, fn () => $this->buildOverviewUncached());
    }

    public function buildRelevantForUserText(?string $userText): string
    {
        if (! config('ai.product_context.enabled', true)) {
            return '';
        }

        if (! config('ai.product_retrieval.enabled', true)) {
            return '';
        }

        $normalized = $this->normalizeUserQuery($userText ?? '');
        if ($normalized === '') {
            return '';
        }

        $normalizedLower = mb_strtolower($normalized);
        $tokens = $this->extractSearchTokens($normalizedLower);
        if ($tokens === []) {
            return '';
        }

        $prefix = (string) config('ai.product_retrieval.cache_key_prefix', 'ai_chat_product_relevant_v1');
        $cacheKey = $prefix.':'.hash('sha256', $normalizedLower);
        $ttl = (int) config('ai.product_retrieval.cache_seconds', 60);

        return Cache::remember($cacheKey, $ttl, fn () => $this->buildRelevantUncached($tokens));
    }

    public function buildOverviewUncached(): string
    {
        $overviewLimit = (int) config('ai.product_context.overview_limit', 15);
        $descMax = (int) config('ai.product_context.description_max_chars', 220);
        $topSellingLimit = max(5, min(20, (int) ceil($overviewLimit / 2)));

        $products = $this->fetchOverviewProducts($overviewLimit);
        if ($products->isEmpty()) {
            return '';
        }

        $lines = [];
        $lines = array_merge($lines, $this->rulesAndSchemaLines());
        $lines[] = 'BẢNG DỮ LIỆU SẢN PHẨM — TỔNG QUAN SHOP (tham khảo):';
        $lines[] = '';

        $i = 1;
        foreach ($products as $product) {
            $lines = array_merge($lines, $this->formatProductFactLines($i, $product, $descMax));
            $i++;
        }

        $lines = array_merge($lines, $this->topSellingLines($topSellingLimit));

        return implode("\n", $lines);
    }

    /**
     * @param  list<string>  $tokens
     */
    public function buildRelevantUncached(array $tokens): string
    {
        $limit = (int) config('ai.product_retrieval.limit', 10);
        $candidateCap = (int) config('ai.product_retrieval.candidate_cap', 120);
        $descMax = (int) config('ai.product_context.description_max_chars', 220);

        $products = $this->fetchProductsMatchingTokens($tokens, $candidateCap);
        if ($products->isEmpty()) {
            return '';
        }

        $scored = $products->map(function ($product) use ($tokens) {
            $name = mb_strtolower((string) $product->name);
            $slug = mb_strtolower((string) $product->slug);
            $score = 0;
            foreach ($tokens as $t) {
                $tl = mb_strtolower($t);
                if ($tl === '') {
                    continue;
                }
                if (mb_strpos($name, $tl) !== false || mb_strpos($slug, $tl) !== false) {
                    $score++;
                }
            }

            return ['product' => $product, 'score' => $score];
        });

        $picked = $scored->filter(fn (array $row) => $row['score'] > 0)
            ->sortByDesc(fn (array $row) => [$row['score'], (int) ($row['product']->views ?? 0), (int) ($row['product']->sold_30d ?? 0)])
            ->take($limit)
            ->pluck('product')
            ->values();

        if ($picked->isEmpty()) {
            return '';
        }

        $lines = [];
        $lines[] = 'SẢN PHẨM LIÊN QUAN TỚI CÂU HỎI GẦN NHẤT (ưu tiên hơn bảng tổng quan nếu trùng thông tin):';
        $lines[] = '';

        $i = 1;
        foreach ($picked as $product) {
            $lines = array_merge($lines, $this->formatProductFactLines($i, $product, $descMax));
            $i++;
        }

        return implode("\n", $lines);
    }

    /**
     * @return list<string>
     */
    private function rulesAndSchemaLines(): array
    {
        return [
            'QUY TẮC VỀ SẢN PHẨM:',
            '- Chỉ tư vấn dựa trên các cột dữ liệu ở các bảng được cung cấp bên dưới.',
            '- Với câu hỏi về "bán chạy", ưu tiên dữ liệu trong mục "Sản phẩm bán chạy theo đơn" (trong tổng quan).',
            '- Không bịa sản phẩm, giá hoặc khuyến mãi không có trong danh sách.',
            '- Nếu khách hỏi sản phẩm không có trong danh sách, hãy nói rõ và gợi ý xem trang danh mục hoặc liên hệ shop.',
            '',
            'CÁC CỘT DỮ LIỆU ĐANG ĐỌC TỪ DB:',
            '- products: id, name, slug, base_price, short_description, is_featured, views',
            '- categories: name',
            '- inventories + product_variants: stock_total',
            '- order_items + orders: sold_30d',
            '- reviews: avg_rating, review_count',
            '',
        ];
    }

    private function normalizeUserQuery(string $text): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');
        if ($text === '') {
            return '';
        }
        $maxLen = (int) config('ai.product_retrieval.query_max_chars', 500);

        return mb_strlen($text) > $maxLen ? mb_substr($text, 0, $maxLen) : $text;
    }

    /**
     * @return list<string>
     */
    private function extractSearchTokens(string $normalizedLowerText): array
    {
        $lower = mb_strtolower($normalizedLowerText);
        $parts = preg_split('/[^\p{L}\p{N}]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY);
        if (! is_array($parts)) {
            return [];
        }

        $minLen = (int) config('ai.product_retrieval.token_min_length', 2);
        $maxTokens = (int) config('ai.product_retrieval.max_tokens', 8);
        $stop = array_flip(self::VI_STOPWORDS);

        $out = [];
        foreach ($parts as $p) {
            $p = trim((string) $p);
            if (mb_strlen($p) < $minLen) {
                continue;
            }
            if (isset($stop[$p])) {
                continue;
            }
            $out[] = $p;
            if (count($out) >= $maxTokens) {
                break;
            }
        }

        return array_values(array_unique($out));
    }

    private function fetchOverviewProducts(int $limit): Collection
    {
        $sold30d = $this->subquerySold30d();
        $stockAgg = $this->subqueryStockAgg();
        $ratingAgg = $this->subqueryRatingAgg();

        return DB::table('products')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->leftJoinSub($stockAgg, 'stock_agg', fn ($join) => $join->on('stock_agg.product_id', '=', 'products.id'))
            ->leftJoinSub($sold30d, 'sold_30d', fn ($join) => $join->on('sold_30d.product_id', '=', 'products.id'))
            ->leftJoinSub($ratingAgg, 'rating_agg', fn ($join) => $join->on('rating_agg.product_id', '=', 'products.id'))
            ->where('products.is_active', true)
            ->selectRaw('
                products.id,
                products.name,
                products.slug,
                products.base_price,
                products.short_description,
                products.is_featured,
                products.views,
                categories.name as category_name,
                COALESCE(stock_agg.stock_total,0) as stock_total,
                COALESCE(sold_30d.sold_30d,0) as sold_30d,
                COALESCE(rating_agg.avg_rating,0) as avg_rating,
                COALESCE(rating_agg.review_count,0) as review_count
            ')
            ->orderByDesc('products.is_featured')
            ->orderByDesc('products.views')
            ->orderBy('products.id')
            ->limit($limit)
            ->get();
    }

    /**
     * @param  list<string>  $tokens
     */
    private function fetchProductsMatchingTokens(array $tokens, int $candidateCap): Collection
    {
        $sold30d = $this->subquerySold30d();
        $stockAgg = $this->subqueryStockAgg();
        $ratingAgg = $this->subqueryRatingAgg();

        $q = DB::table('products')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->leftJoinSub($stockAgg, 'stock_agg', fn ($join) => $join->on('stock_agg.product_id', '=', 'products.id'))
            ->leftJoinSub($sold30d, 'sold_30d', fn ($join) => $join->on('sold_30d.product_id', '=', 'products.id'))
            ->leftJoinSub($ratingAgg, 'rating_agg', fn ($join) => $join->on('rating_agg.product_id', '=', 'products.id'))
            ->where('products.is_active', true)
            ->where(function ($query) use ($tokens): void {
                foreach ($tokens as $t) {
                    $safe = addcslashes($t, '%_\\');
                    $query->orWhere(function ($q2) use ($safe): void {
                        $q2->where('products.name', 'like', '%'.$safe.'%')
                            ->orWhere('products.slug', 'like', '%'.$safe.'%');
                    });
                }
            })
            ->selectRaw('
                products.id,
                products.name,
                products.slug,
                products.base_price,
                products.short_description,
                products.is_featured,
                products.views,
                categories.name as category_name,
                COALESCE(stock_agg.stock_total,0) as stock_total,
                COALESCE(sold_30d.sold_30d,0) as sold_30d,
                COALESCE(rating_agg.avg_rating,0) as avg_rating,
                COALESCE(rating_agg.review_count,0) as review_count
            ')
            ->orderByDesc('products.views')
            ->orderBy('products.id')
            ->limit($candidateCap);

        return $q->get();
    }

    private function subquerySold30d()
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->whereNull('orders.deleted_at')
            ->where('orders.created_at', '>=', now()->subDays(30))
            ->groupBy('product_variants.product_id')
            ->selectRaw('product_variants.product_id as product_id, SUM(order_items.quantity) as sold_30d');
    }

    private function subqueryStockAgg()
    {
        return DB::table('product_variants')
            ->leftJoin('inventories', 'inventories.product_variant_id', '=', 'product_variants.id')
            ->where('product_variants.is_active', true)
            ->groupBy('product_variants.product_id')
            ->selectRaw('product_variants.product_id as product_id, COALESCE(SUM(COALESCE(inventories.quantity,0)),0) as stock_total');
    }

    private function subqueryRatingAgg()
    {
        return DB::table('reviews')
            ->where('is_approved', true)
            ->groupBy('product_id')
            ->selectRaw('product_id, AVG(rating) as avg_rating, COUNT(*) as review_count');
    }

    /**
     * @return list<string>
     */
    private function formatProductFactLines(int $index, object $product, int $descMax): array
    {
        $name = trim((string) $product->name);
        $price = number_format((float) $product->base_price, 0, ',', '.').' VND';
        $category = trim((string) ($product->category_name ?? '')) ?: 'Không phân loại';
        $short = trim((string) ($product->short_description ?? ''));
        if ($short !== '') {
            $short = mb_strlen($short) > $descMax ? mb_substr($short, 0, $descMax).'…' : $short;
        } else {
            $short = '(Không có mô tả ngắn)';
        }
        $stock = (int) ($product->stock_total ?? 0);
        $sold30dQty = (int) ($product->sold_30d ?? 0);
        $avgRating = round((float) ($product->avg_rating ?? 0), 1);
        $reviewCount = (int) ($product->review_count ?? 0);
        $featured = ((int) ($product->is_featured ?? 0)) === 1 ? 'Có' : 'Không';

        $url = route('shop.product', ['slug' => $product->slug], true);

        return [
            $index.'. '.$name,
            '   Giá: '.$price.' | Danh mục: '.$category.' | Nổi bật: '.$featured,
            '   Tồn kho: '.$stock.' | Đã bán 30 ngày: '.$sold30dQty.' | Đánh giá: '.$avgRating.'/5 ('.$reviewCount.' review)',
            '   Mô tả ngắn: '.$short,
            '   Link: '.$url,
            '',
        ];
    }

    /**
     * @return list<string>
     */
    private function topSellingLines(int $topSellingLimit): array
    {
        $topSelling = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->whereNull('orders.deleted_at')
            ->where('products.is_active', true)
            ->groupBy('products.id', 'products.name')
            ->selectRaw('products.id, products.name, SUM(order_items.quantity) as sold_qty')
            ->orderByDesc('sold_qty')
            ->limit($topSellingLimit)
            ->get();

        if ($topSelling->isEmpty()) {
            return [];
        }

        $lines = [];
        $lines[] = 'SẢN PHẨM BÁN CHẠY THEO ĐƠN (tham khảo):';
        $rank = 1;
        foreach ($topSelling as $row) {
            $lines[] = $rank.'. '.trim((string) $row->name).' | Đã bán: '.(int) $row->sold_qty;
            $rank++;
        }
        $lines[] = '';

        return $lines;
    }
}
