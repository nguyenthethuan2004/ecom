# Use Case Diagrams - Ecom Laravel Project

Thư mục này chứa sơ đồ Use Case phục vụ luận văn, được dựng từ chức năng đang có trong project (`laravel/routes/web.php` và `laravel/routes/api.php`).

## Cấu trúc

- `source/`: file nguồn PlantUML (`.puml`)
- `images/`: nơi lưu ảnh export (`.png`, `.svg`)

## Danh sách sơ đồ

- `source/uc-overview.puml`: Use Case tổng quan hệ thống
- `source/uc-customer-order-payment.puml`: Luồng khách hàng mua hàng và thanh toán
- `source/uc-admin-operations.puml`: Chức năng quản trị hệ thống
- `source/uc-ai-recommendation.puml`: Chatbot AI và gợi ý sản phẩm
- `source/uc-proposal-overview.puml`: Use Case tổng quát cho 3 đề xuất
- `source/uc-proposal-chatbot-ai.puml`: Use Case riêng đề xuất Chatbot AI
- `source/uc-proposal-recommendation.puml`: Use Case riêng đề xuất hệ gợi ý
- `source/uc-proposal-online-payment.puml`: Use Case riêng đề xuất thanh toán online

## Cách export ảnh trong Cursor

1. Mở một file `.puml` trong `source/`.
2. Nhấn `Ctrl + Shift + P`.
3. Chạy lệnh `PlantUML: Export Current Diagram`.
4. Chọn định dạng `PNG` hoặc `SVG`.
5. Lưu ảnh vào thư mục `images/`.

Gợi ý đặt tên ảnh:

- `images/uc-overview.png`
- `images/uc-customer-order-payment.png`
- `images/uc-admin-operations.png`
- `images/uc-ai-recommendation.png`
- `images/uc-proposal-overview.png`
- `images/uc-proposal-chatbot-ai.png`
- `images/uc-proposal-recommendation.png`
- `images/uc-proposal-online-payment.png`
