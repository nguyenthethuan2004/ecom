# Lưu & hiển thị ảnh (sản phẩm, danh mục, thương hiệu)

## Vị trí file trên server

- Upload dùng disk **`public`** (`config/filesystems.php`).
- File thật nằm tại: `storage/app/public/`
  - Sản phẩm: `storage/app/public/products/...`
  - Danh mục: `storage/app/public/categories/...`
  - Thương hiệu: `storage/app/public/brands/...`

## URL trình duyệt

- Cột DB chỉ lưu **đường dẫn tương đối**, ví dụ: `products/abc.jpg`
- URL hiển thị: **`/storage/products/abc.jpg`** (gốc site), qua `App\Support\PublicStorage` — không phụ thuộc `APP_URL`, tránh sai host khi dùng `127.0.0.1` thay vì `localhost`.
- Cần symlink (một lần sau khi clone):

```bash
php artisan storage:link
```

Tạo liên kết `public/storage` → `storage/app/public`. Không có symlink thì `/storage/...` **404**.

## Code

- Lưu: `$path = $file->store('products', 'public');` → ghi `image_path = $path` vào `product_images`.
- Hiển thị: accessor `image_url` / `logo_url` (Category, Brand, ReviewImage) dùng `PublicStorage::url()`. Chuỗi `http(s)://...` trong DB vẫn trả về nguyên.

## Biến môi trường

- `APP_URL` dùng cho link/email khác; ảnh `/storage/...` không bắt buộc khớp `APP_URL`.
- Có thể đặt `FILESYSTEM_DISK=public` nếu muốn disk mặc định là public (không bắt buộc vì code đã chỉ rõ `disk('public')`).
