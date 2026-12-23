-- =============================================================
-- Cấu hình Tracking: Google Tag Manager (GTM) & Google Analytics 4 (GA4)
-- Ngày: 2026-12-11
-- Cách dùng:
--   1. Chạy file này trong phpMyAdmin để tạo 2 dòng cấu hình mới.
--   2. Vào CMS Admin > Quản Lý Cấu Hình, sửa 2 mục:
--      - gtm_container_id  : dán ID dạng GTM-XXXXXXX
--      - ga4_measurement_id: dán ID dạng G-XXXXXXXXXX
--   3. Để trống = tắt tracking (website vẫn chạy bình thường).
-- =============================================================

DELETE FROM `base_tconfig` WHERE `ccode` IN ('gtm_container_id', 'ga4_measurement_id');

INSERT INTO `base_tconfig` (`ccode`, `cname`, `cvalue`, `cnote`, `niduser01`, `ddate01`, `nstatus`) VALUES
('gtm_container_id', 'GTM Container ID', '', 'ID dang GTM-XXXXXXX', 1, NOW(), 1),
('ga4_measurement_id', 'GA4 Measurement ID', '', 'ID dang G-XXXXXXXXXX', 1, NOW(), 1);
