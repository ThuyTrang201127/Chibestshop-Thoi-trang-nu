-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 26, 2026 lúc 01:43 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `chibestshop`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `chibestshop`;

DROP TABLE IF EXISTS `wishlists`;
DROP TABLE IF EXISTS `stock_movements`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `carts`;
DROP TABLE IF EXISTS `product_variants`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `colors`;
DROP TABLE IF EXISTS `sizes`;
DROP TABLE IF EXISTS `customers`;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `chibestshop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `status` enum('active','abandoned','converted') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `carts`
--

INSERT INTO `carts` (`id`, `customer_id`, `session_id`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'guest_session_abc123', 'active', '2026-10-09 02:00:00', '2026-10-09 10:12:38'),
(2, NULL, 'session_mai_xyz789', 'active', '2026-10-09 03:30:00', '2026-10-09 10:12:38'),
(3, NULL, 'om3k5ged7fnuiut50qnn4hccnr', 'active', '2026-10-09 10:16:22', '2026-10-09 10:16:22'),
(4, NULL, 'fabk6o3nojtjqu9otb852j061d', 'active', '2026-10-09 10:16:30', '2026-10-09 10:16:30'),
(5, NULL, 'hdanunpktfbrej3v9tcnp9l2fl', 'active', '2026-10-09 10:16:52', '2026-10-09 10:16:52'),
(6, NULL, 'h8anfade2d5tgll6a9ocrblu8e', 'active', '2026-10-09 10:17:49', '2026-10-09 10:17:49'),
(7, NULL, 'b9b6u13eqfmh83f3v2k51ej9ds', 'active', '2026-10-09 10:17:49', '2026-10-09 10:17:49'),
(8, NULL, '69e7ildai61apha27k53td2gsa', 'active', '2026-10-09 10:17:49', '2026-10-09 10:17:49'),
(9, NULL, '6v0mrt5lssnbeaomb4de84rt6v', 'active', '2026-10-09 10:17:49', '2026-10-09 10:17:49'),
(10, NULL, 'nftd8afc1prmhtvm3ckpelh319', 'active', '2026-10-09 10:18:01', '2026-10-09 10:18:01'),
(11, NULL, '1s5l0889ffun6q36nnmvm2fvns', 'active', '2026-10-09 10:18:01', '2026-10-09 10:18:01'),
(12, NULL, 'ug3perrb5gvnaihh3lo32p7u6c', 'active', '2026-10-09 10:18:02', '2026-10-09 10:18:02'),
(13, NULL, 's9bh5lijrih40i7s0caso0ff39', 'active', '2026-10-09 10:18:02', '2026-10-09 10:18:02'),
(14, NULL, 'bpbqvhef73kpegchgruuot7sa6', 'active', '2026-10-09 10:18:22', '2026-10-09 10:18:22'),
(15, NULL, 'pe50qhnrh4jioq6qv8gv9k0ff4', 'active', '2026-10-09 10:19:03', '2026-10-09 10:19:03'),
(16, NULL, 'ujasv5o4rv4hgn3bstehf8khnm', 'active', '2026-10-09 10:19:03', '2026-10-09 10:19:03'),
(17, NULL, 'fa74hvfrultcot6e6cr7giib4k', 'active', '2026-10-09 10:19:03', '2026-10-09 10:19:03'),
(18, NULL, 'lgqgnacfaf7ao14kr8hknl5vmj', 'active', '2026-10-09 10:53:38', '2026-10-09 10:53:38'),
(19, NULL, 'kvjqnea1nso26l9i5iigvnti9f', 'active', '2026-10-09 11:14:02', '2026-10-09 11:14:02'),
(20, NULL, 'jbqoj51hcr936gv9u426ds26q7', 'active', '2026-10-09 11:14:02', '2026-10-09 11:14:02'),
(21, NULL, '8rvbgv8mh9ddbrctb1kbm6pirk', 'active', '2026-10-09 11:15:58', '2026-10-09 11:15:58'),
(22, NULL, 'iuv16muk00s4tkcn5cgg7elm83', 'active', '2026-10-09 11:16:06', '2026-10-09 11:16:06'),
(23, NULL, 'om44kcjqfce6i1oa9t8ouvr53l', 'active', '2026-10-09 11:16:07', '2026-10-09 11:16:07'),
(24, 1, 'om44kcjqfce6i1oa9t8ouvr53l', 'active', '2026-10-09 11:16:07', '2026-10-09 11:16:07'),
(25, NULL, 'g9vm2s3a2ipkogpt9qbb7pbtvt', 'active', '2026-10-09 11:16:16', '2026-10-09 11:16:16'),
(26, NULL, 'ld5igh3k6rtap24i1m7qlir644', 'active', '2026-10-09 11:16:16', '2026-10-09 11:16:16'),
(27, NULL, 'fsr7vkv33uev2bd8kvp2skr6a5', 'active', '2026-10-09 11:16:16', '2026-10-09 11:16:16'),
(28, 2, 'lgqgnacfaf7ao14kr8hknl5vmj', 'active', '2026-10-09 11:18:09', '2026-10-09 11:18:09'),
(29, NULL, 'lgqgnacfaf7ao14kr8hknl5vmj', 'converted', '2026-10-09 11:56:29', '2026-10-09 14:44:57'),
(30, NULL, '9jh9ues775ffd07530ihgko26a', 'active', '2026-10-09 12:34:34', '2026-10-09 12:34:34'),
(31, NULL, '2727v0hlt4q0ku8acs15qrmikq', 'active', '2026-10-09 12:34:35', '2026-10-09 12:34:35'),
(32, NULL, '6slso9sv7o9to8ji50o4p2222k', 'active', '2026-10-09 12:34:42', '2026-10-09 12:34:42'),
(33, NULL, 'kn2q0hmdv9uuhtk33m6j00ssbe', 'active', '2026-10-09 12:41:44', '2026-10-09 12:41:44'),
(34, NULL, 'em06ifevk1kbifb7beck8dj8ss', 'active', '2026-10-09 12:41:56', '2026-10-09 12:41:56'),
(35, NULL, 'i5ietjtqs322q86p3pmvmrfbfc', 'active', '2026-10-09 12:42:32', '2026-10-09 12:42:32'),
(36, NULL, 'bjgvf2jtnsvspcaca17bt6gq5v', 'active', '2026-10-09 12:42:33', '2026-10-09 12:42:33'),
(37, NULL, 'ocgbadh84881di6orl9rd5ioke', 'active', '2026-10-09 12:42:37', '2026-10-09 12:42:37'),
(38, NULL, 'rr28m94oro2et79loq9ldid7qo', 'active', '2026-10-09 12:44:46', '2026-10-09 12:44:46'),
(39, NULL, 'f2ur79tlab7penv7lftul2e9c1', 'active', '2026-10-09 14:27:18', '2026-10-09 14:27:18'),
(40, NULL, 'f2ur79tlab7penv7lftul2e9c1', 'active', '2026-10-09 14:44:57', '2026-10-09 14:44:57'),
(41, NULL, 'nsack8jcf690brt0dpib4gcds7', 'active', '2026-10-09 14:51:08', '2026-10-09 14:51:08'),
(42, 3, 'f2ur79tlab7penv7lftul2e9c1', 'converted', '2026-10-09 15:57:29', '2026-10-29 11:54:50'),
(43, 4, 'f2ur79tlab7penv7lftul2e9c1', 'converted', '2026-10-09 16:03:23', '2026-10-10 16:15:15'),
(44, 5, 'f2ur79tlab7penv7lftul2e9c1', 'active', '2026-10-09 16:04:51', '2026-10-09 16:04:51'),
(48, NULL, 'uc6qsgp5rjjclisnt5ldil6oqe', 'active', '2026-10-10 07:53:34', '2026-10-10 07:53:34'),
(49, 6, 'uc6qsgp5rjjclisnt5ldil6oqe', 'converted', '2026-10-10 08:13:16', '2026-10-29 11:49:48'),
(50, NULL, '53qn7vi10422p4eo0acgn38jol', 'active', '2026-10-10 12:10:55', '2026-10-10 12:10:55'),
(51, 4, '53qn7vi10422p4eo0acgn38jol', 'converted', '2026-10-10 16:15:15', '2026-10-10 17:00:08'),
(52, 4, '53qn7vi10422p4eo0acgn38jol', 'converted', '2026-10-10 17:00:08', '2026-11-11 06:46:20'),
(53, NULL, '5a9spqc264b3oa8vvgme4dghm2', 'active', '2026-10-11 03:52:01', '2026-10-11 03:52:01'),
(54, NULL, 'e9ql6cvs8c2o55h7q7gvf54rpd', 'active', '2026-10-11 05:05:31', '2026-10-11 05:05:31'),
(55, NULL, 'koll6a1toep88qcgp390g74s2e', 'active', '2026-10-11 06:01:57', '2026-10-11 06:01:57'),
(56, NULL, 's1rqa3jrac7k0nt94393p9emd8', 'active', '2026-10-11 06:02:01', '2026-10-11 06:02:01'),
(57, NULL, 'pm50rd5ni2l534sresikcjuqaf', 'active', '2026-10-11 06:02:06', '2026-10-11 06:02:06'),
(58, NULL, '4um2norlpbrm3oheqg47e1qckv', 'active', '2026-10-11 06:06:46', '2026-10-11 06:06:46'),
(59, NULL, '194tqg918qr233s8bhkanlmofg', 'active', '2026-10-11 06:11:33', '2026-10-11 06:11:33'),
(60, NULL, 'tvl8jeev2o9ttb18cre5n5vpvi', 'active', '2026-10-11 06:41:56', '2026-10-11 06:41:56'),
(61, NULL, '11jlerglgugnkc0trehc0ngua2', 'active', '2026-10-11 08:57:45', '2026-10-11 08:57:45'),
(62, NULL, '4kmg03ug8feej8t529h1muq548', 'active', '2026-10-11 10:04:24', '2026-10-11 10:04:24'),
(63, NULL, 'ado93ulkltvv3c8jqrdn0iuis6', 'active', '2026-10-11 16:48:04', '2026-10-11 16:48:04'),
(64, NULL, 'b888svb3n5ln29v3dgvqnu6mo9', 'active', '2026-10-11 17:30:19', '2026-10-11 17:30:19'),
(65, NULL, 'frp906c3k3j8ujs365218qth8o', 'active', '2026-10-12 03:42:56', '2026-10-12 03:42:56'),
(66, NULL, '3ae1ucemvotno72qaphe3541t4', 'active', '2026-10-12 04:06:44', '2026-10-12 04:06:44'),
(67, NULL, 'cn12b5pk16qv7173mh2cn8291d', 'active', '2026-10-12 10:51:00', '2026-10-12 10:51:00'),
(68, NULL, 'c2bdiqis0tnqtphm555eli5tr8', 'active', '2026-10-13 06:40:20', '2026-10-13 06:40:20'),
(69, NULL, '7v1bblncsvhu50l6ib6ucdmp1f', 'active', '2026-10-15 10:17:15', '2026-10-15 10:17:15'),
(70, NULL, 'dlahgqc84f018grau0mrvs7j86', 'active', '2026-10-15 11:24:02', '2026-10-15 11:24:02'),
(71, NULL, 'onvpsava2qeaasvrllti0q9qeo', 'active', '2026-10-22 11:25:32', '2026-10-22 11:25:32'),
(72, NULL, 'fs3fcjqmjo7t3g8f3cmd01ff0n', 'active', '2026-10-22 11:26:10', '2026-10-22 11:26:10'),
(73, NULL, 'jmq5g1e0vgiq2p649us7oo7q3s', 'active', '2026-10-22 11:28:49', '2026-10-22 11:28:49'),
(74, NULL, '8eq7nrtvhehhihrcfdcsj2s94a', 'active', '2026-10-22 11:28:49', '2026-10-22 11:28:49'),
(75, NULL, 'omt28vbok17si89kugs920q3t2', 'active', '2026-10-22 11:32:56', '2026-10-22 11:32:56'),
(76, NULL, '4l7p097so00vq3oi5hnrgp44ce', 'active', '2026-10-22 11:33:10', '2026-10-22 11:33:10'),
(77, NULL, '15nquldf2ajciovqkb2dl2767l', 'active', '2026-10-22 11:39:31', '2026-10-22 11:39:31'),
(78, NULL, 'p0ks9colp8tr2bq9fjhag96gl1', 'active', '2026-10-22 11:47:58', '2026-10-22 11:47:58'),
(79, NULL, 'jsmsohsefr8ebvl1p7di8agnn3', 'active', '2026-10-22 11:50:38', '2026-10-22 11:50:38'),
(80, NULL, 'ul4sjejurj3u68fkialkobvqe5', 'active', '2026-10-22 11:50:38', '2026-10-22 11:50:38'),
(81, NULL, 's7vueqs7mf3oelehgndernd614', 'active', '2026-10-22 11:50:39', '2026-10-22 11:50:39'),
(82, NULL, 'm2dem0dai9l7c0b28aucf9o7l5', 'active', '2026-10-22 11:50:39', '2026-10-22 11:50:39'),
(83, NULL, '75bkkjri3ijdgluspfuoqf2e8u', 'active', '2026-10-22 11:52:41', '2026-10-22 11:52:41'),
(84, NULL, 'fshtj35635hc0j5dor5sc6ohsb', 'active', '2026-10-22 11:52:42', '2026-10-22 11:52:42'),
(85, NULL, 'b8cdmfsofcni01qosgpno2soak', 'active', '2026-10-22 11:52:42', '2026-10-22 11:52:42'),
(86, NULL, '8fbuucc069rl4ivkd1qkiactpq', 'active', '2026-10-22 11:52:42', '2026-10-22 11:52:42'),
(87, NULL, 'mtprcoski6flp2el1kqe5hvsmr', 'active', '2026-10-22 11:52:42', '2026-10-22 11:52:42'),
(88, NULL, 'f6j9uen5hgo7dcmubi3chousq6', 'active', '2026-10-22 11:52:42', '2026-10-22 11:52:42'),
(89, NULL, 'njq58spl1fldvntnf9q3tli13c', 'active', '2026-10-22 11:52:42', '2026-10-22 11:52:42'),
(90, NULL, 'ag4oaismhkrksl8sllpqk2giup', 'active', '2026-10-22 11:52:42', '2026-10-22 11:52:42'),
(91, NULL, 'ml03kj10rn02d98ek2tf3ib4hl', 'active', '2026-10-22 11:52:42', '2026-10-22 11:52:42'),
(92, NULL, 'dguvm0j7c8dh6481bnghe6beb2', 'active', '2026-10-22 11:52:42', '2026-10-22 11:52:42'),
(93, NULL, 'vii7u6kjk1ttiightso139g8tk', 'active', '2026-10-22 11:52:50', '2026-10-22 11:52:50'),
(94, NULL, '0flubo7842472afdnrth0gmamp', 'active', '2026-10-22 11:52:50', '2026-10-22 11:52:50'),
(95, NULL, 'gtan76gflib3fth1bsvda36gou', 'active', '2026-10-22 11:52:50', '2026-10-22 11:52:50'),
(96, NULL, '4kuj24ctk7foqi8mhacfgnghch', 'active', '2026-10-22 11:53:34', '2026-10-22 11:53:34'),
(97, NULL, 'buk7nog4lutlqqrsofu6iejhi0', 'active', '2026-10-22 11:53:51', '2026-10-22 11:53:51'),
(98, NULL, 'td4ua18iu1p3f7ac3ma0s1g4jg', 'active', '2026-10-22 11:53:51', '2026-10-22 11:53:51'),
(99, NULL, 'dh02j3med7f9mh9srslcnril4b', 'active', '2026-10-22 12:00:48', '2026-10-22 12:00:48'),
(100, NULL, 'pr4v2ht1ovf3tkholomb3pqkj9', 'active', '2026-10-22 12:01:16', '2026-10-22 12:01:16'),
(101, NULL, 'fpv2buv3943h9djt59uqb7hfvn', 'active', '2026-10-22 12:01:45', '2026-10-22 12:01:45'),
(102, NULL, 'sv8q2ur5vapem32gofu1svnogk', 'active', '2026-10-22 12:01:45', '2026-10-22 12:01:45'),
(103, NULL, 'oc5bg176gf0b7s333ebnjqh8oh', 'active', '2026-10-22 12:01:45', '2026-10-22 12:01:45'),
(104, NULL, '535333avo12lqjje0j00hugjcv', 'active', '2026-10-22 12:02:46', '2026-10-22 12:02:46'),
(105, NULL, '9edn4sg56vivt0e3qt6gmmirov', 'active', '2026-10-22 12:02:46', '2026-10-22 12:02:46'),
(106, NULL, '8g74se2a2r8s4i8m0kt8u4rire', 'active', '2026-10-22 12:02:46', '2026-10-22 12:02:46'),
(107, NULL, 'e99knrmtfcl4m5e1kettsejs77', 'active', '2026-10-22 12:02:47', '2026-10-22 12:02:47'),
(108, NULL, '5e8cf7iv3gcb5sdqlh4ks43d8s', 'active', '2026-10-22 12:08:37', '2026-10-22 12:08:37'),
(109, NULL, '3lklo9p9eu899iuc1en5ltrgtf', 'active', '2026-10-22 12:08:48', '2026-10-22 12:08:48'),
(110, NULL, '5njfrrdc2rdv8v53711f921btg', 'active', '2026-10-22 12:19:27', '2026-10-22 12:19:27'),
(111, NULL, 'f1me5j3lv0fr6948pc201n1742', 'active', '2026-10-22 12:19:27', '2026-10-22 12:19:27'),
(112, NULL, 'f4rc6vtabeglv7tndunita60du', 'active', '2026-10-26 08:00:33', '2026-10-26 08:00:33'),
(113, NULL, 'ak3s7vhb8297tqfhqt2uq8iap2', 'active', '2026-10-29 09:56:18', '2026-10-29 09:56:18'),
(114, NULL, 'kb7nu62momagk00p313v53l1e8', 'active', '2026-10-29 11:02:11', '2026-10-29 11:02:11'),
(115, NULL, 'i6gdld4984fd58q1ff7ohl2k5i', 'active', '2026-10-29 11:38:25', '2026-10-29 11:38:25'),
(116, NULL, 'g4cqr48l1ta0atu90c1qa4frse', 'active', '2026-10-29 11:47:43', '2026-10-29 11:47:43'),
(117, 6, 'g4cqr48l1ta0atu90c1qa4frse', 'active', '2026-10-29 11:49:48', '2026-10-29 11:49:48'),
(118, NULL, '13459lf7vhboeguk8thu99895p', 'active', '2026-10-29 11:51:17', '2026-10-29 11:51:17'),
(119, 3, '13459lf7vhboeguk8thu99895p', 'converted', '2026-10-29 11:54:50', '2026-11-11 07:00:33'),
(120, NULL, 'ahmmio4l5pskva2rfgr0hrbcip', 'active', '2026-10-29 12:01:36', '2026-10-29 12:01:36'),
(121, NULL, '07m557ham7f7s0n3a6a9roicgc', 'active', '2026-10-29 12:02:52', '2026-10-29 12:02:52'),
(122, NULL, '5qq5vhplosjuejls4902prp6n7', 'active', '2026-10-29 12:03:32', '2026-10-29 12:03:32'),
(123, NULL, '8593ce716vn3eti1ofqgongrbb', 'active', '2026-10-29 12:13:16', '2026-10-29 12:13:16'),
(124, NULL, '4h735u1kbima5qng6kqo7jeddn', 'active', '2026-10-29 12:15:25', '2026-10-29 12:15:25'),
(125, NULL, '0fp117t0h974k2dhdfcod7pjma', 'active', '2026-10-29 12:16:59', '2026-10-29 12:16:59'),
(126, NULL, 'bs9nccfdq3emridu8ccv7f35tc', 'active', '2026-10-29 12:18:35', '2026-10-29 12:18:35'),
(127, NULL, '72vfvogvg72rlrfa9qrt18s6lv', 'active', '2026-11-05 10:25:32', '2026-11-05 10:25:32'),
(128, NULL, 'ptiarma31f46tf1lpoo8toaumb', 'active', '2026-11-05 10:25:32', '2026-11-05 10:25:32'),
(129, NULL, 'nhunur5o42thn63b7bs2vivnvc', 'active', '2026-11-05 10:27:24', '2026-11-05 10:27:24'),
(130, NULL, 'gitg1kh2qiet60qvvg49s5s4of', 'active', '2026-11-05 12:00:47', '2026-11-05 12:00:47'),
(131, NULL, '417llo629jhl2qdrg445ec5r32', 'active', '2026-11-05 12:48:31', '2026-11-05 12:48:31'),
(132, NULL, '38osbqdon56bvkeqou6a147tfo', 'active', '2026-11-10 15:45:27', '2026-11-10 15:45:27'),
(133, NULL, '8v947n2lbf8d57jeijvb2rqlh7', 'active', '2026-11-10 15:46:06', '2026-11-10 15:46:06'),
(134, NULL, 'e8lkckj3le62dehtpop0qaeo0b', 'active', '2026-11-11 06:42:25', '2026-11-11 06:42:25'),
(135, 4, 'e8lkckj3le62dehtpop0qaeo0b', 'active', '2026-11-11 06:46:20', '2026-11-11 06:46:20'),
(136, NULL, 'gcpgedhg6efap3smhbh6jbplk8', 'active', '2026-11-11 06:48:02', '2026-11-11 06:48:02'),
(137, NULL, 't4f6uihf4h2ovat1b82ai9iv3i', 'active', '2026-11-11 06:51:50', '2026-11-11 06:51:50'),
(138, NULL, '9a7ihrk5cp6p2oh6l42r53m3ks', 'active', '2026-11-11 06:52:23', '2026-11-11 06:52:23'),
(139, NULL, 'snschd1cn4g859vstm3lm05ft9', 'active', '2026-11-11 06:52:55', '2026-11-11 06:52:55'),
(140, NULL, '5djvcdr54tqlt85ci20rfn1gd9', 'active', '2026-11-11 06:53:00', '2026-11-11 06:53:00'),
(141, NULL, 'jbn5ga1mhok8d7f055s89tu029', 'active', '2026-11-11 06:59:43', '2026-11-11 06:59:43'),
(142, NULL, 'hb4oo7s3ebdgvc67444rlsuefv', 'active', '2026-11-11 07:00:12', '2026-11-11 07:00:12'),
(143, 3, 'hb4oo7s3ebdgvc67444rlsuefv', 'active', '2026-11-11 07:00:33', '2026-11-11 07:00:33'),
(144, NULL, 't0l9fvlji2lc7h4c2irfgcil0h', 'active', '2026-11-11 07:01:22', '2026-11-11 07:01:22'),
(145, NULL, 'v97j3ngo2q7816blarr63kuh1t', 'active', '2026-11-11 07:03:13', '2026-11-11 07:03:13'),
(146, NULL, 'pp1gi1ouef1iclbhesq2mpf608', 'active', '2026-11-11 07:03:28', '2026-11-11 07:03:28'),
(147, NULL, '868lueif063mbuv3fge5msso48', 'active', '2026-11-12 07:58:51', '2026-11-12 07:58:51'),
(148, NULL, 'qrrmgeklhrs1l0hpkp9llv22hr', 'active', '2026-11-12 10:51:23', '2026-11-12 10:51:23'),
(149, NULL, 'lq7uj63srltcajnc1b8o0ouikl', 'active', '2026-11-17 08:40:57', '2026-11-17 08:40:57'),
(150, NULL, 've90jrrlj5f67vsj460tnnf472', 'active', '2026-11-17 14:31:12', '2026-11-17 14:31:12');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `variant_id`, `quantity`, `unit_price`, `created_at`) VALUES
(21, 50, 20, 134, 1, 480000.00, '2026-10-10 16:13:52'),
(22, 43, 22, 139, 2, 120000.00, '2026-10-10 16:15:09'),
(23, 51, 22, 139, 4, 120000.00, '2026-10-10 16:15:45'),
(24, 53, 22, 139, 1, 120000.00, '2026-10-11 03:52:26'),
(25, 67, 25, 147, 1, 250000.00, '2026-10-12 10:51:18'),
(27, 24, 17, 113, 1, 380000.00, '2026-10-15 10:38:12'),
(29, 49, 22, 140, 1, 120000.00, '2026-10-29 11:49:36'),
(30, 42, 19, 125, 2, 420000.00, '2026-10-29 11:53:56'),
(32, 52, 1, 5, 1, 450000.00, '2026-11-11 06:44:38'),
(33, 119, 1, 5, 1, 450000.00, '2026-11-11 06:54:22'),
(34, 143, 1, 5, 1, 450000.00, '2026-11-17 08:58:41');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `parent_id`, `sort_order`, `status`, `created_at`) VALUES
(1, 'Đầm', 'dam', 'Đầm basic tối giản', NULL, NULL, 1, 1, '2026-10-09 10:12:37'),
(2, 'Áo', 'ao', 'Áo sơ mi, áo thun, áo len', NULL, NULL, 2, 1, '2026-10-09 10:12:37'),
(3, 'Quần', 'quan', 'Quần jeans, quần tây', NULL, NULL, 3, 1, '2026-10-09 10:12:37'),
(4, 'Chân váy', 'chan-vay', 'Váy chữ A, xếp ly, bút chì', NULL, NULL, 4, 1, '2026-10-09 10:12:37'),
(5, 'Phụ kiện', 'phu-kien', 'Túi xách, phụ kiện đi kèm', NULL, NULL, 5, 1, '2026-10-09 10:12:37'),
(6, 'Đầm suông', 'dam-suong', 'Đầm suông basic dễ phối', NULL, 1, 1, 1, '2026-10-11 09:33:45'),
(7, 'Đầm maxi', 'dam-maxi', 'Đầm maxi dài thanh lịch', NULL, 1, 2, 1, '2026-10-11 09:33:45'),
(8, 'Đầm liền thân', 'dam-lien-than', 'Đầm liền công sở', NULL, 1, 3, 1, '2026-10-11 09:33:45'),
(9, 'Đầm sơ mi', 'dam-so-mi', 'Đầm sơ mi basic', NULL, 1, 4, 1, '2026-10-11 09:33:45'),
(10, 'Áo thun/phông', 'ao-thun', 'Áo thun cotton basic', NULL, 2, 1, 1, '2026-10-11 09:33:45'),
(11, 'Áo sơ mi', 'ao-so-mi', 'Áo sơ mi công sở', NULL, 2, 2, 1, '2026-10-11 09:33:45'),
(12, 'Áo len', 'ao-len', 'Áo len giữ ấm', NULL, 2, 3, 1, '2026-10-11 09:33:45'),
(13, 'Áo khoác/Blazer', 'ao-khoac', 'Blazer, áo khoác', NULL, 2, 4, 1, '2026-10-11 09:33:45'),
(14, 'Áo polo', 'ao-polo', 'Áo polo cổ bẻ', NULL, 2, 5, 1, '2026-10-11 09:33:45'),
(15, 'Áo cardigan', 'ao-cardigan', 'Cardigan len', NULL, 2, 6, 1, '2026-10-11 09:33:45'),
(16, 'Quần jeans', 'quan-jeans', 'Quần jeans basic', NULL, 3, 1, 1, '2026-10-11 09:33:45'),
(17, 'Quần tây', 'quan-tay', 'Quần tây công sở', NULL, 3, 2, 1, '2026-10-11 09:33:45'),
(18, 'Quần short', 'quan-short', 'Quần short năng động', NULL, 3, 3, 1, '2026-10-11 09:33:45'),
(19, 'Chân váy chữ A', 'chan-vay-chu-a', 'Váy chữ A basic', NULL, 4, 1, 1, '2026-10-11 09:33:45'),
(20, 'Chân váy bút chì', 'chan-vay-but-chi', 'Váy bút chì công sở', NULL, 4, 2, 1, '2026-10-11 09:33:45'),
(21, 'Chân váy xếp ly', 'chan-vay-xep-ly', 'Váy xếp ly nữ tính', NULL, 4, 3, 1, '2026-10-11 09:33:45'),
(22, 'Túi xách', 'tui-xach', 'Túi tote, túi xách', NULL, 5, 1, 1, '2026-10-11 09:33:45'),
(23, 'Thắt lưng', 'that-lung', 'Thắt lưng basic', NULL, 5, 2, 1, '2026-10-11 09:33:45'),
(24, 'Mũ nón', 'mu-non', 'Mũ lưỡi trai', NULL, 5, 3, 1, '2026-10-11 09:33:45'),
(25, 'Khăn choàng', 'khan-choang', 'Khăn lụa', NULL, 5, 4, 1, '2026-10-11 09:33:45'),
(26, 'Tất/vớ', 'tat-vo', 'Tất cotton', NULL, 5, 5, 1, '2026-10-11 09:33:45'),
(27, 'Kính mát', 'kinh-mat', 'Kính mát thời trang', NULL, 5, 6, 1, '2026-10-11 09:33:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `colors`
--

CREATE TABLE `colors` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `hex_code` varchar(7) DEFAULT '#000000',
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `colors`
--

INSERT INTO `colors` (`id`, `name`, `hex_code`, `sort_order`, `status`) VALUES
(1, 'Đen', '#1a1a1a', 1, 1),
(2, 'Trắng', '#ffffff', 2, 1),
(3, 'Đỏ', '#c0392b', 3, 1),
(4, 'Xanh navy', '#2c3e50', 4, 1),
(5, 'Hồng pastel', '#f8a5c2', 5, 1),
(6, 'Be', '#f5e6ca', 6, 1),
(7, 'Xám', '#95a5a6', 7, 1),
(8, 'Nâu', '#8B4513', 8, 1),
(9, 'Kem', '#FFFDD0', 9, 1),
(10, 'Tím lavender', '#b8a9c9', 10, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'default-avatar.png',
  `role` enum('customer','warehouse_staff','admin') DEFAULT 'customer',
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `password`, `phone`, `address`, `avatar`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin ChiBest', 'admin@chibestshop.com', '$2y$10$q8HX94yEFn/XxG950c5iFO0QQoDZOFPDeYSynPyhM/Zns.SDu0yza', '0901234567', '123 Nguyễn Huệ, Q.1, TP.HCM', 'default-avatar.png', 'admin', 1, '2026-10-09 10:12:38', '2026-10-09 11:15:58'),
(2, 'Nguyễn Văn Kho', 'kho@chibestshop.com', '$2y$10$q8HX94yEFn/XxG950c5iFO0QQoDZOFPDeYSynPyhM/Zns.SDu0yza', '0909999888', '456 Đường Kho, Q.7, TP.HCM', 'default-avatar.png', 'warehouse_staff', 1, '2026-10-09 10:12:38', '2026-10-09 11:15:58'),
(3, 'Thuỳ trang Lê thị', 'lethuytrang201127@gmail.com', '$2y$10$E039IGT1J3BfL3fKlMtuS.0Ay3y4JZtfWLUkNE4iAy2.DpE/IMGQu', '0344945172', '456 Đường Kho, Q.7, TP.HCM', 'default-avatar.png', 'customer', 1, '2026-10-09 15:57:22', '2026-10-09 15:57:22'),
(4, 'Nguyễn Minh Lực', 'luc@gmail.com', '$2y$10$6v6Hq4SYtcCzvZByhF1ZSO.uMJR0CJ8rwNXcJBR8ulXQO5/6ahgLm', '0986542879', '123 Nguyễn Huệ, Q.1, TP.HCM', 'default-avatar.png', 'customer', 1, '2026-10-09 16:03:14', '2026-10-09 16:03:14'),
(5, 'Thùy Nga', 'nga@gmail.com', '$2y$10$Lx1H0duN932.9M4SwpgcIOPt78jL/JncbWhkuhdmB3yb74uqCcxGy', '0876785432', '123 Nguyễn Huệ, Q.1, TP.HCM', 'default-avatar.png', 'customer', 1, '2026-10-09 16:04:39', '2026-10-09 16:04:39'),
(6, 'hồng nhung', 'nhung@gmail.com', '$2y$10$ufyswtjdG1gdGTZnkMxoFuJxNK0TXGYo/wLBdhHX0Llu2H4OZTUW2', '0978564675', '456 Đường Kho, Q.7, TP.HCM', 'default-avatar.png', 'customer', 1, '2026-10-10 08:12:56', '2026-10-10 08:12:56');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_code` varchar(20) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `shipping_fee` decimal(10,2) DEFAULT 0.00,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `final_amount` decimal(12,2) NOT NULL,
  `status` enum('pending','confirmed','processing','shipping','delivered','cancelled') DEFAULT 'pending',
  `payment_method` enum('cod','bank_transfer','momo','zalopay') DEFAULT 'cod',
  `payment_status` enum('unpaid','paid','refunded') DEFAULT 'unpaid',
  `shipping_address` text NOT NULL,
  `shipping_phone` varchar(20) NOT NULL,
  `shipping_name` varchar(100) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `customer_id`, `total_amount`, `shipping_fee`, `discount_amount`, `final_amount`, `status`, `payment_method`, `payment_status`, `shipping_address`, `shipping_phone`, `shipping_name`, `note`, `created_at`, `updated_at`) VALUES
