<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AiChatSettingController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FinancialPeriodInputController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\TaxController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Api\ChatHistoryController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// IPN / webhook thanh toán (không CSRF, không auth)
Route::get('/thanh-toan/vnpay/ipn', [PaymentWebhookController::class, 'vnpayIpn'])->name('payment.vnpay.ipn');
Route::post('/thanh-toan/momo/ipn', [PaymentWebhookController::class, 'momoIpn'])->name('payment.momo.ipn');
Route::post('/thanh-toan/sepay/ipn', [PaymentWebhookController::class, 'sepayIpn'])->name('payment.sepay.ipn');

// Shop Frontend
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/san-pham', [ShopController::class, 'products'])->name('shop.products');
Route::get('/san-pham/{slug}', [ShopController::class, 'productDetail'])->name('shop.product');
Route::get('/danh-muc/{slug}', [ShopController::class, 'category'])->name('shop.category');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/don-hang/{order}', [ProfileController::class, 'showOrder'])->name('profile.orders.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/address', [ProfileController::class, 'storeAddress'])->name('profile.address.store');
    Route::post('/profile/address/{address}/default', [ProfileController::class, 'setDefaultAddress'])->name('profile.address.default');
    Route::delete('/profile/address/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.address.destroy');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cart
    Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/gio-hang', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/gio-hang/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/gio-hang/{item}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout
    Route::post('/san-pham/{slug}/mua-ngay', [CheckoutController::class, 'buyNow'])->name('checkout.buy-now');
    Route::get('/thanh-toan', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/thanh-toan/dat-hang', [CheckoutController::class, 'placeOrder'])->name('checkout.place-order');
    Route::post('/thanh-toan/coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.apply-coupon');
    Route::post('/thanh-toan/shipping', [CheckoutController::class, 'calculateShipping'])->name('checkout.calculate-shipping');
    Route::get('/thanh-toan/thanh-cong/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/thanh-toan/thanh-toan-lai/{order}', [CheckoutController::class, 'retryPayment'])->name('checkout.retry-payment');

    Route::get('/thanh-toan/vnpay/return', [PaymentWebhookController::class, 'vnpayReturn'])->name('payment.vnpay.return');
    Route::get('/thanh-toan/momo/return', [PaymentWebhookController::class, 'momoReturn'])->name('payment.momo.return');
    Route::get('/thanh-toan/sepay/return', [PaymentWebhookController::class, 'sepayReturn'])->name('payment.sepay.return');

    // Chat history (đăng nhập)
    Route::get('/api/chat/history', [ChatHistoryController::class, 'latest'])->name('chat.history.latest');
});

// Admin Routes
Route::middleware(['auth', 'admin', 'admin.activity'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Categories
    Route::resource('categories', CategoryController::class);

    // Brands
    Route::resource('brands', BrandController::class);

    // Products
    Route::resource('products', ProductController::class);

    // Inventory - Suppliers (đặt trước route có {inventory} để tránh conflict)
    Route::get('inventory/suppliers', [InventoryController::class, 'suppliers'])->name('inventory.suppliers');
    Route::post('inventory/suppliers', [InventoryController::class, 'storeSupplier'])->name('inventory.suppliers.store');
    Route::get('inventory/suppliers/{supplier}/edit', [InventoryController::class, 'editSupplier'])->name('inventory.suppliers.edit');
    Route::put('inventory/suppliers/{supplier}', [InventoryController::class, 'updateSupplier'])->name('inventory.suppliers.update');
    Route::delete('inventory/suppliers/{supplier}', [InventoryController::class, 'destroySupplier'])->name('inventory.suppliers.destroy');

    // Inventory
    Route::get('inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('inventory/{inventory}', [InventoryController::class, 'show'])->name('inventory.show');
    Route::post('inventory/{inventory}/stock', [InventoryController::class, 'addStock'])->name('inventory.add-stock');
    Route::post('inventory/{inventory}/stock/export', [InventoryController::class, 'addStock'])->name('inventory.export-stock');

    // Orders
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

    // Coupons
    Route::resource('coupons', CouponController::class);

    // Taxes
    Route::get('taxes', [TaxController::class, 'index'])->name('taxes.index');
    Route::get('taxes/create', [TaxController::class, 'create'])->name('taxes.create');
    Route::post('taxes', [TaxController::class, 'store'])->name('taxes.store');
    Route::get('taxes/{tax}/edit', [TaxController::class, 'edit'])->name('taxes.edit');
    Route::put('taxes/{tax}', [TaxController::class, 'update'])->name('taxes.update');
    Route::delete('taxes/{tax}', [TaxController::class, 'destroy'])->name('taxes.destroy');

    // Shipping
    Route::get('shipping', [ShippingController::class, 'index'])->name('shipping.index');
    Route::post('shipping', [ShippingController::class, 'store'])->name('shipping.store');
    Route::put('shipping/{shipping}', [ShippingController::class, 'update'])->name('shipping.update');
    Route::delete('shipping/{shipping}', [ShippingController::class, 'destroy'])->name('shipping.destroy');
    Route::post('shipping/{shipping}/fees', [ShippingController::class, 'storeFee'])->name('shipping.fees.store');
    Route::put('shipping/{shipping}/fees/{fee}', [ShippingController::class, 'updateFee'])->name('shipping.fees.update');
    Route::delete('shipping/{shipping}/fees/{fee}', [ShippingController::class, 'destroyFee'])->name('shipping.fees.destroy');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    // Menus
    Route::resource('menus', MenuController::class)->except(['show']);

    // AI Chatbox
    Route::get('ai-chat', [AiChatSettingController::class, 'index'])->name('ai-chat.index');
    Route::put('ai-chat', [AiChatSettingController::class, 'update'])->name('ai-chat.update');

    // Financial inputs (VAT đầu vào & chi phí theo kỳ) cho report
    Route::put('reports/financial-input', [FinancialPeriodInputController::class, 'update'])
        ->name('reports.financial-input.update');

    // Users
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::post('users/{user}/role', [UserController::class, 'updateRole'])->name('users.update-role');

    // Reviews
    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('reviews/{review}/reject', [ReviewController::class, 'reject'])->name('reviews.reject');
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Activity logs (Theo dõi)
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('activity-logs/{log}', [ActivityLogController::class, 'show'])->name('activity-logs.show');
});

require __DIR__.'/auth.php';
