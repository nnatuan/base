-- =========================================================================
-- FILE SQL: NÂNG CẤP TRANG CHỦ BASE (FUNNEL & UX V2)
-- Ngày tạo: 2026-12-07
-- Nội dung:
--   1. Chèn 5 thương hiệu hãng keo vào base_tbrand_products
--   2. Chèn 5 giai đoạn "Phương án thi công" & 4 vấn đề "Vì sao chọn Epoxy" vào base_tmodule
--   3. Cập nhật / bổ sung các cấu hình giao diện mới trong base_tconfig
-- =========================================================================

-- 1. BỔ SUNG THƯƠNG HIỆU HÃNG KEO (base_tbrand_products)
DELETE FROM `base_tbrand_products` WHERE `ccode` IN ('kgt', 'grano', 'cetex', 'demex', 'joinbond');

INSERT INTO `base_tbrand_products` (`ccode`, `cbrand_products`, `ctag`, `cimage`, `cnote`, `nstatus`, `cindex`, `niduser01`, `ddate01`) VALUES
('kgt',      'KGT',      'keo cha ron kgt, keo epoxy kgt',      '', 'Keo chà ron epoxy 2 thành phần KGT chính hãng', 1, 1, 1, '2026-12-07'),
('grano',    'Grano',    'keo cha ron grano, grano resin',      '', 'Keo chà ron epoxy Grano & Grano Resin cao cấp', 1, 2, 1, '2026-12-07'),
('cetex',    'Cetex',    'keo cha ron cetex, epoxy cetex',      '', 'Keo chà ron epoxy Cetex chống thấm trong nhà & ngoài trời', 1, 3, 1, '2026-12-07'),
('demex',    'Demex',    'keo cha ron demex, demex nham',       '', 'Keo chà ron epoxy Demex bóng & nhám chính hãng', 1, 4, 1, '2026-12-07'),
('joinbond', 'Joinbond', 'keo da nang joinbond, silicone ms',   '', 'Keo dán đa năng & silicone trung tính Joinbond', 1, 5, 1, '2026-12-07');

-- 2. PHƯƠNG ÁN THI CÔNG 5 GIAI ĐOẠN & 4 PAIN POINTS EPOXY (base_tmodule)
DELETE FROM `base_tmodule` WHERE `ccode` IN ('construction_step', 'epoxy_pain');

INSERT INTO `base_tmodule` (`ccode`, `cmodule`, `ctag`, `cimage`, `cnote`, `nstatus`, `cindex`, `niduser01`, `ddate01`) VALUES
('construction_step', 'Khảo sát & chốt màu',  'Duyệt mẫu trước khi làm',     '', 'Kiểm tra nền gạch, khe ron, độ ẩm; thi công mẫu trực tiếp để bạn duyệt màu chuẩn.', 1, '1', 1, '2026-12-07'),
('construction_step', 'Chuẩn bị bề mặt',      'Tài sản được che phủ',        '', 'Làm sạch hoặc cạo ron cũ đúng độ sâu 2–3mm; che phủ màng PE bảo vệ đồ đạc.',       1, '2', 1, '2026-12-07'),
('construction_step', 'Bơm keo Epoxy',        'Keo chính hãng, còn hạn',     '', 'Kiểm tra hạn dùng, đi keo 2 thành phần liên tục, đầy khe, hạn chế bọt rỗng khí.',  1, '3', 1, '2026-12-07'),
('construction_step', 'Miết & xử lý keo dư',  'Không xước, không loang màu', '', 'Dùng bi cầu tạo hình ron cong đều; sủi sạch keo thừa đúng kỹ thuật, không xước gạch.', 1, '4', 1, '2026-12-07'),
('construction_step', 'Bảo vệ & nghiệm thu',  'Nghiệm thu cùng bạn',         '', 'Khoanh vùng khi keo đóng rắn; kiểm tra màu, độ đều, vệ sinh sạch sẽ và bàn giao.',  1, '5', 1, '2026-12-07'),

('epoxy_pain', 'Ron đen, nấm mốc',     'fa-bacteria',  '', 'Xi măng trắng hút nước, bám dầu mỡ và bụi bẩn, chà rửa bằng hóa chất vẫn đen.',          1, '1', 1, '2026-12-07'),
('epoxy_pain', 'Thấm nước xuống trần', 'fa-droplet',   '', 'Nước len qua khe ron rỗng ở nhà tắm, sân thượng gây ố vàng, bong sơn tầng dưới.',         1, '2', 1, '2026-12-07'),
('epoxy_pain', 'Ron nứt, bong tróc',   'fa-bolt',      '', 'Bột xi măng co ngót giòn theo thời gian, dễ nứt vỡ khiến khe gạch ngày càng rộng.',       1, '3', 1, '2026-12-07'),
('epoxy_pain', 'Mất thẩm mỹ sàn gạch', 'fa-eye-slash', '', 'Gạch ốp lát cao cấp nhưng đường ron loang lổ, ố vàng làm cả không gian cũ đi nhanh chóng.', 1, '4', 1, '2026-12-07');

