# Huong dan cau hinh sandbox VNPay + MoMo (Laravel ecom)

Tai lieu nay huong dan cau hinh moi truong sandbox de co the test ngay luong thanh toan online trong project.

## 1) Yeu cau truoc khi bat dau

- Da co tai khoan sandbox VNPay (TMN code + Hash secret).
- Da co tai khoan sandbox MoMo (PartnerCode + AccessKey + SecretKey).
- App Laravel dang chay local o cong `8000`.
- Neu can nhan IPN tu cong thanh toan, phai expose local ra internet (ngrok/cloudflared).

## 2) Cau hinh bien moi truong `.env`

Mo file `laravel/.env`, them hoac cap nhat cac bien:

```env
PAYMENT_DEFAULT_DRIVER=cod

VNPAY_ENABLED=true
VNPAY_SANDBOX=true
VNPAY_TMN_CODE=YOUR_TMN_CODE
VNPAY_HASH_SECRET=YOUR_HASH_SECRET
VNPAY_PAYMENT_URL=https://sandbox.vnpayment.vn/paymentv2/vpcpay.html
VNPAY_RETURN_URL=http://127.0.0.1:8000/thanh-toan/vnpay/return
VNPAY_IPN_URL=http://127.0.0.1:8000/thanh-toan/vnpay/ipn

MOMO_ENABLED=true
MOMO_SANDBOX=true
MOMO_PARTNER_CODE=YOUR_PARTNER_CODE
MOMO_ACCESS_KEY=YOUR_ACCESS_KEY
MOMO_SECRET_KEY=YOUR_SECRET_KEY
MOMO_ENDPOINT=https://test-payment.momo.vn/v2/gateway/api/create
MOMO_REDIRECT_URL=http://127.0.0.1:8000/thanh-toan/momo/return
MOMO_IPN_URL=http://127.0.0.1:8000/thanh-toan/momo/ipn
```

Sau khi cap nhat `.env`, clear config:

```powershell
Set-Location d:\Download\ecom\laravel; php artisan config:clear
```

## 3) Expose localhost de test IPN that

> Luu y: `127.0.0.1` khong nhan duoc webhook/IPN tu ben ngoai.

### Cach 1: Ngrok

```powershell
ngrok http 8000
```

Lay URL HTTPS duoc cap, vi du:

`https://abc123.ngrok-free.app`

Sau do doi lai cac bien:

- `VNPAY_RETURN_URL=https://abc123.ngrok-free.app/thanh-toan/vnpay/return`
- `VNPAY_IPN_URL=https://abc123.ngrok-free.app/thanh-toan/vnpay/ipn`
- `MOMO_REDIRECT_URL=https://abc123.ngrok-free.app/thanh-toan/momo/return`
- `MOMO_IPN_URL=https://abc123.ngrok-free.app/thanh-toan/momo/ipn`

Clear config lai:

```powershell
Set-Location d:\Download\ecom\laravel; php artisan config:clear
```

## 4) Chay ung dung de test

```powershell
Set-Location d:\Download\ecom\laravel; php artisan serve --port=8000
```

Neu frontend chua build:

```powershell
Set-Location d:\Download\ecom\laravel; npm run build
```

## 5) Quy trình thanh toán, hủy thanh toán và test sandbox

### 5.1 Tổng quan nghiệp vụ (project `laravel/`)

| Bước | Việc xảy ra |
|------|-------------|
| 1 | Khách đăng nhập, có giỏ hàng, vào `/thanh-toan`, chọn địa chỉ / phí ship / **phương thức thanh toán**. |
| 2 | Gửi `POST /thanh-toan/dat-hang` → tạo **đơn hàng**, trừ kho, xóa giỏ. |
| 3 | **COD:** chuyển thẳng `GET /thanh-toan/thanh-cong/{order}` — đơn `pending` (chờ shop xác nhận). |
| 3' | **VNPay / MoMo:** `302` sang URL cổng (GET). **SePay:** hiển thị trang chuyển tiếp tối giản → **POST form trong cùng tab** sang SePay (tránh popup bị chặn). |
| 4 | Khách thanh toán trên cổng hoặc **hủy / đóng / back** về site. |
| 5 | **Return (browser):** `GET` có session, chỉ mang tính hiển thị; flash `success` / `warning` tùy kết quả chữ ký + mã giao dịch. |
| 6 | **IPN / webhook:** cổng gọi server-to-server → cập nhật `payments` và có thể đổi `orders.status` (ví dụ `confirmed` khi thanh toán thành công). |

