# MỤC LỤC

**CHƯƠNG 1. TỔNG QUAN**

- **1.1.** Tổng quan về website thương mại điện tử
  - 1.1.1. Khái niệm website và website thương mại điện tử
  - 1.1.2. Vai trò của website bán hàng trong hoạt động kinh doanh
  - 1.1.3. Các loại website thương mại điện tử phổ biến
- **1.2.** Tổng quan về hệ thống bán hàng trực tuyến
  - 1.2.1. Chức năng cơ bản của website bán hàng
  - 1.2.2. Quy trình hoạt động của hệ thống bán hàng online
  - 1.2.3. Các xu hướng phát triển website bán hàng hiện nay
- **1.3.** Tổng quan về chatbot AI
  - 1.3.1. Khái niệm chatbot và chatbot AI
  - 1.3.2. Các loại chatbot phổ biến
  - 1.3.3. Ứng dụng chatbot AI trong thương mại điện tử
- **1.4.** Công nghệ sử dụng trong phát triển website và chatbot
  - 1.4.1. Công nghệ phát triển website
  - 1.4.2. Công nghệ trí tuệ nhân tạo và xử lý ngôn ngữ tự nhiên
  - 1.4.3. Cơ sở dữ liệu và hệ thống lưu trữ
- **1.5.** Các nghiên cứu và hệ thống liên quan
  - 1.5.1. Một số website bán hàng tích hợp chatbot
  - 1.5.2. Đánh giá ưu điểm và hạn chế của các hệ thống hiện có
  - 1.5.3. Hệ thống gợi ý sản phẩm và các nghiên cứu liên quan
  - 1.5.4. Công nghệ và quy trình xử lý triển khai trong project

**CHƯƠNG 2. PHÂN TÍCH, THIẾT KẾ VÀ XÂY DỰNG HỆ THỐNG WEBSITE BÁN QUẦN ÁO TÍCH HỢP CHATBOT AI, HỆ THỐNG GỢI Ý SẢN PHẨM VÀ THANH TOÁN ONLINE**

- **2.1.** Giới thiệu về đối tượng áp dụng
  - 2.1.1. Tổng quan về công ty / cửa hàng thời trang
  - 2.1.2. Lĩnh vực hoạt động, các dòng sản phẩm quần áo chính và đặc thù khách hàng
- **2.2.** Phân tích hệ thống hiện tại
  - 2.2.1. Quy trình bán hàng, tư vấn và thanh toán hiện tại
  - 2.2.2. Những hạn chế của phương pháp truyền thống
- **2.3.** Phân tích yêu cầu hệ thống
  - 2.3.1. Yêu cầu chức năng (Use Case Diagram, User Story)
  - 2.3.2. Yêu cầu phi chức năng (hiệu năng, bảo mật, responsive, trải nghiệm người dùng)
- **2.4.** Thiết kế hệ thống
  - 2.4.1. Kiến trúc tổng thể của hệ thống
  - 2.4.2. Thiết kế cơ sở dữ liệu
  - 2.4.3. Thiết kế các chức năng chính của website bán quần áo
- **2.5.** Thiết kế và triển khai các tính năng nâng cao
  - 2.5.1. Thiết kế và tích hợp Chatbot AI hỗ trợ tư vấn quần áo & phong cách
  - 2.5.2. Thiết kế hệ thống gợi ý sản phẩm (dựa trên lịch sử mua, sở thích, phong cách)
  - 2.5.3. Thiết kế và tích hợp thanh toán online (VNPay, MoMo, COD; tùy chọn SePay)
- **2.6.** Triển khai hệ thống
  - 2.6.1. Xây dựng giao diện website (Frontend – Responsive Design)
  - 2.6.2. Lập trình backend, API và tích hợp các tính năng AI
  - 2.6.3. Kiểm thử và vận hành thử nghiệm

**CHƯƠNG 3. ĐÁNH GIÁ KẾT QUẢ ĐẠT ĐƯỢC VÀ ĐỊNH HƯỚNG PHÁT TRIỂN**

- **3.1.** Kết quả xây dựng hệ thống
  - 3.1.1. Kết quả website bán quần áo và giao diện người dùng
  - 3.1.2. Kết quả tích hợp Chatbot AI hỗ trợ tư vấn
  - 3.1.3. Kết quả hệ thống gợi ý sản phẩm
  - 3.1.4. Kết quả tích hợp thanh toán online
- **3.2.** Đánh giá hiệu quả hệ thống
  - 3.2.1. Hiệu quả tư vấn và trải nghiệm khách hàng
  - 3.2.2. Hiệu quả gợi ý sản phẩm và tăng tỷ lệ chuyển đổi mua hàng
  - 3.2.3. Hiệu quả thanh toán và độ an toàn
  - 3.2.4. Đánh giá tổng thể về hiệu năng, bảo mật và độ chính xác của AI
- **3.3.** Ưu điểm nổi bật của hệ thống
- **3.4.** Hạn chế còn tồn tại
- **3.5.** Định hướng phát triển tiếp theo

---

# CHƯƠNG 1. TỔNG QUAN

## 1.1. Tổng quan về website thương mại điện tử

Thương mại điện tử đã trải qua nhiều giai đoạn phát triển: từ những giao dịch đặt hàng qua mạng đơn giản cuối thế kỷ XX, đến hệ sinh thái đa kênh (omni-channel) hiện nay, trong đó website vẫn giữ vai trò trung tâm như một “điểm neo” thông tin, thương hiệu và chuyển đổi. Trong bối cảnh chuyển đổi số được đẩy mạnh ở cấp quốc gia và doanh nghiệp, cùng với sự phổ cập thiết bị kết nối Internet và thói quen mua sắm trực tuyến của người tiêu dùng, website thương mại điện tử không còn là lựa chọn mang tính thử nghiệm mà trở thành một thành phần có tính chiến lược trong kế hoạch kinh doanh dài hạn.

Website thương mại điện tử, hiểu theo nghĩa rộng, là một dạng ứng dụng web phục vụ hoạt động mua bán hoặc cung cấp dịch vụ thương mại trên môi trường mạng; hiểu theo nghĩa hẹp trong đề tài thực hành, thường gắn với mô hình cửa hàng trực tuyến có danh mục sản phẩm, giỏ hàng, thanh toán và quản lý đơn hàng. Việc làm rõ khái niệm, phạm vi và các dạng hình phổ biến của loại hình website này có ý nghĩa kép: về mặt lý thuyết, giúp xác định đối tượng nghiên cứu và từ khóa so sánh với tài liệu trong nước và quốc tế; về mặt thực tiễn, giúp định hướng thiết kế chức năng, lựa chọn công nghệ và tiêu chí đánh giá hiệu quả triển khai (trải nghiệm người dùng, tốc độ xử lý đơn, tích hợp thanh toán và vận chuyển, v.v.).

Nội dung mục 1.1 được cấu trúc thành ba phần logic liên tiếp. Phần đầu trình bày **khái niệm website và website thương mại điện tử**, làm rõ các thành phần kỹ thuật cơ bản và đặc trưng thương mại của loại hình này so với website thông tin thuần túy. Phần tiếp theo phân tích **vai trò của website bán hàng trong hoạt động kinh doanh**, nhấn mạnh mối quan hệ giữa kênh số và chuỗi giá trị (marketing, bán hàng, hậu mãi, phân tích dữ liệu). Phần cuối tổng hợp **các loại website thương mại điện tử phổ biến** theo nhiều tiêu thức phân loại (đối tượng giao dịch, mô hình vận hành, phạm vi địa lý, kiến trúc kỹ thuật), qua đó tạo khung tham chiếu cho việc định vị đề tài hoặc hệ thống cụ thể trong các chương sau.

---

### 1.1.1. Khái niệm website và website thương mại điện tử

**Khái niệm website**

**Website** (trang web, web site) là tập hợp các tài nguyên số được tổ chức dưới một tên miền (domain) hoặc định danh trên mạng, thường bao gồm các trang siêu văn bản (HTML hoặc định dạng tương đương), tệp định kiểu (CSS), mã kịch bản phía trình duyệt (JavaScript) và các đối tượng đa phương tiện như hình ảnh, âm thanh, video. Theo mô hình kiến trúc phổ biến **khách–chủ (client–server)**, trình duyệt web hoặc ứng dụng đóng vai trò **khách (client)** gửi yêu cầu HTTP/HTTPS đến **máy chủ (server)**; máy chủ xử lý yêu cầu và trả về nội dung hoặc dữ liệu (HTML, JSON…) để hiển thị hoặc xử lý tiếp. Địa chỉ truy cập thường được biểu diễn bằng **URL** (Uniform Resource Locator), trong đó giao thức HTTPS (HTTP được mã hóa bằng TLS) hiện là chuẩn được khuyến nghị cho hầu hết các dịch vụ có xử lý dữ liệu cá nhân hoặc thanh toán.

Về mặt tổ chức nội dung, một website có thể chỉ gồm vài trang tĩnh (static website), hoặc là hệ thống động (dynamic website) sinh nội dung theo ngữ cảnh người dùng, phiên làm việc và dữ liệu lấy từ cơ sở dữ liệu hoặc API. Các website hiện đại thường tách lớp giao diện (front-end), lớp xử lý nghiệp vụ và lớp lưu trữ (back-end), cho phép mở rộng quy mô và bảo trì theo mô-đun. Ngoài truy cập qua máy tính, website ngày càng được thiết kế **responsive** (thích ứng kích thước màn hình) hoặc **mobile-first** để phục vụ người dùng điện thoại và máy tính bảng — nhóm chiếm tỷ trọng lớn trong traffic thương mại điện tử.

Như vậy, khái niệm “website” trong luận văn không chỉ là “một trang hiển thị văn bản” mà là **một hệ thống thông tin có cấu trúc**, có thể tích hợp xác thực người dùng, phân quyền, tìm kiếm, biểu mẫu và kết nối với các dịch vụ bên thứ ba — đây chính là nền tảng để phát triển các chức năng thương mại điện tử.

**Khái niệm website thương mại điện tử**

**Thương mại điện tử** (electronic commerce, e-commerce) được các tổ chức quốc tế và tài liệu pháp lý trong nước định nghĩa với các nhấn mạnh hơi khác nhau về phạm vi, nhưng thường xoay quanh ý tưởng: **sử dụng phương tiện điện tử để thực hiện một phần hoặc toàn bộ hoạt động thương mại** (giới thiệu hàng hóa, dịch vụ; đặt hàng; thanh toán; giao kết hợp đồng; hỗ trợ sau bán…). Theo Luật Thương mại điện tử năm 2005 của Việt Nam (và các văn bản hướng dẫn, sửa đổi liên quan), hoạt động thương mại điện tử được quy định trong không gian mạng với các hình thức giao dịch điện tử; người học và nghiên cứu cần đối chiếu bản chính văn bản pháp luật hiện hành khi trích dẫn trong luận văn.

**Website thương mại điện tử** là loại website mà qua đó các bên thực hiện hoặc hỗ trợ thực hiện giao dịch thương mại. Đặc điểm nhận diện thường gặp bao gồm:

- **Danh mục hàng hóa/dịch vụ** có cấu trúc (theo ngành hàng, thuộc tính sản phẩm, biến thể SKU…), cho phép tìm kiếm và lọc.
- **Luồng mua hàng** (shopping flow): thêm vào giỏ, cập nhật số lượng, áp dụng mã giảm giá, chọn địa chỉ giao hàng và phương thức vận chuyển.
- **Thanh toán điện tử hoặc ghi nhận cam kết thanh toán** (thẻ, ví, chuyển khoản, COD…), có thể kết nối cổng thanh toán hoặc đối soát sau.
- **Quản lý đơn hàng** cho phía người mua (theo dõi trạng thái) và phía người bán (xác nhận, đóng gói, giao vận).
- **Tích hợp dữ liệu nghiệp vụ**: kho hàng, giá, khuyến mãi, hóa đơn (nếu có), chính sách đổi trả — nhằm đảm bảo thông tin trên website phản ánh (ít nhất ở mức cho phép) tình trạng thực tế của doanh nghiệp.

Khác với **website giới thiệu doanh nghiệp** (brochure website) chủ yếu cung cấp thông tin tĩnh (giới thiệu, liên hệ, tin tức), website thương mại điện tử mang tính **giao dịch** và **tương tác hai chiều** mạnh hơn: người dùng không chỉ đọc mà còn tạo ra dữ liệu giao dịch (đơn hàng, thanh toán, đánh giá). Khác với **ứng dụng di động độc lập**, website có thể không cần cài đặt từ kho ứng dụng, dễ chia sẻ đường link và được lập chỉ mục bởi công cụ tìm kiếm — song trong thực tế nhiều doanh nghiệp triển khai **song song web và app** để tối ưu trải nghiệm từng kênh.

Tóm lại, website thương mại điện tử có thể được hiểu là **nền tảng giao tiếp và giao dịch** giữa các bên tham gia thị trường, đồng thời là **điểm tích hợp** các quy trình số hóa liên quan đến marketing, bán hàng, vận hành và chăm sóc khách hàng — miễn là các quy trình đó được kết nối với hệ thống web một cách nhất quán và có kiểm soát.

---

### 1.1.2. Vai trò của website bán hàng trong hoạt động kinh doanh

