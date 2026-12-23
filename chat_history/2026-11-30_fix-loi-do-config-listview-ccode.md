# Lịch sử xử lý: Sửa lỗi Unknown column 'ccode' trong do_config_listview

## Yêu cầu
- Sửa lỗi Database Error (Error Number: 1054 - `Unknown column 'ccode' in 'where clause'`) khi truy cập trang `do_config_listview`.
- Giải thích nguyên nhân tại sao tài khoản `admin` bị lỗi mà tài khoản `aspoon` không bị lỗi.

## Giải pháp & Thay đổi
- `admin/application/helpers/ap_view_helper.php`:
  - Trong hàm `Vconfig()`, bổ sung trường `a.ccode as ccode,` vào câu subquery `SELECT ... FROM base_tconfig as a`. Trước đó hàm này không select `ccode` khiến bảng ảo `as view` bị thiếu cột `ccode`, dẫn đến lỗi cú pháp khi chạy mệnh đề lọc `(cname like "%...%" OR ccode like "%...%")`.
- `admin/application/views/config_view/config_listview.php`:
  - Gỡ nút "Xóa lọc", chỉ giữ lại duy nhất nút "Lọc" gọn gàng ở cột `#`.
  - Hiển thị thêm mã `[ccode]` ngay dưới tên cấu hình để tiện tra cứu.

## Yêu cầu (Bổ sung)
- Tại trang chủ phần NHÓM SẢN PHẨM CHỦ LỰC: đổi nút/tab "Tất cả sản phẩm" thành "Sản phẩm bán chạy" lọc theo trường `nspecial = 1`.
- Thêm nút "Tất cả sản phẩm" ở dưới lưới sản phẩm dẫn link về `/san-pham`.

## Giải pháp & Thay đổi
- `application/controllers/Home.php`: Cập nhật query lấy `best_sellers` hỗ trợ điều kiện `(p.nhome = 1 OR p.nspecial = 1)`.
- `application/views/home.php`:
  - Đổi tab đầu tiên từ `data-filter="all"` thành `data-filter="bestseller"` với nhãn "Sản phẩm bán chạy".
  - Bổ sung thuộc tính `data-special` và class `is-hidden` cho các card không có `nspecial = 1` khi tab bán chạy active.
  - Thêm nút "Tất cả sản phẩm" phía dưới lưới sản phẩm liên kết tới `base_url('san-pham')`.
- `application/views/modules/mod_footer.php`: Cập nhật JavaScript lọc tab cho bộ lọc `bestseller` dựa vào `data-special="1"`.

## Trạng thái / Lưu ý
- Đã hoàn tất, giao diện trang chủ tự động hiển thị các sản phẩm bán chạy có `nspecial = 1` ở tab mặc định và cho phép chuyển tab bình thường.
- Nếu cần gán cờ bán chạy nhanh trong database: `UPDATE base_tproducts SET nspecial = 1 WHERE nid IN (1, 2, 3, 4);`.

## Yêu cầu (Gộp danh mục & Đổi tiêu đề)
- Bỏ phần `id="categories"` tại trang chủ.
- Load toàn bộ danh mục sản phẩm vào làm tabs trong khu vực NHÓM SẢN PHẨM CHỦ LỰC.
- Đổi tiêu đề "Keo Ron Epoxy 2 Thành Phần & Dụng Cụ Thi Công" thành "Sản phẩm của chúng tôi".
- Xuất file SQL để người dùng chủ động chạy cập nhật CSDL.

## Giải pháp & Thay đổi
- `application/controllers/Home.php`: Load toàn bộ danh mục từ `base_tcat_products` (`nstatus = 1`) gán vào `$data['cat_tabs']`.
- `application/views/home.php`:
  - Đổi tiêu đề mặc định thành "Sản phẩm của chúng tôi" (ưu tiên lấy từ cấu hình `home_sec_product_title`).
  - Gỡ bỏ hoàn toàn khối `<section class="section-pad section-alt" id="categories">`.
  - Bổ sung thuộc tính `data-cat-id` trên các nút tab danh mục và card sản phẩm để lọc chính xác theo cả slug lẫn category id.
  - Chuyển section `#services` sang `section-pad section-alt` để giữ tính hài hòa màu nền xen kẽ.
- `application/views/modules/mod_footer.php`: Cập nhật JS lọc tab hỗ trợ so khớp `tabCatId === cardCatId`.
- `chat_history/sql/2026-11-30_update_title_san_pham_va_danh_muc.sql`: File script SQL cập nhật tiêu đề và danh mục.

## Trạng thái / Lưu ý
- Đã hoàn thành, giao diện trang chủ đã loại bỏ section categories và hiển thị toàn bộ danh mục sản phẩm làm tab lọc.
- Người dùng chạy file `chat_history/sql/2026-11-30_update_title_san_pham_va_danh_muc.sql` trong phpMyAdmin để cập nhật CSDL.

## Yêu cầu (Carousel Đánh Giá Khách Hàng)
- Khu vực ĐÁNH GIÁ TỪ KHÁCH HÀNG chuyển sang dạng Carousel hiển thị trên 1 dòng duy nhất, không xuống hàng.
- Bỏ nút "Xem thêm đánh giá trên Facebook" ở bên dưới khối đánh giá.

## Giải pháp & Thay đổi
- `application/views/home.php`: Chuyển đổi khối `.basc-reviews-grid` thành `.basc-reviews-carousel-wrap` với nút prev/next, track trượt ngang và chấm chỉ số dots; gỡ bỏ nút xem thêm trên Facebook.
- `css/style.css`: Thêm kiểu dáng Carousel 1 dòng (`flex-wrap: nowrap`), kích thước card responsive (3 card trên desktop, 2 card trên tablet, 1 card trên mobile), nút mũi tên trượt và chấm dots.
- `application/views/modules/mod_footer.php`: Viết script điều khiển Carousel tự động trượt (mỗi 5s), hỗ trợ click nút trước/sau, bấm chọn dot và vuốt chạm (touch swipe) trên thiết bị di động.

## Trạng thái / Lưu ý
- Đã hoàn tất, khối đánh giá hiển thị mượt mà trên 1 dòng và hỗ trợ cuộn linh hoạt trên mọi kích thước màn hình.

