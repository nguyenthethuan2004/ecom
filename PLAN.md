# Website Thương mại Điện tử B2C - Laravel 12

## Tổng quan

Xây dựng hệ thống thương mại điện tử B2C đầy đủ 16 module bằng Laravel 12 + Blade + MySQL, tích hợp VNPay/MoMo/COD, quản lý kho, thuế, doanh thu, lợi nhuận và SEO.

## Mục tiêu dự án

- Tích hợp hệ thống gợi ý thông minh để cá nhân hóa trải nghiệm. Bằng cách sử dụng các thuật toán gợi ý dựa trên dữ liệu hành vi người dùng, hệ thống sẽ đề xuất các sản phẩm phù hợp, chẳng hạn như gợi ý phụ kiện thể thao dựa trên lịch sử mua sắm hoặc danh sách yêu thích. Mục tiêu này không chỉ nâng cao sự hài lòng của khách hàng mà còn tăng tỷ lệ chuyển đổi và doanh thu, đồng thời tạo sự khác biệt so với các nền tảng thương mại điện tử khác.
- Thiết kế và xây dựng một trang web thương mại điện tử có tích hợp chatbot AI, với các chức năng như tư vấn sản phẩm, hỗ trợ trong việc mua sắm và chăm sóc khách hàng.

## Tổng quan kiến trúc

```mermaid
graph TB
    subgraph client [Client - Browser]
        Blade[Blade Templates + Tailwind CSS]
        AdminUI[Admin Dashboard]
    end

    subgraph laravel [Laravel 12]
        Routes[Routes - web.php / api.php]
        Middleware[Middleware - Auth / Admin / CORS]
        Controllers[Controllers]
        Services[Service Classes]
        Models[Eloquent Models]
        Events[Events / Listeners / Jobs]
    end

    subgraph db [Database]
        MySQL[(MySQL)]
    end

    subgraph ext [Dich vu ben ngoai]
        VNPay[VNPay]
        MoMo[MoMo]
        MailService[Mail - SMTP]
        FileStorage[File Storage]
    end

    Blade --> Routes
    AdminUI --> Routes
    Routes --> Middleware
    Middleware --> Controllers
    Controllers --> Services
    Services --> Models
    Models --> MySQL
    Services --> VNPay
    Services --> MoMo
    Events --> MailService
    Controllers --> FileStorage
```

## Công nghệ sử dụng

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Blade + Tailwind CSS + Alpine.js (interactive UI nhẹ)
- **Database:** MySQL 8+
- **Auth:** Laravel Breeze (Blade stack)
- **Payment:** VNPay SDK, MoMo API v2, COD
- **File upload:** Laravel Storage (local/S3)
- **Email:** Laravel Mail + Blade email templates
- **Search:** Laravel Scout + MySQL FULLTEXT (giai đoạn đầu)
- **PDF/Excel:** DomPDF + Laravel Excel (Maatwebsite)
- **Admin:** Tự build với Blade (hoặc Filament nếu muốn nhanh)
- **SEO:** artesaos/seotools package

## Cấu trúc thư mục Laravel

```
ecom/
├── app/
│   ├── Enums/              # OrderStatus, PaymentMethod, StockMovementType...
│   ├── Events/             # OrderPlaced, PaymentCompleted...
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/      # Admin controllers
│   │   │   ├── Auth/       # Login, Register (Breeze)
│   │   │   └── ...         # Shop controllers
│   │   ├── Middleware/
│   │   └── Requests/       # Form Request validation
│   ├── Listeners/          # SendOrderEmail, UpdateInventory...
│   ├── Models/             # Eloquent models
│   ├── Services/           # Business logic
│   │   ├── PaymentService.php
│   │   ├── Payment/        # VNPayGateway, MoMoGateway, CODGateway
│   │   ├── CartService.php
│   │   ├── OrderService.php
│   │   ├── TaxService.php
│   │   ├── ReportService.php
│   │   └── SeoService.php
│   ├── Observers/          # Model observers
│   └── Jobs/               # Queue jobs
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/
│   └── views/
│       ├── layouts/        # app.blade.php, admin.blade.php
│       ├── components/     # Blade components
│       ├── shop/           # Trang shop (home, product, cart, checkout...)
│       ├── admin/          # Trang admin (dashboard, products, orders...)
│       ├── auth/           # Login, register (Breeze)
│       └── emails/         # Email templates
├── routes/
│   ├── web.php             # Web routes
│   └── admin.php           # Admin routes (prefix: /admin)
└── public/
    └── uploads/            # Uploaded images
```