Trạng thái đơn cổng online trước khi có tiền: **`awaiting_payment`** (nhãn *Chờ thanh toán*) — khác với COD `pending` (*Chờ xác nhận*). Chi tiết: [`CANH-THANH-TOAN-ONLINE.md`](./CANH-THANH-TOAN-ONLINE.md).

### 5.2 Quy trình **thực hiện thanh toán** (từng cổng)

**A. Thanh toán khi nhận hàng (COD)**  
- Sau đặt hàng: `/thanh-toan/thanh-cong/{order}`.  
- Không tạo bản ghi `payments` online. Đơn ở trạng thái chờ shop xử lý.

**B. VNPay**  
1. Đặt hàng → redirect sang `sandbox.vnpayment.vn` (URL cấu hình trong `.env`).  
2. Khách nhập thẻ test / xác nhận.  
3. VNPay redirect trình duyệt về **`/thanh-toan/vnpay/return`** (cần đăng nhập — route trong `auth`).  
4. Nếu `vnp_ResponseCode` / `vnp_TransactionStatus` = thành công: flash thông báo tích cực, vẫn nên chờ **IPN** `GET /thanh-toan/vnpay/ipn` để khóa trạng thái trong DB.  
5. IPN hợp lệ → `payments.status = completed`, đơn thường **`confirmed`** (theo `PaymentService`).

**C. MoMo**  
1. Đặt hàng → redirect sang trang thanh toán MoMo test.  
2. Hoàn tất hoặc thoát → **`/thanh-toan/momo/return`**.  
3. **IPN** `POST /thanh-toan/momo/ipn` cập nhật `payments` (và đơn khi thành công).

**D. SePay**  
1. Đặt hàng → trang auto-submit form → cổng SePay (QR / chuyển khoản theo cấu hình).  
2. Hoàn tất hoặc: nút hủy trên cổng / đóng tab / SePay gọi **cancel / error URL**.  
3. URL return mặc định: **`GET /thanh-toan/sepay/return?order=<order_number>`** (tham số `order` được gắn khi build form).  
4. **IPN** `POST /thanh-toan/sepay/ipn` mới là nguồn “chắc chắn” cập nhật thanh toán thành công.

**E. Thanh toán lại**  
- Nếu đơn vẫn **`awaiting_payment`** và `payments.status = pending`: khách dùng **`GET /thanh-toan/thanh-toan-lai/{order}`** (route `checkout.retry-payment`) để mở lại VNPay / MoMo / form SePay.

### 5.3 Quy trình **hủy thanh toán** / không hoàn tất

- **Ý nghĩa:** Đơn **đã được tạo** và có thể đã trừ kho; chỉ có **tiền** là chưa thu được. Hệ thống **không xóa đơn** khi khách bấm hủy trên cổng — đây là hành vi chuẩn cửa hàng online.

**VNPay / MoMo**  
- Khách chọn hủy giao dịch hoặc thanh toán thất bại → cổng redirect về return URL với mã lỗi / không thành công.  
- Ứng dụng: redirect về **`/thanh-toan/thanh-cong/{order}`** kèm flash **`warning`** (ví dụ giao dịch chưa hoàn tất / đã hủy).  
- Trang chi tiết đơn hiển thị hero **“Đơn hàng đã tạo — chờ thanh toán”** (không dùng chữ “Đặt hàng thành công!” xanh như COD).  
- Có thể **IPN** báo `failed` → `payments.status = failed` (đơn vẫn có thể ở `awaiting_payment` hoặc admin xử lý sau, tùy chính sách).

