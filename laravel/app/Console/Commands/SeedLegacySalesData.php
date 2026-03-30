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
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:seed-legacy-sales-data {--from-year= : Start year (inclusive). Default: currentYear-5} {--to-year= : End year (inclusive). Default: currentYear-1} {--orders-per-month=35 : Avg completed orders per month} {--tx-prefix=LEGACY : Prefix for payment.transaction_id} {--dry-run : Do not write, only show preview} {--force : Ignore safety confirmations}')]
#[Description('Generate legacy COMPLETED orders/payments/status history for reports (quarter/year).')]
class SeedLegacySalesData extends Command
{
    private const VAT_RATE = 0.10;

    public function handle(): int
    {
        $ordersPerMonth = max(1, (int) $this->option('orders-per-month'));
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');
        $txPrefix = (string) ($this->option('tx-prefix') ?: 'LEGACY');

        $thisYear = now()->year;
        $fromYear = (int) ($this->option('from-year') ?: ($thisYear - 5));
        $toYear = (int) ($this->option('to-year') ?: ($thisYear - 1));

        if ($fromYear > $toYear) {
            $this->error('from-year phải <= to-year');
            return self::FAILURE;
        }
        if ($toYear >= $thisYear) {
            $this->error('to-year phải nhỏ hơn năm hiện tại để tránh làm bẩn báo cáo năm nay.');
            return self::FAILURE;
        }

        $customers = User::query()->where('role', 'customer')->get();
        $admin = User::query()->where('role', 'admin')->first();
        $variants = ProductVariant::query()->with('product')->get();
        $std = ShippingMethod::query()->where('code', 'standard')->first();
        $express = ShippingMethod::query()->where('code', 'express')->first();
        $coupons = Coupon::query()->where('is_active', true)->get();

        if ($customers->isEmpty() || ! $admin || $variants->isEmpty()) {
            $this->error('Thiếu dữ liệu nền (users/admin/variants). Hãy chạy DemoDataSeeder trước.');
            return self::FAILURE;
        }

        $addressesByUserId = Address::query()
            ->orderBy('id')
            ->get()
            ->groupBy('user_id');

        $addressFallback = Address::query()->orderBy('id')->first();
        if (! $addressFallback) {
            $this->error('Không có address nào. Hãy seed addresses trước.');
            return self::FAILURE;
        }

        $months = [];
        for ($y = $fromYear; $y <= $toYear; $y++) {
            for ($m = 1; $m <= 12; $m++) {
                $months[] = [$y, $m];
            }
        }

        $previewTotal = count($months) * $ordersPerMonth;
        $this->info("Sẽ tạo khoảng {$previewTotal} đơn COMPLETED phân bổ từ {$fromYear}-01 đến {$toYear}-12");

        if (! $force && ! $dryRun) {
            if (! $this->confirm('Tiếp tục ghi dữ liệu vào DB?')) {
                $this->warn('Đã hủy.');
                return self::SUCCESS;
            }
        }

        if ($dryRun) {
            $this->line('Dry-run: không ghi DB.');
            return self::SUCCESS;
        }

        $paymentMethods = [PaymentMethod::COD, PaymentMethod::MOMO, PaymentMethod::VNPAY];

        DB::transaction(function () use ($months, $ordersPerMonth, $customers, $admin, $variants, $std, $express, $coupons, $addressesByUserId, $addressFallback, $paymentMethods, $txPrefix) {
            $bar = $this->output->createProgressBar(count($months));
            $bar->start();

            foreach ($months as [$year, $month]) {
                $count = max(1, (int) round($ordersPerMonth * (random_int(80, 120) / 100)));

                for ($i = 0; $i < $count; $i++) {
                    /** @var User $user */
                    $user = $customers->random();
                    $addr = $addressesByUserId->get($user->id)?->first() ?? $addressFallback;
                    $shipping = ($express && random_int(0, 1) === 1) ? $express : $std;

                    $lineCount = random_int(1, min(4, $variants->count()));
                    $picked = $variants->shuffle()->take($lineCount);

                    $lines = [];
                    foreach ($picked as $v) {
                        $lines[] = [$v, random_int(1, 3)];
                    }

                    $coupon = null;
                    if ($coupons->isNotEmpty() && random_int(1, 100) <= 18) {
                        $coupon = $coupons->random();
                    }

                    $placedAt = Carbon::create($year, $month, random_int(1, 28), 0, 0, 0)
                        ->setTimezone(config('app.timezone'))
                        ->startOfDay()
                        ->addMinutes(random_int(9 * 60, 21 * 60 + 45));

                    $paymentMethod = $paymentMethods[array_rand($paymentMethods)];

                    $this->createOrderWithTotals(
                        $user,
                        $addr,
                        $shipping,
                        $lines,
                        $coupon,
                        OrderStatus::COMPLETED,
                        $paymentMethod,
                        null,
                        $admin,
                        $placedAt,
                        $txPrefix
                    );
                }

                $bar->advance();
            }

            $bar->finish();
        });

        $this->newLine();
        $this->info('Seed legacy sales data: DONE');

        return self::SUCCESS;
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
        Carbon $placedAt,
        string $txPrefix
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

        // IMPORTANT: Order::$fillable does not include created_at/updated_at.
        // Use query builder to force historical timestamps.
        $orderUpdatedAt = $placedAt->copy()->addMinutes(random_int(30, 180));
        DB::table('orders')->where('id', $order->id)->update([
            'created_at' => $placedAt,
            'updated_at' => $orderUpdatedAt,
        ]);

        foreach ($prepared as [$variant, $qty, $price, $lineTax]) {
            $item = OrderItem::create([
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

            DB::table('order_items')->where('id', $item->id)->update([
                'created_at' => $placedAt,
                'updated_at' => $placedAt,
            ]);
        }

        $history = OrderStatusHistory::create([
            'order_id' => $order->id,
            'user_id' => $actor->id,
            'from_status' => null,
            'to_status' => $status->value,
            'note' => 'Seed legacy order',
        ]);

        DB::table('order_status_histories')->where('id', $history->id)->update([
            'created_at' => $placedAt,
            'updated_at' => $placedAt,
        ]);

        $this->seedPayment($order, $payment, $placedAt, $txPrefix);
    }

    private function seedPayment(Order $order, PaymentMethod $method, Carbon $placedAt, string $txPrefix): void
    {
        $paidAt = $placedAt->copy()->addMinutes(random_int(5, 180));

        $payment = Payment::create([
            'order_id' => $order->id,
            'method' => $method->value,
            'amount' => $order->total,
            'status' => 'completed',
            'transaction_id' => strtoupper($txPrefix.random_int(100000, 999999)),
            'paid_at' => $paidAt,
        ]);

        DB::table('payments')->where('id', $payment->id)->update([
            'created_at' => $paidAt,
            'updated_at' => $paidAt,
        ]);
    }

    private function computeCouponDiscount(?Coupon $coupon, float $subtotal): float
    {
        if (! $coupon) {
            return 0.0;
        }

        if ((float) $coupon->min_order_amount > 0 && $subtotal < (float) $coupon->min_order_amount) {
            return 0.0;
        }

        if ($coupon->type === 'fixed') {
            return min((float) $coupon->value, $subtotal);
        }

        $raw = $subtotal * ((float) $coupon->value / 100);

        if ($coupon->max_discount_amount !== null) {
            $raw = min($raw, (float) $coupon->max_discount_amount);
        }

        return round(min($raw, $subtotal), 2);
    }
}