---

## 16 MODULE CHI TIẾT

---

### Module 1: Cấu hình Project

- Tạo project Laravel 12 mới (thay thế Spring Boot hiện tại)
- Cài đặt Laravel Breeze (Blade stack) cho auth
- Cài đặt Tailwind CSS + Alpine.js
- Cấu hình MySQL trong `.env`
- Cấu hình Mail, File Storage
- Tạo Admin middleware phân quyền
- Tạo base layout: `layouts/app.blade.php` (shop) và `layouts/admin.blade.php` (admin)

---

### Module 2: Quản lý Người dùng (User Management)

**Models:** `User`, `Address`

**Migration fields:**
- users: name, email, password, phone, role (enum: customer/admin/staff), avatar, is_active
- addresses: user_id, name, phone, province, district, ward, street, is_default

**Routes:**
- `GET /profile` - Xem profile
- `PUT /profile` - Cập nhật profile
- `GET /addresses` - Danh sách địa chỉ
- `POST /addresses` - Thêm địa chỉ
- `PUT /addresses/{id}` - Sửa địa chỉ
- `DELETE /addresses/{id}` - Xóa địa chỉ

**Breeze sẽ tự động tạo:** Login, Register, Forgot Password, Email Verification

---

### Module 3: Quản lý Danh mục (Category Management)

**Model:** `Category` (self-referencing)

**Migration:** name, slug, description, image, parent_id (nullable, FK to categories), sort_order, is_active

**Admin routes:**
- `GET /admin/categories` - Danh sách (tree view)
- `POST /admin/categories` - Thêm
- `PUT /admin/categories/{id}` - Sửa
- `DELETE /admin/categories/{id}` - Xóa

**Shop routes:**
- `GET /danh-muc/{slug}` - Xem sản phẩm theo danh mục

---

### Module 4: Quản lý Sản phẩm (Product Management)

**Models:** `Product`, `ProductVariant`, `ProductImage`, `ProductAttribute`, `Brand`

**Key migrations:**
- products: name, slug, description, brand_id, category_id, base_price, cost_price, is_active, featured
- product_variants: product_id, sku, name (e.g. "Đỏ / XL"), price, cost_price
- product_images: product_id, image_path, sort_order, is_primary
- product_attributes: product_id, name, value
- brands: name, slug, logo, is_active

**Relationships (Eloquent):**
```php
// Product.php
public function category() { return $this->belongsTo(Category::class); }
public function brand() { return $this->belongsTo(Brand::class); }
public function variants() { return $this->hasMany(ProductVariant::class); }
public function images() { return $this->hasMany(ProductImage::class); }
```

**Admin routes:** CRUD sản phẩm + upload nhiều ảnh + quản lý variant
**Shop routes:** `GET /san-pham/{slug}` - Chi tiết sản phẩm

---

### Module 5: Quản lý Kho hàng (Inventory)

**Models:** `Inventory`, `StockMovement`, `Supplier`

**Migrations:**
- inventories: product_variant_id (unique), quantity, low_stock_threshold
- stock_movements: inventory_id, type (enum: import/export/adjustment/return), quantity, note, user_id
- suppliers: name, email, phone, address, is_active

**Logic:**
- Khi nhập kho: tạo StockMovement(type=import) -> tăng inventory.quantity
- Khi đặt hàng: tạo StockMovement(type=export) -> giảm inventory.quantity
- Scheduled command kiểm tra low_stock -> gửi thông báo admin
- `php artisan inventory:check-low-stock` (Laravel Scheduler chạy hàng ngày)

