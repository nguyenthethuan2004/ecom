<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::active()->featured()
            ->with(['category', 'brand', 'primaryImage', 'coverImage', 'variants.inventory'])
            ->limit(8)->get();

        $latestProducts = Product::active()
            ->with(['category', 'brand', 'primaryImage', 'coverImage', 'variants.inventory'])
            ->latest()->limit(8)->get();

        $categories = Category::active()->whereNull('parent_id')
            ->with(['children' => fn($q) => $q->active()])
            ->orderBy('sort_order')->get();

        foreach ($categories as $cat) {
            $childIds = $cat->children->pluck('id')->push($cat->id);
            $cat->products_count = Product::active()->whereIn('category_id', $childIds)->count();
        }

        return view('shop.home', compact('featuredProducts', 'latestProducts', 'categories'));
    }

    public function products(Request $request)
    {
        $query = Product::active()
            ->with(['category', 'brand', 'primaryImage', 'coverImage', 'variants.inventory']);

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%');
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
            $query->whereHas('brand', fn($q) => $q->where('slug', $request->brand));
        }

        if ($request->filled('min_price')) {
            $query->where('base_price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('base_price', '<=', $request->max_price);
        }

        $sort = $request->get('sort', 'newest');
        $query = match ($sort) {
            'price_asc'  => $query->orderBy('base_price', 'asc'),
            'price_desc' => $query->orderBy('base_price', 'desc'),
            'name'       => $query->orderBy('name', 'asc'),
            'popular'    => $query->orderBy('views', 'desc'),
            default      => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::active()->whereNull('parent_id')
            ->with(['children' => fn($q) => $q->active()])
            ->orderBy('sort_order')->get();

        foreach ($categories as $cat) {
            $childIds = $cat->children->pluck('id')->push($cat->id);
            $cat->products_count = Product::active()->whereIn('category_id', $childIds)->count();
        }

        $brands = Brand::active()
            ->withCount(['products' => fn($q) => $q->where('is_active', true)])
            ->orderBy('name')->get();

        return view('shop.products', compact('products', 'categories', 'brands'));
    }

    public function category($slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();

        $subcategories = $category->children()->active()
            ->withCount(['products' => fn($q) => $q->where('is_active', true)])
            ->get();

        $categoryIds = $subcategories->pluck('id')->push($category->id);

        $category->products_count = Product::active()->whereIn('category_id', $categoryIds)->count();

        $products = Product::active()
            ->whereIn('category_id', $categoryIds)
            ->with(['category', 'brand', 'primaryImage', 'coverImage', 'variants.inventory'])
            ->latest()->paginate(12);

        $brands = Brand::active()
            ->whereHas('products', fn($q) => $q->whereIn('category_id', $categoryIds)->where('is_active', true))
            ->withCount(['products' => fn($q) => $q->whereIn('category_id', $categoryIds)->where('is_active', true)])
            ->get();

        return view('shop.category', compact('category', 'subcategories', 'products', 'brands'));
    }

    public function productDetail($slug)
    {
        $product = Product::active()->where('slug', $slug)
            ->with([
                'category', 'brand', 'images', 'attributes',
                'variants' => fn($q) => $q->active()->with('inventory'),
                'reviews' => fn($q) => $q->approved()->with('user')->latest()->limit(10),
            ])->firstOrFail();

        $product->increment('views');

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['primaryImage', 'coverImage', 'variants.inventory'])
            ->limit(4)->inRandomOrder()->get();

        $ratingStats = [];
        for ($i = 5; $i >= 1; $i--) {
            $ratingStats[$i] = $product->reviews()->approved()->where('rating', $i)->count();
        }

        return view('shop.product-detail', compact('product', 'relatedProducts', 'ratingStats'));
    }
}
