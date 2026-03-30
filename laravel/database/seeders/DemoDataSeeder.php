<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\UserRole;
use App\Models\Address;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\ShippingMethod;
use App\Models\Supplier;
use App\Models\TaxConfig;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DemoDataSeeder extends Seeder
{
    private const VAT_RATE = 0.10;

    public function run(): void
    {
        DB::transaction(function () {
            $this->seedTaxAndShipping();
            $this->seedSuppliers();
            $this->seedCoupons();

            $categories = $this->seedCategories();
            $brands = $this->seedBrands();
            $catalog = $this->seedCatalog($categories, $brands);

            $this->seedPromotions($catalog['by_slug']);

            $users = $this->seedUsers();
            $addresses = $this->seedAddresses($users);

            $shippingStd = ShippingMethod::where('code', 'standard')->first();
            $shippingExpress = ShippingMethod::where('code', 'express')->first();
            $couponWelcome = Coupon::where('code', 'WELCOME10')->first();
            $couponSummer = Coupon::where('code', 'SUMMER50K')->first();

            $this->seedOrders(
                $users,
                $addresses,
                $catalog['variants_by_sku'],
                $shippingStd,
                $shippingExpress,
                $couponWelcome,
                $couponSummer
            );

            $this->seedReviews($users['customers'], $catalog['by_slug']);
        });
    }

    private function seedTaxAndShipping(): void
    {
        TaxConfig::create([
            'name' => 'VAT Tiêu chuẩn',
            'rate' => self::VAT_RATE,
            'category_id' => null,
            'is_active' => true,
        ]);

        ShippingMethod::create([
            'name' => 'Giao hàng tiêu chuẩn',
            'code' => 'standard',
            'description' => 'Giao hàng trong 3-5 ngày làm việc',
            'base_fee' => 30000,
            'is_active' => true,
        ]);

        ShippingMethod::create([
            'name' => 'Giao hàng nhanh',
            'code' => 'express',
            'description' => 'Giao hàng trong 1-2 ngày làm việc',
            'base_fee' => 60000,
            'is_active' => true,
        ]);

        ShippingMethod::create([
            'name' => 'Giao hàng hỏa tốc',
            'code' => 'same_day',
            'description' => 'Giao trong ngày (nội thành)',
            'base_fee' => 120000,
            'is_active' => true,
        ]);
    }

    private function seedSuppliers(): void
    {
        Supplier::create([
            'name' => 'Công ty CP May Việt Tiến',
            'email' => 'order@viettien.com.vn',
            'phone' => '028-3848-8888',
            'address' => 'KCN Tân Bình, TP.HCM',
            'is_active' => true,
        ]);

        Supplier::create([
            'name' => 'Nike Trading Vietnam',
            'email' => 'b2b@nike.com.vn',
            'phone' => '028-7300-1122',
            'address' => 'Quận 7, TP.HCM',
            'is_active' => true,
        ]);

        Supplier::create([
            'name' => 'Thời trang nhập khẩu EU Fashion VN',
            'email' => 'sales@eufashion.vn',
            'phone' => '024-3789-4567',
            'address' => 'Hoàn Kiếm, Hà Nội',
            'is_active' => true,
        ]);
    }

    private function seedCoupons(): void
    {
        Coupon::create([
            'code' => 'WELCOME10',
            'type' => 'percent',
            'value' => 10,
            'min_order_amount' => 500000,
            'max_discount_amount' => 200000,
            'max_uses' => 100,
            'used_count' => 5,
            'starts_at' => now(),
            'expires_at' => now()->addMonths(3),
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'SUMMER50K',
            'type' => 'fixed',
            'value' => 50000,
            'min_order_amount' => 300000,
            'max_uses' => 50,
            'used_count' => 12,
            'starts_at' => now(),
            'expires_at' => now()->addMonths(1),
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'VIP20',
            'type' => 'percent',
            'value' => 20,
            'min_order_amount' => 2000000,
            'max_discount_amount' => 500000,
            'max_uses' => 20,
            'used_count' => 8,
            'starts_at' => now()->subMonth(),
            'expires_at' => now()->addMonth(),
            'is_active' => true,
        ]);
    }

    /** @return array<string, Category> */
    private function seedCategories(): array
    {
        $map = [];

        $map['nam-gioi'] = Category::create([
            'name' => 'Thời trang Nam',
            'slug' => 'nam-gioi',
            'description' => 'Áo, quần, vest và phong cách nam',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        foreach ([
            ['ao-nam', 'Áo nam', 'Áo thun, sơ mi, polo, hoodie', 1],
            ['quan-nam', 'Quần nam', 'Jeans, kaki, jogger, quần tây', 2],
        ] as [$slug, $name, $desc, $order]) {
            $map[$slug] = Category::create([
                'name' => $name,
                'slug' => $slug,
                'description' => $desc,
                'parent_id' => $map['nam-gioi']->id,
                'sort_order' => $order,
                'is_active' => true,
            ]);
        }

        $map['nu-gioi'] = Category::create([
            'name' => 'Thời trang Nữ',
            'slug' => 'nu-gioi',
            'description' => 'Đầm, váy, áo và xu hướng nữ',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        foreach ([
            ['dam-vay-nu', 'Đầm & váy', 'Đầm công sở, váy midi, maxi', 1],
            ['ao-nu', 'Áo nữ', 'Blouse, croptop, áo len', 2],
        ] as [$slug, $name, $desc, $order]) {
            $map[$slug] = Category::create([
                'name' => $name,
                'slug' => $slug,
                'description' => $desc,
                'parent_id' => $map['nu-gioi']->id,
                'sort_order' => $order,
                'is_active' => true,
            ]);
        }

        $map['tre-em'] = Category::create([
            'name' => 'Trẻ em',
            'slug' => 'tre-em',
            'description' => 'Quần áo bé trai, bé gái',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        foreach ([
            ['be-trai', 'Bé trai', 'Set đồ, áo quần bé trai', 1],
            ['be-gai', 'Bé gái', 'Váy, đồ bộ bé gái', 2],
        ] as [$slug, $name, $desc, $order]) {
            $map[$slug] = Category::create([
                'name' => $name,
                'slug' => $slug,
                'description' => $desc,
                'parent_id' => $map['tre-em']->id,
                'sort_order' => $order,
                'is_active' => true,
            ]);
        }

        $map['giay-dep'] = Category::create([
            'name' => 'Giày dép',
            'slug' => 'giay-dep',
            'description' => 'Sneaker, sandal, boots',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $map['phu-kien'] = Category::create([
            'name' => 'Phụ kiện',
            'slug' => 'phu-kien',
            'description' => 'Túi xách, mũ nón, thắt lưng',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        TaxConfig::create([
            'name' => 'VAT may mặc & phụ kiện',
            'rate' => self::VAT_RATE,
            'category_id' => $map['nam-gioi']->id,
            'is_active' => true,
        ]);

        return $map;
    }

    /** @return array<string, Brand> */
    private function seedBrands(): array
    {
        $brands = [];
        foreach ([
            ['Nike', 'nike'],
            ['Adidas', 'adidas'],
            ['Zara', 'zara'],
            ['Uniqlo', 'uniqlo'],
            ['H&M', 'hm'],
            ['Canifa', 'canifa'],
            ['YODY', 'yody'],
            ['Biti\'s', 'bitis'],
            ['Local Brand', 'local-brand'],
        ] as [$name, $slug]) {
            $brands[$slug] = Brand::create([
                'name' => $name,
                'slug' => $slug,
                'is_active' => true,
            ]);
        }

        return $brands;
    }

    /**
     * @param  array<string, Category>  $c
     * @param  array<string, Brand>  $b
     * @return array{by_slug: array<string, Product>, variants_by_sku: array<string, ProductVariant>}
     */
    private function seedCatalog(array $c, array $b): array
    {
        $definitions = $this->productDefinitions();
        $bySlug = [];
        $variantsBySku = [];

        foreach ($definitions as $def) {
            $product = Product::create([
                'name' => $def['name'],
                'slug' => $def['slug'],
                'description' => $def['description'],
                'short_description' => $def['short_description'] ?? null,
                'category_id' => $c[$def['category_slug']]->id,
                'brand_id' => $b[$def['brand_slug']]->id,
                'base_price' => $def['base_price'],
                'cost_price' => $def['cost_price'],
                'is_active' => true,
                'is_featured' => (bool) ($def['featured'] ?? false),
                'views' => random_int(5, 800),
            ]);

            $bySlug[$def['slug']] = $product;

            foreach ($def['attributes'] ?? [] as $attr) {
                ProductAttribute::create([
                    'product_id' => $product->id,
                    'name' => $attr['name'],
                    'value' => $attr['value'],
                ]);
            }

            $sort = 0;
            foreach ($def['variants'] as $v) {
                $variant = ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => $v['sku'],
                    'name' => $v['name'],
                    'price' => $v['price'],
                    'cost_price' => $v['cost_price'] ?? $def['cost_price'],
                ]);
                Inventory::create([
                    'product_variant_id' => $variant->id,
                    'quantity' => $v['qty'],
                    'low_stock_threshold' => $v['low'] ?? 5,
                ]);
                $variantsBySku[$v['sku']] = $variant;
                $sort++;
            }

            $imgPath = 'products/seed/'.$def['slug'].'.jpg';
            $cover = $def['cover_image_url'] ?? null;
            $downloaded = is_string($cover) && $cover !== '' && $this->downloadRemoteImage($cover, $imgPath);
            if (! $downloaded) {
                $this->ensurePlaceholderImage($imgPath);
            }
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $imgPath,
                'sort_order' => 0,
                'is_primary' => true,
            ]);
        }

        return ['by_slug' => $bySlug, 'variants_by_sku' => $variantsBySku];
    }

    /**
     * Tải ảnh từ URL (HTTPS) về disk public, ghi đè nếu đã có.
     */
    private function downloadRemoteImage(string $url, string $relativePath): bool
    {
        if (! preg_match('#^https?://#i', $url)) {
            return false;
        }

        // Unsplash: ép JPEG cho file .jpg trên disk
        if (str_contains(strtolower($url), 'images.unsplash.com') && ! preg_match('/[&?]fm=/i', $url)) {
            $url .= (str_contains($url, '?') ? '&' : '?').'fm=jpg';
        }

        try {
            $response = Http::timeout(60)
                ->connectTimeout(15)
                ->withHeaders([
                    'User-Agent' => 'EcomDemoSeeder/1.0 (Laravel; product seed)',
                    'Accept' => 'image/avif,image/webp,image/apng,image/*,*/*;q=0.8',
                ])
                ->get($url);

            if (! $response->successful()) {
                return false;
            }

            $body = $response->body();
            if (strlen($body) < 500) {
                return false;
            }

            if (! $this->isLikelyImageBinary($body)) {
                return false;
            }

            $dir = dirname(storage_path('app/public/'.$relativePath));
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            return Storage::disk('public')->put($relativePath, $body);
        } catch (\Throwable) {
            return false;
        }
    }

    private function isLikelyImageBinary(string $data): bool
    {
        $head = substr($data, 0, 16);

        if (str_starts_with($head, "\xFF\xD8\xFF") || str_starts_with($head, "\x89PNG\r\n\x1a\n")) {
            return true;
        }

        return strlen($data) >= 12
            && substr($data, 0, 4) === 'RIFF'
            && substr($data, 8, 4) === 'WEBP';
    }

    private function ensurePlaceholderImage(string $relativePath): void
    {
        if (Storage::disk('public')->exists($relativePath)) {
            return;
        }

        $full = storage_path('app/public/'.$relativePath);
        if (! is_dir(dirname($full))) {
            mkdir(dirname($full), 0755, true);
        }

        if (function_exists('imagecreatetruecolor')) {
            $im = imagecreatetruecolor(600, 600);
            $hash = crc32($relativePath);
            $r = 80 + ($hash % 120);
            $g = 90 + (($hash >> 8) % 120);
            $blue = 100 + (($hash >> 16) % 120);
            $bg = imagecolorallocate($im, $r, $g, $blue);
            imagefill($im, 0, 0, $bg);
            imagejpeg($im, $full, 88);
            imagedestroy($im);
        } else {
            // JPEG tối thiểu (1x1 pixel) — tránh lỗi khi không có GD
            $minimal = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwCwAA8A/9k=');
            file_put_contents($full, $minimal);
        }
    }

    /** @param  array<string, Product>  $products */
    private function seedPromotions(array $products): void
    {
        $promo = Promotion::create([
            'name' => 'Flash sale cuối tuần',
            'type' => 'flash_sale',
            'config' => ['label' => 'Giảm thêm khi mua trong khung giờ vàng'],
            'starts_at' => now()->subDays(2),
            'expires_at' => now()->addDays(5),
            'is_active' => true,
        ]);

        $attach = [];
        foreach (['zara-ao-so-mi-oxford-nam', 'yody-blazer-nam', 'uniqlo-ao-airism-nu'] as $slug) {
            if (isset($products[$slug])) {
                $p = $products[$slug];
                $price = (float) $p->base_price;
                $attach[$p->id] = ['promotion_price' => round(max($price * 0.95, 1), 2)];
            }
        }
        if ($attach !== []) {
            $promo->products()->attach($attach);
        }
    }

    /** @return array{admin: User, staff: User, customers: array<int, User>} */
    private function seedUsers(): array
    {
        $admin = User::create([
            'name' => 'Quản trị Demo',
            'email' => 'admin@ecom.com',
            'password' => 'password',
            'phone' => '0901000001',
            'role' => UserRole::ADMIN,
            'is_active' => true,
        ]);

        $staff = User::create([
            'name' => 'Nhân viên kho',
            'email' => 'staff@ecom.com',
            'password' => 'password',
            'phone' => '0901000002',
            'role' => UserRole::STAFF,
            'is_active' => true,
        ]);

        $customers = [];
        $customerData = [
            ['Minh Anh', 'minhanh@example.com', '0912000001'],
            ['Thu Hà', 'thuha@example.com', '0912000002'],
            ['Quốc Huy', 'quochuy@example.com', '0912000003'],
            ['Bảo Ngọc', 'baongoc@example.com', '0912000004'],
            ['Đức Thắng', 'ducthang@example.com', '0912000005'],
            ['Lan Chi', 'lanchi@example.com', '0912000006'],
            ['Hoàng Nam', 'hoangnam@example.com', '0912000007'],
            ['Phương Mai', 'phuongmai@example.com', '0912000008'],
        ];

        foreach ($customerData as [$name, $email, $phone]) {
            $customers[] = User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'password',
                'phone' => $phone,
                'role' => UserRole::CUSTOMER,
                'is_active' => true,
            ]);
        }

        return ['admin' => $admin, 'staff' => $staff, 'customers' => $customers];
    }

    /**
     * @param  array{admin: User, staff: User, customers: array<int, User>}  $users
     * @return array<int, Address> index theo user id
     */
    private function seedAddresses(array $users): array
    {
        $samples = [
            ['Nguyễn Văn A', '028-1111-2222', 'TP.HCM', 'Quận 1', 'Phường Bến Nghé', '25 Lê Lợi'],
            ['Trần Thị B', '028-3333-4444', 'TP.HCM', 'Quận 3', 'Phường 6', '120 Nguyễn Thị Minh Khai'],
            ['Lê Văn C', '024-5555-6666', 'Hà Nội', 'Quận Cầu Giấy', 'Phường Dịch Vọng', '88 Xuân Thủy'],
            ['Phạm Thị D', '024-7777-8888', 'Hà Nội', 'Quận Đống Đa', 'Phường Ô Chợ Dừa', '15 Tôn Đức Thắng'],
            ['Hoàng Văn E', '0236-9999-0000', 'Đà Nẵng', 'Quận Hải Châu', 'Phường Thạch Thang', '90 Hùng Vương'],
        ];

        $map = [];
        $i = 0;
        foreach ($users['customers'] as $customer) {
            $s = $samples[$i % count($samples)];
            $i++;
            $addr = Address::create([
                'user_id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone ?? $s[1],
                'province' => $s[2],
                'district' => $s[3],
                'ward' => $s[4],
                'street' => $s[5],
                'is_default' => true,
            ]);
            $map[$customer->id] = $addr;
        }

        return $map;
    }

    /**
     * @param  array<string, ProductVariant>  $variantsBySku
     * @param  array<int, Address>  $addresses keyed by user_id
     */
    private function seedOrders(
        array $users,
        array $addresses,
        array $variantsBySku,
        ?ShippingMethod $std,
        ?ShippingMethod $express,
        ?Coupon $welcome,
        ?Coupon $summer
    ): void {
        $customers = $users['customers'];
        $admin = $users['admin'];

        // Đơn chờ xác nhận — profile: pending
        $this->createOrderWithTotals(
            $customers[0],
            $addresses[$customers[0]->id],
            $std,
            [
                [$variantsBySku['ZARA-OXF-WHT-M'], 1],
            ],
            null,
            OrderStatus::PENDING,
            PaymentMethod::COD,
            'Giao giờ hành chính',
            $admin,
            false
        );

        $this->createOrderWithTotals(
            $customers[1],
            $addresses[$customers[1]->id],
            $express,
            [
                [$variantsBySku['NIKE-DRIFIT-M'], 2],
                [$variantsBySku['ADIDAS-UB-42'], 1],
            ],
            $summer,
            OrderStatus::PENDING,
            PaymentMethod::MOMO,
            null,
            $admin,
            false
        );

        // Đang giao — profile: shipping
        $this->createOrderWithTotals(
            $customers[2],
            $addresses[$customers[2]->id],
            $std,
            [
                [$variantsBySku['YODY-JOG-BLK-L'], 1],
            ],
            null,
            OrderStatus::SHIPPING,
            PaymentMethod::VNPAY,
            null,
            $admin,
            true
        );

        $this->createOrderWithTotals(
            $customers[3],
            $addresses[$customers[3]->id],
            $express,
            [
                [$variantsBySku['UNIQLO-AIR-WHT-S'], 1],
                [$variantsBySku['CANIFA-TOTE-BE'], 1],
            ],
            null,
            OrderStatus::SHIPPING,
            PaymentMethod::COD,
            null,
            $admin,
            true
        );

        // Hoàn thành — profile: completed
        $this->createOrderWithTotals(
            $customers[0],
            $addresses[$customers[0]->id],
            $std,
            [
                [$variantsBySku['YODY-BLZ-NAV-48'], 1],
            ],
            $welcome,
            OrderStatus::COMPLETED,
            PaymentMethod::VNPAY,
            null,
            $admin,
            true
        );

        $this->createOrderWithTotals(
            $customers[4],
            $addresses[$customers[4]->id],
            $std,
            [
                [$variantsBySku['HM-LEN-CRM-M'], 1],
            ],
            null,
            OrderStatus::COMPLETED,
            PaymentMethod::COD,
            null,
            $admin,
            true
        );

        $this->createOrderWithTotals(
            $customers[5],
            $addresses[$customers[5]->id],
            $std,
            [
                [$variantsBySku['ZARA-VAY-MIDI-S'], 1],
                [$variantsBySku['BITIS-SANDAL-38'], 1],
            ],
            null,
            OrderStatus::COMPLETED,
            PaymentMethod::COD,
            null,
            $admin,
            true
        );

        // Đơn đã xác nhận / đang xử lý (dashboard đa dạng)
        $this->createOrderWithTotals(
            $customers[6],
            $addresses[$customers[6]->id],
            $std,
            [
                [$variantsBySku['CANIFA-BO-BE-7'], 1],
            ],
            null,
            OrderStatus::CONFIRMED,
            PaymentMethod::COD,
            null,
            $admin,
            true
        );

        $this->createOrderWithTotals(
            $customers[7],
            $addresses[$customers[7]->id],
            $express,
            [
                [$variantsBySku['NIKE-AF1-WHT-42'], 1],
            ],
            null,
            OrderStatus::PROCESSING,
            PaymentMethod::MOMO,
            null,
            $admin,
            true
        );

        // Đơn hủy (minh họa quy trình)
        $this->createOrderWithTotals(
            $customers[6],
            $addresses[$customers[6]->id],
            $std,
            [
                [$variantsBySku['LOC-MU-BLK'], 1],
            ],
            null,
            OrderStatus::CANCELLED,
            PaymentMethod::COD,
            'Khách đổi ý',
            $admin,
            true
        );

        // Thêm nhiều đơn (đặc biệt COMPLETED) trong ~90 ngày — dashboard / báo cáo doanh thu
        $this->seedBulkHistoricalOrders(
            $customers,
            $addresses,
            $variantsBySku,
            $std,
            $express,
            $welcome,
            $summer,
            $admin
        );

    }

    /**
     * Tạo thêm đơn demo phân bổ theo thời gian để biểu đồ doanh thu & báo cáo có dữ liệu.
     *
     * @param  array<int, User>  $customers
     * @param  array<int, Address>  $addresses
     * @param  array<string, ProductVariant>  $variantsBySku
     */
    private function seedBulkHistoricalOrders(
        array $customers,
        array $addresses,
        array $variantsBySku,
        ?ShippingMethod $std,
        ?ShippingMethod $express,
        ?Coupon $welcome,
        ?Coupon $summer,
        User $admin
    ): void {
        $skuKeys = array_keys($variantsBySku);
        if ($skuKeys === []) {
            return;
        }

        $payments = [PaymentMethod::COD, PaymentMethod::MOMO, PaymentMethod::VNPAY];

        for ($i = 0; $i < 78; $i++) {
            $user = $customers[array_rand($customers)];
            $shipping = ($express !== null && random_int(0, 1) === 1) ? $express : $std;

            $lineCount = random_int(1, min(4, count($skuKeys)));
            $shuffled = $skuKeys;
            shuffle($shuffled);
            $picked = array_slice($shuffled, 0, $lineCount);
            $lines = [];
            foreach ($picked as $sku) {
                $lines[] = [$variantsBySku[$sku], random_int(1, 3)];
            }

            $subtotalPreview = 0.0;
            foreach ($lines as [$variant, $qty]) {
                $subtotalPreview += (float) $variant->price * $qty;
            }

            $coupon = null;
            $roll = random_int(1, 100);
            if ($roll <= 14 && $summer && $subtotalPreview >= (float) $summer->min_order_amount) {
                $coupon = $summer;
            } elseif ($roll <= 26 && $welcome && $subtotalPreview >= (float) $welcome->min_order_amount) {
                $coupon = $welcome;
            }

            $statusRoll = random_int(1, 100);
            $status = match (true) {
                $statusRoll <= 80 => OrderStatus::COMPLETED,
                $statusRoll <= 87 => OrderStatus::SHIPPING,
                $statusRoll <= 92 => OrderStatus::CANCELLED,
                $statusRoll <= 96 => OrderStatus::PENDING,
                default => OrderStatus::PROCESSING,
            };

            $daysAgo = random_int(0, 89);
            $placedAt = Carbon::now()
                ->subDays($daysAgo)
                ->startOfDay()
                ->addMinutes(random_int(9 * 60, 21 * 60 + 45));

            if ($placedAt->isFuture()) {
                $placedAt = Carbon::now()->subMinutes(random_int(30, 60 * 36));
            }

            $this->createOrderWithTotals(
                $user,
                $addresses[$user->id],
                $shipping,
                $lines,
                $coupon,
                $status,
                $payments[array_rand($payments)],
                null,
                $admin,
                true,
                $placedAt
            );
        }

        // Thêm 50 đơn hoàn thành với thời gian khác nhau
        for ($j = 0; $j < 50; $j++) {
            $user = $customers[array_rand($customers)];
            $shipping = ($express !== null && random_int(0, 1) === 1) ? $express : $std;

            $lineCount = random_int(1, min(4, count($skuKeys)));
            $shuffled = $skuKeys;
            shuffle($shuffled);
            $picked = array_slice($shuffled, 0, $lineCount);
            $lines = [];
            foreach ($picked as $sku) {
                $lines[] = [$variantsBySku[$sku], random_int(1, 3)];
            }

            $subtotalPreview = 0.0;
            foreach ($lines as [$v, $q]) {
                $subtotalPreview += (float) $v->price * $q;
            }
            $coupon = null;
            if (random_int(1, 100) <= 15 && $summer && $subtotalPreview >= (float) $summer->min_order_amount) {
                $coupon = $summer;
            } elseif (random_int(1, 100) <= 25 && $welcome && $subtotalPreview >= (float) $welcome->min_order_amount) {
                $coupon = $welcome;
            }

            $daysAgo = random_int(0, 89);
            $placedAt = Carbon::now()
                ->subDays($daysAgo)
                ->startOfDay()
                ->addMinutes(random_int(9 * 60, 21 * 60 + 45));
            if ($placedAt->isFuture()) {
                $placedAt = Carbon::now()->subMinutes(random_int(30, 60 * 36));
            }

            $this->createOrderWithTotals(
                $user,
                $addresses[$user->id],
                $shipping,
                $lines,
                $coupon,
                OrderStatus::COMPLETED,
                $payments[array_rand($payments)],
                null,
                $admin,
                true,
                $placedAt
            );
        }
    }

    /**
     * @param  array<int, array{0: ProductVariant, 1: int}>  $lines
     */
    private function createOrderWithTotals(
        User $user,
        Address $address,
        ?ShippingMethod $shipping,
        array $lines,
        ?Coupon $coupon,
        OrderStatus $status,
        PaymentMethod $payment,
        ?string $note,
        User $actor,
        bool $addHistory,
        ?Carbon $placedAt = null
    ): void {
        $subtotal = 0.0;
        $taxSum = 0.0;
        $prepared = [];

        foreach ($lines as [$variant, $qty]) {
            $price = (float) $variant->price;
            $lineSub = round($price * $qty, 2);
            $lineTax = round($lineSub * self::VAT_RATE, 2);
            $subtotal += $lineSub;
            $taxSum += $lineTax;
            $prepared[] = [$variant, $qty, $price, $lineTax];
        }

        $subtotal = round($subtotal, 2);
        $taxSum = round($taxSum, 2);
        $shippingFee = $shipping ? (float) $shipping->base_fee : 0.0;
        $discount = $this->computeCouponDiscount($coupon, $subtotal);
        $total = round($subtotal + $taxSum + $shippingFee - $discount, 2);

        $order = Order::create([
            'user_id' => $user->id,
            'address_id' => $address->id,
            'coupon_id' => $coupon?->id,
            'shipping_method_id' => $shipping?->id,
            'subtotal' => $subtotal,
            'tax_amount' => $taxSum,
            'shipping_fee' => $shippingFee,
            'discount_amount' => $discount,
            'total' => $total,
            'payment_method' => $payment,
            'status' => $status,
            'note' => $note,
        ]);

        foreach ($prepared as [$variant, $qty, $price, $lineTax]) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_variant_id' => $variant->id,
                'product_name' => $variant->product->name,
                'variant_name' => $variant->name,
                'sku' => $variant->sku,
                'quantity' => $qty,
                'price' => $price,
                'cost_price' => $variant->cost_price,
                'tax_rate' => self::VAT_RATE,
                'tax_amount' => $lineTax,
            ]);
        }

        if ($addHistory) {
            $this->seedStatusHistory($order, $status, $actor, $placedAt);
        } else {
            $history = OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => $actor->id,
                'from_status' => null,
                'to_status' => $status->value,
                'note' => 'Tạo đơn demo',
            ]);
            if ($placedAt !== null) {
                $order->update([
                    'created_at' => $placedAt,
                    'updated_at' => $placedAt->copy()->addHour(),
                ]);
                $history->update([
                    'created_at' => $placedAt,
                    'updated_at' => $placedAt,
                ]);
            }
        }

        $this->seedPayment($order, $payment, $status, $placedAt);
    }

    private function seedPayment(Order $order, PaymentMethod $method, OrderStatus $status, ?Carbon $placedAt = null): void
    {
        $paidStatuses = [
            OrderStatus::CONFIRMED,
            OrderStatus::PROCESSING,
            OrderStatus::SHIPPING,
            OrderStatus::DELIVERED,
            OrderStatus::COMPLETED,
        ];

        $isPaid = in_array($status, $paidStatuses);

        if ($method === PaymentMethod::COD) {
            $isPaid = in_array($status, [OrderStatus::DELIVERED, OrderStatus::COMPLETED]);
        }

        $paidAt = null;
        if ($isPaid) {
            $base = $placedAt ?? $order->created_at ?? now();
            $paidAt = $base instanceof Carbon
                ? $base->copy()->addMinutes(random_int(5, 120))
                : Carbon::parse($base)->addMinutes(random_int(5, 120));
        }

        $paymentStatus = match (true) {
            $status === OrderStatus::CANCELLED   => 'failed',
            $status === OrderStatus::REFUNDED     => 'refunded',
            $isPaid                               => 'completed',
            default                               => 'pending',
        };

        $txnId = null;
        if ($method !== PaymentMethod::COD && $paymentStatus === 'completed') {
            $prefix = $method === PaymentMethod::VNPAY ? 'VNP' : 'MOMO';
            $txnId = $prefix . '-' . strtoupper(substr(md5($order->order_number . $method->value), 0, 12));
        }

        $createdAt = $placedAt ?? $order->created_at ?? now();

        $payment = Payment::create([
            'order_id'       => $order->id,
            'method'         => $method,
            'amount'         => $order->total,
            'transaction_id' => $txnId,
            'status'         => $paymentStatus,
            'paid_at'        => $paidAt,
            'raw_response'   => $txnId ? ['txn_id' => $txnId, 'response_code' => '00'] : null,
        ]);

        $payment->update([
            'created_at' => $createdAt,
            'updated_at' => $paidAt ?? $createdAt,
        ]);
    }

    private function computeCouponDiscount(?Coupon $coupon, float $subtotal): float
    {
        if (! $coupon || ! $coupon->is_active) {
            return 0.0;
        }
        if ($coupon->min_order_amount && $subtotal < (float) $coupon->min_order_amount) {
            return 0.0;
        }

        if ($coupon->type === 'percent') {
            $d = round($subtotal * ((float) $coupon->value / 100), 2);
            if ($coupon->max_discount_amount) {
                $d = min($d, (float) $coupon->max_discount_amount);
            }

            return $d;
        }

        return round(min((float) $coupon->value, $subtotal), 2);
    }

    private function seedStatusHistory(Order $order, OrderStatus $final, User $actor, ?Carbon $placedAt = null): void
    {
        $chain = match ($final) {
            OrderStatus::PENDING => [OrderStatus::PENDING],
            OrderStatus::SHIPPING => [
                OrderStatus::PENDING,
                OrderStatus::CONFIRMED,
                OrderStatus::PROCESSING,
                OrderStatus::SHIPPING,
            ],
            OrderStatus::COMPLETED => [
                OrderStatus::PENDING,
                OrderStatus::CONFIRMED,
                OrderStatus::PROCESSING,
                OrderStatus::SHIPPING,
                OrderStatus::DELIVERED,
                OrderStatus::COMPLETED,
            ],
            OrderStatus::CONFIRMED => [OrderStatus::PENDING, OrderStatus::CONFIRMED],
            OrderStatus::PROCESSING => [
                OrderStatus::PENDING,
                OrderStatus::CONFIRMED,
                OrderStatus::PROCESSING,
            ],
            OrderStatus::CANCELLED => [OrderStatus::PENDING, OrderStatus::CANCELLED],
            default => [$final],
        };

        // If $placedAt is provided, keep it.
        // Otherwise, spread orders across a wider date range (avoid too many orders on "today").
        $base = $placedAt !== null
            ? $placedAt->copy()
            : Carbon::now()->subDays(random_int(7, 365));

        $prev = null;
        foreach ($chain as $idx => $st) {
            $history = OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => $actor->id,
                'from_status' => $prev?->value,
                'to_status' => $st->value,
                'note' => $idx === 0 ? 'Đặt hàng thành công' : 'Cập nhật trạng thái',
            ]);

            // IMPORTANT: OrderStatusHistory::$fillable does not include timestamps.
            DB::table('order_status_histories')->where('id', $history->id)->update([
                'created_at' => $base->copy()->addMinutes($idx * 45),
                'updated_at' => $base->copy()->addMinutes($idx * 45),
            ]);

            $prev = $st;
        }

        // IMPORTANT: Order::$fillable does not include timestamps.
        DB::table('orders')->where('id', $order->id)->update([
            'created_at' => $base,
            'updated_at' => $base->copy()->addHours(6),
        ]);
    }

    /** @param  array<int, User>  $customers */
    /** @param  array<string, Product>  $bySlug */
    private function seedReviews(array $customers, array $bySlug): void
    {
        $pairs = [
            ['zara-ao-so-mi-oxford-nam', 'Form vừa vặn, vải oxford mát, đi làm rất hợp.'],
            ['yody-blazer-nam', 'Blazer dáng Hàn, màu navy sang, giao đúng size.'],
            ['uniqlo-ao-airism-nu', 'Airism mát rượi, giặt không xù lông.'],
            ['dam-cong-so-uniqlo-nu', 'Đầm công sở gọn gàng, dễ phối blazer.'],
            ['giay-nike-air-force-1', 'Classic trắng, đế êm, đi cả ngày không mỏi.'],
            ['ao-thun-nike-dri-fit', 'Tập gym rất ổn, vải thấm mồ hôi tốt.'],
        ];

        $i = 0;
        foreach ($pairs as [$slug, $text]) {
            if (! isset($bySlug[$slug])) {
                continue;
            }
            $user = $customers[$i % count($customers)];
            $i++;
            Review::create([
                'user_id' => $user->id,
                'product_id' => $bySlug[$slug]->id,
                'order_id' => null,
                'rating' => random_int(4, 5),
                'comment' => $text,
                'is_approved' => true,
            ]);
        }

        Review::create([
            'user_id' => $customers[1]->id,
            'product_id' => $bySlug['zara-vay-midi-linen-nu']->id,
            'order_id' => null,
            'rating' => 5,
            'comment' => 'Váy linen mùa hè siêu mát, dáng chuẩn như lookbook.',
            'is_approved' => true,
        ]);
    }

    /** @return list<array<string, mixed>> */
    private function productDefinitions(): array
    {
        return [
            [
                'name' => 'Áo sơ mi Oxford Zara Nam',
                'slug' => 'zara-ao-so-mi-oxford-nam',
                'cover_image_url' => 'https://images.unsplash.com/photo-1594938298602-c8148c4dae35?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Vải oxford thoáng, form regular fit.',
                'description' => 'Áo sơ mi công sở cổ bẻ, dễ ủi, phù hợp đi làm và dạo phố.',
                'category_slug' => 'ao-nam',
                'brand_slug' => 'zara',
                'base_price' => 799000,
                'cost_price' => 420000,
                'featured' => true,
                'attributes' => [
                    ['name' => 'Chất liệu', 'value' => '60% cotton, 40% polyester'],
                    ['name' => 'Form', 'value' => 'Regular fit'],
                ],
                'variants' => [
                    ['sku' => 'ZARA-OXF-WHT-M', 'name' => 'Trắng - M', 'price' => 799000, 'qty' => 40],
                    ['sku' => 'ZARA-OXF-BLU-L', 'name' => 'Xanh navy - L', 'price' => 799000, 'qty' => 35],
                ],
            ],
            [
                'name' => 'Áo thun Nike Dri-FIT',
                'slug' => 'ao-thun-nike-dri-fit',
                'cover_image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Thoáng mát, co giãn 4 chiều.',
                'description' => 'Áo thun thể thao Nike Dri-FIT cho chạy bộ và gym.',
                'category_slug' => 'ao-nam',
                'brand_slug' => 'nike',
                'base_price' => 890000,
                'cost_price' => 450000,
                'featured' => true,
                'variants' => collect(['S', 'M', 'L', 'XL'])->map(fn ($size) => [
                    'sku' => 'NIKE-DRIFIT-'.$size,
                    'name' => 'Size '.$size,
                    'price' => 890000,
                    'qty' => random_int(15, 45),
                ])->all(),
            ],
            [
                'name' => 'Quần jogger YODY Nam',
                'slug' => 'yody-quan-jogger-nam',
                'cover_image_url' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Bo gấu, túi zip, vải tăm cotton.',
                'description' => 'Quần jogger đi chơi và làm việc nhẹ nhàng, co giãn thoải mái.',
                'category_slug' => 'quan-nam',
                'brand_slug' => 'yody',
                'base_price' => 449000,
                'cost_price' => 220000,
                'featured' => false,
                'variants' => [
                    ['sku' => 'YODY-JOG-BLK-L', 'name' => 'Đen - L', 'price' => 449000, 'qty' => 55],
                    ['sku' => 'YODY-JOG-GRY-M', 'name' => 'Xám - M', 'price' => 449000, 'qty' => 48],
                ],
            ],
            [
                'name' => 'Blazer YODY Nam',
                'slug' => 'yody-blazer-nam',
                'cover_image_url' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Dáng Hàn, một hàng khuy.',
                'description' => 'Blazer công sở phối với sơ mi hoặc áo thun cổ tròn đều đẹp.',
                'category_slug' => 'ao-nam',
                'brand_slug' => 'yody',
                'base_price' => 2790000,
                'cost_price' => 1650000,
                'featured' => true,
                'variants' => [
                    ['sku' => 'YODY-BLZ-NAV-48', 'name' => 'Navy - Size 48', 'price' => 2790000, 'qty' => 12],
                    ['sku' => 'YODY-BLZ-BLK-50', 'name' => 'Đen - Size 50', 'price' => 2890000, 'qty' => 10],
                ],
            ],
            [
                'name' => 'Áo Airism Uniqlo Nữ',
                'slug' => 'uniqlo-ao-airism-nu',
                'cover_image_url' => 'https://images.unsplash.com/photo-1515378792077-60a088186d0a?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Công nghệ làm mát, mỏng nhẹ.',
                'description' => 'Áo trong và mặc ngoài đều được, hút ẩm nhanh.',
                'category_slug' => 'ao-nu',
                'brand_slug' => 'uniqlo',
                'base_price' => 349000,
                'cost_price' => 180000,
                'featured' => true,
                'variants' => [
                    ['sku' => 'UNIQLO-AIR-WHT-S', 'name' => 'Trắng - S', 'price' => 349000, 'qty' => 60],
                    ['sku' => 'UNIQLO-AIR-BLK-M', 'name' => 'Đen - M', 'price' => 349000, 'qty' => 55],
                ],
            ],
            [
                'name' => 'Đầm công sở Uniqlo Nữ',
                'slug' => 'dam-cong-so-uniqlo-nu',
                'cover_image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Dáng suông, dài gối.',
                'description' => 'Đầm polyester pha cotton, ít nhăn, dễ phối blazer.',
                'category_slug' => 'dam-vay-nu',
                'brand_slug' => 'uniqlo',
                'base_price' => 990000,
                'cost_price' => 520000,
                'featured' => false,
                'variants' => [
                    ['sku' => 'UNIQLO-DRS-NAV-S', 'name' => 'Navy - S', 'price' => 990000, 'qty' => 22],
                    ['sku' => 'UNIQLO-DRS-BLK-M', 'name' => 'Đen - M', 'price' => 990000, 'qty' => 20],
                ],
            ],
            [
                'name' => 'Váy midi linen Zara Nữ',
                'slug' => 'zara-vay-midi-linen-nu',
                'cover_image_url' => 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Linen pha cotton, xẻ nhẹ.',
                'description' => 'Váy midi mùa hè, mặc đi biển hoặc dạo phố đều hợp.',
                'category_slug' => 'dam-vay-nu',
                'brand_slug' => 'zara',
                'base_price' => 1290000,
                'cost_price' => 680000,
                'featured' => true,
                'variants' => [
                    ['sku' => 'ZARA-VAY-MIDI-S', 'name' => 'Be - S', 'price' => 1290000, 'qty' => 28],
                    ['sku' => 'ZARA-VAY-MIDI-M', 'name' => 'Be - M', 'price' => 1290000, 'qty' => 25],
                ],
            ],
            [
                'name' => 'Áo len cổ lọ H&M Nữ',
                'slug' => 'hm-ao-len-co-lo-nu',
                'cover_image_url' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Len pha acrylic mềm.',
                'description' => 'Áo len basic giữ ấm, nhiều màu trung tính.',
                'category_slug' => 'ao-nu',
                'brand_slug' => 'hm',
                'base_price' => 599000,
                'cost_price' => 290000,
                'featured' => false,
                'variants' => [
                    ['sku' => 'HM-LEN-CRM-M', 'name' => 'Kem - M', 'price' => 599000, 'qty' => 34],
                    ['sku' => 'HM-LEN-BLK-L', 'name' => 'Đen - L', 'price' => 599000, 'qty' => 30],
                ],
            ],
            [
                'name' => 'Túi tote canvas Canifa',
                'slug' => 'canifa-tui-tote-canvas',
                'cover_image_url' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Canvas dày, quai da PU.',
                'description' => 'Túi đi làm hoặc đi học, đựng vừa laptop 13 inch.',
                'category_slug' => 'phu-kien',
                'brand_slug' => 'canifa',
                'base_price' => 259000,
                'cost_price' => 120000,
                'featured' => false,
                'variants' => [
                    ['sku' => 'CANIFA-TOTE-BE', 'name' => 'Be', 'price' => 259000, 'qty' => 70],
                    ['sku' => 'CANIFA-TOTE-DEN', 'name' => 'Đen', 'price' => 259000, 'qty' => 65],
                ],
            ],
            [
                'name' => 'Bộ cotton bé trai Canifa',
                'slug' => 'canifa-bo-cotton-be-trai',
                'cover_image_url' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Set áo + quần, cúc bấm.',
                'description' => 'Vải cotton organic, an toàn cho da bé.',
                'category_slug' => 'be-trai',
                'brand_slug' => 'canifa',
                'base_price' => 329000,
                'cost_price' => 150000,
                'featured' => false,
                'variants' => [
                    ['sku' => 'CANIFA-BO-BE-7', 'name' => 'Size 7', 'price' => 329000, 'qty' => 45],
                    ['sku' => 'CANIFA-BO-BE-9', 'name' => 'Size 9', 'price' => 329000, 'qty' => 40],
                ],
            ],
            [
                'name' => 'Váy bé gái H&M',
                'slug' => 'vay-be-gai-hm',
                'cover_image_url' => 'https://images.unsplash.com/photo-1514093513695-0477e9e7b6b7?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Họa tiết hoa nhí, có lót trong.',
                'description' => 'Váy xòe nhẹ cho bé đi chơi và đi học.',
                'category_slug' => 'be-gai',
                'brand_slug' => 'hm',
                'base_price' => 279000,
                'cost_price' => 130000,
                'featured' => false,
                'variants' => [
                    ['sku' => 'HM-VAY-BG-6', 'name' => 'Size 6', 'price' => 279000, 'qty' => 38],
                    ['sku' => 'HM-VAY-BG-8', 'name' => 'Size 8', 'price' => 279000, 'qty' => 35],
                ],
            ],
            [
                'name' => 'Giày Nike Air Force 1',
                'slug' => 'giay-nike-air-force-1',
                'cover_image_url' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Da synthetic, đế Air classic.',
                'description' => 'Sneaker trắng kinh điển, dễ phối mọi outfit.',
                'category_slug' => 'giay-dep',
                'brand_slug' => 'nike',
                'base_price' => 2890000,
                'cost_price' => 1950000,
                'featured' => true,
                'variants' => [
                    ['sku' => 'NIKE-AF1-WHT-42', 'name' => 'Trắng - 42', 'price' => 2890000, 'qty' => 15],
                    ['sku' => 'NIKE-AF1-WHT-43', 'name' => 'Trắng - 43', 'price' => 2890000, 'qty' => 12],
                ],
            ],
            [
                'name' => 'Giày Adidas Ultraboost 22',
                'slug' => 'giay-adidas-ultraboost-22',
                'cover_image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Đệm Boost, upper Primeknit.',
                'description' => 'Giày chạy bộ và streetwear, ôm chân vừa phải.',
                'category_slug' => 'giay-dep',
                'brand_slug' => 'adidas',
                'base_price' => 4290000,
                'cost_price' => 2600000,
                'featured' => true,
                'variants' => [
                    ['sku' => 'ADIDAS-UB-42', 'name' => 'Size 42 - Đen', 'price' => 4290000, 'qty' => 10],
                    ['sku' => 'ADIDAS-UB-43', 'name' => 'Size 43 - Trắng', 'price' => 4290000, 'qty' => 8],
                ],
            ],
            [
                'name' => 'Sandal nữ Biti\'s Hunter',
                'slug' => 'bitis-sandal-nu-hunter',
                'cover_image_url' => 'https://images.unsplash.com/photo-1603487746850-429ebf7b5a59?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Quai dán, đế cao su.',
                'description' => 'Sandal đi mưa và đi biển, nhẹ và bền.',
                'category_slug' => 'giay-dep',
                'brand_slug' => 'bitis',
                'base_price' => 299000,
                'cost_price' => 140000,
                'featured' => false,
                'variants' => [
                    ['sku' => 'BITIS-SANDAL-38', 'name' => 'Đen - 38', 'price' => 299000, 'qty' => 50],
                    ['sku' => 'BITIS-SANDAL-39', 'name' => 'Đen - 39', 'price' => 299000, 'qty' => 48],
                ],
            ],
            [
                'name' => 'Mũ lưỡi trai Local Brand',
                'slug' => 'non-luoi-trai-local',
                'cover_image_url' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Canvas, logo thêu tối giản.',
                'description' => 'Mũ unisex che nắng, nhiều màu basic.',
                'category_slug' => 'phu-kien',
                'brand_slug' => 'local-brand',
                'base_price' => 189000,
                'cost_price' => 75000,
                'featured' => false,
                'variants' => [
                    ['sku' => 'LOC-MU-BLK', 'name' => 'Đen', 'price' => 189000, 'qty' => 80],
                    ['sku' => 'LOC-MU-BEG', 'name' => 'Be', 'price' => 189000, 'qty' => 75],
                ],
            ],
            [
                'name' => 'Quần kaki slim Zara Nam',
                'slug' => 'zara-quan-kaki-slim-nam',
                'cover_image_url' => 'https://images.unsplash.com/photo-1624378439575-87bdc2d1bb23?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Ống slim, túi chéo.',
                'description' => 'Quần kaki công sở hoặc smart casual cuối tuần.',
                'category_slug' => 'quan-nam',
                'brand_slug' => 'zara',
                'base_price' => 899000,
                'cost_price' => 460000,
                'featured' => false,
                'variants' => [
                    ['sku' => 'ZARA-KAKI-32', 'name' => 'Be - W32', 'price' => 899000, 'qty' => 25],
                    ['sku' => 'ZARA-KAKI-34', 'name' => 'Be - W34', 'price' => 899000, 'qty' => 22],
                ],
            ],
            [
                'name' => 'Áo polo YODY Nam basic',
                'slug' => 'yody-ao-polo-nam-basic',
                'cover_image_url' => 'https://images.unsplash.com/photo-1586790170083-2f8ce7947947?w=600&h=600&fit=crop&q=80',
                'short_description' => 'Pique cotton, cổ bo.',
                'description' => 'Polo đi làm ngày hè hoặc golf nhẹ.',
                'category_slug' => 'ao-nam',
                'brand_slug' => 'yody',
                'base_price' => 399000,
                'cost_price' => 190000,
                'featured' => false,
                'variants' => [
                    ['sku' => 'YODY-POLO-WHT-L', 'name' => 'Trắng - L', 'price' => 399000, 'qty' => 44],
                    ['sku' => 'YODY-POLO-NAV-M', 'name' => 'Navy - M', 'price' => 399000, 'qty' => 42],
                ],
            ],
        ];
    }
}