**Website bán hàng** ở đây được hiểu là website thương mại điện tử có mục tiêu chính là **chuyển đổi truy cập thành đơn hàng** (conversion), chứ không chỉ dừng ở mức cung cấp thông tin. Vai trò của website bán hàng trong hoạt động kinh doanh có thể phân tích theo nhiều chiều: tiếp thị và phân phối, vận hành và chi phí, dữ liệu và ra quyết định, thương hiệu và quan hệ khách hàng, cũng như tích hợp đa kênh.

**Thứ nhất, mở rộng phạm vi tiếp thị và phân phối.** Website cho phép doanh nghiệp vượt qua giới hạn địa lý và thời gian mở cửa của cửa hàng vật lý. Khách hàng có thể xem sản phẩm, so sánh và đặt mua ngoài giờ hành chính; doanh nghiệp có thể kết hợp quảng cáo trực tuyến (search, display, mạng xã hội) với **trang đích (landing page)** hoặc trang sản phẩm trên website để đo lường hiệu quả chiến dịch. Trong mô hình đa kênh, website thường đóng vai trò “kho thông tin chuẩn” về giá niêm yết, chương trình khuyến mãi và chính sách, giảm mâu thuẫn thông tin giữa các điểm chạm.

**Thứ hai, chuẩn hóa và minh bạch hóa thông tin sản phẩm.** Trên website, mô tả kỹ thuật, hình ảnh, video hướng dẫn, đánh giá của người mua trước và chính sách bảo hành/đổi trả có thể được trình bày thống nhất, giúp giảm thông tin không đối xứng giữa người bán và người mua ở mức độ nhất định. Điều này không chỉ hỗ trợ quyết định mua mà còn **giảm tải cho đội ngũ tư vấn** nếu nội dung được đầu tư đầy đủ và cập nhật. Tuy nhiên, doanh nghiệp cũng phải chịu trách nhiệm về tính trung thực của thông tin — sai lệch có thể dẫn đến khiếu nại, hoàn trả và tổn hại uy tín.

**Thứ ba, tối ưu chi phí và hiệu quả vận hành.** Một phần quy trình bán hàng có thể được tự động hóa: ghi nhận đơn, gửi email/xác nhận, chuyển trạng thái, thông báo vận chuyển (tùy mức tích hợp). Điều này giúp giảm sai sót nhập liệu thủ công so với đơn hàng qua điện thoại hoặc tin nhắn không có hệ thống. Tuy nhiên, hiệu quả thực tế phụ thuộc vào **chất lượng triển khai hệ thống** (ổn định, bảo mật, tốc độ) và quy trình nội bộ (kho, giao nhận, xử lý đổi trả). Website không tự động thay thế logistics hay quản trị kho nếu các khâu đó chưa được số hóa hoặc phối hợp.

**Thứ tư, thu thập dữ liệu phục vụ ra quyết định.** Dữ liệu hành vi trên website (trang xem, tỷ lệ thoát, funnel mua hàng, nguồn traffic…) khi được gắn với công cụ phân tích và xử lý phù hợp quy định bảo vệ dữ liệu cá nhân, có thể hỗ trợ điều chỉnh danh mục sản phẩm, giá, khuyến mãi và nội dung marketing. Dữ liệu bán hàng (sản phẩm bán chạy, tồn kho theo biến thể, tỷ lệ hoàn…) góp phần cho hoạch định nhập hàng và chiến lược sản phẩm. Cần lưu ý: giá trị của dữ liệu nằm ở **chất lượng, tính nhất quán và khả năng diễn giải đúng**, tránh kết luận vội từ chỉ số mà không hiểu ngữ cảnh.

**Thứ năm, củng cố thương hiệu và niềm tin.** Giao diện nhất quán với nhận diện thương hiệu, điều khoản sử dụng và chính sách bảo mật rõ ràng, hỗ trợ khách hàng qua nhiều kênh (chat, hotline, email), cùng với **bảo mật thanh toán** (HTTPS, tuân thủ chuẩn PCI DSS nếu xử lý thẻ trực tiếp — thường doanh nghiệp nhỏ chọn cổng thanh toán để giảm phạm vi tuân thủ) là các yếu tố góp phần hình thành **niềm tin số**. Niềm tin này có tính tích lũy nhưng cũng dễ tổn thương bởi sự cố bảo mật hoặc dịch vụ hậu mãi kém.

**Tổng hợp:** Website bán hàng không chỉ là “cửa hàng ảo” mà là một **thành phần của hệ thống kinh doanh**, gắn kết marketing–bán hàng–vận hành–chăm sóc khách hàng. Hiệu quả đạt được khi chiến lược kênh trực tuyến phù hợp với năng lực nội bộ và được đo lường bằng các chỉ số rõ ràng (doanh thu, chi phí thu hút khách, tỷ lệ chuyển đổi, chi phí xử lý đơn, điểm hài lòng…).

---

### 1.1.3. Các loại website thương mại điện tử phổ biến

Việc phân loại website thương mại điện tử phụ thuộc vào **tiêu thức** mà người nghiên cứu chọn: đối tượng tham gia giao dịch, mô hình doanh thu, phạm vi địa lý, hay kiến trúc kỹ thuật. Trong thực tế, một website có thể mang đặc điểm của nhiều nhóm (ví dụ vừa B2C vừa có yếu tố marketplace nếu mở cho bên thứ ba vào bán). Dưới đây là các loại hình thường được nhắc tới trong tài liệu học thuật và báo cáo ngành.

**Theo đối tượng tham gia giao dịch**

- **B2C (Business-to-Consumer):** Doanh nghiệp bán hàng hoặc dịch vụ trực tiếp cho người tiêu dùng cá nhân. Đây là mô hình phổ biến trong bán lẻ trực tuyến (thời trang, mỹ phẩm, điện tử tiêu dùng, thực phẩm…). Website B2C thường chú trọng trải nghiệm mua nhanh, hiển thị rõ giá và khuyến mãi, tối ưu trên di động.

- **B2B (Business-to-Business):** Giao dịch giữa doanh nghiệp với doanh nghiệp. Website B2B thường có **bảng giá/báo giá**, đơn hàng số lượng lớn, điều khoản thanh toán công nợ, nhiều tài khoản người mua trong một tổ chức, và quy trình duyệt đơn nội bộ. Chu kỳ bán hàng thường dài hơn B2C, yêu cầu tích hợp ERP/CRM mạnh hơn.

- **C2C (Consumer-to-Consumer):** Cá nhân bán cho cá nhân, thường thông qua **sàn giao dịch** hoặc diễn đàn/rao vặt có cơ chế niêm yết và đánh giá uy tín. Website đóng vai trò trung gian kết nối, xử lý thanh toán tạm giữ (escrow) hoặc quy tắc tranh chấp tùy mô hình.

- **B2G / G2B / G2C:** Giao dịch có sự tham gia của cơ quan nhà nước (đấu thầu, cung cấp dịch vụ công trả phí…). Không phải lúc nào cũng được gọi là “website thương mại điện tử” theo nghĩa bán lẻ, nhưng vẫn thuộc phạm trù thương mại điện tử rộng khi có thanh toán và giao kết điện tử.

**Theo mô hình nền tảng và vai trò trung gian**

- **Website cửa hàng của một nhà bán (single merchant):** Toàn bộ hàng hóa do một chủ thể kinh doanh quản lý. Phù hợp thương hiệu độc lập muốn kiểm soát trải nghiệm end-to-end.

- **Marketplace (sàn thương mại điện tử):** Nền tảng kết nối **nhiều nhà bán** với người mua; sàn thường thu phí giao dịch, quảng cáo hoặc dịch vụ giá trị gia tăng. Website marketplace cần cơ chế **quản lý gian hàng**, khiếu nại, và thường có quy mô lớn về công nghệ và vận hành.

- **D2C (Direct-to-Consumer):** Thương hiệu sản xuất hoặc chủ sở hữu sản phẩm bán **trực tiếp** cho người tiêu dùng, thường qua website/thương mại điện tử của chính mình, giảm bớt trung gian phân phối. Trên website, D2C nhấn mạnh câu chuyện thương hiệu, dữ liệu khách hàng và độ trung thành.

**Theo kênh nội dung và hình thức tiếp cận**

- **Social commerce / livestream commerce:** Mua bán được kích hoạt hoặc hỗ trợ mạnh từ mạng xã hội, video ngắn, livestream. Website có thể là **điểm chốt đơn chính thức**, kênh đồng bộ giá và chính sách, hoặc chỉ là một phần trong chuỗi đa điểm chạm.

- **Mô hình đăng ký (subscription):** Bán gói định kỳ (hàng hóa tiêu hao, phần mềm, nội dung). Website thể hiện gói cước, chu kỳ thanh toán và quản lý gia hạn/hủy.

**Theo phạm vi địa lý và kiến trúc kỹ thuật**

- **Thương mại điện tử nội địa** so với **xuyên biên giới (cross-border e-commerce):** ảnh hưởng đến thuế, hải quan, vận chuyển quốc tế và hỗ trợ đa ngôn ngữ/tiền tệ trên website.

- **Single store / multi-store / đa miền:** Một hệ thống quản trị nhiều “cửa hàng” hoặc thương hiệu con; phù hợp tập đoàn hoặc nhà bán đa khu vực.

- **Website đáp ứng (responsive) và ứng dụng di động kèm theo:** Cùng một hệ sinh thương mại điện tử có thể có web và app; phân loại theo “kênh giao diện” giúp làm rõ yêu cầu thiết kế và đo lường riêng từng kênh.

**Kết luận phần phân loại:** Không có một bảng phân loại duy nhất “đúng tuyệt đối”; người viết luận văn nên **chọn tiêu thức phù hợp với đối tượng nghiên cứu** (ví dụ website bán lẻ thời trang B2C nội địa) và giải thích rõ vì sao các loại hình khác chỉ được nhắc tới mang tính so sánh hoặc giới hạn phạm vi. Việc lựa chọn mô hình còn phụ thuộc quy mô kho, năng lực logistics, chiến lược thương hiệu và khung pháp lý áp dụng.

---

## 1.2. Tổng quan về hệ thống bán hàng trực tuyến

**Hệ thống bán hàng trực tuyến** (online sales system) trong phạm vi luận văn được hiểu là tập hợp có tổ chức gồm **giao diện web (và/hoặc ứng dụng di động)**, **lớp xử lý nghiệp vụ**, **cơ sở dữ liệu**, cùng các **tích hợp bên ngoài** (cổng thanh toán, đơn vị vận chuyển, SMS/email, kế toán…) nhằm hỗ trợ toàn bộ hoặc một phần chuỗi giá trị từ **tiếp thị – bán hàng – thu tiền – giao hàng – hậu mãi**. Khác với khái niệm “website” thuần trình bày ở mục 1.1, ở đây nhấn mạnh **tính hệ thống**: các thành phần phải phối hợp thống nhất, có quy trình và trạng thái rõ ràng, tránh tình trạng “có trang web bán hàng” nhưng vận hành tách rời (ví dụ đơn hàng phải nhập tay sang bảng tính hoặc không đối soát được thanh toán).

Từ góc nhìn kiến trúc phần mềm, hệ thống bán hàng trực tuyến thường được mô tả theo các lớp: **lớp trình bày** (presentation layer) phục vụ người mua và giao diện quản trị; **lớp ứng dụng** (application / business logic) xử lý giỏ hàng, giá, khuyến mãi, đơn hàng, phân quyền; **lớp dữ liệu** (data layer) lưu trữ sản phẩm, khách hàng, giao dịch; **lớp tích hợp** (integration layer) kết nối API hoặc webhook với bên thứ ba. Tùy quy mô, toàn bộ có thể triển khai trên một **ứng dụng đơn khối (monolith)** hoặc tách thành **microservice** (ví dụ tách dịch vụ thanh toán, thông báo) — điểm chung là người dùng cuối vẫn trải nghiệm một luồng mua hàng liền mạch.

Mục 1.2 làm rõ ba nội dung: **chức năng cơ bản** mà một website bán hàng thường phải có hoặc mở rộng; **quy trình hoạt động** điển hình từ lúc khách vào xem đến lúc hoàn tất giao dịch và hậu mãi; **xu hướng phát triển** gần đây để đặt hệ thống thiết kế/thực hiện trong luận văn trong bối cảnh công nghệ và thị trường hiện tại.

---

### 1.2.1. Chức năng cơ bản của website bán hàng

Chức năng của website bán hàng có thể nhóm theo đối tượng sử dụng chính là **khách hàng (người mua)** và **quản trị viên / nội bộ doanh nghiệp (người bán)**. Dưới đây là các nhóm chức năng “nền tảng” thường được coi là tối thiểu để hệ thống có thể vận hành bán lẻ trực tuyến có kiểm soát.

**a) Hiển thị và tìm kiếm sản phẩm**

- **Danh mục / ngành hàng:** Phân cấp danh mục giúp người dùng duyệt theo nhu cầu (ví dụ: thời trang nam → áo → áo sơ mi).
- **Trang chi tiết sản phẩm:** Tên, mô tả, thuộc tính (màu, size…), SKU, giá, khuyến mãi, hình ảnh/video, tồn kho hiển thị (tùy chính sách), đánh giá (nếu có).
- **Tìm kiếm và lọc:** Ô tìm theo từ khóa, kết hợp lọc theo giá, thương hiệu, thuộc tính — cần thiết khi số lượng SKU lớn.

**b) Giỏ hàng và đặt hàng**

