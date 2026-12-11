-- ============================================================================
-- Migration: Hệ thống quản lý SEO Meta Tags & Schema JSON-LD riêng từng trang
-- Ngày: 2026-12-09
-- Mô tả: Tạo bảng base_tseo_meta lưu <title>, meta description, meta robots,
--        canonical URL và Schema JSON-LD riêng cho từng trang trên toàn site
--        (trang cố định, sản phẩm, thương hiệu, danh mục, khu vực, tin tức, dịch vụ, giới thiệu).
-- ============================================================================

CREATE TABLE IF NOT EXISTS `base_tseo_meta` (
  `nid` INT(11) NOT NULL AUTO_INCREMENT,
  `centity_type` VARCHAR(40) NOT NULL COMMENT 'page | product | brand_product | cat_product | area_product | news | article',
  `centity_key` VARCHAR(150) NOT NULL COMMENT 'nid ban ghi hoac key trang co dinh (home, products, services, news_list, about, contact)',
  `cseo_title` VARCHAR(500) DEFAULT '' COMMENT 'The <title> rieng cua trang',
  `cseo_desc` TEXT COMMENT 'The meta description rieng cua trang',
  `cseo_robots` VARCHAR(100) DEFAULT '' COMMENT 'INDEX, FOLLOW | NOINDEX, FOLLOW | NOINDEX, NOFOLLOW | INDEX, NOFOLLOW',
  `cseo_canonical` VARCHAR(500) DEFAULT '' COMMENT 'Canonical URL tuy chinh (de trong = self-canonical)',
  `cseo_schema` LONGTEXT COMMENT 'Schema JSON-LD rieng cho trang',
  `ddate02` DATETIME DEFAULT NULL,
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uk_entity` (`centity_type`, `centity_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Khởi tạo sẵn 6 bản ghi cho các trang cố định & listing tổng (để trống = dùng mặc định)
INSERT IGNORE INTO `base_tseo_meta` (`centity_type`, `centity_key`, `cseo_title`, `cseo_desc`, `cseo_robots`, `cseo_canonical`, `cseo_schema`, `ddate02`) VALUES
('page', 'home',      '', '', '', '', '', NOW()),
('page', 'products',  '', '', '', '', '', NOW()),
('page', 'services',  '', '', '', '', '', NOW()),
('page', 'news_list', '', '', '', '', '', NOW()),
('page', 'about',     '', '', '', '', '', NOW()),
('page', 'contact',   '', '', '', '', '', NOW());