-- 3. CẬP NHẬT CẤU HÌNH HIỂN THỊ TRANG CHỦ TRONG base_tconfig
UPDATE `base_tconfig` SET `cvalue` = 'PHÂN PHỐI CHÍNH HÃNG' WHERE `ccode` = 'home_sec_logos_title';
UPDATE `base_tconfig` SET `cvalue` = 'SẢN PHẨM NỔI BẬT' WHERE `ccode` = 'home_sec_product_eyebrow';
UPDATE `base_tconfig` SET `cvalue` = 'Keo chà ron epoxy chính hãng' WHERE `ccode` = 'home_sec_product_title';
UPDATE `base_tconfig` SET `cvalue` = 'DỊCH VỤ THI CÔNG' WHERE `ccode` = 'home_sec_service_eyebrow';
UPDATE `base_tconfig` SET `cvalue` = 'Thuê thợ BASE – chọn theo khu vực cần làm' WHERE `ccode` = 'home_sec_service_title';
UPDATE `base_tconfig` SET `cvalue` = 'CÔNG TRÌNH THỰC TẾ' WHERE `ccode` = 'home_sec_ugc_eyebrow';
UPDATE `base_tconfig` SET `cvalue` = '3.500+ công trình đã bàn giao' WHERE `ccode` = 'home_sec_ugc_title';
UPDATE `base_tconfig` SET `cvalue` = 'Video thi công thật từ kênh TikTok của BASE.' WHERE `ccode` = 'home_sec_ugc_desc';
UPDATE `base_tconfig` SET `cvalue` = '1' WHERE `ccode` = 'home_show_ugc';
UPDATE `base_tconfig` SET `cvalue` = 'VÌ SAO NÊN CHỌN KEO EPOXY' WHERE `ccode` = 'home_sec_why_eyebrow';
UPDATE `base_tconfig` SET `cvalue` = 'Ron xi măng xuống cấp sau 1–2 năm. Keo epoxy thì không.' WHERE `ccode` = 'home_sec_why_title';
UPDATE `base_tconfig` SET `cvalue` = 'Câu hỏi thường gặp' WHERE `ccode` = 'home_sec_faq_title';

-- Xóa trước các key config mới nếu chạy lại tránh trùng
DELETE FROM `base_tconfig` WHERE `ccode` IN (
    'home_sec_logos_sub',
    'home_overall_rating',
    'home_overall_rating_sub',
    'home_sec_plan_eyebrow',
    'home_sec_plan_title',
    'home_epoxy_usp_title',
    'home_epoxy_usp_desc',
    'home_sec_news_eyebrow',
    'home_sec_news_title'
);

INSERT INTO `base_tconfig` (`ccode`, `cname`, `cvalue`, `cnote`, `niduser01`, `ddate01`, `nstatus`) VALUES
('home_sec_logos_sub',       'Trang chủ - Logo: Dòng cam kết phụ',           '✓ CO, CQ đầy đủ · ✓ Giao toàn quốc · ✓ Đổi 1-1', 'homepage', 1, '2026-12-07 11:30:00', 1),
('home_overall_rating',      'Trang chủ - Review: Điểm đánh giá tổng',       '4.9',                                            'homepage', 1, '2026-12-07 11:30:00', 1),
('home_overall_rating_sub',  'Trang chủ - Review: Mô tả điểm đánh giá',      'từ 3.500+ công trình thực tế',                   'homepage', 1, '2026-12-07 11:30:00', 1),
('home_sec_plan_eyebrow',    'Trang chủ - Phương án: Eyebrow',               'PHƯƠNG ÁN THI CÔNG',                             'homepage', 1, '2026-12-07 11:30:00', 1),
('home_sec_plan_title',      'Trang chủ - Phương án: Tiêu đề',               '5 giai đoạn – minh bạch từ khảo sát đến bàn giao', 'homepage', 1, '2026-12-07 11:30:00', 1),
('home_epoxy_usp_title',     'Trang chủ - Epoxy: Tiêu đề giải pháp',         'keo chà ron epoxy 2 thành phần',                 'homepage', 1, '2026-12-07 11:30:00', 1),
('home_epoxy_usp_desc',      'Trang chủ - Epoxy: Mô tả giải pháp USP',       'Keo chà ron epoxy 2 thành phần tạo bề mặt kín nước 100%, bóng mịn như men sứ, kháng nấm mốc và dầu mỡ tuyệt đối. Chỉ cần thi công 1 lần, đường ron bền màu sáng đẹp suốt 10–15 năm.', 'homepage', 1, '2026-12-07 11:30:00', 1),
('home_sec_news_eyebrow',    'Trang chủ - Cẩm nang: Eyebrow',                'CẨM NANG RON GẠCH',                              'homepage', 1, '2026-12-07 11:30:00', 1),
('home_sec_news_title',      'Trang chủ - Cẩm nang: Tiêu đề',                'Kiến thức trước khi chà ron',                    'homepage', 1, '2026-12-07 11:30:00', 1);