- **Giỏ hàng (shopping cart):** Thêm/xóa/sửa số lượng, tính tạm tính; lưu theo phiên (guest) hoặc tài khoản.
- **Thanh toán (checkout):** Thu thập hoặc chọn địa chỉ giao hàng, chọn phương thức vận chuyển, chọn phương thức thanh toán (COD, chuyển khoản, ví, thẻ, cổng thanh toán…), áp dụng mã giảm giá, hiển thị tổng cộng (gồm thuế, phí ship nếu có).
- **Xác nhận đơn:** Tạo mã đơn, gửi thông báo (email/SMS tùy cấu hình), hiển thị trang “đặt hàng thành công” hoặc hướng dẫn thanh toán online.

**c) Tài khoản khách hàng**

- Đăng ký/đăng nhập, quản lý **hồ sơ** (họ tên, email, số điện thoại).
- **Sổ địa chỉ** giao hàng, đặt địa chỉ mặc định.
- **Lịch sử đơn hàng**, tra cứu trạng thái, yêu cầu hỗ trợ/đổi trả (nếu doanh nghiệp triển khai).

**d) Quản trị nội dung và hàng hóa (admin)**

- CRUD **sản phẩm**, biến thể, giá, hình ảnh, trạng thái hiển thị.
- Quản lý **đơn hàng:** xem chi tiết, cập nhật trạng thái (chờ xác nhận, đang giao, hoàn thành, hủy…), in phiếu giao (nếu cần).
- Quản lý **khuyến mãi/coupon** (theo phạm vi đề tài).
- Quản lý **người dùng** và **phân quyền** (admin, nhân viên kho, CSKH…) tùy quy mô tổ chức.

**e) Tích hợp thanh toán và logistics**

- **Cổng thanh toán / ví điện tử:** Chuyển hướng sang cổng, nhận kết quả trả về (return URL) và/hoặc **thông báo giao dịch (IPN/webhook)** để cập nhật trạng thái thanh toán tin cậy.
- **Đơn vị vận chuyển:** Tích hợp tính phí, tạo vận đơn, theo dõi mã vận đơn — có thể thủ công ở quy mô nhỏ, tự động hóa ở quy mô lớn.

**f) Các chức năng mở rộng thường gặp**

- **Quản lý tồn kho** (theo biến thể), cảnh báo hết hàng.
- **Đánh giá sản phẩm**, Q&A.
- **Tin tức / blog**, banner khuyến mãi.
- **Thống kê báo cáo** doanh thu, sản phẩm bán chạy (dashboard).
- **Chat / chatbot**, tích hợp CRM, gửi email marketing — tùy chiến lược.

Như vậy, “chức năng cơ bản” không chỉ là danh sách màn hình mà phản ánh **mạch nghiệp vụ** tối thiểu: từ **thông tin hàng hóa** → **cam kết mua** → **thanh toán/giao hàng** → **theo dõi sau bán**. Khi viết luận văn thực hành, sinh viên có thể đối chiếu từng nhóm chức năng với phân hệ được cài đặt trong đề tài (ví dụ Laravel + Blade, cổng VNPay/MoMo, v.v.).

---

### 1.2.2. Quy trình hoạt động của hệ thống bán hàng online

Quy trình bán hàng online có thể mô tả theo **hai góc nhìn song song**: (1) **luồng phía khách hàng** (customer journey); (2) **luồng phía doanh nghiệp và hệ thống** (order fulfilment & payment reconciliation). Hai luồng này gặp nhau tại **đơn hàng** và **bản ghi thanh toán**.

**Luồng phía khách hàng (mua hàng)**

1. **Truy cập & khám phá:** Người dùng vào trang chủ, danh mục hoặc landing page từ quảng cáo; sử dụng tìm kiếm/lọc để thu hẹp lựa chọn.
2. **Xem chi tiết & quyết định:** Đọc mô tả, xem giá/khuyến mãi, chọn biến thể (màu, size), kiểm tra chính sách đổi trả.
3. **Thêm giỏ & điều chỉnh:** Cập nhật số lượng, áp dụng mã giảm giá (nếu có).
4. **Thanh toán (checkout):** Đăng nhập hoặc mua với tư cách khách (nếu được phép), nhập/chọn địa chỉ, phương thức giao hàng và thanh toán.
5. **Xác nhận:** Hệ thống tạo đơn, hiển thị mã đơn; nếu thanh toán online, người dùng được chuyển sang cổng thanh toán hoặc giao diện thanh toán tích hợp.
6. **Theo dõi:** Khách xem trạng thái đơn trong tài khoản; nhận thông báo khi đơn được xác nhận, giao cho đơn vị vận chuyển, hoàn thành hoặc khi có sự cố.

**Luồng phía hệ thống & doanh nghiệp (xử lý đơn và thanh toán)**

Sau khi đơn được tạo, phía máy chủ thường thực hiện các bước logic sau (có thể tự động hoặc bán tự động tùy cấu hình):

1. **Ghi nhận đơn hàng:** Lưu chi tiết dòng hàng, giá tại thời điểm mua, phí vận chuyển, mã khuyến mãi đã áp dụng — nhằm tránh tranh chấp khi giá sản phẩm thay đổi sau đó.
2. **Kiểm tra tồn kho & cam kết hàng:** Theo chính sách doanh nghiệp, có thể trừ tồn ngay hoặc sau khi thanh toán thành công (tránh oversell tùy thiết kế).
3. **Thanh toán:** Với COD, đơn có thể ở trạng thái “chờ xác nhận” hoặc “chờ thanh toán khi nhận hàng” tùy mô hình. Với **thanh toán online**, hệ thống tạo bản ghi thanh toán ở trạng thái chờ, chờ cổng xác nhận; **IPN/webhook** từ cổng là kênh cập nhật tin cậy (tránh chỉ dựa vào trang return sau khi người dùng đóng trình duyệt).
4. **Xác nhận & chuẩn bị hàng:** Nhân viên hoặc quy tắc tự động chuyển đơn sang trạng thái đang xử lý, lấy hàng, đóng gói.
5. **Giao vận:** Tạo vận đơn, bàn giao đơn vị vận chuyển, cập nhật mã tracking cho khách.
6. **Hoàn tất & hậu mãi:** Giao hàng thành công, xử lý đổi trả/bảo hành, đóng vòng đời đơn; kích hoạt khảo sát hoặc chương trình khách hàng trung thành (nếu có).

**Lưu ý phương pháp:** Khi trình bày trong luận văn, có thể minh họa bằng **sơ đồ luồng (flowchart)** hoặc **sơ đồ trình tự (sequence diagram)** giữa trình duyệt – máy chủ ứng dụng – cổng thanh toán – cơ sở dữ liệu, nhằm thể hiện hiểu biết về tích hợp và điểm cần bảo mật (xác thực chữ ký IPN, idempotent xử lý giao dịch trùng).

---

### 1.2.3. Các xu hướng phát triển website bán hàng hiện nay

Thị trường và công nghệ biến đổi nhanh; dưới đây là các **xu hướng** thường được đề cập trong báo cáo ngành và tài liệu chuyên môn, có thể dùng làm cơ sở so sánh khi đánh giá hệ thống trong đề tài (ưu điểm/hạn chế, khả năng mở rộng).

**1) Ưu tiên trải nghiệm trên di động (mobile-first) và ứng dụng web tiến bộ (PWA)**  
Lưu lượng mua sắm từ điện thoại chiếm tỷ trọng lớn; website được thiết kế **thích ứng màn hình**, tối ưu tốc độ tải, nút bấm và form phù hợp ngón tay. **PWA** cho phép “cài” shortcut, làm việc ngoại tuyến một phần, bắt gần trải nghiệm app mà không bắt buộc qua app store — phù hợp doanh nghiệp vừa và nhỏ.

**2) Cá nhân hóa và gợi ý thông minh (AI / machine learning)**  
Gợi ý sản phẩm theo lịch sử xem/mua, tìm kiếm ngữ nghĩa, segment khách hàng để hiển thị khuyến mãi phù hợp. Xu hướng này đi kèm **trách nhiệm minh bạch** và tuân thủ quy định về dữ liệu cá nhân.

**3) Đa kênh và thương mại xã hội (omni-channel, social commerce)**  
Khách bắt đầu hành trình từ mạng xã hội, livestream, video ngắn rồi về website để thanh toán chính thức. Hệ thống cần **đồng bộ giá, kho, chương trình khuyến mãi** giữa các điểm chạm để tránh trải nghiệm phân mảnh.

**4) Kiến trúc “headless” / API-first**  
Tách lớp giao diện (front-end) và nghiệp vụ (back-end) qua API, cho phép cùng một nền tảng phục vụ web, app, kiosk — linh hoạt nhưng tăng độ phức tạp triển khai và vận hành, thường thấy ở doanh nghiệp lớn hoặc SaaS thương mại điện tử.

**5) Thanh toán linh hoạt: ví, mã QR, trả góp / mua trước trả sau (BNPL)**  
Người tiêu dùng mong đợi nhiều lựa chọn thanh toán an toàn; BNPL phổ biến ở một số thị trường nhưng cần tuân thủ quy định tín dụng và hiển thị điều khoản rõ ràng.

**6) Bền vững và trách nhiệm xã hội (ESG) trong giao tiếp thương hiệu**  
Thông tin về nguồn gốc sản phẩm, đóng gói thân thiện môi trường, logistics xanh — không phải “chức năng kỹ thuật” thuần túy nhưng ảnh hưởng nội dung website và niềm tin khách hàng.

**7) An toàn thông tin và quyền riêng tư**  
Tấn công mạng, lừa đảo thanh toán, rò rỉ dữ liệu khiến **bảo mật** (HTTPS, xác thực đa yếu tố cho admin, kiểm thử bảo mật) và **tuân thủ** (chính sách cookie, đồng ý thu thập dữ liệu) trở thành yêu cầu nền tảng chứ không chỉ “tùy chọn nâng cao”.

**8) Giao hàng nhanh và minh bạch trạng thái**  
Kỳ vọng thời gian giao rút ngắn, theo dõi realtime; hệ thống cần hiển thị trạng thái rõ ràng và xử lý khiếu nại kịp thời.

**9) Trải nghiệm nội dung phong phú (video, AR thử sản phẩm)**  
Video review, xem sản phẩm 360°, thử đồng hồ/kính bằng AR — tăng độ tin cậy và thời gian tương tác trên site.

Nhìn tổng thể, xu hướng không thay thế hoàn toàn các chức năng cốt lõi ở mục 1.2.1, mà **nâng cao mức độ cạnh tranh và chi phí triển khai**. Luận văn nên nêu rõ phạm vi đề tài áp dụng những xu hướng nào (ví dụ: responsive + cổng thanh toán + quản trị đơn hàng) và giải thích lý do không triển khai các hạng mục nặng về AI/headless nếu nằm ngoài phạm vi.

---

**Gợi ý tài liệu tham khảo (cần tra cứu bản chính khi trích dẫn trong luận văn):** Luật Thương mại điện tử và các văn bản hướng dẫn tại Việt Nam; báo cáo e-Economy / e-Conomy (theo từng năm); tài liệu OECD, UNCTAD về thương mại điện tử toàn cầu; sách giáo trình quản trị thương mại điện tử; báo cáo/whitepaper của các tổ chức nghiên cứu thị trường về hành vi mua sắm số (cập nhật theo năm viết luận văn).

---

## 1.3. Tổng quan về chatbot AI

Chatbot là thành phần giao tiếp tự động giữa người dùng và hệ thống thông qua văn bản (hoặc giọng nói). Trong bối cảnh thương mại điện tử, chatbot giúp rút ngắn thời gian phản hồi, hỗ trợ tư vấn trước bán, giải đáp chính sách và điều hướng khách hàng đến sản phẩm phù hợp. Khi kết hợp với mô hình ngôn ngữ lớn (LLM), chatbot AI có thể hiểu ngữ cảnh tự nhiên tốt hơn chatbot kịch bản thuần túy, từ đó nâng chất lượng hội thoại và tăng khả năng chuyển đổi đơn hàng.

Về bản chất, chatbot AI không thay thế hoàn toàn nhân sự chăm sóc khách hàng, mà đóng vai trò “tầng hỗ trợ đầu tiên”: xử lý các câu hỏi lặp lại, sàng lọc nhu cầu, gợi ý hành động phù hợp (xem sản phẩm, kiểm tra đơn, liên hệ bộ phận chuyên sâu). Giá trị thực tế của chatbot phụ thuộc vào dữ liệu ngữ cảnh, quy tắc an toàn và khả năng tích hợp với hệ thống nghiệp vụ.

### 1.3.1. Khái niệm chatbot và chatbot AI

**Chatbot** là chương trình phần mềm mô phỏng hội thoại giữa người và máy. Chatbot truyền thống thường dựa trên kịch bản cố định (menu, từ khóa, FAQ), phù hợp bài toán có phạm vi hẹp và câu hỏi lặp lại.

**Chatbot AI** là chatbot ứng dụng trí tuệ nhân tạo, đặc biệt là xử lý ngôn ngữ tự nhiên (NLP) và gần đây là mô hình ngôn ngữ lớn (LLM), để hiểu ý định người dùng và tạo phản hồi linh hoạt hơn. Trong mô hình triển khai phổ biến hiện nay, backend ứng dụng sẽ:

- Thu thập tin nhắn và lịch sử hội thoại gần nhất.
- Ghép prompt hệ thống theo mục tiêu nghiệp vụ.
- Bơm thêm ngữ cảnh (danh mục sản phẩm, chính sách, dữ liệu liên quan).
- Gọi API mô hình AI và trả kết quả về giao diện chat.

