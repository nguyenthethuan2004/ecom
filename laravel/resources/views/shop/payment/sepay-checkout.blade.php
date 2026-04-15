{{-- Không dùng layout shop: submit form ngay trong tab hiện tại → SePay (QR), tránh popup bị chặn. --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đang chuyển đến SePay — {{ config('app.name') }}</title>
    <style>
        body { font-family: ui-sans-serif, system-ui, sans-serif; background: #f8fafc; color: #0f172a; margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1rem; }
        .card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 1.5rem; max-width: 24rem; text-align: center; box-shadow: 0 1px 3px rgb(0 0 0 / 0.06); }
        .muted { color: #64748b; font-size: 0.875rem; margin-top: 0.75rem; line-height: 1.5; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
        #sepay-gateway-form { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }
    </style>
</head>
<body>
    <div class="card">
        <p style="font-weight: 600; margin: 0 0 0.35rem;">Đang chuyển tới cổng thanh toán SePay…</p>
        <p class="muted" style="margin-top: 0;">Mã đơn <span style="font-family: ui-monospace, monospace;">{{ $order->order_number }}</span> · {{ number_format($order->total, 0, ',', '.') }}₫</p>
        <p class="muted">Không chuyển được? <a href="{{ route('checkout.retry-payment', $order) }}">Thử mở lại cổng thanh toán</a></p>
        <p class="muted"><a href="{{ route('checkout.success', $order) }}">Quay lại chi tiết đơn hàng</a> (hủy / xem đơn)</p>
    </div>
    <div id="sepay-gateway-form">
        {!! $html !!}
    </div>
    <script>
    (function () {
        var wrap = document.getElementById('sepay-gateway-form');
        var form = wrap && wrap.querySelector('form');
        if (!form) return;
        form.removeAttribute('target');
        form.submit();
    })();
    </script>
</body>
</html>