## Yêu cầu (Khôi phục section-subtitle)
- Khôi phục và cập nhật dòng mô tả phụ `section-subtitle` bên dưới tiêu đề "Sản phẩm của chúng tôi" tại trang chủ.

## Giải pháp & Thay đổi
- `application/views/home.php`: Bổ sung lại thẻ `<p class="section-subtitle">` lấy động theo cấu hình `home_sec_product_desc` (mặc định: "Đầy đủ vật tư keo chà ron Epoxy cao cấp và bộ công cụ chuyên dụng giúp đường ron phẳng mịn, bền đẹp chuẩn thợ.").
- `chat_history/sql/2026-11-30_update_title_san_pham_va_danh_muc.sql`: Bổ sung câu lệnh cập nhật `home_sec_product_desc` trong `base_tconfig`.

## Trạng thái / Lưu ý
- Đã hoàn tất, dòng phụ đề đã hiển thị chuẩn xác dưới tiêu đề "Sản phẩm của chúng tôi".

## Yêu cầu (Đồng bộ Brand BASC sang BASE)
- Rà soát toàn bộ thương hiệu BASC chuyển thành BASE trong mã nguồn và sinh SQL cập nhật Database.

## Giải pháp & Thay đổi
- Đã rà soát và chuyển đổi tên thương hiệu `BASC` -> `BASE` trong toàn bộ các file views và controllers:
  - `application/views/header.php`: Cập nhật Schema Organization & WebSite name từ BASC thành BASE.
  - `application/views/modules/mod_header.php`: Cập nhật thuộc tính alt & aria-label logo thành BASE.
  - `application/views/modules/mod_footer.php`: Cập nhật logo alt, dòng copyright và tooltip Facebook từ BASC sang BASE.
  - `application/views/about.php`: Cập nhật tiêu đề CTA fallback thành BASE.
  - `application/views/contact.php`: Cập nhật tiêu đề trang, mô tả, form subtitle và tiêu đề cam kết từ BASC sang BASE.
  - `application/views/product_detail.php`: Cập nhật mô tả fallback và ghi chú box cam kết chính sách BASE.
  - `application/controllers/Products.php`: Cập nhật title, description, tags mặc định từ BASC thành BASE.
  - `application/views/home.php`: Cập nhật toàn bộ các chuỗi fallback (hero card, best seller fallback, reviews, FAQs, banner badge, so sánh, giới thiệu, CTA).
- Sinh file SQL `chat_history/sql/2026-11-30_chuyen_brand_basc_sang_base.sql` cập nhật toàn diện các bảng: `base_tconfig`, `base_tarticle`, `base_tbanner_images`, `base_tproducts`, `base_tnews`, `base_tmodule`, `base_tcat_products`, `base_tcat_news`, `base_tlink`.

## Trạng thái / Lưu ý
- Đã hoàn thành. Người dùng chạy file `chat_history/sql/2026-11-30_chuyen_brand_basc_sang_base.sql` trong phpMyAdmin để cập nhật toàn bộ database.

## Yêu cầu (Click chi tiết Dịch Vụ & Xử lý basc-service-tags)
- Cho phép click vào `basc-service-card` tại trang chủ để xem chi tiết dịch vụ.
- Kiểm tra các `basc-service-tags` có được quản lý trong CSDL/Admin không, nếu không có thì loại bỏ.

## Giải pháp & Thay đổi
- Kiểm tra quản lý `ctag`: Trong CSDL bảng `base_tnews` có cột `ctag` nhưng trong form quản trị `admin/application/views/news_view/news.php` không có ô nhập liệu `ctag` (người dùng quản trị không thể chỉnh sửa hay thêm tags cho dịch vụ/tin tức). Do đó, đã gỡ bỏ hoàn toàn khối `basc-service-tags` khỏi giao diện.
- `application/views/home.php`:
  - Bổ sung sự kiện `onclick="window.location.href='<?php echo $srv_url; ?>';"` cho toàn bộ thẻ `.basc-service-card`.
  - Bọc tiêu đề dịch vụ trong thẻ `<a>` liên kết tới trang chi tiết `base_url('dich-vu/' . $srv['ccode'])`.
  - Cập nhật fallback services có sẵn slug `ccode`.
- `css/style.css`:
  - Thêm `cursor: pointer;` cho `.basc-service-card`.
  - Thêm hiệu ứng hover đổi màu tiêu đề và icon khi di chuột vào card dịch vụ.

## Trạng thái / Lưu ý
- Đã hoàn tất, khối dịch vụ có thể click trực tiếp vào trang chi tiết và giao diện đã được dọn sạch tags thừa.

## Yêu cầu (Thêm phần Tin tức & Kiến thức trang chủ)
- Thêm 1 section "Tin tức & Kiến thức" vào vị trí cuối trang chủ hợp lý (ngay sau FAQs và trước Final CTA).
- Tải 3 bài viết có `chome = '1'` từ `base_tnews`, kèm nút "Xem tất cả tin tức" liên kết tới `/tin-tuc`.

## Giải pháp & Thay đổi
- `application/controllers/Home.php`: Viết query lấy 3 bài viết tin tức có `chome = '1'` (và `nstatus = 1`, loại trừ các nhóm dịch vụ/ugc/faq) truyền sang view dưới biến `$home_news`. Nếu CSDL chưa có bài gắn cờ `chome = 1`, tự động lấy 3 bài viết mới nhất của nhóm Tin tức (`nid_cat_news = 1`).
- `application/views/home.php`:
  - Khai báo mảng fallback 3 bài viết cẩm nang ron gạch chuẩn SEO khi CSDL trống.
  - Bổ sung section `#home-news` với nền xen kẽ `section-alt`, đặt liền kề sau `#faqs` và trước `#final-cta`.
  - Hiển thị lưới 3 thẻ tin tức với thumbnail, badge ngày đăng, tiêu đề liên kết, mô tả tóm tắt và nút "Xem chi tiết".
  - Thêm nút "Xem Tất Cả Tin Tức" dẫn tới `base_url('tin-tuc')`.
- `css/style.css`: Thêm kiểu dáng responsive cho lưới bài viết (`.basc-news-grid`, `.basc-news-card`, thumbnail zoom hover, placeholder đẹp mắt khi không có ảnh).

