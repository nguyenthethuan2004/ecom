<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Log;
use SePay\Builders\CheckoutBuilder;
use SePay\SePayClient;

final class SepayGateway
{
    public function client(): SePayClient
    {
        $c = config('payment.sepay');
        $env = filter_var($c['sandbox'], FILTER_VALIDATE_BOOLEAN)
            ? SePayClient::ENVIRONMENT_SANDBOX
            : SePayClient::ENVIRONMENT_PRODUCTION;

        return new SePayClient(
            (string) $c['merchant_id'],
            (string) $c['secret_key'],
            $env
        );
    }

    /**
     * @return array{html: string, actionUrl: string}
     */
    public function buildCheckoutForm(
        string $orderNumber,
        int $amountVnd,
        string $description,
    ): array {
        $c = config('payment.sepay');
        $baseReturn = url('/thanh-toan/sepay/return');
        $orderQuery = fn (string $base) => $base.(str_contains($base, '?') ? '&' : '?').'order='.rawurlencode($orderNumber);

        $successUrl = $c['success_url'] ? $orderQuery((string) $c['success_url']) : $orderQuery($baseReturn);
        $errorUrl = $c['error_url'] ? $orderQuery((string) $c['error_url']) : $orderQuery($baseReturn);
        $cancelUrl = $c['cancel_url'] ? $orderQuery((string) $c['cancel_url']) : $orderQuery($baseReturn);
        $paymentMethod = (string) $c['payment_method'];

        $checkoutData = CheckoutBuilder::make()
            ->paymentMethod($paymentMethod)
            ->currency('VND')
            ->orderInvoiceNumber($orderNumber)
            ->orderAmount($amountVnd)
            ->operation('PURCHASE')
            ->orderDescription($this->truncate($description, 500))
            ->successUrl($successUrl)
            ->errorUrl($errorUrl)
            ->cancelUrl($cancelUrl)
            ->build();

        $client = $this->client();
        $env = filter_var($c['sandbox'], FILTER_VALIDATE_BOOLEAN) ? 'sandbox' : 'production';

        Log::info('sepay.checkout.init', [
            'order_number' => $orderNumber,
            'amount' => $amountVnd,
            'environment' => $env,
            'payment_method' => $paymentMethod,
        ]);

        $html = $client->checkout()->generateFormHtml($checkoutData, $env);
        $actionUrl = $client->checkout()->getCheckoutUrl($env);

        return ['html' => $html, 'actionUrl' => $actionUrl];
    }

    private function truncate(string $text, int $max): string
    {
        return mb_strlen($text) > $max ? mb_substr($text, 0, $max) : $text;
    }
}