(10, 'CB20261010231515945', 4, 240000.00, 30000.00, 0.00, 270000.00, 'delivered', 'cod', 'unpaid', '123 Nguyễn Huệ, Q.1, TP.HCM', '0986542879', 'Nguyễn Minh Lực', '', '2026-10-10 16:15:15', '2026-10-29 09:57:34'),
(11, 'CB20261011000008467', 4, 480000.00, 30000.00, 0.00, 510000.00, 'delivered', 'cod', 'unpaid', '123 Nguyễn Huệ, Q.1, TP.HCM', '0986542879', 'Nguyễn Minh Lực', 'giao nhanh giúp em với ạ', '2026-10-10 17:00:08', '2026-10-15 10:34:36'),
(12, 'CB20261029184948790', 6, 120000.00, 30000.00, 0.00, 150000.00, 'shipping', 'cod', 'unpaid', '456 Đường Kho, Q.7, TP.HCM', '0978564675', 'hồng nhung', '', '2026-10-29 11:49:48', '2026-10-29 12:15:16'),
(13, 'CB20261029185450880', 3, 840000.00, 0.00, 0.00, 840000.00, 'confirmed', 'cod', 'unpaid', '456 Đường Kho, Q.7, TP.HCM', '0344945172', 'Thuỳ trang Lê thị', 'giao sớm', '2026-10-29 11:54:50', '2026-10-29 12:15:11'),
(14, 'CB20261111134620479', 4, 450000.00, 30000.00, 0.00, 480000.00, 'confirmed', 'cod', 'unpaid', '123 Nguyễn Huệ, Q.1, TP.HCM', '0986542879', 'Nguyễn Minh Lực', '', '2026-11-11 06:46:20', '2026-11-11 06:51:10'),
(15, 'CB20261111140033509', 3, 450000.00, 30000.00, 0.00, 480000.00, 'confirmed', 'cod', 'unpaid', '456 Đường Kho, Q.7, TP.HCM', '0344945172', 'Thuỳ trang Lê thị', '', '2026-11-11 07:00:33', '2026-11-11 07:02:48');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `size_name` varchar(20) NOT NULL,
  `color_name` varchar(50) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `variant_id`, `product_name`, `size_name`, `color_name`, `product_image`, `unit_price`, `quantity`, `subtotal`) VALUES
