# Skills Cursor — workspace ecom

Tất cả skill dùng cho agent trong repo này nằm dưới **`ecom/.cursor/skills/<tên-skill>/SKILL.md`**.

## Quy ước

| Loại | Gợi ý đặt tên | Ví dụ |
|------|----------------|-------|
| Theo dự án Laravel ecom | `laravel-*` | `laravel-crud-module` |
| Công cụ / quy trình chung | tên rõ ràng | `verify-after-changes` |
| Theo stack (Tailwind, Echo, …) | `<stack>-development` | `tailwindcss-development` |

Không thêm skill mới ở `laravel/.cursor/skills/` hay `skills/` gốc repo — gom vào đây để agent và tài liệu chỉ cần một điểm vào.

## Danh mục (theo thư mục)

| Thư mục | Mục đích ngắn |
|---------|----------------|
| `browser-automation` | Tự động hóa trình duyệt (Clawhub) |
| `echo-development` | Laravel Echo / realtime |
| `laravel-best-practices` | Quy tắc Laravel (thư mục `rules/`) |
| `laravel-blade-page` | Blade + Tailwind, layout shop/admin |
| `laravel-browser-test` | Kiểm tra UI Laravel bằng browser |
| `laravel-crud-module` | CRUD module đầy đủ theo convention |
| `laravel-data-seeding` | Seeder an toàn |
| `laravel-ecom-conventions` | Kiến trúc & chuẩn ecom |
| `tailwindcss-development` | Tailwind trong project |
| `verify-after-changes` | `php artisan test`, `npm run build`, … |

## Sau khi đổi đường dẫn

Nếu trong **Cursor Settings → Agent / Skills** bạn đã gắn đường dẫn tuyệt đối tới `laravel\.cursor\skills\...` hoặc `skills\browser-automation`, hãy cập nhật trỏ về `d:\Download\ecom\.cursor\skills\<tên>\SKILL.md`.
