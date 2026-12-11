-- ========================================================
-- CẬP NHẬT CẤU HÌNH HOMEPAGE, SEO, SCHEMA VÀ CÁC THÀNH PHẦN TÙY BIẾN
-- Ngày: 2026-11-27
-- Mô tả: Mở rộng trường cvalue thành TEXT để chứa Schema JSON-LD & danh sách xuống dòng,
--        bổ sung toàn bộ cấu hình tiêu đề các section Homepage,
--        bổ sung bảng so sánh Before/After, dropdown dịch vụ CTA form, nút bấm,
--        cấu hình On/Off UGC, thẻ meta robots, canonical và Schema JSON-LD.
-- ========================================================

-- 1. Mở rộng độ dài trường dữ liệu bảng base_tconfig
ALTER TABLE `base_tconfig` MODIFY COLUMN `cname` VARCHAR(100) DEFAULT NULL;
ALTER TABLE `base_tconfig` MODIFY COLUMN `cvalue` TEXT DEFAULT NULL;

-- 2. Dọn sạch các key cấu hình nếu đã tồn tại để tránh trùng lặp
DELETE FROM `base_tconfig` WHERE `ccode` IN (
  'home_hero_btn1_text', 'home_hero_btn2_text', 'home_sec_logos_title',
  'home_sec_product_eyebrow', 'home_sec_product_title', 'home_sec_product_desc', 'home_sec_product_tab_all',
  'home_sec_cat_eyebrow', 'home_sec_cat_title', 'home_sec_cat_desc', 'home_sec_cat_btn',
  'home_sec_service_eyebrow', 'home_sec_service_title', 'home_sec_service_desc', 'home_sec_service_btn', 'home_sec_service_all_btn',
  'home_sec_review_eyebrow', 'home_sec_review_title', 'home_sec_review_desc', 'home_sec_review_btn',
  'home_sec_why_eyebrow', 'home_sec_why_title', 'home_sec_why_box_title', 'home_sec_why_box_eyebrow', 'home_sec_why_btn',
  'home_compare_before_tag', 'home_compare_before_items',
  'home_compare_after_tag', 'home_compare_after_items',
  'home_sec_ugc_eyebrow', 'home_sec_ugc_title', 'home_sec_ugc_desc', 'home_show_ugc',
  'home_sec_about_eyebrow', 'home_sec_about_title', 'home_sec_about_desc1', 'home_sec_about_desc2', 'home_sec_about_btn',
  'home_sec_faq_eyebrow', 'home_sec_faq_title', 'home_sec_faq_desc', 'home_sec_faq_btn',
  'home_sec_cta_badge', 'home_sec_cta_title', 'home_sec_cta_desc', 'home_sec_cta_btn', 'home_cta_services',
  'seo_meta_robots', 'seo_canonical_url', 'seo_schema_json'
);

-- 3. Thêm mới cấu hình vào base_tconfig
INSERT INTO `base_tconfig` (`ccode`, `cname`, `cvalue`, `cnote`, `niduser01`, `ddate01`, `nstatus`) VALUES
-- Hero Section Buttons
('home_hero_btn1_text', 'Hero: Nút 1 (Mua vật tư)', 'Mua Vật Tư Ngay', 'homepage', 1, NOW(), 1),
('home_hero_btn2_text', 'Hero: Nút 2 (Đặt lịch)', 'Đặt Lịch Thi Công', 'homepage', 1, NOW(), 1),

-- Section Dải Logo Đối tác
('home_sec_logos_title', 'Trang chủ - Logo: Tiêu đề', 'Tin dùng & đồng hành cùng:', 'homepage', 1, NOW(), 1),

-- Section Sản Phẩm Chủ Lực
('home_sec_product_eyebrow', 'Trang chủ - SP: Eyebrow', 'NHÓM SẢN PHẨM CHỦ LỰC', 'homepage', 1, NOW(), 1),
('home_sec_product_title', 'Trang chủ - SP: Tiêu đề', 'Keo Ron Epoxy 2 Thành Phần & Dụng Cụ Thi Công', 'homepage', 1, NOW(), 1),
('home_sec_product_desc', 'Trang chủ - SP: Mô tả', 'Đầy đủ vật tư keo chà ron Epoxy chai đôi và bộ công cụ chuyên dụng giúp đường ron phẳng mịn, bền đẹp chuẩn thợ.', 'homepage', 1, NOW(), 1),
('home_sec_product_tab_all', 'Trang chủ - SP: Tab tất cả', 'Tất cả sản phẩm', 'homepage', 1, NOW(), 1),

-- Section Danh Mục Vật Tư
('home_sec_cat_eyebrow', 'Trang chủ - DM: Eyebrow', 'DANH MỤC VẬT TƯ', 'homepage', 1, NOW(), 1),
('home_sec_cat_title', 'Trang chủ - DM: Tiêu đề', 'Vật Tư & Thiết Bị Chà Ron Chuyên Nghiệp', 'homepage', 1, NOW(), 1),
('home_sec_cat_desc', 'Trang chủ - DM: Mô tả', 'Trang thiết bị chuyên biệt giúp gia chủ tự thi công dễ dàng và thợ thầu thi công nhanh gọn, chuẩn kỹ thuật Đức.', 'homepage', 1, NOW(), 1),
('home_sec_cat_btn', 'Trang chủ - DM: Nút xem tất cả', 'Xem toàn bộ danh mục', 'homepage', 1, NOW(), 1),

