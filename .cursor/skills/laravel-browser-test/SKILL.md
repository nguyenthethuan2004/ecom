---
name: laravel-browser-test
description: >-
  Test giao diện Laravel admin panel. Dùng khi user nói "test giao diện",
  "test trình duyệt", "mở chrome", "kiểm tra UI", "test sau khi hoàn thành",
  hoặc sau khi tạo xong một module/trang mới trong project Laravel ecommerce.
  Mở Chrome thực để user xem trực tiếp, đồng thời dùng cursor-ide-browser để
  chụp ảnh và kiểm tra lỗi tự động.
---

# Laravel Browser Test — Hướng dẫn Test Giao diện

## Thông tin project

- **Base URL**: `http://127.0.0.1:8000`
- **Admin panel**: `http://127.0.0.1:8000/admin`
- **Admin login**: `admin@ecom.com` / `password`
- **Thư mục project**: `d:\Download\ecom\laravel`

---

## Bước 1: Đảm bảo server đang chạy

Kiểm tra terminal xem `php artisan serve` đang chạy chưa. Nếu chưa:

```bash
php artisan serve --port=8000
```

Nếu CSS/JS chưa build:

```bash
npm run build
```

---

## Bước 2: Mở Chrome (ưu tiên)

**Luôn mở Chrome thực để user xem trực tiếp giao diện:**

```powershell
# Mở trang admin trong Chrome
start chrome "http://127.0.0.1:8000/admin"

# Hoặc mở trang cụ thể
start chrome "http://127.0.0.1:8000/admin/products"
```

> Nếu Chrome không phải trình duyệt mặc định, dùng đường dẫn tuyệt đối:
> ```powershell
> & "C:\Program Files\Google\Chrome\Application\chrome.exe" "http://127.0.0.1:8000/admin"
> ```

---

## Bước 3: Kiểm tra tự động bằng cursor-ide-browser

Dùng MCP `cursor-ide-browser` để chụp ảnh và kiểm tra lỗi tự động (KHÔNG thay thế Chrome, dùng song song):

1. `browser_navigate` → URL cần test
2. `browser_snapshot` → kiểm tra cấu trúc trang (có lỗi 404/500 không)
3. `browser_take_screenshot` → chụp ảnh kết quả để báo cáo

---

## Bước 4: Danh sách URL cần test

| Module | URL | Kiểm tra gì |
|--------|-----|-------------|
| Dashboard | `/admin` | Stat cards, chart doanh thu |
| Sản phẩm | `/admin/products` | Danh sách, filter |
| Danh mục | `/admin/categories` | Tree view, CRUD |
| Thương hiệu | `/admin/brands` | Danh sách, logo |
| Đơn hàng | `/admin/orders` | Tab trạng thái, filter |
| Kho hàng | `/admin/inventory` | Tồn kho, cảnh báo hết hàng |
| Khuyến mãi | `/admin/coupons` | Mã giảm giá, hiệu lực |
| Thuế | `/admin/taxes` | Cấu hình VAT |
| Vận chuyển | `/admin/shipping` | Phương thức, phí tỉnh thành |
| Báo cáo | `/admin/reports` | Date range, doanh thu/lợi nhuận |
| Người dùng | `/admin/users` | Danh sách, filter role |
| Đánh giá | `/admin/reviews` | Duyệt/từ chối |

---

## Bước 5: Checklist cho mỗi trang

```
- [ ] HTTP 200 (không có 404/500)
- [ ] Sidebar + topbar hiển thị đúng
- [ ] Active link trên sidebar đúng trang
- [ ] Dữ liệu hiển thị (hoặc thông báo "chưa có dữ liệu")
- [ ] Nút "Thêm mới" hoạt động → dẫn đến form create
- [ ] Form create có đủ fields, validation hoạt động
- [ ] Flash message success/error sau khi submit
- [ ] Responsive trên màn hình nhỏ (nếu cần)
```

---

## Bước 6: Test CRUD nhanh

Thực hiện theo thứ tự:

1. Mở trang Index → kiểm tra bảng dữ liệu
2. Click "Thêm" → kiểm tra form
3. Submit form với data test
4. Kiểm tra redirect về Index + flash message "Tạo thành công"
5. Tìm item mới trong danh sách
6. Click "Sửa" → kiểm tra form Edit có giá trị cũ
7. Sửa và submit → flash message "Cập nhật thành công"
8. Click "Xóa" → confirm dialog → item biến mất

---

## Bước 7: Báo cáo kết quả

Sau khi test, báo cáo theo format:

```
✅ PASS  /admin               — Dashboard load OK, stats hiển thị
✅ PASS  /admin/categories    — 6 danh mục, CRUD hoạt động
✅ PASS  /admin/products      — 4 sản phẩm, filter OK
❌ FAIL  /admin/products/create — Lỗi 500: Missing required field 'sku'
⚠️  WARN  /admin/orders       — Trống, chưa có đơn hàng nào
```

---

## Xử lý lỗi thường gặp

| Lỗi | Nguyên nhân | Fix |
|-----|-------------|-----|
| 404 `/admin` | Route chưa đăng ký | Kiểm tra `php artisan route:list \| grep admin` |
| 403 Forbidden | User không có role admin | Chạy: `php artisan tinker --execute="App\Models\User::query()->update(['role'=>'admin']);"` |
| 500 Server Error | Lỗi PHP | Xem `storage/logs/laravel.log` |
| CSS không load | Vite chưa build | Chạy `npm run build` |
| Trang trắng | Blade syntax error | Kiểm tra view file |
| Chrome không mở | Path sai | Thử `start "http://..."` hoặc path đầy đủ |

---

## Ghi chú

- **Ưu tiên mở Chrome** để user thấy giao diện thực tế
- Dùng `cursor-ide-browser` để chụp ảnh và kiểm tra tự động (không cần user nhìn)
- Luôn `browser_snapshot` trước khi `browser_click` để lấy element ref
- Nếu có data mẫu cần thiết, chạy `DemoDataSeeder` trước khi test

Xem chi tiết checklist tại [browser-checklist.md](browser-checklist.md).
