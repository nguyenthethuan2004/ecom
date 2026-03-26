# Browser Test Checklist — Laravel Admin

## Thứ tự sử dụng browser tools

```
1. browser_navigate(url)        → mở trang
2. browser_snapshot()           → xem cấu trúc trang + lấy ref
3. browser_click(ref)           → click element
4. browser_fill(ref, value)     → nhập text vào input
5. browser_take_screenshot()    → chụp màn hình
```

## Login script

```
navigate → http://127.0.0.1:8000/login
snapshot → lấy ref input email, password, button submit
fill email ref → "admin@ecom.com"
fill password ref → "password"
click button submit
snapshot → xác nhận redirect đến /admin hoặc /dashboard
```

## Test nhanh từng module

### Dashboard `/admin`
- [ ] Thấy 4 stat cards (đơn hàng hôm nay, doanh thu, đơn chờ)
- [ ] Biểu đồ doanh thu 30 ngày hiển thị
- [ ] Bảng đơn hàng gần đây

### Category `/admin/categories`
- [ ] Bảng với cột: Tên, Danh mục cha, Sản phẩm, Trạng thái, Thao tác
- [ ] Nút "Thêm danh mục" → `/admin/categories/create`
- [ ] Form create có: Tên, Danh mục cha, Mô tả, Hình ảnh, Sort order, Checkbox is_active

### Brand `/admin/brands`
- [ ] Bảng với cột: Thương hiệu (logo + tên), Sản phẩm, Trạng thái, Thao tác
- [ ] Nút "Thêm thương hiệu"

### Product `/admin/products`
- [ ] Bảng với thumbnail ảnh, tên, danh mục, giá, số biến thể, trạng thái
- [ ] Form filter: search, category, status
- [ ] Form create có: tên, mô tả, danh mục, thương hiệu, giá, biến thể (dynamic thêm)

### Order `/admin/orders`
- [ ] Tab lọc theo trạng thái (Chờ xác nhận, Đã xác nhận, ...)
- [ ] Bảng có cột: Mã đơn, Khách, Tổng tiền, Thanh toán, Trạng thái, Ngày đặt
- [ ] Click "Chi tiết" → trang show với items, lịch sử trạng thái, form cập nhật

### Report `/admin/reports`
- [ ] Bộ lọc date range
- [ ] 4 card: Doanh thu, COGS, Lợi nhuận gộp, Lợi nhuận ròng
- [ ] Biểu đồ doanh thu theo ngày
- [ ] Top sản phẩm, Top khách hàng

## Kiểm tra sidebar

Sidebar phải hiển thị đủ các links:
- Dashboard, Sản phẩm, Danh mục, Thương hiệu
- Đơn hàng, Kho hàng, Khuyến mãi, Thuế, Vận chuyển
- Báo cáo, Đánh giá, Người dùng

Toggle sidebar (click icon ≡) phải collapse/expand đúng.

## Kiểm tra flash messages

Sau khi tạo/sửa/xóa, phải thấy thông báo:
- ✅ Màu xanh lá + icon check = success
- ❌ Màu đỏ + icon X = error