**SePay**  
- Hủy / lỗi / quay lại: SePay gọi URL **cancel / error / return** (đều có thể trỏ về cùng path return với `?order=...`).  
- **`sepayReturn`:** đọc `order`, xác thực đơn của user → redirect **`checkout.success`** + **`warning`**, nhắc thử **Thanh toán lại**.

**Người dùng muốn “bỏ” giao dịch**  
- Chưa có màn hủy đơn tự động từ phía khách trong flow này; có thể liên hệ shop hoặc admin đổi trạng thái. Hoặc dùng chính sách dọn đơn `awaiting_payment` quá hạn (tùy triển khai sau).

#### Bảng chi tiết: **hủy / không thành công / lỗi return** → trang nào?

> **Lưu ý:** Các URL return (VNPay, MoMo, SePay) đều nằm trong nhóm `auth` — **phải đăng nhập**; nếu session hết hạn có thể bị đá về login thay vì các trang dưới đây.  
> Tham số `{order}` trong path là **`id` khóa chính đơn hàng** (`orders.id`, số), **không phải** `order_number` (chuỗi `ORD-...`).

| Tình huống | HTTP | Route Laravel | Path (ví dụ) | Session flash | View / UI |
|------------|------|---------------|----------------|---------------|-----------|
| **VNPay** — giao dịch **không thành công** / **khách hủy** (chữ ký OK, mã không success) | 302 | `checkout.success` | `/thanh-toan/thanh-cong/{id}` | `warning` | Trang chi tiết đơn sau đặt hàng (`checkout-success`): hero *Chờ thanh toán*, banner vàng trên layout + nút **Thử thanh toán lại**. |
| **VNPay** — **chữ ký / tham số không hợp lệ** nhưng có `vnp_TxnRef` và đúng user | 302 | `checkout.success` | `/thanh-toan/thanh-cong/{id}` | `error` | Cùng trang đơn; thông báo lỗi xác thực (nghi ngờ bất thường — nên giữ mã đơn). |
| **VNPay** — chữ ký sai **và** không tìm được đơn an toàn | 302 | `checkout.index` | `/thanh-toan` | `error` | Lại trang checkout (cần **giỏ còn hàng**; nếu giỏ trống có thể bị redirect tiếp về home). |
| **MoMo** — **chưa hoàn tất** / hủy (chữ ký return OK, không success) | 302 | `checkout.success` | `/thanh-toan/thanh-cong/{id}` | `warning` | Giống VNPay (đơn chờ thanh toán + thử lại). |
| **MoMo** — **chữ ký return không hợp lệ** | 302 | `checkout.index` | `/thanh-toan` | `error` | Trang checkout. |
| **SePay** — return từ cổng **có** `?order=<order_number>` và đúng user | 302 | `checkout.success` | `/thanh-toan/thanh-cong/{id}` | `warning` | Trang chi tiết đơn. Code luôn gắn `warning` ở bước return (xác nhận thanh toán xong vẫn nên dựa vào **IPN**). |
| **SePay** — return **thiếu** `order` | 302 | `profile.edit` | `/profile?tab=orders` | `warning` | Tab Đơn hàng trong tài khoản. |
| **SePay** — có `order` nhưng **không tìm thấy đơn** / không khớp user | 302 | `profile.edit` | `/profile?tab=orders` | `error` | Tab Đơn hàng. |

**Tóm tắc:** Trong trường hợp hủy hoặc không thanh toán xong (VNPay/MoMo xác định được qua return), khách **gần như luôn** về **`/thanh-toan/thanh-cong/{id}`** — đây là **“trang đơn hàng vừa tạo / chi tiết đơn sau thanh toán”**, không về giỏ hàng. Chỉ một số **lỗi tham số** mới về **`/thanh-toan`** hoặc **profile → Đơn hàng** (SePay thiếu mã).

