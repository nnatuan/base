-- phpMyAdmin SQL Dump
-- version 4.9.11
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 09, 2026 at 10:41 AM
-- Server version: 10.5.29-MariaDB
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `demo`
--

-- --------------------------------------------------------

--
-- Table structure for table `base_tconfig`
--

CREATE TABLE `base_tconfig` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `cname` varchar(100) DEFAULT NULL,
  `cvalue` text DEFAULT NULL,
  `cnote` varchar(25) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` datetime DEFAULT NULL,
  `ddate02` datetime DEFAULT NULL,
  `cimage` varchar(500) DEFAULT NULL,
  `nstatus` int(11) DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `base_tconfig`
--

INSERT INTO `base_tconfig` (`nid`, `ccode`, `cname`, `cvalue`, `cnote`, `niduser01`, `niduser02`, `ddate01`, `ddate02`, `cimage`, `nstatus`) VALUES
(1, '123', 'email contact page', 'lienhe@base.vn', '', 713, 1, '2024-06-24 00:00:00', '2026-11-12 10:21:36', NULL, 1),
(2, 'fds', 'meta keyword global', 'base, keo cha ron, keo cha ron epoxy, vat tu ron gach, thi cong ron gach, cha ron chong tham, keo dan gach', '', 741, 1, '2010-01-30 00:00:00', '2026-11-12 10:21:36', NULL, 1),
(3, 'gfd', 'title global', 'BASE – Chuyên Vật Tư & Thi Công Ron Gạch Cao Cấp', '', 741, 1, '2010-01-23 00:00:00', '2026-11-12 10:21:36', NULL, 1),
(4, NULL, 'meta description global', 'BASE chuyên cung cấp keo chà ron Epoxy 2 thành phần, dụng cụ ốp lát và dịch vụ thi công ron gạch chống thấm, chống nấm mốc, bảo hành 10 năm.', '', 746, 1, '2011-05-18 00:00:00', '2026-11-12 10:21:36', NULL, 1),
(7, NULL, 'Image FB', 'logo_20261116050613.svg', '', 1, 1, '2020-11-13 00:00:00', '2026-11-16 00:00:00', 'logo_20261116050613.svg', 1),
(8, NULL, 'Image logo', 'logo.svg', '', 1, 1, '2021-07-09 00:00:00', '2026-11-16 00:00:00', 'logo.svg', 1),
(9, NULL, 'Link FB', 'https://www.facebook.com/base.rongach', '', 1, 1, '2021-08-24 00:00:00', '2026-11-12 10:21:36', '', 1),
(11, NULL, 'Link GG', 'https://maps.google.com/?q=TP.HCM', '', 1, 1, '2021-08-24 00:00:00', '2026-11-12 10:21:36', '', 1),
(12, NULL, 'Hotline', '0909 688 810', '', 1, 1, '2021-09-13 00:00:00', '2026-11-12 10:21:36', '', 1),
(14, NULL, 'Link Shopee', '#', '', 1, 1, '2021-09-14 00:00:00', '2026-11-12 17:20:00', '', 1),
(15, NULL, 'Link Tiktok', '#', '', 1, 1, '2022-10-27 00:00:00', '2026-11-12 17:20:00', '', 1),
(16, NULL, 'Link Lazada', '#', '', 1, 1, '2023-04-24 00:00:00', '2026-11-12 17:20:00', '', 1),
(17, NULL, 'Link chat Zalo', 'https://zalo.me/0909688810', '', 1, 1, '2023-04-25 00:00:00', '2026-11-12 10:21:36', '', 1),
(19, NULL, 'Chat Messenger', '#', '', 1, 1, '2024-06-24 00:00:00', '2026-11-12 17:20:00', '3336_20260125072526.php', 1),
(20, NULL, 'Địa chỉ trụ sở', 'TP. Hồ Chí Minh', '', 1, 1, '2024-06-27 00:00:00', '2026-11-12 10:21:36', '', 1),
(21, NULL, 'Văn phòng giao dịch', 'TP. Hồ Chí Minh', '', 1, 1, '2024-07-29 00:00:00', '2026-11-12 10:21:36', '', 1),
(23, 'slogan', 'Slogan', 'CHUYÊN VẬT TƯ & THI CÔNG RON GẠCH', '', 1, 1, '2026-11-11 07:40:22', '2026-11-12 10:21:36', '', 1),
(22, NULL, 'Tổng kho', 'Kho Vật Tư BASE – TP. Hồ Chí Minh', '', 1, 1, '2026-09-25 00:00:00', '2026-11-12 10:21:36', '', 1),
(24, 'hero_rating', 'Hero Rating', '4.9/5 từ 3.500+ công trình thực tế', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(25, 'hero_headline', 'Hero Headline', 'Đường Ron Gạch <span>Sáng Bóng Bền Đẹp</span> – Chống Thấm & Nấm Mốc 100%', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(26, 'hero_bullet_1', 'Hero Bullet 1', 'Keo chà ron Epoxy 2 thành phần cao cấp, không bong tróc, không ố vàng', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(27, 'hero_bullet_2', 'Hero Bullet 2', 'Thi công trọn gói sạch gọn trong ngày, bảo hành màu ron lên đến 10 năm', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(28, 'hero_bullet_3', 'Hero Bullet 3', 'Hơn 24 bảng màu thời thượng phù hợp mọi loại gạch men, đá hoa cương', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(29, 'hero_badge', 'Hero Badge', 'Chuẩn Đức', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(30, 'stat_1_num', 'Hero Stat 1 Num', '10 Năm', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(31, 'stat_1_lbl', 'Hero Stat 1 Label', 'Bảo hành màu ron', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(32, 'stat_2_num', 'Hero Stat 2 Num', '3.500+', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(33, 'stat_2_lbl', 'Hero Stat 2 Label', 'Công trình hoàn thiện', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(34, 'stat_3_num', 'Hero Stat 3 Num', '24 Giờ', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(35, 'stat_3_lbl', 'Hero Stat 3 Label', 'Khảo sát & thi công', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(36, 'hero_card_title', 'Hero Card Title', 'BASE Epoxy Pro Series', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(37, 'hero_card_desc', 'Hero Card Desc', 'Độ bám dính vượt trội • Chống thấm tuyệt đối', '', 1, 1, '2026-11-16 09:10:08', '2026-11-16 09:10:08', '', 1),
(38, 'home_hero_btn1_text', 'Hero: Nút 1 (Mua vật tư)', 'Mua Vật Tư Ngay', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(39, 'home_hero_btn2_text', 'Hero: Nút 2 (Đặt lịch)', 'Đặt Lịch Thi Công', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(40, 'home_sec_logos_title', 'Trang chủ - Logo: Tiêu đề', 'Tin dùng & đồng hành cùng:', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(41, 'home_sec_product_eyebrow', 'Trang chủ - SP: Eyebrow', 'NHÓM SẢN PHẨM CHỦ LỰC', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(42, 'home_sec_product_title', 'Trang chủ - SP: Tiêu đề', 'Sản phẩm của chúng tôi', 'homepage', 1, NULL, '2026-11-27 02:15:34', '2026-11-30 02:19:42', NULL, 1),
(43, 'home_sec_product_desc', 'Trang chủ - SP: Mô tả', 'Đầy đủ vật tư keo chà ron Epoxy cao cấp và bộ công cụ chuyên dụng giúp đường ron phẳng mịn, bền đẹp chuẩn thợ.', 'homepage', 1, NULL, '2026-11-27 02:15:34', '2026-11-30 02:26:40', NULL, 1),
(44, 'home_sec_product_tab_all', 'Trang chủ - SP: Tab tất cả', 'Tất cả sản phẩm', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(45, 'home_sec_cat_eyebrow', 'Trang chủ - DM: Eyebrow', 'DANH MỤC VẬT TƯ', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(46, 'home_sec_cat_title', 'Trang chủ - DM: Tiêu đề', 'Vật Tư & Thiết Bị Chà Ron Chuyên Nghiệp', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(47, 'home_sec_cat_desc', 'Trang chủ - DM: Mô tả', 'Trang thiết bị chuyên biệt giúp gia chủ tự thi công dễ dàng và thợ thầu thi công nhanh gọn, chuẩn kỹ thuật Đức.', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(48, 'home_sec_cat_btn', 'Trang chủ - DM: Nút xem tất cả', 'Xem toàn bộ danh mục', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(49, 'home_sec_service_eyebrow', 'Trang chủ - DV: Eyebrow', 'DỊCH VỤ THI CÔNG TRỌN GÓI', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(50, 'home_sec_service_title', 'Trang chủ - DV: Tiêu đề', 'Thi Công Ron Gạch Mới & Phục Hồi Ron Cũ Chuẩn Thợ', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(51, 'home_sec_service_desc', 'Trang chủ - DV: Mô tả', 'Quy trình chuẩn Đức – Máy móc chuyên dụng hút bụi không ồn – Bảo hành đường ron lên tới 10 năm.', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(52, 'home_sec_service_btn', 'Trang chủ - DV: Nút báo giá', 'Đăng ký nhận báo giá chi tiết', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(53, 'home_sec_service_all_btn', 'Trang chủ - DV: Nút tất cả dịch vụ', 'Xem Tất Cả Dịch Vụ', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(54, 'home_sec_review_eyebrow', 'Trang chủ - Review: Eyebrow', 'ĐÁNH GIÁ TỪ KHÁCH HÀNG', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(55, 'home_sec_review_title', 'Trang chủ - Review: Tiêu đề', 'Hơn 3.500+ Khách Hàng & Nhà Thầu Tin Dùng BASE', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(56, 'home_sec_review_desc', 'Trang chủ - Review: Mô tả', 'Cảm nhận chân thực từ gia chủ tự chà ron tại nhà đến đội thợ thi công hoàn thiện biệt thự, căn hộ cao cấp.', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(57, 'home_sec_review_btn', 'Trang chủ - Review: Nút xem thêm', 'Xem thêm đánh giá trên Facebook', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(58, 'home_sec_why_eyebrow', 'Trang chủ - Why: Eyebrow', 'VÌ SAO CHỌN BASE', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(59, 'home_sec_why_title', 'Trang chủ - Why: Tiêu đề', 'Giải Pháp Ron Gạch Toàn Diện Từ Vật Tư Đến Thi Công', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(60, 'home_sec_why_box_eyebrow', 'Trang chủ - Why: Eyebrow box so sánh', 'So sánh thực tế', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(61, 'home_sec_why_box_title', 'Trang chủ - Why: Tiêu đề tư vấn', 'Khác Biệt Rõ Rệt Sau 6 Tháng Sử Dụng', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(62, 'home_sec_why_btn', 'Trang chủ - Why: Nút hotline', 'Gọi Hotline Ngay', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(63, 'home_compare_before_tag', 'So sánh: Nhãn cột trái (Trước)', 'Ron xi măng thường', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(64, 'home_compare_before_items', 'So sánh: Ý cột trái (mỗi dòng 1 ý)', 'Dễ thấm nước, ố đen nhanh\nNứt nẻ, bong tróc khi lau chùi\nSinh nấm mốc gây mùi hôi', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(65, 'home_compare_after_tag', 'So sánh: Nhãn cột phải (Sau)', 'Keo Epoxy BASE', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(66, 'home_compare_after_items', 'So sánh: Ý cột phải (mỗi dòng 1 ý)', 'Chống thấm & bám bẩn 100%\nBóng mịn như men, siêu cứng\nKháng khuẩn, bảo hành 10 năm', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(67, 'home_sec_ugc_eyebrow', 'Trang chủ - UGC: Eyebrow', 'HÌNH ẢNH & VIDEO THỰC TẾ', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(68, 'home_sec_ugc_title', 'Trang chủ - UGC: Tiêu đề', 'Cận Cảnh Công Trình Đã Hoàn Thiện Bằng Keo Ron BASE', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(69, 'home_sec_ugc_desc', 'Trang chủ - UGC: Mô tả', 'Đường ron phẳng mịn, bo cong thẩm mỹ, kháng nước tuyệt đối tại các dự án thực tế trên cả nước.', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(70, 'home_show_ugc', 'Trang chủ - UGC: Bật/Tắt (1=Hiện, 0=Ẩn)', '1', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(71, 'home_sec_about_eyebrow', 'Trang chủ - About: Eyebrow', 'VỀ CHÚNG TÔI', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(72, 'home_sec_about_title', 'Trang chủ - About: Tiêu đề', 'BASE – Tiên Phong Giải Pháp Keo Ron Men Sứ & Dụng Cụ Ốp Lát', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(73, 'home_sec_about_desc1', 'Trang chủ - About: Đoạn 1', 'BASE tự hào là đơn vị chuyên sâu về vật tư chà ron men sứ Epoxy và dụng cụ thi công ron gạch chất lượng cao tại Việt Nam.', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(74, 'home_sec_about_desc2', 'Trang chủ - About: Đoạn 2', 'Với công nghệ sản xuất tiêu chuẩn Châu Âu và đội ngũ kỹ thuật giàu kinh nghiệm, chúng tôi mang tới những giải pháp ron gạch hoàn mỹ, chống thấm mốc vĩnh viễn cho mọi công trình.', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(75, 'home_sec_about_btn', 'Trang chủ - About: Nút xem thêm', 'Tìm hiểu thêm về BASE', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(76, 'home_sec_faq_eyebrow', 'Trang chủ - FAQ: Eyebrow', 'CÂU HỎI THƯỜNG GẶP', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(77, 'home_sec_faq_title', 'Trang chủ - FAQ: Tiêu đề', 'Giải Đáp Thắc Mắc Về Keo Ron Epoxy & Thi Công', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(78, 'home_sec_faq_desc', 'Trang chủ - FAQ: Mô tả', 'Những câu hỏi khách hàng thường quan tâm nhất khi lựa chọn vật tư và dịch vụ thi công ron gạch tại BASE.', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(79, 'home_sec_faq_btn', 'Trang chủ - FAQ: Nút xem thêm', 'Xem tất cả câu hỏi', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(80, 'home_sec_cta_badge', 'Trang chủ - CTA: Huy hiệu', 'TƯ VẤN & BÁO GIÁ MIỄN PHÍ TRONG 15 PHÚT', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(81, 'home_sec_cta_title', 'Trang chủ - CTA: Tiêu đề', 'Sẵn Sàng Nâng Tầm Đẳng Cấp Cho Đường Ron Gạch Nhà Bạn?', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(82, 'home_sec_cta_desc', 'Trang chủ - CTA: Mô tả', 'Liên hệ ngay với chuyên gia kỹ thuật BASE để được tư vấn màu ron phù hợp, tính toán định mức vật tư và nhận báo giá ưu đãi tốt nhất hôm nay.', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(83, 'home_sec_cta_btn', 'Trang chủ - CTA: Nút liên hệ', 'Gọi Ngay', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(84, 'home_cta_services', 'Trang chủ - CTA: Danh sách dịch vụ form (mỗi dòng 1 mục, để trống tự lấy từ tin tức dịch vụ)', 'Thi công trọn gói nhà ở dân dụng\nChống thấm ron phòng tắm & toilet\nCạo ron cũ & phục hồi ron mới\nTư vấn & đặt mua vật tư keo ron', 'homepage', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(85, 'seo_meta_robots', 'SEO - Robots Tag', 'INDEX, FOLLOW', 'seo', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(86, 'seo_canonical_url', 'SEO - Canonical URL (để trống tự lấy)', '', 'seo', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(87, 'seo_schema_json', 'SEO - Schema JSON-LD cấu trúc website', '{\n  \"@context\": \"https://schema.org\",\n  \"@type\": \"Organization\",\n  \"name\": \"BASE - Vật Tư & Thi Công Ron Gạch Cao Cấp\",\n  \"url\": \"https://base.vn/\",\n  \"logo\": \"https://base.vn/images/logo.svg\",\n  \"description\": \"Chuyên cung cấp keo chà ron Epoxy 2 thành phần, dụng cụ chuyên dụng và dịch vụ thi công ron gạch trọn gói chuẩn Đức.\",\n  \"telephone\": \"0909688810\"\n}', 'seo', 1, NULL, '2026-11-27 02:15:34', NULL, NULL, 1),
(88, 'about_cta_title', 'Trang Giới Thiệu - Tiêu đề CTA', 'Đồng Hành Cùng BASE Kiến Tạo Không Gian Sang Trọng', 'about', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(89, 'about_cta_desc', 'Trang Giới Thiệu - Mô tả CTA', 'Liên hệ ngay hôm nay để nhận tư vấn bảng màu keo ron Epoxy cao cấp và đặt lịch khảo sát công trình hoàn toàn miễn phí!', 'about', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(90, 'about_cta_btn', 'Trang Giới Thiệu - Chữ nút xem SP', 'Xem Vật Tư Keo Ron', 'about', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(91, 'contact_header_badge', 'Trang Liên Hệ - Tag / Eyebrow', 'Liên Hệ & Tư Vấn Khảo Sát', 'contact', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(92, 'contact_header_title', 'Trang Liên Hệ - Tiêu đề chính', 'Liên Hệ Với BASE - Chuyên Vật Tư & Thi Công Ron Gạch', 'contact', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(93, 'contact_header_desc', 'Trang Liên Hệ - Mô tả đầu trang', 'Đội ngũ chuyên gia kỹ thuật BASE luôn sẵn sàng giải đáp mọi thắc mắc, tư vấn bảng màu keo ron phù hợp và khảo sát mặt bằng tận nơi hoàn toàn miễn phí.', 'contact', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(94, 'contact_form_title', 'Trang Liên Hệ - Tiêu đề Form', 'Gửi Yêu Cầu Tư Vấn & Khảo Sát', 'contact', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(95, 'contact_form_subtitle', 'Trang Liên Hệ - Mô tả Form', 'Điền thông tin bên dưới, chuyên viên của BASE sẽ liên hệ tư vấn trực tiếp cho Quý khách.', 'contact', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(96, 'contact_benefit_title', 'Trang Liên Hệ - Tiêu đề khối cam kết', 'Cam Kết Từ Thương Hiệu BASE', 'contact', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(97, 'news_sidebar_cta_title', 'Trang Tin Tức - Tiêu đề Box Sidebar', 'Tư Vấn & Khảo Sát Miễn Phí', 'news', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(98, 'news_sidebar_cta_desc', 'Trang Tin Tức - Mô tả Box Sidebar', 'Quý khách có nhu cầu tư vấn phương án thi công chà ron hoặc báo giá vật tư xin vui lòng liên hệ ngay với chúng tôi.', 'news', 1, NULL, '2026-11-27 02:57:49', NULL, NULL, 1),
(99, 'contact_hours_title', 'Trang Liên Hệ - Tiêu đề Giờ làm việc', 'Giờ Làm Việc & Tiếp Nhận', 'contact', 1, NULL, '2026-11-27 03:01:21', NULL, NULL, 1),
(100, 'contact_hours_time', 'Trang Liên Hệ - Khung giờ làm việc', '08:00 - 21:00', 'contact', 1, NULL, '2026-11-27 03:01:21', NULL, NULL, 1),
(101, 'contact_hours_note', 'Trang Liên Hệ - Ghi chú ngày làm việc', '(Tất cả các ngày trong tuần, kể cả Thứ 7 và Chủ Nhật)', 'contact', 1, NULL, '2026-11-27 03:01:21', NULL, NULL, 1),
(102, 'contact_hours_hotline_note', 'Trang Liên Hệ - Ghi chú Hotline khẩn cấp', 'Hotline tư vấn khẩn cấp:', 'contact', 1, NULL, '2026-11-27 03:01:21', NULL, NULL, 1),
(103, 'contact_info_box_1_title', 'Trang Liên Hệ - Thẻ 1: Tiêu đề Trụ sở', 'Kho Vật Tư & Trụ Sở', 'contact', 1, NULL, '2026-11-27 03:01:21', NULL, NULL, 1),
(104, 'contact_info_box_2_title', 'Trang Liên Hệ - Thẻ 2: Tiêu đề Hotline', 'Hotline & Đặt Lịch', 'contact', 1, NULL, '2026-11-27 03:01:21', NULL, NULL, 1),
(105, 'contact_info_box_2_sub', 'Trang Liên Hệ - Thẻ 2: Ghi chú Hotline', 'Tư vấn kỹ thuật 24/7', 'contact', 1, NULL, '2026-11-27 03:01:21', NULL, NULL, 1),
(106, 'contact_info_box_3_title', 'Trang Liên Hệ - Thẻ 3: Tiêu đề Email', 'Email Tiếp Nhận', 'contact', 1, NULL, '2026-11-27 03:01:21', NULL, NULL, 1),
(107, 'contact_info_box_3_sub', 'Trang Liên Hệ - Thẻ 3: Ghi chú Email', 'Phản hồi trong 30 phút', 'contact', 1, NULL, '2026-11-27 03:01:21', NULL, NULL, 1),
(108, 'svc_list_hero_title', 'Trang Dịch Vụ - Tiêu đề Hero', 'Dịch vụ thi công chà ron <span>trọn gói</span>', 'service', 1, NULL, '2026-12-07 12:15:00', NULL, NULL, 1),
(109, 'svc_list_hero_desc', 'Trang Dịch Vụ - Mô tả Hero', '6 dịch vụ cho nhà mới, cải tạo ron cũ, khu vực ẩm ướt, ngoài trời, hồ bơi và dự án thương mại. Khảo sát tận nơi, báo giá rõ ràng theo m², nghiệm thu bằng thử nước.', 'service', 1, NULL, '2026-12-07 12:15:00', NULL, NULL, 1),
(110, 'prod_list_hero_title', 'Trang SP - Tiêu đề Hero', 'Tất Cả Sản Phẩm', 'product', 1, NULL, '2026-12-07 13:45:00', NULL, NULL, 1),
(111, 'prod_list_hero_desc', 'Trang SP - Mô tả Hero', 'keo chà ron epoxy chính hãng, keo dán, súng bắn keo, dụng cụ và máy cắt ron.', 'product', 1, NULL, '2026-12-07 13:45:00', NULL, NULL, 1),
(112, 'prod_list_seo_title', 'Trang SP - Tiêu đề khối giới thiệu SEO', 'Keo chà ron epoxy 2 thành phần & dụng cụ thi công ron chính hãng', 'product', 1, NULL, '2026-12-07 13:45:00', NULL, NULL, 1),
(113, 'prod_list_seo_content', 'Trang SP - Nội dung khối giới thiệu SEO (HTML)', '<p>BASE phân phối chính hãng các dòng <strong>keo chà ron Epoxy 2 thành phần</strong> (KGT, Grano, Cetex, Demex, Joinbond) cùng đầy đủ súng bắn keo trợ lực, bi cầu miết ron, sáp bôi gạch và máy cắt ron chuyên dụng. Mọi sản phẩm đều có đầy đủ chứng từ CO/CQ và hỗ trợ kỹ thuật 24/7.</p><h3>Cách chọn keo chà ron phù hợp</h3><p>Với khu vực <strong>trong nhà</strong> (phòng khách, nhà tắm, bếp), ưu tiên keo Epoxy bóng mịn hoặc nhám mờ tiệp màu gạch. Với <strong>ngoài trời, sân thượng, hồ bơi</strong>, hãy chọn dòng keo kháng tia UV, chịu giãn nở nhiệt và hóa chất clo.</p>', 'product', 1, NULL, '2026-12-07 13:45:00', NULL, NULL, 1),
(114, 'prod_list_guide_news_ids', 'Trang SP - ID bài viết hướng dẫn (vd: 119,120,121; để trống = auto theo tag)', '', 'product', 1, NULL, '2026-12-07 13:45:00', NULL, NULL, 1),
(115, 'prod_list_cta_eyebrow', 'Trang SP - Eyebrow banner CTA thi công', 'DỊCH VỤ THI CÔNG TRỌN GÓI', 'product', 1, NULL, '2026-12-07 13:45:00', NULL, NULL, 1),
(116, 'prod_list_cta_title', 'Trang SP - Tiêu đề banner CTA thi công', 'Không muốn tự làm? Để đội thợ BASE thi công giúp bạn', 'product', 1, NULL, '2026-12-07 13:45:00', NULL, NULL, 1),
(117, 'prod_list_cta_desc', 'Trang SP - Mô tả banner CTA thi công', 'Khảo sát tận nơi, báo giá rõ ràng theo m², nghiệm thu bằng thử nước.', 'product', 1, NULL, '2026-12-07 13:45:00', NULL, NULL, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `base_tconfig`
--
ALTER TABLE `base_tconfig`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `base_tconfig`
--
ALTER TABLE `base_tconfig`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
