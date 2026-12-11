-- =========================================================================
-- FILE SQL: NÂNG CẤP TRANG SẢN PHẨM LISTING & CHI TIẾT SẢN PHẨM (PLP + PDP)
-- Ngày tạo: 2026-12-07
-- Nội dung:
--   1. Bổ sung 2 cột cproduct_areas và cproduct_extra vào bảng base_tproducts
--   2. Bổ sung 2 khu vực sử dụng mặc định (product_area) vào bảng base_tmodule
--   3. Bổ sung các cấu hình Hero, SEO, bài viết liên quan & CTA trang /san-pham vào base_tconfig
-- =========================================================================

-- 1. THÊM CỘT cproduct_areas VÀ cproduct_extra VÀO BẢNG base_tproducts (Chạy 1 lần duy nhất)
ALTER TABLE `base_tproducts`
    ADD COLUMN `cproduct_areas` VARCHAR(255) NULL COMMENT 'Danh sách slug khu vực sử dụng cách nhau bởi dấu phẩy (vd: trong-nha,ngoai-troi)' AFTER `nid_brand_products`,
    ADD COLUMN `cproduct_extra` LONGTEXT NULL COMMENT 'JSON cấu hình phân loại màu, nơi sử dụng, thông số kỹ thuật, vì sao chọn, video, dụng cụ đi kèm & FAQ' AFTER `cdetail`;

-- 2. CHÈN KHU VỰC SỬ DỤNG MẶC ĐỊNH CHO URL /san-pham/khu-vuc/{slug} (base_tmodule)
DELETE FROM `base_tmodule` WHERE `ccode` = 'product_area';

INSERT INTO `base_tmodule` (`ccode`, `cmodule`, `ctag`, `cimage`, `cnote`, `nstatus`, `cindex`, `niduser01`, `ddate01`) VALUES
('product_area', 'Trong nhà',  'trong-nha',  '', 'Các dòng keo chà ron Epoxy 2 thành phần và vật tư chuyên dụng cho nội thất: phòng khách, nhà tắm, toilet và phòng bếp.', 1, '1', 1, '2026-12-07'),
('product_area', 'Ngoài trời', 'ngoai-troi', '', 'Các dòng keo chà ron Epoxy chuyên dụng ngoài trời kháng tia UV, chịu nắng mưa và hóa chất clo cho ban công, sân thượng, hồ bơi.', 1, '2', 1, '2026-12-07');

-- 3. CẤU HÌNH NỘI DUNG TRANG LISTING SẢN PHẨM (base_tconfig)
DELETE FROM `base_tconfig` WHERE `ccode` IN (
    'prod_list_hero_title',
    'prod_list_hero_desc',
    'prod_list_seo_title',
    'prod_list_seo_content',
    'prod_list_guide_news_ids',
    'prod_list_cta_eyebrow',
    'prod_list_cta_title',
    'prod_list_cta_desc'
);

INSERT INTO `base_tconfig` (`ccode`, `cname`, `cvalue`, `cnote`, `niduser01`, `ddate01`, `nstatus`) VALUES
('prod_list_hero_title',     'Trang SP - Tiêu đề Hero', 'Tất Cả Sản Phẩm', 'product', 1, '2026-12-07 13:45:00', 1),
('prod_list_hero_desc',      'Trang SP - Mô tả Hero', 'keo chà ron epoxy chính hãng, keo dán, súng bắn keo, dụng cụ và máy cắt ron.', 'product', 1, '2026-12-07 13:45:00', 1),
('prod_list_seo_title',      'Trang SP - Tiêu đề khối giới thiệu SEO', 'Keo chà ron epoxy 2 thành phần & dụng cụ thi công ron chính hãng', 'product', 1, '2026-12-07 13:45:00', 1),
('prod_list_seo_content',    'Trang SP - Nội dung khối giới thiệu SEO (HTML)', '<p>BASE phân phối chính hãng các dòng <strong>keo chà ron Epoxy 2 thành phần</strong> (KGT, Grano, Cetex, Demex, Joinbond) cùng đầy đủ súng bắn keo trợ lực, bi cầu miết ron, sáp bôi gạch và máy cắt ron chuyên dụng. Mọi sản phẩm đều có đầy đủ chứng từ CO/CQ và hỗ trợ kỹ thuật 24/7.</p><h3>Cách chọn keo chà ron phù hợp</h3><p>Với khu vực <strong>trong nhà</strong> (phòng khách, nhà tắm, bếp), ưu tiên keo Epoxy bóng mịn hoặc nhám mờ tiệp màu gạch. Với <strong>ngoài trời, sân thượng, hồ bơi</strong>, hãy chọn dòng keo kháng tia UV, chịu giãn nở nhiệt và hóa chất clo.</p>', 'product', 1, '2026-12-07 13:45:00', 1),
('prod_list_guide_news_ids', 'Trang SP - ID bài viết hướng dẫn (vd: 119,120,121; để trống = auto theo tag)', '', 'product', 1, '2026-12-07 13:45:00', 1),
('prod_list_cta_eyebrow',    'Trang SP - Eyebrow banner CTA thi công', 'DỊCH VỤ THI CÔNG TRỌN GÓI', 'product', 1, '2026-12-07 13:45:00', 1),
('prod_list_cta_title',      'Trang SP - Tiêu đề banner CTA thi công', 'Không muốn tự làm? Để đội thợ BASE thi công giúp bạn', 'product', 1, '2026-12-07 13:45:00', 1),
('prod_list_cta_desc',       'Trang SP - Mô tả banner CTA thi công', 'Khảo sát tận nơi, báo giá rõ ràng theo m², nghiệm thu bằng thử nước.', 'product', 1, '2026-12-07 13:45:00', 1);