## Trạng thái / Lưu ý
- Đã hoàn tất, khối Tin tức & Kiến thức hiển thị hài hòa, chuẩn responsive và tự động nạp từ CSDL khi có bài tick `chome = 1`.

## Yêu cầu (Sinh SQL Insert 3 bài viết mẫu vào base_tnews)
- Sinh câu lệnh SQL chèn 3 bài viết mẫu tin tức vào bảng `base_tnews` với `nid_cat_news = 1` và `chome = '1'`:
  1. Bài 1: Kinh Nghiệm Chọn Bảng Màu Keo Ron Epoxy Phù Hợp Từng Loại Gạch (25/11/2026)
  2. Bài 2: So Sánh Chi Tiết: Keo Chà Ron Epoxy 2 Thành Phần và Xi Măng Trắng (20/11/2026)
  3. Bài 3: Hướng Dẫn 6 Bước Tự Thi Công Bắn Keo Ron Gạch Tại Nhà Chuẩn Thợ (15/11/2026)

## Giải pháp & Thay đổi
- Tạo file SQL: `chat_history/sql/2026-11-30_insert_3_bai_mau_tnews.sql`
  - Đầy đủ thông tin: tiêu đề `ctitle`, slug `ccode`, tóm tắt `cshort_content`, nội dung HTML chi tiết `ccontent`, tác giả `cauthor`, tags `ctag`, ngày đăng `ddate01`, `nid_cat_news = 1`, `nid_section_news = 6`, `chome = '1'`, `nstatus = 1`, `cindex` theo thứ tự hiển thị.
  - Tích hợp câu lệnh `DELETE` theo slug trước khi `INSERT` để tránh trùng lặp dữ liệu khi chạy lại.

## Trạng thái / Lưu ý
- Đã tạo xong file SQL. Người dùng chỉ cần copy mã SQL chạy trong phpMyAdmin hoặc import file để có ngay 3 bài viết mẫu chuẩn đẹp.

## Yêu cầu (Tạm ẩn khối HÌNH ẢNH & VIDEO THỰC TẾ)
- Tạm ẩn section HÌNH ẢNH & VIDEO THỰC TẾ (`#ugc-gallery`) tại trang chủ do đang xây dựng kênh TikTok, chưa có link video để hiển thị, sau này sẽ mở lại.

## Giải pháp & Thay đổi
- `application/views/home.php`:
  - Thiết lập biến `$is_ugc_visible = false;` để tạm thời ẩn khối `#ugc-gallery`. Khi hoàn thiện kênh TikTok và có link video, chỉ cần đổi thành `$show_ugc_cfg === '1' && !empty($render_ugcs)` (hoặc chỉnh trong cấu hình Admin `home_show_ugc`).
  - Cân đối lại màu nền xen kẽ các section kế tiếp: `#about-us` (nền trắng), `#faqs` (nền xám nhạt `section-alt`), `#home-news` (nền trắng) để giao diện luôn liền mạch và hài hòa thị giác.
- `css/style.css`: Thêm nền nhẹ `#F8FAFC` cho `.basc-metric-card` để các thẻ số liệu nổi bật tinh tế trên nền trắng của section `#about-us`.
- `chat_history/sql/2026-11-30_an_khoi_ugc_video_thuc_te.sql`: File SQL cập nhật giá trị `home_show_ugc = '0'` trong bảng `base_tconfig`.

## Trạng thái / Lưu ý
- Đã hoàn tất. Khối HÌNH ẢNH & VIDEO THỰC TẾ đã được ẩn sạch sẽ, trang chủ liền mạch tự nhiên và sẵn sàng mở lại bất cứ lúc nào khi có dữ liệu video.

## Yêu cầu (Bỏ cột phân quyền trong do_employee_listview)
- Ẩn/bỏ cột "Phân quyền" trong bảng danh sách người dùng quản trị tại trang `/admin/index.php/do_employee_listview`.

## Giải pháp & Thay đổi
- `admin/application/views/employee_view/employee_listview.php`:
  - Loại bỏ thẻ tiêu đề `<th><?php echo $lbl_cisadmin; ?></th>` trong phần header bảng (`<thead>`).
  - Loại bỏ thẻ dữ liệu `<td><?php echo $data['cisadmin_name']; ?></td>` trong danh sách người dùng (`<tbody>`).

## Trạng thái / Lưu ý
- Đã hoàn tất. Giao diện danh sách người dùng trong admin đã gọn gàng, không còn hiển thị cột phân quyền.

---

## [2026-12-07] Nâng cấp toàn diện Trang chủ (11 hạng mục tối ưu Funnel & UX theo Home.dc.html)

### Yêu cầu
- Cập nhật trang chủ theo 11 yêu cầu từ khách hàng + mẫu `chat_history/document/Home.dc.html`:
  1. Gỡ Hero Text cũ, thay bằng thanh CTA báo giá nhanh gọn 1 dòng ngay dưới banner để kéo listing sản phẩm lên gần above the fold.
  2. Đổi khối đối tác thành dải logo thương hiệu chạy ngang (marquee), click vào dẫn tới trang lọc sản phẩm theo brand.
  3. Chuyển bộ lọc sản phẩm trang chủ sang lọc theo tên các hãng keo.
  4. Chuyển thẻ dịch vụ từ full text sang dạng Text + Thumbnail (3 cột) kèm banner CTA ngang.
  5. Mở lại mục Công trình thực tế dạng frame dọc 9:16, hỗ trợ nhúng TikTok Embed và click mở link TikTok gốc.
  6. Đặt Testimonials thu gọn ~1/2 chiều cao ngay dưới Showcase, bổ sung box Overall Rating phía trước.
  7. Thêm section "Phương án thi công" 5 giai đoạn ngay dưới Showcase & Testimonials.
  8. Đổi mục "Vì sao chọn BASE?" thành "Vì sao nên chọn keo Epoxy?" (4 pain points + USP + bảng so sánh Epoxy vs Xi măng trắng).
  9. Gỡ section "Về chúng tôi" trên trang chủ.
  10. Chuyển Hero Banner sang dạng hình ảnh (hỗ trợ desktop/mobile) và giữ 2 nút CTA nổi trên ảnh.
  11. Hiển thị cố định 2 sticky buttons (Gọi tư vấn 0909 688 810 & Tư vấn qua Zalo) ở góc phải dưới tất cả các trang.

