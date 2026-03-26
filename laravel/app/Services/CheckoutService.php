<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\StockMovementType;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\ShippingMethod;
use App\Models\TaxConfig;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function getCheckoutData(Cart $cart): array
    {
        $cart->load('items.productVariant.product.primaryImage', 'items.productVariant.product.coverImage', 'items.productVariant.inventory');

        $subtotal = $cart->items->sum(fn($item) => $item->price * $item->quantity);
        $shippingMethods = ShippingMethod::active()->get();

        return [
            'cart'            => $cart,
            'subtotal'        => $subtotal,
            'shippingMethods' => $shippingMethods,
            'paymentMethods'  => PaymentMethod::cases(),
        ];
    }

    public function calculateShippingFee(ShippingMethod $shippingMethod, ?string $province = null): float
    {
        if ($province) {
            return $shippingMethod->getFeeForProvince($province);
        }

        return (float) $shippingMethod->base_fee;
    }

    public function calculateTax(Cart $cart): float
    {
        $totalTax = 0;

        foreach ($cart->items as $item) {
            $categoryId = $item->productVariant->product->category_id;
            $taxConfig = TaxConfig::where('category_id', $categoryId)
                ->where('is_active', true)
                ->first();

            if ($taxConfig) {
                $totalTax += $item->price * $item->quantity * $taxConfig->rate;
            }
        }

        return round($totalTax, 2);
    }

    public function applyCoupon(string $code, float $subtotal): array
    {
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return ['success' => false, 'message' => 'Mã giảm giá không tồn tại.'];
        }

        if (!$coupon->isValid($subtotal)) {
            if (!$coupon->is_active) {
                return ['success' => false, 'message' => 'Mã giảm giá không còn hoạt động.'];
            }
            if ($coupon->expires_at && now()->gt($coupon->expires_at)) {
                return ['success' => false, 'message' => 'Mã giảm giá đã hết hạn.'];
            }
            if ($coupon->max_uses && $coupon->used_count >= $coupon->max_uses) {
                return ['success' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng.'];
            }
            if ($subtotal < $coupon->min_order_amount) {
                return [
                    'success' => false,
                    'message' => 'Đơn hàng tối thiểu ' . number_format($coupon->min_order_amount, 0, ',', '.') . '₫ để sử dụng mã này.',
                ];
            }
        }

        $discount = $coupon->calculateDiscount($subtotal);

        return [
            'success'   => true,
            'coupon'    => $coupon,
            'discount'  => $discount,
            'message'   => 'Áp dụng mã giảm giá thành công! Giảm ' . number_format($discount, 0, ',', '.') . '₫',
        ];
    }

    public function placeOrder(array $data, Cart $cart): Order
    {
        return DB::transaction(function () use ($data, $cart) {
            $cart->load('items.productVariant.product.category', 'items.productVariant.inventory');

            $subtotal = $cart->items->sum(fn($item) => $item->price * $item->quantity);

            $shippingMethod = ShippingMethod::findOrFail($data['shipping_method_id']);
            $shippingFee = $this->calculateShippingFee($shippingMethod, $data['province'] ?? null);

            $taxAmount = $this->calculateTax($cart);

            $discountAmount = 0;
            $couponId = null;
            if (!empty($data['coupon_code'])) {
                $result = $this->applyCoupon($data['coupon_code'], $subtotal);
                if ($result['success']) {
                    $discountAmount = $result['discount'];
                    $couponId = $result['coupon']->id;
                    $result['coupon']->increment('used_count');
                }
            }

            $total = $subtotal + $taxAmount + $shippingFee - $discountAmount;

            $order = Order::create([
                'user_id'            => $cart->user_id,
                'address_id'         => $data['address_id'],
                'coupon_id'          => $couponId,
                'shipping_method_id' => $data['shipping_method_id'],
                'subtotal'           => $subtotal,
                'tax_amount'         => $taxAmount,
                'shipping_fee'       => $shippingFee,
                'discount_amount'    => $discountAmount,
                'total'              => $total,
                'payment_method'     => $data['payment_method'],
                'status'             => OrderStatus::PENDING,
                'note'               => $data['note'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $variant = $item->productVariant;
                $product = $variant->product;

                $taxRate = 0;
                $itemTax = 0;
                $taxConfig = TaxConfig::where('category_id', $product->category_id)
                    ->where('is_active', true)
                    ->first();
                if ($taxConfig) {
                    $taxRate = $taxConfig->rate;
                    $itemTax = $item->price * $item->quantity * $taxRate;
                }

                $order->items()->create([
                    'product_variant_id' => $variant->id,
                    'product_name'       => $product->name,
                    'variant_name'       => $variant->name,
                    'sku'                => $variant->sku,
                    'quantity'           => $item->quantity,
                    'price'              => $item->price,
                    'cost_price'         => $variant->cost_price,
                    'tax_rate'           => $taxRate,
                    'tax_amount'         => round($itemTax, 2),
                ]);

                $this->decrementStock($variant, $item->quantity);
            }

            $cart->items()->delete();
            $cart->delete();

            return $order;
        });
    }

    private function decrementStock($variant, int $quantity): void
    {
        $inventory = $variant->inventory;
        if (!$inventory) {
            return;
        }

        $inventory->decrement('quantity', $quantity);

        $inventory->stockMovements()->create([
            'user_id'  => $variant->product->user_id ?? null,
            'type'     => StockMovementType::EXPORT,
            'quantity' => -$quantity,
            'note'     => 'Xuất kho theo đơn hàng',
        ]);
    }

    public function validateStock(Cart $cart): array
    {
        $errors = [];
        $cart->load('items.productVariant.inventory', 'items.productVariant.product');

        foreach ($cart->items as $item) {
            $variant = $item->productVariant;
            $stock = $variant->stock;

            if ($stock < $item->quantity) {
                $errors[] = "{$variant->product->name} ({$variant->name}) chỉ còn {$stock} sản phẩm trong kho.";
            }
        }

        return $errors;
    }
}
