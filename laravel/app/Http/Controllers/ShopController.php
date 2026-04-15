<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\UserItemEvent;
use App\Services\RecommendationClientService;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function __construct(private RecommendationClientService $recommendationService) {}

    public function home(Request $request)
    {
        if ($orderNumber = $request->session()->pull('pending_home_purchase_success')) {
            $request->session()->flash(
                'success',
                'Cảm ơn bạn! Đơn hàng '.$orderNumber.' đã được ghi nhận. Chúng tôi sẽ xử lý sớm nhất có thể.'
            );
        }

        $featuredProducts = Product::active()->featured()
            ->with(['category', 'brand', 'primaryImage', 'coverImage', 'variants.inventory'])
            ->limit(8)->get();

        $latestProducts = Product::active()
            ->with(['category', 'brand', 'primaryImage', 'coverImage', 'variants.inventory'])
            ->latest()->limit(8)->get();

        $categories = Category::active()->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->active()])
            ->orderBy('sort_order')->get();

        foreach ($categories as $cat) {
            $childIds = $cat->children->pluck('id')->push($cat->id);
            $cat->products_count = Product::active()->whereIn('category_id', $childIds)->count();
        }

        $recommendation = $this->recommendationService->homeRecommendations(
            $request->user()?->id,
            $request->session()->getId(),
            (int) config('recommendation.top_k', 8)
        );

        $recommendedProducts = $recommendation['recommended'];
        $topSellingProducts = $recommendation['top_selling'];

        $this->logRecommendationImpressions(
            $request,
            $recommendedProducts->pluck('id')->all(),
            'home',
            'recommended'
        );
        $this->logRecommendationImpressions(
            $request,
            $topSellingProducts->pluck('id')->all(),
            'home',
            'top_selling'
        );

        return view('shop.home', compact(
            'featuredProducts',
            'latestProducts',
            'categories',
            'recommendedProducts',
            'topSellingProducts'
        ));
    }

    public function products(Request $request)
    {
        $query = Product::active()
            ->with(['category', 'brand', 'primaryImage', 'coverImage', 'variants.inventory']);

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('description', 'like', '%'.$request->q.'%');
            });
        }

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $categoryIds = $category->children()->pluck('id')->push($category->id);
                $query->whereIn('category_id', $categoryIds);
            }
        }

        if ($request->filled('brand')) {
            $query->whereHas('brand', fn ($q) => $q->where('slug', $request->brand));
        }

        if ($request->filled('min_price')) {
            $query->where('base_price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('base_price', '<=', $request->max_price);
        }

        $sort = $request->get('sort', 'newest');
        // UI hiển thị giá theo min/max của variants, nên cần sort theo giá biến thể thấp nhất (active).
        // Fallback về base_price khi sản phẩm chưa có variant.
        $query->addSelect([
            'sort_price' => ProductVariant::query()
                ->selectRaw('MIN(price)')
                ->whereColumn('product_id', 'products.id')
                ->where('is_active', true),
        ]);
        $query = match ($sort) {
            'price_asc' => $query->orderByRaw('COALESCE(sort_price, base_price) asc'),
            'price_desc' => $query->orderByRaw('COALESCE(sort_price, base_price) desc'),
            'name' => $query->orderBy('name', 'asc'),
            'popular' => $query->orderBy('views', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::active()->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->active()])
            ->orderBy('sort_order')->get();

        foreach ($categories as $cat) {
            $childIds = $cat->children->pluck('id')->push($cat->id);
            $cat->products_count = Product::active()->whereIn('category_id', $childIds)->count();
        }

        $brands = Brand::active()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')->get();

        return view('shop.products', compact('products', 'categories', 'brands'));
    }

    public function category($slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();

        $subcategories = $category->children()->active()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->get();

        $categoryIds = $subcategories->pluck('id')->push($category->id);

        $category->products_count = Product::active()->whereIn('category_id', $categoryIds)->count();

        $products = Product::active()
            ->whereIn('category_id', $categoryIds)
            ->with(['category', 'brand', 'primaryImage', 'coverImage', 'variants.inventory'])
            ->latest()->paginate(12);

        $brands = Brand::active()
            ->whereHas('products', fn ($q) => $q->whereIn('category_id', $categoryIds)->where('is_active', true))
            ->withCount(['products' => fn ($q) => $q->whereIn('category_id', $categoryIds)->where('is_active', true)])
            ->get();

        return view('shop.category', compact('category', 'subcategories', 'products', 'brands'));
    }

    public function productDetail(Request $request, $slug)
    {
        $product = Product::active()->where('slug', $slug)
            ->with([
                'category', 'brand', 'images', 'attributes',
                'variants' => fn ($q) => $q->active()->with('inventory'),
                'reviews' => fn ($q) => $q->approved()->with('user')->latest()->limit(10),
            ])->firstOrFail();

        $product->increment('views');

        UserItemEvent::create([
            'user_id' => $request->user()?->id,
            'session_id' => $request->session()->getId(),
            'product_id' => $product->id,
            'event_type' => 'view_product',
            'weight' => 1,
            'occurred_at' => now(),
        ]);

        $this->recommendationService->invalidateHomeCache($request->user()?->id, $request->session()->getId());

        $recommendation = $this->recommendationService->detailRecommendations(
            $product,
            $request->user()?->id,
            $request->session()->getId(),
            4
        );

        $relatedProducts = $recommendation['similar'];
        $alsoBoughtProducts = $recommendation['also_bought'];

        $this->logRecommendationImpressions(
            $request,
            $relatedProducts->pluck('id')->all(),
            'product_detail',
            'similar'
        );
        $this->logRecommendationImpressions(
            $request,
            $alsoBoughtProducts->pluck('id')->all(),
            'product_detail',
            'also_bought'
        );

        $ratingStats = [];
        for ($i = 5; $i >= 1; $i--) {
            $ratingStats[$i] = $product->reviews()->approved()->where('rating', $i)->count();
        }

        return view('shop.product-detail', compact(
            'product',
            'relatedProducts',
            'alsoBoughtProducts',
            'ratingStats'
        ));
    }

    /** @param array<int, int> $productIds */
    private function logRecommendationImpressions(Request $request, array $productIds, string $surface, string $block): void
    {
        $productIds = array_values(array_filter(array_unique(array_map('intval', $productIds)), fn ($id) => $id > 0));
        if ($productIds === []) {
            return;
        }

        $now = now();
        $rows = [];
        foreach ($productIds as $pid) {
            $rows[] = [
                'user_id' => $request->user()?->id,
                'session_id' => $request->session()->getId(),
                'product_id' => $pid,
                'event_type' => 'rec_impression',
                'weight' => 0.2,
                'meta_json' => json_encode(['surface' => $surface, 'block' => $block], JSON_UNESCAPED_UNICODE),
                'occurred_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Bulk insert to avoid N queries.
        UserItemEvent::query()->insert($rows);
    }
}