### Giải pháp & Thay đổi
- `application/config/routes.php`: Thêm route `thuong-hieu/(:any)` và phân trang.
- `application/controllers/Products.php`, `application/views/products.php`, `application/views/modules/mod_product_sidebar.php`: Hỗ trợ lọc sản phẩm theo `nid_brand_products` (`/thuong-hieu/{slug}` và `/san-pham?brand={slug}`) kèm danh sách Thương hiệu trên sidebar.
- `application/controllers/Home.php`, `application/controllers/Schedule.php`: Nạp danh sách `brands` (`base_tbrand_products`), sản phẩm join brand, `construction_step`, `epoxy_pain`; hỗ trợ AJAX JSON cho form báo giá nhanh.
- `application/views/home.php`: Thiết kế lại đầy đủ 10 section mới theo thứ tự funnel, gỡ section "Về chúng tôi", thêm modal phát TikTok dọc 9:16.
- `application/views/modules/mod_footer.php`: Cập nhật bố cục Footer 4 cột (`Thương hiệu | Sản phẩm | Dịch vụ & Cẩm nang | Liên hệ`, dòng copyright căn giữa) theo `Home.dc.html` và 2 sticky buttons Call + Zalo áp dụng toàn website; bổ sung JS lọc tab hãng, form báo giá nhanh AJAX và TikTok modal player.
- `css/style.css`: Bổ sung toàn bộ hệ thống CSS v2 và responsive đầy đủ cho tất cả breakpoint.
- `admin/application/views/news_view/news.php`, `admin/application/views/module_view/module.php`: Thêm hướng dẫn dán link TikTok và mã module `construction_step`, `epoxy_pain`.
- `chat_history/sql/2026-12-07_nang-cap-trang-chu-va-brand.sql`: File SQL chèn 5 thương hiệu (`KGT`, `Grano`, `Cetex`, `Demex`, `Joinbond`), 5 bước thi công, 4 pain points và cấu hình trang chủ (bao gồm đổi `home_sec_faq_title` thành `Câu hỏi thường gặp`).

### Trạng thái / Lưu ý
- Đã hoàn tất 11/11 yêu cầu phía code trang chủ, trang lọc theo thương hiệu và sticky buttons toàn site.
- Người dùng chạy file SQL `chat_history/sql/2026-12-07_nang-cap-trang-chu-va-brand.sql` trong phpMyAdmin, sau đó gắn `nid_brand_products` cho từng sản phẩm và upload ảnh banner / ảnh dịch vụ / dán link TikTok vào `cnote` (nhóm Video thực tế) trong Admin.

## [2026-12-07] Quản lý Thương hiệu (Hãng) & Chọn hãng cho Sản phẩm trong CMS Admin

### Yêu cầu
- Thêm ô `<select>` chọn Thương hiệu (Hãng) trong form Thêm/Sửa Sản phẩm và lọc/hiển thị hãng ở danh sách sản phẩm.
- Thêm mục menu quản lý Thương hiệu (Hãng) trong CMS Admin để quản trị tên, slug, logo, mô tả, thứ tự, trạng thái.

### Giải pháp & Thay đổi
- `admin/application/controllers/Do_product.php`, `admin/application/views/product_view/ap_product.php`: Nạp danh sách từ `base_tbrand_products`, bổ sung ô select `cbo_nid_brand_products` và lưu `nid_brand_products` trong `insert_data()` / `update_data()`.
- `admin/application/controllers/Do_product_listview.php`, `admin/application/views/product_view/ap_product_listview.php`: Bổ sung cột **Thương hiệu** và combobox lọc theo thương hiệu ngay trên bảng danh sách sản phẩm.
- `admin/application/views/modules/mod_header.php`: Gắn mục menu **Thương Hiệu** (`do_brand_product_listview`) lên đầu nhóm **Quản Lý Sản Phẩm**.
- `admin/application/controllers/Do_brand_product_listview.php`, `admin/application/controllers/Do_brand_product.php`: Mở quyền truy cập cho cả tài khoản `admin`/`aspoon`, tự tạo thư mục `upload/images_product/brand/`, lưu thêm `cnote` và giữ ảnh cũ khi chỉnh sửa; sửa đường dẫn xóa file ảnh.
- `admin/application/views/brand_product_view/tkb_brand_product_listview.php`, `tkb_brand_product.php`: Sửa lỗi bấm bật/tắt trạng thái nhầm bảng `tcat_products` thành `tbrand_products`, bổ sung hiển thị cột Logo, Slug và ô nhập Mô tả ngắn.
- `application/views/home.php`: Đồng bộ đường dẫn `upload/images_product/brand/` trong `$resolve_brand_logo` để logo hãng upload trong Admin hiển thị ngay trên dải marquee trang chủ.

### Trạng thái / Lưu ý
- Đã hoàn tất, sẵn sàng quản lý hãng keo và gán hãng trực tiếp cho từng sản phẩm trong CMS Admin.

## [2026-12-07] Nâng cấp Trang Dịch Vụ Listing (`/dich-vu`) & Chi Tiết Dịch Vụ (`/dich-vu/{slug}`)

### Yêu cầu
- Trang `/dich-vu`: Hero nền gradient đỏ đô đậm, thanh lọc theo vị trí thi công, thẻ dịch vụ có 2 nút CTA (`Xem chi tiết` -> `/dich-vu/{slug}`, `Nhận báo giá` -> `/lien-he`), thêm các section: Phương án thi công 5 giai đoạn, 6 yếu tố ảnh hưởng chi phí, Showcase công trình TikTok, FAQs, CTA Form.
- Trang `/dich-vu/{slug}`: Gỡ sidebar, thiết kế đầy đủ các section chuẩn SEO & chuyển đổi (Hero 2 cột, Dấu hiệu cần làm + Gói dịch vụ bao gồm, Phương án 5 giai đoạn, Quy trình 6 bước, 6 yếu tố chi phí, Showcase thực tế, Vật tư khuyên dùng, FAQs, Bài viết SEO + Mục lục TOC, Dịch vụ khác, CTA Form) và cho phép chỉnh sửa tất cả nội dung riêng cho từng dịch vụ trong CMS.

