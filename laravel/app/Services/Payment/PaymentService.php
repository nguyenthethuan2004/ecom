<?php

namespace App\Services\Payment;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Models\Payment;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class PaymentService
{
    public function __construct(
        private VnpayGateway $vnpay,
        private MomoGateway $momo,
        private SepayGateway $sepay,
        private CheckoutService $checkoutService,
    ) {}

    public function vnpayPaymentUrl(Order $order, Payment $payment, string $ip): string
    {
        $amount = (int) round((float) $order->total);

        return $this->vnpay->buildPaymentUrl(
            $order->order_number,
            $amount,
            'Thanh toan don hang '.$order->order_number,
            $ip,
        );
    }

    public function momoPayUrl(Order $order, Payment $payment): string
    {
        $amount = (int) round((float) $order->total);

        return $this->momo->createPayUrl(
            $order->order_number,
            $amount,
            'Thanh toan don hang '.$order->order_number,
            Str::uuid()->toString(),
        );
    }

    /**
     * @return array{html: string, actionUrl: string}
     */
    public function sepayCheckout(Order $order): array
    {
        $amount = (int) round((float) $order->total);

        return $this->sepay->buildCheckoutForm(
            $order->order_number,
            $amount,
            'Thanh toan don hang '.$order->order_number,
        );
    }

    public function vnpayIpn(Request $request): JsonResponse
    {
        $params = $this->vnpay->extractVnpParams($request);
        if (! $this->vnpay->verifySecureHash($params)) {
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid signature']);
        }

        $orderNumber = $params['vnp_TxnRef'] ?? '';
        $order = Order::with('payment')->where('order_number', $orderNumber)->first();
        if (! $order || ! $order->payment || $order->payment_method !== PaymentMethod::VNPAY) {
            return response()->json(['RspCode' => '01', 'Message' => 'Order not found']);
        }

        $expectedAmount = (int) round((float) $order->total) * 100;
        $gotAmount = (int) ($params['vnp_Amount'] ?? 0);
        if ($gotAmount !== $expectedAmount) {
            return response()->json(['RspCode' => '04', 'Message' => 'Invalid amount']);
        }

        if ($this->vnpay->isPaymentSuccess($params)) {
            $txnId = (string) ($params['vnp_TransactionNo'] ?? '');
            $this->markPaymentSuccess($order, $order->payment, $txnId, $params);
        } else {
            $this->markPaymentFailed($order->payment, $params);
        }

        return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success']);
    }

    public function vnpayReturn(Request $request): JsonResponse|RedirectResponse
    {
        $params = $this->vnpay->extractVnpParams($request);
        $txnRef = (string) ($params['vnp_TxnRef'] ?? $request->input('vnp_TxnRef', ''));

        if (! $this->vnpay->verifySecureHash($params)) {
            if ($txnRef !== '') {
                $order = Order::where('order_number', $txnRef)
                    ->where('user_id', Auth::id())
                    ->first();
                if ($order) {
                    return redirect()->route('checkout.success', $order)
                        ->with('error', 'Không xác thực được kết quả từ VNPay. Nếu tiền đã trừ, giữ mã đơn và liên hệ hỗ trợ.');
                }
            }

            return redirect()->route('checkout.index')->with('error', 'Tham số thanh toán không hợp lệ.');
        }

        $order = Order::where('order_number', $params['vnp_TxnRef'] ?? '')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($this->vnpay->isPaymentSuccess($params)) {
            return redirect()->route('checkout.success', $order)
                ->with('success', 'Đã thanh toán. Hệ thống sẽ cập nhật trạng thái qua IPN.');
        }

        return redirect()->route('checkout.success', $order)
            ->with('warning', 'Bạn đã quay lại đơn hàng. Giao dịch chưa hoàn tất hoặc đã hủy — có thể bấm Thử thanh toán lại bên dưới.');
    }

    public function momoIpn(Request $request): Response
    {
        $data = $request->json()->all();
        if ($data === []) {
            $data = $request->all();
        }
        if (! $this->momo->verifyIpnSignature($data)) {
            return response()->noContent(400);
        }

        $orderId = (string) ($data['orderId'] ?? '');
        $order = Order::with('payment')->where('order_number', $orderId)->first();
        if (! $order || ! $order->payment || $order->payment_method !== PaymentMethod::MOMO) {
            return response()->noContent(404);
        }

        $expected = (int) round((float) $order->total);
        $got = (int) ($data['amount'] ?? -1);
        if ($got !== $expected) {
            return response()->noContent(400);
        }

        if ($this->momo->isIpnSuccess($data)) {
            $txnId = (string) ($data['transId'] ?? '');
            $this->markPaymentSuccess($order, $order->payment, $txnId, $data);
        } else {
            $this->markPaymentFailed($order->payment, $data);
        }

        return response()->noContent(204);
    }

