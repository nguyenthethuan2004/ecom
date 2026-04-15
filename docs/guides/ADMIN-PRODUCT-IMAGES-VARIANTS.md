# Admin: biến thể & ảnh sản phẩm

## Chỉnh biến thể ở đâu?

1. Đăng nhập **Admin** → **Sản phẩm** (`/admin/products`).
2. **Sửa** sản phẩm (nút sửa trên danh sách hoặc từ trang chi tiết).
3. Kéo xuống khối **“Biến thể & tồn kho”**:
   - Mỗi dòng: tên biến thể (VD: `Size M - Đen`), SKU, giá bán, giá vốn, số lượng tồn.
   - **Thêm biến thể** / **Xóa biến thể** như trên form.
4. **Tạo mới** sản phẩm: cùng khối biến thể ở trang **Thêm sản phẩm**.

> Dữ liệu demo từ seeder chỉ sửa được sau khi vào Admin; không có trang CRUD biến thể riêng.

## Ảnh: upload, URL, tải về server

### Upload file

- Trong form **Thêm / Sửa**, phần **Upload từ máy** — chọn một hoặc nhiều ảnh.

### Ảnh bằng link (URL)

- Phần **“Hoặc dán link ảnh”** / **“Thêm ảnh từ URL”** — dán URL dạng `https://...`.
- **Tải ảnh về máy chủ** (checkbox, mặc định bật): server tải file và lưu vào `storage/app/public/products/` (tên dạng `products/url-xxxxx.jpg`), hiển thị qua `/storage/...` — ổn định, không phụ thuộc site ngoài.
- **Bỏ chọn** checkbox: lưu **nguyên URL** trong DB. Cột `image_path` giới hạn **255 ký tự** — URL dài phải bật “Tải về máy chủ” hoặc dùng link rút gọn.

### Yêu cầu môi trường

```bash
php artisan storage:link
```

Symlink `public/storage` → `storage/app/public`. Xem thêm `docs/STORAGE-IMAGES.md`.