### Giải pháp & Thay đổi
- `application/controllers/News_list.php`, `application/controllers/News.php`: Tách luồng `nid_cat = 2` sang view riêng `service_list.php` và `news/service_detail.php`, nạp đủ dữ liệu phương án 5 giai đoạn, 6 yếu tố chi phí, showcase TikTok, vật tư khuyên dùng (`cproduct_str_id`), FAQs và dịch vụ liên quan.
- `application/views/service_list.php`: Trang danh sách dịch vụ đầy đủ Hero gradient, filter vị trí thi công, 2 nút CTA mỗi thẻ và 5 section phía dưới.
- `application/views/news/service_detail.php`: Trang chi tiết dịch vụ full-width không sidebar với 11 section chuẩn SEO + giải mã JSON tùy biến từng dịch vụ từ `cservice_extra`.
- `admin/application/controllers/Do_news.php`, `admin/application/views/news_view/news.php`, `admin/application/views/module_view/module.php`: Mở ô nhập Nhãn ngắn (`cauthor`), Tags (`ctag`), ID vật tư liên quan (`cproduct_str_id`) và khung cấu hình riêng `cservice_extra` (tự động hiện khi chọn nhóm Dịch vụ = 2); bổ sung mã `cost_factor` vào Module.
- `application/views/modules/mod_footer.php`, `css/style.css`: Thêm JS lọc vị trí dịch vụ, tự động tạo Mục lục (TOC) + xem thêm/thu gọn bài SEO, submit form AJAX và toàn bộ CSS responsive.
- `chat_history/sql/2026-12-07_nang-cap-trang-dich-vu.sql`: File SQL thêm cột `cservice_extra` vào `base_tnews`, chèn 6 `cost_factor` vào `base_tmodule` và cấu hình Hero trang dịch vụ vào `base_tconfig`.

### Trạng thái / Lưu ý
- Đã hoàn tất. Người dùng chạy file SQL `chat_history/sql/2026-12-07_nang-cap-trang-dich-vu.sql` trong phpMyAdmin để thêm cột `cservice_extra` và dữ liệu yếu tố chi phí trước khi chỉnh sửa dịch vụ trong CMS.






## [2026-12-07] Nâng cấp Trang Sản Phẩm Listing (URL mới) & Chi Tiết Sản Phẩm (`/san-pham/{slug}`)

### Yêu cầu
- Cập nhật cấu trúc URL động mới cho sản phẩm: `/san-pham/thuong-hieu/{slug}`, `/san-pham/khu-vuc/{slug}`, `/san-pham/danh-muc/{slug}`, `/san-pham/{slug}`.
- Trang Listing (`/san-pham/...`): Hero gradient đỏ đô, ô search + sắp xếp + filter ngang theo brand, sidebar 3 nhóm (Danh mục, Thương hiệu, Khu vực sử dụng), thẻ SP có 2 CTA (`Thêm vào giỏ` & `Báo giá thi công` -> `/lien-he`), thêm 4 box USP (edit trong CMS), giới thiệu SEO + bài viết hướng dẫn (pick thủ công hoặc auto theo tag), banner CTA thi công.
- Trang Chi Tiết (`/san-pham/{slug}`): Phân loại Màu sắc / Nơi sử dụng (chỉ hiển thị khi config trong CMS), dàn ngang USP 4 cột, thêm Thông số kỹ thuật, "Vì sao nên chọn {tên SP}?", Rich Text có Mục lục TOC + mở rộng/thu gọn + hỗ trợ nhúng ảnh & video YouTube/TikTok, Service CTA ngắn, Dụng cụ thi công đi kèm, FAQs, Final CTA banner; bổ sung Schema JSON-LD động (`Product`, `BreadcrumbList`, `FAQPage`).

### Giải pháp & Thay đổi
- `application/config/routes.php`: Thêm route `/san-pham/thuong-hieu/{slug}`, `/san-pham/khu-vuc/{slug}`, `/san-pham/danh-muc/{slug}` (kèm phân trang) trước route `/san-pham/{slug}`; giữ route cũ tương thích ngược.
- `application/helpers/ap_function_helper.php`, `admin/application/views/modules/mod_footer.php`: Thêm `render_rich_content_media()` tự động nhúng YouTube (16:9), YouTube Shorts & TikTok (9:16) trong rich text và bật `allowedContent: true` cho CKEditor.
- `application/controllers/Products.php`, `application/views/products.php`: Hợp nhất toàn bộ trang listing (all/brand/area/cat/sec), lọc kết hợp search/sort/facet counts, 2 CTA mỗi card, USP 4 cột, SEO intro + bài hướng dẫn, Service CTA và `BreadcrumbList` JSON-LD.
- `application/controllers/Product_detail.php`, `application/views/product_detail.php`: Thiết kế lại đầy đủ theo `Product_detail.dc.html`, hiển thị phân loại Màu/Nơi sử dụng có điều kiện theo CMS (`cproduct_extra`), USP ngang 4 cột, Thông số kỹ thuật, Vì sao chọn SP, Rich Text TOC + Video + Thu gọn, Service CTA, Dụng cụ đi kèm, FAQs, Final CTA và JSON-LD (`Product`, `BreadcrumbList`, `FAQPage`).
- `admin/application/controllers/Do_product.php`, `admin/application/views/product_view/ap_product.php`, `admin/application/views/module_view/module.php`: Thêm checkbox Khu vực sử dụng (`cproduct_areas`), tab cấu hình `Phân loại, Thông số & Video` (`cproduct_extra`), mã SKU/Quy cách ngắn và mã module `product_area`.
- `application/views/home.php`, `application/views/modules/mod_footer.php`, `css/style.css`: Đồng bộ link thương hiệu/danh mục sang URL mới, thêm JS TOC/thu gọn cho PDP và toàn bộ CSS responsive PLP + PDP.
- `chat_history/sql/2026-12-07_nang-cap-trang-san-pham.sql`: Thêm cột `cproduct_areas`, `cproduct_extra` vào `base_tproducts`; chèn 2 `product_area` mặc định vào `base_tmodule` và cấu hình trang `/san-pham` vào `base_tconfig`.

