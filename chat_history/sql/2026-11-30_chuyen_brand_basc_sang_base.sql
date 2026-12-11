-- ==============================================================================
-- File: chat_history/sql/2026-11-30_chuyen_brand_basc_sang_base.sql
-- Mục đích: Chuyển đổi toàn bộ tên thương hiệu từ BASC sang BASE trong Database
-- Ngày tạo: 30/11/2026
-- ==============================================================================

-- 1. BẢNG CẤU HÌNH HỆ THỐNG & GIAO DIỆN (base_tconfig)
UPDATE `base_tconfig` 
SET `cvalue` = REPLACE(`cvalue`, 'BASC', 'BASE') 
WHERE `cvalue` LIKE '%BASC%';

UPDATE `base_tconfig` 
SET `cname` = REPLACE(`cname`, 'BASC', 'BASE') 
WHERE `cname` LIKE '%BASC%';

UPDATE `base_tconfig` 
SET `cnote` = REPLACE(`cnote`, 'BASC', 'BASE') 
WHERE `cnote` LIKE '%BASC%';

UPDATE `base_tconfig` 
SET `cvalue` = REPLACE(`cvalue`, 'basc.vn', 'base.vn') 
WHERE `cvalue` LIKE '%basc.vn%';

UPDATE `base_tconfig` 
SET `cvalue` = REPLACE(`cvalue`, 'basc.rongach', 'base.rongach') 
WHERE `cvalue` LIKE '%basc.rongach%';

UPDATE `base_tconfig` 
SET `cvalue` = REPLACE(`cvalue`, 'basc,', 'base,') 
WHERE `cvalue` LIKE '%basc,%';

-- 2. BẢNG BÀI VIẾT TĨNH / GIỚI THIỆU (base_tarticle)
UPDATE `base_tarticle` 
SET `ctitle` = REPLACE(`ctitle`, 'BASC', 'BASE') 
WHERE `ctitle` LIKE '%BASC%';

UPDATE `base_tarticle` 
SET `cshort_content` = REPLACE(`cshort_content`, 'BASC', 'BASE') 
WHERE `cshort_content` LIKE '%BASC%';

UPDATE `base_tarticle` 
SET `ccontent` = REPLACE(`ccontent`, 'BASC', 'BASE') 
WHERE `ccontent` LIKE '%BASC%';

UPDATE `base_tarticle` 
SET `ctag` = REPLACE(`ctag`, 'BASC', 'BASE') 
WHERE `ctag` LIKE '%BASC%';

UPDATE `base_tarticle` 
SET `ctag` = REPLACE(`ctag`, 'basc', 'base') 
WHERE `ctag` LIKE '%basc%';

UPDATE `base_tarticle` 
SET `cnote` = REPLACE(`cnote`, 'BASC', 'BASE') 
WHERE `cnote` LIKE '%BASC%';

-- 3. BẢNG BANNER SLIDER (base_tbanner_images)
UPDATE `base_tbanner_images` 
SET `ccode` = REPLACE(`ccode`, 'BASC', 'BASE') 
WHERE `ccode` LIKE '%BASC%';

UPDATE `base_tbanner_images` 
SET `cbanner_images` = REPLACE(`cbanner_images`, 'BASC', 'BASE') 
WHERE `cbanner_images` LIKE '%BASC%';

UPDATE `base_tbanner_images` 
SET `cnote` = REPLACE(`cnote`, 'BASC', 'BASE') 
WHERE `cnote` LIKE '%BASC%';

UPDATE `base_tbanner_images` 
SET `ctag` = REPLACE(`ctag`, 'BASC', 'BASE') 
WHERE `ctag` LIKE '%BASC%';

-- 4. BẢNG SẢN PHẨM & DỤNG CỤ (base_tproducts)
UPDATE `base_tproducts` 
SET `cproducts` = REPLACE(`cproducts`, 'BASC', 'BASE') 
WHERE `cproducts` LIKE '%BASC%';

UPDATE `base_tproducts` 
SET `cdescription` = REPLACE(`cdescription`, 'BASC', 'BASE') 
WHERE `cdescription` LIKE '%BASC%';

