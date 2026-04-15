<?php

namespace App\Http\Controllers;

use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaymentWebhookController extends Controller
{
    public function __construct(
        private PaymentService $paymentService,
    ) {}

    public function vnpayIpn(Request $request): JsonResponse
    {
        return $this->paymentService->vnpayIpn($request);
    }

    public function vnpayReturn(Request $request): JsonResponse|RedirectResponse
    {
        return $this->paymentService->vnpayReturn($request);
    }

    public function momoIpn(Request $request): Response
    {
        return $this->paymentService->momoIpn($request);
    }

    public function momoReturn(Request $request): RedirectResponse
    {
        return $this->paymentService->momoReturn($request);
    }

    public function sepayIpn(Request $request): JsonResponse
    {
        return $this->paymentService->sepayIpn($request);
    }

    public function sepayReturn(Request $request): RedirectResponse
    {
        return $this->paymentService->sepayReturn($request);
    }
}