Từ góc nhìn kỹ thuật, chatbot AI trong đề tài không nhất thiết cần huấn luyện lại mô hình từ đầu; thay vào đó dùng prompt engineering, kiểm soát đầu vào/đầu ra và lớp kiểm duyệt để đảm bảo phản hồi hữu ích và an toàn.

### 1.3.2. Các loại chatbot phổ biến

Có thể phân loại chatbot theo cơ chế hoạt động:

- **Rule-based chatbot:** hoạt động theo luật/flow định trước; dễ kiểm soát, chi phí thấp, nhưng khó xử lý câu hỏi ngoài kịch bản.
- **Retrieval chatbot:** tìm câu trả lời từ kho tri thức hoặc FAQ; phù hợp hệ thống có tài liệu nội bộ rõ ràng.
- **Generative AI chatbot (LLM-based):** sinh câu trả lời linh hoạt theo ngữ cảnh; trải nghiệm tự nhiên hơn nhưng cần kiểm soát ảo giác thông tin.
- **Hybrid chatbot:** kết hợp rule-based và AI sinh; thực tế doanh nghiệp thường chọn mô hình này để cân bằng ổn định và linh hoạt.

Ngoài ra, theo kênh triển khai có chatbot web widget, chatbot mạng xã hội (Messenger/Zalo/Telegram), chatbot nội bộ doanh nghiệp, hoặc chatbot omnichannel đồng bộ nhiều kênh.

**Loại chatbot đang dùng trong project:** Hệ thống hiện tại thuộc nhóm **Generative AI chatbot (LLM-based) có định hướng hybrid**. Cụ thể, phần tạo câu trả lời sử dụng mô hình ngôn ngữ lớn qua API (OpenAI-compatible), đồng thời backend áp dụng các lớp kiểm soát mang tính rule-based như: giới hạn tốc độ gửi tin, validate định dạng/độ dài message, chèn system prompt theo vai trò trợ lý bán hàng, và bơm ngữ cảnh sản phẩm từ cơ sở dữ liệu. Vì vậy, chatbot trong đề tài không phải rule-based thuần, cũng không phải retrieval thuần, mà là mô hình AI sinh có kiểm soát nghiệp vụ.

### 1.3.3. Ứng dụng chatbot AI trong thương mại điện tử

Trong website bán hàng, chatbot AI có thể hỗ trợ ở nhiều điểm chạm:

1. **Tư vấn sản phẩm:** gợi ý sản phẩm theo nhu cầu mô tả tự nhiên (mức giá, mục đích, kích cỡ).
2. **Giải đáp chính sách:** vận chuyển, đổi trả, bảo hành, thanh toán.
3. **Hỗ trợ chuyển đổi:** dẫn khách đến trang sản phẩm/giỏ hàng/checkout.
4. **Hỗ trợ sau bán:** hướng dẫn tra cứu đơn và trạng thái xử lý.

Lợi ích kỳ vọng gồm tăng tỷ lệ phản hồi tức thì, giảm tải nhân sự trực tuyến và tăng mức hài lòng khách hàng. Tuy nhiên, doanh nghiệp cần thiết kế cơ chế fallback sang người thật khi câu hỏi vượt phạm vi hoặc có khiếu nại phức tạp.

---

## 1.4. Công nghệ sử dụng trong phát triển website và chatbot

Mục này trình bày nhóm công nghệ cốt lõi cho hệ thống: công nghệ web, công nghệ AI/NLP cho chatbox, và nền tảng dữ liệu/lưu trữ.

### 1.4.1. Công nghệ phát triển website

Website trong project được phát triển theo mô hình **Laravel monolith mở rộng bằng service phụ trợ**, trong đó phần giao diện được render phía server và bổ sung tương tác bằng JavaScript ở phía client. Cụ thể:

- **Ngôn ngữ và framework backend:**  
  Sử dụng **PHP** với **Laravel** để triển khai các phân hệ chính: danh mục sản phẩm, giỏ hàng, checkout, quản lý đơn hàng, hồ sơ người dùng, trang quản trị, API nội bộ và cơ chế middleware bảo vệ route.

- **Cơ chế tổ chức mã nguồn:**  
  Áp dụng mô hình **MVC** (Controller, Model, View), dùng Eloquent ORM để thao tác dữ liệu, Form Request/validate để kiểm soát đầu vào, và Service layer cho các luồng nghiệp vụ quan trọng (thanh toán, gợi ý, AI context).

- **Công nghệ frontend:**  
  Dùng **Blade Template Engine** để render giao diện shop/admin, kết hợp **JavaScript thuần** cho các tương tác client-side như widget chat, thao tác nhanh trên trang sản phẩm và cập nhật trạng thái giao diện.

- **API trong hệ thống:**  
  Các endpoint API được khai báo trong `routes/api.php`, gồm nhóm chat (`POST /api/chat`) và recommendation (`/api/recommendations/*`). Cách tổ chức này giúp website vừa phục vụ giao diện SSR, vừa cung cấp dữ liệu cho dịch vụ ngoài (recsys service).

- **Thanh toán và tích hợp ngoài:**  
  Hệ thống tích hợp các cổng **VNPay, MoMo, SePay**. Kết quả thanh toán được đối soát qua **IPN/webhook** để cập nhật trạng thái đơn hàng tin cậy, tránh phụ thuộc hoàn toàn vào return URL từ phía trình duyệt.

- **Cache và hiệu năng:**  
  Sử dụng cache của Laravel cho các tác vụ như rate limit chatbox, lưu ngữ cảnh tạm thời và tối ưu các truy vấn lặp. Trong môi trường chạy compose, có service **Redis** để phục vụ nhu cầu cache/message nhanh.

- **Môi trường triển khai phát triển:**  
  Project dùng **Docker Compose** với các container chính: `laravel-app` (PHP 8.3 CLI chạy `php artisan serve`), `recsys-service` (FastAPI) và `redis`. Cách triển khai này giúp đồng nhất môi trường chạy giữa các máy và thuận tiện mở rộng dịch vụ.

Nhìn tổng thể, stack công nghệ trên phù hợp đề tài thực nghiệm vì đáp ứng được cả yêu cầu phát triển nhanh, tính tách lớp nghiệp vụ, khả năng tích hợp AI/gợi ý và tính thực tiễn khi triển khai đa dịch vụ.

### 1.4.2. Công nghệ trí tuệ nhân tạo và xử lý ngôn ngữ tự nhiên

Khối AI và NLP trong project được triển khai theo hướng **LLM-as-a-Service**: ứng dụng Laravel không tự huấn luyện mô hình ngôn ngữ, mà gọi mô hình bên ngoài qua API và bổ sung lớp xử lý ngữ cảnh nghiệp vụ ở phía server.

**a) Công nghệ mô hình và giao thức tích hợp**

- Chatbox sử dụng endpoint `POST /api/chat` do `ChatController` xử lý.
- Backend gọi provider qua chuẩn **OpenAI-compatible API** (`/chat/completions`) với các tham số model, temperature, max_tokens.
- Hệ thống hỗ trợ cấu hình linh hoạt qua biến môi trường: `AI_PROVIDER`, `AI_BASE_URL`, `AI_API_KEY`, `AI_MODEL`, `AI_MODEL_FALLBACKS`.
- Ngoài nhánh OpenAI-compatible, code cũng có nhánh xử lý riêng cho provider Gemini, giúp mở rộng khi thay đổi nhà cung cấp.

**b) Kỹ thuật NLP áp dụng trong đề tài**

- **Prompt engineering:** xây dựng system prompt theo vai trò trợ lý chăm sóc khách hàng cho website bán hàng.
- **Context injection (RAG nhẹ):** chèn khối dữ liệu sản phẩm tóm tắt từ `AiProductContextService` vào system prompt khi bật cấu hình, giúp phản hồi bám đúng danh mục thực tế.
- **Quản lý lịch sử hội thoại ngắn hạn:** request gửi mảng `messages` (role/content), cho phép mô hình giữ ngữ cảnh cuộc hội thoại gần nhất.

Điểm quan trọng là đề tài không triển khai vector database hay pipeline retrieval phức tạp; thay vào đó dùng cách “RAG nhẹ” dựa trên dữ liệu sản phẩm active đã được tóm tắt và cache để giảm tải truy vấn.

**c) Cơ chế trải nghiệm thời gian thực**

- Chatbox hỗ trợ **streaming SSE** (server-sent events) để hiển thị câu trả lời theo từng phần, cải thiện cảm nhận phản hồi tức thời.
- Khi không bật streaming, hệ thống trả kết quả ở dạng JSON đồng bộ.

**d) Cơ chế an toàn và ổn định khi vận hành AI**

- **Rate limiting** theo IP ở backend để tránh lạm dụng endpoint chat công khai.
- **Input validation** cho số lượng message, role hợp lệ và độ dài nội dung để giảm rủi ro prompt injection cơ bản và lỗi hệ thống.
- **Fallback model** khi model chính bị giới hạn tốc độ (429/rate limit), tăng tính sẵn sàng dịch vụ.
- **Ẩn khóa API phía server**, client không truy cập trực tiếp provider AI.

Tổng thể, công nghệ AI/NLP của đề tài theo hướng thực dụng: tận dụng sức mạnh LLM qua API, bổ sung lớp kiểm soát và ngữ cảnh nghiệp vụ tại backend để đạt cân bằng giữa chất lượng trả lời, chi phí triển khai và khả năng vận hành ổn định trong môi trường thương mại điện tử.

### 1.4.3. Cơ sở dữ liệu và hệ thống lưu trữ

Hệ thống dữ liệu của project được tổ chức theo mô hình “một nguồn nghiệp vụ chính + một tầng lưu trữ mô hình gợi ý”, trong đó cơ sở dữ liệu quan hệ phục vụ giao dịch và dịch vụ recommendation lưu artifact tách biệt.

**a) Cơ sở dữ liệu nghiệp vụ (Laravel)**

Dữ liệu giao dịch chính được quản lý trong database quan hệ của ứng dụng Laravel, bao gồm các nhóm:

- **Nhóm người dùng và hồ sơ:** tài khoản, vai trò, địa chỉ giao hàng.
- **Nhóm sản phẩm:** sản phẩm, biến thể, tồn kho, danh mục, thương hiệu.
- **Nhóm đơn hàng – thanh toán:** order, order_items, payment, lịch sử trạng thái đơn.
- **Nhóm vận hành AI/gợi ý:** cài đặt chatbox AI (`ai_chat_settings`) và sự kiện hành vi người dùng (`user_item_events`).

Riêng dữ liệu theo dõi hành vi cho recommendation được chuẩn hóa dưới dạng event với các trường chính như `user_id`, `session_id`, `product_id`, `event_type`, `weight`, `occurred_at`, giúp huấn luyện mô hình theo tín hiệu implicit-feedback.

**b) Dữ liệu thanh toán và tính nhất quán tồn kho**

Đối với đơn online, hệ thống lưu bản ghi thanh toán ở trạng thái chờ và cập nhật kết quả qua IPN/webhook. Để đảm bảo toàn vẹn dữ liệu tồn kho, project bổ sung mốc `inventory_committed_at` trong đơn hàng nhằm đánh dấu thời điểm đã commit trừ kho, tránh trừ lặp khi retry hoặc nhận thông báo trùng.

**c) Cache, session và dữ liệu tạm**

Tầng cache được dùng cho các tác vụ cần phản hồi nhanh:

- Rate limiting cho chatbox theo cửa sổ thời gian.
- Cache ngữ cảnh sản phẩm cho AI chat để giảm truy vấn lặp.
- Một số trạng thái phiên/ngữ cảnh tạm phục vụ trải nghiệm người dùng.

Trong môi trường compose, Redis được chạy như một service hỗ trợ xử lý dữ liệu tạm và tăng tốc truy cập.

**d) Lưu trữ model của hệ thống gợi ý**

Khối recommendation (FastAPI) không ghi model vào database giao dịch, mà lưu dưới dạng artifact JSON trong thư mục storage của service:

- `sar_model.json`
- `bpr_model.json`
- `products.json`

Khi service khởi động, các artifact này được nạp vào bộ nhớ (`STATE`) để suy luận nhanh; khi huấn luyện lại (`/train`), model mới được ghi đè và dùng cho các request gợi ý tiếp theo.

Với kiến trúc lưu trữ như trên, hệ thống đạt được hai mục tiêu: (i) dữ liệu giao dịch thương mại điện tử luôn tập trung và nhất quán trong Laravel; (ii) dữ liệu mô hình AI/recommendation được tách lớp, thuận tiện nâng cấp thuật toán mà không ảnh hưởng trực tiếp đến schema nghiệp vụ cốt lõi.

---

## 1.5. Các nghiên cứu và hệ thống liên quan

Khảo sát các hệ thống hiện có giúp xác định khoảng trống nghiên cứu và lý do chọn giải pháp trong đề tài.

### 1.5.1. Một số website bán hàng tích hợp chatbot

Nhiều nền tảng thương mại điện tử hiện nay triển khai chatbot ở dạng trợ lý ảo trên website/app. Điểm chung thường thấy:

- Tư vấn sản phẩm theo câu hỏi tự nhiên.
- Trả lời FAQ tự động (giao hàng, hoàn trả, khuyến mãi).
- Điều hướng khách đến trang sản phẩm/đơn hàng.

