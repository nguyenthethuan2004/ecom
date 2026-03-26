<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SimulateOrders extends Command
{
    protected $signature = 'orders:simulate
                            {--interval=15 : Khoảng cách giữa mỗi đơn (giây)}
                            {--count=0 : Số đơn tối đa (0 = chạy liên tục)}';

    protected $description = 'Tự động tạo đơn hàng ngẫu nhiên theo chu kỳ (demo)';

    private const VAT_RATE = 0.10;

    public function handle(): int
    {
        $interval = max(1, (int) $this->option('interval'));
        $maxCount = (int) $this->option('count');

        $variants = ProductVariant::with('product', 'inventory')->where('is_active', true)->get();
        $customers = User::where('role', 'customer')->where('is_active', true)->get();
        $shippingMethods = ShippingMethod::where('is_active', true)->get();
        $coupons = Coupon::where('is_active', true)->get();

        if ($variants->isEmpty() || $customers->isEmpty() || $shippingMethods->isEmpty()) {
            $this->error('Thiếu dữ liệu (variants/customers/shipping). Chạy php artisan db:seed trước.');
            return self::FAILURE;
        }

        $payments = PaymentMethod::cases();
        $statuses = [
            OrderStatus::PENDING,
            OrderStatus::PENDING,
            OrderStatus::CONFIRMED,
            OrderStatus::PROCESSING,
            OrderStatus::COMPLETED,
            OrderStatus::COMPLETED,
            OrderStatus::COMPLETED,
            OrderStatus::SHIPPING,
        ];

        $this->info("Bắt đầu tạo đơn hàng mỗi {$interval}s" . ($maxCount > 0 ? " (tối đa {$maxCount} đơn)" : ' (Ctrl+C để dừng)'));
        $this->newLine();

        $created = 0;

        while (true) {
            try {
                $order = $this->createRandomOrder($variants, $customers, $shippingMethods, $coupons, $payments, $statuses);
                $created++;

                $this->line(sprintf(
                    '  <fg=green>✓</> #%d <fg=cyan>%s</> | %s | %s | <fg=yellow>%s</>',
                    $created,
                    $order->order_number,
                    $order->user->name,
                    $order->payment_method->label(),
                    number_format($order->total, 0, ',', '.') . '₫'
                ));

                if ($maxCount > 0 && $created >= $maxCount) {
                    $this->newLine();
                    $this->info("Đã tạo {$created} đơn. Kết thúc.");
                    break;
                }
            } catch (\Throwable $e) {
                $this->error("  ✗ Lỗi: {$e->getMessage()}");
            }

            sleep($interval);
        }

        return self::SUCCESS;
    }

    private function createRandomOrder($variants, $customers, $shippingMethods, $coupons, $payments, $statuses): Order
    {
        return DB::transaction(function () use ($variants, $customers, $shippingMethods, $coupons, $payments, $statuses) {
            $customer = $customers->random();
            $address = $customer->addresses()->first();

            if (!$address) {
                $address = Address::create([
                    'user_id'  => $customer->id,
                    'name'     => $customer->name,
                    'phone'    => $customer->phone ?? '0900000000',
                    'province' => collect(['TP.HCM', 'Hà Nội', 'Đà Nẵng', 'Cần Thơ'])->random(),
                    'district' => 'Quận ' . random_int(1, 12),
                    'ward'     => 'Phường ' . random_int(1, 15),
                    'street'   => random_int(1, 200) . ' Nguyễn Văn Linh',
                    'is_default' => true,
                ]);
            }

            $shipping = $shippingMethods->random();
            $paymentMethod = $payments[array_rand($payments)];
            $status = $statuses[array_rand($statuses)];

            $lineCount = random_int(1, min(4, $variants->count()));
            $pickedVariants = $variants->random($lineCount);

            $subtotal = 0;
            $taxSum = 0;
            $lines = [];

            foreach ($pickedVariants as $variant) {
                $qty = random_int(1, 3);
                $price = (float) $variant->price;
                $lineSub = round($price * $qty, 2);
                $lineTax = round($lineSub * self::VAT_RATE, 2);
                $subtotal += $lineSub;
                $taxSum += $lineTax;
                $lines[] = compact('variant', 'qty', 'price', 'lineTax');
            }

            $subtotal = round($subtotal, 2);
            $taxSum = round($taxSum, 2);
            $shippingFee = (float) $shipping->base_fee;

            $discount = 0;
            $couponId = null;
            if (random_int(1, 100) <= 20 && $coupons->isNotEmpty()) {
                $coupon = $coupons->random();
                if ($coupon->isValid($subtotal)) {
                    $discount = $coupon->calculateDiscount($subtotal);
                    $couponId = $coupon->id;
                }
            }

            $total = round(max(0, $subtotal + $taxSum + $shippingFee - $discount), 2);

            $order = Order::create([
                'user_id'            => $customer->id,
                'address_id'         => $address->id,
                'coupon_id'          => $couponId,
                'shipping_method_id' => $shipping->id,
                'subtotal'           => $subtotal,
                'tax_amount'         => $taxSum,
                'shipping_fee'       => $shippingFee,
                'discount_amount'    => $discount,
                'total'              => $total,
                'payment_method'     => $paymentMethod,
                'status'             => $status,
                'note'               => null,
            ]);

            foreach ($lines as $line) {
                $v = $line['variant'];
                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_variant_id' => $v->id,
                    'product_name'       => $v->product->name,
                    'variant_name'       => $v->name,
                    'sku'                => $v->sku,
                    'quantity'           => $line['qty'],
                    'price'              => $line['price'],
                    'cost_price'         => $v->cost_price,
                    'tax_rate'           => self::VAT_RATE,
                    'tax_amount'         => $line['lineTax'],
                ]);
            }

            OrderStatusHistory::create([
                'order_id'    => $order->id,
                'user_id'     => $customer->id,
                'from_status' => null,
                'to_status'   => $status->value,
                'note'        => 'Đặt hàng tự động (demo)',
            ]);

            $isPaid = in_array($status, [
                OrderStatus::CONFIRMED,
                OrderStatus::PROCESSING,
                OrderStatus::SHIPPING,
                OrderStatus::DELIVERED,
                OrderStatus::COMPLETED,
            ]);

            if ($paymentMethod === PaymentMethod::COD) {
                $isPaid = in_array($status, [OrderStatus::DELIVERED, OrderStatus::COMPLETED]);
            }

            $pStatus = $isPaid ? 'completed' : 'pending';
            $txnId = null;
            if ($paymentMethod !== PaymentMethod::COD && $pStatus === 'completed') {
                $prefix = $paymentMethod === PaymentMethod::VNPAY ? 'VNP' : 'MOMO';
                $txnId = $prefix . '-' . strtoupper(substr(md5($order->order_number . now()->timestamp), 0, 12));
            }

            Payment::create([
                'order_id'       => $order->id,
                'method'         => $paymentMethod,
                'amount'         => $total,
                'transaction_id' => $txnId,
                'status'         => $pStatus,
                'paid_at'        => $isPaid ? now() : null,
                'raw_response'   => $txnId ? ['txn_id' => $txnId, 'response_code' => '00'] : null,
            ]);

            $order->load('user');
            return $order;
        });
    }
}