UPDATE `base_tproducts` 
SET `cdetail` = REPLACE(`cdetail`, 'BASC', 'BASE') 
WHERE `cdetail` LIKE '%BASC%';

UPDATE `base_tproducts` 
SET `cgioi_thieu` = REPLACE(`cgioi_thieu`, 'BASC', 'BASE') 
WHERE `cgioi_thieu` LIKE '%BASC%';

UPDATE `base_tproducts` 
SET `ctag` = REPLACE(`ctag`, 'BASC', 'BASE') 
WHERE `ctag` LIKE '%BASC%';

UPDATE `base_tproducts` 
SET `cnote` = REPLACE(`cnote`, 'BASC', 'BASE') 
WHERE `cnote` LIKE '%BASC%';

UPDATE `base_tproducts` 
SET `ccode` = REPLACE(`ccode`, 'basc', 'base') 
WHERE `ccode` LIKE '%basc%';

-- 5. BẢNG TIN TỨC & DỊCH VỤ THI CÔNG (base_tnews)
UPDATE `base_tnews` 
SET `ctitle` = REPLACE(`ctitle`, 'BASC', 'BASE') 
WHERE `ctitle` LIKE '%BASC%';

UPDATE `base_tnews` 
SET `cauthor` = REPLACE(`cauthor`, 'BASC', 'BASE') 
WHERE `cauthor` LIKE '%BASC%';

UPDATE `base_tnews` 
SET `cshort_content` = REPLACE(`cshort_content`, 'BASC', 'BASE') 
WHERE `cshort_content` LIKE '%BASC%';

UPDATE `base_tnews` 
SET `ccontent` = REPLACE(`ccontent`, 'BASC', 'BASE') 
WHERE `ccontent` LIKE '%BASC%';

UPDATE `base_tnews` 
SET `ctag` = REPLACE(`ctag`, 'BASC', 'BASE') 
WHERE `ctag` LIKE '%BASC%';

UPDATE `base_tnews` 
SET `cnote` = REPLACE(`cnote`, 'BASC', 'BASE') 
WHERE `cnote` LIKE '%BASC%';

UPDATE `base_tnews` 
SET `ccode` = REPLACE(`ccode`, 'basc', 'base') 
WHERE `ccode` LIKE '%basc%';

-- 6. BẢNG KHỐI GIAO DIỆN & MODULE (base_tmodule)
UPDATE `base_tmodule` 
SET `cmodule` = REPLACE(`cmodule`, 'BASC', 'BASE') 
WHERE `cmodule` LIKE '%BASC%';

UPDATE `base_tmodule` 
SET `cnote` = REPLACE(`cnote`, 'BASC', 'BASE') 
WHERE `cnote` LIKE '%BASC%';

UPDATE `base_tmodule` 
SET `ctag` = REPLACE(`ctag`, 'BASC', 'BASE') 
WHERE `ctag` LIKE '%BASC%';

-- 7. BẢNG DANH MỤC SẢN PHẨM & TIN TỨC (base_tcat_products, base_tcat_news)
UPDATE `base_tcat_products` 
SET `ccat_products` = REPLACE(`ccat_products`, 'BASC', 'BASE') 
WHERE `ccat_products` LIKE '%BASC%';

UPDATE `base_tcat_products` 
SET `cnote` = REPLACE(`cnote`, 'BASC', 'BASE') 
WHERE `cnote` LIKE '%BASC%';

UPDATE `base_tcat_news` 
SET `ccat_news` = REPLACE(`ccat_news`, 'BASC', 'BASE') 
WHERE `ccat_news` LIKE '%BASC%';

UPDATE `base_tcat_news` 
SET `cnote` = REPLACE(`cnote`, 'BASC', 'BASE') 
WHERE `cnote` LIKE '%BASC%';

-- 8. BẢNG LIÊN KẾT SLUG (base_tlink)
UPDATE `base_tlink` 
SET `clink` = REPLACE(`clink`, 'basc', 'base') 
WHERE `clink` LIKE '%basc%';
