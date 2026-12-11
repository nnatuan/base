-- ========================================================
-- Thêm các cấu hình động cho Trang Giới Thiệu (About),
-- Trang Liên Hệ (Contact) và Trang Tin tức & Dịch vụ (News)
-- ========================================================

INSERT INTO `base_tconfig` (`ccode`, `cname`, `cvalue`, `cnote`, `niduser01`, `ddate01`, `nstatus`) VALUES
-- 1. Trang Giới Thiệu (About)
('about_cta_title', 'Trang Giới Thiệu - Tiêu đề CTA', 'Đồng Hành Cùng BASC Kiến Tạo Không Gian Sang Trọng', 'about', 1, NOW(), 1),
('about_cta_desc', 'Trang Giới Thiệu - Mô tả CTA', 'Liên hệ ngay hôm nay để nhận tư vấn bảng màu keo ron Epoxy cao cấp và đặt lịch khảo sát công trình hoàn toàn miễn phí!', 'about', 1, NOW(), 1),
('about_cta_btn', 'Trang Giới Thiệu - Chữ nút xem SP', 'Xem Vật Tư Keo Ron', 'about', 1, NOW(), 1),

-- 2. Trang Liên Hệ (Contact)
('contact_header_badge', 'Trang Liên Hệ - Tag / Eyebrow', 'Liên Hệ & Tư Vấn Khảo Sát', 'contact', 1, NOW(), 1),
('contact_header_title', 'Trang Liên Hệ - Tiêu đề chính', 'Liên Hệ Với BASC - Chuyên Vật Tư & Thi Công Ron Gạch', 'contact', 1, NOW(), 1),
('contact_header_desc', 'Trang Liên Hệ - Mô tả đầu trang', 'Đội ngũ chuyên gia kỹ thuật BASC luôn sẵn sàng giải đáp mọi thắc mắc, tư vấn bảng màu keo ron phù hợp và khảo sát mặt bằng tận nơi hoàn toàn miễn phí.', 'contact', 1, NOW(), 1),
('contact_form_title', 'Trang Liên Hệ - Tiêu đề Form', 'Gửi Yêu Cầu Tư Vấn & Khảo Sát', 'contact', 1, NOW(), 1),
('contact_form_subtitle', 'Trang Liên Hệ - Mô tả Form', 'Điền thông tin bên dưới, chuyên viên của BASC sẽ liên hệ tư vấn trực tiếp cho Quý khách.', 'contact', 1, NOW(), 1),
('contact_benefit_title', 'Trang Liên Hệ - Tiêu đề khối cam kết', 'Cam Kết Từ Thương Hiệu BASC', 'contact', 1, NOW(), 1),
('contact_hours_title', 'Trang Liên Hệ - Tiêu đề Giờ làm việc', 'Giờ Làm Việc & Tiếp Nhận', 'contact', 1, NOW(), 1),
('contact_hours_time', 'Trang Liên Hệ - Khung giờ làm việc', '08:00 - 21:00', 'contact', 1, NOW(), 1),
('contact_hours_note', 'Trang Liên Hệ - Ghi chú ngày làm việc', '(Tất cả các ngày trong tuần, kể cả Thứ 7 và Chủ Nhật)', 'contact', 1, NOW(), 1),
('contact_hours_hotline_note', 'Trang Liên Hệ - Ghi chú Hotline', 'Hotline tư vấn:', 'contact', 1, NOW(), 1),
('contact_info_box_1_title', 'Trang Liên Hệ - Thẻ 1: Tiêu đề Trụ sở', 'Kho Vật Tư & Trụ Sở', 'contact', 1, NOW(), 1),
('contact_info_box_2_title', 'Trang Liên Hệ - Thẻ 2: Tiêu đề Hotline', 'Hotline & Đặt Lịch', 'contact', 1, NOW(), 1),
('contact_info_box_2_sub', 'Trang Liên Hệ - Thẻ 2: Ghi chú Hotline', 'Tư vấn kỹ thuật 24/7', 'contact', 1, NOW(), 1),
('contact_info_box_3_title', 'Trang Liên Hệ - Thẻ 3: Tiêu đề Email', 'Email Tiếp Nhận', 'contact', 1, NOW(), 1),
('contact_info_box_3_sub', 'Trang Liên Hệ - Thẻ 3: Ghi chú Email', 'Phản hồi trong 30 phút', 'contact', 1, NOW(), 1),

-- 3. Trang Tin tức & Dịch vụ (News Sidebar)
('news_sidebar_cta_title', 'Trang Tin Tức - Tiêu đề Box Sidebar', 'Tư Vấn & Khảo Sát Miễn Phí', 'news', 1, NOW(), 1),
('news_sidebar_cta_desc', 'Trang Tin Tức - Mô tả Box Sidebar', 'Quý khách có nhu cầu tư vấn phương án thi công chà ron hoặc báo giá vật tư xin vui lòng liên hệ ngay với chúng tôi.', 'news', 1, NOW(), 1);

-- 4. Chuẩn hóa tên thương hiệu BASE -> BASC trong bài viết Giới thiệu (base_tarticle nid = 1)
UPDATE `base_tarticle` 
SET 
    `ctitle` = REPLACE(`ctitle`, 'BASE', 'BASC'),
    `ctag` = REPLACE(`ctag`, 'base', 'basc'),
    `cshort_content` = REPLACE(`cshort_content`, 'BASE', 'BASC'),
    `ccontent` = REPLACE(`ccontent`, 'BASE', 'BASC')
WHERE `nid` = 1;
