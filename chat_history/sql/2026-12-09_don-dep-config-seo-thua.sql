-- ============================================================================
-- Migration: Dọn dẹp các dòng cấu hình SEO thừa trong base_tconfig
-- Ngày: 2026-12-09
-- Lý do: Đã tách quản lý SEO Meta Tags (Title, Description, Robots, Canonical,
--        Schema riêng từng trang) sang bảng base_tseo_meta và menu Quản Lý SEO.
--        Xóa các cấu hình cũ trùng lặp/không dùng để khách đỡ rối.
-- ============================================================================

-- 1. Xóa 3 dòng SEO thừa / không còn sử dụng trong base_tconfig:
--    - nid = 2  (meta keyword global): thẻ meta keywords đã lỗi thời, header.php không xuất.
--    - nid = 85 (seo_meta_robots): đã chuyển sang chỉnh riêng từng trang (mặc định code tự là INDEX, FOLLOW).
--    - nid = 86 (seo_canonical_url): đã chuyển sang chỉnh riêng từng trang (mặc định tự self-canonical).
DELETE FROM `base_tconfig`
WHERE `nid` IN (2, 85, 86)
   OR `ccode` IN ('seo_meta_robots', 'seo_canonical_url');

-- 2. Đổi tên hiển thị rõ ràng hơn cho 3 dòng SEO Global CẦN GIỮ LẠI (làm fallback toàn site):
UPDATE `base_tconfig` SET `cname` = 'SEO Mặc Định - Title toàn site (fallback)' WHERE `nid` = 3;
UPDATE `base_tconfig` SET `cname` = 'SEO Mặc Định - Meta Description toàn site (fallback)' WHERE `nid` = 4;
UPDATE `base_tconfig` SET `cname` = 'SEO Toàn Site - Schema Organization JSON-LD (Global)' WHERE `ccode` = 'seo_schema_json';

-- 3. Xóa dòng trùng lặp ('page', 'about') trong base_tseo_meta vì Trang Giới Thiệu đã đồng bộ dùng chung 1 bản ghi ('article', '1'):
DELETE FROM `base_tseo_meta` WHERE `centity_type` = 'page' AND `centity_key` = 'about';
