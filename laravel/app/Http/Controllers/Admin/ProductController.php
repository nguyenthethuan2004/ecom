<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'brand', 'primaryImage'])
            ->withCount('variants')
            ->when(request('search'), fn ($q) => $q->where('name', 'like', '%'.request('search').'%'))
            ->when(request('category_id'), fn ($q) => $q->where('category_id', request('category_id')))
            ->when(request('status'), fn ($q) => $q->where('is_active', request('status') === 'active'))
            ->latest()
            ->paginate(15);

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(ProductRequest $request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['slug'] = Str::slug($data['name']);
            $data['is_active'] = $request->boolean('is_active');
            $data['is_featured'] = $request->boolean('is_featured');

            $product = Product::create($data);

            $sort = 0;
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('products', 'public');
                    $product->images()->create([
                        'image_path' => $path,
                        'sort_order' => $sort,
                        'is_primary' => $sort === 0,
                    ]);
                    $sort++;
                }
            }

            $this->attachProductImagesFromUrls(
                $product,
                $request->input('image_urls'),
                $request->boolean('download_remote_images'),
                $sort
            );

            if ($request->has('attributes')) {
                foreach ($request->attributes as $attr) {
                    if (! empty($attr['name']) && ! empty($attr['value'])) {
                        $product->attributes()->create($attr);
                    }
                }
            }

            if ($request->has('variants')) {
                foreach ($request->input('variants', []) as $i => $variant) {
                    if (! empty($variant['name']) && $variant['price'] !== '' && $variant['price'] !== null) {
                        $sku = $this->uniqueSku($variant['sku'] ?? null);

                        $imagePath = null;
                        $imageFile = $request->file("variants.{$i}.image");
                        if ($imageFile instanceof UploadedFile) {
                            $imagePath = $imageFile->store('products/variants', 'public');
                        }

                        $pv = $product->variants()->create([
                            'sku' => $sku,
                            'name' => $variant['name'],
                            'price' => $variant['price'],
                            'cost_price' => $variant['cost_price'] ?? 0,
                            'is_active' => true,
                            'image_path' => $imagePath,
                        ]);

                        Inventory::create([
                            'product_variant_id' => $pv->id,
                            'quantity' => (int) ($variant['quantity'] ?? 0),
                            'low_stock_threshold' => 5,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Sản phẩm đã được tạo thành công.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'brand', 'images', 'attributes', 'variants.inventory']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'attributes', 'variants.inventory']);
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        DB::transaction(function () use ($request, $product) {
            $data = $request->validated();
            $data['slug'] = Str::slug($data['name']);
            $data['is_active'] = $request->boolean('is_active');
            $data['is_featured'] = $request->boolean('is_featured');

            $product->update($data);

            $this->syncProductVariants(
                $product,
                $request->input('variants', []),
                $request->file('variants', []) ?? []
            );

            $product->attributes()->delete();
            foreach ($request->input('attributes', []) as $attr) {
                if (! empty($attr['name']) && ! empty($attr['value'])) {
                    $product->attributes()->create($attr);
                }
            }

            if ($request->has('delete_images')) {
                $toDelete = $product->images()->whereIn('id', $request->delete_images)->get();
                foreach ($toDelete as $img) {
                    $this->deleteStoredImageFile($img->image_path);
                    $img->delete();
                }
            }

            $product->refresh();

            if ($request->hasFile('images')) {
                $maxSort = $product->images()->max('sort_order');
                $start = $maxSort === null ? 0 : (int) $maxSort + 1;
                $hasPrimary = $product->images()->where('is_primary', true)->exists();
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('products', 'public');
                    $product->images()->create([
                        'image_path' => $path,
                        'sort_order' => $start + $index,
                        'is_primary' => ! $hasPrimary && $index === 0,
                    ]);
                }
            }

            $product->refresh();
            $m = $product->images()->max('sort_order');
            $nextSort = $m === null ? 0 : (int) $m + 1;
            $this->attachProductImagesFromUrls(
                $product,
                $request->input('image_urls'),
                $request->boolean('download_remote_images'),
                $nextSort
            );

            $product->refresh();
            $primaryImageId = (int) $request->input('primary_image_id', 0);

            if ($primaryImageId > 0 && $product->images()->whereKey($primaryImageId)->exists()) {
                $product->images()->update(['is_primary' => false]);
                $product->images()->whereKey($primaryImageId)->update(['is_primary' => true]);
            }

            if (! $product->images()->where('is_primary', true)->exists()) {
                $fallback = $product->images()->orderBy('sort_order')->orderBy('id')->first();
                if ($fallback) {
                    $fallback->update(['is_primary' => true]);
                }
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Sản phẩm đã được cập nhật.');
    }

    public function destroy(Request $request, Product $product)
    {
        $name = $product->name;
        $product->loadMissing(['images', 'variants']);

        foreach ($product->images as $img) {
            $this->deleteStoredImageFile($img->image_path);
        }

        foreach ($product->variants as $variant) {
            $this->deleteStoredImageFile($variant->image_path);
        }

        $product->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Đã xóa sản phẩm \"{$name}\".",
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Sản phẩm đã được xóa.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    private function syncProductVariants(Product $product, array $rows, array $variantFiles = []): void
    {
        // Keep original indexes to align with uploaded files: variants[<idx>][image]
        $rows = array_filter(
            $rows,
            fn ($r) => is_array($r) && ! empty($r['name']) && $r['price'] !== '' && $r['price'] !== null
        );

        $submittedIds = collect($rows)->pluck('id')->filter()->map(fn ($x) => (int) $x)->all();

        $product->variants()->whereNotIn('id', $submittedIds)->each(function (ProductVariant $v) {
            $this->deleteStoredImageFile($v->image_path);
            $v->delete();
        });

        foreach ($rows as $i => $row) {
            $existingId = isset($row['id']) ? (int) $row['id'] : null;
            $sku = $this->uniqueSku($row['sku'] ?? null, $existingId);

            $file = $variantFiles[$i]['image'] ?? null;
            $newImagePath = null;
            if ($file instanceof UploadedFile) {
                $newImagePath = $file->store('products/variants', 'public');
            }

            if ($existingId) {
                $pv = ProductVariant::where('product_id', $product->id)->whereKey($existingId)->first();
                if ($pv) {
                    $update = [
                        'sku' => $sku,
                        'name' => $row['name'],
                        'price' => $row['price'],
                        'cost_price' => $row['cost_price'] ?? 0,
                    ];

                    if ($newImagePath) {
                        $this->deleteStoredImageFile($pv->image_path);
                        $update['image_path'] = $newImagePath;
                    }

                    $pv->update($update);

                    // IMPORTANT: Do NOT overwrite inventory quantity from product edit form.
                    // Inventory adjustments must go through Inventory module (stock movements).
                    $inv = $pv->inventory;
                    if (! $inv) {
                        Inventory::create([
                            'product_variant_id' => $pv->id,
                            'quantity' => 0,
                            'low_stock_threshold' => 5,
                        ]);
                    }

                    continue;
                }
            }

            $pv = $product->variants()->create([
                'sku' => $sku,
                'name' => $row['name'],
                'price' => $row['price'],
                'cost_price' => $row['cost_price'] ?? 0,
                'is_active' => true,
                'image_path' => $newImagePath,
            ]);

            // For new variants added while editing a product, start inventory at 0.
            // Stock must be managed via Inventory module.
            Inventory::create([
                'product_variant_id' => $pv->id,
                'quantity' => 0,
                'low_stock_threshold' => 5,
            ]);
        }
    }

    /**
     * @param  list<string>|null  $urls
     */
    private function attachProductImagesFromUrls(Product $product, ?array $urls, bool $download, int $sortStart): void
    {
        $urls = array_values(array_filter($urls ?? [], fn ($u) => is_string($u) && trim($u) !== ''));
        if ($urls === []) {
            return;
        }

        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $sort = $sortStart;

        foreach ($urls as $url) {
            $url = trim($url);
            $path = $url;

            if ($download) {
                try {
                    $path = $this->downloadImageToPublicDisk($url);
                } catch (\Throwable) {
                    continue;
                }
            }

            $product->images()->create([
                'image_path' => $path,
                'sort_order' => $sort,
                'is_primary' => ! $hasPrimary && $sort === $sortStart,
            ]);
            $hasPrimary = true;
            $sort++;
        }
    }

    /**
     * @throws \RuntimeException
     */
    private function downloadImageToPublicDisk(string $url): string
    {
        $response = Http::timeout(45)
            ->withHeaders(['User-Agent' => 'ModaVn-Admin/1.0 (Product Image Import)'])
            ->get($url);

        if (! $response->successful()) {
            throw new \RuntimeException('Tải ảnh thất bại: HTTP '.$response->status());
        }

        $content = $response->body();
        if (strlen($content) > 12 * 1024 * 1024) {
            throw new \RuntimeException('Ảnh quá lớn (tối đa ~12MB).');
        }

        $ext = 'jpg';
        $ct = strtolower($response->header('Content-Type') ?? '');
        if (str_contains($ct, 'png')) {
            $ext = 'png';
        } elseif (str_contains($ct, 'webp')) {
            $ext = 'webp';
        } elseif (str_contains($ct, 'gif')) {
            $ext = 'gif';
        } elseif (str_contains($ct, 'jpeg') || str_contains($ct, 'jpg')) {
            $ext = 'jpg';
        }

        $relative = 'products/url-'.Str::lower(Str::random(16)).'.'.$ext;
        Storage::disk('public')->put($relative, $content);

        return $relative;
    }

    private function uniqueSku(?string $sku, ?int $ignoreVariantId = null): string
    {
        $base = $sku !== null && trim($sku) !== '' ? trim($sku) : Str::upper(Str::random(8));
        $candidate = $base;

        for ($i = 0; $i < 60; $i++) {
            $q = ProductVariant::where('sku', $candidate);
            if ($ignoreVariantId) {
                $q->where('id', '!=', $ignoreVariantId);
            }
            if (! $q->exists()) {
                return $candidate;
            }
            $candidate = $base.'-'.Str::lower(Str::random(4));
        }

        return Str::upper(Str::random(14));
    }

    private function deleteStoredImageFile(?string $path): void
    {
        if (empty($path) || preg_match('#^https?://#i', $path)) {
            return;
        }
        Storage::disk('public')->delete($path);
    }
}
