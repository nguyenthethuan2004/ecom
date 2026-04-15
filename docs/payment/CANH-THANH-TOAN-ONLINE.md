# Checklist vận hành thanh toán online (production)

Tài liệu bổ sung cho `docs/HUONG-DAN-CAU-HINH-SANDBOX-VNPAY-MOMO.md` — dùng trước khi lên production.

## Bảo mật & cấu hình

1. **HTTPS**: `APP_URL`, `VNPAY_*_URL`, `MOMO_*_URL`, `SEPAY_*_URL` trỏ tới domain HTTPS công khai.
2. **Secret**: chỉ lưu trong `.env` / secret manager; không commit; không log body IPN đầy đủ trong production (có thể log mã đơn + mã lỗi).
3. **Sandbox**: đặt `VNPAY_SANDBOX=false`, `MOMO_SANDBOX=false`, `SEPAY_SANDBOX=false` khi chạy production (kèm endpoint/key production theo tài liệu từng cổng).
4. **CSRF**: route IPN đã loại trừ trong `bootstrap/app.php`; không thêm middleware `auth` cho IPN.

## Nguồn sự thật thanh toán

- Trạng thái **đã thanh toán** chỉ cập nhật khi IPN/webhook **hợp lệ** (chữ ký + số tiền khớp đơn).
- Redirect sau khi thanh toán trên trình duyệt chỉ phục vụ UX; có thể hiển thị “đang chờ xác nhận” nếu IPN chưa tới.

## Đối soát định kỳ

- So khớp bảng `payments` (trạng thái `completed`, `transaction_id`) với dashboard VNPay / MoMo / SePay.
- Xử lý đơn `pending` thanh toán quá lâu: quy trình hủy đơn / hoàn kho theo policy nội bộ.

## SePay

- Bật `SEPAY_ENABLED=true` và cấu hình merchant theo SDK `sepay/sepay-pg`.
- URL IPN công khai: `POST /thanh-toan/sepay/ipn`. Nếu `SEPAY_IPN_SECRET_HEADER=true`, request phải có header `X-Secret-Key` khớp `SEPAY_SECRET_KEY` (cấu hình theo hành vi thực tế của SePay; tắt header chỉ khi tài liệu cổng xác nhận).

## Kiểm thử tự động

- Chạy: `php artisan test` (có test chữ ký VNPay và IPN idempotent).
