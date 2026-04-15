<?php

namespace Tests\Unit;

use App\Services\Payment\VnpayGateway;
use Illuminate\Http\Request;
use Tests\TestCase;

class VnpayGatewayTest extends TestCase
{
    public function test_verify_secure_hash_accepts_valid_signature(): void
    {
        config(['payment.vnpay.hash_secret' => 'test-secret']);

        $params = [
            'vnp_Amount' => '10000000',
            'vnp_Command' => 'pay',
            'vnp_CurrCode' => 'VND',
            'vnp_ResponseCode' => '00',
            'vnp_TmnCode' => 'TMN',
            'vnp_TransactionNo' => '123',
            'vnp_TransactionStatus' => '00',
            'vnp_TxnRef' => 'ORD-TEST',
        ];

        ksort($params);
        $hashData = '';
        foreach ($params as $key => $value) {
            $hashData .= $key.'='.$value.'&';
        }
        $hashData = rtrim($hashData, '&');
        $params['vnp_SecureHash'] = hash_hmac('sha512', $hashData, 'test-secret');

        $gateway = new VnpayGateway;

        $this->assertTrue($gateway->verifySecureHash($params));
        $this->assertTrue($gateway->isPaymentSuccess($params));
    }

    public function test_extract_vnp_params_filters_keys(): void
    {
        $gateway = new VnpayGateway;
        $request = Request::create('/ipn', 'GET', [
            'foo' => 'bar',
            'vnp_TxnRef' => 'X',
            'vnp_Amount' => '100',
        ]);

        $this->assertSame(
            ['vnp_TxnRef' => 'X', 'vnp_Amount' => '100'],
            $gateway->extractVnpParams($request)
        );
    }
}
