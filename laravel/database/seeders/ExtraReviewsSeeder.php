<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExtraReviewsSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::query()->inRandomOrder()->take(20)->get();
        if ($products->isEmpty()) {
            throw new \RuntimeException('No products found. Please seed products first (e.g. ExtraProductsSeeder).');
        }

        $customers = User::query()
            ->where('role', UserRole::CUSTOMER->value)
            ->inRandomOrder()
            ->take(10)
            ->get();

        if ($customers->isEmpty()) {
            // Fallback: any users
            $customers = User::query()->inRandomOrder()->take(10)->get();
        }

        $templates = [
            ['content' => 'Chất liệu ổn, mặc thoải mái. Giao hàng nhanh.', 'rating' => 4],
            ['content' => 'Form đẹp, đúng mô tả. Sẽ ủng hộ lần sau.', 'rating' => 5],
            ['content' => 'Ổn trong tầm giá, đóng gói cẩn thận.', 'rating' => 3],
            ['content' => 'Màu đẹp, nhưng size hơi rộng so với mong đợi.', 'rating' => 4],
            ['content' => 'Chất vải chưa ưng lắm, nhưng đổi trả hỗ trợ ok.', 'rating' => 2],
        ];

        foreach ($products as $product) {
            $reviewCount = random_int(2, 6);

            for ($i = 0; $i < $reviewCount; $i++) {
                $tpl = $templates[array_rand($templates)];
                $user = $customers->random();

                Review::create([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'order_id' => null,
                    'rating' => $tpl['rating'],
                    'comment' => $tpl['content'].' #'.Str::lower(Str::random(6)),
                    'is_approved' => random_int(1, 10) <= 8,
                ]);
            }
        }
    }
}