### Trạng thái / Lưu ý
- Đã hoàn tất code frontend, CMS admin, CSS/JS và file SQL. Cần chạy `chat_history/sql/2026-12-07_nang-cap-trang-san-pham.sql` trong phpMyAdmin trước khi lưu chỉnh sửa sản phẩm trong CMS.

## [2026-12-07] Nâng cấp Trang Liên Hệ (`/lien-he`) bố cục 2 cột & đưa Form báo giá lên trên

### Yêu cầu
- Sắp xếp lại trang Liên hệ gọn gàng dạng 2 cột (Thông tin liên hệ bên trái, Form yêu cầu báo giá/hỗ trợ đưa ngay lên trên bên phải) và dải 4 cam kết ngang phía dưới theo hình demo.

### Giải pháp & Thay đổi
- `application/controllers/Contact.php`: Xử lý lưu trực tiếp yêu cầu liên hệ/báo giá (Nhu cầu, Họ tên, SĐT/Zalo, Khu vực, Email, Nội dung) vào bảng `base_tschedule` để quản trị viên theo dõi trong CMS Đặt Lịch Thi Công; hỗ trợ trả về AJAX JSON & POST fallback (khắc phục lỗi redirect cũ).
- `application/views/contact.php`: Thiết kế lại layout 2 cột hiện đại (trái: Hotline/Zalo, Email, Showroom & kho, Giờ làm việc, Theo dõi BASE; phải: Form đầy đủ trường Nhu cầu động, Họ tên, SĐT/Zalo, Khu vực, Email, Nội dung), kèm dải 4 box cam kết ngang phía dưới lấy từ `base_tmodule` (`product_trust`).
- `css/style.css`: Bổ sung bộ CSS `.basc-contact-v2-*` + responsive (trên mobile tự đưa Form lên trên Thông tin liên hệ).

### Trạng thái / Lưu ý
- Đã hoàn tất, không cần chạy thêm SQL.

## [2026-12-07] Gỡ bỏ toàn bộ icon và liên kết Facebook trên toàn website

### Yêu cầu
- Khách không sử dụng Facebook, soát và gỡ bỏ hết các icon và link Facebook trên giao diện frontend.

### Giải pháp & Thay đổi
- `application/views/modules/mod_header.php`: Gỡ icon và link Facebook trên Topbar.
- `application/views/modules/mod_footer.php`: Gỡ nút icon Facebook ở cột thương hiệu trong Footer.
- `application/views/contact.php`: Gỡ nút Facebook ở mục "Theo dõi BASE" trong cột Thông tin liên hệ.
- `application/views/header.php`: Gỡ thẻ meta thừa `facebook-domain-verification` (giữ nguyên các thẻ `og:*` để chia sẻ link qua Zalo vẫn hiển thị ảnh/mô tả chuẩn).

### Trạng thái / Lưu ý
- Đã rà soát toàn bộ các trang (`home`, `about`, `products`, `product_detail`, `service_list`, `service_detail`, `news_list`, `news/index`, `contact`, `header`, `footer`) — không còn icon/link Facebook nào hiển thị.


## [2026-12-09] Hệ thống cấu hình SEO Meta Tags & Schema JSON-LD riêng cho từng trang + Hướng dẫn trong CMS

### Yêu cầu
- Cho phép tùy chỉnh `<title>`, `meta description`, `meta robots` (`INDEX/NOINDEX`), `canonical URL` (self-canonical hoặc trỏ sang trang khác) và `Schema JSON-LD` riêng cho **từng trang một** trên toàn website (Trang chủ, Sản phẩm, Thương hiệu, Danh mục, Khu vực sử dụng, Dịch vụ, Tin tức, Giới thiệu, Liên hệ).
- Bổ sung hướng dẫn chi tiết cách chỉnh sửa SEO & Schema cho từng trang và cách kiểm tra vào mục **Hướng Dẫn Sử Dụng** trong CMS Admin.

### Giải pháp & Thay đổi
- Bảng mới `base_tseo_meta` (file SQL: `chat_history/sql/2026-12-09_he-thong-seo-meta-va-schema-tung-trang.sql`) lưu cấu hình SEO theo cặp `(centity_type, centity_key)`.
- Helper & Partial dùng chung: `application/helpers/ap_module_helper.php` (`get_page_seo_meta`, `apply_page_seo_meta`), `admin/application/helpers/ap_seo_helper.php` (autoload trong `admin/application/config/autoload.php`), `admin/application/views/modules/mod_seo_box.php` (có đếm ký tự, chọn robots, canonical, nút chèn mẫu JSON-LD & validate JSON).
- Frontend: nâng cấp `application/views/header.php` ưu tiên SEO per-page (mặc định self-canonical theo `current_url()`, xuất thêm Schema riêng của trang), cập nhật `application/views/product_detail.php` (ưu tiên Schema nhập tay nếu có, để trống tự sinh Schema `Product`) và gọi `apply_page_seo_meta()` trong tất cả 7 controller (`Home.php`, `About.php`, `Contact.php`, `Products.php`, `Product_detail.php`, `News_list.php`, `News.php`).
- CMS Admin:
  - Thêm mục menu **Quản Lý SEO** (`admin/application/views/modules/mod_header.php`) với controller `admin/application/controllers/Do_seo.php` + view `admin/application/views/seo_view/index.php` cho 6 trang cố định/listing tổng và bản đồ link nhanh.
  - Gắn `mod_seo_box.php` + lưu SEO vào cả 6 form động: `Do_product` (Tab 5 `SEO & Schema`), `Do_brand_product`, `Do_cat_product`, `Do_module` (tự hiện khi `ccode = product_area`), `Do_news`, `Do_article`.
  - Thêm mục **10. Cấu Hình SEO Meta Tags & Schema JSON-LD Từng Trang** (`#seo-schema`) vào `admin/application/views/guide_view/index.php`.

### Trạng thái / Lưu ý
- Đã hoàn tất toàn bộ code frontend, CMS admin và tài liệu hướng dẫn. Cần chạy file SQL `chat_history/sql/2026-12-09_he-thong-seo-meta-va-schema-tung-trang.sql` trong phpMyAdmin trước khi sử dụng.


