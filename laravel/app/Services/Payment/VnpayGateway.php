<?php

namespace App\Services\Payment;

use Illuminate\Http\Request;

final class VnpayGateway
{
    public function buildPaymentUrl(
        string $orderNumber,
        int $amountVnd,
        string $orderInfo,
        string $ipAddress,
    ): string {
        $config = config('payment.vnpay');
        $tmn = $config['tmn_code'];
        $secret = $config['hash_secret'];
        $returnUrl = $config['return_url'] ?: url('/thanh-toan/vnpay/return');
        $ipnUrl = $config['ipn_url'] ?: url('/thanh-toan/vnpay/ipn');
        $payUrl = rtrim($config['payment_url'], '?');

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_Command' => 'pay',
            'vnp_TmnCode' => $tmn,
            'vnp_Amount' => $amountVnd * 100,
            'vnp_CurrCode' => 'VND',
            'vnp_TxnRef' => $orderNumber,
            'vnp_OrderInfo' => $this->truncate($orderInfo, 255),
            'vnp_OrderType' => 'other',
            'vnp_Locale' => 'vn',
            'vnp_ReturnUrl' => $returnUrl,
            'vnp_IpnUrl' => $ipnUrl,
            'vnp_IpAddr' => $ipAddress,
            'vnp_CreateDate' => now()->timezone('Asia/Ho_Chi_Minh')->format('YmdHis'),
        ];

        ksort($inputData);
        $hashData = '';
        foreach ($inputData as $key => $value) {
            $hashData .= $key.'='.$value.'&';
        }
        $hashData = rtrim($hashData, '&');
        $secureHash = hash_hmac('sha512', $hashData, $secret);

        $query = http_build_query(array_merge($inputData, ['vnp_SecureHash' => $secureHash]), '', '&', PHP_QUERY_RFC3986);

        return $payUrl.'?'.$query;
    }

    /**
     * @param  array<string, string>  $params
     */
    public function verifySecureHash(array $params): bool
    {
        $secureHash = $params['vnp_SecureHash'] ?? '';
        if ($secureHash === '') {
            return false;
        }

        unset($params['vnp_SecureHash'], $params['vnp_SecureHashType']);
        ksort($params);
        $hashData = '';
        foreach ($params as $key => $value) {
            $hashData .= $key.'='.$value.'&';
        }
        $hashData = rtrim($hashData, '&');
        $expected = hash_hmac('sha512', $hashData, config('payment.vnpay.hash_secret'));

        return hash_equals($expected, $secureHash);
    }

    /**
     * @return array<string, string>
     */
    public function extractVnpParams(Request $request): array
    {
        $out = [];
        foreach ($request->all() as $key => $value) {
            if (is_string($key) && str_starts_with($key, 'vnp_') && is_scalar($value)) {
                $out[$key] = (string) $value;
            }
        }

        return $out;
    }

    public function isPaymentSuccess(array $vnpParams): bool
    {
        return ($vnpParams['vnp_ResponseCode'] ?? '') === '00'
            && ($vnpParams['vnp_TransactionStatus'] ?? '') === '00';
    }

    private function truncate(string $text, int $max): string
    {
        return mb_strlen($text) > $max ? mb_substr($text, 0, $max) : $text;
    }
}