-- Section Dịch Vụ Thi Công
('home_sec_service_eyebrow', 'Trang chủ - DV: Eyebrow', 'DỊCH VỤ THI CÔNG TRỌN GÓI', 'homepage', 1, NOW(), 1),
('home_sec_service_title', 'Trang chủ - DV: Tiêu đề', 'Thi Công Ron Gạch Mới & Phục Hồi Ron Cũ Chuẩn Thợ', 'homepage', 1, NOW(), 1),
('home_sec_service_desc', 'Trang chủ - DV: Mô tả', 'Quy trình chuẩn Đức – Máy móc chuyên dụng hút bụi không ồn – Bảo hành đường ron lên tới 10 năm.', 'homepage', 1, NOW(), 1),
('home_sec_service_btn', 'Trang chủ - DV: Nút báo giá', 'Đăng ký nhận báo giá chi tiết', 'homepage', 1, NOW(), 1),
('home_sec_service_all_btn', 'Trang chủ - DV: Nút tất cả dịch vụ', 'Xem Tất Cả Dịch Vụ', 'homepage', 1, NOW(), 1),

-- Section Đánh Giá Khách Hàng
('home_sec_review_eyebrow', 'Trang chủ - Review: Eyebrow', 'ĐÁNH GIÁ TỪ KHÁCH HÀNG', 'homepage', 1, NOW(), 1),
('home_sec_review_title', 'Trang chủ - Review: Tiêu đề', 'Hơn 3.500+ Khách Hàng & Nhà Thầu Tin Dùng BASC', 'homepage', 1, NOW(), 1),
('home_sec_review_desc', 'Trang chủ - Review: Mô tả', 'Cảm nhận chân thực từ gia chủ tự chà ron tại nhà đến đội thợ thi công hoàn thiện biệt thự, căn hộ cao cấp.', 'homepage', 1, NOW(), 1),
('home_sec_review_btn', 'Trang chủ - Review: Nút xem thêm', 'Xem thêm đánh giá trên Facebook', 'homepage', 1, NOW(), 1),

-- Section Vì Sao Chọn BASC & Bảng So Sánh Before / After
('home_sec_why_eyebrow', 'Trang chủ - Why: Eyebrow', 'VÌ SAO CHỌN BASC', 'homepage', 1, NOW(), 1),
('home_sec_why_title', 'Trang chủ - Why: Tiêu đề', 'Giải Pháp Ron Gạch Toàn Diện Từ Vật Tư Đến Thi Công', 'homepage', 1, NOW(), 1),
('home_sec_why_box_eyebrow', 'Trang chủ - Why: Eyebrow box so sánh', 'So sánh thực tế', 'homepage', 1, NOW(), 1),
('home_sec_why_box_title', 'Trang chủ - Why: Tiêu đề tư vấn', 'Khác Biệt Rõ Rệt Sau 6 Tháng Sử Dụng', 'homepage', 1, NOW(), 1),
('home_sec_why_btn', 'Trang chủ - Why: Nút hotline', 'Gọi Hotline Ngay', 'homepage', 1, NOW(), 1),

('home_compare_before_tag', 'So sánh: Nhãn cột trái (Trước)', 'Ron xi măng thường', 'homepage', 1, NOW(), 1),
('home_compare_before_items', 'So sánh: Ý cột trái (mỗi dòng 1 ý)', 'Dễ thấm nước, ố đen nhanh\nNứt nẻ, bong tróc khi lau chùi\nSinh nấm mốc gây mùi hôi', 'homepage', 1, NOW(), 1),
('home_compare_after_tag', 'So sánh: Nhãn cột phải (Sau)', 'Keo Epoxy BASC', 'homepage', 1, NOW(), 1),
('home_compare_after_items', 'So sánh: Ý cột phải (mỗi dòng 1 ý)', 'Chống thấm & bám bẩn 100%\nBóng mịn như men, siêu cứng\nKháng khuẩn, bảo hành 10 năm', 'homepage', 1, NOW(), 1),

-- Section UGC Công Trình Thực Tế (Kèm On/Off Toggle)
('home_sec_ugc_eyebrow', 'Trang chủ - UGC: Eyebrow', 'HÌNH ẢNH & VIDEO THỰC TẾ', 'homepage', 1, NOW(), 1),
('home_sec_ugc_title', 'Trang chủ - UGC: Tiêu đề', 'Cận Cảnh Công Trình Đã Hoàn Thiện Bằng Keo Ron BASC', 'homepage', 1, NOW(), 1),
('home_sec_ugc_desc', 'Trang chủ - UGC: Mô tả', 'Đường ron phẳng mịn, bo cong thẩm mỹ, kháng nước tuyệt đối tại các dự án thực tế trên cả nước.', 'homepage', 1, NOW(), 1),
('home_show_ugc', 'Trang chủ - UGC: Bật/Tắt (1=Hiện, 0=Ẩn)', '1', 'homepage', 1, NOW(), 1),