Các hệ thống lớn thường kết hợp chatbot với trung tâm hỗ trợ đa kênh và dữ liệu khách hàng để cá nhân hóa tốt hơn.

### 1.5.2. Đánh giá ưu điểm và hạn chế của các hệ thống hiện có

**Ưu điểm:** phản hồi nhanh, giảm tải CSKH, chuẩn hóa thông tin trả lời, hỗ trợ 24/7.  
**Hạn chế:** dễ sai ngữ cảnh khi thiếu dữ liệu nội bộ, khó xử lý yêu cầu ngoại lệ, rủi ro bảo mật nếu thiết kế API không an toàn.

Từ khảo sát này, đề tài định hướng chatbot theo mô hình hybrid: AI xử lý câu hỏi phổ biến, kết hợp điều hướng sang chức năng hệ thống và cơ chế hỗ trợ thủ công khi cần.

---

### 1.5.3. Hệ thống gợi ý sản phẩm và các nghiên cứu liên quan

Hệ thống gợi ý (recommender system) là thành phần phân tích dữ liệu hành vi và dữ liệu sản phẩm để đề xuất mặt hàng phù hợp cho từng người dùng hoặc ngữ cảnh truy cập. Trong thương mại điện tử, gợi ý giúp tăng khả năng khám phá sản phẩm, tăng giá trị đơn hàng và cải thiện trải nghiệm cá nhân hóa.

**Khái niệm hệ thống gợi ý và vai trò trong bán hàng trực tuyến**

Hệ thống gợi ý là cơ chế xếp hạng danh sách sản phẩm theo mức phù hợp dự đoán. Vai trò chính:

- Hỗ trợ khách tìm sản phẩm nhanh hơn trong danh mục lớn.
- Tăng CTR, tỷ lệ chuyển đổi và doanh thu bổ sung.
- Cải thiện trải nghiệm người dùng mới thông qua gợi ý theo phiên.

**Các phương pháp gợi ý phổ biến**

- **Content-based filtering:** dựa trên thuộc tính sản phẩm và lịch sử quan tâm của người dùng.
- **Collaborative filtering:** dựa trên mẫu hành vi tương đồng giữa người dùng/sản phẩm.
- **Hybrid recommender:** kết hợp nhiều tín hiệu để khắc phục nhược điểm từng phương pháp.
- **Learning-to-rank / reranking:** tái xếp hạng danh sách ứng viên theo mục tiêu tối ưu cuối.

**Ứng dụng hệ thống gợi ý trong website thương mại điện tử**

Các vị trí triển khai phổ biến:

- Gợi ý trên trang chủ (dành cho bạn).
- Gợi ý tương tự trên trang chi tiết sản phẩm.
- Gợi ý mua kèm hoặc “khách hàng cũng mua”.
- Gợi ý sau mua nhằm tăng tái mua.

Hiệu quả được đánh giá qua chỉ số online (CTR, CVR, AOV) và offline (Precision@K, Recall@K, nDCG@K).

---

**Công nghệ phát triển hệ thống gợi ý**

**Dữ liệu hành vi người dùng và đặc trưng sản phẩm**

Dữ liệu đầu vào cho gợi ý gồm:

- Sự kiện hành vi: xem sản phẩm, thêm giỏ, mua hàng.
- Dữ liệu định danh: user_id hoặc session_id cho người dùng chưa đăng nhập.
- Metadata sản phẩm: danh mục, giá, trạng thái hoạt động, mức độ phổ biến.

Việc chuẩn hóa sự kiện và trọng số hành vi là bước quan trọng để mô hình học được tín hiệu có ý nghĩa.

**Thuật toán gợi ý sử dụng trong đề tài (SAR và BPR)**

Đề tài sử dụng pipeline hai tầng:

- **SAR** để tạo tập ứng viên dựa trên tương quan hành vi giữa các sản phẩm.
- **BPR** để rerank ứng viên theo mức phù hợp với từng actor (user/session).

Thiết kế này giúp cân bằng giữa tốc độ suy luận và chất lượng xếp hạng, phù hợp môi trường triển khai dịch vụ gợi ý độc lập.

**Kiến trúc triển khai dịch vụ gợi ý (FastAPI, API, Docker)**

Hệ thống gợi ý triển khai như một service Python độc lập:

- **FastAPI** cung cấp endpoint train/infer/evaluate.
- Kết nối dữ liệu với Laravel qua API nội bộ.
- Lưu mô hình ở storage service, nạp vào bộ nhớ khi khởi động.
- Đóng gói bằng Docker để triển khai đồng nhất giữa môi trường dev và production.

Kiến trúc tách dịch vụ giúp giảm coupling với ứng dụng web chính, thuận lợi nâng cấp thuật toán trong tương lai.

---

**Một số nền tảng thương mại điện tử có tích hợp gợi ý sản phẩm**

Nhiều nền tảng lớn triển khai gợi ý theo nhiều bối cảnh: trang chủ cá nhân hóa, trang sản phẩm tương tự, mua kèm, email remarketing. Dù kiến trúc cụ thể khác nhau, các hệ thống thành công thường có điểm chung là dữ liệu hành vi đủ lớn, vòng lặp A/B testing liên tục và khả năng triển khai model theo thời gian gần thực.

**Đánh giá ưu điểm và hạn chế của các mô hình gợi ý hiện có**

**Ưu điểm:** tăng doanh thu bổ sung, hỗ trợ khám phá danh mục, cải thiện trải nghiệm cá nhân hóa.  
**Hạn chế:** cold-start cho user/item mới, lệch phổ biến (popularity bias), yêu cầu dữ liệu sạch và hạ tầng theo dõi sự kiện ổn định.

Từ đó, đề tài chọn giải pháp vừa sức với dữ liệu thực tế: dùng mô hình implicit-feedback, kiến trúc service tách biệt và có cơ chế đánh giá định kỳ để cải thiện dần chất lượng gợi ý.

---

### 1.5.4. Công nghệ và quy trình xử lý triển khai trong project

Phần này mô tả trực tiếp các công nghệ và luồng xử lý đã được triển khai trong project thực nghiệm, bám theo code hiện có thay vì mô tả lý thuyết tổng quát.

**Công nghệ sử dụng trong project**

Hệ thống được xây dựng theo hướng tách lớp nghiệp vụ bán hàng và dịch vụ gợi ý, trong đó website thương mại điện tử là trung tâm điều phối.

**a) Khối website bán hàng**

- **Laravel (PHP)** đóng vai trò backend chính, xử lý nghiệp vụ sản phẩm, giỏ hàng, đơn hàng, thanh toán và trang quản trị.
- **Blade + JavaScript** dùng cho giao diện người dùng (shop/admin), bao gồm widget chat AI phía client.
- **API nội bộ** qua `routes/api.php` để phục vụ các chức năng AI chat và recommendation export.

**b) Khối chatbot AI**

- API chat triển khai tại endpoint `POST /api/chat`.
- Backend gọi mô hình AI qua giao thức HTTP theo chuẩn OpenAI-compatible (`chat/completions`), cấu hình bằng biến môi trường (`AI_BASE_URL`, `AI_API_KEY`, `AI_MODEL`, `AI_MODEL_FALLBACKS`).
- Hỗ trợ hai chế độ phản hồi: JSON thông thường và streaming SSE.
- Tích hợp ngữ cảnh sản phẩm bằng `AiProductContextService`, có cơ chế bật/tắt theo cấu hình quản trị.

**c) Khối hệ thống gợi ý**

- Dịch vụ gợi ý tách riêng bằng **FastAPI (Python)**.
- Thuật toán sử dụng pipeline hai tầng: **SAR** để tạo tập ứng viên và **BPR** để rerank theo user/session.
- Model và metadata được lưu thành artifact JSON trong thư mục storage của service.
- Service cung cấp endpoint train, infer và evaluate; Laravel gọi qua HTTP để lấy danh sách sản phẩm gợi ý.

**d) Hạ tầng triển khai**

- Docker Compose dùng để chạy đồng thời `laravel-app`, `recsys-service` và `redis`.
- Kênh dữ liệu nội bộ giữa Laravel và recsys service có thể gắn bearer token để hạn chế truy cập trái phép.

**Quy trình xử lý chatbot AI trong hệ thống**

Luồng xử lý chatbox trong project được thực hiện theo các bước:

1. Người dùng mở widget chat trên giao diện shop và gửi nội dung.
2. API `POST /api/chat` nhận request, kiểm tra rate limit theo IP và validate số lượng/độ dài messages.
3. Hệ thống tạo system prompt theo ngữ cảnh website; nếu bật “product catalog”, backend ghép thêm khối dữ liệu sản phẩm tóm tắt.
4. Backend gọi AI provider bằng model chính; khi gặp giới hạn tốc độ, hệ thống thử tuần tự các model fallback.
5. Kết quả trả về cho client dưới dạng JSON hoặc stream SSE; giao diện hiển thị phản hồi theo thời gian thực nếu bật streaming.

Điểm kỹ thuật quan trọng của luồng này là: (i) không lộ API key lên client; (ii) có giới hạn tốc độ để bảo vệ endpoint công khai; (iii) có cơ chế fallback model để tăng khả năng sẵn sàng.

**Quy trình xử lý hệ thống gợi ý sản phẩm**

Luồng recommendation được triển khai theo mô hình train offline + infer online:

1. Laravel ghi nhận sự kiện hành vi (xem sản phẩm, thêm giỏ, mua hàng) vào bảng sự kiện.
2. Recsys service gọi API export từ Laravel để lấy interactions và danh mục sản phẩm active.
3. Endpoint `/train` huấn luyện mô hình SAR và BPR, sau đó lưu model vào storage.
4. Khi người dùng truy cập trang chủ/trang chi tiết, Laravel gọi endpoint gợi ý tương ứng (`/recommend/user`, `/recommend/session`, `/recommend/item`).
5. Recsys trả danh sách product_id theo điểm số; Laravel ánh xạ sang dữ liệu sản phẩm đang active để hiển thị block gợi ý.
6. Nếu mô hình chưa sẵn sàng hoặc không có kết quả, hệ thống dùng danh sách fallback (ví dụ top-selling/featured) để không làm rỗng giao diện.

Quy trình này giúp tách biệt tải tính toán mô hình khỏi website chính, giảm coupling và thuận lợi mở rộng thuật toán ở các phiên bản sau.

**Quy trình thanh toán online và cập nhật tồn kho**

Project triển khai thanh toán online theo hướng cập nhật trạng thái dựa trên tín hiệu tin cậy từ cổng thanh toán:

1. Khi đặt đơn với phương thức online, hệ thống tạo order ở trạng thái chờ thanh toán và tạo bản ghi payment trạng thái pending.
2. Người dùng được chuyển sang cổng thanh toán; sau đó có thể quay lại website qua return URL.
3. Hệ thống nhận IPN/webhook từ cổng thanh toán để xác nhận giao dịch thành công/thất bại.
4. Khi payment được xác nhận completed, order được chuyển trạng thái phù hợp và mới thực hiện commit trừ tồn kho.
5. Cơ chế `inventory_committed_at` được dùng để đảm bảo idempotent, tránh trừ kho trùng khi nhận lại thông báo hoặc retry.

Với cách thiết kế này, tồn kho được đồng bộ chặt với trạng thái thanh toán thực, giảm sai lệch do người dùng hủy hoặc thoát giữa chừng tại cổng online.

---

# CHƯƠNG 2. PHÂN TÍCH, THIẾT KẾ VÀ XÂY DỰNG HỆ THỐNG WEBSITE BÁN QUẦN ÁO TÍCH HỢP CHATBOT AI, HỆ THỐNG GỢI Ý SẢN PHẨM VÀ THANH TOÁN ONLINE

Chương này trình bày đối tượng áp dụng, phân tích hiện trạng và yêu cầu, thiết kế kiến trúc – dữ liệu – chức năng, thiết kế các tính năng nâng cao (chatbot AI, gợi ý sản phẩm, thanh toán online) và bước triển khai thử nghiệm, làm cơ sở cho Chương 3 đánh giá kết quả.

## 2.1. Giới thiệu về đối tượng áp dụng

### 2.1.1. Tổng quan về công ty / cửa hàng thời trang

Đối tượng áp dụng của đề tài là mô hình **cửa hàng thời trang bán lẻ trực tuyến** (B2C), trong đó doanh nghiệp hoặc hộ kinh doanh kinh doanh quần áo, giày dép và phụ kiện thông qua website thương mại điện tử. Trên thực tế, loại hình này thường kết hợp nhiều kênh (website, mạng xã hội, sàn TMĐT); luận văn tập trung vào **website** như kênh chính để chuẩn hóa danh mục, giá, trạng thái đơn và thanh toán.

Phần hệ thống minh họa trong đề tài đóng vai trò **bản triển khai thực nghiệm**: đủ chức năng bán hàng, quản trị và tích hợp AI/gợi ý/thanh toán. Khi trình bày theo bối cảnh một doanh nghiệp cụ thể, sinh viên có thể bổ sung tên thương hiệu, địa bàn, quy mô nhân sự và định hướng thị trường mục tiêu (phải đảm bảo tính trung thực nếu dùng số liệu khảo sát thực).

### 2.1.2. Lĩnh vực hoạt động, các dòng sản phẩm quần áo chính và đặc thù khách hàng

