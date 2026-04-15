# Tài liệu Markdown — điểm vào gốc repo

Tài liệu dự án **không** rải ở nhiều file stub ở root; mọi nội dung dài nằm dưới `docs/`. File này chỉ là **mục lục nhanh**.

| Nội dung | Đường dẫn |
|----------|-----------|
| Chỉ mục đầy đủ + cấu trúc thư mục | [docs/README.md](docs/README.md) |
| Kế hoạch dự án | [docs/planning/PLAN.md](docs/planning/PLAN.md) |
| Hệ thống gợi ý (RecSys) | [docs/planning/recomment.md](docs/planning/recomment.md) |
| Luận văn / bản thảo học thuật | [docs/thesis/luan-van.md](docs/thesis/luan-van.md) |
| Thanh toán (cảnh báo, sandbox) | [docs/payment/](docs/payment/) |
| Hướng dẫn vận hành / tính năng | [docs/guides/](docs/guides/) |
| Bảo mật AI chat (Laravel) | [laravel/docs/AI-CHAT-SECURITY.md](laravel/docs/AI-CHAT-SECURITY.md) |

## Giữ ở root (theo convention Cursor / agent)

`AGENTS.md`, `SOUL.md`, `USER.md`, `IDENTITY.md`, `TOOLS.md`, `HEARTBEAT.md` — ngữ cảnh agent; **không** chuyển vào `docs/` để tooling vẫn tìm thấy dễ dàng.

## Ghi chú theo ngày

Thư mục [`memory/`](memory/) — nhật ký ngắn cho continuity (xem `AGENTS.md`).