    public function momoReturn(Request $request): RedirectResponse
    {
        $data = $request->all();
        if (! $this->momo->verifyIpnSignature($data)) {
            return redirect()->route('checkout.index')->with('error', 'Tham số MoMo không hợp lệ.');
        }

        $order = Order::where('order_number', $data['orderId'] ?? '')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($this->momo->isIpnSuccess($data)) {
            return redirect()->route('checkout.success', $order)
                ->with('success', 'Đã thanh toán qua MoMo.');
        }

        return redirect()->route('checkout.success', $order)
            ->with('warning', 'Bạn đã quay lại đơn hàng. Giao dịch MoMo chưa hoàn tất — có thể thử thanh toán lại.');
    }

    public function sepayIpn(Request $request): JsonResponse
    {
        if (config('payment.sepay.ipn_secret_header')) {
            $header = $request->header('X-Secret-Key');
            if ($header === null || ! hash_equals((string) config('payment.sepay.secret_key'), (string) $header)) {
                Log::warning('sepay.ipn.unauthorized', [
                    'reason' => 'missing_or_invalid_secret_header',
                    'ip' => $request->ip(),
                ]);

                return response()->json(['error' => 'Unauthorized'], 401);
            }
        }

        $payload = $request->json()->all();
        $invoice = (string) data_get($payload, 'order.order_invoice_number');
        $order = Order::with('payment')->where('order_number', $invoice)->first();

        if (! $order || ! $order->payment || $order->payment_method !== PaymentMethod::SEPAY) {
            return response()->json(['success' => true], 200);
        }

        $expected = round((float) $order->total, 2);
        $got = round((float) data_get($payload, 'order.order_amount', 0), 2);
        if (abs($expected - $got) > 0.01) {
            return response()->json(['success' => false, 'message' => 'amount mismatch'], 200);
        }

        $type = (string) ($payload['notification_type'] ?? '');
        $orderStatus = (string) data_get($payload, 'order.order_status');
        $txStatus = (string) data_get($payload, 'transaction.transaction_status');
        $txId = (string) data_get($payload, 'transaction.transaction_id', '');

        Log::info('sepay.ipn.received', [
            'order_number' => $invoice,
            'notification_type' => $type,
            'order_status' => $orderStatus,
            'transaction_status' => $txStatus,
            'transaction_id' => $txId,
        ]);

        if ($type === 'ORDER_PAID' && $orderStatus === 'CAPTURED' && $txStatus === 'APPROVED') {
            $txnId = (string) data_get($payload, 'transaction.transaction_id', data_get($payload, 'order.id', ''));
            $this->markPaymentSuccess($order, $order->payment, $txnId, $payload);
            Log::info('sepay.ipn.marked_success', [
                'order_number' => $invoice,
                'payment_id' => $order->payment->id,
                'transaction_id' => $txnId,
            ]);
        }

        return response()->json(['success' => true], 200);
    }

    public function sepayReturn(Request $request): RedirectResponse
    {
        $orderNumber = (string) $request->query('order', '');
        if ($orderNumber === '') {
            return redirect()->route('profile.edit', ['tab' => 'orders'])
                ->with('warning', 'Đã trả về từ cổng thanh toán nhưng không có mã đơn. Vui lòng xem mục Đơn hàng.');
        }

        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->first();

        if (! $order) {
            return redirect()->route('profile.edit', ['tab' => 'orders'])
                ->with('error', 'Không tìm thấy đơn hàng tương ứng.');
        }

        return redirect()->route('checkout.success', $order)
            ->with('warning', 'Bạn đã quay lại trang đơn hàng. Nếu chưa hoàn tất thanh toán, bạn có thể bấm Thử thanh toán lại.');
    }

    /**
     * @param  array<string, mixed>  $raw
     */
    private function markPaymentSuccess(Order $order, Payment $payment, string $transactionId, array $raw): void
    {
        DB::transaction(function () use ($order, $payment, $transactionId, $raw) {
            /** @var Payment|null $p */
            $p = Payment::query()->lockForUpdate()->find($payment->id);
            if ($p === null) {
                return;
            }
            if ($p->status === 'completed') {
                return;
            }

            $p->update([
                'transaction_id' => $transactionId,
                'status' => 'completed',
                'paid_at' => now(),
                'raw_response' => $raw,
            ]);

            /** @var Order|null $o */
            $o = Order::query()->lockForUpdate()->find($order->id);
            if ($o && in_array($o->status, [OrderStatus::PENDING, OrderStatus::AWAITING_PAYMENT], true)) {
                $o->update(['status' => OrderStatus::CONFIRMED]);
            }

            if ($o) {
                $this->checkoutService->commitInventoryIfPending($o);
            }
        });
    }

    /**
     * @param  array<string, mixed>  $raw
     */
    private function markPaymentFailed(Payment $payment, array $raw): void
    {
        DB::transaction(function () use ($payment, $raw) {
            /** @var Payment|null $p */
            $p = Payment::query()->lockForUpdate()->find($payment->id);
            if ($p === null || $p->status === 'completed') {
                return;
            }

            $p->update([
                'status' => 'failed',
                'raw_response' => $raw,
            ]);
        });
    }
}
