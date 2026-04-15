<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Http\Requests\CheckoutRequest;
use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\UserItemEvent;
use App\Services\CheckoutService;
use App\Services\Payment\PaymentService;
use App\Services\RecommendationClientService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private CheckoutService $checkoutService,
        private RecommendationClientService $recommendationService,
        private PaymentService $paymentService,
    ) {}

    public function buyNow(Request $request, string $slug)
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ], [
            'variant_id.required' => 'Vui lòng chọn phân loại sản phẩm.',
            'quantity.required' => 'Vui lòng chọn số lượng.',
            'quantity.min' => 'Số lượng tối thiểu là 1.',
            'quantity.max' => 'Số lượng tối đa là 99.',
        ]);

        $product = Product::active()
            ->where('slug', $slug)
            ->with(['variants' => fn ($q) => $q->active()->with('inventory')])
            ->firstOrFail();

        $variant = $product->variants->firstWhere('id', (int) $data['variant_id']);
        if (! $variant) {
            return redirect()->back()->with('error', 'Phân loại đã chọn không hợp lệ.');
        }

        if ($variant->stock < (int) $data['quantity']) {
            return redirect()->back()->with('error', "Sản phẩm chỉ còn {$variant->stock} trong kho.");
        }

        $user = $request->user();
        $cart = $user->cart()->firstOrCreate(
            ['user_id' => $user->id],
            ['session_id' => $request->session()->getId()]
        );

        // "Mua ngay": thay toàn bộ giỏ hiện tại bằng đúng sản phẩm đang mua.
        $cart->items()->delete();
        $cart->items()->create([
            'product_variant_id' => $variant->id,
            'quantity' => (int) $data['quantity'],
            'price' => $variant->price,
        ]);

        UserItemEvent::create([
            'user_id' => $user->id,
            'session_id' => $request->session()->getId(),
            'product_id' => $product->id,
            'event_type' => 'add_to_cart',
            'weight' => 3,
            'meta_json' => ['source' => 'buy_now', 'quantity' => (int) $data['quantity']],
            'occurred_at' => now(),
        ]);

        $this->recommendationService->invalidateHomeCache($user->id, $request->session()->getId());

        return redirect()->route('checkout.index');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $cart = $user->cart()->with('items.productVariant.product.primaryImage', 'items.productVariant.product.coverImage', 'items.productVariant.inventory')->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('home')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $stockErrors = $this->checkoutService->validateStock($cart);
        if (! empty($stockErrors)) {
            return redirect()->back()->with('error', implode(' ', $stockErrors));
        }

        $addresses = $user->addresses()->orderByDesc('is_default')->get();
        $checkoutData = $this->checkoutService->getCheckoutData($cart);

        return view('shop.checkout', array_merge($checkoutData, [
            'addresses' => $addresses,
        ]));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string|max:50']);

        $user = $request->user();
        $cart = $user->cart;

        if (! $cart) {
            return response()->json(['success' => false, 'message' => 'Giỏ hàng trống.']);
        }

        $cart->load('items');
        $subtotal = $cart->items->sum(fn ($item) => $item->price * $item->quantity);

        $result = $this->checkoutService->applyCoupon($request->coupon_code, $subtotal);

        return response()->json($result);
    }

    public function calculateShipping(Request $request)
    {
        $request->validate([
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'address_id' => 'nullable|exists:addresses,id',
        ]);

        $shippingMethod = ShippingMethod::findOrFail($request->shipping_method_id);
        $province = null;

        if ($request->address_id) {
            $address = Address::find($request->address_id);
            $province = $address?->province;
        }

        $fee = $this->checkoutService->calculateShippingFee($shippingMethod, $province);

        return response()->json([
            'success' => true,
            'shipping_fee' => $fee,
            'formatted' => number_format($fee, 0, ',', '.').'₫',
        ]);
    }

    public function placeOrder(CheckoutRequest $request)
    {
        $user = $request->user();
        $cart = $user->cart;

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('home')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $stockErrors = $this->checkoutService->validateStock($cart);
        if (! empty($stockErrors)) {
            return redirect()->route('checkout.index')->with('error', implode(' ', $stockErrors));
        }

        $address = Address::find($request->address_id);

        $order = $this->checkoutService->placeOrder(
            array_merge($request->validated(), [
                'province' => $address?->province,
            ]),
            $cart
        );

        $this->recommendationService->invalidateHomeCache($user->id, $request->session()->getId());

        $method = PaymentMethod::from($request->validated()['payment_method']);

        if ($method->isCod()) {
            return redirect()->route('checkout.success', $order)
                ->with('success', 'Đặt hàng thành công!');
        }

        $order->load('payment');

        try {
            return match ($method) {
                PaymentMethod::VNPAY => redirect()->away(
                    $this->paymentService->vnpayPaymentUrl($order, $order->payment, $request->ip())
                ),
                PaymentMethod::MOMO => redirect()->away(
                    $this->paymentService->momoPayUrl($order, $order->payment)
                ),
                PaymentMethod::SEPAY => view('shop.payment.sepay-checkout', array_merge(
                    $this->paymentService->sepayCheckout($order),
                    ['order' => $order]
                )),
                default => redirect()->route('checkout.success', $order)
                    ->with('error', 'Phương thức thanh toán không hợp lệ.'),
            };
        } catch (Throwable $e) {
            Log::warning('checkout.redirect_gateway_failed', [
                'order_number' => $order->order_number,
                'payment_method' => $method->value,
                'message' => $e->getMessage(),
            ]);

            return redirect()->route('checkout.success', $order)
                ->with('warning', 'Đơn hàng đã được tạo nhưng không thể mở cổng thanh toán. Vui lòng xem đơn trong tài khoản hoặc liên hệ hỗ trợ.');
        }
    }

    public function success(Request $request, $orderId)
    {
        $user = $request->user();
        $order = $user->orders()
            ->with(['items.productVariant.product', 'address', 'shippingMethod', 'payment'])
            ->findOrFail($orderId);

        // Giữ cờ để lần vào trang chủ sau đó vẫn hiện banner xanh (flash chỉ sống 1 request).
        if ($request->session()->has('success')) {
            $request->session()->put('pending_home_purchase_success', $order->order_number);
        }

        return view('shop.checkout-success', compact('order'));
    }

    /**
     * Mở lại cổng thanh toán khi đơn vẫn chờ thanh toán (sau khi hủy / back từ VNPay, MoMo, SePay).
     */
    public function retryPayment(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('payment');

        if ($order->status !== OrderStatus::AWAITING_PAYMENT) {
            return redirect()->route('checkout.success', $order)
                ->with('error', 'Đơn này không còn ở trạng thái chờ thanh toán.');
        }

        $payment = $order->payment;
        if (! $payment || $payment->status !== 'pending') {
            return redirect()->route('checkout.success', $order)
                ->with('error', 'Thanh toán cho đơn này đã được cập nhật.');
        }

        $method = $order->payment_method;

        try {
            return match ($method) {
                PaymentMethod::VNPAY => redirect()->away(
                    $this->paymentService->vnpayPaymentUrl($order, $payment, $request->ip())
                ),
                PaymentMethod::MOMO => redirect()->away(
                    $this->paymentService->momoPayUrl($order, $payment)
                ),
                PaymentMethod::SEPAY => view('shop.payment.sepay-checkout', array_merge(
                    $this->paymentService->sepayCheckout($order),
                    ['order' => $order]
                )),
                default => redirect()->route('checkout.success', $order)
                    ->with('error', 'Phương thức thanh toán không hỗ trợ thanh toán lại online.'),
            };
        } catch (Throwable $e) {
            Log::warning('checkout.retry_payment_failed', [
                'order_number' => $order->order_number,
                'payment_method' => $method->value,
                'message' => $e->getMessage(),
            ]);

            return redirect()->route('checkout.success', $order)
                ->with('error', 'Không mở được cổng thanh toán. Thử lại sau hoặc liên hệ hỗ trợ.');
        }
    }
}