## [2026-12-09] Nâng cấp Trang Tin Tức Listing (`/tin-tuc`) — Filter Category 1 dòng + CTA cuối trang

### Yêu cầu
- Thêm thanh lọc bài viết 1 dòng theo chuyên mục (Category) tương tự trang Sản phẩm / Dịch vụ.
- Thêm section CTA bên dưới danh sách bài viết.

### Giải pháp & Thay đổi
- `application/controllers/News_list.php`: Nạp danh sách chuyên mục tin tức linh hoạt từ `base_tmodule` (`ccode = 'news_category'`), nhóm mở rộng trong `base_tcat_news`, `cauthor` của bài viết (kèm fallback 4 chuyên mục chuẩn: *Hướng dẫn thi công*, *So sánh vật tư*, *Kinh nghiệm chọn màu*, *Chống thấm & Bảo trì*); đếm số bài theo từng chuyên mục, lọc theo `?cat={slug}` và giữ nguyên filter khi phân trang; nạp `$cta_services` cho CTA Form.
- `application/views/news_list.php`: Nâng cấp đồng bộ Hero banner gradient đỏ đô, thanh filter Category 1 dòng ngang có badge số lượng bài, badge chuyên mục trên từng thẻ bài viết và section CTA nhận tư vấn/báo giá 2 cột (Hotline + Zalo + Form AJAX `schedule/book`) ngay dưới danh sách bài viết.
- `css/style.css`, `admin/application/views/module_view/module.php`, `admin/application/views/news_view/news.php`: Bổ sung CSS responsive cho trang tin tức mới, thêm gợi ý mã module `news_category` và nhãn "Chuyên mục / Nhãn ngắn" trong CMS.

### Trạng thái / Lưu ý
- Đã hoàn tất, hoạt động ngay không cần chạy thêm SQL (có thể thêm/sửa chuyên mục trong *Quản Lý Module* với mã `news_category` hoặc điền trực tiếp vào ô *Chuyên mục / Nhãn ngắn* của từng bài viết).


## [2026-12-09] Hoàn thiện hệ thống Tin tức (Mục 2, 3, 4, 5): Slug Category/Tag, Chi tiết bài viết Editorial + Reusable Blocks, Pagination `?page={n}` & Canonical

### Yêu cầu
- Mục 2 & 4: Trang `/tin-tuc` có filter 1 dòng theo chuyên mục (`/tin-tuc/{cat-slug}`), trang thẻ `/tin-tuc/tag/{slug}`, ô tìm bài viết, bài viết nổi bật, CTA bar cuối trang theo mẫu demo.
- Mục 3: Trang chi tiết `/tin-tuc/{slug}` đưa *Bài viết liên quan* (theo tag) xuống cuối bài thành section 3 cột, sidebar Mục lục sticky + mini CTA, box Tác giả gọn dưới title và box tác giả đầy đủ cuối bài, box Tags click về `/tin-tuc/tag/{slug}`, và các khối Reusable chèn sản phẩm/dịch vụ/mẹo vào trong bài viết.
- Mục 5: Đồng bộ phân trang tất cả trang listing sang `/{slug}?page={n}` và canonical trang 2+ tự trỏ về trang chính `/{slug}`.

### Giải pháp & Thay đổi
- `application/models/News_listing_model.php`: Model dùng chung xử lý chuyên mục, tags, ước tính phút đọc, lọc/tìm kiếm/phân trang `?page={n}`, gợi ý bài viết liên quan theo tag và bộ xử lý shortcode reusable (`[product id="..."]`, `[service_cta]`, `[tip]...[/tip]`).
- `application/config/routes.php`, `application/controllers/News_list.php`, `application/controllers/News.php`: Hỗ trợ đủ 3 cấu trúc URL `/tin-tuc`, `/tin-tuc/{cat-slug}`, `/tin-tuc/tag/{slug}` và chi tiết `/tin-tuc/{article-slug}` không xung đột; truyền `canonical_base_url` cho các trang phân trang.
- `application/views/header.php`, `application/controllers/Products.php`, `application/views/products.php`: Chuyển toàn bộ phân trang listing sản phẩm & tin tức sang `/{slug}?page={n}` và tự động xuất canonical trỏ về `/{slug}` cho trang 2 trở đi.
- `application/views/news_list.php`, `application/views/news/index.php`, `css/style.css`, `admin/application/views/news_view/news.php`: Thiết kế lại giao diện Listing, Tag và Chi tiết bài viết đúng theo 3 hình demo (sticky TOC scrollspy, author box, tags bar, reusable product/service/tip blocks, related posts theo tag, CTA bar cuối trang) kèm hướng dẫn shortcode trong CMS.

### Trạng thái / Lưu ý
- Đã hoàn tất 100% các mục 2, 3, 4, 5 — hoạt động ngay không cần chạy thêm SQL.


## [2026-12-09] Đồng bộ 1-1 trung tâm Quản Lý SEO (`Do_seo`) cho toàn bộ trang cố định & trang động + Dọn dẹp `base_tconfig`

### Yêu cầu
- Đồng bộ Trang Giới Thiệu và toàn bộ các trang khác để sửa ở **Quản Lý SEO** hay sửa trong từng màn hình chi tiết đều dùng chung 1 bản ghi duy nhất, tránh phân tán.
- Xóa các dòng cấu hình SEO thừa trong `base_tconfig`.

### Giải pháp & Thay đổi
- `admin/application/helpers/ap_seo_helper.php`, `application/controllers/About.php`: Đồng bộ `about` trỏ thẳng về `('article', '1')`; bổ sung `admin_get_seo_groups()` & `admin_get_seo_items_by_group()` tải danh sách toàn bộ 7 nhóm trang (*Trang cố định*, *Thương hiệu*, *Danh mục SP*, *Khu vực*, *Sản phẩm*, *Dịch vụ*, *Tin tức*) kèm trạng thái SEO trong 1 query.
- `admin/application/controllers/Do_seo.php`, `admin/application/views/seo_view/index.php`: Nâng cấp **Quản Lý SEO** thành Hub quản lý tập trung toàn site có tab phân nhóm, ô lọc nhanh, nút mở trang thực tế & sửa nội dung gốc, đồng bộ 100% cùng bản ghi `(centity_type, centity_key)` với các form CMS riêng lẻ.
- `chat_history/sql/2026-12-09_don-dep-config-seo-thua.sql`: Xóa `nid IN (2, 85, 86)` thừa trong `base_tconfig`, xóa bản ghi trùng `('page', 'about')` trong `base_tseo_meta` và đổi tên rõ nghĩa cho 3 cấu hình SEO Global giữ lại (`nid = 3, 4, 87`).

