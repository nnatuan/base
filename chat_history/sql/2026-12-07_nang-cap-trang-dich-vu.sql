-- =========================================================================
-- FILE SQL: NÂNG CẤP TRANG DỊCH VỤ LISTING & CHI TIẾT DỊCH VỤ (CMS DYNAMIC)
-- Ngày tạo: 2026-12-07
-- Nội dung:
--   1. Bổ sung cột cservice_extra (LONGTEXT) vào base_tnews để lưu cấu hình riêng từng dịch vụ
--   2. Bổ sung 6 yếu tố ảnh hưởng chi phí thi công (cost_factor) vào base_tmodule
--   3. Bổ sung cấu hình Hero trang /dich-vu vào base_tconfig
-- =========================================================================

-- 1. THÊM CỘT cservice_extra VÀO BẢNG base_tnews (Chạy 1 lần duy nhất)
ALTER TABLE `base_tnews`
    ADD COLUMN `cservice_extra` LONGTEXT NULL COMMENT 'JSON cấu hình nội dung chi tiết từng dịch vụ' AFTER `cproduct_str_id`;

-- 2. CHÈN 6 YẾU TỐ ẢNH HƯỞNG ĐẾN CHI PHÍ CHÀ RON (base_tmodule)
DELETE FROM `base_tmodule` WHERE `ccode` = 'cost_factor';

INSERT INTO `base_tmodule` (`ccode`, `cmodule`, `ctag`, `cimage`, `cnote`, `nstatus`, `cindex`, `niduser01`, `ddate01`) VALUES
('cost_factor', 'Diện tích thi công',          '01', '', 'Tính theo tổng diện tích m² mặt sàn/tường. Diện tích càng lớn đơn giá trọn gói trên mỗi m² càng ưu đãi.', 1, '1', 1, '2026-12-07'),
('cost_factor', 'Kích thước gạch & khe ron',   '02', '', 'Gạch khổ nhỏ (30x30, thẻ, mosaic) có tổng chiều dài đường ron nhiều hơn gạch khổ lớn (60x60, 80x80, 120x120).', 1, '2', 1, '2026-12-07'),
('cost_factor', 'Tình trạng ron cũ',           '03', '', 'Công trình mới ốp lát chỉ cần vệ sinh nhẹ, còn nhà đang ở cần dùng máy cắt nạo vét ron xi măng cũ bị mốc đen.', 1, '3', 1, '2026-12-07'),
('cost_factor', 'Loại keo & màu sắc',          '04', '', 'Lựa chọn dòng keo trong nhà tiêu chuẩn, keo ngoài trời kháng UV, keo chịu clo hồ bơi hay keo ánh kim tuyến cao cấp.', 1, '4', 1, '2026-12-07'),
('cost_factor', 'Vị trí & điều kiện thi công', '05', '', 'Mặt sàn trống thi công nhanh hơn khu vực tường đứng, nhà vệ sinh chật hẹp hoặc nhà đang ở cần che phủ đồ đạc.', 1, '5', 1, '2026-12-07'),
('cost_factor', 'Mặt bằng & tiến độ',          '06', '', 'Yêu cầu thi công ngoài giờ hành chính, ban đêm, ngày lễ hoặc tiến độ gấp cho công trình thương mại.', 1, '6', 1, '2026-12-07');

-- 3. CẤU HÌNH HERO TRANG DỊCH VỤ LISTING (base_tconfig)
DELETE FROM `base_tconfig` WHERE `ccode` IN ('svc_list_hero_title', 'svc_list_hero_desc');

INSERT INTO `base_tconfig` (`ccode`, `cname`, `cvalue`, `cnote`, `niduser01`, `ddate01`, `nstatus`) VALUES
('svc_list_hero_title', 'Trang Dịch Vụ - Tiêu đề Hero', 'Dịch vụ thi công chà ron <span>trọn gói</span>', 'service', 1, '2026-12-07 12:15:00', 1),
('svc_list_hero_desc',  'Trang Dịch Vụ - Mô tả Hero',   '6 dịch vụ cho nhà mới, cải tạo ron cũ, khu vực ẩm ướt, ngoài trời, hồ bơi và dự án thương mại. Khảo sát tận nơi, báo giá rõ ràng theo m², nghiệm thu bằng thử nước.', 'service', 1, '2026-12-07 12:15:00', 1);
