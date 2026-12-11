-- ========================================================
-- Cập nhật tiêu đề nhóm sản phẩm & đồng bộ danh mục tabs
-- Ngày tạo: 2026-11-30
-- ========================================================

-- 1. Cập nhật tiêu đề cấu hình tại trang chủ thành "Sản phẩm của chúng tôi"
UPDATE `base_tconfig` 
SET `cvalue` = 'Sản phẩm của chúng tôi', 
    `ddate02` = NOW() 
WHERE `ccode` = 'home_sec_product_title';

-- 2. Cập nhật mô tả phụ (section-subtitle) cho phù hợp với toàn bộ sản phẩm
UPDATE `base_tconfig` 
SET `cvalue` = 'Đầy đủ vật tư keo chà ron Epoxy cao cấp và bộ công cụ chuyên dụng giúp đường ron phẳng mịn, bền đẹp chuẩn thợ.', 
    `ddate02` = NOW() 
WHERE `ccode` = 'home_sec_product_desc';

-- 3. Đồng bộ tiêu đề trong base_tmodule (nếu sử dụng module sec_bestsellers)
UPDATE `base_tmodule` 
SET `cmodule` = 'Sản phẩm của chúng tôi', 
    `ddate02` = NOW() 
WHERE `ccode` = 'sec_bestsellers';

-- 4. (Tùy chọn) Bật cờ nspecial = 1 cho tất cả các danh mục sản phẩm đang kích hoạt
UPDATE `base_tcat_products` 
SET `nspecial` = 1 
WHERE `nstatus` = 1;
