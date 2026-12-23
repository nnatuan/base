-- ============================================================================
-- Migration: Cập nhật cấu hình Text & URL cho 2 nút CTA trên 3 Hero Banner
-- Ngày: 2026-12-23
-- Ghi chú: Lưu dạng JSON trong cột ctag có sẵn của bảng base_tbanner_images
--          (không cần thêm cột mới). Khách có thể chỉnh lại trực tiếp trong
--          CMS Admin > Quản Lý Slide > Sửa.
-- ============================================================================

UPDATE `base_tbanner_images`
SET `ctag` = '{"btn1_text":"Mua Keo Ngay","btn1_link":"/san-pham","btn2_text":"Đặt Lịch Khảo Sát","btn2_link":"#final-cta"}'
WHERE `nid` = 1;

UPDATE `base_tbanner_images`
SET `ctag` = '{"btn1_text":"Xem Dịch Vụ","btn1_link":"/dich-vu","btn2_text":"Đặt Lịch Khảo Sát","btn2_link":"#final-cta"}'
WHERE `nid` = 2;

UPDATE `base_tbanner_images`
SET `ctag` = '{"btn1_text":"Mua Keo Ngay","btn1_link":"/san-pham","btn2_text":"Đặt Lịch Khảo Sát","btn2_link":"#final-cta"}'
WHERE `nid` = 3;