### Trạng thái / Lưu ý
- Đã hoàn tất, upload 4 file (`ap_seo_helper.php`, `Do_seo.php`, `seo_view/index.php`, `About.php`) và chạy file SQL dọn dẹp.


## [2026-12-11] Sửa lỗi upload ảnh `.webp` ở Quản Lý Slide (`do_banner_images`)

### Yêu cầu
- Khắc phục lỗi không upload được ảnh định dạng `.webp` trong `/admin/index.php/do_banner_images/f_edit`.

### Giải pháp & Thay đổi
- `admin/application/helpers/ap_function_helper.php`: Nâng giới hạn upload trong `Fupload_resize_img` lên 10MB, giữ kênh alpha khi resize ảnh `.webp`, và bổ sung hỗ trợ `image/webp` trong `resize_img`.
- `admin/application/controllers/Do_banner_edit.php` + `admin/application/config/routes.php`: Tạo controller UTF-8 mới (route `do_banner_images` & `do_banner_images/(:any)` về `Do_banner_edit`) dùng `Fupload_resize_img` hỗ trợ đầy đủ WebP, JPG, PNG, GIF, SVG vào thư mục `upload/banner/`.
- `admin/application/views/banner_images_view/tkb_banner_images.php`: Bổ sung `accept="image/*,.webp"` và nhãn định dạng hỗ trợ.

### Trạng thái / Lưu ý
- Đã hoàn tất. Upload 4 file (`ap_function_helper.php`, `Do_banner_edit.php`, `admin/application/config/routes.php`, `tkb_banner_images.php`) lên server để áp dụng.


## [2026-12-11] Hero Banner trang chủ hiển thị full ảnh, không cắt xén, không mờ

### Yêu cầu
- Banner trang chủ bị cắt xén và hơi mờ, cần hiển thị trọn vẹn ảnh.

### Giải pháp & Thay đổi
- `css/style.css`: Bổ sung block override cho `.basc-hero-image-slider` — chiều cao slider tự theo tỉ lệ thật của ảnh (xếp chồng slide bằng CSS grid), ảnh `width:100%; height:auto; object-fit:contain`, tắt hiệu ứng zoom/filter và lớp phủ tối `.basc-slide-img-scrim` gây mờ; 2 nút CTA nổi cách đáy 48px (mobile chuyển xuống dưới ảnh).

### Trạng thái / Lưu ý
- Đã hoàn tất, chỉ cần upload `css/style.css`. Nên upload lại ảnh banner gốc đúng kích thước 1920px chiều ngang để sắc nét nhất.


## [2026-12-17] Tạo `robots.txt` tạm chặn bot khi deploy live & cấu hình 301 redirect `basegroup.vn` -> `www.basegroup.vn`

### Yêu cầu
- Tạo file `robots.txt` chặn tạm toàn bộ bot (`User-agent: *` / `Disallow: /`) trong lúc khách hoàn thiện nội dung trên domain live.
- Kiểm tra và cấu hình auto 301 redirect từ `https://basegroup.vn` về `https://www.basegroup.vn`.

### Giải pháp & Thay đổi
- `robots.txt`: Tạo file mới tại gốc workspace với nội dung `User-agent: *` và `Disallow: /`.
- `.htaccess`: Thêm rule 301 redirect cho `HTTP_HOST` `^basegroup\.vn$` về `https://www.basegroup.vn/$1` và ép HTTPS cho `www.basegroup.vn` (đặt trước rule rewrite `index.php`, không ảnh hưởng `localhost` hay domain demo).

### Trạng thái / Lưu ý
- Đã hoàn tất. Cần upload 2 file `robots.txt` và `.htaccess` lên thư mục gốc của domain live `basegroup.vn`.


## [2026-12-23] Cấu hình URL & Text 2 nút CTA Hero Banner trong CMS + Fix alignment, responsive & zoom

### Yêu cầu
- Cho phép cấu hình URL (và chữ hiển thị) cho từng nút CTA trên Hero Banner trang chủ và chỉnh link mặc định về đúng trang đích (`/san-pham`, `/dich-vu`, `#bao-gia`).
- Khắc phục lỗi 2 nút CTA trên Hero Banner bị lệch sát mép trái, không khớp alignment `.basc-container` toàn site, và bị lỗi bố cục khi zoom / responsive.

### Giải pháp & Thay đổi
- `admin/application/controllers/Do_banner_edit.php` + `admin/application/views/banner_images_view/tkb_banner_images.php`: Bổ sung 4 trường cấu hình (`Nút CTA 1: Chữ nút & URL`, `Nút CTA 2: Chữ nút & URL`), lưu JSON vào cột `ctag` có sẵn (tương thích ngược với dữ liệu cũ, không cần ALTER TABLE).
- `application/views/home.php`: Parse JSON từ `ctag` để render đúng chữ & URL cho cả 2 nút CTA (hỗ trợ URL tương đối, `#anchor`, `https://...`, `tel:...`; ẩn nút nếu để trống cả chữ và URL); fix slide 1 mặc định về `/san-pham` thay vì `#san-pham`.
- `css/style.css`: Khôi phục `.basc-slide-content-wrap.basc-container` đúng `max-width: 1220px; margin: 0 auto; padding: 0 20px` thẳng hàng trục toàn site; dùng `clamp()` cho `padding-bottom` và kích thước 2 nút CTA để co giãn tỷ lệ khi zoom (125%–175%) và responsive mượt trên tablet/mobile.
- `chat_history/sql/2026-12-23_update_hero_banner_cta_urls.sql`: SQL đồng bộ sẵn CTA cho 3 slide hiện tại.

### Trạng thái / Lưu ý
- Đã hoàn tất. Upload 4 file (`Do_banner_edit.php`, `tkb_banner_images.php`, `home.php`, `css/style.css`) và chạy file SQL nếu muốn cập nhật sẵn 3 slide trong DB.