**Lĩnh vực hoạt động:** bán lẻ thời trang (may sẵn), có thể mở rộng phụ kiện (túi, mũ, thắt lưng) tùy danh mục triển khai trong hệ thống.

**Dòng sản phẩm chính (minh họa trong đề tài):** phân nhánh theo danh mục nội bộ — ví dụ thời trang nam/nữ/trẻ em, theo mùa (hoặc theo nhu cầu: công sở, thể thao, thường ngày). Mỗi sản phẩm có thể có **biến thể** (màu, size) để phản ánh đặc thù ngành hàng may mặc.

**Đặc thù khách hàng:** người mua là cá nhân, thường ưu tiên **tiện lợi, minh bạch giá, hình ảnh và mô tả rõ ràng**, nhu cầu **tư vấn nhanh** (size, phối đồ) và **cá nhân hóa** (gợi ý theo sở thích). Kênh trực tuyến phải tương thích **thiết bị di động** do tỷ lệ truy cập từ điện thoại cao.

---

## 2.2. Phân tích hệ thống hiện tại

### 2.2.1. Quy trình bán hàng, tư vấn và thanh toán hiện tại

Trước khi áp dụng mô hình đề xuất trong luận văn, phần lớn các website thương mại điện tử hiện nay đã hỗ trợ quy trình mua sắm trực tuyến tương đối hoàn chỉnh, cho phép khách hàng chủ động thực hiện các thao tác từ tìm kiếm sản phẩm đến đặt hàng và thanh toán.

Ở giai đoạn đầu, khách hàng truy cập vào website để tìm kiếm và tham khảo sản phẩm thông qua các chức năng như danh mục, thanh tìm kiếm hoặc bộ lọc. Thông tin sản phẩm thường được hiển thị tương đối đầy đủ, bao gồm hình ảnh, giá bán, mô tả và một số thuộc tính cơ bản như màu sắc, kích thước. Một số hệ thống có bổ sung các mục hiển thị như sản phẩm liên quan hoặc sản phẩm phổ biến nhằm hỗ trợ người dùng trong quá trình lựa chọn.

Trong giai đoạn tư vấn, website có thể tích hợp các chức năng trò chuyện trực tuyến hoặc hỗ trợ thông qua các nền tảng mạng xã hội. Hoạt động này giúp duy trì sự tương tác giữa khách hàng và cửa hàng trong quá trình tìm hiểu sản phẩm, đồng thời hỗ trợ giải đáp các thắc mắc phát sinh trước khi quyết định mua hàng.

Tiếp theo, khách hàng thêm sản phẩm vào giỏ hàng và thực hiện quy trình đặt hàng (checkout), bao gồm nhập thông tin giao hàng, lựa chọn phương thức vận chuyển và phương thức thanh toán. Nhiều website đã tích hợp các cổng thanh toán trực tuyến, cho phép người dùng thực hiện giao dịch một cách thuận tiện thông qua nhiều hình thức khác nhau. Sau khi thanh toán, hệ thống tiếp nhận thông tin giao dịch từ các dịch vụ trung gian để cập nhật trạng thái đơn hàng.

Sau khi hoàn tất đặt hàng, hệ thống ghi nhận đơn hàng và tiến hành xử lý theo các bước như xác nhận, đóng gói và vận chuyển. Khách hàng có thể theo dõi tình trạng đơn hàng thông qua tài khoản cá nhân hoặc các thông báo được gửi từ hệ thống trong suốt quá trình xử lý.

Nhìn chung, quy trình bán hàng trên các website thương mại điện tử hiện nay đã được tổ chức theo hướng tự động hóa, bao phủ hầu hết các bước trong vòng đời mua sắm của khách hàng, từ tiếp cận sản phẩm đến hoàn tất giao dịch và theo dõi sau bán.

### 2.2.2. Những hạn chế của phương thức truyền thống

Mặc dù quy trình bán hàng trực tuyến hiện nay đã được số hóa ở mức cơ bản, nhiều website vẫn vận hành theo phương thức truyền thống ở các khâu quan trọng, dẫn đến một số hạn chế nổi bật:

- **Khả năng tư vấn còn thụ động:** người dùng phải tự tìm hiểu hoặc chờ nhân viên hỗ trợ; hệ thống chưa đủ năng lực tư vấn theo ngữ cảnh cá nhân (phong cách, lịch sử xem/mua, nhu cầu thời điểm hiện tại).
- **Cá nhân hóa gợi ý chưa hiệu quả:** dữ liệu hành vi (xem sản phẩm, thêm giỏ, mua hàng) chưa được khai thác đầy đủ để xây dựng danh sách gợi ý theo từng người dùng hoặc từng phiên truy cập.
- **Xử lý thanh toán và trạng thái đơn có thể thiếu đồng bộ:** nếu không triển khai chuẩn luồng return URL + IPN/webhook và cơ chế idempotent, hệ thống dễ phát sinh sai lệch giữa trạng thái giao dịch và trạng thái đơn hàng.
- **Khai thác dữ liệu sau bán còn hạn chế:** dữ liệu đơn hàng và tương tác khách hàng chủ yếu phục vụ vận hành ngắn hạn, chưa tạo thành vòng lặp học tập để cải thiện trải nghiệm và tối ưu chuyển đổi.

Những hạn chế này chính là cơ sở để đề tài đề xuất mô hình tích hợp **chatbot AI**, **hệ thống gợi ý sản phẩm** và **thanh toán online chuẩn hóa** (VNPAY, MoMo, COD; tùy chọn SePay), nhằm nâng cao mức độ tự động hóa và cá nhân hóa cho website bán quần áo.

---

## 2.3. Phân tích yêu cầu hệ thống

### 2.3.1. Yêu cầu chức năng (Use Case Diagram, User Story)

Trong phạm vi đề xuất của luận văn, yêu cầu chức năng được thiết kế theo hướng nâng cấp website bán quần áo từ mô hình giao dịch cơ bản thành hệ thống có khả năng tư vấn và cá nhân hóa theo dữ liệu hành vi. Trọng tâm đề xuất gồm ba trục chính: **(i) chatbot AI hỗ trợ tư vấn**, **(ii) hệ thống gợi ý sản phẩm**, và **(iii) thanh toán online chuẩn hóa** bên cạnh luồng COD.

**Use Case Diagram của phương án đề xuất:**

- Nhóm use case quản trị và vận hành: `docs/thesis/use-case-diagrams/images/uc-admin-operations.png`
- Nhóm use case AI chat và recommendation: `docs/thesis/use-case-diagrams/images/uc-ai-recommendation.png`

**Các tác nhân trong mô hình đề xuất:**

- **Khách hàng:** tương tác mua sắm, nhận tư vấn AI, nhận gợi ý và thực hiện thanh toán.
- **Quản trị viên:** quản trị dữ liệu nghiệp vụ và cấu hình thành phần AI.
- **Cổng thanh toán:** xử lý giao dịch online và gửi thông báo đối soát.
- **Dịch vụ gợi ý (recsys-service):** huấn luyện và phục vụ API gợi ý.
- **AI Provider:** xử lý hội thoại ngôn ngữ tự nhiên cho chatbot.

**Yêu cầu chức năng đề xuất theo phân hệ**

1. **Phân hệ tư vấn thông minh (AI Chatbot)**
   - Hỗ trợ hội thoại theo ngữ cảnh mua sắm ngay trên giao diện website.
   - Cho phép cấu hình bật/tắt, lời chào, mức sử dụng ngữ cảnh sản phẩm.
   - Hỗ trợ phản hồi thường và phản hồi theo luồng (streaming) để tăng tính tương tác.

2. **Phân hệ gợi ý sản phẩm cá nhân hóa**
   - Thu thập và chuẩn hóa sự kiện hành vi (xem, thêm giỏ, mua).
   - Tách dịch vụ gợi ý độc lập để huấn luyện mô hình và cung cấp API dự đoán.
   - Hiển thị gợi ý theo ngữ cảnh người dùng/trang truy cập (trang chủ, trang chi tiết).

3. **Phân hệ thanh toán online**
   - Duy trì song song COD và cổng thanh toán trực tuyến (VNPay, MoMo; tùy chọn SePay).
   - Chuẩn hóa luồng thanh toán gồm: tạo giao dịch, xử lý return URL, xử lý IPN/webhook.
   - Đồng bộ trạng thái payment và order theo cơ chế idempotent để đảm bảo nhất quán dữ liệu.

4. **Phân hệ quản trị và vận hành**
   - Quản trị danh mục sản phẩm, thuộc tính biến thể, tồn kho và đơn hàng.
   - Quản trị cấu hình chatbot AI và theo dõi báo cáo vận hành cơ bản.
   - Tạo nền dữ liệu phục vụ huấn luyện và cải tiến recommendation theo chu kỳ.

**User Story trọng tâm của phương án đề xuất**

- Là **khách hàng**, tôi muốn được chatbot hỗ trợ tư vấn nhanh để rút ngắn thời gian lựa chọn sản phẩm.
- Là **khách hàng**, tôi muốn hệ thống gợi ý sản phẩm phù hợp với hành vi mua sắm của mình.
- Là **khách hàng**, tôi muốn thanh toán online thuận tiện và theo dõi trạng thái đơn hàng rõ ràng.
- Là **quản trị viên**, tôi muốn điều chỉnh cấu hình AI và theo dõi hiệu quả vận hành trên cùng hệ thống.

Tổng hợp lại, 2.3.1 tập trung xác lập yêu cầu chức năng cho **mô hình đề xuất**, trong đó các chức năng lõi được thiết kế để liên kết chặt giữa bán hàng truyền thống với lớp AI và cá nhân hóa nhằm nâng cao chất lượng trải nghiệm người dùng.

### 2.3.2. Yêu cầu phi chức năng (hiệu năng, bảo mật, responsive, trải nghiệm người dùng)

- **Hiệu năng:** thời gian phản hồi chấp nhận được cho xem sản phẩm, giỏ hàng, đặt hàng, gọi gợi ý.
- **Tính sẵn sàng:** hệ thống vẫn bán hàng cơ bản khi recommendation/chatbox tạm lỗi (fallback).
- **Bảo mật:** xác thực người dùng, bảo vệ endpoint nội bộ bằng token, không lộ API key AI ở client; xác thực chữ ký giao dịch cổng thanh toán.
- **Toàn vẹn dữ liệu:** trạng thái thanh toán và tồn kho nhất quán; xử lý **idempotent** khi nhận lại IPN.
- **Khả năng mở rộng:** tách service gợi ý độc lập để nâng cấp thuật toán không ảnh hưởng lõi website.
- **Responsive & UX:** giao diện shop và admin **thích ứng nhiều kích thước màn hình**; thông báo, luồng checkout và trạng thái thanh toán **dễ hiểu**; hỗ trợ trải nghiệm mua sắm liền mạch.

**Ràng buộc và giả định phân tích:** môi trường thử nghiệm có thể dùng Docker Compose (Laravel, recsys-service, Redis); chất lượng gợi ý phụ thuộc dữ liệu hành vi; chatbot phụ thuộc AI provider; thanh toán giả định cổng trả kết quả đúng chuẩn IPN/return.

---

## 2.4. Thiết kế hệ thống

### 2.4.1. Kiến trúc tổng thể của hệ thống

Hệ thống được tổ chức theo hướng **tách lớp nghiệp vụ bán hàng** và **dịch vụ gợi ý**, đồng thời tích hợp **cổng thanh toán** và **AI provider** bên ngoài. Tóm tắt kiến trúc (chi tiết công nghệ và luồng xử lý đã trình bày ở Chương 1, mục 1.5.4):

- **Laravel (PHP):** backend chính — sản phẩm, giỏ hàng, đơn hàng, thanh toán, quản trị; API chat và export dữ liệu gợi ý.
- **Blade + JavaScript:** giao diện shop/admin, widget chat; build frontend (Vite) tùy cấu hình project.
- **Chatbot AI:** endpoint nội bộ (ví dụ `POST /api/chat`), gọi API theo kiểu OpenAI-compatible, cấu hình qua biến môi trường; tùy chọn ngữ cảnh sản phẩm từ service.
- **Recsys-service (FastAPI):** train/infer/evaluate; mô hình SAR + BPR; lưu artifact; Laravel gọi HTTP.
- **Hạ tầng:** Docker Compose; Redis có thể dùng cho queue/cache/cache session tùy triển khai.

### 2.4.2. Thiết kế cơ sở dữ liệu

Thiết kế cơ sở dữ liệu của đề tài được xây dựng theo mô hình quan hệ, trong đó dữ liệu được chuẩn hóa theo nhóm nghiệp vụ để bảo đảm tính nhất quán, dễ mở rộng và thuận lợi cho tích hợp các chức năng thông minh. Trọng tâm thiết kế gồm ba yêu cầu: (i) quản lý đầy đủ vòng đời mua sắm trực tuyến, (ii) hỗ trợ các nội dung đề xuất như chatbot AI, hệ thống gợi ý và thanh toán online, và (iii) bảo đảm khả năng truy vấn báo cáo trong quá trình vận hành thực tế.

Về nguyên tắc tổng quát, đề tài sử dụng khóa chính định danh cho từng thực thể, khóa ngoại để duy trì toàn vẹn tham chiếu và trường thời gian (`created_at`, `updated_at`) để theo dõi vòng đời dữ liệu. Cách tiếp cận này giúp hệ thống tránh trùng lặp dữ liệu, dễ truy vết khi phát sinh lỗi nghiệp vụ, đồng thời tạo điều kiện để mở rộng chức năng mà không phải thay đổi cấu trúc lõi quá nhiều.