---

### Module 6: Giỏ hàng (Shopping Cart)

**Models:** `Cart`, `CartItem`

**Migrations:**
- carts: user_id (nullable), session_id (nullable)
- cart_items: cart_id, product_variant_id, quantity, price

**Logic (CartService):**
- Guest: lưu cart theo session_id
- Logged in: lưu cart theo user_id
- Khi đăng nhập: merge session cart vào user cart
- Tự động tính tổng tiền, áp dụng coupon

**Routes:**
- `POST /cart/add` - Thêm vào giỏ
- `PUT /cart/update/{id}` - Cập nhật số lượng
- `DELETE /cart/remove/{id}` - Xóa khỏi giỏ
- `GET /cart` - Xem giỏ hàng

---

### Module 7: Quản lý Đơn hàng (Order Management)

**Models:** `Order`, `OrderItem`, `OrderStatusHistory`

**Migrations:**
- orders: order_number, user_id, address_id, subtotal, tax_amount, shipping_fee, discount_amount, total, coupon_id, payment_method, status (enum), note
- order_items: order_id, product_variant_id, product_name, variant_name, quantity, price, cost_price, tax_rate, tax_amount
- order_status_histories: order_id, from_status, to_status, note, user_id

**Order status flow:**

```mermaid
stateDiagram-v2
    [*] --> PENDING
    PENDING --> CONFIRMED
    PENDING --> CANCELLED
    CONFIRMED --> PROCESSING
    PROCESSING --> SHIPPING
    SHIPPING --> DELIVERED
    DELIVERED --> COMPLETED
    DELIVERED --> RETURN_REQUESTED
    RETURN_REQUESTED --> RETURNED
    RETURN_REQUESTED --> RETURN_REJECTED
    RETURNED --> REFUNDED
```

**Events:**
- `OrderPlaced` -> Listener: SendOrderEmail, DeductInventory, NotifyAdmin
- `OrderStatusChanged` -> Listener: SendStatusEmail

---

### Module 8: Thanh toán Online (Payment)

**Models:** `Payment`, `Refund`

**Migration:**
- payments: order_id, method (enum: vnpay/momo/cod), amount, transaction_id, status (pending/completed/failed/refunded), paid_at, raw_response
- refunds: payment_id, amount, reason, status, refunded_at

**Thiết kế:** Sử dụng **Strategy Pattern** cho đa cổng thanh toán

```php
interface PaymentGateway {
    public function createPaymentUrl(Order $order): string;
    public function handleCallback(Request $request): PaymentResult;
    public function refund(Payment $payment, float $amount): RefundResult;
}

class VNPayGateway implements PaymentGateway { ... }
class MoMoGateway implements PaymentGateway { ... }
class CODGateway implements PaymentGateway { ... }
```

```mermaid
classDiagram
    class PaymentGateway {
        <<interface>>
        +createPaymentUrl(order) string
        +handleCallback(request) PaymentResult
        +refund(payment, amount) RefundResult
    }

    class VNPayGateway {
        +createPaymentUrl(order)
        +handleCallback(request)
        +refund(payment, amount)
    }

    class MoMoGateway {
        +createPaymentUrl(order)
        +handleCallback(request)
        +refund(payment, amount)
    }

    class CODGateway {
        +createPaymentUrl(order)
        +handleCallback(request)
        +refund(payment, amount)
    }

    PaymentGateway <|.. VNPayGateway
    PaymentGateway <|.. MoMoGateway
    PaymentGateway <|.. CODGateway
```

**Routes:**
- `POST /checkout/pay` - Bắt đầu thanh toán -> redirect VNPay/MoMo
- `GET /payment/vnpay/callback` - VNPay trả về
- `GET /payment/momo/callback` - MoMo trả về
- `POST /admin/orders/{id}/confirm-cod` - Admin xác nhận COD

---

### Module 9: Thuế (Tax Management)

**Models:** `TaxConfig`

