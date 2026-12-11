-- ========================================================
-- Thêm các mục Cam Kết & Chính Sách BASC vào base_tmodule
-- Dùng cho trang chi tiết sản phẩm (product_detail)
-- ========================================================

INSERT INTO `base_tmodule` (`ccode`, `cmodule`, `ctag`, `cnote`, `cindex`, `nstatus`, `niduser01`, `ddate01`) VALUES
('product_trust', '100% Chính hãng', 'fa-solid fa-shield-halved', 'Đầy đủ CO/CQ và kiểm định chất lượng', '1', 1, 1, CURDATE()),
('product_trust', 'Giao hàng toàn quốc', 'fa-solid fa-truck-fast', 'Đóng gói cẩn thận, nhận hàng kiểm tra', '2', 1, 1, CURDATE()),
('product_trust', 'Tư vấn kỹ thuật 24/7', 'fa-solid fa-screwdriver-wrench', 'Hỗ trợ định mức & phương pháp thi công', '3', 1, 1, CURDATE()),
('product_trust', 'Đổi trả linh hoạt', 'fa-solid fa-rotate-left', 'Cam kết 1 đổi 1 nếu lỗi từ nhà sản xuất', '4', 1, 1, CURDATE());
