---
name: laravel-ecom-conventions
description: >-
  Laravel ecommerce project coding conventions, architecture patterns, and best
  practices. Use when writing any code in this Laravel ecommerce project, when
  the user asks about project structure, coding standards, or how to implement
  a feature following the project conventions.
---

# Laravel Ecommerce Conventions

## Architecture

This project uses a **Service Layer** architecture:

```
Request -> Route -> Middleware -> Controller -> Service -> Model -> Database
                                     |
                                  FormRequest (validation)
                                     |
                                  Blade View (response)
```

- **Controller**: Thin, handles HTTP concerns only (receive request, call service, return view/redirect)
- **Service**: Business logic, calculations, complex queries
- **Model**: Eloquent relationships, scopes, accessors, casts
- **FormRequest**: Validation rules and authorization

## When to Use a Service

Create a Service class when:
- Logic involves multiple models
- Logic will be reused across controllers
- Complex calculations (tax, shipping, revenue)
- External API calls (payment gateways)

Skip Service when:
- Simple CRUD with no extra logic
- Controller action is straightforward

## Directory Structure

```
app/
├── Enums/                    # PHP 8.1 backed enums
│   ├── OrderStatus.php
│   ├── PaymentMethod.php
│   └── StockMovementType.php
├── Events/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/            # Admin panel controllers
│   │   └── Shop/             # Public shop controllers (or root namespace)
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Requests/
│       └── Admin/            # Admin form requests
├── Listeners/
├── Models/
├── Observers/
├── Services/
│   └── Payment/              # Payment gateway implementations
├── Jobs/
└── Console/
    └── Commands/             # Artisan commands (inventory check, reports)
```

## Enum Pattern

Use PHP 8.1 backed enums for all status/type fields:

```php
namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case PROCESSING = 'processing';
    case SHIPPING = 'shipping';
    case DELIVERED = 'delivered';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case RETURN_REQUESTED = 'return_requested';
    case RETURNED = 'returned';
    case REFUNDED = 'refunded';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Chờ xác nhận',
            self::CONFIRMED => 'Đã xác nhận',
            self::PROCESSING => 'Đang xử lý',
            self::SHIPPING => 'Đang giao hàng',
            self::DELIVERED => 'Đã giao',
            self::COMPLETED => 'Hoàn thành',
            self::CANCELLED => 'Đã hủy',
            self::RETURN_REQUESTED => 'Yêu cầu trả hàng',
            self::RETURNED => 'Đã trả hàng',
            self::REFUNDED => 'Đã hoàn tiền',
        };
    }
}
```

Cast in Model: `protected $casts = ['status' => OrderStatus::class];`

## Money Handling

- Store money as `decimal(12,2)` in database
- Cast to `'decimal:2'` in Model
- Format for display: `number_format($price, 0, ',', '.')` + `₫`
- Helper example: `formatMoney(150000)` -> `"150.000₫"`
- All prices in VND (Vietnamese Dong), no currency conversion needed

## Route Conventions

**Admin routes** - prefix `/admin`, middleware `['auth', 'admin']`, name prefix `admin.`:
```php
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', Admin\ProductController::class);
    Route::resource('categories', Admin\CategoryController::class);
    Route::resource('orders', Admin\OrderController::class)->only(['index', 'show', 'update']);
});
```

**Shop routes** - Use Vietnamese SEO-friendly URLs:
```php
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/san-pham/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/danh-muc/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/tim-kiem', [SearchController::class, 'index'])->name('search');
Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::get('/thanh-toan', [CheckoutController::class, 'index'])->name('checkout.index');
```

## Blade Conventions

- Admin views: extend `layouts.admin`
- Shop views: extend `layouts.app`
- Use Blade components for reusable UI (`<x-product-card>`, `<x-price>`)
- Use `@section('title', 'Page Title')` for page titles
- Use `{{ }}` for escaped output, `{!! !!}` only for trusted HTML (descriptions)
- Flash messages: `session('success')`, `session('error')`

## Database Conventions

- Tables: plural snake_case (`products`, `order_items`)
- Pivot tables: singular alphabetical (`category_product`, `promotion_product`)
- Foreign keys: `{singular_table}_id` (`category_id`, `user_id`)
- Boolean columns: prefix with `is_` (`is_active`, `is_featured`)
- Timestamps: always include `$table->timestamps()`
- Soft deletes: only on critical data (`orders`, `users`)

## Error Handling

Use `abort()` for HTTP errors and custom exceptions for business logic:

```php
// In controller
abort_if(!$product->is_active, 404);

// In service - throw business exception
if ($inventory->quantity < $requestedQty) {
    throw new InsufficientStockException($product, $requestedQty, $inventory->quantity);
}
```

## Response Patterns

**Admin actions** - Always redirect with flash message:
```php
return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được tạo.');
```

**Shop pages** - Return view with data:
```php
return view('shop.products.show', compact('product', 'relatedProducts'));
```

**AJAX** (Alpine.js) - Return JSON:
```php
return response()->json(['success' => true, 'cart_count' => $count]);
```