Xét theo phạm vi dữ liệu, cơ sở dữ liệu được chia thành bốn cụm chính:

1. **Cụm dữ liệu nền tảng (master data):**
   - `users`, `addresses` lưu tài khoản và thông tin giao nhận.
   - `categories`, `brands`, `products`, `product_variants`, `product_images` lưu danh mục và thông tin sản phẩm theo biến thể.
   - `inventories`, `stock_movements`, `suppliers` phục vụ theo dõi tồn kho và luồng nhập/xuất.

2. **Cụm dữ liệu giao dịch thương mại điện tử:**
   - `carts`, `cart_items` mô tả giai đoạn chuẩn bị mua hàng.
   - `orders`, `order_items` là lõi của nghiệp vụ đặt hàng.
   - `order_status_histories` ghi nhận lịch sử thay đổi trạng thái đơn hàng để phục vụ kiểm soát vận hành.
   - `payments`, `refunds` ghi nhận giao dịch thanh toán và nghiệp vụ hoàn tiền.

3. **Cụm dữ liệu hỗ trợ AI và cá nhân hóa:**
   - `ai_chat_settings` lưu cấu hình chatbot ở mức hệ thống.
   - `chat_conversations`, `chat_messages` lưu lịch sử hội thoại theo phiên/người dùng, giúp bảo toàn ngữ cảnh và cho phép xem lại khi đăng nhập.
   - `user_item_events` ghi nhận hành vi người dùng theo dạng sự kiện, là dữ liệu đầu vào cho recommendation.

4. **Cụm dữ liệu hỗ trợ phân tích và báo cáo vận hành:**
   - dữ liệu bán hàng và thanh toán được lưu có cấu trúc theo thời gian, cho phép tổng hợp doanh thu, sản phẩm bán chạy, xu hướng chuyển trạng thái đơn, và hiệu quả từng phương thức thanh toán.

Mối quan hệ giữa các bảng được thiết kế theo hướng “một thực thể trung tâm - nhiều thực thể chi tiết”. Cụ thể, `users` liên kết đến `orders`; `orders` liên kết đến `order_items`, `payments`, `order_status_histories`; `payments` liên kết đến `refunds`; `products` liên kết đến `product_variants`, `inventories`, `user_item_events`. Đối với chatbot, `chat_conversations` là thực thể cha và `chat_messages` là thực thể con theo quan hệ một-nhiều. Cấu trúc này giúp dữ liệu nghiệp vụ rõ ràng, dễ biểu diễn trong ERD và thuận lợi khi viết truy vấn theo từng ngữ cảnh sử dụng.

Về ràng buộc nghiệp vụ, các trường trạng thái và phương thức thanh toán được chuẩn hóa bằng tập giá trị hữu hạn để bảo đảm đồng bộ giữa giao diện, backend và luồng xử lý tích hợp. Ví dụ, trạng thái đơn hàng và trạng thái thanh toán được lưu tách biệt, giúp hệ thống xử lý chính xác các tình huống như chờ thanh toán, thanh toán thành công, thất bại hoặc hoàn tiền. Đây là điểm quan trọng để tránh mâu thuẫn dữ liệu giữa trạng thái giao dịch và trạng thái xử lý đơn.

Về hiệu năng, các chỉ mục (index) được đặt tại các cột truy vấn thường xuyên như mã đơn hàng, trạng thái, khóa ngoại (`user_id`, `order_id`, `product_id`, `conversation_id`) và mốc thời gian nghiệp vụ. Cách đặt chỉ mục theo hành vi truy vấn thực tế giúp giảm thời gian phản hồi cho các tác vụ phổ biến như tra cứu đơn hàng, tải lịch sử hội thoại, tổng hợp sản phẩm bán chạy và thống kê doanh thu theo kỳ.

Đối với dữ liệu đề xuất chatbot AI, việc bổ sung `chat_conversations` và `chat_messages` giúp giải quyết hai bài toán thực tế: (i) duy trì tính liên tục của hội thoại khi người dùng quay lại hệ thống, và (ii) tạo dữ liệu nền cho đánh giá chất lượng tư vấn theo ngữ cảnh. Bên cạnh đó, bảng `ai_chat_settings` cho phép cấu hình linh hoạt mà không phải sửa mã nguồn ở từng lần điều chỉnh nghiệp vụ.

Đối với dữ liệu đề xuất gợi ý sản phẩm, bảng `user_item_events` được thiết kế theo mô hình event log, lưu loại sự kiện, trọng số và thời điểm phát sinh. Cách lưu này phù hợp cho cả xử lý online (gợi ý gần thời gian thực) và xử lý offline (huấn luyện định kỳ), đồng thời cho phép mở rộng thêm loại sự kiện mới mà không làm ảnh hưởng đến cấu trúc đơn hàng cốt lõi.

Đối với thanh toán online, dữ liệu trong `orders`, `payments`, `order_status_histories` và `refunds` được thiết kế để hỗ trợ luồng xác thực nhiều bước (redirect, return URL, IPN/webhook) và cơ chế cập nhật idempotent. Điều này giúp hệ thống giữ tính toàn vẹn dữ liệu ngay cả khi nhận thông báo giao dịch lặp hoặc người dùng thao tác lại nhiều lần.

Trong phần trình bày luận văn, nên sử dụng một sơ đồ ERD tổng quan cho toàn bộ đề tài ở mục này, tập trung vào nhóm bảng và quan hệ lõi; các sơ đồ chi tiết cho từng đề xuất (chatbot, recommendation, thanh toán) sẽ được trình bày sâu hơn ở các mục 2.5.x. Cách tổ chức này vừa bảo đảm tính bao quát của chương thiết kế, vừa giữ được trọng tâm phân tích chuyên sâu cho các nội dung mới.

Tổng hợp lại, thiết kế cơ sở dữ liệu của đề tài không chỉ đáp ứng nhu cầu lưu trữ giao dịch thông thường của website bán hàng mà còn đóng vai trò nền tảng dữ liệu cho các chức năng nâng cao dựa trên AI và phân tích hành vi. Đây là điều kiện quan trọng để hệ thống có thể vận hành ổn định trong hiện tại và tiếp tục mở rộng trong các giai đoạn phát triển tiếp theo.

### 2.4.3. Thiết kế các chức năng chính của website bán quần áo

- **Cửa hàng (shop):** duyệt danh mục, tìm kiếm/lọc, chi tiết sản phẩm và biến thể, giỏ hàng, checkout, theo dõi đơn.
- **Tài khoản khách hàng:** đăng ký/đăng nhập, hồ sơ, địa chỉ, lịch sử đơn.
- **Quản trị:** CRUD sản phẩm và đơn hàng, báo cáo, cấu hình chatbot.
- **Tích hợp:** cổng thanh toán (redirect + IPN), dịch vụ gợi ý, API chat.

---

## 2.5. Thiết kế và triển khai các tính năng nâng cao

### 2.5.1. Thiết kế và tích hợp Chatbot AI hỗ trợ tư vấn quần áo & phong cách

Chatbot AI trong đề tài được thiết kế như một thành phần tư vấn thông minh tích hợp trực tiếp vào website bán hàng, trong đó giao diện web là lớp tương tác với khách hàng, backend Laravel đóng vai trò điều phối nghiệp vụ, và dịch vụ LLM bên ngoài (OpenAI-compatible API) thực hiện sinh phản hồi. Mục tiêu thiết kế là hỗ trợ tư vấn sản phẩm theo ngữ cảnh mua sắm, rút ngắn thời gian ra quyết định và tăng khả năng chuyển đổi từ hội thoại sang hành động mua hàng.

Về kiến trúc logic, luồng xử lý được tổ chức theo chuỗi: **Client widget -> API ChatController -> lớp tổng hợp ngữ cảnh -> AI provider -> trả kết quả về UI**. Cách tách lớp này giúp hệ thống dễ kiểm soát lỗi, thuận lợi mở rộng nhà cung cấp AI và giảm phụ thuộc trực tiếp giữa giao diện với dịch vụ bên ngoài.

Về lý do lựa chọn, đề tài ưu tiên hướng tích hợp **OpenAI-compatible API** thay vì xây dựng mô hình AI cục bộ hoặc tự thiết kế giao thức suy luận riêng vì bốn nguyên nhân chính. Thứ nhất, phạm vi đồ án tập trung vào bài toán nghiệp vụ thương mại điện tử, nên cần một phương án cho phép triển khai nhanh và ổn định để dành nguồn lực cho phần tích hợp dữ liệu sản phẩm, luồng mua hàng và trải nghiệm người dùng. Thứ hai, sử dụng API chuẩn giúp giảm đáng kể chi phí hạ tầng (GPU, vận hành mô hình, giám sát tài nguyên), đồng thời hạn chế rủi ro kỹ thuật khi self-host LLM trong môi trường tài nguyên giới hạn. Thứ ba, cách tiếp cận này cho phép linh hoạt thay đổi nhà cung cấp hoặc phiên bản mô hình mà ít tác động tới kiến trúc backend do lớp điều phối đã được chuẩn hóa qua HTTP API. Thứ tư, so với các phương án tự huấn luyện hoặc phục vụ mô hình local, lựa chọn API chuẩn phù hợp hơn với mục tiêu chứng minh năng lực thiết kế hệ thống end-to-end trong thời gian thực hiện luận văn.

Tuy nhiên, đề tài vẫn bảo toàn định hướng mở rộng về sau: nếu có hạ tầng phù hợp, lớp tích hợp hiện tại có thể được thay bằng mô hình on-premise/local mà không cần thay đổi lớn ở widget giao diện và nghiệp vụ lõi. Do đó, quyết định chọn OpenAI-compatible API ở giai đoạn này được xem là lựa chọn tối ưu giữa tính khả thi triển khai, chất lượng phản hồi và chi phí vận hành.

Trong giai đoạn tiếp nhận yêu cầu, hệ thống áp dụng kiểm tra dữ liệu đầu vào nghiêm ngặt cho mảng `messages` (vai trò, nội dung, số lượng), tùy chọn `stream`, mã phiên hội thoại và `guest_token`. Cơ chế này bảo đảm request đúng cấu trúc trước khi xử lý, giảm rủi ro lỗi định dạng và hạn chế các tình huống lạm dụng API. Sau bước xác thực, backend xác định ngữ cảnh phiên hiện tại rồi lựa chọn một trong hai cơ chế phản hồi:

- **Phản hồi thường (JSON):** phù hợp cho các môi trường không yêu cầu hiển thị token theo thời gian thực.
- **Phản hồi streaming:** trả dữ liệu theo luồng để cải thiện trải nghiệm hội thoại và giảm cảm giác chờ.

Một điểm quan trọng trong thiết kế là nguyên tắc **AI có kiểm soát ngữ cảnh nghiệp vụ**. Thay vì để mô hình trả lời thuần theo tri thức tổng quát, hệ thống chủ động ghép dữ liệu sản phẩm nội bộ vào system prompt khi cấu hình cho phép. Khối ngữ cảnh này được xây dựng bởi `AiProductContextService`, bao gồm dữ liệu nền (catalog overview) và dữ liệu liên quan truy vấn gần nhất của người dùng (retrieval theo nội dung câu hỏi). Nguồn dữ liệu lấy trực tiếp từ các bảng sản phẩm, danh mục, tồn kho và các chỉ số mức độ quan tâm, vì vậy phản hồi bám sát thông tin thực tế của website.

Nhờ cơ chế ghép ngữ cảnh động, chatbot có thể tư vấn theo các tình huống thường gặp của thương mại điện tử thời trang như: gợi ý sản phẩm theo nhu cầu (mục đích sử dụng, giới tính, phong cách), giải thích thông tin giá và tồn kho, định hướng thao tác mua hàng (xem chi tiết, thêm giỏ, checkout), và xử lý các câu hỏi ngoài phạm vi bằng phản hồi an toàn. Đây là điểm khác biệt giữa chatbot nghiệp vụ và chatbot hội thoại chung.

Để bảo đảm khả năng vận hành nhất quán, đề tài thiết kế các kịch bản tư vấn chuẩn theo chuỗi **nhận diện nhu cầu -> truy xuất ngữ cảnh -> sinh phản hồi -> điều hướng hành động** như sau:

1. **Kịch bản tư vấn chọn sản phẩm theo nhu cầu mặc**
   - **Đầu vào điển hình:** người dùng mô tả mục đích sử dụng (đi làm, đi chơi, tập thể thao), giới tính, ngân sách, hoặc phong cách mong muốn.
   - **Dữ liệu hệ thống dùng để trả lời:** danh mục sản phẩm đang active, mức giá, mức tồn kho, và nhóm sản phẩm liên quan từ `AiProductContextService`.
   - **Đầu ra kỳ vọng:** chatbot đề xuất 3-5 lựa chọn phù hợp kèm lý do ngắn gọn, ưu tiên mặt hàng còn hàng.
   - **Hành động tiếp theo:** gợi ý người dùng xem chi tiết sản phẩm hoặc lọc thêm theo khoảng giá.

