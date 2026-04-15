# Báo cáo kỹ thuật: AI Chatbox trên website thương mại điện tử

**Dự án:** Laravel e-commerce (`laravel/`)  
**Chức năng:** Hộp chat trợ lý AI trên giao diện shop, kết nối LLM qua API tương thích OpenAI, có thể tư vấn dựa trên dữ liệu sản phẩm trong hệ thống.

---

## 1. Mục đích và phạm vi

- Cung cấp **kênh tư vấn nhanh** cho khách truy cập shop (sản phẩm, đơn hàng, giao hàng — tùy cấu hình prompt).
- **Không fine-tune model** trong ứng dụng: hệ thống dùng **prompt engineering** và **bơm ngữ cảnh** (danh sách sản phẩm tóm tắt) vào tin nhắn `system` gửi lên LLM.
- Quản trị có thể **bật/tắt widget**, chỉnh lời chào, streaming, và **bật/tắt đưa danh mục sản phẩm vào AI** qua trang admin.

---

## 2. Kiến trúc tổng quan

```
[Trình duyệt – trang shop]
        │
        ├── public/js/ai-chat-widget.js  (UI: nút nổi, panel chat, localStorage)
        │
        └── POST /api/chat  (JSON hoặc SSE stream)
                    │
                    ├── ChatController: rate limit, validate, ghép system prompt + ngữ cảnh sản phẩm
                    ├── AiProductContextService + Cache: tóm tắt sản phẩm active
                    └── HTTP tới AI provider (AI_BASE_URL, AI_API_KEY) — hỗ trợ fallback model khi rate limit
```

---

## 3. Các thành phần chính

| Thành phần | Đường dẫn / ghi chú |
|------------|----------------------|
| Route API | `routes/api.php` — `POST /api/chat` |
| Controller | `app/Http/Controllers/Api/ChatController.php` |
| Ngữ cảnh sản phẩm | `app/Services/AiProductContextService.php` |
| Cấu hình AI (product context) | `config/ai.php` |
| Cài đặt chatbox (DB) | Model `app/Models/AiChatSetting.php`, bảng `ai_chat_settings` |
| Admin | `app/Http/Controllers/Admin/AiChatSettingController.php`, `resources/views/admin/ai-chat/index.blade.php` |
| Widget frontend | `public/js/ai-chat-widget.js` |
| Nhúng trên shop | `resources/views/layouts/shop.blade.php` — `#ai-chat-widget-config` + `AIChatWidget.init(...)` |
| CORS cho API | `config/cors.php` — `AI_ALLOWED_ORIGINS` |

---

## 4. Luồng xử lý một tin nhắn

1. Người dùng gõ nội dung và gửi; widget gom mảng `messages` (role `user` / `assistant`, theo lịch sử lưu `localStorage`).
2. **Rate limit** theo IP (cache file), cấu hình `AI_CHAT_RATE_MAX`, `AI_CHAT_RATE_SECONDS`.
3. Server **ghép system prompt** (tiếng Việt) + **khối “sản phẩm tham khảo”** nếu bật cả env và `use_product_catalog` trong `ai_chat_settings`.
4. Gọi provider: **JSON** (`reply`) hoặc **streaming** (`text/event-stream`) tùy tham số `stream` và cấu hình widget.
5. Model fallback: khi response 429 / rate limit, thử lần lượt các model trong `AI_MODEL_FALLBACKS`.

---

## 5. Cấu hình môi trường (`.env`)

Các biến tiêu biểu (xem thêm `.env.example`):

| Biến | Ý nghĩa |
|------|---------|
| `AI_PROVIDER` | Ví dụ `openai` (tương thích endpoint `/v1/chat/completions`) |
| `AI_API_KEY` | Khóa truy cập provider / gateway (ví dụ 9router) |
| `AI_BASE_URL` | URL gốc API, ví dụ `http://localhost:20128/v1` |
| `AI_MODEL`, `AI_MODEL_FALLBACKS` | Model chính và danh sách fallback (phân tách dấu phẩy) |
| `AI_HTTP_VERIFY` | SSL verify khi gọi HTTP |
| `AI_ALLOWED_ORIGINS` | Danh sách origin được CORS cho `api/*` |
| `AI_CHAT_RATE_MAX`, `AI_CHAT_RATE_SECONDS` | Giới hạn số request chat theo cửa sổ thời gian |
| `AI_PRODUCT_CONTEXT_ENABLED` | Bật/tắt build ngữ cảnh sản phẩm (tầng env) |
| `AI_PRODUCT_CONTEXT_LIMIT` | Số sản phẩm tối đa đưa vào prompt |
| `AI_PRODUCT_CONTEXT_CACHE_SECONDS` | TTL cache chuỗi ngữ cảnh |
| `AI_PRODUCT_DESCRIPTION_MAX_CHARS` | Độ dài tối đa mô tả ngắn mỗi SP (cắt bớt) |
| `AI_PRODUCT_CONTEXT_CACHE_KEY` | (Tuỳ chọn) Đổi key khi cần xóa cache logic |