**Migration:** name, rate (decimal, e.g. 0.10 = 10%), category_id (nullable - null = áp dụng tất cả), is_active

**TaxService:**
```php
public function calculateTax(Product $product, float $price): float
{
    $taxConfig = TaxConfig::where('category_id', $product->category_id)
        ->orWhereNull('category_id')
        ->where('is_active', true)
        ->first();
    return $price * ($taxConfig->rate ?? 0);
}
```

**Tính năng:**
- Tự động tính thuế khi tạo order
- Lưu tax_rate và tax_amount vào từng OrderItem
- Báo cáo thuế theo kỳ (admin)

**Công thức:**
- `Giá bán = Giá gốc + (Giá gốc x Thuế suất)`
- Hoặc `Thuế = Giá bán đã bao gồm thuế - (Giá bán / (1 + Thuế suất))`

---

### Module 10: Doanh thu & Lợi nhuận (Revenue & Profit)

**ReportService:**
```php
public function getRevenue($from, $to) {
    return Order::whereBetween('created_at', [$from, $to])
        ->where('status', OrderStatus::COMPLETED)
        ->sum('total');
}

public function getProfit($from, $to) {
    $revenue = $this->getRevenue($from, $to);
    $cogs = OrderItem::whereHas('order', fn($q) =>
        $q->whereBetween('created_at', [$from, $to])
          ->where('status', OrderStatus::COMPLETED)
    )->sum(DB::raw('cost_price * quantity'));
    return $revenue - $cogs;
}
```

**Công thức lợi nhuận:**

```mermaid
graph LR
    Revenue[Doanh thu] --> GrossProfit[Loi nhuan gop]
    COGS[Gia von hang ban] --> GrossProfit
    GrossProfit --> NetProfit[Loi nhuan rong]
    Tax[Thue] --> NetProfit
    ShippingCost[Chi phi van chuyen] --> NetProfit
    OperatingCost[Chi phi van hanh] --> NetProfit
```

**Admin Dashboard:**
- Biểu đồ doanh thu theo ngày/tuần/tháng (Chart.js)
- Top 10 sản phẩm bán chạy
- Top khách hàng
- Tỷ lệ hủy đơn / trả hàng
- Xuất Excel (Maatwebsite/Laravel-Excel)
- Xuất PDF (barryvdh/laravel-dompdf)

---

### Module 11: SEO (Search Engine Optimization)

**Package:** `artesaos/seotools`

**Model:** `SeoMetadata` - seoable_type, seoable_id (polymorphic), title, description, keywords, og_image, canonical_url

**Tính năng:**
- Mỗi Product và Category có meta tags riêng
- Slug tự động từ name (Laravel `Str::slug()`)
- `GET /sitemap.xml` - Auto generate sitemap
- `GET /robots.txt`
- Schema.org JSON-LD cho Product (trong Blade)
- Open Graph tags trong `<head>`

---

### Module 12: Khuyến mãi & Mã giảm giá (Promotions)

**Models:** `Coupon`, `Promotion`

**Migrations:**
- coupons: code, type (percent/fixed), value, min_order_amount, max_uses, used_count, starts_at, expires_at, is_active
- promotions: name, type (flash_sale/buy_x_get_y/quantity_discount), config (JSON), starts_at, expires_at, is_active
- promotion_product: promotion_id, product_id, promotion_price

**Logic:**
- Validate coupon khi áp dụng vào cart
- Flash sale: hiển thị countdown timer (Alpine.js)
- Giảm giá theo số lượng: config JSON `{"min_qty": 5, "discount_percent": 10}`

---

### Module 13: Đánh giá & Bình luận (Reviews)

**Models:** `Review`, `ReviewImage`

**Migrations:**
- reviews: user_id, product_id, order_id, rating (1-5), comment, is_approved
- review_images: review_id, image_path

**Logic:** Chỉ cho phép review nếu user đã mua sản phẩm và order COMPLETED

---

### Module 14: Tìm kiếm & Lọc (Search & Filter)