(13, 10, 22, 139, 'Mũ lưỡi trai trơn basic', 'Free Size', 'Trắng', 'product22.jpg', 120000.00, 2, 240000.00),
(14, 11, 22, 139, 'Mũ lưỡi trai trơn basic', 'Free Size', 'Trắng', 'product22.jpg', 120000.00, 4, 480000.00),
(15, 12, 22, 140, 'Mũ lưỡi trai trơn basic', 'Free Size', 'Kem', 'product22.jpg', 120000.00, 1, 120000.00),
(16, 13, 19, 125, 'Quần Short Jeans Viền Chỉ Nổi', 'M', 'Xanh navy', 'product19.jpg', 420000.00, 2, 840000.00),
(17, 14, 1, 5, 'Đầm Dài Ôm Sát Khí Chất Cao Cấp Váy Không Tay Ôm Sát Eo Thon Gọn Kiểu Pháp Mẫu Mới \r\n', 'M', 'Xanh navy', 'product1.jpg', 450000.00, 1, 450000.00),
(18, 15, 1, 5, 'Đầm Dài Ôm Sát Khí Chất Cao Cấp Váy Không Tay Ôm Sát Eo Thon Gọn Kiểu Pháp Mẫu Mới \r\n', 'M', 'Xanh navy', 'product1.jpg', 450000.00, 1, 450000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(280) NOT NULL,
  `description` text DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `images` text DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_new` tinyint(1) DEFAULT 0,
  `is_sale` tinyint(1) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `view_count` int(11) DEFAULT 0,
  `total_stock` int(11) DEFAULT 0,
  `total_sold` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `short_description`, `price`, `sale_price`, `category_id`, `sku`, `image`, `images`, `is_featured`, `is_new`, `is_sale`, `status`, `view_count`, `total_stock`, `total_sold`, `created_at`, `updated_at`) VALUES
(1, 'Đầm Dài Ôm Sát Khí Chất Cao Cấp Váy Không Tay Ôm Sát Eo Thon Gọn Kiểu Pháp Mẫu Mới \r\n', 'dam-suong-tron-mau-den', 'Đầm suông trơn màu đen thiết kế tối giản, dễ phối đồ. Chất liệu voan lụa cao cấp mềm mại, thoáng mát, không nhăn, không xù lông sau nhiều lần giặt. Có lớp lót cotton bên trong, mặc êm và không bị lộ. Form suông che khuyết điểm hiệu quả, phù hợp đi làm, đi chơi hoặc dự tiệc nhẹ. Sản phẩm có độ co giãn nhẹ, nếu số đo nằm giữa 2 size nên chọn size lớn hơn.', 'Đầm suông basic màu đen, chất voan lụa cao cấp, dễ phối đồ tôn dáng.', 450000.00, 350000.00, 6, 'CB-DHN001', 'product1.jpg', '[\"product1.jpg\", \"product1-2.jpg\", \"product1-3.jpg\", \"product1-4.jpg\"]', 1, 1, 1, 1, 1278, 105, 93, '2026-10-09 10:12:38', '2026-11-17 09:03:19'),
(2, 'Áo sơ mi nữ công sở dài tay vải đũi màu trắng có túi kiểu hàn tiểu thư đẹp', 'ao-so-mi-trang-co-dien', 'Áo sơ mi trắng cổ điển chất liệu đũi tơ cao cấp, mềm mại và thoáng mát. Thiết kế cổ V thanh lịch, tay dài có thể xắn lên, form regular fit dễ phối với quần tây, chân váy hoặc jeans. Vải có khả năng thấm hút mồ hôi tốt, không nhăn nhàu sau khi giặt. Phù hợp môi trường công sở, đi học hoặc các dịp trang trọng. Sản phẩm chuẩn hàng mác, bao đổi trả nếu lỗi từ nhà sản xuất.', 'Áo sơ mi trắng basic chất đũi tơ, thoáng mát, form chuẩn thanh lịch.', 380000.00, NULL, 11, 'CB-ASL002', 'product2.jpg', '[\"product2.jpg\", \"product2-2.jpg\", \"product2-3.jpg\", \"product2-4.jpg\"]', 1, 0, 0, 1, 911, 102, 65, '2026-10-09 10:12:38', '2026-10-11 09:40:25'),
(3, 'Quần jean suông ống rộng, quần suông ly xanh nhạt gấu to cạp cao tôn eo tôn dáng siêu xinh', 'quan-jeans-ong-suong-xanh', 'Quần jeans ống suông màu xanh nhạt, cạp cao tôn eo và kéo dài đôi chân. Chất liệu denim dày dặn nhưng vẫn mềm mại, co giãn nhẹ thoải mái khi vận động. Gấu quần dài chạm đất phù hợp mix với giày hoặc guốc. Thiết kế có túi trước và sau tiện lợi, đường may chắc chắn bền đẹp theo thời gian. Vải không nhăn, không bai nhão, giữ form sau nhiều lần giặt.', 'Quần jeans ống suông xanh cạp cao, chất denim mềm co giãn nhẹ.', 420000.00, 320000.00, 16, 'CB-QJR003', 'product3.jpg', '[\"product3.jpg\", \"product3-2.jpg\", \"product3-3.jpg\", \"product3-4.jpg\"]', 1, 1, 1, 1, 2111, 110, 110, '2026-10-09 10:12:38', '2026-10-11 09:40:25'),
(4, 'Váy liền dáng dài công sở thanh lịch kèm charm', 'dam-lien-than-mau-be', 'Đầm liền thân màu be thanh lịch, thiết kế tối giản phù hợp môi trường công sở. Chất liệu cotton lạnh mềm mịn, thoáng mát, co giãn nhẹ thoải mái khi mặc. Form dáng suông nhẹ không kén dáng, che khuyết điểm hiệu quả. Dễ phối với giày cao gót hoặc sandal. Nên giặt tay với nước giặt nhẹ và phơi nơi thoáng mát để giữ màu vải bền đẹp.', 'Đầm liền thân màu be thanh lịch, chất cotton lạnh mềm mịn.', 890000.00, 690000.00, 8, 'CB-DTS004', 'product4.jpg', '[\"product4.jpg\", \"product4-2.jpg\", \"product4-3.jpg\", \"product4-4.jpg\"]', 1, 0, 1, 1, 685, 87, 30, '2026-10-09 10:12:38', '2026-10-11 09:40:25'),
(5, ' Đầm Xoè Maxi Cổ V Tay Dài Có Túi 2 Bên Chất Thun Tăn Trung Mềm Mịn', 'dam-maxi-tron-tay-dai', 'Đầm maxi trơn tay dài cổ V sang chảnh, dáng dài qua gối tôn dáng. Chất liệu thun tăn trung mềm mịn, mát nhẹ và thấm hút mồ hôi tốt. Thiết kế có túi 2 bên sườn tiện lợi, phần xẻ tà nhẹ giúp di chuyển dễ dàng. Phù hợp đi tiệc, dạo phố hoặc mặc hàng ngày. Chính sách đổi trả trong vòng 3 ngày sau khi nhận hàng, sản phẩm phải còn nguyên tem nhãn.', 'Đầm maxi trơn tay dài cổ V, chất thun mềm mịn có túi 2 bên.', 520000.00, NULL, 7, 'CB-DMH005', 'product5.jpg', '[\"product5.jpg\", \"product5-2.jpg\", \"product5-3.jpg\", \"product5-4.jpg\"]', 0, 1, 0, 1, 932, 157, 71, '2026-10-09 10:12:38', '2026-10-29 11:55:06'),
(6, 'Chân váy chữ A màu đen', 'chan-vay-chu-a-mau-den', 'Chân váy chữ A màu đen basic, chất liệu kaki đứng form không nhăn. Thiết kế cạp cao tôn eo, khóa kéo sau tiện lợi. Form chữ A giúp che khuyết điểm vùng hông và đùi hiệu quả. Độ dài qua gối thanh lịch, phù hợp đi học, đi làm hoặc đi chơi. Dễ phối với áo sơ mi, áo thun hoặc áo kiểu.', 'Chân váy chữ A màu đen basic, chất kaki đứng form, che khuyết điểm.', 320000.00, NULL, 19, 'SP06-CVA', 'product6.jpg', '[\"product6.jpg\", \"product6.jpg\", \"product6.jpg\", \"product6.jpg\"]', 0, 1, 0, 1, 153, 110, 0, '2026-10-10 13:01:30', '2026-10-11 09:40:25'),
(7, 'Áo thun trơn nữ Ôm Body cổ Tròn tay ngắn ', 'ao-thun-tron-co-tron', 'Áo thun trơn cổ tròn chất liệu cotton 100% mềm mại, thấm hút mồ hôi tốt. Form regular fit vừa vặn, không quá rộng cũng không quá bó. Đường may chắc chắn, tỉ mỉ, không xù lông sau nhiều lần giặt. Có 3 màu cơ bản dễ phối đồ: trắng, đen, xám. Thích hợp mặc hàng ngày, đi học, đi chơi hoặc mặc ở nhà.', 'Áo thun cotton 100% cổ tròn, mềm mại thấm hút mồ hôi.', 180000.00, 150000.00, 10, 'SP07-ATT', 'product7.jpg', '[\"product7.jpg\", \"product7-2.jpg\", \"product7-3.jpg\", \"product7-4.jpg\"]', 1, 0, 1, 1, 210, 190, 0, '2026-10-10 13:01:30', '2026-11-11 06:42:41'),
(8, 'Túi tote vải canvas trơn', 'tui-tote-vai-canvas-tron', 'Túi tote vải canvas trơn phong cách basic tối giản. Chất liệu canvas dày dặn, bền đẹp, quai xách chắc chắn chịu được trọng lượng lớn. Ngăn chính rộng rãi, đựng vừa laptop 13 inch, sách vở và vật dụng cá nhân. Thiết kế trơn màu dễ phối với mọi trang phục. Phù hợp đi học, đi làm hoặc đi chơi cuối tuần.', 'Túi tote canvas basic, đựng vừa laptop 13 inch, quai chắc chắn.', 220000.00, NULL, 22, 'SP08-TTC', 'product8.jpg', '[\"product8.jpg\", \"product8-2.jpg\", \"product8-3.jpg\", \"product8-4.jpg\"]', 1, 1, 0, 1, 190, 107, 0, '2026-10-10 13:01:30', '2026-10-29 11:39:26'),
(9, 'Áo Thun POLO Trơn trẻ trung thanh lịch dễ phối đồ\r\n', 'ao-polo-tron-form-chuan', 'Áo polo trơn cotton 100% organic, cổ bẻ thanh lịch dễ phối đồ. Chất liệu mềm mại, thấm hút mồ hôi, không xù lông sau nhiều lần giặt. Form dáng regular fit vừa vặn, không quá rộng cũng không quá bó. Có 5 màu cơ bản: trắng, đen, navy, xám, kem. Thích hợp mặc hàng ngày, đi học, đi chơi hoặc chơi thể thao nhẹ.', 'Áo polo cotton organic cổ bẻ, form chuẩn thanh lịch.', 180000.00, NULL, 14, 'CB-ATB011', 'product9.jpg', '[\"product9.jpg\", \"product9-2.jpg\", \"product9-3.jpg\", \"product9-4.jpg\"]', 0, 0, 0, 1, 3206, 159, 450, '2026-10-09 10:12:38', '2026-10-11 09:40:25'),
(10, 'Quần Ống Rộng Nữ Lưng Cao Dài 100cm Hack Dáng', 'quan-tay-ong-dung-den', 'Quần tây ống đứng màu đen thiết kế thanh lịch, phù hợp môi trường công sở. Chất liệu vải vitex co giãn nhẹ, mềm mịn và không nhăn nhàu. Form ống đứng vừa phải tạo cảm giác chân dài thon gọn. Cạp cao có khóa kéo và khuy cài, túi sau tiện lợi. Lưng cao dài 100cm hack dáng hiệu quả.', 'Quần tây ống đứng đen lưng cao, chất vitex co giãn nhẹ không nhăn.', 520000.00, 420000.00, 17, 'CB-VLT010', 'product10.jpg', '[\"product10.jpg\", \"product10-2.jpg\", \"product10-3.jpg\", \"product10-4.jpg\"]', 1, 0, 1, 1, 1106, 110, 110, '2026-10-09 10:12:38', '2026-10-22 11:46:59'),
(11, 'Áo sơ mi kẻ sọc nhỏ', 'ao-so-mi-ke-soc-nho', 'Áo sơ mi kẻ sọc nhỏ thiết kế trẻ trung, năng động. Chất liệu tuytsi cao cấp mềm mịn, thoáng mát và đứng form. Họa tiết sọc nhỏ được dệt cao cấp, tinh tế không bị phai màu. Form regular fit vừa vặn, cổ bẻ truyền thống tay dài. Dễ phối với quần tây, jeans hoặc chân váy. Phù hợp đi học, đi làm hoặc đi chơi.', 'Áo sơ mi kẻ sọc nhỏ chất tuytsi cao cấp, mềm mịn đứng form.', 380000.00, 299000.00, 11, 'CB-DST012', 'product11.jpg', '[\"product11.jpg\", \"product11.jpg\", \"product11.jpg\", \"product11.jpg\"]', 0, 1, 1, 1, 824, 102, 85, '2026-10-09 10:12:38', '2026-10-11 09:40:25'),
(12, 'Chân váy bút chì đen', 'chan-vay-but-chi-den', 'Chân váy bút chì màu đen ôm gọn tôn đường cong thanh lịch. Thiết kế basic tối giản dễ phối nhiều kiểu áo. Xẻ sau giúp di chuyển thoải mái, tôn dáng. Cạp cao tạo hiệu ứng đôi chân thon dài. Chất liệu đứng form, ít nhăn, giữ dáng đẹp sau nhiều lần giặt. Phù hợp môi trường công sở, họp hành và sự kiện.', 'Chân váy bút chì đen ôm gọn, tôn dáng công sở thanh lịch.', 450000.00, NULL, 20, 'CB-QTD013', 'product12.jpg', '[\"product12.jpg\", \"product12.jpg\", \"product12.jpg\", \"product12.jpg\"]', 0, 0, 0, 1, 685, 110, 70, '2026-10-09 10:12:38', '2026-10-11 09:40:25'),
(13, 'Áo blazer đen form suông', 'ao-blazer-den-form-suong', 'Áo blazer đen form suông thiết kế cổ điển, dễ phối đồ. Chất liệu dạ dày giữ ấm tốt, phù hợp mặc mùa thu đông. Dáng dài thanh lịch, tay dài có túi hai bên tiện lợi. Form suông thoải mái không kén dáng, mặc layer với áo thun hoặc sơ mi đều đẹp. Phù hợp đi làm, đi chơi hoặc dự tiệc nhẹ.', 'Blazer đen form suông chất dạ dày, giữ ấm phối đồ cực chất.', 850000.00, 680000.00, 13, 'CB-AKD013', 'product13.jpg', '[\"product13.jpg\", \"product13.jpg\", \"product13.jpg\", \"product13.jpg\"]', 1, 1, 1, 1, 208, 87, 0, '2026-10-10 08:20:13', '2026-11-05 10:28:02'),
(14, 'Áo len cổ lọ màu kem', 'ao-len-co-lo-mau-kem', 'Áo len cổ lọ màu kem chất liệu len tơ mềm mại, ấm áp. Độ co giãn thoải mái, không gây bí hay ngứa khi mặc. Thiết kế cổ lọ thanh lịch, tay dài ôm nhẹ. Freesize phù hợp cho bạn nữ dưới 60kg. Có nhiều màu sắc trẻ trung để lựa chọn: đen, xanh rêu, nâu, kem. Phù hợp mặc mùa thu đông, layer với sơ mi hoặc mặc đơn đều đẹp.', 'Áo len cổ lọ màu kem, chất len tơ mềm ấm co giãn tốt.', 750000.00, NULL, 12, 'CB-DBT014', 'product14.jpg', '[\"product14.jpg\", \"product14.jpg\", \"product14.jpg\", \"product14.jpg\"]', 1, 0, 0, 1, 153, 142, 0, '2026-10-10 08:20:13', '2026-10-11 09:40:25'),
(15, 'Quần jeans ống rộng dáng suông Basic', 'quan-jeans-ong-rong-den', 'Quần jeans ống rộng màu đen dáng suông basic. Chất liệu jean cao cấp dày dặn, đứng form không bai nhão. Kiểu dáng ống suông cạp cao tôn eo, che khuyết điểm vùng đùi và bụng. Đường may chuẩn chỉnh, tỉ mỉ, chắc chắn. Có túi trước và sau tiện lợi. Phù hợp mặc hàng ngày, đi học hoặc đi chơi, dễ phối với nhiều loại áo.', 'Quần jeans ống rộng đen cạp cao, chất jean cao cấp đứng form.', 280000.00, 220000.00, 16, 'CB-QLG015', 'product15.jpg', '[\"product15.jpg\", \"product15-2.jpg\", \"product15-3.jpg\", \"product15-4.jpg\"]', 0, 1, 1, 1, 306, 110, 0, '2026-10-10 08:20:13', '2026-10-11 09:40:25'),
(16, 'Áo cardigan len trơn', 'ao-cardigan-len-tron', 'Áo cardigan len trơn thiết kế tối giản, dễ mặc layer. Chất liệu len tăm mỏng nhẹ pha cotton mềm mại, không xù lông sau nhiều lần giặt. Cổ lọ thanh lịch, tay dài, dáng suông nhẹ. Có 3 màu cơ bản: kem, xám, đen. Phù hợp mặc mùa thu đông, phối với váy hoặc quần đều đẹp. Freesize thoải mái cho nhiều dáng người.', 'Cardigan len trơn cổ lọ, chất len pha cotton mềm không xù lông.', 420000.00, NULL, 15, 'CB-ALT016', 'product16.jpg', '[\"product16.jpg\", \"product16-2.jpg\", \"product16-3.jpg\", \"product16-4.jpg\"]', 0, 1, 0, 1, 183, 120, 0, '2026-10-10 08:20:13', '2026-10-11 09:40:25'),
(17, 'Váy Xếp Ly Có Túi Dáng Váy Ngắn Trên Gối Chất Vải Tuyết Mưa Có Quần Trong Chống Lộ', 'va-y-xe-p-ly-co-tui-dang-vay-ngan-tren-goi-chat-vai-tuyet-mua-co-quan-trong-chong-lo', 'Chân váy xếp ly bản ly to màu đen, dáng ngắn trên gối trẻ trung. Chất liệu vải tuyết mưa mềm mịn, có quần trong chống lộ tiện lợi. Thiết kế có túi 2 bên sườn. Size S, M, L phù hợp nhiều dáng người. Dễ phối với áo thun, áo sơ mi hoặc áo len. Phù hợp đi học, đi chơi hoặc dạo phố cuối tuần.', 'Chân váy xếp ly đen bản ly to, chất tuyết mưa có quần trong.', 380000.00, NULL, 21, 'CB-CVL017', 'product17.jpg', NULL, 0, 0, 0, 1, 227, 102, 0, '2026-10-10 13:22:03', '2026-10-22 11:50:39'),
(18, 'Áo thun TRƠN màu form rộng unisex', 'ao-thun-form-rong-mau-xam', 'Áo thun form rộng unisex màu xám, chất liệu thun cotton 95% và 5% spandex co giãn 4 chiều. Vải mềm mịn, thoáng mát, không xù lông. Đường may chuẩn chỉnh, tỉ mỉ, chắc chắn. Form rộng thoải mái phù hợp mặc ở nhà, đi chơi hoặc vận động thể thao. Thiết kế hiện đại, trẻ trung, năng động, dễ phối với quần jeans, short hoặc váy.', 'Áo thun form rộng unisex xám, cotton 95% co giãn 4 chiều.', 350000.00, NULL, 10, 'CB-AKB018', 'product18.jpg', '[\"product18.jpg\", \"product18-2.jpg\", \"product18-3.jpg\", \"product18-4.jpg\"]', 0, 1, 0, 1, 164, 165, 0, '2026-10-10 08:20:13', '2026-10-15 11:26:50'),
(19, 'Quần Short Jeans Viền Chỉ Nổi', 'quan-short-jeans-basic', 'Quần short jeans basic viền chỉ nổi thiết kế trẻ trung, năng động. Form nhỏ vừa vặn, không rộng xoè, phù hợp bạn thích fit ôm nhẹ. Chất liệu jeans dày dặn, bền đẹp theo thời gian. Cạp vừa phải, khóa kéo và khuy cài chắc chắn. Có sẵn size S, M, L. Phù hợp mặc mùa hè, đi chơi, đi biển hoặc dạo phố.', 'Quần short jeans basic viền chỉ nổi, form nhỏ vừa vặn.', 420000.00, 350000.00, 18, 'CB-QCL019', 'product19.jpg', '[\"product19.jpg\", \"product19-2.jpg\", \"product19-3.jpg\", \"product19-4.jpg\"]', 1, 0, 1, 1, 196, 108, 2, '2026-10-10 08:20:13', '2026-11-12 08:21:55'),
(20, 'Váy sơ mi dáng dài tay phồng', 'dam-so-mi-trang-tay-dai', 'Đầm sơ mi trắng tay dài họa tiết caro classic, tay phồng thanh lịch. Chất liệu đũi xước nhật mềm mại, thoáng mát. Form dáng suông thoải mái, không kén dáng. Cổ bẻ truyền thống, có hàng khuy cài trước tiện lợi. Độ dài qua gối phù hợp nhiều chiều cao. Dễ phối với sandal, giày búp bê hoặc sneaker.', 'Đầm sơ mi trắng tay phồng caro, chất đũi xước mềm thoáng.', 480000.00, NULL, 9, 'CB-DSM020', 'product20.jpg', '[\"product20.jpg\", \"product20-2.jpg\", \"product20-3.jpg\", \"product20-4.jpg\"]', 0, 1, 0, 1, 145, 102, 0, '2026-10-10 08:20:13', '2026-10-11 10:02:58'),
(21, 'Thắt lưng nữ mỏng màu đen có khóa vàng', 'that-lung-da-tron-basic', 'Thắt lưng nữ mỏng màu đen khóa vàng thiết kế tối giản, dễ phối đồ hàng ngày. Chất liệu PU bền, nhẹ và thoải mái. Đai hẹp đa năng phù hợp với váy, quần jeans hoặc quần tây. Khóa ghim cổ điển dễ dàng thắt chặt, đáng tin cậy khi sử dụng. Phong cách giản dị, thực tế, tuyệt vời để tạo điểm nhấn cho outfit.', 'Thắt lưng nữ mỏng đen khóa vàng, chất PU bền nhẹ dễ phối.', 150000.00, NULL, 23, 'SP21-TLD', 'product21.jpg', '[\"product21.jpg\", \"product21-2.jpg\", \"product21-3.jpg\", \"product21-4.jpg\"]', 0, 1, 0, 1, 104, 55, 0, '2026-10-10 12:53:35', '2026-10-11 10:08:06'),
(22, 'Mũ lưỡi trai trơn basic', 'mu-luoi-trai-tron-basic', 'Mũ lưỡi trai trơn basic unisex dành cho cả nam và nữ. Chất vải kaki cotton organic mát mẻ, dày dặn, độ bền cao. Công nghệ may cao cấp, đường may tỉ mỉ chắc chắn. Quai đeo tùy chỉnh kích thước dễ dàng, phù hợp với mọi vòng đầu. Kiểu dáng hiện đại, trẻ trung với nhiều màu tùy chọn: đen, trắng, kem.', 'Mũ lưỡi trai cotton organic unisex, quai điều chỉnh dễ dàng.', 120000.00, 99000.00, 24, 'SP22-MLT', 'product22.jpg', '[\"product22.jpg\", \"product22-2.jpg\", \"product22-3.jpg\", \"product22-4.jpg\"]', 1, 1, 1, 1, 166, 58, 7, '2026-10-10 12:53:35', '2026-10-29 11:58:24'),
(23, 'Khăn choàng lụa trơn', 'khan-choang-lua-tron', 'Khăn choàng lụa trơn cao cấp mềm mịn, sang trọng. Chất liệu lụa mềm mại, mịn mát tạo cảm giác thoải mái khi sử dụng. Thiết kế trơn màu thanh lịch, dễ phối với nhiều phong cách thời trang. Độ rủ đẹp, nhẹ, không nhăn giúp outfit thêm tinh tế. Có thể quàng cổ, buộc tóc hoặc làm phụ kiện túi xách. Phù hợp đi làm, đi chơi hoặc dự tiệc.', 'Khăn choàng lụa trơn cao cấp, mềm mịn sang trọng dễ phối.', 180000.00, NULL, 25, 'SP23-KCL', 'product23.jpg', '[\"product23.jpg\", \"product23-2.jpg\", \"product23-3.jpg\", \"product23-4.jpg\"]', 0, 1, 0, 1, 81, 35, 0, '2026-10-10 12:53:35', '2026-10-11 09:40:25'),
(24, 'Tất cotton trơn cao cấp', 'tat-cotton-tron-cao-cap', 'Tất cotton trơn cao cấp cổ cao phong cách Hàn Quốc. Chất liệu 90% cotton, 10% spandex mềm mại, thấm hút mồ hôi, khử mùi thoáng khí. Đa dạng màu sắc: trắng, đen, xám dễ phối với giày thể thao hoặc giày tây. Độ dày vừa phải, không quá mỏng không quá dày. Không bị giãn khi giặt nhiều lần. Phù hợp chân size 37-44.', 'Tất cotton cao cổ 90% cotton, thấm hút khử mùi thoáng khí.', 50000.00, 35000.00, 26, 'SP24-TCT', 'product24.jpg', '[\"product24.jpg\", \"product24-2.jpg\", \"product24-3.jpg\", \"product24-4.jpg\"]', 0, 0, 1, 1, 206, 130, 0, '2026-10-10 12:53:35', '2026-10-11 09:40:25'),
(25, 'Kính mát cho cả nam và nữ, kính phẳng chống bức xạ ánh sáng xanh hợp thời trang', 'kinh-mat-gong-vuong-basic', 'Kính mát gọng vuông cổ điển cho cả nam và nữ. Tròng kính chống UV và chống bức xạ ánh sáng xanh, bảo vệ mắt hiệu quả. Chất liệu khung PC bền nhẹ, tổng chiều rộng 138mm. Thiết kế hợp thời trang, tôn dáng mặt. Phù hợp đi biển, đi chơi hoặc sử dụng hàng ngày khi ra nắng.', 'Kính mát gọng vuông chống UV, bảo vệ mắt hợp thời trang.', 250000.00, NULL, 27, 'SP25-KMG', 'product25.jpg', '[\"product25.jpg\", \"product25-2.jpg\", \"product25-3.jpg\", \"product25-4.jpg\"]', 1, 1, 0, 1, 126, 35, 0, '2026-10-10 12:53:35', '2026-10-12 10:51:32');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `size_id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `price_adjust` decimal(10,2) DEFAULT 0.00,
  `stock` int(11) DEFAULT 0,
  `sold` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size_id`, `color_id`, `sku`, `price_adjust`, `stock`, `sold`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 'SP01-S-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(2, 1, 3, 1, 'SP01-M-DEN', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(3, 1, 4, 1, 'SP01-L-DEN', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(4, 1, 2, 4, 'SP01-S-XANH NAVY', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:32:46'),
(5, 1, 3, 4, 'SP01-M-XANH NAVY', 0.00, 18, 2, NULL, 1, '2026-10-10 14:23:03', '2026-11-11 07:00:33'),
(6, 1, 4, 4, 'SP01-L-XANH NAVY', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:33:51'),
(7, 2, 2, 2, 'SP02-S-TRANG', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(8, 2, 3, 2, 'SP02-M-TRANG', 0.00, 22, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(9, 2, 4, 2, 'SP02-L-TRANG', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(10, 2, 2, 9, 'SP02-S-KEM', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(11, 2, 3, 9, 'SP02-M-KEM', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(12, 2, 4, 9, 'SP02-L-KEM', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(13, 3, 2, 4, 'SP03-S-NAVY', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(14, 3, 3, 4, 'SP03-M-NAVY', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(15, 3, 4, 4, 'SP03-L-NAVY', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(16, 3, 2, 1, 'SP03-S-DEN', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(17, 3, 3, 1, 'SP03-M-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(18, 3, 4, 1, 'SP03-L-DEN', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(19, 4, 2, 9, 'SP04-S-KEM', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(20, 4, 3, 9, 'SP04-M-KEM', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(21, 4, 4, 9, 'SP04-L-KEM', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(22, 4, 2, 7, 'SP04-S-XAM', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 15:15:09'),
(23, 4, 3, 7, 'SP04-M-XAM', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 15:15:24'),
(24, 4, 4, 7, 'SP04-L-XAM', 0.00, 10, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 15:15:50'),
(25, 5, 2, 1, 'SP05-S-DEN', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(26, 5, 3, 1, 'SP05-M-DEN', 0.00, 22, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(27, 5, 4, 1, 'SP05-L-DEN', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(28, 5, 2, 8, 'SP05-S-NAU', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(29, 5, 3, 8, 'SP05-M-NAU', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(30, 5, 4, 8, 'SP05-L-NAU', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(31, 6, 2, 1, 'SP06-S-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(32, 6, 3, 1, 'SP06-M-DEN', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(33, 6, 4, 1, 'SP06-L-DEN', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(34, 6, 2, 7, 'SP06-S-XAM', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(35, 6, 3, 7, 'SP06-M-XAM', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(36, 6, 4, 7, 'SP06-L-XAM', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(37, 7, 2, 2, 'SP07-S-TRANG', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(38, 7, 3, 2, 'SP07-M-TRANG', 0.00, 30, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(39, 7, 4, 2, 'SP07-L-TRANG', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(40, 7, 2, 1, 'SP07-S-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(41, 7, 3, 1, 'SP07-M-DEN', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(42, 7, 4, 1, 'SP07-L-DEN', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(43, 7, 2, 7, 'SP07-S-XAM', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(44, 7, 3, 7, 'SP07-M-XAM', 0.00, 22, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(45, 7, 4, 7, 'SP07-L-XAM', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(46, 8, 2, 9, 'SP08-S-KEM', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(47, 8, 3, 9, 'SP08-M-KEM', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(48, 8, 4, 9, 'SP08-L-KEM', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(49, 8, 2, 1, 'SP08-S-DEN', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(50, 8, 3, 1, 'SP08-M-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(51, 8, 4, 1, 'SP08-L-DEN', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(52, 9, 2, 2, 'SP09-S-TRANG', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(53, 9, 3, 2, 'SP09-M-TRANG', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(54, 9, 4, 2, 'SP09-L-TRANG', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(55, 9, 2, 1, 'SP09-S-DEN', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(56, 9, 3, 1, 'SP09-M-DEN', 0.00, 22, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(57, 9, 4, 1, 'SP09-L-DEN', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(58, 9, 2, 4, 'SP09-S-NAVY', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(59, 9, 3, 4, 'SP09-M-NAVY', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(60, 9, 4, 4, 'SP09-L-NAVY', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(61, 10, 2, 1, 'SP10-S-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(62, 10, 3, 1, 'SP10-M-DEN', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(63, 10, 4, 1, 'SP10-L-DEN', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(64, 10, 2, 7, 'SP10-S-XAM', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(65, 10, 3, 7, 'SP10-M-XAM', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(66, 10, 4, 7, 'SP10-L-XAM', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(67, 11, 2, 2, 'SP11-S-TRANG', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(68, 11, 3, 2, 'SP11-M-TRANG', 0.00, 22, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(69, 11, 4, 2, 'SP11-L-TRANG', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(70, 11, 2, 4, 'SP11-S-NAVY', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(71, 11, 3, 4, 'SP11-M-NAVY', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(72, 11, 4, 4, 'SP11-L-NAVY', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(73, 12, 2, 1, 'SP12-S-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(74, 12, 3, 1, 'SP12-M-DEN', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(75, 12, 4, 1, 'SP12-L-DEN', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(76, 12, 2, 4, 'SP12-S-NAVY', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(77, 12, 3, 4, 'SP12-M-NAVY', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(78, 12, 4, 4, 'SP12-L-NAVY', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(79, 13, 2, 1, 'SP13-S-DEN', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(80, 13, 3, 1, 'SP13-M-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(81, 13, 4, 1, 'SP13-L-DEN', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(82, 13, 2, 7, 'SP13-S-XAM', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(83, 13, 3, 7, 'SP13-M-XAM', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(84, 13, 4, 7, 'SP13-L-XAM', 0.00, 10, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(85, 14, 2, 9, 'SP14-S-KEM', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(86, 14, 3, 9, 'SP14-M-KEM', 0.00, 22, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(87, 14, 4, 9, 'SP14-L-KEM', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(88, 14, 2, 8, 'SP14-S-NAU', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(89, 14, 3, 8, 'SP14-M-NAU', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(90, 14, 4, 8, 'SP14-L-NAU', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(91, 14, 2, 1, 'SP14-S-DEN', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(92, 14, 3, 1, 'SP14-M-DEN', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(93, 14, 4, 1, 'SP14-L-DEN', 0.00, 10, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(94, 15, 2, 1, 'SP15-S-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(95, 15, 3, 1, 'SP15-M-DEN', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(96, 15, 4, 1, 'SP15-L-DEN', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(97, 15, 2, 7, 'SP15-S-XAM', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(98, 15, 3, 7, 'SP15-M-XAM', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(99, 15, 4, 7, 'SP15-L-XAM', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(100, 16, 2, 9, 'SP16-S-KEM', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(101, 16, 3, 9, 'SP16-M-KEM', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(102, 16, 4, 9, 'SP16-L-KEM', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(103, 16, 2, 7, 'SP16-S-XAM', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(104, 16, 3, 7, 'SP16-M-XAM', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(105, 16, 4, 7, 'SP16-L-XAM', 0.00, 10, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(106, 16, 2, 1, 'SP16-S-DEN', 0.00, 10, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(107, 16, 3, 1, 'SP16-M-DEN', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(108, 16, 4, 1, 'SP16-L-DEN', 0.00, 8, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(109, 17, 2, 1, 'SP17-S-DEN', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(110, 17, 3, 1, 'SP17-M-DEN', 0.00, 22, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(111, 17, 4, 1, 'SP17-L-DEN', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(112, 17, 2, 8, 'SP17-S-NAU', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(113, 17, 3, 8, 'SP17-M-NAU', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(114, 17, 4, 8, 'SP17-L-NAU', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(115, 18, 2, 7, 'SP18-S-XAM', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(116, 18, 3, 7, 'SP18-M-XAM', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(117, 18, 4, 7, 'SP18-L-XAM', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(118, 18, 2, 2, 'SP18-S-TRANG', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(119, 18, 3, 2, 'SP18-M-TRANG', 0.00, 22, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(120, 18, 4, 2, 'SP18-L-TRANG', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(121, 18, 2, 1, 'SP18-S-DEN', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(122, 18, 3, 1, 'SP18-M-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(123, 18, 4, 1, 'SP18-L-DEN', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(124, 19, 2, 4, 'SP19-S-NAVY', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(125, 19, 3, 4, 'SP19-M-NAVY', 0.00, 23, 2, NULL, 1, '2026-10-10 14:23:03', '2026-10-29 11:54:50'),
(126, 19, 4, 4, 'SP19-L-NAVY', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(127, 19, 2, 1, 'SP19-S-DEN', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(128, 19, 3, 1, 'SP19-M-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(129, 19, 4, 1, 'SP19-L-DEN', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(130, 20, 2, 2, 'SP20-S-TRANG', 0.00, 18, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(131, 20, 3, 2, 'SP20-M-TRANG', 0.00, 22, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(132, 20, 4, 2, 'SP20-L-TRANG', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 16:18:29'),
(133, 20, 2, 6, 'SP20-S-BE', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 16:12:51'),
(134, 20, 3, 6, 'SP20-M-BE', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 16:12:45'),
(135, 20, 4, 6, 'SP20-L-BE', 0.00, 12, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 16:13:07'),
(136, 21, 7, 1, 'SP21-DEN', 0.00, 30, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(137, 21, 7, 8, 'SP21-NAU', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(138, 22, 7, 1, 'SP22-DEN', 0.00, 25, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(139, 22, 7, 2, 'SP22-TRANG', 0.00, 14, 6, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 17:00:08'),
(140, 22, 7, 9, 'SP22-KEM', 0.00, 19, 1, NULL, 1, '2026-10-10 14:23:03', '2026-10-29 11:49:48'),
(141, 23, 7, 9, 'SP23-KEM', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(142, 23, 7, 4, 'SP23-NAVY', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(143, 24, 7, 2, 'SP24-TRANG', 0.00, 50, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(144, 24, 7, 1, 'SP24-DEN', 0.00, 40, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(145, 24, 7, 7, 'SP24-XAM', 0.00, 40, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(146, 25, 7, 1, 'SP25-DEN', 0.00, 20, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(147, 25, 7, 8, 'SP25-NAU', 0.00, 15, 0, NULL, 1, '2026-10-10 14:23:03', '2026-10-10 14:23:03'),
(148, 5, 2, 3, 'SP05-S-DO', 0.00, 18, 0, NULL, 1, '2026-10-10 15:27:37', '2026-10-10 15:27:37'),
(149, 5, 3, 3, 'SP05-M-DO', 0.00, 22, 0, NULL, 1, '2026-10-10 15:27:37', '2026-10-10 15:27:37'),
(150, 5, 4, 3, 'SP05-L-DO', 0.00, 15, 0, NULL, 1, '2026-10-10 15:27:37', '2026-10-10 15:27:37');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `rating` tinyint(4) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `customer_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 3, 5, 'Váy rất đẹp, vải voan mát lắm ạ. Cổ vuông tôn da, tay phồng nữ tính. Mình mua size M vừa vặn, sẽ ủng hộ shop tiếp!', '2026-10-10 08:14:27'),
(2, 1, 4, 4, 'Chất vải ok, màu hồng pastel đúng như hình. Nhưng mình hơi mập nên mặc size M hơi chật ở eo. Mọi người nên đo kỹ số đo nhé.', '2026-10-10 08:14:27'),
(3, 1, 5, 5, 'Màu xinh xỉu, đúng như hình. Shop đóng gói cẩn thận, giao hàng nhanh. 10 điểm!', '2026-10-10 08:14:27'),
(4, 1, 6, 4, 'Váy đẹp, giá hợp lý. Chỉ hơi dài với người 1m55 như mình thôi.', '2026-10-10 08:14:27'),
(5, 2, 3, 5, 'Áo sơ mi lụa mặc rất sang, chất liệu cao cấp. Đi làm hay đi họp đều ok. Sẽ mua thêm màu khác!', '2026-10-10 08:14:27'),
(6, 2, 4, 5, 'Lụa mát, không nhăn. Form regular fit dễ phối đồ. Rất hài lòng!', '2026-10-10 08:14:27'),
(7, 2, 6, 4, 'Áo đẹp nhưng hơi rộng với người nhỏ như mình. Nên chọn size S nhé.', '2026-10-10 08:14:27'),
(8, 3, 4, 5, 'Quần jeans form chuẩn, mặc tôn dáng. Chất liệu co giãn tốt, không bị dão sau nhiều lần giặt.', '2026-10-10 08:14:27'),
(9, 3, 5, 5, 'Cạp cao che bụng tốt, ống rộng vừa phải. Màu navy classic dễ phối. 5 sao!', '2026-10-10 08:14:27'),
(10, 3, 3, 4, 'Quần đẹp nhưng hơi dài, mình phải đi cắt ngắn lại. Chất liệu ok.', '2026-10-10 08:14:27'),
(11, 4, 5, 4, 'Đầm dự tiệc đẹp, sequin lấp lánh. Hơi chật ở phần eo một chút nhưng vẫn ok. Đi tiệc cưới mặc rất nổi.', '2026-10-10 08:14:27'),
(12, 4, 6, 5, 'Đầm sang lắm, sequin đính chắc không bị rụng. Mặc đi gala được khen nhiều. Đáng tiền!', '2026-10-10 08:14:27'),
(13, 4, 3, 3, 'Đầm đẹp nhưng giá hơi cao. Sequin hơi cứng, mặc lâu hơi ngứa.', '2026-10-10 08:14:27'),
(14, 5, 6, 5, 'Đầm maxi mát mẻ, họa tiết hoa văn đẹp. Đi biển mặc rất thích, lên hình xinh lắm!', '2026-10-10 08:14:27'),
(15, 5, 3, 5, 'Lụa rayon mát nhẹ, thấm hút mồ hôi tốt. Hai dây điều chỉnh được, phù hợp nhiều chiều cao.', '2026-10-10 08:14:27'),
(16, 5, 4, 4, 'Đầm đẹp, giá hợp lý. Chỉ hơi mỏng nên phải mặc thêm áo lót.', '2026-10-10 08:14:27'),
(26, 9, 3, 5, 'Áo thun cotton 100% mềm mại, thấm hút mồ hôi. Mặc hàng ngày rất thoải mái. Sẽ mua thêm màu khác!', '2026-10-10 08:14:27'),
(27, 9, 4, 4, 'Áo ok, giá rẻ. Chất cotton không xù lông sau nhiều lần giặt. Form regular fit dễ mặc.', '2026-10-10 08:14:27'),
(28, 9, 5, 5, 'Áo basic dễ phối, có 5 màu cơ bản. Mình mua 3 cái luôn!', '2026-10-10 08:14:27'),
(29, 9, 6, 4, 'Áo đẹp nhưng hơi rộng. Nên chọn size S nếu bạn nhỏ con.', '2026-10-10 08:14:27'),
(30, 10, 5, 5, 'Váy công sở thanh lịch, chất liệu lụa mát. Mặc đi làm rất hợp, tôn dáng.', '2026-10-10 08:14:27'),
(31, 10, 6, 5, 'Váy form A-line nhẹ nhàng, không quá bó. Cổ tròn tay lỡ thanh lịch. Rất hài lòng!', '2026-10-10 08:14:27'),
(32, 10, 3, 4, 'Váy đẹp nhưng hơi dài. Mình 1m60 mặc hơi chạm đất.', '2026-10-10 08:14:27'),
(33, 11, 4, 5, 'Đầm suông thoải mái, không kén dáng. Họa tiết hình học hiện đại, trẻ trung. Che khuyết điểm tốt!', '2026-10-10 08:14:27'),
(34, 11, 5, 4, 'Đầm đẹp, chất cotton pha linen mát nhẹ. Tay lỡ che bắp tay. Sẽ mua thêm!', '2026-10-10 08:14:27'),
(35, 11, 6, 5, 'Đầm suông mặc rất thoải mái, đặc biệt mùa hè. Họa tiết xinh. 5 sao!', '2026-10-10 08:14:27'),
(36, 12, 3, 5, 'Quần tây form chuẩn, mặc đi làm rất hợp. Chất liệu cao cấp, đứng form, không nhăn.', '2026-10-10 08:14:27'),
(37, 12, 4, 4, 'Quần ok, ống đứng vừa phải. Màu đen và xám dễ phối. Sẽ mua thêm!', '2026-10-10 08:14:27'),
(38, 12, 5, 5, 'Quần tây đẹp, cạp cao có khóa kéo và khuy cài. Túi sau tiện lợi. Rất hài lòng!', '2026-10-10 08:14:27'),
(39, 6, 3, 4, 'Chân váy chữ A form đẹp, chất kaki đứng form, không nhăn.', '2026-10-10 13:22:03'),
(40, 6, 4, 5, 'Váy đẹp, khóa kéo sau mượt. Túi hai bên tiện lợi.', '2026-10-10 13:22:03'),
(41, 6, 5, 4, 'Váy ok, nhưng hơi dài với mình. Nên chọn size S.', '2026-10-10 13:22:03'),
(42, 7, 3, 5, 'Áo thun cotton 100% mềm mại, thấm hút mồ hôi. Rất thoải mái!', '2026-10-10 13:22:03'),
(43, 7, 4, 4, 'Áo ok, giá rẻ. Chất cotton không xù lông sau nhiều lần giặt.', '2026-10-10 13:22:03'),
(44, 7, 5, 5, 'Áo basic dễ phối, mình mua 3 cái luôn!', '2026-10-10 13:22:03'),
(45, 8, 4, 5, 'Túi tote rộng, đựng vừa laptop 13 inch. Chất canvas dày dặn.', '2026-10-10 13:22:03'),
(46, 8, 5, 5, 'Túi xinh, đi học hay đi làm đều hợp. Rất đáng tiền!', '2026-10-10 13:22:03'),
(47, 8, 3, 4, 'Túi đẹp nhưng hơi nặng khi đựng nhiều sách vở.', '2026-10-10 13:22:03'),
(48, 17, 3, 5, 'Chân váy xếp ly nữ tính dịu dàng.', '2026-10-10 13:22:03'),
(49, 17, 4, 4, 'Vải nhũ lấp lánh, đi tiệc rất nổi.', '2026-10-10 13:22:03'),
(50, 17, 5, 5, 'Cạp cao tôn dáng, khóa kéo sau mượt.', '2026-10-10 13:22:03'),
(51, 21, 3, 5, 'Thắt lưng da mềm, khóa chắc chắn.', '2026-10-10 13:22:03'),
(52, 21, 4, 4, 'Da trơn basic, dễ phối với nhiều loại quần.', '2026-10-10 13:22:03'),
(53, 22, 4, 4, 'Mũ form đẹp, chất cotton mát.', '2026-10-10 13:22:03'),
(54, 22, 5, 5, 'Che nắng tốt, phối đồ cực chất!', '2026-10-10 13:22:03'),
(55, 23, 5, 5, 'Khăn lụa mát, màu kem rất sang.', '2026-10-10 13:22:03'),
(56, 23, 6, 4, 'Mềm mại, quàng cổ hay buộc tóc đều xinh.', '2026-10-10 13:22:03'),
(57, 24, 6, 5, 'Tất cotton thấm hút tốt, co giãn vừa vặn.', '2026-10-10 13:22:03'),
(58, 24, 3, 5, 'Mặc hàng ngày cực thoải mái, không bị hầm.', '2026-10-10 13:22:03'),
(59, 25, 3, 4, 'Kính mát gọng vuông tôn dáng mặt.', '2026-10-10 13:22:03'),
(60, 25, 4, 5, 'Tròng chống UV tốt, đeo nhẹ không nặng mũi.', '2026-10-10 13:22:03');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sizes`
--

CREATE TABLE `sizes` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `label` varchar(30) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sizes`
--

