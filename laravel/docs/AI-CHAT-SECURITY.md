# AI Chatbox — bảo mật và vận hành

Tài liệu bàn giao / tham chiếu luận văn: rủi ro và biện pháp cho `POST /api/chat`, ngữ cảnh sản phẩm, CORS và rate limit.

## Luồng tổng quan

1. Trình duyệt (widget same-origin) gọi `/api/chat`.
2. Laravel áp **CORS** (`config/cors.php`, biến `AI_ALLOWED_ORIGINS`) cho `api/*`.
3. Middleware **`throttle:ai-chat`** giới hạn theo IP (`AppServiceProvider`, `AI_CHAT_RATE_*`).
4. `ChatController` gọi LLM; tùy cấu hình ghép ngữ cảnh từ `AiProductContextService` (chỉ dữ liệu public-shop).

## Biến môi trường liên quan

| Biến | Ý nghĩa |
|------|---------|
| `APP_DEBUG` | Production nên `false` để không lộ chi tiết lỗi. |
| `APP_URL` | URL công khai; ảnh hưởng link sản phẩm trong prompt. |
| `AI_API_KEY` | Chỉ server; không đưa vào frontend. |
| `AI_ALLOWED_ORIGINS` | Danh sách origin (phẩy) được CORS cho `api/*`. |
| `AI_CHAT_RATE_MAX` | Số request tối đa mỗi cửa sổ; `0` = tắt limit (debug). |
| `AI_CHAT_RATE_SECONDS` | Độ dài cửa sổ (giây). |
| `AI_PRODUCT_CONTEXT_*` / `AI_PRODUCT_RETRIEVAL_*` | Bật/tắt, TTL cache, giới hạn số SP — xem `config/ai.php` và `.env.example`. |

## Chuẩn tham chiếu bên ngoài (cập nhật khi viết báo cáo)

- **OWASP GenAI / LLM Top 10:** [genai.owasp.org/llm-top-10/](https://genai.owasp.org/llm-top-10/) — prompt injection, lộ thông tin nhạy cảm, DoS / tiêu thụ tài nguyên, excessive agency, v.v.
- **Dữ liệu API (OpenAI, ví dụ):** [API data usage policies](https://openai.com/policies/api-data-usage-policies), [Your data](https://platform.openai.com/docs/guides/your-data) — đọc lại tại thời điểm triển khai.
- **NIST AI RMF (tùy chọn):** [AI Risk Management Framework](https://www.nist.gov/itl/ai-risk-management-framework) — khung Map / Measure / Manage cho mục đánh giá rủi ro.

Ghi **ngày truy cập** hoặc phiên bản PDF khi trích dẫn trong luận văn.

## Bảng ánh xạ rủi ro ↔ biện pháp (gợi ý)

| Rủi ro (tham chiếu OWASP) | Biện pháp trong project | Hạn chế còn lại |
|---------------------------|-------------------------|-----------------|
| LLM01 Prompt injection | System prompt + không uỷ quyền thực thi cho LLM | Không loại trừ hoàn toàn |
| LLM02 Insecure output | Widget escape HTML khi render tin nhắn | Đổi renderer phải rà lại |
| LLM04 DoS / chi phí | `throttle:ai-chat`, giới hạn message/size | Abuse vẫn có thể tốn LLM |
| LLM06 Sensitive disclosure | Chỉ cột public trong `AiProductContextService`; không `cost_price`/PII | Mở rộng query phải rà soát lại |
| LLM08 Excessive agency | Chat không thay thế route đơn/thanh toán có auth | — |

## Admin

Trang **Admin → AI Chatbox**: bật/tắt đưa catalog và truy xuất theo câu hỏi khi cần thu hẹp dữ liệu gửi LLM hoặc giảm tải.

## Kiểm thử tự động (gợi ý)

- `tests/Feature/ChatCorsTest.php` — preflight CORS cho `/api/chat` (không cần DB).
- `tests/Feature/ChatRateLimitTest.php` — 429 sau khi vượt `AI_CHAT_RATE_*` (cần `pdo_sqlite` + migrate như `phpunit.xml`).