**Cách làm:**
- Giai đoạn đầu: MySQL FULLTEXT index trên products.name + products.description
- Laravel Scout driver "database" (có sẵn, không cần Elasticsearch)
- Lọc theo: category, brand, price range, rating
- Sắp xếp: price_asc, price_desc, newest, best_selling, top_rated
- Autocomplete: AJAX với Alpine.js + `LIKE '%keyword%'`

**Route:** `GET /tim-kiem?q=ao+thun&category=1&min_price=100000&sort=newest`

---

### Module 15: Thông báo (Notifications)

**Sử dụng Laravel Notifications:**
- Email khi đặt hàng, thanh toán, giao hàng, hủy đơn
- Database notification cho admin (đơn mới, hết hàng)
- Hiển thị notification bell trên admin header
- `php artisan make:notification OrderPlacedNotification`

---

### Module 16: Vận chuyển (Shipping)

**Models:** `ShippingMethod`, `ShippingFee`

**Migrations:**
- shipping_methods: name (standard/express/pickup), description, is_active
- shipping_fees: shipping_method_id, province, fee

**Logic:** Tính phí theo phương thức + tỉnh/thành. Có thể mở rộng tích hợp GHN/GHTK API sau.

---

## Database Schema tổng quan

```mermaid
erDiagram
    User ||--o{ Address : has
    User ||--o{ Order : places
    User ||--o{ Review : writes
    User ||--o{ Cart : owns

    Category ||--o{ Product : contains
    Category ||--o{ Category : parent_child
    Category ||--o{ TaxConfig : taxed_by

    Brand ||--o{ Product : has
    Product ||--o{ ProductVariant : has
    Product ||--o{ ProductImage : has
    Product ||--o{ ProductAttribute : has
    Product ||--o{ Review : receives
    Product ||--o{ SeoMetadata : has

    ProductVariant ||--o{ CartItem : in
    ProductVariant ||--o{ OrderItem : in
    ProductVariant ||--|| Inventory : tracked_by
    Inventory ||--o{ StockMovement : logs
    Supplier ||--o{ StockMovement : supplies

    Cart ||--o{ CartItem : contains
    Order ||--o{ OrderItem : contains
    Order ||--o{ Payment : paid_by
    Order ||--o{ OrderStatusHistory : tracks
    Order ||--o{ Refund : refunded_by

    Coupon ||--o{ Order : applied_to
    Promotion ||--o{ Product : discounts

    ShippingMethod ||--o{ ShippingFee : has
    ShippingMethod ||--o{ Order : ships
```

---

## Tiến độ triển khai

> Cập nhật lần cuối: 22/03/2026

### ✅ Đã hoàn thành

| Module | Mô tả | Files tạo |
|--------|-------|-----------|
| ✅ Base Setup | Laravel 12 + Breeze + Tailwind CSS + Alpine.js + MySQL | `.env`, `app.php`, `AdminMiddleware`, Enums (4 files) |
| ✅ Layout Admin | Sidebar + Topbar + Flash messages | `layouts/admin.blade.php`, `partials/sidebar.blade.php`, `partials/topbar.blade.php` |
| ✅ Dashboard | Stats (đơn hàng, doanh thu), chart 30 ngày, top sản phẩm | `DashboardController`, `admin/dashboard/index.blade.php` |
| ✅ Danh mục | CRUD danh mục sản phẩm, hỗ trợ cây phân cấp | `CategoryController`, `Category` model, migrations, views CRUD |
| ✅ Thương hiệu | CRUD brand, upload logo | `BrandController`, `Brand` model, migrations, views CRUD |
| ✅ Sản phẩm | CRUD sản phẩm + variant + ảnh, lọc theo danh mục/trạng thái | `ProductController`, `Product/Variant/Image/Attribute` models, views CRUD |
| ✅ Kho hàng | Quản lý tồn kho, nhà cung cấp, cảnh báo sắp hết hàng | `InventoryController`, `Inventory/StockMovement/Supplier` models, views |
| ✅ Đơn hàng | Danh sách đơn, lọc theo trạng thái, xem chi tiết, cập nhật trạng thái | `OrderController`, `Order/OrderItem/OrderStatusHistory` models, views |
| ✅ Khuyến mãi | Mã giảm giá (fixed/percent), CRUD coupon | `CouponController`, `Coupon` model, views CRUD |
| ✅ Thuế | Cấu hình thuế suất VAT, áp dụng theo danh mục | `TaxController`, `TaxConfig` model, views CRUD |
| ✅ Vận chuyển | Phương thức vận chuyển, phí theo tỉnh/thành | `ShippingController`, `ShippingMethod/ShippingFee` models, views |
| ✅ Báo cáo | Doanh thu & lợi nhuận, COGS, top sản phẩm, top khách hàng | `ReportController`, views với date range filter |
| ✅ Người dùng | Danh sách users, lọc theo role, khóa/mở tài khoản | `UserController`, views |
| ✅ Đánh giá | Duyệt/từ chối review, lọc theo sao/trạng thái | `ReviewController`, `Review/ReviewImage` models, views |
| ✅ Database | 27 bảng migration, foreign keys đúng thứ tự | `database/migrations/*.php` |
| ✅ Routes | 60+ admin routes có middleware `auth` + `admin` | `routes/web.php` |

