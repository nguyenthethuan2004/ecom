<?php

return [
    'vnpay' => [
        'enabled' => filter_var(env('VNPAY_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'sandbox' => filter_var(env('VNPAY_SANDBOX', true), FILTER_VALIDATE_BOOLEAN),
        'tmn_code' => env('VNPAY_TMN_CODE', ''),
        'hash_secret' => env('VNPAY_HASH_SECRET', ''),
        'payment_url' => env('VNPAY_PAYMENT_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
        'return_url' => env('VNPAY_RETURN_URL', ''),
        'ipn_url' => env('VNPAY_IPN_URL', ''),
    ],
    'momo' => [
        'enabled' => filter_var(env('MOMO_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'sandbox' => filter_var(env('MOMO_SANDBOX', true), FILTER_VALIDATE_BOOLEAN),
        'partner_code' => env('MOMO_PARTNER_CODE', ''),
        'access_key' => env('MOMO_ACCESS_KEY', ''),
        'secret_key' => env('MOMO_SECRET_KEY', ''),
        'endpoint' => env('MOMO_ENDPOINT', 'https://test-payment.momo.vn/v2/gateway/api/create'),
        'redirect_url' => env('MOMO_REDIRECT_URL', ''),
        'ipn_url' => env('MOMO_IPN_URL', ''),
    ],
    'sepay' => [
        'enabled' => filter_var(env('SEPAY_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'sandbox' => filter_var(env('SEPAY_SANDBOX', true), FILTER_VALIDATE_BOOLEAN),
        'merchant_id' => env('SEPAY_MERCHANT_ID', ''),
        'secret_key' => env('SEPAY_SECRET_KEY', ''),
        'ipn_secret_header' => filter_var(env('SEPAY_IPN_SECRET_HEADER', true), FILTER_VALIDATE_BOOLEAN),
        'success_url' => env('SEPAY_SUCCESS_URL', ''),
        'error_url' => env('SEPAY_ERROR_URL', ''),
        'cancel_url' => env('SEPAY_CANCEL_URL', ''),
        'payment_method' => env('SEPAY_PAYMENT_METHOD', 'BANK_TRANSFER'),
    ],
];
