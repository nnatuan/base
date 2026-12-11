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
-- Table structure for table `base_tseo_meta`
--

CREATE TABLE `base_tseo_meta` (
  `nid` int(11) NOT NULL,
  `centity_type` varchar(40) NOT NULL COMMENT 'page | product | brand_product | cat_product | area_product | news | article',
  `centity_key` varchar(150) NOT NULL COMMENT 'nid ban ghi hoac key trang co dinh (home, products, services, news_list, about, contact)',
  `cseo_title` varchar(500) DEFAULT '' COMMENT 'The <title> rieng cua trang',
  `cseo_desc` text DEFAULT NULL COMMENT 'The meta description rieng cua trang',
  `cseo_robots` varchar(100) DEFAULT '' COMMENT 'INDEX, FOLLOW | NOINDEX, FOLLOW | NOINDEX, NOFOLLOW | INDEX, NOFOLLOW',
  `cseo_canonical` varchar(500) DEFAULT '' COMMENT 'Canonical URL tuy chinh (de trong = self-canonical)',
  `cseo_schema` longtext DEFAULT NULL COMMENT 'Schema JSON-LD rieng cho trang',
  `ddate02` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `base_tseo_meta`
--

INSERT INTO `base_tseo_meta` (`nid`, `centity_type`, `centity_key`, `cseo_title`, `cseo_desc`, `cseo_robots`, `cseo_canonical`, `cseo_schema`, `ddate02`) VALUES
(1, 'page', 'home', '', '', '', '', '', '2026-12-09 09:05:05'),
(2, 'page', 'products', '', '', '', '', '', '2026-12-09 09:05:05'),
(3, 'page', 'services', '', '', '', '', '', '2026-12-09 09:05:05'),
(4, 'page', 'news_list', '', '', '', '', '', '2026-12-09 09:05:05'),
(5, 'page', 'about', '', '', '', '', '', '2026-12-09 09:05:05'),
(6, 'page', 'contact', '', '', '', '', '', '2026-12-09 09:05:05'),
(7, 'article', '1', 'Giới Thiệu BASE - Chuyên Vật Tư Keo Ron Epoxy & Thi Công Trọn Gói', 'BASE chuyên phân phối keo chà ron Epoxy 2 thành phần chính hãng và dịch vụ thi công ron gạch trọn gói tại TP.HCM, chống thấm 100%, bảo hành bền màu 10 năm.', 'INDEX, FOLLOW', '', '{\r\n  \"@context\": \"https://schema.org\",\r\n  \"@type\": \"AboutPage\",\r\n  \"name\": \"Giới Thiệu BASE - Chuyên Vật Tư & Thi Công Ron Gạch Epoxy\",\r\n  \"url\": \"https://demo.anmydesign.com/base/gioi-thieu\",\r\n  \"description\": \"Đơn vị cung cấp vật tư keo chà ron Epoxy 2 thành phần chính hãng và đội thợ thi công chà ron gạch trọn gói chuyên nghiệp.\",\r\n  \"mainEntity\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"BASE Việt Nam\",\r\n    \"telephone\": \"+84909688810\",\r\n    \"url\": \"https://demo.anmydesign.com/base/\"\r\n  }\r\n}', '2026-12-09 10:23:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `base_tseo_meta`
--
ALTER TABLE `base_tseo_meta`
  ADD PRIMARY KEY (`nid`),
  ADD UNIQUE KEY `uk_entity` (`centity_type`,`centity_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `base_tseo_meta`
--
ALTER TABLE `base_tseo_meta`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