### 🔄 Đang phát triển (Admin Panel)

| Module | Trạng thái | Ghi chú |
|--------|-----------|---------|
| 🔄 Upload ảnh | Chưa | Sản phẩm/Brand cần tích hợp Storage upload |
| 🔄 SEO Module | Chưa | SeoMetadata model đã có migration, chưa có views |
| 🔄 Promotions | Chưa | Model `Promotion` có migration, chưa có CRUD admin views |

### 📋 Cần làm (Shop Frontend)

| Module | Ưu tiên | Ghi chú |
|--------|---------|---------|
| 🔲 Trang chủ Shop | Cao | `GET /` - hero, danh mục, sản phẩm nổi bật |
| 🔲 Trang danh sách sản phẩm | Cao | `GET /san-pham`, filter, search, pagination |
| 🔲 Trang chi tiết sản phẩm | Cao | `GET /san-pham/{slug}` + review + variant chọn |
| 🔲 Giỏ hàng | Cao | Cart CRUD (Alpine.js / AJAX) |
| 🔲 Checkout | Cao | Địa chỉ, phương thức thanh toán, áp mã giảm |
| 🔲 Thanh toán | Cao | VNPay, MoMo callback, COD |
| 🔲 Trang cá nhân | Trung | Profile, địa chỉ, lịch sử đơn hàng |
| 🔲 SEO pages | Thấp | meta tags, sitemap, robots.txt |
| 🔲 Email notifications | Thấp | Xác nhận đơn hàng, cập nhật trạng thái |

---

## Thứ tự triển khai (Phases)

### Phase 1 ✅ HOÀN THÀNH: Nền tảng + Admin Panel

- Tạo project Laravel 12, cài Breeze, Tailwind, MySQL
- 14 module Admin (Dashboard, Category, Brand, Product, Inventory, Order, Coupon, Tax, Shipping, Report, User, Review)
- Middleware phân quyền Admin
- Database 27 bảng, migrations

### Phase 2 🔄 TIẾP THEO: Shop Frontend

- Module 6: Cart (session-based hoặc DB)
- Module 7: Order + Checkout flow
- Module 9: Tax tính tự động
- Blade views: trang chủ, danh mục, chi tiết sản phẩm, giỏ hàng, checkout

### Phase 3: Thanh toán & Kinh doanh

- Module 8: Payment (VNPay, MoMo, COD)
- Upload ảnh (Laravel Storage)
- Module 12: Promotion (áp dụng khi checkout)

### Phase 4: Hoàn thiện

- Module 11: SEO (SeoMetadata, artesaos/seotools)
- Module 13: Reviews (viết + duyệt)
- Module 14: Search & Filter nâng cao
- Module 15: Email Notifications
- Seeder data mẫu, testing toàn bộ
