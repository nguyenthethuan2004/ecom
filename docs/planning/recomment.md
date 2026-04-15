# Hệ Thống Gợi Ý Sản Phẩm (Laravel + RecSys Service)

Tài liệu này mô tả chi tiết hệ thống gợi ý đã triển khai trong project ecommerce hiện tại: kiến trúc, dữ liệu, luồng realtime, train/retrain, fallback và cách vận hành.

---

## 1) Mục tiêu nghiệp vụ

Hệ thống gợi ý phục vụ 4 bài toán chính:

1. Cá nhân hóa trang chủ (`Dành cho bạn`) theo hành vi từng user.
2. Gợi ý trên trang chi tiết sản phẩm (`Sản phẩm tương tự`, `Khách thường mua cùng`).
3. Vẫn có kết quả an toàn khi cold-start hoặc model lỗi.
4. Không đề xuất sản phẩm hết hàng.

---

## 2) Kiến trúc tổng thể

Hệ thống dạng hybrid, gồm 2 lớp:

### 2.1 Laravel App (online serving + business rules)
- Ghi nhận event hành vi người dùng.
- Gọi API recsys để lấy candidate.
- Lọc theo điều kiện kinh doanh (active, in-stock).
- Fallback khi thiếu dữ liệu.
- Cache theo user/session để giảm độ trễ.

### 2.2 Python `recsys-service` (model layer)
- Train model từ dữ liệu tương tác lấy từ Laravel API export.
- Inference:
  - `recommend/user/{id}`
  - `recommend/session`
  - `recommend/item/{id}`
- Pipeline hiện tại:
  - SAR: candidate generation
  - BPR: rerank

---

## 3) Dữ liệu đầu vào và trọng số

### 3.1 Bảng sự kiện chính
`user_item_events`

Các loại event đang dùng:
- `view_product`
- `add_to_cart`
- `purchase`
- `rec_impression`

### 3.2 Ý nghĩa
- `view_product`: tín hiệu quan tâm yếu, phủ rộng.
- `add_to_cart`: tín hiệu quan tâm mạnh hơn.
- `purchase`: tín hiệu mạnh nhất (ý định/hoàn tất mua).
- `rec_impression`: phản hồi ngầm để đo hiệu quả hiển thị.

### 3.3 Dữ liệu phụ trợ
- `orders`, `order_items`: dùng cho block bán chạy và copurchase fallback.
- `products`, `product_variants`, `inventories`: ràng buộc tồn kho.
- metadata sản phẩm: category, brand, giá, featured, views.

---

## 4) Luồng hoạt động online (request-time)

## 4.1 Trang chủ
Khi người dùng mở trang chủ:
1. `ShopController@home` gọi `RecommendationClientService->homeRecommendations(userId, sessionId, topK)`.
2. Service lấy cache key theo user/session.
3. Nếu chưa có cache, gọi recsys API user/session để lấy danh sách ID.
4. Laravel map ID -> Product, đồng thời:
   - chỉ lấy `Product::active()`
   - chỉ lấy `inStock()` (có biến thể active và quantity > 0)
5. Nếu personalized rỗng:
   - user đăng nhập: fallback top-selling còn hàng để vẫn hiển thị `Dành cho bạn`
6. Tách thêm block `Bán chạy theo đơn hàng` (không trùng recommended).
7. Ghi `rec_impression` cho các sản phẩm đã hiển thị.

## 4.2 Trang chi tiết sản phẩm
Khi vào product detail:
1. Tăng `products.views`.
2. Ghi `view_product` vào `user_item_events`.
3. Gọi recsys item-based để lấy `similar`.
4. Nếu rỗng, fallback related theo category + popularity (đã lọc còn hàng).
5. Lấy thêm `also_bought` từ dữ liệu đơn hàng (đã lọc còn hàng).
6. Ghi `rec_impression` cho các block tương ứng.

---

## 5) Realtime behavior sau click/view

Yêu cầu nghiệp vụ là “user click xong phải thấy thay đổi nhanh”.

Hiện tại hệ thống đáp ứng theo 2 tầng:

1. **Realtime event logging**: mỗi lần view/add-to-cart/purchase đều ghi ngay vào DB.
2. **Near-realtime serving**: lần request tiếp theo lấy từ cache/recsys/fallback; có cơ chế fallback để không rỗng.

Lưu ý: model SAR/BPR không tự cập nhật trọng số ngay tại từng click nếu chưa retrain.  
Vì vậy để “học” hành vi mới hoàn toàn cần retrain định kỳ.

---

## 6) Train và Retrain

### 6.1 Hiện trạng
- Train được gọi qua endpoint `POST /train` của recsys-service.
- Sau retrain nên clear cache Laravel để thấy kết quả mới nhanh hơn.