-- Section Về BASC
('home_sec_about_eyebrow', 'Trang chủ - About: Eyebrow', 'VỀ CHÚNG TÔI', 'homepage', 1, NOW(), 1),
('home_sec_about_title', 'Trang chủ - About: Tiêu đề', 'BASC – Tiên Phong Giải Pháp Keo Ron Men Sứ & Dụng Cụ Ốp Lát', 'homepage', 1, NOW(), 1),
('home_sec_about_desc1', 'Trang chủ - About: Đoạn 1', 'BASC tự hào là đơn vị chuyên sâu về vật tư chà ron men sứ Epoxy và dụng cụ thi công ron gạch chất lượng cao tại Việt Nam.', 'homepage', 1, NOW(), 1),
('home_sec_about_desc2', 'Trang chủ - About: Đoạn 2', 'Với công nghệ sản xuất tiêu chuẩn Châu Âu và đội ngũ kỹ thuật giàu kinh nghiệm, chúng tôi mang tới những giải pháp ron gạch hoàn mỹ, chống thấm mốc vĩnh viễn cho mọi công trình.', 'homepage', 1, NOW(), 1),
('home_sec_about_btn', 'Trang chủ - About: Nút xem thêm', 'Tìm hiểu thêm về BASC', 'homepage', 1, NOW(), 1),

-- Section Câu Hỏi Thường Gặp (FAQs)
('home_sec_faq_eyebrow', 'Trang chủ - FAQ: Eyebrow', 'CÂU HỎI THƯỜNG GẶP', 'homepage', 1, NOW(), 1),
('home_sec_faq_title', 'Trang chủ - FAQ: Tiêu đề', 'Giải Đáp Thắc Mắc Về Keo Ron Epoxy & Thi Công', 'homepage', 1, NOW(), 1),
('home_sec_faq_desc', 'Trang chủ - FAQ: Mô tả', 'Những câu hỏi khách hàng thường quan tâm nhất khi lựa chọn vật tư và dịch vụ thi công ron gạch tại BASC.', 'homepage', 1, NOW(), 1),
('home_sec_faq_btn', 'Trang chủ - FAQ: Nút xem thêm', 'Xem tất cả câu hỏi', 'homepage', 1, NOW(), 1),

-- Section Final CTA & Form Đặt Lịch
('home_sec_cta_badge', 'Trang chủ - CTA: Huy hiệu', 'TƯ VẤN & BÁO GIÁ MIỄN PHÍ TRONG 15 PHÚT', 'homepage', 1, NOW(), 1),
('home_sec_cta_title', 'Trang chủ - CTA: Tiêu đề', 'Sẵn Sàng Nâng Tầm Đẳng Cấp Cho Đường Ron Gạch Nhà Bạn?', 'homepage', 1, NOW(), 1),
('home_sec_cta_desc', 'Trang chủ - CTA: Mô tả', 'Liên hệ ngay với chuyên gia kỹ thuật BASC để được tư vấn màu ron phù hợp, tính toán định mức vật tư và nhận báo giá ưu đãi tốt nhất hôm nay.', 'homepage', 1, NOW(), 1),
('home_sec_cta_btn', 'Trang chủ - CTA: Nút liên hệ', 'Gọi Ngay', 'homepage', 1, NOW(), 1),
('home_cta_services', 'Trang chủ - CTA: Danh sách dịch vụ form (mỗi dòng 1 mục, để trống tự lấy từ tin tức dịch vụ)', 'Thi công trọn gói nhà ở dân dụng\nChống thấm ron phòng tắm & toilet\nCạo ron cũ & phục hồi ron mới\nTư vấn & đặt mua vật tư keo ron', 'homepage', 1, NOW(), 1),

-- Cấu hình SEO & Schema
('seo_meta_robots', 'SEO - Robots Tag', 'INDEX, FOLLOW', 'seo', 1, NOW(), 1),
('seo_canonical_url', 'SEO - Canonical URL (để trống tự lấy)', '', 'seo', 1, NOW(), 1),
('seo_schema_json', 'SEO - Schema JSON-LD cấu trúc website', '{\n  \"@context\": \"https://schema.org\",\n  \"@type\": \"Organization\",\n  \"name\": \"BASC - Vật Tư & Thi Công Ron Gạch Cao Cấp\",\n  \"url\": \"https://basc.vn/\",\n  \"logo\": \"https://basc.vn/images/logo.svg\",\n  \"description\": \"Chuyên cung cấp keo chà ron Epoxy 2 thành phần, dụng cụ chuyên dụng và dịch vụ thi công ron gạch trọn gói chuẩn Đức.\",\n  \"telephone\": \"0909688810\"\n}', 'seo', 1, NOW(), 1);
