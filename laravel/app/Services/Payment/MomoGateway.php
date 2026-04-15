<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;
use RuntimeException;

final class MomoGateway
{
    public function createPayUrl(
        string $orderId,
        int $amountVnd,
        string $orderInfo,
        string $requestId,
    ): string {
        $c = config('payment.momo');
        $partnerCode = $c['partner_code'];
        $accessKey = $c['access_key'];
        $secretKey = $c['secret_key'];
        $redirectUrl = $c['redirect_url'] ?: url('/thanh-toan/momo/return');
        $ipnUrl = $c['ipn_url'] ?: url('/thanh-toan/momo/ipn');
        $amount = (string) $amountVnd;
        $extraData = '';
        $requestType = 'captureWallet';
        $orderInfoSafe = $this->truncate($orderInfo, 255);

        $rawHash = 'accessKey='.$accessKey
            .'&amount='.$amount
            .'&extraData='.$extraData
            .'&ipnUrl='.$ipnUrl
            .'&orderId='.$orderId
            .'&orderInfo='.$orderInfoSafe
            .'&partnerCode='.$partnerCode
            .'&redirectUrl='.$redirectUrl
            .'&requestId='.$requestId
            .'&requestType='.$requestType;
        $signature = hash_hmac('sha256', $rawHash, $secretKey);

        $body = [
            'partnerCode' => $partnerCode,
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfoSafe,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature,
            'lang' => 'vi',
        ];

        $response = Http::timeout(30)->asJson()->post($c['endpoint'], $body);
        if (! $response->successful()) {
            throw new RuntimeException('MoMo API lỗi HTTP: '.$response->status());
        }

        $json = $response->json();
        if (($json['resultCode'] ?? -1) !== 0 || empty($json['payUrl'])) {
            throw new RuntimeException('MoMo tạo giao dịch thất bại: '.($json['message'] ?? 'unknown'));
        }

        return (string) $json['payUrl'];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function verifyIpnSignature(array $data): bool
    {
        $signature = (string) ($data['signature'] ?? '');
        if ($signature === '') {
            return false;
        }

        $c = config('payment.momo');
        $accessKey = $c['access_key'];
        $secretKey = $c['secret_key'];

        $amount = (string) ($data['amount'] ?? '');
        $extraData = (string) ($data['extraData'] ?? '');
        $message = (string) ($data['message'] ?? '');
        $orderId = (string) ($data['orderId'] ?? '');
        $orderInfo = (string) ($data['orderInfo'] ?? '');
        $orderType = (string) ($data['orderType'] ?? '');
        $partnerCode = (string) ($data['partnerCode'] ?? '');
        $payType = (string) ($data['payType'] ?? '');
        $requestId = (string) ($data['requestId'] ?? '');
        $responseTime = (string) ($data['responseTime'] ?? '');
        $resultCode = (string) ($data['resultCode'] ?? '');
        $transId = (string) ($data['transId'] ?? '');

        $rawHash = 'accessKey='.$accessKey
            .'&amount='.$amount
            .'&extraData='.$extraData
            .'&message='.$message
            .'&orderId='.$orderId
            .'&orderInfo='.$orderInfo
            .'&orderType='.$orderType
            .'&partnerCode='.$partnerCode
            .'&payType='.$payType
            .'&requestId='.$requestId
            .'&responseTime='.$responseTime
            .'&resultCode='.$resultCode
            .'&transId='.$transId;

        $expected = hash_hmac('sha256', $rawHash, $secretKey);

        return hash_equals($expected, $signature);
    }

    public function isIpnSuccess(array $data): bool
    {
        return (int) ($data['resultCode'] ?? -1) === 0;
    }

    private function truncate(string $text, int $max): string
    {
        return mb_strlen($text) > $max ? mb_substr($text, 0, $max) : $text;
    }
}
