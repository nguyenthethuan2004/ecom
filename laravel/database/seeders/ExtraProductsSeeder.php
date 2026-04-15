<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExtraProductsSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure at least some categories/brands exist.
        // NOTE: Do NOT call DemoDataSeeder here because it is not idempotent (unique constraints).
        if (Category::query()->count() === 0 || Brand::query()->count() === 0) {
            throw new \RuntimeException('Missing categories/brands. Please run: php artisan migrate:fresh --seed (or make DemoDataSeeder idempotent).');
        }

        $categories = Category::query()->inRandomOrder()->take(6)->get();
        $brands = Brand::query()->inRandomOrder()->take(6)->get();

        $productsToCreate = 20;

        for ($i = 0; $i < $productsToCreate; $i++) {
            $name = $this->randomProductName();
            $slug = Str::slug($name).'-'.Str::lower(Str::random(6));

            $product = Product::create([
                'name' => $name,
                'slug' => $slug,
                'description' => $this->randomDescription(),
                'short_description' => Str::limit($this->randomDescription(), 140),
                'base_price' => random_int(199000, 1499000),
                'cost_price' => random_int(99000, 899000),
                'is_active' => true,
                'is_featured' => (bool) random_int(0, 1),
                'views' => random_int(0, 500),
                'category_id' => $categories->random()->id,
                'brand_id' => $brands->random()->id,
            ]);

            // Images (use stable placeholder URLs)
            $imageCount = random_int(1, 3);
            for ($j = 0; $j < $imageCount; $j++) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'https://picsum.photos/seed/'.$slug.'-'.($j + 1).'/600/600',
                    'sort_order' => $j,
                    'is_primary' => $j === 0,
                ]);
            }

            // Attributes (optional)
            foreach ($this->randomAttributes() as $attr) {
                ProductAttribute::create([
                    'product_id' => $product->id,
                    'name' => $attr['name'],
                    'value' => $attr['value'],
                ]);
            }

            // Variants (0..4)
            $variantCount = random_int(0, 4);
            for ($k = 0; $k < $variantCount; $k++) {
                $variantName = $this->randomVariantName();
                ProductVariant::create([
                    'product_id' => $product->id,
                    'name' => $variantName,
                    'sku' => 'SKU-'.Str::upper(Str::random(10)),
                    'price' => max(99000, $product->base_price + random_int(-50000, 120000)),
                    'cost_price' => max(49000, $product->cost_price + random_int(-30000, 60000)),
                    'is_active' => true,
                    'image_path' => null,
                ]);
            }
        }
    }

    private function randomProductName(): string
    {
        $adjectives = ['Basic', 'Premium', 'Classic', 'Urban', 'Minimal', 'Sport', 'Vintage', 'Smart', 'Daily'];
        $items = ['Áo thun', 'Áo polo', 'Sơ mi', 'Hoodie', 'Quần jean', 'Quần kaki', 'Váy midi', 'Đầm công sở', 'Áo khoác'];
        $colors = ['đen', 'trắng', 'xanh navy', 'be', 'xám', 'đỏ đô', 'xanh rêu'];

        return $items[array_rand($items)].' '.$adjectives[array_rand($adjectives)].' '.$colors[array_rand($colors)];
    }

    private function randomVariantName(): string
    {
        $sizes = ['S', 'M', 'L', 'XL'];
        $colors = ['Đen', 'Trắng', 'Navy', 'Be', 'Xám'];

        return $sizes[array_rand($sizes)].' / '.$colors[array_rand($colors)];
    }

    private function randomAttributes(): array
    {
        $pool = [
            ['name' => 'Chất liệu', 'values' => ['Cotton', 'Polyester', 'Linen', 'Denim']],
            ['name' => 'Form', 'values' => ['Regular', 'Slim', 'Oversize']],
            ['name' => 'Xuất xứ', 'values' => ['VN', 'CN', 'KR']],
        ];

        $out = [];
        $count = random_int(0, 3);
        shuffle($pool);
        for ($i = 0; $i < $count; $i++) {
            $out[] = [
                'name' => $pool[$i]['name'],
                'value' => $pool[$i]['values'][array_rand($pool[$i]['values'])],
            ];
        }

        return $out;
    }

    private function randomDescription(): string
    {
        $lines = [
            'Chất vải mềm mịn, thoáng mát, phù hợp mặc hằng ngày.',
            'Thiết kế dễ phối đồ, phù hợp nhiều phong cách.',
            'Đường may chắc chắn, form chuẩn, lên dáng đẹp.',
            'Hàng demo phục vụ test UI/admin.',
        ];
        shuffle($lines);

        return implode(' ', array_slice($lines, 0, random_int(2, 4)));
    }
}