INSERT INTO `sizes` (`id`, `name`, `label`, `sort_order`, `status`) VALUES
(1, 'XS', 'Extra Small', 1, 1),
(2, 'S', 'Small', 2, 1),
(3, 'M', 'Medium', 3, 1),
(4, 'L', 'Large', 4, 1),
(5, 'XL', 'Extra Large', 5, 1),
(6, 'XXL', 'Double XL', 6, 1),
(7, 'Free Size', 'Free Size', 7, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` int(11) NOT NULL,
  `variant_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `type` enum('in','out','adjust','return','sale') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_type` varchar(30) DEFAULT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `variant_id`, `product_id`, `type`, `quantity`, `reference_type`, `reference_id`, `note`, `created_by`, `created_at`) VALUES
(32, 139, 22, 'sale', -2, 'order', NULL, 'Bán hàng', 4, '2026-10-10 16:15:15'),
(33, 139, 22, 'sale', -4, 'order', NULL, 'Bán hàng', 4, '2026-10-10 17:00:08'),
(34, 140, 22, 'sale', -1, 'order', NULL, 'Bán hàng', 6, '2026-10-29 11:49:48'),
(35, 125, 19, 'sale', -2, 'order', NULL, 'Bán hàng', 3, '2026-10-29 11:54:50'),
(36, 5, 1, 'sale', -1, 'order', NULL, 'Bán hàng', 4, '2026-11-11 06:46:20'),
(37, 5, 1, 'sale', -1, 'order', NULL, 'Bán hàng', 3, '2026-11-11 07:00:33');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wishlists`
--

CREATE TABLE `wishlists` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wishlists`
--

INSERT INTO `wishlists` (`id`, `customer_id`, `product_id`, `created_at`) VALUES
(32, 3, 1, '2026-10-09 15:57:37'),
(33, 3, 5, '2026-10-10 08:02:55'),
(34, 6, 2, '2026-10-10 08:13:19'),
(37, 4, 8, '2026-10-12 04:07:26'),
(38, 4, 13, '2026-10-22 11:55:30'),
(39, 6, 8, '2026-10-29 11:49:28');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Chỉ mục cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `variant_id` (`variant_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Chỉ mục cho bảng `colors`
--
ALTER TABLE `colors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Chỉ mục cho bảng `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `variant_id` (`variant_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_variant` (`product_id`,`size_id`,`color_id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `size_id` (`size_id`),
  ADD KEY `color_id` (`color_id`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Chỉ mục cho bảng `sizes`
--
ALTER TABLE `sizes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Chỉ mục cho bảng `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `variant_id` (`variant_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_wishlist` (`customer_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT cho bảng `colors`
--
ALTER TABLE `colors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT cho bảng `sizes`
--
ALTER TABLE `sizes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT cho bảng `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_3` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_variants_ibfk_2` FOREIGN KEY (`size_id`) REFERENCES `sizes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_variants_ibfk_3` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_ibfk_1` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
