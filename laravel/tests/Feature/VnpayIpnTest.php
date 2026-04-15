<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Cần extension PHP `pdo_sqlite` (hoặc đổi DB test trong `phpunit.xml`).
 *
 * @requires extension pdo_sqlite
 */
class VnpayIpnTest extends TestCase
{
    use RefreshDatabase;

    private function signVnpParams(array $params, string $secret): array
    {
        ksort($params);
        $hashData = '';
        foreach ($params as $key => $value) {
            $hashData .= $key.'='.$value.'&';
        }
        $hashData = rtrim($hashData, '&');
        $params['vnp_SecureHash'] = hash_hmac('sha512', $hashData, $secret);

        return $params;
    }

    public function test_vnpay_ipn_is_idempotent(): void
    {
        config(['payment.vnpay.hash_secret' => 'unit-test-secret']);

        $user = User::factory()->create();

        $order = Order::create([
            'user_id' => $user->id,
            'subtotal' => 100000,
            'tax_amount' => 0,
            'shipping_fee' => 0,
            'discount_amount' => 0,
            'total' => 100000,
            'payment_method' => PaymentMethod::VNPAY,
            'status' => OrderStatus::AWAITING_PAYMENT,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'method' => PaymentMethod::VNPAY,
            'amount' => $order->total,
            'status' => 'pending',
        ]);

        $base = [
            'vnp_Amount' => '10000000',
            'vnp_Command' => 'pay',
            'vnp_CurrCode' => 'VND',
            'vnp_ResponseCode' => '00',
            'vnp_TmnCode' => 'TMN',
            'vnp_TransactionNo' => '999888',
            'vnp_TransactionStatus' => '00',
            'vnp_TxnRef' => $order->order_number,
        ];

        $query = $this->signVnpParams($base, 'unit-test-secret');

        $this->getJson(route('payment.vnpay.ipn', $query))
            ->assertOk()
            ->assertJson(['RspCode' => '00']);

        $order->refresh();
        $this->assertSame(OrderStatus::CONFIRMED, $order->status);
        $this->assertSame('completed', $order->payment->fresh()->status);

        $this->getJson(route('payment.vnpay.ipn', $query))
            ->assertOk()
            ->assertJson(['RspCode' => '00']);

        $this->assertSame('completed', $order->payment->fresh()->status);
    }
}