---

## 6. Quản trị (Admin)

Trang **Quản lý AI Chatbox** cho phép:

- Bật/tắt widget trên shop (`is_enabled`)
- Tên bot, lời chào, placeholder ô nhập
- Số tin tối đa lưu trên trình duyệt (`max_messages`)
- Bật streaming (`enable_streaming`)
- **Đưa danh sách sản phẩm vào AI** (`use_product_catalog`) — kết hợp với `AI_PRODUCT_CONTEXT_ENABLED` trong `.env`

---

## 7. Ngữ cảnh sản phẩm (RAG nhẹ)

- Truy vấn sản phẩm **đang active**, ưu tiên **featured** và **lượt xem**, giới hạn `limit`.
- Mỗi mục gồm: tên, giá (VND), danh mục, mô tả ngắn (rút gọn), **link chi tiết** `route('shop.product', slug)`.
- Nội dung được **cache** để giảm tải DB; cập nhật sản phẩm sẽ phản ánh sau khi hết TTL (hoặc đổi cache key / xóa cache thủ công nếu cần).
- Prompt hướng dẫn model **chỉ tư vấn theo danh sách**, không bịa sản phẩm/giá ngoài danh sách.

---

## 8. Giao diện và trải nghiệm người dùng (widget)

- Nút nổi (FAB) gradient, panel chat bo góc, vùng tin và footer nhập được tách style rõ ràng.
- Hỗ trợ **Escape** đóng panel, thuộc tính **ARIA** cơ bản cho nút mở/đóng và dialog.
- Nút **Gửi** đổi nhãn khi đang xử lý (**Đang gửi…**).
- Định dạng tin: in đậm `**markdown nhẹ**`, xuống dòng `\n` hiển thị thành `<br>` (sau khi escape HTML).
- Lưu lịch sử cục bộ (localStorage) theo key phiên bản; có nút **Xóa** lịch sử.

---

## 9. Bảo mật và vận hành

- **Không** lộ `AI_API_KEY` ra client: chỉ server gọi provider.
- Validate độ dài tin và số lượng message tối đa trên server.
- CORS giới hạn theo `AI_ALLOWED_ORIGINS` cho các path `api/*` được cấu hình.
- Rate limiting giảm lạm dụp endpoint công khai.

---

## 10. Hạn chế và hướng mở rộng (gợi ý báo cáo)

| Hạn chế | Hướng xử lý có thể |
|--------|---------------------|
| Chỉ inject **N** sản phẩm cố định | Tìm kiếm theo từ khóa trong câu hỏi rồi chỉ inject subset liên quan |
| Cache TTL có độ trễ cập nhật | Observer `Product` / event để `Cache::forget` khi cần |
| Chưa gắn đơn hàng / tài khoản khách cụ thể | Mở rộng API có auth + policy |
| Kiểm thử tự động | Feature test mock HTTP client gọi LLM; môi trường cần PDO SQLite (hoặc DB test) |

---

## 11. Bảng tóm tắt file tham chiếu

```
laravel/routes/api.php
laravel/app/Http/Controllers/Api/ChatController.php
laravel/app/Services/AiProductContextService.php
laravel/config/ai.php
laravel/config/cors.php
laravel/app/Models/AiChatSetting.php
laravel/app/Http/Controllers/Admin/AiChatSettingController.php
laravel/resources/views/admin/ai-chat/index.blade.php
laravel/resources/views/layouts/shop.blade.php
laravel/public/js/ai-chat-widget.js
laravel/database/migrations/*_create_ai_chat_settings_table.php
laravel/database/migrations/*_add_use_product_catalog_to_ai_chat_settings_table.php
```

---

*Tài liệu này phản ánh trạng thái codebase tại thời điểm tạo file; khi triển khai thực tế cần điền thêm số liệu (tên gateway, model, kết quả test) theo yêu cầu báo cáo của đơn vị.*