### 5.4 Checklist test end-to-end (sandbox)

1. Đăng nhập tài khoản người dùng.  
2. Thêm sản phẩm vào giỏ hàng.  
3. Vào checkout (`/thanh-toan`).  
4. Chọn `VNPay` hoặc `MoMo` hoặc `SePay`.  
5. Đặt hàng → sang cổng sandbox.  
6. **Nhánh A — Thành công:** thanh toán test → về return → chờ IPN → kiểm tra DB.  
7. **Nhánh B — Hủy:** hủy trên cổng → về đơn, thấy cảnh báo, đơn vẫn *Chờ thanh toán*, thử **thanh toán lại**.  
8. Kiểm tra DB:
   - `payments.status`: `pending` → `completed` / `failed`
   - `orders.status`: `awaiting_payment` → `confirmed` khi IPN thanh toán thành công (COD dùng `pending` → xử lý tay)

## 6) Kiem tra nhanh bang SQL/Tinker

```powershell
Set-Location d:\Download\ecom\laravel; php artisan tinker
```

Trong Tinker:

```php
App\Models\Payment::latest()->take(5)->get(['id','order_id','method','transaction_id','status','paid_at']);
App\Models\Order::latest()->take(5)->get(['id','order_number','payment_method','status','total']);
```

## 7) Loi thuong gap va cach xu ly

### Khong nhan duoc IPN
- Kiem tra URL IPN co la public HTTPS khong.
- Kiem tra route IPN da dung method (`POST` voi MoMo).
- Kiem tra firewall/antivirus khong chan request.

### Signature sai
- Kiem tra dung secret key theo dung moi truong sandbox.
- Kiem tra thu tu field ky chu ky dung theo tai lieu gateway.
- Khong thay doi payload truoc khi verify.

### Thanh toan thanh cong nhung don chua cap nhat
- Kiem tra log app: `laravel/storage/logs/laravel.log`.
- Kiem tra handler IPN co return dung ma theo yeu cau gateway (vd MoMo tra HTTP 204).
- Kiem tra logic idempotency co bo qua cap nhat do mapping trang thai sai hay khong.

## 8) SePay (chuyen khoan / cong SePay)

1. Cai package: `composer require sepay/sepay-pg` (da co trong project).
2. `.env`:

```env
SEPAY_ENABLED=true
SEPAY_SANDBOX=true
SEPAY_MERCHANT_ID=YOUR_MERCHANT_ID
SEPAY_SECRET_KEY=YOUR_SECRET_KEY
SEPAY_IPN_SECRET_HEADER=true
SEPAY_PAYMENT_METHOD=BANK_TRANSFER
```

3. IPN public (vd qua ngrok): dat `SEPAY_SUCCESS_URL` / `SEPAY_ERROR_URL` / `SEPAY_CANCEL_URL` hoac de trong de dung mac dinh `APP_URL/thanh-toan/sepay/return`.
4. Endpoint IPN: `POST https://<domain>/thanh-toan/sepay/ipn` (khong CSRF, xem `bootstrap/app.php`).
5. Chi tiết vận hành production: [`CANH-THANH-TOAN-ONLINE.md`](./CANH-THANH-TOAN-ONLINE.md).

## 9) Checklist truoc khi chuyen production

- [ ] Da test pass full flow VNPay sandbox.
- [ ] Da test pass full flow MoMo sandbox.
- [ ] Neu bat SePay: da test form checkout + IPN.
- [ ] Da test callback + IPN retry khong bi double update.
- [ ] Da doi sang endpoint production.
- [ ] Da cap nhat credentials production.
- [ ] Da bat HTTPS domain that.
- [ ] Da bo/tat toan bo key sandbox.

---

Neu ban muon, buoc tiep theo co the bo sung them:
- Muc mapping chi tiet `resultCode/responseCode` ve trang thai noi bo.
- Runbook doi soat giao dich (daily reconciliation).