2. **Kịch bản giải đáp thông tin sản phẩm cụ thể**
   - **Đầu vào điển hình:** câu hỏi về giá, chất liệu, tồn kho, hoặc danh mục của một sản phẩm cụ thể.
   - **Dữ liệu hệ thống dùng để trả lời:** thông tin sản phẩm đã được tổng hợp trong context (tên, giá, category, mức quan tâm, tồn kho).
   - **Đầu ra kỳ vọng:** phản hồi trực tiếp, ngắn gọn, bám sát dữ liệu nội bộ thay vì suy diễn ngoài hệ thống.
   - **Hành động tiếp theo:** đề xuất thao tác thêm vào giỏ hoặc so sánh với sản phẩm tương tự.

3. **Kịch bản điều hướng hành động mua hàng**
   - **Đầu vào điển hình:** người dùng hỏi cách mua nhanh, cách thanh toán, hoặc thao tác checkout.
   - **Dữ liệu hệ thống dùng để trả lời:** luồng nghiệp vụ chuẩn của website (xem sản phẩm -> thêm giỏ -> thanh toán -> theo dõi đơn).
   - **Đầu ra kỳ vọng:** chatbot trả hướng dẫn theo từng bước ngắn, tránh dài dòng kỹ thuật.
   - **Hành động tiếp theo:** điều hướng người dùng sang trang phù hợp (giỏ hàng, thanh toán, tài khoản đơn hàng).

4. **Kịch bản xử lý câu hỏi ngoài phạm vi hoặc dữ liệu không chắc chắn**
   - **Đầu vào điển hình:** câu hỏi không liên quan trực tiếp đến dữ liệu sản phẩm hoặc yêu cầu vượt quá quyền truy cập.
   - **Dữ liệu hệ thống dùng để trả lời:** quy tắc an toàn prompt và cơ chế giới hạn phạm vi phản hồi.
   - **Đầu ra kỳ vọng:** chatbot từ chối mềm, nêu rõ giới hạn và tránh cung cấp thông tin có thể sai lệch.
   - **Hành động tiếp theo:** gợi ý người dùng liên hệ kênh hỗ trợ phù hợp hoặc đặt câu hỏi lại theo ngữ cảnh mua sắm.

Tập kịch bản trên giúp chuẩn hóa hành vi hội thoại của chatbot theo mục tiêu kinh doanh: tăng chất lượng tư vấn, giảm phản hồi lan man, và tăng tỷ lệ chuyển đổi sang các bước mua hàng cụ thể.

Về quản trị trạng thái hội thoại, hệ thống thiết kế lưu vết theo phiên bằng cách ghi nhận cả tin nhắn người dùng và phản hồi AI. Cách lưu này mang lại ba lợi ích: (i) người dùng có thể xem lại lịch sử tư vấn sau khi đăng nhập, (ii) hệ thống duy trì ngữ cảnh liên tục cho các lượt hội thoại tiếp theo, và (iii) quản trị viên có dữ liệu để theo dõi chất lượng tư vấn và điều chỉnh cấu hình vận hành.

Bên cạnh đó, module chatbot được hỗ trợ bởi lớp cấu hình tập trung (`ai_chat_settings`) cho các tham số như bật/tắt chức năng, nội dung chào, giới hạn số lượng tin nhắn, chế độ streaming và mức độ gắn ngữ cảnh sản phẩm. Việc đưa các tham số này ra cấu hình giúp hệ thống vận hành linh hoạt theo từng giai đoạn thử nghiệm mà không cần thay đổi mã nguồn lõi.

Ở góc độ an toàn và ổn định, thiết kế ưu tiên các nguyên tắc: xác thực đầu vào, giới hạn độ dài và số lượng message, kiểm soát chế độ phản hồi, và fallback khi gọi dịch vụ AI gặp sự cố. Nhờ đó, chatbot duy trì được khả năng phục vụ liên tục, giảm gián đoạn trải nghiệm người dùng và hỗ trợ website hoạt động ổn định trong điều kiện tải thực tế.

Từ góc nhìn tích hợp tổng thể, chatbot AI trong đề tài không chỉ là tiện ích hỏi đáp, mà là một kênh tư vấn có định hướng nghiệp vụ, gắn trực tiếp với dữ liệu sản phẩm và hành vi mua sắm. Thiết kế này phù hợp với mục tiêu của hệ thống thương mại điện tử hiện đại: cá nhân hóa tương tác, tăng chất lượng hỗ trợ khách hàng và tạo thêm động lực chuyển đổi trong hành trình mua hàng.

Về mặt phân tích chức năng, nội dung mục này tương ứng với nhóm use case tư vấn AI trong sơ đồ đề xuất của chương 2, thể hiện mối quan hệ trực tiếp giữa tác nhân Khách hàng và chức năng hội thoại hỗ trợ mua sắm.

[NOTE: USE CASE] Chèn hình `docs/thesis/use-case-diagrams/images/uc-proposal-chatbot-ai.png` tại cuối mục 2.5.1.

### 2.5.2. Thiết kế hệ thống gợi ý sản phẩm (dựa trên lịch sử mua, sở thích, phong cách)

Tín hiệu gợi ý dựa trên **sự kiện hành vi** (xem, thêm giỏ, mua) và metadata sản phẩm; mô hình SAR+BPR tạo ứng viên và xếp hạng theo user/session/item.

1. Website ghi sự kiện hành vi người dùng.
2. Recsys-service lấy dữ liệu qua API export và huấn luyện SAR+BPR.
3. Khi người dùng truy cập trang, website gọi API recommend tương ứng.
4. Website map `product_id` thành danh sách sản phẩm hiển thị.
5. Nếu không có kết quả, dùng danh sách fallback để đảm bảo trải nghiệm không bị rỗng.

### 2.5.3. Thiết kế và tích hợp thanh toán online (VNPay, MoMo, COD; tùy chọn SePay)

**COD:** thanh toán khi nhận hàng; luồng đơn giản, không qua cổng online.

**Thanh toán online (VNPay, MoMo, SePay):** tách biệt với COD về trạng thái — tạo `payment` pending, chuyển hướng sang cổng, nhận **return URL** (người dùng) và **IPN/webhook** (đối soát tin cậy), xác minh chữ ký, cập nhật idempotent.

Luồng đặt hàng và thanh toán online:

1. Người dùng xác nhận checkout, hệ thống tạo order và payment ở trạng thái chờ.
2. Người dùng được điều hướng sang cổng thanh toán.
3. Cổng gửi IPN/webhook về hệ thống.
4. Hệ thống xác minh tính hợp lệ, cập nhật payment và trạng thái order.
5. Chỉ khi thanh toán hợp lệ mới commit trừ tồn kho theo chính sách đã triển khai (tránh trừ kho sớm khi khách hủy/thoát cổng).

---

## 2.6. Triển khai hệ thống

### 2.6.1. Xây dựng giao diện website (Frontend – Responsive Design)

Giao diện shop và admin xây dựng trên **Blade + Tailwind CSS** (hoặc stack tương đương trong project), đảm bảo responsive (grid, typography, điều hướng mobile). Widget chat nhúng trên trang bán hàng; trang checkout hiển thị đầy đủ phương thức thanh toán và trạng thái kích hoạt cổng.

### 2.6.2. Lập trình backend, API và tích hợp các tính năng AI

Backend Laravel triển khai các route web và API, middleware bảo mật, service layer cho thanh toán (xác minh chữ ký, cập nhật idempotent), service ngữ cảnh sản phẩm cho chat, client gọi recsys-service. Cấu hình qua `.env` và `config/` (AI, payment, recommendation).

### 2.6.3. Kiểm thử và vận hành thử nghiệm

- **Kiểm thử tự động:** PHPUnit (unit/feature) cho các thành phần nhạy cảm (ví dụ xác minh chữ ký, IPN).
- **Kiểm thử thủ công:** luồng đặt hàng, thanh toán sandbox, chatbox, gợi ý sau train.
- **Môi trường:** Docker Compose; có thể dùng tunnel (ngrok) để thử IPN trên môi trường local.

---

### Tiểu kết chương 2

Chương 2 đã làm rõ đối tượng ngành hàng thời trang, phân tích hiện trạng và yêu cầu, thiết kế kiến trúc – dữ liệu – chức năng và chi tiết ba khối nâng cao: chatbot AI, gợi ý sản phẩm, thanh toán online kết hợp COD. Chương tiếp theo đánh giá kết quả đạt được và định hướng phát triển.

---

# CHƯƠNG 3. ĐÁNH GIÁ KẾT QUẢ ĐẠT ĐƯỢC VÀ ĐỊNH HƯỚNG PHÁT TRIỂN

Chương này tổng hợp kết quả hiện thực hệ thống, đánh giá hiệu quả theo từng nhóm tính năng, nêu ưu điểm – hạn chế và định hướng mở rộng; sinh viên bổ sung số liệu khảo sát/thực nghiệm khi có.

## 3.1. Kết quả xây dựng hệ thống

### 3.1.1. Kết quả website bán quần áo và giao diện người dùng

Trình bày các kết quả đạt được về **danh mục sản phẩm, giỏ hàng, đặt hàng, tài khoản khách hàng, giao diện quản trị**, khả năng **responsive** (minh họa bằng hình ảnh màn hình desktop/mobile nếu có). Có thể gắn với checklist chức năng đã hoàn thành so với mục 2.3.1.

### 3.1.2. Kết quả tích hợp Chatbot AI hỗ trợ tư vấn

Mô tả trạng thái **tích hợp API** (endpoint, rate limit, streaming), khả năng **ngữ cảnh sản phẩm**, và ví dụ hội thoại minh họa. Có thể đánh giá sơ bộ độ trễ phản hồi hoặc mức độ đáp ứng câu hỏi tư vấn (theo quan sát hoặc khảo sát nhỏ).

### 3.1.3. Kết quả hệ thống gợi ý sản phẩm

Nêu pipeline **train/infer**, vị trí hiển thị gợi ý (trang chủ, chi tiết sản phẩm), cơ chế **fallback** khi chưa có model hoặc dữ liệu mỏng. Nếu có, bổ sung chỉ số offline (Precision@K, nDCG@K) hoặc quan sát định tính.

### 3.1.4. Kết quả tích hợp thanh toán online

Trình bày các cổng đã tích hợp (VNPay, MoMo, COD; SePay nếu có), luồng **IPN/return**, xác minh chữ ký, xử lý **idempotent**. Ghi nhận kết quả thử sandbox và lưu ý khi triển khai production (HTTPS, khóa bí mật, IP whitelist nếu có).

---

## 3.2. Đánh giá hiệu quả hệ thống

### 3.2.1. Hiệu quả tư vấn và trải nghiệm khách hàng

Đánh giá mức độ **hỗ trợ tư vấn 24/7** nhờ chatbot, khả năng **giảm tải** câu hỏi lặp lại, và **độ mượt** của giao diện (responsive, thời gian tải). Có thể dùng thang điểm hài lòng hoặc phỏng vấn ngắn (nếu thực hiện được).

### 3.2.2. Hiệu quả gợi ý sản phẩm và tăng tỷ lệ chuyển đổi mua hàng

Phân tích định tính/định lượng (nếu có dữ liệu): **click-through** trên khối gợi ý, tỷ lệ thêm giỏ từ sản phẩm gợi ý, hoặc giả thuyết cải thiện trải nghiệm khám phá danh mục.

### 3.2.3. Hiệu quả thanh toán và độ an toàn

Nhận xét về **tính nhất quán** trạng thái thanh toán và tồn kho, **xác thực chữ ký**, **không lộ khóa** ra client; rủi ro còn lại (môi trường sandbox vs production).

### 3.2.4. Đánh giá tổng thể về hiệu năng, bảo mật và độ chính xác của AI

Tổng hợp: hiệu năng các thao tác chính; biện pháp bảo mật (HTTPS, CSRF, session, token API); **giới hạn của LLM** (ảo giác, thiếu ngữ cảnh) và biện pháp giảm thiểu (prompt, ngữ cảnh sản phẩm, rate limit).

---

## 3.3. Ưu điểm nổi bật của hệ thống

Có thể tóm tắt theo các điểm: **kiến trúc mô-đun** (Laravel + recsys tách service), **đầy đủ luồng TMĐT** + **AI** + **gợi ý**, **thanh toán online** có xử lý IPN/idempotent, **giao diện responsive**, **khả năng mở rộng** thuật toán gợi ý và tích hợp cổng thanh toán.

---

## 3.4. Hạn chế còn tồn tại

Gợi ý: phụ thuộc **khối lượng dữ liệu** và cold-start; chatbot phụ thuộc **chất lượng model** và chính sách API; thanh toán cần **vận hành production** (SSL, đối soát, kênh hỗ trợ); chưa có A/B test quy mô lớn; dữ liệu mẫu có thể chưa phản ánh đủ thực tế doanh nghiệp.

---

## 3.5. Định hướng phát triển tiếp theo

- Tăng cường **thu thập và làm sạch** dữ liệu hành vi; cải tiến thuật toán và đánh giá định kỳ.
- Mở rộng **tích hợp logistics**, hóa đơn điện tử, CRM/CSKH đa kênh.
- Tối ưu **prompt & RAG** (nếu áp dụng) cho chatbot; kiểm soát chi phí token.
- **Giám sát** (logging, metrics) và **bảo mật** nâng cao (WAF, rate limit theo user, quét phụ thuộc).

---

### Tiểu kết chương 3

Chương 3 đã tổng hợp kết quả xây dựng và đánh giá định hướng theo các nhóm chức năng cốt lõi và nâng cao, đồng thời chỉ ra hạn chế và định hướng phát triển phù hợp quy mô đề tài và thực tiễn triển khai thương mại điện tử.