### 6.2 Khuyến nghị vận hành
- Retrain tự động mỗi 30-60 phút (Task Scheduler/Cron).
- Không nên train mỗi request vì tốn tài nguyên và tăng latency.

### 6.3 Flow chuẩn sau retrain
1. Gọi `POST /train` (window ngày phù hợp).
2. Kiểm tra health/model_loaded.
3. `php artisan cache:clear` hoặc xóa cache rec theo key pattern.

---

## 7) Rule kinh doanh quan trọng đã áp dụng

1. **Không đề xuất hàng hết**:
   - mọi block recommendation đều qua `inStock()`.
2. **Fallback an toàn**:
   - recsys lỗi/rỗng vẫn có top-selling.
3. **Không để block “Dành cho bạn” biến mất với user đăng nhập**:
   - personalized rỗng thì fallback có kiểm soát.
4. **Loại trùng lặp giữa các block**:
   - top-selling loại trừ item đã xuất hiện ở recommended.

---

## 8) Các block recommendation trên UI

Trang chủ:
- `Dành cho bạn` (personalized/fallback for logged-in users)
- `Bán chạy theo đơn hàng` (fallback popularity)

Trang chi tiết:
- `Sản phẩm tương tự` (item-based + fallback)
- `Khách thường mua cùng` (co-purchase)

---

## 9) Metrics theo dõi

### 9.1 Offline (model quality)
- Precision@K
- Recall@K
- nDCG@K

### 9.2 Online (business impact)
- CTR của từng block recommendation
- Add-to-cart rate từ recommendation
- Conversion rate từ recommendation
- Revenue attributed to recommendation (giai đoạn sau)

---

## 10) Vấn đề đã gặp và cách xử lý

1. User có mua hàng nhưng không thấy `Dành cho bạn`:
   - nguyên nhân: recsys trả ID hết hàng hoặc rỗng.
   - xử lý: lọc `inStock()` + fallback cho user đăng nhập.

2. Hai user thấy giống nhau:
   - nguyên nhân: recsys chưa train/retrain hoặc cache cũ.
   - xử lý: retrain + clear cache + bổ sung event view/cart/purchase.

3. Tăng dữ liệu test:
   - đã có command seed random lượt xem để tạo tín hiệu hành vi và tăng `products.views`.

---

## 11) Lộ trình nâng cấp tiếp theo

1. Auto retrain scheduler (30 phút/lần).
2. Invalidate cache theo user ngay khi có event mạnh (`add_to_cart`, `purchase`).
3. Add rule diversity (tránh cùng brand/category quá dày).
4. Thử lớp AI reranker cho top-N (không thay thế SAR/BPR lõi).
5. A/B test giữa chiến lược fallback hiện tại và fallback theo segment.

---

## 13) Nâng cấp ổn định (đã triển khai)

Các điểm sau đã được nâng cấp để hệ thống chạy ổn định hơn trong runtime:

1. **Retry + timeout khi gọi recsys**
   - Laravel HTTP client dùng `connectTimeout`, `timeout`, `retry`.
   - Giảm khả năng rỗng recommendation do lỗi mạng thoáng qua.

2. **Fallback user -> session**
   - Khi endpoint `recommend/user/{id}` trả rỗng/lỗi, service tự thử `recommend/session`.
   - Giảm tình trạng user có hành vi nhưng block cá nhân hóa trống.

3. **TTL ngắn cho cache rỗng**
   - Kết quả rỗng chỉ cache ngắn (`60s`) thay vì giữ lâu.
   - Khi dữ liệu mới hoặc recsys hồi phục, hệ thống cập nhật nhanh hơn.

4. **Invalidate cache ngay khi có hành vi mới**
   - Sau `view_product`, `add_to_cart`, `buy_now`, `placeOrder`:
     - xoá key cache recommendation của user/session.
   - Lần tải trang kế tiếp thấy gợi ý thay đổi ngay (near real-time).

5. **Giữ điều kiện kinh doanh an toàn**
   - Vẫn duy trì lọc `inStock()` để không đề xuất hàng hết.
   - Khi personalized rỗng sau lọc, fallback block `Dành cho bạn` cho user đăng nhập.

6. **Auto retrain mỗi 30 phút**
   - Đã thêm lệnh `php artisan recs:retrain --days=180`.
   - Đã schedule trong `routes/console.php` bằng `everyThirtyMinutes()`.
   - Có `withoutOverlapping()` để tránh job chồng nhau khi retrain lâu.

---

## 12) Tài liệu tham chiếu

- Microsoft Recommenders: [https://github.com/recommenders-team/recommenders](https://github.com/recommenders-team/recommenders)
- Introduction: [README Introduction](https://github.com/recommenders-team/recommenders#introduction)
- Algorithms: [Algorithms](https://github.com/recommenders-team/recommenders#algorithms)
- Benchmark: [Algorithm comparison](https://github.com/recommenders-team/recommenders#algorithm-comparison)
