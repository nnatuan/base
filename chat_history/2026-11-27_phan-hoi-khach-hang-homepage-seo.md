# Lịch sử xử lý: Phản hồi khách hàng & Tùy biến Homepage, SEO, Schema

## Yêu cầu
- Giải quyết 6 điểm phản hồi của khách hàng sau khi kiểm tra giao diện website:
  1. Cho phép cấu hình toàn bộ tiêu đề, nhãn, nội dung các section trên Homepage từ CMS.
  2. Cấu hình các thẻ SEO meta tags (`title`, `description`, `robots`, `canonical`).
  3. Cấu hình Schema JSON-LD cấu trúc cho website.
  4. Sửa lỗi heading `<h2>` trong mô tả sản phẩm lọt ra ngoài card trang chủ làm hỏng cấu trúc SEO.
  5. Cho phép tùy chọn Bật/Tắt (On/Off) module chưa có tài nguyên (như section UGC Công trình hoàn thiện).
  6. Rà soát giao diện theo thiết kế Figma.
- Khử triệt để các phần hardcode còn lại: Bảng so sánh Ron xi măng vs Keo Epoxy BASC, danh sách dịch vụ trong Dropdown form CTA đặt lịch, dải logo và các nút bấm hành động.
- Bổ sung hàng input lọc dữ liệu trong danh sách `do_config_listview` tương tự như `do_product_listview`.
- Bỏ nút "Hủy" trên ô `#` của `do_config_listview`.
- Rà soát các trang danh sách sản phẩm (`products.php`, `list_cat.php`, `list_sec.php`, `product_detail.php`), khắc phục triệt để lỗi mô tả sản phẩm lọt thẻ HTML thô và cắt ngắn an toàn.

## Giải pháp & Thay đổi
- `admin/application/views/product_view/ap_product.php`: Đổi nhãn trường `txt_ctag` từ "Mã SP" thành "Huy hiệu / Badge" kèm placeholder hướng dẫn trực quan (hiển thị góc trên ảnh sản phẩm ngoài web).
- Chuyển Box **Cam Kết & Chính Sách BASC** trong trang chi tiết sản phẩm sang quản lý động qua `base_tmodule` (ccode = `'product_trust'`).
  - File SQL: [chat_history/sql/2026-11-27_module_product_trust.sql](file:///c:/xampp/htdocs/base/chat_history/sql/2026-11-27_module_product_trust.sql)
  - `admin/application/views/module_view/module.php`: Bổ sung gợi ý mã `product_trust` vào datalist.
  - `application/controllers/Product_detail.php` & `application/views/product_detail.php`: Nạp và hiển thị động danh sách cam kết (hỗ trợ đổi icon, tiêu đề, mô tả, thứ tự, bật/tắt mục) kèm fallback an toàn.
- Đưa các khối CTA, thông tin liên hệ và cam kết trên toàn bộ các trang con vào `base_tconfig` và `base_tmodule`, sửa triệt để lỗi gõ nhầm thương hiệu `BASE` thành `BASC`:
  - Trang **Giới thiệu** (`about.php`): Khối CTA Liên hệ & Khảo sát chuyển sang động (`about_cta_title`, `about_cta_desc`, `about_cta_btn`).
  - Trang **Liên hệ** (`contact.php`): Tiêu đề, mô tả, form, 3 thẻ thông tin liên hệ, khối Giờ làm việc (`working-hours-box` - đổi "Hotline tư vấn khẩn cấp:" thành "Hotline tư vấn:") và cột cam kết nạp động từ config và module `product_trust`.
  - Trang **Tin tức & Dịch vụ** (`news/index.php`, `news_list.php`): Box sidebar CTA nạp động (`news_sidebar_cta_title`, `news_sidebar_cta_desc`), chuẩn hóa tên thương hiệu `BASC`.
  - File SQL: [chat_history/sql/2026-11-27_config_about_contact_news.sql](file:///c:/xampp/htdocs/base/chat_history/sql/2026-11-27_config_about_contact_news.sql)
- `application/views/products.php`, `list_cat.php`, `list_sec.php`, `product_detail.php`:
  - Đồng bộ logic xử lý mô tả sản phẩm: `strip_tags()` kết hợp `html_entity_decode()`, gom khoảng trắng thừa bằng `preg_replace('/\s+/', ' ', ...)` và cắt ngắn an toàn tối đa 120 ký tự. Loại bỏ hoàn toàn nguy cơ thẻ HTML (`<h2>`, `<script>`) hoặc đoạn văn bản quá dài làm vỡ layout card sản phẩm.
- `application/controllers/Products.php`:
  - Thay thế tiêu đề mặc định `"Products"` thành `"Tất Cả Sản Phẩm - Keo Chà Ron & Dụng Cụ Thi Công BASC"`, bổ sung meta description chuẩn SEO.
- `admin/application/views/config_view/config_listview.php`: Bỏ nút "Hủy", chỉ giữ lại duy nhất nút **Lọc** gọn gàng ở cột `#`.
- `application/views/header.php`: Tự động bọc thẻ `<script type="application/ld+json">` cho cấu hình Schema JSON-LD.
- `admin/application/views/config_view/config.php`: Tự động chuyển input sang `<textarea>` khi nội dung dài hoặc chứa xuống dòng `\n`.
- `admin/application/controllers/Do_config_listview.php`: Hoàn thiện xử lý lọc `btn_filter`.
- `application/views/home.php`: Đồng bộ toàn bộ nội dung sang cấu hình động CMS.

## Trạng thái / Lưu ý
- Đã hoàn tất đồng bộ toàn bộ các trang danh sách sản phẩm và chi tiết sản phẩm.
- Toàn bộ card sản phẩm trên website đều hiển thị sạch sẽ, an toàn và chuẩn SEO.
