<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Address;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutService $checkoutService) {}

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

        return redirect()->route('checkout.index');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $cart = $user->cart()->with('items.productVariant.product.primaryImage', 'items.productVariant.product.coverImage', 'items.productVariant.inventory')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('home')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $stockErrors = $this->checkoutService->validateStock($cart);
        if (!empty($stockErrors)) {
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

        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Giỏ hàng trống.']);
        }

        $cart->load('items');
        $subtotal = $cart->items->sum(fn($item) => $item->price * $item->quantity);

        $result = $this->checkoutService->applyCoupon($request->coupon_code, $subtotal);

        return response()->json($result);
    }

    public function calculateShipping(Request $request)
    {
        $request->validate([
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'address_id'         => 'nullable|exists:addresses,id',
        ]);

        $shippingMethod = ShippingMethod::findOrFail($request->shipping_method_id);
        $province = null;

        if ($request->address_id) {
            $address = Address::find($request->address_id);
            $province = $address?->province;
        }

        $fee = $this->checkoutService->calculateShippingFee($shippingMethod, $province);

        return response()->json([
            'success'      => true,
            'shipping_fee' => $fee,
            'formatted'    => number_format($fee, 0, ',', '.') . '₫',
        ]);
    }

    public function placeOrder(CheckoutRequest $request)
    {
        $user = $request->user();
        $cart = $user->cart;

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('home')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $stockErrors = $this->checkoutService->validateStock($cart);
        if (!empty($stockErrors)) {
            return redirect()->route('checkout.index')->with('error', implode(' ', $stockErrors));
        }

        $address = Address::find($request->address_id);

        $order = $this->checkoutService->placeOrder(
            array_merge($request->validated(), [
                'province' => $address?->province,
            ]),
            $cart
        );

        return redirect()->route('checkout.success', $order)->with('success', 'Đặt hàng thành công!');
    }

    public function success(Request $request, $orderId)
    {
        $user = $request->user();
        $order = $user->orders()
            ->with(['items.productVariant.product', 'address', 'shippingMethod'])
            ->findOrFail($orderId);

        return view('shop.checkout-success', compact('order'));
    }
}
