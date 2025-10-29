-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 05, 2025 at 06:27 PM
-- Server version: 10.6.21-MariaDB-cll-lve-log
-- PHP Version: 8.3.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `omateqdigitals_bnk`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `heading` varchar(100) DEFAULT NULL,
  `details` longtext NOT NULL,
  `image` varchar(150) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `title`, `heading`, `details`, `image`, `created_at`, `updated_at`) VALUES
(1, 'About Us', 'We\'re expert in this field whole over the world', '<blockquote class=\"blockquote\"><h1 style=\"margin-top:0in;margin-right:0in;margin-bottom:6.0pt;margin-left:\r\n0in\"><a name=\"_Toc120866983\"><span style=\"font-size: 12pt; line-height: 115%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">TASK 1:\r\nTHE THREE AND FIVE-LAYERED ARCHITECTURE OF AN INTERNET OF THING APPLICATION</span></a><span style=\"font-size: 12pt; line-height: 115%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\"><o:p></o:p></span></h1></blockquote>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">IoT-based architecture patient monitoring\r\nsystems with 3 or 5 layers are ideal for managing healthcare and various\r\nsystems of health management. This sort of technical advancement for healthcare\r\nservices is a recent area of concentration for Cyber Health Ltd. Additionally,\r\nit communicates with IoT devices using Bluetooth and other short-range\r\nnetworks.<o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">Many architecture types have been introduced\r\nto IoT, however the three-layer and five-layer architectures are the most\r\nprevalent.<o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">The QardioCore app will be examined in this\r\nsection. This gadget is intended to help individuals check their health status\r\n(chronic ones or those in acute conditions). It\'s ideal for private usage\r\nbecause users can wrap it around their chest and wear it wherever from the gym\r\nto the office. Monitoring indications such as blood pressure, cholesterol\r\nlevels, and so on are part of the functionality. Users can also set up\r\nautomated data transfer to healthcare organizations that they visit without\r\nhaving to make actual appointments. <o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">The world\'s first ECG monitor, QardioCore app,\r\nis made to fit your lifestyle while providing continuous medical-grade data. QardioCore\r\napp is ideal for persons who have an elevated health risk due to a family\r\nhistory of heart disease or stroke, high blood pressure, high cholesterol,\r\ndiabetes, or being overweight.<o:p></o:p></span></p>                                  ', 'about_us.jpg', NULL, '2023-02-25 12:12:14');

-- --------------------------------------------------------

--
-- Table structure for table `account_types`
--

CREATE TABLE `account_types` (
  `id` int(11) NOT NULL,
  `account_type` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `account_types`
--

INSERT INTO `account_types` (`id`, `account_type`) VALUES
(1, 'CURRENT ACCOUNT'),
(2, 'CHECKING ACCOUNT'),
(3, 'FIXED DEPOSIT'),
(4, 'NON RESIDENT ACCOUNT'),
(5, 'ONLINE BANKING'),
(6, 'DOMICILARY ACCOUNT'),
(7, 'SAVING ACCOUNT'),
(8, 'JOINT ACCOUNT');

-- --------------------------------------------------------

--
-- Table structure for table `banks`
--

CREATE TABLE `banks` (
  `id` int(11) NOT NULL,
  `bkid` varchar(50) DEFAULT NULL,
  `bkcode` varchar(100) DEFAULT NULL,
  `bkname` varchar(100) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `digit_length` int(11) DEFAULT NULL,
  `sort_code` varchar(50) DEFAULT NULL,
  `swift_code` varchar(50) DEFAULT NULL,
  `routine_code` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `banks`
--

INSERT INTO `banks` (`id`, `bkid`, `bkcode`, `bkname`, `country`, `digit_length`, `sort_code`, `swift_code`, `routine_code`, `created_at`, `updated_at`) VALUES
(1, '132', '560', 'Page MFBank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(2, '133', '304', 'Stanbic Mobile Money', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(3, '134', '308', 'FortisMobile', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(4, '135', '328', 'TagPay', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(5, '136', '309', 'FBNMobile', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(6, '137', '011', 'First Bank of Nigeria', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(7, '138', '326', 'Sterling Mobile', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(8, '139', '990', 'Omoluabi Mortgage Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(9, '140', '311', 'ReadyCash (Parkway)', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(10, '141', '057', 'Zenith Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(11, '142', '068', 'Standard Chartered Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(12, '143', '306', 'eTranzact', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(13, '144', '070', 'Fidelity Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(14, '145', '023', 'CitiBank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(15, '146', '215', 'Unity Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(16, '147', '323', 'Access Money', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(17, '148', '302', 'Eartholeum', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(18, '149', '324', 'Hedonmark', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(19, '150', '325', 'MoneyBox', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(20, '151', '301', 'JAIZ Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(21, '152', '050', 'Ecobank Plc', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(22, '153', '307', 'EcoMobile', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(23, '154', '318', 'Fidelity Mobile', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(24, '155', '319', 'TeasyMobile', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(25, '156', '999', 'NIP Virtual Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(26, '157', '320', 'VTNetworks', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(27, '158', '221', 'Stanbic IBTC Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(28, '159', '501', 'Fortis Microfinance Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(29, '160', '329', 'PayAttitude Online', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(30, '161', '322', 'ZenithMobile', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(31, '162', '303', 'ChamsMobile', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(32, '163', '403', 'SafeTrust Mortgage Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(33, '164', '551', 'Covenant Microfinance Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(34, '165', '415', 'Imperial Homes Mortgage Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(35, '166', '552', 'NPF MicroFinance Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(36, '167', '526', 'Parralex', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(37, '168', '035', 'Wema Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(38, '169', '084', 'Enterprise Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(39, '170', '063', 'Diamond Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(40, '171', '305', 'Paycom', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(41, '172', '100', 'SunTrust Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(42, '173', '317', 'Cellulant', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(43, '174', '401', 'ASO Savings and & Loans', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(44, '175', '030', 'Heritage', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(45, '176', '402', 'Jubilee Life Mortgage Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(46, '177', '058', 'GTBank Plc', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(47, '178', '032', 'Union Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(48, '179', '232', 'Sterling Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(49, '180', '076', 'Polaris Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(50, '181', '082', 'Keystone Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(51, '182', '327', 'Pagatech', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(52, '183', '559', 'Coronation Merchant Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(53, '184', '601', 'FSDH', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(54, '185', '313', 'Mkudi', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(55, '186', '214', 'First City Monument Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(56, '187', '314', 'FET', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(57, '188', '523', 'Trustbond', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(58, '189', '315', 'GTMobile', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(59, '190', '033', 'United Bank for Africa', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(60, '191', '044', 'Access Bank', 'NG', 10, '765321', '123567', NULL, '0000-00-00 00:00:00', '2023-04-23 11:46:50'),
(61, '567', '90115', 'TCF MFB', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(62, '1413', '090175', 'Test bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(63, '1731', '103', 'Globus Bank', 'NG', 10, NULL, NULL, NULL, '0000-00-00 00:00:00', NULL),
(64, '977', '820', 'Abc Financial Services', 'US', 15, NULL, NULL, NULL, '2024-03-18 11:57:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `beneficiaries`
--

CREATE TABLE `beneficiaries` (
  `id` bigint(20) NOT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `beneficiary` varchar(100) DEFAULT NULL,
  `beneficiary_userid` varchar(100) DEFAULT NULL,
  `beneficiary_bank` varchar(100) DEFAULT NULL,
  `beneficiary_type` int(11) NOT NULL DEFAULT 0 COMMENT '0=>SAME ACCOUNT\r\n1=>OTHER BANK\r\n3=>INTL ACCOUNT',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `beneficiaries`
--

INSERT INTO `beneficiaries` (`id`, `userid`, `beneficiary`, `beneficiary_userid`, `beneficiary_bank`, `beneficiary_type`, `created_at`) VALUES
(1, '1122112211', 'SULEIMAN HAMIDU', '8057712719', 'ABC Financial Services', 0, '2024-05-24 10:01:53'),
(2, '1122112211', 'TOP ADMIN', '1100110011', 'ABC Financial Services', 0, '2024-05-24 10:02:07'),
(3, '1100110011', 'SAMPLE DEMO', '1122112211', 'ABC Financial Services', 0, '2024-05-24 11:38:45'),
(4, '1010101010', 'PARRES MIA', '1111111111', '000', 1, '2024-12-10 01:05:19'),
(5, '1010101010', 'LAWRENCE GIBSON', '9869849912', '000', 1, '2024-12-13 02:57:33'),
(6, '1010101010', 'SPAC WELDING INC', '210528629', '000', 1, '2024-12-16 21:33:09'),
(7, '210528629', 'LAWRENCE GIBSON', '9869849912', '000', 1, '2024-12-16 21:35:23'),
(8, '1111111111', 'PARRES MIA', '1111111111', '000', 1, '2024-12-17 09:25:35'),
(9, '1111111111', 'ATARAH JOHNNY', '2222222222', '000', 1, '2024-12-17 09:43:40'),
(10, '1010101010', 'ANDERSON MILLER', '30887521', '000', 1, '2024-12-21 22:01:07');

-- --------------------------------------------------------

--
-- Table structure for table `bills`
--

CREATE TABLE `bills` (
  `id` int(11) NOT NULL,
  `biller_code` varchar(50) DEFAULT NULL,
  `biller_title` varchar(100) DEFAULT NULL,
  `short_name` varchar(50) DEFAULT NULL,
  `biller_name` varchar(100) DEFAULT NULL,
  `default_commission` decimal(20,2) NOT NULL DEFAULT 0.00,
  `date_added` datetime DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `is_airtime` smallint(6) NOT NULL DEFAULT 0,
  `item_code` varchar(50) DEFAULT NULL,
  `fee` decimal(20,2) NOT NULL DEFAULT 0.00,
  `commission_on_fee` smallint(6) NOT NULL DEFAULT 0,
  `label_name` varchar(100) DEFAULT NULL,
  `amount` decimal(20,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `bills`
--

INSERT INTO `bills` (`id`, `biller_code`, `biller_title`, `short_name`, `biller_name`, `default_commission`, `date_added`, `country`, `is_airtime`, `item_code`, `fee`, `commission_on_fee`, `label_name`, `amount`) VALUES
(1, 'BIL099', 'AIRTIME', 'MTN VTU', 'AIRTIME', 0.03, '2020-09-17 16:56:40', 'NG', 1, 'AT099', 0.00, 0, 'Mobile Number', 0.00),
(2, 'BIL100', 'AIRTEL NIGERIA', 'AIRTEL VTU', 'AIRTEL VTU', 0.03, '2020-09-17 16:56:41', 'NG', 1, 'AT100', 0.00, 0, 'Mobile Number', 0.00),
(3, 'BIL102', 'GLO NIGERIA', 'GLO VTU', 'GLO VTU', 0.03, '2020-09-17 16:56:42', 'NG', 1, 'AT102', 0.00, 0, 'Mobile Number', 0.00),
(4, 'BIL103', '9MOBILE NIGERIA', '9MOBILE VTU', '9MOBILE VTU', 0.03, '2020-09-17 16:56:43', 'NG', 1, 'AT103', 0.00, 0, 'Mobile Number', 0.00),
(5, 'BIL104', 'MTN DATA BUNDLE', 'MTN 50 MB', 'MTN 50 MB', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD104', 0.00, 0, 'Mobile Number', 100.00),
(6, 'BIL104', 'MTN DATA BUNDLE', 'MTN 150 MB', 'MTN 150 MB', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD105', 0.00, 0, 'Mobile Number', 200.00),
(7, 'BIL104', 'MTN DATA BUNDLE', 'MTN 750 MB', 'MTN 750 MB', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD106', 0.00, 0, 'Mobile Number', 500.00),
(8, 'BIL104', 'MTN DATA BUNDLE', 'MTN 1.5 GB', 'MTN 1.5 GB', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD107', 0.00, 0, 'Mobile Number', 1000.00),
(9, 'BIL104', 'MTN DATA BUNDLE', 'MTN 3.5 GB', 'MTN 3.5 GB', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD108', 0.00, 0, 'Mobile Number', 2000.00),
(10, 'BIL104', 'MTN DATA BUNDLE', 'MTN 5 GB data bundle', 'MTN 5 GB data bundle', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD109', 0.00, 0, 'Mobile Number', 3500.00),
(11, 'BIL105', 'GLO DATA BUNDLE', 'GLO 35 MB data bundle', 'GLO 35 MB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD110', 0.00, 0, 'Mobile Number', 100.00),
(12, 'BIL105', 'GLO DATA BUNDLE', 'GLO 100 MB data bundle', 'GLO 100 MB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD111', 0.00, 0, 'Mobile Number', 200.00),
(13, 'BIL105', 'GLO DATA BUNDLE', 'GLO 800 MB data bundle', 'GLO 800 MB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD112', 0.00, 0, 'Mobile Number', 500.00),
(14, 'BIL105', 'GLO DATA BUNDLE', 'GLO 1.6GB data bundle', 'GLO 1.6GB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD113', 0.00, 0, 'Mobile Number', 1000.00),
(15, 'BIL105', 'GLO DATA BUNDLE', 'GLO 3.75GB data bundle', 'GLO 3.75GB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD114', 0.00, 0, 'Mobile Number', 2000.00),
(16, 'BIL105', 'GLO DATA BUNDLE', 'GLO 5GB data bundle', 'GLO 5GB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD115', 0.00, 0, 'Mobile Number', 2500.00),
(17, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 10 MB data bundle', 'AIRTEL 10 MB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD116', 0.00, 0, 'Mobile Number', 50.00),
(18, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 50 MB data bundle', 'AIRTEL 50 MB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD117', 0.00, 0, 'Mobile Number', 100.00),
(19, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 200 MB data bundle', 'AIRTEL 200 MB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD118', 0.00, 0, 'Mobile Number', 200.00),
(20, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 350 MB data bundle', 'AIRTEL 350 MB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD119', 0.00, 0, 'Mobile Number', 300.00),
(21, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 750 MB data bundle', 'AIRTEL 750 MB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD120', 0.00, 0, 'Mobile Number', 500.00),
(22, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 1.3GB data bundle', 'AIRTEL 1.3GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD121', 0.00, 0, 'Mobile Number', 1000.00),
(23, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 3.5GB data bundle', 'AIRTEL 3.5GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD122', 0.00, 0, 'Mobile Number', 2000.00),
(24, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 5GB data bundle', 'AIRTEL 5GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD123', 0.00, 0, 'Mobile Number', 2500.00),
(25, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 7GB data bundle', 'AIRTEL 7GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD124', 0.00, 0, 'Mobile Number', 3500.00),
(26, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 9GB data bundle', 'AIRTEL 9GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD125', 0.00, 0, 'Mobile Number', 4000.00),
(27, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL 10GB data bundle', 'AIRTEL 10GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD126', 0.00, 0, 'Mobile Number', 5000.00),
(28, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE 150 MB data bundle', '9MOBILE 150 MB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD127', 0.00, 0, 'Mobile Number', 200.00),
(29, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE 1GB data bundle', '9MOBILE 1GB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD128', 0.00, 0, 'Mobile Number', 1000.00),
(30, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE 1.5GB data bundle', '9MOBILE 1.5GB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD129', 0.00, 0, 'Mobile Number', 1200.00),
(31, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE 2.5GB data bundle', '9MOBILE 2.5GB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD130', 0.00, 0, 'Mobile Number', 2000.00),
(32, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE 4GB data bundle', '9MOBILE 4GB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD131', 0.00, 0, 'Mobile Number', 3000.00),
(33, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE 11.5GB data bundle', '9MOBILE 11.5GB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD132', 0.00, 0, 'Mobile Number', 8000.00),
(34, 'BIL119', 'DSTV Payment', 'DSTV Premium', 'DSTV Payment', 0.10, '2020-09-17 16:56:58', 'NG', 0, 'CB140', 100.00, 1, 'SmartCard Number', 14600.00),
(35, 'BIL119', 'DSTV', 'DSTV Access', 'DSTV Access', 0.10, '2020-09-17 16:56:58', 'NG', 0, 'CB141', 100.00, 1, 'SmartCard Number', 1800.00),
(36, 'BIL120', 'GOTV', 'GOTV Light Quarterly', 'GOTV Light Quarterly', 0.10, '2020-09-17 16:56:59', 'NG', 0, 'CB137', 1.00, 1, 'SmartCard Number', 1050.00),
(37, 'BIL120', 'GOTV', 'GOTV Value', 'GOTV Value', 0.10, '2020-09-17 16:56:59', 'NG', 0, 'CB138', 1.00, 1, 'SmartCard Number', 1200.00),
(38, 'BIL120', 'GOTV', 'GOTV Plus', 'GOTV Plus', 0.10, '2020-09-17 16:56:59', 'NG', 0, 'CB139', 1.00, 1, 'SmartCard Number', 1800.00),
(39, 'BIL101', 'SMILE', 'Smile 1GB Data Bundle', 'Smile 1GB Data Bundle', 0.10, '2020-09-17 16:57:04', 'NG', 0, 'IS101', 0.00, 1, 'Account Number', 100.00),
(40, 'BIL121', 'SWIFT', 'Swift Subscription', 'Swift Subscription', 0.10, '2020-09-17 16:57:05', 'NG', 0, 'IS142', 0.00, 1, 'Account Number', 0.00),
(41, 'BIL127', 'IPNX Subscription', 'IPNX Payment', 'IPNX Payment', 0.10, '2020-09-17 16:57:06', 'NG', 0, 'IS145', 0.00, 1, 'Account Number', 0.00),
(42, 'BIL110', 'IKEJA ELECTRIC BILLS', 'IKEDC TOP UP (PREPAID)', 'IKEDC TOP UP (PREPAID)', 0.30, '2020-09-17 16:57:09', 'NG', 0, 'UB134', 0.00, 1, 'Meter Number', 0.00),
(43, 'BIL111', 'EKO DISCO ELECTRICITY BILLS', 'EKEDC PREPAID TOPUP', 'EKEDC PREPAID TOPUP', 0.30, '2020-09-17 16:57:09', 'NG', 0, 'UB136', 0.00, 1, 'Meter Number', 0.00),
(44, 'BIL112', 'KADUNA DISCO ELECTRICITY BILLS', 'KADUNA TOP UP', 'KADUNA TOP UP', 0.30, '2020-09-17 16:57:10', 'NG', 0, 'UB135', 0.00, 1, 'Meter Number', 0.00),
(45, 'BIL126', 'Lekki Concession Company Payment', 'LCC Top up', 'LCC Top up', 0.30, '2020-09-17 16:57:15', 'NG', 0, 'UB144', 0.00, 1, 'Meter Number', 0.00),
(46, 'BIL122', 'FIRS PAYMENT', 'FIRS Payment', 'FIRS Payment', 0.10, '2020-09-17 16:57:18', 'NG', 0, 'TP143', 100.00, 1, 'Tax Identification Number (TIN)', 0.00),
(47, 'BIL132', 'DHL shipping payments', 'Courier Services', 'Courier Services', 0.10, '2020-09-17 16:57:20', 'NG', 0, 'TL146', 0.00, 1, 'Number', 0.00),
(48, 'BIL133', 'Multichoice Dealer POS Payments', 'Dealer POS Payments', 'Dealer POS Payments', 0.10, '2020-09-17 16:57:21', 'NG', 0, 'DP147', 0.00, 1, 'Number', 0.00),
(49, 'BIL108', 'TIGO', 'TIGO', 'TIGO VTU', 0.10, '2020-09-17 16:57:23', 'GH', 1, 'AT133', 20.00, 0, 'Mobile Number', 0.00),
(50, 'BIL138', 'AIRTEL', 'AIRTEL', 'AIRTEL', 0.10, '2020-09-17 16:57:27', 'KE', 1, 'AT152', 20.00, 0, 'Mobile Number', 0.00),
(51, 'BIL139', 'DSTV', 'DSTV', 'DSTV', 0.10, '2020-09-17 16:57:28', 'KE', 0, 'CB153', 20.00, 1, 'SmartCard Number', 0.00),
(52, 'BIL140', 'KPLC Electricity', 'KPLC Electricity', 'Prepaid', 0.10, '2020-09-17 16:57:30', 'KE', 0, 'UB154', 20.00, 1, 'Meter Number', 0.00),
(53, 'BIL140', 'KPLC Electricity', 'KPLC Electricity', 'Postpaid', 0.10, '2020-09-17 16:57:30', 'KE', 0, 'UB155', 20.00, 1, 'Meter Number', 0.00),
(54, 'BIL141', 'AIRTEL ZM', 'AIRTEL ZM', 'AIRTEL ZM', 0.03, '2021-02-10 14:48:31', 'ZM', 0, 'AT156', 0.00, 0, 'Mobile Number', 0.00),
(55, 'BIL142', 'MTN ZM', 'MTN ZM', 'MTN ZM', 0.03, '2021-02-10 14:48:32', 'ZM', 0, 'AT157', 0.00, 0, 'Mobile Number', 0.00),
(56, 'BIL143', 'VODAFONE ZM', 'VODAFONE ZM', 'VODAFONE ZM', 0.03, '2021-02-10 14:48:33', 'ZM', 0, 'AT158', 0.00, 0, 'Mobile Number', 0.00),
(57, 'BIL144', 'ZAMTEL ZM', 'ZAMTEL ZM', 'ZAMTEL ZM', 0.03, '2021-02-10 14:48:33', 'ZM', 0, 'AT159', 0.00, 0, 'Mobile Number', 0.00),
(58, 'BIL099', 'MTN NIGERIA', 'MTN NIGERIA', 'MTN VTU', 0.03, '2020-09-17 16:56:40', 'NG', 1, 'AT099', 0.00, 0, 'Mobile Number', 0.00),
(59, 'BIL100', 'AIRTEL NIGERIA', 'AIRTEL NIGERIA', 'AIRTEL VTU', 0.03, '2020-09-17 16:56:41', 'NG', 1, 'AT100', 0.00, 0, 'Mobile Number', 0.00),
(60, 'BIL102', 'GLO NIGERIA', 'GLO NIGERIA', 'GLO VTU', 0.03, '2020-09-17 16:56:42', 'NG', 1, 'AT102', 0.00, 0, 'Mobile Number', 0.00),
(61, 'BIL103', '9MOBILE NIGERIA', '9MOBILE NIGERIA', '9MOBILE VTU', 0.03, '2020-09-17 16:56:43', 'NG', 1, 'AT103', 0.00, 0, 'Mobile Number', 0.00),
(62, 'BIL104', 'MTN DATA BUNDLE', 'MTN DATA BUNDLE', 'MTN 50 MB', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD104', 0.00, 0, 'Mobile Number', 100.00),
(63, 'BIL104', 'MTN DATA BUNDLE', 'MTN DATA BUNDLE', 'MTN 150 MB', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD105', 0.00, 0, 'Mobile Number', 200.00),
(64, 'BIL104', 'MTN DATA BUNDLE', 'MTN DATA BUNDLE', 'MTN 750 MB', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD106', 0.00, 0, 'Mobile Number', 500.00),
(65, 'BIL104', 'MTN DATA BUNDLE', 'MTN DATA BUNDLE', 'MTN 1.5 GB', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD107', 0.00, 0, 'Mobile Number', 1000.00),
(66, 'BIL104', 'MTN DATA BUNDLE', 'MTN DATA BUNDLE', 'MTN 3.5 GB', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD108', 0.00, 0, 'Mobile Number', 2000.00),
(67, 'BIL104', 'MTN DATA BUNDLE', 'MTN DATA BUNDLE', 'MTN 5 GB data bundle', 0.10, '2020-09-17 16:56:44', 'NG', 0, 'MD109', 0.00, 0, 'Mobile Number', 3500.00),
(68, 'BIL105', 'GLO DATA BUNDLE', 'GLO DATA BUNDLE', 'GLO 35 MB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD110', 0.00, 0, 'Mobile Number', 100.00),
(69, 'BIL105', 'GLO DATA BUNDLE', 'GLO DATA BUNDLE', 'GLO 100 MB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD111', 0.00, 0, 'Mobile Number', 200.00),
(70, 'BIL105', 'GLO DATA BUNDLE', 'GLO DATA BUNDLE', 'GLO 800 MB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD112', 0.00, 0, 'Mobile Number', 500.00),
(71, 'BIL105', 'GLO DATA BUNDLE', 'GLO DATA BUNDLE', 'GLO 1.6GB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD113', 0.00, 0, 'Mobile Number', 1000.00),
(72, 'BIL105', 'GLO DATA BUNDLE', 'GLO DATA BUNDLE', 'GLO 3.75GB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD114', 0.00, 0, 'Mobile Number', 2000.00),
(73, 'BIL105', 'GLO DATA BUNDLE', 'GLO DATA BUNDLE', 'GLO 5GB data bundle', 0.10, '2020-09-17 16:56:47', 'NG', 0, 'MD115', 0.00, 0, 'Mobile Number', 2500.00),
(74, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 10 MB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD116', 0.00, 0, 'Mobile Number', 50.00),
(75, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 50 MB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD117', 0.00, 0, 'Mobile Number', 100.00),
(76, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 200 MB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD118', 0.00, 0, 'Mobile Number', 200.00),
(77, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 350 MB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD119', 0.00, 0, 'Mobile Number', 300.00),
(78, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 750 MB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD120', 0.00, 0, 'Mobile Number', 500.00),
(79, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 1.3GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD121', 0.00, 0, 'Mobile Number', 1000.00),
(80, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 3.5GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD122', 0.00, 0, 'Mobile Number', 2000.00),
(81, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 5GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD123', 0.00, 0, 'Mobile Number', 2500.00),
(82, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 7GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD124', 0.00, 0, 'Mobile Number', 3500.00),
(83, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 9GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD125', 0.00, 0, 'Mobile Number', 4000.00),
(84, 'BIL106', 'AIRTEL DATA BUNDLE', 'AIRTEL DATA BUNDLE', 'AIRTEL 10GB data bundle', 0.10, '2020-09-17 16:56:49', 'NG', 0, 'MD126', 0.00, 0, 'Mobile Number', 5000.00),
(85, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE DATA BUNDLE', '9MOBILE 150 MB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD127', 0.00, 0, 'Mobile Number', 200.00),
(86, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE DATA BUNDLE', '9MOBILE 1GB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD128', 0.00, 0, 'Mobile Number', 1000.00),
(87, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE DATA BUNDLE', '9MOBILE 1.5GB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD129', 0.00, 0, 'Mobile Number', 1200.00),
(88, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE DATA BUNDLE', '9MOBILE 2.5GB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD130', 0.00, 0, 'Mobile Number', 2000.00),
(89, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE DATA BUNDLE', '9MOBILE 4GB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD131', 0.00, 0, 'Mobile Number', 3000.00),
(90, 'BIL107', '9MOBILE DATA BUNDLE', '9MOBILE DATA BUNDLE', '9MOBILE 11.5GB data bundle', 0.10, '2020-09-17 16:56:54', 'NG', 0, 'MD132', 0.00, 0, 'Mobile Number', 8000.00),
(91, 'BIL119', 'DSTV', 'DSTV', 'DSTV Premium', 0.10, '2020-09-17 16:56:58', 'NG', 0, 'CB140', 100.00, 1, 'SmartCard Number', 14600.00),
(93, 'BIL120', 'GOTV', 'GOTV', 'GOTV Light Quarterly', 0.10, '2020-09-17 16:56:59', 'NG', 0, 'CB137', 100.00, 1, 'SmartCard Number', 1050.00),
(94, 'BIL120', 'GOTV', 'GOTV', 'GOTV Value', 0.10, '2020-09-17 16:56:59', 'NG', 0, 'CB138', 100.00, 1, 'SmartCard Number', 1200.00),
(95, 'BIL120', 'GOTV', 'GOTV', 'GOTV Plus', 0.10, '2020-09-17 16:56:59', 'NG', 0, 'CB139', 100.00, 1, 'SmartCard Number', 1800.00),
(96, 'BIL101', 'SMILE', 'SMILE', 'Smile 1GB Data Bundle', 0.10, '2020-09-17 16:57:04', 'NG', 0, 'IS101', 100.00, 1, 'Account Number', 100.00),
(97, 'BIL121', 'SWIFT', 'SWIFT', 'Swift Subscription', 0.10, '2020-09-17 16:57:05', 'NG', 0, 'IS142', 100.00, 1, 'Account Number', 0.00),
(98, 'BIL127', 'IPNX Subscription', 'IPNX Subscription', 'IPNX Payment', 0.10, '2020-09-17 16:57:06', 'NG', 0, 'IS145', 100.00, 1, 'Account Number', 0.00),
(99, 'BIL110', 'IKEJA ELECTRIC BILLS', 'IKEJA ELECTRIC BILLS', 'IKEDC TOP UP (PREPAID)', 0.30, '2020-09-17 16:57:09', 'NG', 0, 'UB134', 100.00, 1, 'Meter Number', 0.00),
(100, 'BIL111', 'EKO DISCO ELECTRICITY BILLS', 'EKO DISCO ELECTRICITY BILLS', 'EKEDC PREPAID TOPUP', 0.30, '2020-09-17 16:57:09', 'NG', 0, 'UB136', 100.00, 1, 'Meter Number', 0.00),
(101, 'BIL112', 'KADUNA DISCO ELECTRICITY BILLS', 'KADUNA DISCO ELECTRICITY BILLS', 'KADUNA TOP UP', 0.30, '2020-09-17 16:57:10', 'NG', 0, 'UB135', 100.00, 1, 'Meter Number', 0.00),
(102, 'BIL126', 'Lekki Concession Company Payment', 'Lekki Concession Company Payment', 'LCC Top up', 0.30, '2020-09-17 16:57:15', 'NG', 0, 'UB144', 100.00, 1, 'Meter Number', 0.00),
(103, 'BIL122', 'FIRS PAYMENT', 'FIRS PAYMENT', 'FIRS Payment', 0.10, '2020-09-17 16:57:18', 'NG', 0, 'TP143', 100.00, 1, 'Tax Identification Number (TIN)', 0.00),
(104, 'BIL132', 'DHL shipping payments', 'DHL shipping payments', 'Courier Services', 0.10, '2020-09-17 16:57:20', 'NG', 0, 'TL146', 100.00, 1, 'Number', 0.00),
(105, 'BIL133', 'Multichoice Dealer POS Payments', 'Multichoice Dealer POS Payments', 'Dealer POS Payments', 0.10, '2020-09-17 16:57:21', 'NG', 0, 'DP147', 100.00, 1, 'Number', 0.00),
(106, 'BIL108', 'TIGO', 'TIGO', 'TIGO VTU', 0.10, '2020-09-17 16:57:23', 'GH', 1, 'AT133', 20.00, 0, 'Mobile Number', 0.00),
(107, 'BIL138', 'AIRTEL', 'AIRTEL', 'AIRTEL', 0.10, '2020-09-17 16:57:27', 'KE', 1, 'AT152', 20.00, 0, 'Mobile Number', 0.00),
(108, 'BIL139', 'DSTV', 'DSTV', 'DSTV', 0.10, '2020-09-17 16:57:28', 'KE', 0, 'CB153', 20.00, 1, 'SmartCard Number', 0.00),
(109, 'BIL140', 'KPLC Electricity', 'KPLC Electricity', 'Prepaid', 0.10, '2020-09-17 16:57:30', 'KE', 0, 'UB154', 20.00, 1, 'Meter Number', 0.00),
(110, 'BIL140', 'KPLC Electricity', 'KPLC Electricity', 'Postpaid', 0.10, '2020-09-17 16:57:30', 'KE', 0, 'UB155', 20.00, 1, 'Meter Number', 0.00),
(111, 'BIL141', 'AIRTEL ZM', 'AIRTEL ZM', 'AIRTEL VTU', 0.10, '2021-02-10 14:01:07', 'ZM', 1, 'AT156', 20.00, 0, 'Mobile Number', 0.00),
(112, 'BIL142', 'MTN ZM', 'MTN ZM', 'MTN VTU', 0.10, '2021-02-10 14:01:10', 'ZM', 1, 'AT157', 20.00, 0, 'Mobile Number', 0.00),
(113, 'BIL143', 'VODAFONE ZM', 'VODAFONE ZM', 'VODAFONE VTU', 0.10, '2021-02-10 14:01:12', 'ZM', 1, 'AT158', 20.00, 0, 'Mobile Number', 0.00),
(114, 'BIL144', 'ZAMTEL ZM', 'ZAMTEL ZM', 'ZAMTEL VTU', 0.10, '2021-02-10 14:01:15', 'ZM', 1, 'AT159', 20.00, 0, 'Mobile Number', 0.00),
(115, 'BIL102', 'GLO NIGERIA', 'GLO NIGERIA', 'GLO VTU', 0.03, '2020-09-17 16:56:42', 'NG', 1, 'AT133', 0.00, 0, 'Mobile Number', 0.00),
(116, 'BIL103', '9MOBILE NIGERIA', '9MOBILE NIGERIA', '9MOBILE VTU', 0.03, '2020-09-17 16:56:43', 'NG', 1, 'AT134', 0.00, 0, 'Mobile Number', 0.00),
(119, 'BIL123', 'STARTIMES', 'STARTIMES', 'NOVA - One Day', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB189', 100.00, 1, 'SmartCard Number', 90.00),
(120, 'BIL123', 'STARTIMES', 'STARTIMES', 'NOVA - One Week', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB190', 100.00, 1, 'SmartCard Number', 300.00),
(121, 'BIL123', 'STARTIMES', 'STARTIMES', 'NOVA - One Month', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB191', 100.00, 1, 'SmartCard Number', 900.00),
(122, 'BIL123', 'STARTIMES', 'STARTIMES', 'BASIC - One Day', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB192', 100.00, 1, 'SmartCard Number', 160.00),
(123, 'BIL123', 'STARTIMES', 'STARTIMES', 'BASIC - One Week', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB193', 100.00, 1, 'SmartCard Number', 600.00),
(124, 'BIL123', 'STARTIMES', 'STARTIMES', 'BASIC - One Month', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB260', 100.00, 1, 'SmartCard Number', 1700.00),
(125, 'BIL123', 'STARTIMES', 'STARTIMES', 'SMART - One Day', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB261', 100.00, 1, 'SmartCard Number', 200.00),
(126, 'BIL123', 'STARTIMES', 'STARTIMES', 'SMART - One Week', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB262', 100.00, 1, 'SmartCard Number', 700.00),
(127, 'BIL123', 'STARTIMES', 'STARTIMES', 'SMART - One Month', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB263', 100.00, 1, 'SmartCard Number', 2200.00),
(128, 'BIL123', 'STARTIMES', 'STARTIMES', 'CLASSIC - One Day', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB264', 100.00, 1, 'SmartCard Number', 320.00),
(129, 'BIL123', 'STARTIMES', 'STARTIMES', 'CLASSIC - One Week', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB265', 100.00, 1, 'SmartCard Number', 1200.00),
(130, 'BIL123', 'STARTIMES', 'STARTIMES', 'CLASSIC - One month', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB266', 100.00, 1, 'SmartCard Number', 2600.00),
(131, 'BIL123', 'STARTIMES', 'STARTIMES', 'UNIQUE - One Day', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB267', 100.00, 1, 'SmartCard Number', 240.00),
(132, 'BIL123', 'STARTIMES', 'STARTIMES', 'UNIQUE - One Week', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB268', 100.00, 1, 'SmartCard Number', 1300.00),
(133, 'BIL123', 'STARTIMES', 'STARTIMES', 'UNIQUE - One Month', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB269', 100.00, 1, 'SmartCard Number', 3800.00),
(134, 'BIL123', 'STARTIMES', 'STARTIMES', 'SUPER - One Day', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB270', 100.00, 1, 'SmartCard Number', 400.00),
(135, 'BIL123', 'STARTIMES', 'STARTIMES', 'SUPER - One Week', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB271', 100.00, 1, 'SmartCard Number', 1500.00),
(136, 'BIL123', 'STARTIMES', 'STARTIMES', 'SUPER - One Month', 0.10, '2021-05-28 16:35:34', 'NG', 0, 'CB272', 100.00, 1, 'SmartCard Number', 4200.00),
(147, 'BIL113', 'IKEJA DISCO ELECTRICITY BILLS', 'IKEJA DISCO ELECTRICITY BILLS', 'IKEDC  PREPAID', 0.30, '2021-05-28 16:35:51', 'NG', 0, 'UB159', 100.00, 1, 'Meter Number', 0.00),
(148, 'BIL113', 'IKEJA DISCO ELECTRICITY BILLS', 'IKEJA DISCO ELECTRICITY BILLS', 'IKEDC  POSTPAID', 0.30, '2021-05-28 16:35:51', 'NG', 0, 'UB160', 100.00, 1, 'Meter Number', 0.00),
(149, 'BIL116', 'IBADAN DISCO ELECTRICITY BILLS', 'IBADAN DISCO ELECTRICITY BILLS', 'IBADAN DISCO ELECTRICITY PREPAID', 0.30, '2020-09-17 16:57:13', 'NG', 0, 'UB165', 100.00, 1, 'Meter Number', 0.00),
(150, 'BIL117', 'ENUGU DISCO ELECTRICITY BILLS', 'ENUGU DISCO ELECTRICITY BILLS', 'ENUGU DISCO ELECTRIC BILLS PREPAID TOPUP', 0.30, '2020-09-17 16:57:14', 'NG', 0, 'UB166', 100.00, 1, 'Meter Number', 0.00),
(151, 'BIL117', 'ENUGU DISCO ELECTRICITY BILLS', 'ENUGU DISCO ELECTRICITY BILLS', 'ENUGU DISCO ELECTRIC BILLS POSTPAID TOPUP', 0.30, '2020-09-17 16:57:14', 'NG', 0, 'UB167', 100.00, 1, 'Meter Number', 0.00),
(152, 'BIL114', 'PORT HARCOURT DISCO ELECTRICITY BILLS', 'PORT HARCOURT DISCO ELECTRICITY BILLS', 'PHC DISCO POSTPAID TOPUP', 0.30, '2020-09-17 16:57:12', 'NG', 0, 'UB161', 100.00, 1, 'Meter Number', 0.00),
(153, 'BIL114', 'PORT HARCOURT DISCO ELECTRICITY BILLS', 'PORT HARCOURT DISCO ELECTRICITY BILLS', 'PHC DISCO PREPAID TOPUP', 0.30, '2020-09-17 16:57:12', 'NG', 0, 'UB162', 100.00, 1, 'Meter Number', 0.00),
(155, 'BIL112', 'KADUNA DISCO ELECTRICITY BILLS', 'KADUNA DISCO ELECTRICITY BILLS', 'KADUNA DISCO PREPAID TOPUP', 0.30, '2020-09-17 16:57:10', 'NG', 0, 'UB157', 100.00, 1, 'Meter Number', 0.00),
(156, 'BIL112', 'KADUNA DISCO ELECTRICITY BILLS', 'KADUNA DISCO ELECTRICITY BILLS', 'KADUNA DISCO POSTPAID TOPUP', 0.30, '2020-09-17 16:57:10', 'NG', 0, 'UB158', 100.00, 1, 'Meter Number', 0.00),
(157, 'BIL115', 'KANO DISCO ELECTRICITY BILLS', 'KANO DISCO ELECTRICITY BILLS', 'KANO DISCO PREPAID TOPUP', 0.30, '2020-09-17 16:57:13', 'NG', 0, 'UB163', 100.00, 1, 'Meter Number', 0.00),
(158, 'BIL115', 'KANO DISCO ELECTRICITY BILLS', 'KANO DISCO ELECTRICITY BILLS', 'KANO DISCO POSTPAID TOPUP', 0.30, '2020-09-17 16:57:13', 'NG', 0, 'UB164', 100.00, 1, 'Meter Number', 0.00),
(159, 'BIL126', 'Lekki Concession Company Payment', 'Lekki Concession Company Payment', 'LCC Top up', 0.30, '2020-09-17 16:57:15', 'NG', 0, 'IS210', 100.00, 1, 'Meter Number', 0.00),
(160, 'BIL125', 'SPECTRANET LIMITED', 'SPECTRANET LIMITED', 'TOP UP ACCOUNT', 0.10, '2021-05-28 16:37:53', 'NG', 0, 'IS211', 100.00, 1, 'Account Number', 0.00),
(161, 'BIL129', 'ipNX Subscription Payments', 'ipNX Subscription Payments', 'ipNX Family Plan', 0.10, '2021-05-28 16:38:28', 'NG', 0, 'IS213', 100.00, 1, 'Account Number', 6300.00),
(162, 'BIL129', 'ipNX Subscription Payments', 'ipNX Subscription Payments', 'Starter Basic Plan', 0.10, '2021-05-28 16:38:28', 'NG', 0, 'IS380', 100.00, 1, 'Account Number', 7900.00),
(163, 'BIL129', 'ipNX Subscription Payments', 'ipNX Subscription Payments', 'Unlimited Starter Plan', 0.10, '2021-05-28 16:38:28', 'NG', 0, 'IS381', 100.00, 1, 'Account Number', 12900.00),
(164, 'BIL136', 'MTN HYNET', 'MTN HYNET', 'MTN Hynet Payment', 0.10, '2021-05-28 16:38:59', 'NG', 0, 'IS223', 100.00, 1, 'Account Number', 0.00),
(165, 'BIL130', 'Federal Inland Revenue Service', 'Federal Inland Revenue Service', 'FIRS Company Tax Payment', 0.10, '2021-05-28 16:39:03', 'NG', 0, 'TP214', 100.00, 1, 'Tax Identification Number (TIN)', 0.00),
(166, 'BIL130', 'Federal Inland Revenue Service', 'Federal Inland Revenue Service', 'FIRS Education Tax', 0.10, '2021-05-28 16:39:03', 'NG', 0, 'TP215', 100.00, 1, 'Tax Identification Number (TIN)', 0.00),
(167, 'BIL132', 'DHL shipping payments', 'DHL shipping payments', 'DHL shipping payments', 0.10, '2020-09-17 16:57:20', 'NG', 0, 'AT217', 100.00, 1, 'Number', 0.00),
(168, 'BIL128', 'Airtel Dealer payment', 'Airtel Dealer payment', 'Airtel Dealer payment', 0.10, '2021-05-28 16:39:09', 'NG', 0, 'DP212', 100.00, 1, 'Number', 0.00),
(169, 'BIL146', 'Catholic Archdiocese of Lagos', 'Catholic Archdiocese of Lagos', 'Indigent Parishes', 0.10, '2021-05-28 16:39:29', 'NG', 0, 'RI235', 100.00, 1, 'Number', 0.00),
(170, 'BIL146', 'Catholic Archdiocese of Lagos', 'Catholic Archdiocese of Lagos', 'Ongoing Archdiocese Projects', 0.10, '2021-05-28 16:39:29', 'NG', 0, 'RI236', 100.00, 1, 'Number', 0.00),
(171, 'BIL146', 'Catholic Archdiocese of Lagos', 'Catholic Archdiocese of Lagos', 'Mission Territory', 0.10, '2021-05-28 16:39:29', 'NG', 0, 'RI237', 100.00, 1, 'Number', 0.00),
(172, 'BIL146', 'Catholic Archdiocese of Lagos', 'Catholic Archdiocese of Lagos', 'Training a Priest', 0.10, '2021-05-28 16:39:29', 'NG', 0, 'RI238', 100.00, 1, 'Number', 0.00),
(173, 'BIL146', 'Catholic Archdiocese of Lagos', 'Catholic Archdiocese of Lagos', 'Works of Charity', 0.10, '2021-05-28 16:39:29', 'NG', 0, 'RI239', 100.00, 1, 'Number', 0.00),
(174, 'BIL146', 'Catholic Archdiocese of Lagos', 'Catholic Archdiocese of Lagos', 'Motherless Babies Home', 0.10, '2021-05-28 16:39:29', 'NG', 0, 'RI240', 100.00, 1, 'Number', 0.00),
(175, 'BIL147', 'Christ Embassy', 'Christ Embassy', 'Offerings', 0.10, '2021-05-28 16:39:33', 'NG', 0, 'RI241', 100.00, 1, 'Number', 0.00),
(176, 'BIL147', 'Christ Embassy', 'Christ Embassy', 'Tithes', 0.10, '2021-05-28 16:39:33', 'NG', 0, 'RI242', 100.00, 1, 'Number', 0.00),
(177, 'BIL147', 'Christ Embassy', 'Christ Embassy', 'First Fruit', 0.10, '2021-05-28 16:39:33', 'NG', 0, 'RI243', 100.00, 1, 'Number', 0.00),
(178, 'BIL148', 'GRACE ASSEMBLY', 'GRACE ASSEMBLY', 'Tithe', 0.10, '2021-05-28 16:39:35', 'NG', 0, 'RI244', 100.00, 1, 'Number', 0.00),
(179, 'BIL148', 'GRACE ASSEMBLY', 'GRACE ASSEMBLY', 'Offering', 0.10, '2021-05-28 16:39:35', 'NG', 0, 'RI245', 100.00, 1, 'Number', 0.00),
(180, 'BIL148', 'GRACE ASSEMBLY', 'GRACE ASSEMBLY', 'Thanksgiving Offering', 0.10, '2021-05-28 16:39:35', 'NG', 0, 'RI246', 100.00, 1, 'Number', 0.00),
(181, 'BIL149', 'House on the Rock', 'House on the Rock', 'Offerings', 0.10, '2021-05-28 16:39:38', 'NG', 0, 'RI247', 100.00, 1, 'Number', 0.00),
(182, 'BIL149', 'House on the Rock', 'House on the Rock', 'Tithes', 0.10, '2021-05-28 16:39:38', 'NG', 0, 'RI248', 100.00, 1, 'Number', 0.00),
(183, 'BIL149', 'House on the Rock', 'House on the Rock', 'Building Offerings', 0.10, '2021-05-28 16:39:38', 'NG', 0, 'RI249', 100.00, 1, 'Number', 0.00),
(184, 'BIL150', 'RCCG Covenant Partners', 'RCCG Covenant Partners', 'Covenant Partners', 0.10, '2021-05-28 16:39:40', 'NG', 0, 'RI250', 100.00, 1, 'Number', 0.00),
(185, 'BIL151', 'Salvation Ministries', 'Salvation Ministries', 'Offerings', 0.10, '2021-05-28 16:39:42', 'NG', 0, 'RI251', 100.00, 1, 'Number', 0.00),
(186, 'BIL152', 'WINNERS CHAPEL', 'WINNERS CHAPEL', 'Worship Offering', 0.10, '2021-05-28 16:39:44', 'NG', 0, 'RI252', 100.00, 1, 'Number', 0.00),
(187, 'BIL152', 'WINNERS CHAPEL', 'WINNERS CHAPEL', 'Sacrificial Offering', 0.10, '2021-05-28 16:39:44', 'NG', 0, 'RI253', 100.00, 1, 'Number', 0.00),
(188, 'BIL152', 'WINNERS CHAPEL', 'WINNERS CHAPEL', 'Tithes', 0.10, '2021-05-28 16:39:44', 'NG', 0, 'RI254', 100.00, 1, 'Number', 0.00),
(189, 'BIL118', 'BEDC Prepaid Payment', 'BEDC Prepaid Payment', 'BENIN DISCO ELECTRICITY BILLS (Prepaid)', 0.30, '2023-02-17 17:08:16', 'NG', 0, 'UB160', 0.00, 1, 'Meter Number', 0.00),
(190, 'BIL118', 'BEDC Postpaid Payment', 'BEDC Postpaid Payment', 'BENIN DISCO ELECTRICITY BILLS (Postpaid)', 0.30, '2023-02-17 17:08:17', 'NG', 0, 'UB161', 0.00, 1, 'Meter Number', 0.00),
(191, NULL, 'GOTV - JOLLI', NULL, 'GOTV - JOLLI', 0.00, '2023-09-22 00:00:00', NULL, 0, NULL, 0.00, 0, NULL, 0.00),
(192, NULL, 'CARLA ROBINSON', NULL, 'CARLA ROBINSON', 0.00, '2024-02-22 00:00:00', NULL, 0, NULL, 0.00, 0, NULL, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `id` bigint(50) NOT NULL,
  `headline` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `details` longtext DEFAULT NULL,
  `category` varchar(200) DEFAULT NULL,
  `coverimage` varchar(200) DEFAULT NULL,
  `tag` text DEFAULT NULL,
  `postedby` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`id`, `headline`, `description`, `details`, `category`, `coverimage`, `tag`, `postedby`, `created_at`, `updated_at`) VALUES
(104, 'No, smartphones won\'t make you lazy. New study says device can improve memory skills - Economic Times', 'The researchers developed a memory task to be played on digital devices.', '<p><span style=\"color: rgb(33, 37, 41);\">A new native Apple Silicon Microsoft Teams update is rolling out Microsoft Teams on Mac. Image: Microsoft Microsoft has created a native version of its Microsoft Teams client for Macs with M1</span></p><p><span style=\"color: rgb(33, 37, 41);\"><br></span></p><p><iframe frameborder=\"0\" src=\"//www.youtube.com/embed/n69ODVIZgrw\" width=\"640\" height=\"360\" class=\"note-video-clip\"></iframe><span style=\"color: rgb(33, 37, 41);\"><br></span><br></p>', 'Health', '230101081704.jpg', 'The Times of India', 'Admin', NULL, NULL),
(105, 'testing blog page', 'we are trying to test the blog pag to maximize views', '<p>@ChristopherMilne nope, if, your summernote somehow re-initiated (in my case, my original has height), it is actually because somehow your summernote(\"code\") function is run before your original initiate code (maybe you put your summernote(\"code\") function in another function and accidentally call it before your original initiate code)<br></p>', 'blog', '105_blog.jpg', NULL, NULL, '2023-02-24 23:21:19', '2023-02-24 23:28:01'),
(106, 'testing blog page two', 'we are trying to test the blog pag to maximize views', '<p>This is quite inefficient as the list is actually very long. The text added is exactly the value I see on the HTML so there\'s no need to type it twice right?<br></p>', 'blog', '106_blog.jpg', NULL, NULL, '2023-02-24 23:29:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `blog_section`
--

CREATE TABLE `blog_section` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `heading` varchar(100) DEFAULT NULL,
  `subheading` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `blog_section`
--

INSERT INTO `blog_section` (`id`, `title`, `heading`, `subheading`, `created_at`, `updated_at`) VALUES
(1, 'BLOG', 'get our latest news update', 'This is quite inefficient as the list is actually very long. The text added is exactly the value I see on the HTML so there\'s no need to type it twice right?', '2023-02-24 23:30:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) NOT NULL,
  `country` int(11) DEFAULT NULL,
  `state` int(11) DEFAULT NULL,
  `lga` int(11) DEFAULT NULL,
  `city` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `country`, `state`, `lga`, `city`) VALUES
(2, 147, 2, 1, 'AUCHI'),
(3, 147, 2, 1, 'SABO'),
(4, 147, 2, 1, 'JATTU'),
(5, 147, 2, 1, 'AGBEDE'),
(6, 147, 2, 1, 'AVIELE'),
(7, 147, 2, 1, 'IYAKPI'),
(8, 147, 2, 1, 'IGBO SHADE'),
(9, 147, 2, NULL, 'UNEME'),
(10, 147, 1, NULL, 'WUSE'),
(11, 147, 1, NULL, 'TUNDU WADA'),
(12, 147, 1, NULL, 'ZONE 3'),
(13, 218, 41, NULL, 'LOWELL'),
(14, 218, 42, NULL, ' MACON'),
(15, 218, 43, NULL, 'DENVER'),
(16, 218, 44, NULL, 'READING');

-- --------------------------------------------------------

--
-- Table structure for table `company_accounts`
--

CREATE TABLE `company_accounts` (
  `id` int(11) NOT NULL,
  `account_name` varchar(100) DEFAULT NULL,
  `account_number` varchar(100) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `default_account` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `company_accounts`
--

INSERT INTO `company_accounts` (`id`, `account_name`, `account_number`, `bank_name`, `status`, `default_account`) VALUES
(1, 'WALLET MONI', '1234567890', 'WALLET MONI', 1, 0),
(2, 'ABC Financial Bank Plc', '2121212121', 'GTBank', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` tinyint(4) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `heading` varchar(200) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `phone` varchar(200) DEFAULT NULL,
  `office_hours` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `title`, `heading`, `address`, `email`, `phone`, `office_hours`, `created_at`, `updated_at`) VALUES
(1, 'Contact Us', 'Get in touch for any kind of help and informations', '1601 Vine Street Suite 101 Los Angeles, CA 90028', 'support@abcfinbk.com', '+1 (213) 444-3467', 'Mon - Fri: 08:00 - 17:00', NULL, '2024-03-07 15:02:21');

-- --------------------------------------------------------

--
-- Table structure for table `cookie`
--

CREATE TABLE `cookie` (
  `id` int(11) NOT NULL,
  `policy_link` varchar(100) DEFAULT NULL,
  `cookie_text` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cookie`
--

INSERT INTO `cookie` (`id`, `policy_link`, `cookie_text`, `status`) VALUES
(1, './policy', '<p>We may use cookies or any other tracking technologies when you visit our website, including any other media form, mobile website, or mobile application related or connected to help customize the Site and improve your experience.<br></p>', 1);

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` int(11) NOT NULL,
  `country` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `country`) VALUES
(1, 'Afghanistan'),
(2, 'Albania'),
(3, 'American Samoa'),
(4, 'Andorra'),
(5, 'Angola'),
(6, 'Anguilla'),
(7, 'Antigua and Barbuda'),
(8, 'Argentina'),
(9, 'Armenia'),
(10, 'Aruba'),
(11, 'Austria'),
(12, 'Azerbaijan'),
(13, 'Bahamas'),
(14, 'Bahrain'),
(15, 'Bangladesh'),
(16, 'Barbados'),
(17, 'Belarus'),
(18, 'Belgium'),
(19, 'Belize'),
(20, 'Benin'),
(21, 'Bermuda'),
(22, 'Bhutan'),
(23, 'Bolivia'),
(24, 'Bosnia and Herzegorina'),
(25, 'Botswana'),
(26, 'Brazil'),
(27, 'British India Ocean Territory'),
(28, 'British Virgin Islands'),
(29, 'Brunei'),
(30, 'Bulgaria'),
(31, 'Burkina Faso'),
(32, 'Burma-Myanmar'),
(33, 'Burundi'),
(34, 'Cambodja'),
(35, 'Cameroon'),
(36, 'Canada'),
(37, 'Cape Verde'),
(38, 'Cayman Islands'),
(39, 'Central African Republic'),
(40, 'Chad'),
(41, 'Chile'),
(42, 'China'),
(43, 'Christmas Island'),
(44, 'Colombia'),
(45, 'Comoros'),
(46, 'Congo'),
(47, 'Congo, the Democratic Republic'),
(48, 'Cook Islands'),
(49, 'Costa Rica'),
(50, 'Croatia'),
(51, 'Cuba'),
(52, 'Curacao'),
(53, 'Cyprus'),
(54, 'Czech Republic'),
(55, 'Denmark'),
(56, 'Djibouti'),
(57, 'Dominica'),
(58, 'Dominican Republic'),
(59, 'East Timor'),
(60, 'Ecuador'),
(61, 'Egypt'),
(62, 'El Salvador'),
(63, 'Equatorial Guinea'),
(64, 'Eritrea'),
(65, 'Estonia'),
(66, 'Ethiopia'),
(67, 'Faroe Islands'),
(68, 'Fiji'),
(69, 'Finland'),
(70, 'Flakland Islands'),
(71, 'France'),
(72, 'French Guiana'),
(73, 'French Polynesia'),
(74, 'Gabon'),
(75, 'Gambia'),
(76, 'Georgia'),
(77, 'Germany'),
(78, 'Ghana'),
(79, 'Gibraltar'),
(80, 'Greece'),
(81, 'Greenland'),
(82, 'Grenada'),
(83, 'Guadeloupe'),
(84, 'Guam'),
(85, 'Guatemala'),
(86, 'Guinea-Bissau'),
(87, 'Guyana'),
(88, 'Haiti'),
(89, 'Honduras'),
(90, 'Hong Kong'),
(91, 'Hungary'),
(92, 'Iceland'),
(93, 'India'),
(94, 'Indonesia'),
(95, 'Iran'),
(96, 'Iraq'),
(97, 'Ireland'),
(98, 'Israel'),
(99, 'Italy'),
(100, 'Ivory Coast'),
(101, 'Jamaica'),
(102, 'Japan'),
(103, 'Jordan'),
(104, 'Kazakhstan'),
(105, 'Kenya'),
(106, 'Kiribati'),
(107, 'Kuwait'),
(108, 'Kyrgyzstan'),
(109, 'Laos'),
(110, 'Latvia'),
(111, 'Lebanon'),
(112, 'Lesotho'),
(113, 'Liberia'),
(114, 'Libya'),
(115, 'Liechtenstein'),
(116, 'Lithuania'),
(117, 'Luxembourg'),
(118, 'Macau'),
(119, 'Macedonia'),
(120, 'Madagascar'),
(121, 'Malawi'),
(122, 'Malaysia'),
(123, 'Maldives'),
(124, 'Mali'),
(125, 'Malta'),
(126, 'Marshall Islands'),
(127, 'Martinique'),
(128, 'Mauritania'),
(129, 'Mauritius'),
(130, 'Mayotte'),
(131, 'Mexico'),
(132, 'Moldova'),
(133, 'Monaco'),
(134, 'Mongolia'),
(135, 'Montenegro'),
(136, 'Montserrat'),
(137, 'Morocco'),
(138, 'Mozambique'),
(139, 'Namibia'),
(140, 'Nauru'),
(141, 'Nepal'),
(142, 'Netherlands'),
(143, 'New Caledonia'),
(144, 'New Zealand'),
(145, 'Nicaragua'),
(146, 'Niger'),
(147, 'Nigeria'),
(148, 'Niue'),
(149, 'Norfolk Island'),
(150, 'North Korea'),
(151, 'Northern Mariana Islands'),
(152, 'Norway'),
(153, 'Oman'),
(154, 'Pakistan'),
(155, 'Palau'),
(156, 'Palestine'),
(157, 'Panama'),
(158, 'Papua New Guinea'),
(159, 'Paraguay'),
(160, 'Peru'),
(161, 'Philippines'),
(162, 'Poland'),
(163, 'Portugal'),
(164, 'Puerto Rico'),
(165, 'Qatar'),
(166, 'Reunion'),
(167, 'Romania'),
(168, 'Russia'),
(169, 'Rwanda'),
(170, 'Saint Helena'),
(171, 'Saint Kitts and Nevis'),
(172, 'Saint Lucia'),
(173, 'Saint Martin'),
(174, 'Saint Pierre and Miquelon'),
(175, 'Saint Vincent and Grenadines'),
(176, 'Samoa'),
(177, 'San Marino'),
(178, 'Sao Tome and Principe'),
(179, 'Saudi Arabia'),
(180, 'Senegal'),
(181, 'Serbia'),
(182, 'Seychelles'),
(183, 'Sierra Leone'),
(184, 'Singapore'),
(185, 'Slovakia'),
(186, 'Slovenia'),
(187, 'Solomon Islands'),
(188, 'Somalia'),
(189, 'South Africa'),
(190, 'South Korea'),
(191, 'South Sudan'),
(192, 'Spain'),
(193, 'Sri Lanka'),
(194, 'Sudan'),
(195, 'Suriname'),
(196, 'Swaziland'),
(197, 'Sweden'),
(198, 'Switzerland'),
(199, 'Syria'),
(200, 'Taiwan'),
(201, 'Tajikistan'),
(202, 'Tanzania'),
(203, 'Thailand'),
(204, 'Togo'),
(205, 'Tokelau'),
(206, 'Tonga'),
(207, 'Trinidad and Tobago'),
(208, 'Tunisia'),
(209, 'Turkey'),
(210, 'Turkmenistan'),
(211, 'Turks and Caicos Islands'),
(212, 'Tuvalu'),
(213, 'Uganda'),
(214, 'Ukraine'),
(215, 'Uniguay'),
(216, 'United Arab Emirates'),
(217, 'United Kingdom'),
(218, 'United States'),
(219, 'Uzbekistan'),
(220, 'Vanuatu'),
(221, 'Venezuela'),
(222, 'Vietnam'),
(223, 'Virgin Islands'),
(224, 'Wallis and Futuna'),
(225, 'Yemen'),
(226, 'Zambia'),
(227, 'Zimbabwe');

-- --------------------------------------------------------

--
-- Table structure for table `creditcards`
--

CREATE TABLE `creditcards` (
  `id` bigint(50) NOT NULL,
  `cardType` varchar(100) DEFAULT NULL,
  `expiryDate` varchar(20) DEFAULT NULL,
  `accountName` varchar(100) DEFAULT NULL,
  `accountNumber` varchar(100) DEFAULT NULL,
  `cardNumber` varchar(20) DEFAULT NULL,
  `cvv` varchar(50) DEFAULT NULL,
  `lightcolor` varchar(100) DEFAULT NULL,
  `darkcolor` varchar(100) DEFAULT NULL,
  `logo` text DEFAULT NULL,
  `card_bg` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=PENDING\r\n1=APPROVED\r\n2=REJECTED\r\n3=BLOCKED'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `creditcards`
--

INSERT INTO `creditcards` (`id`, `cardType`, `expiryDate`, `accountName`, `accountNumber`, `cardNumber`, `cvv`, `lightcolor`, `darkcolor`, `logo`, `card_bg`, `status`) VALUES
(22, 'MASTER', '12/28', 'TOP ADMIN', '1010101010', '5295 0330 0733 2100', '123', 'lightblue', 'lightbluedark', '<svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" width=\"482.51\" height=\"374\" viewBox=\"0 0 482.51 374\"> <title>mastercard</title> <g> <path d=\"M220.13,421.67V396.82c0-9.53-5.8-15.74-15.32-15.74-5,0-10.35,1.66-14.08,7-2.9-4.56-7-7-13.25-7a14.07,14.07,0,0,0-12,5.8v-5h-7.87v39.76h7.87V398.89c0-7,4.14-10.35,9.94-10.35s9.11,3.73,9.11,10.35v22.78h7.87V398.89c0-7,4.14-10.35,9.94-10.35s9.11,3.73,9.11,10.35v22.78Zm129.22-39.35h-14.5v-12H327v12h-8.28v7H327V408c0,9.11,3.31,14.5,13.25,14.5A23.17,23.17,0,0,0,351,419.6l-2.49-7a13.63,13.63,0,0,1-7.46,2.07c-4.14,0-6.21-2.49-6.21-6.63V389h14.5v-6.63Zm73.72-1.24a12.39,12.39,0,0,0-10.77,5.8v-5h-7.87v39.76h7.87V399.31c0-6.63,3.31-10.77,8.7-10.77a24.24,24.24,0,0,1,5.38.83l2.49-7.46a28,28,0,0,0-5.8-.83Zm-111.41,4.14c-4.14-2.9-9.94-4.14-16.15-4.14-9.94,0-16.15,4.56-16.15,12.43,0,6.63,4.56,10.35,13.25,11.6l4.14.41c4.56.83,7.46,2.49,7.46,4.56,0,2.9-3.31,5-9.53,5a21.84,21.84,0,0,1-13.25-4.14l-4.14,6.21c5.8,4.14,12.84,5,17,5,11.6,0,17.81-5.38,17.81-12.84,0-7-5-10.35-13.67-11.6l-4.14-.41c-3.73-.41-7-1.66-7-4.14,0-2.9,3.31-5,7.87-5,5,0,9.94,2.07,12.43,3.31Zm120.11,16.57c0,12,7.87,20.71,20.71,20.71,5.8,0,9.94-1.24,14.08-4.56l-4.14-6.21a16.74,16.74,0,0,1-10.35,3.73c-7,0-12.43-5.38-12.43-13.25S445,389,452.07,389a16.74,16.74,0,0,1,10.35,3.73l4.14-6.21c-4.14-3.31-8.28-4.56-14.08-4.56-12.43-.83-20.71,7.87-20.71,19.88h0Zm-55.5-20.71c-11.6,0-19.47,8.28-19.47,20.71s8.28,20.71,20.29,20.71a25.33,25.33,0,0,0,16.15-5.38l-4.14-5.8a19.79,19.79,0,0,1-11.6,4.14c-5.38,0-11.18-3.31-12-10.35h29.41v-3.31c0-12.43-7.46-20.71-18.64-20.71h0Zm-.41,7.46c5.8,0,9.94,3.73,10.35,9.94H364.68c1.24-5.8,5-9.94,11.18-9.94ZM268.59,401.79V381.91h-7.87v5c-2.9-3.73-7-5.8-12.84-5.8-11.18,0-19.47,8.7-19.47,20.71s8.28,20.71,19.47,20.71c5.8,0,9.94-2.07,12.84-5.8v5h7.87V401.79Zm-31.89,0c0-7.46,4.56-13.25,12.43-13.25,7.46,0,12,5.8,12,13.25,0,7.87-5,13.25-12,13.25-7.87.41-12.43-5.8-12.43-13.25Zm306.08-20.71a12.39,12.39,0,0,0-10.77,5.8v-5h-7.87v39.76H532V399.31c0-6.63,3.31-10.77,8.7-10.77a24.24,24.24,0,0,1,5.38.83l2.49-7.46a28,28,0,0,0-5.8-.83Zm-30.65,20.71V381.91h-7.87v5c-2.9-3.73-7-5.8-12.84-5.8-11.18,0-19.47,8.7-19.47,20.71s8.28,20.71,19.47,20.71c5.8,0,9.94-2.07,12.84-5.8v5h7.87V401.79Zm-31.89,0c0-7.46,4.56-13.25,12.43-13.25,7.46,0,12,5.8,12,13.25,0,7.87-5,13.25-12,13.25-7.87.41-12.43-5.8-12.43-13.25Zm111.83,0V366.17h-7.87v20.71c-2.9-3.73-7-5.8-12.84-5.8-11.18,0-19.47,8.7-19.47,20.71s8.28,20.71,19.47,20.71c5.8,0,9.94-2.07,12.84-5.8v5h7.87V401.79Zm-31.89,0c0-7.46,4.56-13.25,12.43-13.25,7.46,0,12,5.8,12,13.25,0,7.87-5,13.25-12,13.25C564.73,415.46,560.17,409.25,560.17,401.79Z\" transform=\"translate(-132.74 -48.5)\"/> <g> <rect x=\"169.81\" y=\"31.89\" width=\"143.72\" height=\"234.42\" fill=\"#ff5f00\"/> <path d=\"M317.05,197.6A149.5,149.5,0,0,1,373.79,80.39a149.1,149.1,0,1,0,0,234.42A149.5,149.5,0,0,1,317.05,197.6Z\" transform=\"translate(-132.74 -48.5)\" fill=\"#eb001b\"/> <path d=\"M615.26,197.6a148.95,148.95,0,0,1-241,117.21,149.43,149.43,0,0,0,0-234.42,148.95,148.95,0,0,1,241,117.21Z\" transform=\"translate(-132.74 -48.5)\" fill=\"#f79e1b\"/> </g> </g></svg>', NULL, 1),
(23, 'DISCOVER', '07/26', 'PARRES MIA', '1111111111', '6011 9201 2849 0239', '897', 'purple', 'purpledark', '<svg version=\"1.1\" id=\"Layer_1\" xmlns:sketch=\"http://www.bohemiancoding.com/sketch/ns\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" x=\"0px\" y=\"0px\" width=\"780px\" height=\"501px\" viewBox=\"0 0 780 501\" enable-background=\"new 0 0 780 501\" xml:space=\"preserve\"><title>discover</title><desc>Created with Sketch.</desc><g id=\"Page-1\" sketch:type=\"MSPage\"><g id=\"discover\" sketch:type=\"MSLayerGroup\"><path fill=\"#F47216\" d=\"M409.412,197.758c30.938,0,56.02,23.58,56.02,52.709v0.033c0,29.129-25.082,52.742-56.02,52.742c-30.941,0-56.022-23.613-56.022-52.742v-0.033C353.39,221.338,378.471,197.758,409.412,197.758L409.412,197.758z\"/><path d=\"M321.433,198.438c8.836,0,16.247,1.785,25.269,6.09v22.752c-8.544-7.863-15.955-11.154-25.757-11.154c-19.265,0-34.413,15.015-34.413,34.051c0,20.074,14.681,34.195,35.368,34.195c9.313,0,16.586-3.12,24.802-10.856v22.764c-9.343,4.141-16.912,5.775-25.757,5.775c-31.277,0-55.581-22.597-55.581-51.737C265.363,221.49,290.314,198.438,321.433,198.438L321.433,198.438z\"/><path d=\"M224.32,199.064c11.546,0,22.109,3.721,30.942,10.994l-10.748,13.248c-5.351-5.646-10.411-8.027-16.563-8.027c-8.854,0-15.301,4.745-15.301,10.988c0,5.354,3.618,8.188,15.944,12.482c23.364,8.043,30.289,15.176,30.289,30.926c0,19.193-14.976,32.554-36.319,32.554c-15.631,0-26.993-5.795-36.457-18.871l13.268-12.031c4.73,8.609,12.622,13.223,22.42,13.223c9.163,0,15.947-5.951,15.947-13.984c0-4.164-2.056-7.733-6.158-10.258c-2.066-1.195-6.158-2.977-14.199-5.646c-19.292-6.538-25.91-13.527-25.91-27.186C191.474,211.25,205.688,199.064,224.32,199.064L224.32,199.064z\"/><polygon points=\"459.043,200.793 481.479,200.793 509.563,267.385 538.01,200.793 560.276,200.793 514.783,302.479 503.729,302.479 \"/><polygon points=\"157.83,200.945 178.371,200.945 178.371,300.088 157.83,300.088 \"/><polygon points=\"569.563,200.945 627.815,200.945 627.815,217.744 590.09,217.744 590.09,239.75 626.426,239.75 626.426,256.541 590.09,256.541 590.09,283.303 627.815,283.303 627.815,300.088 569.563,300.088 \"/><path d=\"M685.156,258.322c15.471-2.965,23.984-12.926,23.984-28.105c0-18.562-13.576-29.271-37.266-29.271H641.42v99.143h20.516V260.26h2.68l28.43,39.828h25.26L685.156,258.322z M667.938,246.586h-6.002v-30.025h6.326c12.791,0,19.744,5.049,19.744,14.697C688.008,241.224,681.055,246.586,667.938,246.586z\"/><path d=\"M91.845,200.945H61.696v99.143h29.992c15.946,0,27.465-3.543,37.573-11.445c12.014-9.36,19.117-23.467,19.117-38.057C148.379,221.327,125.157,200.945,91.845,200.945z M115.842,275.424c-6.454,5.484-14.837,7.879-28.108,7.879H82.22v-65.559h5.513c13.271,0,21.323,2.238,28.108,8.018c7.104,5.956,11.377,15.183,11.377,24.682C127.219,259.957,122.945,269.468,115.842,275.424z\"/></g></g></svg>', 'card/bg2.jpg', 1),
(24, 'VISA', '07/26', 'LAWRENCE GIBSON', '9869849912', '4096 9583 1080 4720', '897', 'lime', 'limedark', '<svg version=\"1.1\" id=\"Layer_1\" xmlns:sketch=\"http://www.bohemiancoding.com/sketch/ns\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" x=\"0px\" y=\"0px\" width=\"750px\" height=\"471px\" viewBox=\"0 0 750 471\" enable-background=\"new 0 0 750 471\" xml:space=\"preserve\"><title>Slice 1</title><desc>Created with Sketch.</desc><g id=\"visa\" sketch:type=\"MSLayerGroup\"><path id=\"Shape\" sketch:type=\"MSShapeGroup\" fill=\"#0E4595\" d=\"M278.198,334.228l33.36-195.763h53.358l-33.384,195.763H278.198L278.198,334.228z\"/><path id=\"path13\" sketch:type=\"MSShapeGroup\" fill=\"#0E4595\" d=\"M524.307,142.687c-10.57-3.966-27.135-8.222-47.822-8.222c-52.725,0-89.863,26.551-90.18,64.604c-0.297,28.129,26.514,43.821,46.754,53.185c20.77,9.597,27.752,15.716,27.652,24.283c-0.133,13.123-16.586,19.116-31.924,19.116c-21.355,0-32.701-2.967-50.225-10.274l-6.877-3.112l-7.488,43.823c12.463,5.466,35.508,10.199,59.438,10.445c56.09,0,92.502-26.248,92.916-66.884c0.199-22.27-14.016-39.216-44.801-53.188c-18.65-9.056-30.072-15.099-29.951-24.269c0-8.137,9.668-16.838,30.559-16.838c17.447-0.271,30.088,3.534,39.936,7.5l4.781,2.259L524.307,142.687\"/><path id=\"Path\" sketch:type=\"MSShapeGroup\" fill=\"#0E4595\" d=\"M661.615,138.464h-41.23c-12.773,0-22.332,3.486-27.941,16.234l-79.244,179.402h56.031c0,0,9.16-24.121,11.232-29.418c6.123,0,60.555,0.084,68.336,0.084c1.596,6.854,6.492,29.334,6.492,29.334h49.512L661.615,138.464L661.615,138.464z M596.198,264.872c4.414-11.279,21.26-54.724,21.26-54.724c-0.314,0.521,4.381-11.334,7.074-18.684l3.607,16.878c0,0,10.217,46.729,12.352,56.527h-44.293V264.872L596.198,264.872z\"/><path id=\"path16\" sketch:type=\"MSShapeGroup\" fill=\"#0E4595\" d=\"M232.903,138.464L180.664,271.96l-5.565-27.129c-9.726-31.274-40.025-65.157-73.898-82.12l47.767,171.204l56.455-0.064l84.004-195.386L232.903,138.464\"/><path id=\"path18\" sketch:type=\"MSShapeGroup\" fill=\"#F2AE14\" d=\"M131.92,138.464H45.879l-0.682,4.073c66.939,16.204,111.232,55.363,129.618,102.415l-18.709-89.96C152.877,142.596,143.509,138.896,131.92,138.464\"/></g></svg>', 'card/bg2.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `crypto_currency`
--

CREATE TABLE `crypto_currency` (
  `id` int(11) NOT NULL,
  `crypto_name` varchar(200) NOT NULL,
  `short_code` varchar(100) DEFAULT NULL,
  `wallet_address` text NOT NULL,
  `trans_limit_min` double NOT NULL DEFAULT 100,
  `trans_limit_max` double NOT NULL DEFAULT 10000,
  `with_limit_min` double DEFAULT 1000,
  `with_limit_max` double NOT NULL DEFAULT 20000,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `crypto_currency`
--

INSERT INTO `crypto_currency` (`id`, `crypto_name`, `short_code`, `wallet_address`, `trans_limit_min`, `trans_limit_max`, `with_limit_min`, `with_limit_max`, `created_at`) VALUES
(1, 'Bitcoin', 'BTC', '1E977gLAfCWSE1CXbgEtgGADA7UqmktSAc', 100, 10000, 1000, 20000, '2021-10-08 11:05:42'),
(48, 'Ethereum', 'ETH', '1E977gLAfCWSE1CXbgEtgGADA7UqmktSAc', 10, 100, 15000, 250000, '2024-05-14 10:47:14');

-- --------------------------------------------------------

--
-- Table structure for table `crypto_deposits`
--

CREATE TABLE `crypto_deposits` (
  `id` bigint(20) NOT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `refno` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `amount` double NOT NULL DEFAULT 0,
  `crypto_price` double NOT NULL DEFAULT 0,
  `crypto_amount` double NOT NULL DEFAULT 0,
  `wallet_address` text DEFAULT NULL,
  `crypto_id` int(11) DEFAULT NULL,
  `crypto_status` int(15) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `crypto_deposits`
--

INSERT INTO `crypto_deposits` (`id`, `userid`, `refno`, `image`, `amount`, `crypto_price`, `crypto_amount`, `wallet_address`, `crypto_id`, `crypto_status`, `created_at`) VALUES
(3, '1111111111', 'BTC/412134114-0524', '1715517673Flsc_1.jpg', 1000, 0, 0, '1E977gLAfCWSE1CXbgEtgGADA7UqmktSAc', 1, 3, '2024-05-12 13:41:14'),
(4, '1111111111', 'BTC/412134932-0524', '1715518172Flsc_1.jpg', 1000, 0, 0, '1E977gLAfCWSE1CXbgEtgGADA7UqmktSAc', 1, 0, '2024-05-12 13:49:32'),
(5, '1111111111', 'BTC/412135032-0524', '1715518232Flsc_1.jpg', 1000, 0, 0, '1E977gLAfCWSE1CXbgEtgGADA7UqmktSAc', 1, 1, '2024-05-12 13:50:32'),
(6, '1111111111', 'BTC/412135524-0524', '1715518524Flsc_1.jpg', 1000, 0, 0, '1E977gLAfCWSE1CXbgEtgGADA7UqmktSAc', 1, 2, '2024-05-12 13:55:24');

-- --------------------------------------------------------

--
-- Table structure for table `crypto_withdrawals`
--

CREATE TABLE `crypto_withdrawals` (
  `id` bigint(20) NOT NULL,
  `refno` varchar(100) DEFAULT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `amount` double NOT NULL DEFAULT 0,
  `crypto_price` double NOT NULL DEFAULT 0,
  `crypto_amount` double NOT NULL DEFAULT 0,
  `withdraw_method` varchar(100) DEFAULT NULL,
  `wallet_address` text DEFAULT NULL,
  `withdraw_code` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=PENDING\r\n1=COMPLETED\r\n2=ON HOLD\r\n3=CANCELED\r\n10=PENDING TRANSFER',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `crypto_withdrawals`
--

INSERT INTO `crypto_withdrawals` (`id`, `refno`, `userid`, `amount`, `crypto_price`, `crypto_amount`, `withdraw_method`, `wallet_address`, `withdraw_code`, `description`, `status`, `created_at`) VALUES
(1, 'BTC/412190423-0524', '1111111111', 1000, 61625, 0.016227180527383367, '1', 'dfgdfgfdgdfg', '643818', 'dsfsdfd', 10, '2024-05-12 19:04:23'),
(2, 'BTC/413104028-0524', '1111111111', 1000, 63158, 0.015833306944488427, '1', 'dfgdfgfdgdfg', '516914', 'dfsfsdf', 10, '2024-05-13 10:40:28'),
(3, 'BTC/413104238-0524', '1111111111', 1000, 63158, 0.015833306944488427, '1', 'dfgdfgfdgdfg', '278981', 'sddsfsd', 10, '2024-05-13 10:42:38'),
(4, 'BTC/413104351-0524', '1111111111', 1000, 63158, 0.015833306944488427, '1', 'dfgdfgfdgdfg', '495780', 'xcvvcxv', 10, '2024-05-13 10:43:51'),
(5, 'BTC/413104448-0524', '1111111111', 1000, 63158, 0.015833306944488427, '1', 'dfgdfgfdgdfg', '535836', 'cxvx', 10, '2024-05-13 10:44:48'),
(6, 'BTC/413104547-0524', '1111111111', 1000, 63158, 0.015833306944488427, '1', 'dfgdfgfdgdfg', '039274', 'hvhfghg', 10, '2024-05-13 10:45:47'),
(7, 'BTC/413104631-0524', '1111111111', 1000, 63158, 0.015833306944488427, '1', 'dfgdfgfdgdfg', '548237', 'sdrsere', 10, '2024-05-13 10:46:31'),
(8, 'BTC/413105613-0524', '1111111111', 1000, 63025, 0.01586671955573185, '1', 'dfgdfgfdgdfg', '743623', 'fgdfgfd', 1, '2024-05-13 10:56:13'),
(9, 'BTC/414171711-0524', '1111111111', 1000, 61572, 0.016241148574027156, '1', '1E977gLAfCWSE1CXbgEtgGADA7UqmktSAc', '261859', 'fgfdgfdgdfg', 1, '2024-05-14 17:17:11');

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `id` int(11) NOT NULL,
  `currency_country` varchar(100) DEFAULT NULL,
  `currency_code` varchar(10) DEFAULT NULL,
  `currency_symbol` varchar(10) DEFAULT NULL,
  `currency_type` int(11) NOT NULL DEFAULT 1 COMMENT '1=>FIAT\r\n2=>CRYPTO',
  `rate` decimal(20,8) NOT NULL DEFAULT 0.00000000 COMMENT 'RATE TO 1 USD',
  `is_default` int(11) NOT NULL DEFAULT 0,
  `active` int(11) NOT NULL DEFAULT 0 COMMENT '0=>INACTIVE\r\n1=>ACTIVE',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`id`, `currency_country`, `currency_code`, `currency_symbol`, `currency_type`, `rate`, `is_default`, `active`, `created_at`, `updated_at`) VALUES
(1, '218', 'USD', '$', 1, 1.00000000, 1, 1, '2023-02-26 00:01:15', '2023-08-18 12:59:37'),
(2, '217', 'EUR', 'â‚¬', 1, 1.09000000, 0, 1, '2023-06-10 18:43:50', '2023-08-08 14:51:16'),
(3, '78', 'GHS', 'â‚µ', 1, 11.30000000, 0, 1, '2023-02-26 00:00:46', '2023-06-10 18:55:33');

-- --------------------------------------------------------

--
-- Table structure for table `deposits`
--

CREATE TABLE `deposits` (
  `id` bigint(20) NOT NULL,
  `refno` varchar(100) DEFAULT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `user_phone` varchar(100) DEFAULT NULL,
  `amount` decimal(20,8) NOT NULL DEFAULT 0.00000000,
  `charges` decimal(28,8) NOT NULL DEFAULT 0.00000000,
  `total_amount` decimal(28,8) NOT NULL DEFAULT 0.00000000,
  `currency` int(11) DEFAULT 0,
  `description` text DEFAULT NULL,
  `status` int(11) DEFAULT 0 COMMENT '0=>PENDING\r\n1=>APPROVED\r\n2=>REJECTED',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `deposits`
--

INSERT INTO `deposits` (`id`, `refno`, `userid`, `user_phone`, `amount`, `charges`, `total_amount`, `currency`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, '000000002024240710052112', '1122112211', '08157712719', 5000.00000000, 0.00000000, 0.00000000, 1, '<strong>USER ID:</strong> 1122112211<br/>\r\n            <strong>User Name:</strong> SAMPLE DEMO<br/>\r\n            <strong>Phone No.:</strong> fullphone<br/>\r\n            <strong>Company A/C:</strong> WALLET MONI | 1234567890', 0, '2024-05-24 10:07:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `email_auth`
--

CREATE TABLE `email_auth` (
  `id` bigint(20) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `zipcode` varchar(20) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `full_phone` varchar(50) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `vcode` varchar(10) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `expired_at` datetime DEFAULT NULL,
  `token` text DEFAULT NULL,
  `status` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `email_auth`
--

INSERT INTO `email_auth` (`id`, `fullname`, `email`, `zipcode`, `phone`, `full_phone`, `password`, `vcode`, `created_at`, `expired_at`, `token`, `status`) VALUES
(10, 'TESTER DEMO', 'mortty4flow@gmail.com', NULL, '+2347064205007', NULL, '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', '796102', '2023-03-09 13:48:08', '2023-03-09 13:58:08', '82bb98a9d7e05ab9c2729a4d00fb218f7ebe64fe294e8ced57690eb3d6c18a13', 0),
(11, 'SULEIMAN HAMIDU', 'sulyhamid@auchipoly.edu.ng', '234', '8057712719', '+2348057712719', '018dc6ab29fce5cad084312b0c17bec0d8e81f5c331bf1bca37a779098c788f8', '495038', '2023-03-13 09:31:50', '2023-03-13 09:41:50', '22be3e082cb85caa084dcdf4750efbf505f939460df6d449cc2a255f95e816e3', 1),
(12, 'SAMPLE ACCOUNT', 'sulydigitax@gmail.com', '234', '7067676767', '+2347067676767', '018dc6ab29fce5cad084312b0c17bec0d8e81f5c331bf1bca37a779098c788f8', '437200', '2023-04-26 11:01:15', '2023-04-26 11:01:15', '7a02c55cbdc145007800e371b914cb22d559fc2c0f0745e003b4d54656d8220c', 1),
(13, 'TOP ADMIN', 'admin@admin.com', '1', '2015551025', '+12015551025', '018dc6ab29fce5cad084312b0c17bec0d8e81f5c331bf1bca37a779098c788f8', '431477', '2023-04-27 09:54:13', '2023-04-27 09:54:13', '985d2938ae873e1f1573bcd4d82f73ae190cfc4386ec662cf6e0b6864776133e', 1),
(14, 'MOMODU JEMILA', 'mortty4flow@gmail.com', '234', '8106366321', '+2348106366321', '018dc6ab29fce5cad084312b0c17bec0d8e81f5c331bf1bca37a779098c788f8', '375102', '2023-10-31 17:03:25', '2023-10-31 17:03:25', '7d75761029f1ff04e4e30e99a29328b8dc2dfccd4adf07e485f0371540ca3cd9', 1),
(15, 'ALEXANDRUS FLORIN', 'florinalexan54@gmail.com', '1', '2134443468', '+12134443468', 'ace1f1451bf0b1ef423a0baebbef0f074d9c7d959ca17d341b06aca6c1f3a19c', '349065', '2023-11-27 15:26:28', '2023-11-27 15:26:28', '04725cd9cc3807c05b29dbe92802f93c7315a2524d4bffc1c1c140dd94aadd2e', 1),
(16, 'EUNJI AREUM KIM', 'eunjilee721@gmail.com', '1', '2562574057', '+12562574057', '17e50ca85b68870d008a4bf0a69dbb9d2bea2b1c6f41a3dfa2b9a4ae8d432b3c', '601754', '2023-12-09 10:09:42', '2023-12-09 10:09:42', '4d01b1e8172e7a6451bd990fb60679911183df19f77df6ef7a3e3a55099513b0', 1),
(17, 'ADAMS RENNIE', 'adamrennie9@gmail.com', '1', '7066666549', '+17066666549', '6c61b2fddb6180a1aa5cc3450235b6446f1ee1a060121237d5b06644da4eb7bf', '195016', '2024-02-02 10:32:37', '2024-02-02 10:32:37', '209e605e8a5e31680b5968ee1f68b4c18a39a9f3f110de854dfab95886e0c6f2', 1),
(18, 'YOON JUNG', 'jameserc808@gmail.com', '1', '8055301947', '+18055301947', '0db933f1f0a29bb7fac8bbc1afdd53e593b25531bab3cd3801ffa41546325fe9', '297669', '2024-02-27 14:42:54', '2024-02-27 14:42:54', '07f9bf333341237d8819c9d9f09f409ee4aff1490fcd02f12a8008e30803de5c', 1),
(19, 'VIRGINIA L MEYER', 'argin651@gmail.com', '1', '8284567639', '+18284567639', '8da17f6d08e88cfc467a6d2214ab1b9eb249f9803307b434a80b250a08b9af4e', '26561', '2024-03-18 09:25:53', '2024-03-18 09:25:53', 'b6f588451ffffee600f35d4e6ada9c51df2404019112d6db0971a02d51407d2b', 1);

-- --------------------------------------------------------

--
-- Table structure for table `email_config`
--

CREATE TABLE `email_config` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `host` varchar(100) DEFAULT NULL,
  `port` varchar(10) DEFAULT NULL,
  `encryption` varchar(10) DEFAULT NULL COMMENT 'SSL\r\nTLS',
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `reply_to_email` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=>DISABLED\r\n1=>DEFAULT/ENABLED',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `email_config`
--

INSERT INTO `email_config` (`id`, `title`, `host`, `port`, `encryption`, `username`, `password`, `reply_to_email`, `status`, `created_at`, `updated_at`) VALUES
(2, 'HORIZONTRUST EQUITY', 'horizontrustequity.com', '465', 'ssl', 'no-reply@horizontrustequity.com', 'Terminal2024#', 'customer@horizontrustequity.com', 1, '2023-02-25 14:36:25', '2024-12-08 16:34:54');

-- --------------------------------------------------------

--
-- Table structure for table `email_sms_templates`
--

CREATE TABLE `email_sms_templates` (
  `id` int(11) NOT NULL,
  `operation_type` int(11) DEFAULT 0,
  `subject` varchar(200) DEFAULT NULL,
  `email_body` text DEFAULT NULL,
  `sms_body` text DEFAULT NULL,
  `email_status` int(11) NOT NULL DEFAULT 0 COMMENT '0=>DISABLED\r\n1=>ENABLED',
  `sms_status` int(11) DEFAULT 0 COMMENT '0=>DISABLED\r\n1=>ENABLED',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `extensions`
--

CREATE TABLE `extensions` (
  `id` int(11) NOT NULL,
  `extension_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(100) DEFAULT NULL,
  `script` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=>DISABLED\r\n1=>ENABLED',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` varchar(200) NOT NULL,
  `answer` text NOT NULL,
  `category` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `created_at`, `updated_at`) VALUES
(1, 'Is Internet banking safe and secured?', '<h5>Yes, please see our page on security</h5><p></p>', 2, '2023-03-06 17:31:38', '2023-11-25 21:45:36'),
(2, 'Can anyone else see my account information?', '<h5>No, but...</h5>\r\n<ul><li>Your information is accessed only with your personal ID and password</li><li>Your actual account number does not appear on Internet Banking screens</li><li>Do NOT give your ID and password to anyone</li><li>Do NOT write your ID and password down.&nbsp; memorize it! <br></li></ul><p></p>', 2, '2023-11-25 21:46:10', NULL),
(3, 'What if Internet Banking goes down or your computer is not working?', '<h5>You may access our 24 Hour Banking</h5><p></p>', 2, '2023-11-25 21:48:56', NULL),
(4, 'How soon do transfers made on Internet banking take place?', '<h5>All transfers are posted on the instantly. <br></h5><p></p>', 2, '2023-11-25 21:50:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `faq_category`
--

CREATE TABLE `faq_category` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `faq_category`
--

INSERT INTO `faq_category` (`id`, `title`) VALUES
(1, 'DEPOSIT'),
(2, 'TRANSFER'),
(3, 'REQUEST');

-- --------------------------------------------------------

--
-- Table structure for table `faq_section`
--

CREATE TABLE `faq_section` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `heading` varchar(100) DEFAULT NULL,
  `subheading` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `faq_section`
--

INSERT INTO `faq_section` (`id`, `title`, `heading`, `subheading`, `created_at`, `updated_at`) VALUES
(1, 'FAQ', 'get our latest news update', 'This is quite inefficient as the list is actually very long. The text added is exactly the value I see on the HTML so there\'s no need to type it twice right?', '2023-02-24 23:30:35', '2023-03-06 17:36:31');

-- --------------------------------------------------------

--
-- Table structure for table `gateways`
--

CREATE TABLE `gateways` (
  `id` int(11) NOT NULL,
  `code` int(11) DEFAULT NULL,
  `alias` varchar(100) DEFAULT NULL,
  `logo` varchar(100) DEFAULT NULL,
  `secretkey` varchar(100) DEFAULT NULL,
  `publickey` varchar(100) DEFAULT NULL,
  `api_key` varchar(100) DEFAULT NULL,
  `salt` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=>DISABLED\r\n1=>ENABLED',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gateways`
--

INSERT INTO `gateways` (`id`, `code`, `alias`, `logo`, `secretkey`, `publickey`, `api_key`, `salt`, `status`, `created_at`, `updated_at`) VALUES
(2, NULL, 'sample gateway', '2_sample_gateway.jpg', 'dfsdfdsfds34324234234dsfdsfsdf', '23423sdsdasd34324sdfsdfdfdgfdgfg', '', '', 1, '2023-02-23 01:54:08', '2023-02-26 20:51:25');

-- --------------------------------------------------------

--
-- Table structure for table `general_settings`
--

CREATE TABLE `general_settings` (
  `id` int(11) NOT NULL,
  `sitename` varchar(100) DEFAULT 'MOBILE WALLET',
  `currency` int(11) NOT NULL DEFAULT 0,
  `sms_notification` int(11) NOT NULL DEFAULT 0,
  `email_notification` int(11) NOT NULL DEFAULT 0,
  `dark_logo` varchar(100) DEFAULT NULL,
  `light_logo` varchar(100) DEFAULT NULL,
  `favicon` varchar(100) DEFAULT NULL,
  `meta_keywords` mediumtext DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `general_settings`
--

INSERT INTO `general_settings` (`id`, `sitename`, `currency`, `sms_notification`, `email_notification`, `dark_logo`, `light_logo`, `favicon`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Horizontrust Equity', 1, 0, 1, 'dark_logo.png', 'light_logo.png', 'favicon.jpg', 'Mobile Banking, Online Banking, Bank in USA, Bank in Saudi, Online banking system', 'Horizontrust Equity: Your trusted partner in secure banking. Explore innovative financial solutions, loans, savings, and investment options tailored to your needs. Banking made simple, safe, and convenient.', '2023-02-23 20:13:06', '2024-12-08 16:43:39');

-- --------------------------------------------------------

--
-- Table structure for table `giftcard`
--

CREATE TABLE `giftcard` (
  `id` bigint(20) NOT NULL,
  `code` varchar(100) DEFAULT NULL,
  `currency` int(11) DEFAULT NULL,
  `amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=UNUSED\r\n1=USED',
  `used_by` varchar(100) DEFAULT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `giftcard`
--

INSERT INTO `giftcard` (`id`, `code`, `currency`, `amount`, `status`, `used_by`, `used_at`, `created_at`, `updated_at`) VALUES
(1, 'HRAW-NJPR-00HV-GSMT', 4, 1000.00, 1, '8057712719', '2023-08-18 00:09:09', '2023-08-18 00:00:31', NULL),
(3, '1AMR-MPX4-FOMZ-83LB', 4, 50000.00, 1, '8057712719', '2023-08-18 11:30:25', '2023-08-18 11:28:55', NULL),
(4, '7ONA-ISPB-SUFH-23W6', 4, 30000.00, 1, '8057712719', '2023-08-18 11:37:39', '2023-08-18 11:36:51', NULL),
(5, '7L5N-CG5V-9YZO-I96R', 4, 5000.00, 1, '8057712719', '2023-08-18 11:40:10', '2023-08-18 11:39:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kyc`
--

CREATE TABLE `kyc` (
  `id` bigint(50) NOT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `identity_means` varchar(100) DEFAULT NULL,
  `identity_no` varchar(100) DEFAULT NULL,
  `front_card` varchar(100) DEFAULT NULL,
  `back_card` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=>PENDING\r\n1=>APPROVED\r\n2=>REJECTED\r\n3=>ON-HOLD',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kyc`
--

INSERT INTO `kyc` (`id`, `userid`, `identity_means`, `identity_no`, `front_card`, `back_card`, `status`, `created_at`) VALUES
(6, '1111111111', 'NATIONAL IDENTITY CARD', '5445-7890-0009', '4_frontview.jpg', '4_backview.jpg', 1, '2023-04-26 11:15:01'),
(7, 'GTB0000002', 'PERMANENT VOTER CARD', '1234-0980-0003-321333', '2_frontview.png', '2_backview.png', 1, '2023-04-26 17:03:39'),
(8, '8057712719', 'INTERNATIONAL PASSPORT', '5445-7890-0009', '3_frontview.png', '3_backview.png', 1, '2023-06-09 17:24:36'),
(9, '1100110011', 'DRIVER LICENSE', '454545454545', '5_frontview.jpg', '5_backview.jpg', 1, '2023-08-07 19:49:48'),
(10, '2121212121', 'INTERNATIONAL PASSPORT', '23123123123123', '6_frontview.jpg', '6_backview.jpg', 1, '2023-10-31 17:11:49');

-- --------------------------------------------------------

--
-- Table structure for table `lga`
--

CREATE TABLE `lga` (
  `id` bigint(20) NOT NULL,
  `country` int(11) DEFAULT NULL,
  `state` int(11) DEFAULT NULL,
  `lga` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `lga`
--

INSERT INTO `lga` (`id`, `country`, `state`, `lga`) VALUES
(1, 147, 1, 'Etsako West');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` bigint(20) NOT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `principal` decimal(20,2) NOT NULL DEFAULT 0.00,
  `rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `rate_type` varchar(100) DEFAULT NULL,
  `interest` decimal(20,2) NOT NULL DEFAULT 0.00,
  `total_payable` decimal(20,2) NOT NULL DEFAULT 0.00,
  `term` int(11) NOT NULL DEFAULT 0,
  `monthly_repayment` decimal(20,2) NOT NULL DEFAULT 0.00,
  `start_month` int(11) NOT NULL DEFAULT 0,
  `start_year` year(4) DEFAULT NULL,
  `release_month` int(11) NOT NULL DEFAULT 0,
  `release_year` year(4) DEFAULT NULL,
  `paid_month` int(11) NOT NULL DEFAULT 0,
  `outstanding_month` int(11) NOT NULL DEFAULT 0,
  `total_paid` decimal(20,2) NOT NULL DEFAULT 0.00,
  `total_outstanding` decimal(20,2) NOT NULL DEFAULT 0.00,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=RUNNING\r\n1=COMPLETED',
  `app_status` int(11) NOT NULL DEFAULT 0 COMMENT '0=PENDING\r\n1=APPROVED\r\n2=REJECTED',
  `month_year` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `userid`, `fullname`, `principal`, `rate`, `rate_type`, `interest`, `total_payable`, `term`, `monthly_repayment`, `start_month`, `start_year`, `release_month`, `release_year`, `paid_month`, `outstanding_month`, `total_paid`, `total_outstanding`, `status`, `app_status`, `month_year`, `created_at`, `updated_at`) VALUES
(1, NULL, 'AIGBIREMONLEN OSAGIE', 20000000.00, 10.00, 'MORTGAGE AMORTIZATION', 418395.55, 20418395.55, 4, 166666.67, 2, '2025', 6, '2025', 0, 4, 0.00, 20418395.55, 0, 0, '02-2025', '2025-02-24 23:46:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `loan_schedules`
--

CREATE TABLE `loan_schedules` (
  `id` bigint(20) NOT NULL,
  `loan_id` bigint(20) DEFAULT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `cmonth` int(11) DEFAULT NULL,
  `cyear` year(4) DEFAULT NULL,
  `principal` decimal(20,2) NOT NULL DEFAULT 0.00,
  `interest` decimal(20,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `payment` decimal(20,2) NOT NULL DEFAULT 0.00,
  `outstanding` decimal(20,2) NOT NULL DEFAULT 0.00,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=UNPAID\r\n1=PAID',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `loan_schedules`
--

INSERT INTO `loan_schedules` (`id`, `loan_id`, `userid`, `cmonth`, `cyear`, `principal`, `interest`, `amount`, `payment`, `outstanding`, `status`, `created_at`, `updated_at`, `created_by`) VALUES
(1, 1, NULL, 2, '2025', 4937932.22, 166666.67, 5104598.89, 5104598.89, 15062067.78, 0, '2025-02-24 23:46:20', NULL, NULL),
(2, 1, NULL, 3, '2025', 4979081.66, 125517.23, 5104598.89, 10209197.78, 10082986.12, 0, '2025-02-24 23:46:20', NULL, NULL),
(3, 1, NULL, 4, '2025', 5020574.01, 84024.88, 5104598.89, 15313796.67, 5062412.11, 0, '2025-02-24 23:46:20', NULL, NULL),
(4, 1, NULL, 5, '2025', 5062412.12, 42186.77, 5104598.89, 20418395.56, 0.00, 0, '2025-02-24 23:46:20', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `loan_types`
--

CREATE TABLE `loan_types` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `rate` float NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `loan_types`
--

INSERT INTO `loan_types` (`id`, `title`, `rate`) VALUES
(1, 'Flat Rate', 10),
(2, 'Fixed Rate', 12),
(3, 'Mortgage Amortization', 10);

-- --------------------------------------------------------

--
-- Table structure for table `mailbox`
--

CREATE TABLE `mailbox` (
  `id` bigint(20) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `email_from` varchar(100) DEFAULT NULL,
  `subject` varchar(250) DEFAULT NULL,
  `message` longtext DEFAULT NULL,
  `fpath` mediumtext DEFAULT NULL,
  `mdatetime` datetime DEFAULT NULL,
  `mread` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mobile_transfer`
--

CREATE TABLE `mobile_transfer` (
  `id` bigint(20) NOT NULL,
  `refno` varchar(50) DEFAULT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `recipient_id` varchar(100) DEFAULT NULL COMMENT 'Email or Phone Number of Recipient',
  `recipient_bank` varchar(100) DEFAULT NULL,
  `recipient_acctno` varchar(50) DEFAULT NULL,
  `recipient_acctname` varchar(100) DEFAULT NULL,
  `amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `charges` decimal(20,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `otp_code` varchar(50) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `mobile_transfer`
--

INSERT INTO `mobile_transfer` (`id`, `refno`, `userid`, `recipient_id`, `recipient_bank`, `recipient_acctno`, `recipient_acctname`, `amount`, `charges`, `description`, `otp_code`, `status`, `created_at`, `updated_at`) VALUES
(1, 'MBP/309161101-1123', '8057712719', '1100110011', NULL, NULL, NULL, 1000.00, 50.00, 'Transfer', '725800', 1, '2023-11-09 16:11:01', '2023-11-10 09:02:08'),
(2, 'MBP/310090339-1123', '8057712719', '1100110011', NULL, NULL, NULL, 2500.00, 125.00, 'tRANSFER', '039756', 1, '2023-11-10 09:03:39', NULL),
(3, 'MBP/310091331-1123', '8057712719', '1100110011', NULL, NULL, NULL, 1000.00, 50.00, 'Transfer', '437109', 1, '2023-11-10 09:13:31', NULL),
(4, 'MBP/310094421-1123', '8057712719', '1100110011', NULL, NULL, NULL, 1500.00, 75.00, 'Transfer', '937627', 1, '2023-11-10 09:44:21', NULL),
(5, 'MBP/310094626-1123', '8057712719', '1100110011', NULL, NULL, NULL, 10000.00, 500.00, 'Transfer', '076399', 1, '2023-11-10 09:46:26', NULL),
(6, 'MBP/423165257-1123', '1111111111', '07064205007', NULL, NULL, NULL, 5000.00, 250.00, 'Transfer', '660733', 1, '2023-11-23 16:52:57', NULL),
(7, 'MBP/527145551-1123', '1100110011', '2134443468', NULL, NULL, NULL, 39000.00, 1950.00, 'Bills payment', '561081', 0, '2023-11-27 15:55:51', NULL),
(8, 'MBP/327145944-1123', '8057712719', '1100110011', NULL, NULL, NULL, 4000.00, 200.00, 'Transfer', '021014', 1, '2023-11-27 15:59:44', NULL),
(9, 'MBP/727150503-1123', '22705596553277', '1100110011', NULL, NULL, NULL, 20000.00, 1000.00, 'Bills Payment', '628816', 1, '2023-11-27 16:05:03', NULL),
(10, 'MBP/702094350-0224', '22705596553277', '013235556141', NULL, NULL, NULL, 400000.00, 20000.00, 'Project Payments', '483297', 0, '2024-02-02 10:43:50', NULL),
(11, 'MBP/702094533-0224', '22705596553277', '013235556141', NULL, NULL, NULL, 400000.00, 20000.00, 'Project Payment', '425382', 1, '2024-02-02 10:45:33', NULL),
(12, 'MBP/702095330-0224', '22705596553277', '013235556141', NULL, NULL, NULL, 500000.00, 25000.00, 'Project Payments', '474908', 1, '2024-02-02 10:53:30', NULL),
(13, 'MBP/702101858-0224', '22705596553277', '013235556141', NULL, NULL, NULL, 350000.00, 17500.00, 'Project payment', '533534', 1, '2024-02-02 11:18:58', NULL),
(14, 'MBP/702103311-0224', '22705596553277', '013235556141', NULL, NULL, NULL, 230000.00, 11500.00, 'Project payment', '750217', 1, '2024-02-02 11:33:11', NULL),
(15, 'MBP/702104306-0224', '22705596553277', '013235556141', NULL, NULL, NULL, 120000.00, 6000.00, 'Project payment', '247072', 1, '2024-02-02 11:43:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `module_settings`
--

CREATE TABLE `module_settings` (
  `id` int(11) NOT NULL,
  `users_role` int(11) NOT NULL DEFAULT 0,
  `module_code` int(11) NOT NULL DEFAULT 0 COMMENT '1=>DEPOSIT\r\n2=>PAYMENT\r\n3=>REQUEST\r\n4=>TRANSFER\r\n5=>WITHDRAWAL',
  `module_alias` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `module_settings`
--

INSERT INTO `module_settings` (`id`, `users_role`, `module_code`, `module_alias`, `status`) VALUES
(1, 10, 1, 'DEPOSIT/ADD MONEY', 1),
(2, 10, 2, 'MAKE PAYMENT', 1),
(3, 10, 3, 'REQUEST MONEY', 1),
(4, 10, 4, 'TRANSFER MONEY', 1),
(5, 10, 5, 'WITHDRAW MONEY', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) NOT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `note_type` int(11) NOT NULL DEFAULT 0 COMMENT '1=>TRANSFER\r\n2=>DEPOSIT\r\n3=>REQUEST\r\n4=>NOTICE',
  `created_at` datetime DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=>UNREAD\r\n1=>READ'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `userid`, `subject`, `description`, `note_type`, `created_at`, `status`) VALUES
(1, '1100110011', '', '', 1, '2023-11-01 10:43:11', 0),
(2, '2121212121', '', '', 2, '2023-11-01 10:43:11', 0),
(3, '8057712719', 'FUND TRANSFER', 'The Sum of 2,100.00 USD was debited from your account (transfer charges inclusive) to 1100110011 | Ref. No.: WTR/309160043-1123 | Charges: USD100.00', 1, '2023-11-09 16:06:38', 0),
(4, '1100110011', 'FUND RECEIVED', 'Your account has been CREDITED with the Sum of USD2,000.00 from SULEIMAN HAMIDU | Ref. No.: WTR/509160637-1123', 2, '2023-11-09 16:06:38', 0),
(5, '8057712719', 'Debit Alert - Mobile Banking', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>SULEIMAN HAMIDU</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********2719</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 1,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/309161101-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>99,925,031.32USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>10-11-2023 09:02:40</td>\r\n                          </tr>\r\n                        </table>', 1, '2023-11-10 09:02:40', 0),
(6, '1100110011', 'Credit Alert - Mobile Banking', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>TOP ADMIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********0011</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 1,000.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/510090240-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>100,256,259.68USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>10-11-2023 09:02:40</td>\r\n                          </tr>\r\n                        </table>', 2, '2023-11-10 09:02:40', 0),
(7, '8057712719', 'Debit Alert - Mobile Banking', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>SULEIMAN HAMIDU</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********2719</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 2,500.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/310090339-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>99,922,406.32USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>10-11-2023 09:08:57</td>\r\n                          </tr>\r\n                        </table>', 1, '2023-11-10 09:08:57', 0),
(8, '1100110011', 'Credit Alert - Mobile Banking', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>TOP ADMIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********0011</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 2,500.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/510090856-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>100,258,834.68USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>10-11-2023 09:08:57</td>\r\n                          </tr>\r\n                        </table>', 2, '2023-11-10 09:08:57', 0),
(9, '8057712719', 'Debit Alert - Mobile Banking', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>SULEIMAN HAMIDU</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********2719</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 1,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/310091331-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>99,921,356.32USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>10-11-2023 09:14:38</td>\r\n                          </tr>\r\n                        </table>', 1, '2023-11-10 09:14:38', 0),
(10, '1100110011', 'Credit Alert - Mobile Banking', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>TOP ADMIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********0011</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 1,000.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/510091438-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>100,259,759.68USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>10-11-2023 09:14:38</td>\r\n                          </tr>\r\n                        </table>', 2, '2023-11-10 09:14:38', 0),
(11, '8057712719', 'Debit Alert - Mobile Banking', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>SULEIMAN HAMIDU</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********2719</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 1,500.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/310094421-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>99,919,781.32USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>10-11-2023 09:44:38</td>\r\n                          </tr>\r\n                        </table>', 1, '2023-11-10 09:44:38', 0),
(12, '1100110011', 'Credit Alert - Mobile Banking', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>TOP ADMIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********0011</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 1,500.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/510094438-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>100,261,284.68USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>10-11-2023 09:44:38</td>\r\n                          </tr>\r\n                        </table>', 2, '2023-11-10 09:44:38', 0),
(13, '8057712719', 'Debit Alert - Mobile Banking', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>SULEIMAN HAMIDU</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********2719</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 10,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/310094626-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>99,909,281.32USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>10-11-2023 09:46:44</td>\r\n                          </tr>\r\n                        </table>', 1, '2023-11-10 09:46:44', 0),
(14, '1100110011', 'Credit Alert - Mobile Banking', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>TOP ADMIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********0011</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 10,000.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/510094644-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>100,271,709.68USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>10-11-2023 09:46:44</td>\r\n                          </tr>\r\n                        </table>', 2, '2023-11-10 09:46:44', 0),
(15, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-11 09:50:51', 0),
(16, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-11 09:51:45', 0),
(17, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-11 09:58:51', 0),
(18, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-11 09:59:49', 0),
(19, '8057712719', 'FUND TRANSFER', 'The Sum of 2,100.00 USD was debited from your account (transfer charges inclusive) to 1100110011 | Ref. No.: WTR/309160027-1123 | Charges: USD100.00', 1, '2023-11-11 10:22:01', 0),
(20, '1100110011', 'FUND RECEIVED', 'Your account has been CREDITED with the Sum of USD2,000.00 from SULEIMAN HAMIDU | Ref. No.: WTR/511102201-1123', 2, '2023-11-11 10:22:01', 0),
(21, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-21 20:18:59', 0),
(22, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-21 20:22:11', 0),
(23, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-21 20:23:59', 0),
(24, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-21 20:26:01', 0),
(25, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-21 20:27:16', 0),
(26, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-21 21:23:50', 0),
(27, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-21 22:19:23', 0),
(28, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-21 22:20:17', 0),
(29, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-21 22:20:31', 0),
(30, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-21 22:20:43', 0),
(31, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-21 22:22:09', 0),
(32, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-21 22:24:08', 0),
(33, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                      <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-21 22:25:51', 0),
(34, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                      <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-21 22:29:31', 0),
(35, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                      <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-21 22:32:31', 0),
(36, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                      <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-21 22:34:49', 0),
(37, '1111111111', 'Debit Alert - Wellspring Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>SAMPLE ACCOUNT</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********1111</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 5,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/423165257-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>100,168,317.34USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>23-11-2023 16:58:30</td>\r\n                          </tr>\r\n                        </table>', 1, '2023-11-23 16:58:30', 1),
(38, '1100110011', 'Credit Alert - Wellspring Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>TOP ADMIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********0011</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 5,000.00 USD from SAMPLE ACCOUNT | Ref. No.: MBP/523165830-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>100,278,459.68USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>23-11-2023 16:58:30</td>\r\n                          </tr>\r\n                        </table>', 2, '2023-11-23 16:58:31', 0),
(39, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-25 15:18:41', 0),
(40, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-25 15:19:36', 0),
(41, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-25 15:20:28', 0),
(42, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-25 15:21:29', 0),
(43, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-25 15:21:47', 0),
(44, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-25 15:24:37', 0),
(45, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-25 15:26:22', 0),
(46, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-25 15:28:19', 0),
(47, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-25 16:14:17', 0),
(48, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-25 16:16:58', 0),
(49, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-25 21:32:40', 0),
(50, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-25 21:40:19', 0),
(51, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-25 21:41:36', 0),
(52, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-25 21:42:34', 0),
(53, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-26 20:40:58', 0),
(54, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-26 20:42:54', 0),
(55, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                      <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-26 20:54:50', 0),
(56, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-26 22:06:21', 0),
(57, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2023-11-26 22:10:42', 0),
(58, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-27 14:59:35', 0),
(59, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-27 14:59:56', 0),
(60, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-27 15:04:40', 0),
(61, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-27 15:05:00', 0),
(62, '1', 'Site Slider Updated', '<strong><h2><u>Site Slider Updated</u></h2></strong><br />\r\n                          <small style=\"font-size: 16px;\">Site Slider has been modified successfully by $username</small>', 4, '2023-11-27 15:18:19', 0),
(63, '1100110011', 'Profile Updated', 'Hi ADMIN, \r\n                          <p>Your Profile Photo has been updated successfully!</p>\r\n                          <p>NOTE: If you did NOT perform this action, kindly reachout to our customercare at support@abcfinbk.com imediately.</p>\r\n                          Thank you for using ABC Financial Services', 4, '2023-11-27 15:53:22', 0),
(64, '8057712719', 'Debit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>SULEIMAN HAMIDU</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********2719</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 4,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/327145944-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>99,905,081.32USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>27-11-2023 15:00:31</td>\r\n                          </tr>\r\n                        </table>', 1, '2023-11-27 16:00:31', 0),
(65, '1100110011', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>TOP ADMIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********0011</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 4,000.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/527150031-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>100,282,409.68USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>27-11-2023 15:00:31</td>\r\n                          </tr>\r\n                        </table>', 2, '2023-11-27 16:00:31', 0),
(66, '22705596553277', 'Debit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ALEXANDRUS FLORIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********3277</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 20,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/727150503-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>2,654,000.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>27-11-2023 15:06:45</td>\r\n                          </tr>\r\n                        </table>', 1, '2023-11-27 16:06:45', 0),
(67, '1100110011', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>TOP ADMIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********0011</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 20,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/527150645-1123</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>100,303,209.68USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>27-11-2023 15:06:45</td>\r\n                          </tr>\r\n                        </table>', 2, '2023-11-27 16:06:45', 0),
(68, '8057712719', 'Money Exchange | ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                  <td>SULEIMAN HAMIDU</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                  <td>***********2719</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                  <td>Your account has been DEBITED with the Sum of 102000 USD to your EUR Account | Ref. No.: EXG/327153542-1123</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                  <td>99,803,081.32 USD</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                  <td>27-11-2023 15:35:42</td>\r\n                </tr>\r\n              </table>', 1, '2023-11-27 16:35:42', 0),
(69, '8057712719', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                  <td>8057712719</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                  <td>***********2719</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                  <td>Your EUR Account has been CREDITED with the Sum of 91,743.12 EUR from your USD Account | Ref. No.: EXG/327153542-1123</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                  <td>99,996,824.44 EUR</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                  <td>27-11-2023 15:35:42</td>\r\n                </tr>\r\n              </table>', 2, '2023-11-27 16:35:42', 0),
(70, '1', 'Transfer Charges', '<strong><h2><u>Transfer Charges</u></h2></strong><br />\r\n                      <small style=\"font-size: 16px;\">Transfer Charges has been modified by $username</small>', 4, '2023-11-27 16:36:09', 0),
(71, '22705596553277', 'Money Exchange | ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                  <td>ALEXANDRUS FLORIN</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                  <td>***********3277</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                  <td>Your account has been DEBITED with the Sum of 85850 USD to your EUR Account | Ref. No.: EXG/727153652-1123</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                  <td>2,568,150.00 USD</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                  <td>27-11-2023 15:36:52</td>\r\n                </tr>\r\n              </table>', 1, '2023-11-27 16:36:52', 0),
(72, '22705596553277', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                  <td>22705596553277</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                  <td>***********3277</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                  <td>Your EUR Account has been CREDITED with the Sum of 77,981.65 EUR from your USD Account | Ref. No.: EXG/727153652-1123</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                  <td>2,731,981.65 EUR</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                  <td>27-11-2023 15:36:52</td>\r\n                </tr>\r\n              </table>', 2, '2023-11-27 16:36:52', 0),
(73, '228055961131298', 'Money Exchange | ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                  <td>EUNJI AREUM KIM</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                  <td>***********1298</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                  <td>Your account has been DEBITED with the Sum of 808 USD to your EUR Account | Ref. No.: EXG/809123644-1223</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                  <td>49,999,192.00 USD</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                  <td>09-12-2023 12:36:44</td>\r\n                </tr>\r\n              </table>', 1, '2023-12-09 13:36:44', 1),
(74, '228055961131298', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                  <td>228055961131298</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                  <td>***********1298</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                  <td>Your EUR Account has been CREDITED with the Sum of 733.94 EUR from your USD Account | Ref. No.: EXG/809123644-1223</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                  <td>50,000,733.94 EUR</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                  <td>09-12-2023 12:36:44</td>\r\n                </tr>\r\n              </table>', 2, '2023-12-09 13:36:44', 1),
(75, '228055961131298', 'Money Exchange | ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                  <td>EUNJI AREUM KIM</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                  <td>***********1298</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                  <td>Your account has been DEBITED with the Sum of 740.33 EUR to your USD Account | Ref. No.: EXG/809123733-1223</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                  <td>49,998,451.67 EUR</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                  <td>09-12-2023 12:37:33</td>\r\n                </tr>\r\n              </table>', 1, '2023-12-09 13:37:33', 1),
(76, '228055961131298', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                  <td>228055961131298</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                  <td>***********1298</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                  <td>Your USD Account has been CREDITED with the Sum of 798.97 USD from your EUR Account | Ref. No.: EXG/809123733-1223</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                  <td>1,532.91 USD</td>\r\n                </tr>\r\n                <tr>\r\n                  <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                  <td>09-12-2023 12:37:33</td>\r\n                </tr>\r\n              </table>', 2, '2023-12-09 13:37:33', 1),
(77, '228055961131298', '', '', 1, '2023-12-13 16:37:03', 1),
(78, '22705596553277', 'Debit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ALEXANDRUS FLORIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********3277</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 400,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/702094533-0224</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>2,148,150.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>02-02-2024 09:46:38</td>\r\n                          </tr>\r\n                        </table>', 1, '2024-02-02 10:46:38', 0),
(79, '013235556141', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ADAMS RENNIE</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********6141</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 400,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/902094638-0224</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>720,000.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>02-02-2024 09:46:38</td>\r\n                          </tr>\r\n                        </table>', 2, '2024-02-02 10:46:38', 1);
INSERT INTO `notifications` (`id`, `userid`, `subject`, `description`, `note_type`, `created_at`, `status`) VALUES
(80, '22705596553277', 'Debit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ALEXANDRUS FLORIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********3277</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 500,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/702095330-0224</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>1,623,150.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>02-02-2024 09:56:35</td>\r\n                          </tr>\r\n                        </table>', 1, '2024-02-02 10:56:35', 0),
(81, '013235556141', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ADAMS RENNIE</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********6141</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 500,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/902095635-0224</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>1,225,000.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>02-02-2024 09:56:35</td>\r\n                          </tr>\r\n                        </table>', 2, '2024-02-02 10:56:35', 1),
(82, '1', 'Transfer Charges', '<strong><h2><u>Transfer Charges</u></h2></strong><br />\r\n                      <small style=\"font-size: 16px;\">Transfer Charges has been modified by $username</small>', 4, '2024-02-02 11:09:31', 0),
(83, '1', 'Request Limit', '<strong><h2><u>Request Limit</u></h2></strong><br />\r\n                      <small style=\"font-size: 16px;\">Request Limit has been added successfully by $username</small>', 4, '2024-02-02 11:16:53', 0),
(84, '22705596553277', 'Debit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ALEXANDRUS FLORIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********3277</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 350,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/702101858-0224</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>2,883,150.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>02-02-2024 10:23:54</td>\r\n                          </tr>\r\n                        </table>', 1, '2024-02-02 11:23:54', 0),
(85, '013235556141', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ADAMS RENNIE</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********6141</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 350,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/902102354-0224</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>1,667,500.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>02-02-2024 10:23:54</td>\r\n                          </tr>\r\n                        </table>', 2, '2024-02-02 11:23:54', 1),
(86, '22705596553277', 'Debit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ALEXANDRUS FLORIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********3277</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 230,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/702103311-0224</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>2,641,650.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>02-02-2024 10:35:56</td>\r\n                          </tr>\r\n                        </table>', 1, '2024-02-02 11:35:56', 0),
(87, '013235556141', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ADAMS RENNIE</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********6141</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 230,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/902103556-0224</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>1,891,500.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>02-02-2024 10:35:56</td>\r\n                          </tr>\r\n                        </table>', 2, '2024-02-02 11:35:56', 1),
(88, '22705596553277', 'Debit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ALEXANDRUS FLORIN</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********3277</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been DEBITED with the Sum of 120,000.00 USD to $rot->recipient - $rot->recipient_id | Ref. No.: MBP/702104306-0224</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>2,515,650.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>02-02-2024 10:46:51</td>\r\n                          </tr>\r\n                        </table>', 1, '2024-02-02 11:46:51', 0),
(89, '013235556141', 'Credit Alert - ABC Financial Services', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                            <td>ADAMS RENNIE</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                            <td>***********6141</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                            <td>Your account has been CREDITED with the Sum of 120,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/902104651-0224</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                            <td>2,006,000.00USD</td>\r\n                          </tr>\r\n                          <tr>\r\n                            <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                            <td>02-02-2024 10:46:51</td>\r\n                          </tr>\r\n                        </table>', 2, '2024-02-02 11:46:51', 1),
(90, '1', 'New Bank Added', '<strong><h2><u>New Currency</u></h2></strong><br />\r\n                      <small style=\"font-size: 16px;\">New Bank ($bank) has been added successfully by $username</small>', 4, '2024-03-18 11:57:58', 0),
(91, '1122112211', 'Fund Request - ABC Financial Services', 'Dear Sample Demo, \r\n                  <p>Your REQUEST for the sum of USD5,000.00 to SULEIMAN HAMIDU | 8057712719 has been received and currently undergoing verification.</p>\r\n                  <p>You will be notify upon confirmation and also, your account will be credited with the above sum automatically once the recipient authorized it.</p>\r\n                  <p>See details below as received.</p>\r\n                  <table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                      <td>SAMPLE DEMO</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                      <td>***********2211</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                      <td>The sum of USD5,000.00 was requested from SULEIMAN HAMIDU, 8057712719 | Charges: USD0.00 | Ref. No.: REQ/1224100420-0524</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                      <td>24-05-2024 10:04:20</td>\r\n                    </tr>\r\n                  </table><br /><br />', 3, '2024-05-24 10:04:20', 0),
(92, '8057712719', 'Fund Request Alert | ABC Financial Services', 'Dear Suleiman Hamidu, \r\n                  <p>The following User/Client has REQUESTED for the sum of USD5,000.00 from you..</p>\r\n                  <p>See User/Client details below for further confirmation.</p>\r\n                  <table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                      <td>SAMPLE DEMO</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                      <td>1122112211</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Amount Requested</strong></td>\r\n                      <td>USD5,000.00</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Charges</strong></td>\r\n                      <td>USD0.00</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Reference No.</strong></td>\r\n                      <td>REQ/1224100420-0524</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                      <td>24-05-2024 10:04:20</td>\r\n                    </tr>\r\n                  </table><br /><br />', 3, '2024-05-24 10:04:21', 0),
(93, '1122112211', 'Deposit Alert - ABC Financial Services', 'Dear Sample Demo, <br>\r\n                <p>Your DEPOSITED REQUEST for the sum of USD5,000.00 to Company A/C: WALLET MONI | 1234567890 has been received and currently undergoing verification.</p>\r\n                <p>You will be notify upon confirmation and also, your account will be credited with the above sum automatically.</p>\r\n                <p>See details below:</p>\r\n                <table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                  <tr>\r\n                    <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                    <td>SAMPLE DEMO</td>\r\n                  </tr>\r\n                  <tr>\r\n                    <td width=\"15%\" nowrap=\"nowrap\"><strong>User ID</strong></td>\r\n                    <td>***********2211</td>\r\n                  </tr>\r\n                  <tr>\r\n                    <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                    <td>The sum of USD5,000.00 was transferred to WALLET MONI, 1234567890 | Ref. No.: 000000002024240710052112</td>\r\n                  </tr>\r\n                  <tr>\r\n                    <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                    <td>24-05-2024 10:07:21</td>\r\n                  </tr>\r\n                </table>', 2, '2024-05-24 10:07:21', 0),
(94, '1', 'Deposit Request Alert | ABC Financial Services', 'Dear ABC Financial Services,<br> \r\n                <p>The following User/Client has DEPOSITED the sum of USD5,000.00 to Company A/C: WALLET MONI | 1234567890.</p>\r\n                <p>See User/Client details below for further confirmation.</p>\r\n                <table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                  <tr>\r\n                    <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                    <td>SAMPLE DEMO</td>\r\n                  </tr>\r\n                  <tr>\r\n                    <td width=\"15%\" nowrap=\"nowrap\"><strong>User ID</strong></td>\r\n                    <td>1122112211</td>\r\n                  </tr>\r\n                  <tr>\r\n                    <td width=\"15%\" nowrap=\"nowrap\"><strong>Amount Deposit</strong></td>\r\n                    <td>USD5,000.00</td>\r\n                  </tr>\r\n                  <tr>\r\n                    <td width=\"15%\" nowrap=\"nowrap\"><strong>Reference No.</strong></td>\r\n                    <td>000000002024240710052112</td>\r\n                  </tr>\r\n                  <tr>\r\n                    <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                    <td>24-05-2024 10:07:21</td>\r\n                  </tr>\r\n                </table>', 2, '2024-05-24 10:07:21', 0),
(95, '1100110011', 'Fund Request - ABC Financial Services', 'Dear Top Admin, \n                  <p>Your REQUEST for the sum of USD1,000.00 to SAMPLE DEMO | 1122112211 has been received and currently undergoing verification.</p>\n                  <p>You will be notify upon confirmation and also, your account will be credited with the above sum automatically once the recipient authorized it.</p>\n                  <p>See details below as received.</p>\n                  <table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\n                    <tr>\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\n                      <td>TOP ADMIN</td>\n                    </tr>\n                    <tr>\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\n                      <td>***********0011</td>\n                    </tr>\n                    <tr>\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\n                      <td>The sum of USD1,000.00 was requested from SAMPLE DEMO, 1122112211 | Charges: USD0.00 | Ref. No.: REQ/524113907-0524</td>\n                    </tr>\n                    <tr>\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\n                      <td>24-05-2024 11:39:07</td>\n                    </tr>\n                  </table><br /><br />', 3, '2024-05-24 11:39:07', 0),
(96, '1122112211', 'Fund Request Alert | ABC Financial Services', 'Dear Sample Demo, \n                  <p>The following User/Client has REQUESTED for the sum of USD1,000.00 from you..</p>\n                  <p>See User/Client details below for further confirmation.</p>\n                  <table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\n                    <tr>\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\n                      <td>TOP ADMIN</td>\n                    </tr>\n                    <tr>\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\n                      <td>1100110011</td>\n                    </tr>\n                    <tr>\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Amount Requested</strong></td>\n                      <td>USD1,000.00</td>\n                    </tr>\n                    <tr>\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Charges</strong></td>\n                      <td>USD0.00</td>\n                    </tr>\n                    <tr>\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Reference No.</strong></td>\n                      <td>REQ/524113907-0524</td>\n                    </tr>\n                    <tr>\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\n                      <td>24-05-2024 11:39:07</td>\n                    </tr>\n                  </table><br /><br />', 3, '2024-05-24 11:39:07', 0),
(97, '1122112211', 'Fund Request - ABC Financial Services', 'Dear Sample Demo, \r\n                  <p>Your REQUEST for the sum of USD5,000.00 to TOP ADMIN | 1100110011 has been received and currently undergoing verification.</p>\r\n                  <p>You will be notify upon confirmation and also, your account will be credited with the above sum automatically once the recipient authorized it.</p>\r\n                  <p>See details below as received.</p>\r\n                  <table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                      <td>SAMPLE DEMO</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                      <td>***********2211</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                      <td>The sum of USD5,000.00 was requested from TOP ADMIN, 1100110011 | Charges: USD0.00 | Ref. No.: REQ/1224114250-0524</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                      <td>24-05-2024 11:42:50</td>\r\n                    </tr>\r\n                  </table><br /><br />', 3, '2024-05-24 11:42:50', 0),
(98, '1100110011', 'Fund Request Alert | ABC Financial Services', 'Dear Top Admin, \r\n                  <p>The following User/Client has REQUESTED for the sum of USD5,000.00 from you..</p>\r\n                  <p>See User/Client details below for further confirmation.</p>\r\n                  <table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                      <td>SAMPLE DEMO</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Number</strong></td>\r\n                      <td>1122112211</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Amount Requested</strong></td>\r\n                      <td>USD5,000.00</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Charges</strong></td>\r\n                      <td>USD0.00</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Reference No.</strong></td>\r\n                      <td>REQ/1224114250-0524</td>\r\n                    </tr>\r\n                    <tr>\r\n                      <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                      <td>24-05-2024 11:42:50</td>\r\n                    </tr>\r\n                  </table><br /><br />', 3, '2024-05-24 11:42:50', 0),
(99, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2024-05-24 14:04:58', 0),
(100, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2024-05-24 14:12:44', 0),
(101, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2024-07-21 19:50:49', 0),
(102, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2024-07-21 19:53:22', 0),
(103, '1', 'Site Settings', '<strong><h2><u>Site Settings</u></h2></strong><br />\r\n                    <small style=\"font-size: 16px;\">Site Settings has been modified successfully by $username</small>', 4, '2024-12-08 16:43:39', 0),
(104, '1100110011', 'Profile Updated', 'Hi ADMIN, \r\n                          <p>Your Profile Photo has been updated successfully!</p>\r\n                          <p>NOTE: If you did NOT perform this action, kindly reachout to our customercare at customer@horizontrustequity.com imediately.</p>\r\n                          Thank you for using Horizontrust Equity', 4, '2024-12-08 16:43:59', 0),
(105, '1010101010', 'Debit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\n                          <td>TOP ADMIN</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\n                          <td>***********1010</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\n                          <td>Your account has been DEBITED with the Sum of USD1,000.00 to PARRES MIA | Ref. No.: TRX/511260259-1224</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\n                          <td>93,350,344.68USD</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\n                          <td>11-12-2024 02:26:59</td>\n                        </tr>\n                      </table>', 1, '2024-12-11 03:26:59', 1),
(106, '1111111111', 'Credit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\n                          <td>PARRES MIA</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\n                          <td>***********1111</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\n                          <td>Your account has been CREDITED with the Sum of USD1,000.00 from TOP ADMIN | Ref. No.: TRX/1311260259-1224</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\n                          <td>2,000.00USD</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\n                          <td>11-12-2024 02:26:59</td>\n                        </tr>\n                      </table>', 2, '2024-12-11 03:26:59', 0),
(107, '1010101010', '2FA has been ENABLED', 'Hi Admin, \r\n                  <p>\r\n                    You have successfully ENABLED Two Factor Authentication (2FA) Sign In.\r\n                  </p>\r\n                  <p>\r\n                    NOTE: If you did NOT perform this action, we strongly advised that you reachout to our customercare at customer@horizontrustequity.com immediately. Also, Sign into your account and update your password.\r\n                  </p>\r\n                  Thank you for using Horizontrust Equity!', 4, '2024-12-11 15:50:49', 1),
(108, '1111111111', 'Debit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                          <td>PARRES MIA</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\r\n                          <td>***********1111</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                          <td>Your account has been DEBITED with the Sum of USD500.00 to ATARAH JONES | Ref. No.: TRX/1317440955-1224</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                          <td>8,470.00USD</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                          <td>17-12-2024 09:44:55</td>\r\n                        </tr>\r\n                      </table>', 1, '2024-12-17 10:44:55', 0),
(109, '2222222222', 'Credit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                          <td>ATARAH JONES</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\r\n                          <td>***********2222</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                          <td>Your account has been CREDITED with the Sum of USD500.00 from PARRES MIA | Ref. No.: TRX/1817440955-1224</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                          <td>500.00USD</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                          <td>17-12-2024 09:44:55</td>\r\n                        </tr>\r\n                      </table>', 2, '2024-12-17 10:44:55', 0),
(110, '1111111111', 'Debit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                          <td>PARRES MIA</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\r\n                          <td>***********1111</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                          <td>Your account has been DEBITED with the Sum of USD1,000.00 to ATARAH JONES | Ref. No.: TRX/1318561018-1224</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                          <td>7,450.00USD</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                          <td>18-12-2024 10:56:18</td>\r\n                        </tr>\r\n                      </table>', 1, '2024-12-18 11:56:18', 0),
(111, '2222222222', 'Credit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                          <td>ATARAH JONES</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\r\n                          <td>***********2222</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                          <td>Your account has been CREDITED with the Sum of USD1,000.00 from PARRES MIA | Ref. No.: TRX/1818561018-1224</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                          <td>1,500.00USD</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                          <td>18-12-2024 10:56:18</td>\r\n                        </tr>\r\n                      </table>', 2, '2024-12-18 11:56:18', 0),
(112, '1111111111', 'Debit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                          <td>PARRES MIA</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\r\n                          <td>***********1111</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                          <td>Your account has been DEBITED with the Sum of USD500.00 to ATARAH JONES | Ref. No.: TRX/1318051343-1224</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                          <td>6,940.00USD</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                          <td>18-12-2024 13:05:43</td>\r\n                        </tr>\r\n                      </table>', 1, '2024-12-18 14:05:43', 0),
(113, '2222222222', 'Credit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                          <td>ATARAH JONES</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\r\n                          <td>***********2222</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                          <td>Your account has been CREDITED with the Sum of USD500.00 from PARRES MIA | Ref. No.: TRX/1818051343-1224</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                          <td>2,000.00USD</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                          <td>18-12-2024 13:05:43</td>\r\n                        </tr>\r\n                      </table>', 2, '2024-12-18 14:05:43', 0),
(114, '1010101010', 'Debit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\n                          <td>HORIZON TRUST</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\n                          <td>***********1010</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\n                          <td>Your account has been DEBITED with the Sum of USD2,500,000.00 to ANDERSON MILLER | Ref. No.: TRX/523452201-1224</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\n                          <td>16,615,808.94USD</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\n                          <td>23-12-2024 22:45:01</td>\n                        </tr>\n                      </table>', 1, '2024-12-23 23:45:01', 1),
(115, '30887521', 'Credit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\n                          <td>ANDERSON MILLER</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\n                          <td>***********7521</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\n                          <td>Your account has been CREDITED with the Sum of USD2,500,000.00 from Horizon Trust | Ref. No.: TRX/1523452201-1224</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\n                          <td>5,600,000.00USD</td>\n                        </tr>\n                        <tr>\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\n                          <td>23-12-2024 22:45:01</td>\n                        </tr>\n                      </table>', 2, '2024-12-23 23:45:01', 0),
(116, '1111111111', 'Debit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                          <td>PARRES MIA</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\r\n                          <td>***********1111</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                          <td>Your account has been DEBITED with the Sum of USD1,000.00 to ATARAH JONES | Ref. No.: TRX/1324330831-1224</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                          <td>5,920.00USD</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                          <td>24-12-2024 08:33:31</td>\r\n                        </tr>\r\n                      </table>', 1, '2024-12-24 09:33:31', 0),
(117, '2222222222', 'Credit Alert - Horizontrust Equity', '<table id=\"tabx\" class=\"table table-bordered table-hover table-striped table-sm\">\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Account Holder</strong></td>\r\n                          <td>ATARAH JONES</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>A/c Number</strong></td>\r\n                          <td>***********2222</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Description</strong></td>\r\n                          <td>Your account has been CREDITED with the Sum of USD1,000.00 from PARRES MIA | Ref. No.: TRX/1824330831-1224</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Current Balance</strong></td>\r\n                          <td>3,000.00USD</td>\r\n                        </tr>\r\n                        <tr>\r\n                          <td width=\"15%\" nowrap=\"nowrap\"><strong>Date / Time</strong></td>\r\n                          <td>24-12-2024 08:33:31</td>\r\n                        </tr>\r\n                      </table>', 2, '2024-12-24 09:33:31', 0);

-- --------------------------------------------------------

--
-- Table structure for table `otp`
--

CREATE TABLE `otp` (
  `id` bigint(20) NOT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `refno` varchar(100) DEFAULT NULL,
  `otp` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `expired_at` datetime DEFAULT NULL,
  `token` varchar(100) DEFAULT NULL COMMENT 'ENCRYPTION OF OTP'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `otp`
--

INSERT INTO `otp` (`id`, `userid`, `refno`, `otp`, `created_at`, `expired_at`, `token`) VALUES
(1, '228055961131298', '20231312241538-410811', '410811', '2023-12-13 15:24:38', '2023-12-13 15:34:38', '6fb777448a719c78c7c27f1aa8be31cd');

-- --------------------------------------------------------

--
-- Table structure for table `profits`
--

CREATE TABLE `profits` (
  `id` bigint(20) NOT NULL,
  `refno` varchar(100) DEFAULT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `wallet_id` varchar(100) DEFAULT NULL,
  `operation_type` int(11) DEFAULT 0,
  `charges` decimal(20,8) NOT NULL DEFAULT 0.00000000,
  `currency` int(11) DEFAULT 0,
  `details` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `qrcodes`
--

CREATE TABLE `qrcodes` (
  `id` bigint(20) NOT NULL,
  `refno` varchar(100) DEFAULT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `charges` decimal(20,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `qrcode_type` int(11) NOT NULL DEFAULT 0 COMMENT '1=>CREATE\r\n2=>RECEIVE',
  `receiver_userid` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1 COMMENT '1=>ACTIVE\r\n2=>RECEIVED',
  `qrcode_token` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `expiry_date` datetime DEFAULT NULL,
  `used_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `qrcodes`
--

INSERT INTO `qrcodes` (`id`, `refno`, `userid`, `amount`, `charges`, `total_amount`, `qrcode_type`, `receiver_userid`, `status`, `qrcode_token`, `created_at`, `expiry_date`, `used_at`) VALUES
(1, 'QRC/702100557-0224', '22705596553277', 100000.00, 2000.00, 102000.00, 2, '013235556141', 2, '25c783db502b72b74a2859c7d38231d4', '2024-02-02 10:05:57', '2024-02-03 10:05:57', '2024-02-02 11:06:59');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` bigint(20) NOT NULL,
  `refno` varchar(100) DEFAULT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `user_phone` varchar(100) DEFAULT NULL,
  `wallet_address` varchar(100) DEFAULT NULL,
  `amount` decimal(20,8) NOT NULL DEFAULT 0.00000000,
  `charges` decimal(28,8) NOT NULL DEFAULT 0.00000000,
  `total_amount` decimal(28,8) NOT NULL DEFAULT 0.00000000,
  `currency` int(11) DEFAULT 0,
  `description` text DEFAULT NULL,
  `sender_userid` varchar(100) DEFAULT NULL,
  `status` int(11) DEFAULT 0 COMMENT '0=>PENDING\r\n1=>APPROVED\r\n2=>REJECTED',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `refno`, `userid`, `user_phone`, `wallet_address`, `amount`, `charges`, `total_amount`, `currency`, `description`, `sender_userid`, `status`, `created_at`, `updated_at`) VALUES
(1, 'REQ/1224100420-0524', '8057712719', '08057712719', NULL, 5000.00000000, 0.00000000, 0.00000000, 1, '<strong>Sender A/C:</strong> 1122112211<br/>\r\n              <strong>Sender Name:</strong> SAMPLE DEMO<br/>\r\n              <strong>Phone No.:</strong> 08157712719<br/>\r\n              <strong>Requested Amount:</strong> 5,000.00', '1122112211', 0, '2024-05-24 10:04:20', NULL),
(2, 'REQ/524113907-0524', '1122112211', '08157712719', NULL, 1000.00000000, 0.00000000, 0.00000000, 1, '<strong>Sender A/C:</strong> 1100110011<br/>\n              <strong>Sender Name:</strong> TOP ADMIN<br/>\n              <strong>Phone No.:</strong> 07064205007<br/>\n              <strong>Requested Amount:</strong> 1,000.00', '1100110011', 0, '2024-05-24 11:39:07', NULL),
(3, 'REQ/1224114250-0524', '1100110011', '07064205007', NULL, 5000.00000000, 0.00000000, 0.00000000, 1, '<strong>Sender A/C:</strong> 1122112211<br/>\r\n              <strong>Sender Name:</strong> SAMPLE DEMO<br/>\r\n              <strong>Phone No.:</strong> 08157712719<br/>\r\n              <strong>Requested Amount:</strong> 5,000.00', '1122112211', 1, '2024-05-24 11:42:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `request_limit`
--

CREATE TABLE `request_limit` (
  `id` int(11) NOT NULL,
  `min_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `max_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `daily_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `monthly_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `charges` float NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `request_limit`
--

INSERT INTO `request_limit` (`id`, `min_amount`, `max_amount`, `daily_amount`, `monthly_amount`, `charges`, `created_at`, `updated_at`) VALUES
(1, 1000.00, 5000.00, 1000000.00, 1000000.00, 0.5, '2023-04-25 07:21:42', '2024-02-02 11:16:53');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `slider_image` varchar(150) DEFAULT NULL,
  `slider_text` varchar(150) DEFAULT NULL,
  `slider_subtext` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `slider_image`, `slider_text`, `slider_subtext`, `created_at`, `updated_at`) VALUES
(1, '1_slider.jpg', 'We offers Reliable, Fast and Flexible Services', 'Send money home with low fees and excellent exchange rates', NULL, '2023-11-27 14:59:56'),
(5, '5_slider.jpeg', 'Live with no worries', 'Banking with us makes the difference!', NULL, '2023-11-27 15:04:40'),
(6, '6_slider.jpg', 'Our goal is to help you', 'Helping your Business grow to next level', NULL, '2023-11-21 22:29:31'),
(7, '7_slider.png', 'ABC Financial Services', 'We are the best financial solutions', '2023-02-25 12:36:19', '2023-11-27 15:18:19');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `icons` varchar(100) DEFAULT NULL,
  `url` varchar(200) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`id`, `title`, `icons`, `url`, `created_at`, `updated_at`) VALUES
(2, 'Facebook', '<i class=\"fab fa-facebook-f\"></i>', 'https://facebook.com', '2023-02-24 11:44:34', '2023-04-25 10:40:56'),
(4, 'Twitter', '<i class=\"fab fa-twitter\"></i>', 'https://twitter.com', '2023-02-24 12:04:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` int(11) NOT NULL,
  `country` int(11) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `country`, `state`) VALUES
(1, 147, 'ABUJA'),
(2, 147, 'EDO'),
(3, 147, 'LAGOS'),
(4, 147, 'ABIA'),
(5, 147, 'ADAMAWA'),
(6, 147, 'AKWA IBOM'),
(7, 147, 'ANAMBRA'),
(8, 147, 'BAUCHI'),
(9, 147, 'BENUE'),
(10, 147, 'BORNO'),
(11, 147, 'GOMBE'),
(12, 147, 'JIGAWA'),
(13, 147, 'KADUNA'),
(14, 147, 'KANO'),
(15, 147, 'KATSINA'),
(16, 147, 'KEBBI'),
(17, 147, 'KOGI'),
(18, 147, 'KWARA'),
(19, 147, 'NASARAWA'),
(20, 147, 'NIGER'),
(21, 147, 'PLATEAU'),
(22, 147, 'SOKOTO'),
(23, 147, 'TARABA'),
(24, 147, 'YOBE'),
(25, 147, 'ZAMFARA'),
(26, 147, 'EKITI'),
(27, 147, 'OGUN'),
(28, 147, 'ONDO'),
(29, 147, 'OSUN'),
(30, 147, 'OYO'),
(31, 147, 'DELTA'),
(32, 147, 'BAYELSA'),
(33, 147, 'CROSS RIVER'),
(34, 147, 'EBONYI'),
(35, 147, 'ENUGU'),
(36, 147, 'IMO'),
(37, 147, 'RIVERS'),
(38, 1, 'TESTING'),
(39, 1, 'DEMO'),
(40, 1, 'TESTING2'),
(41, 218, 'MAINE'),
(42, 218, 'GEORGIA'),
(43, 218, 'COLORADO'),
(44, 218, 'PENNSYLVANIA');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`email`) VALUES
('brandonfarmer75@outlook.com'),
('jeff.gleichner@usaaxa.com'),
('keithbarrows88@aol.com'),
('maxine_carroll@usaaxa.com'),
('sylvan_thiel40@usaaxa.com');

-- --------------------------------------------------------

--
-- Table structure for table `testimonial`
--

CREATE TABLE `testimonial` (
  `id` bigint(20) NOT NULL,
  `client_name` varchar(100) DEFAULT NULL,
  `client_designation` varchar(100) DEFAULT NULL,
  `client_quote` text DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `testimonial`
--

INSERT INTO `testimonial` (`id`, `client_name`, `client_designation`, `client_quote`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'JOHN WILLIAMS', 'Designer', 'The term \"Internet of things  (IoT)\" refers to a certain type of network that connects everything to the Internet based on established protocols and uses information-sensing devices to exchange and share information in order to accomplish intelligent recognition, placement, tracing, monitoring, and administration (Alzahrani et al., 2019).', '1_client.jpg', 1, '2023-02-24 15:26:58', '2023-02-24 17:10:29');

-- --------------------------------------------------------

--
-- Table structure for table `testimonial_section`
--

CREATE TABLE `testimonial_section` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `heading` varchar(100) DEFAULT NULL,
  `subheading` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `testimonial_section`
--

INSERT INTO `testimonial_section` (`id`, `title`, `heading`, `subheading`, `created_at`, `updated_at`) VALUES
(1, 'TESTIMONY', 'What our clients are saying', 'We\'re expert in this field whole over the world', '2023-02-24 21:24:22', '2023-02-25 12:09:47');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) NOT NULL,
  `refno` varchar(100) DEFAULT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `current_balance` decimal(28,8) DEFAULT 0.00000000,
  `operation_type` int(11) NOT NULL DEFAULT 0 COMMENT '1=>CREDIT\r\n2=>DEBIT\r\n3=>DECLINED',
  `transaction_type` int(11) NOT NULL DEFAULT 0 COMMENT '1=>TRANSFER\r\n2=>DEPOSIT\r\n3=>REQUEST\r\n4=BILL PAYMNET\r\n5=WIRE TRANSFER\r\n6=LOAN REPAYMENT\r\n7=MOBILE TRANSFER\r\n8=QRCODE\r\n9=MONEY EXCHANGE\r\n10=GIFT CARD\r\n11=LOAN APPROVAL\r\n12=CRYPTO CURRENCY',
  `currency` int(11) NOT NULL DEFAULT 0,
  `charges` decimal(20,8) NOT NULL DEFAULT 0.00000000,
  `amount` decimal(28,8) NOT NULL DEFAULT 0.00000000,
  `new_balance` decimal(28,8) NOT NULL DEFAULT 0.00000000,
  `description` text DEFAULT NULL,
  `receiver_userid` varchar(100) DEFAULT NULL,
  `receiver_description` text DEFAULT NULL,
  `email_sms_status` int(11) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=PENDING\r\n1=COMPLETED\r\n2=DECLINED\r\n3=ON HOLD',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `refno`, `userid`, `current_balance`, `operation_type`, `transaction_type`, `currency`, `charges`, `amount`, `new_balance`, `description`, `receiver_userid`, `receiver_description`, `email_sms_status`, `status`, `created_at`) VALUES
(1, 'WTR/501104154-1123', '1100110011', 100258459.67796054, 2, 5, 1, 250.00000000, 5000.00000000, 100253209.67796054, 'The Sum of 5,250.00 USD was debited from your account (transfer charges inclusive) to 2121212121 | Ref. No.: WTR/501104154-1123 | Charges: USD250.00', '2121212121', 'Your account has been CREDITED with the Sum of USD5,000.00 from TOP ADMIN | Ref. No.: ', 0, 1, '2023-11-01 10:43:11'),
(2, 'WTR/601104311-1123', '2121212121', 4487900.00000000, 1, 5, 1, 0.00000000, 5000.00000000, 4544400.00000000, 'Your account has been CREDITED with the Sum of 5,000.00 USD from TOP ADMIN | Ref. No.: WTR/601104311-1123', '2121212121', 'Your account has been CREDITED with the Sum of USD5,000.00 from TOP ADMIN | Ref. No.: WTR/601104311-1123', 0, 1, '2023-11-01 10:43:11'),
(3, 'WTR/309160043-1123', '8057712719', 99926081.32000000, 2, 5, 1, 100.00000000, 2000.00000000, 99923981.32000000, 'The Sum of 2,100.00 USD was debited from your account (transfer charges inclusive) to 1100110011 | Ref. No.: WTR/309160043-1123 | Charges: USD100.00', '1100110011', 'Your account has been CREDITED with the Sum of USD2,000.00 from SULEIMAN HAMIDU | Ref. No.: WTR/509160637-1123', 0, 1, '2023-11-09 16:06:37'),
(4, 'WTR/509160637-1123', '1100110011', 100253209.67796054, 1, 5, 1, 0.00000000, 2000.00000000, 100255209.67796054, 'Your account has been CREDITED with the Sum of 2,000.00 USD from SULEIMAN HAMIDU | Ref. No.: WTR/509160637-1123', '1100110011', 'Your account has been CREDITED with the Sum of USD2,000.00 from SULEIMAN HAMIDU | Ref. No.: WTR/509160637-1123', 0, 1, '2023-11-09 16:06:37'),
(5, 'MBP/309161101-1123', '8057712719', 99926081.32000000, 2, 7, 1, 50.00000000, 1000.00000000, 99925031.32000000, 'The Sum of 1,050.00 USD was debited from your account (transfer charges inclusive) to TOP ADMIN - 1100110011 | Ref. No.: MBP/309161101-1123 | Charges: 50.00 USD', '1100110011', NULL, 0, 1, '2023-11-10 09:02:40'),
(6, 'MBP/510090240-1123', '1100110011', 100255209.67796054, 1, 7, 1, 0.00000000, 1000.00000000, 100256209.67796054, 'Your account has been CREDITED with the Sum of 1,000.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/510090240-1123', '1100110011', NULL, 0, 1, '2023-11-10 09:02:40'),
(7, 'MBP/310090339-1123', '8057712719', 99925031.32000000, 2, 7, 1, 125.00000000, 2500.00000000, 99922406.32000000, 'The Sum of 2,625.00 USD was debited from your account (transfer charges inclusive) to TOP ADMIN - 1100110011 | Ref. No.: MBP/310090339-1123 | Charges: 125.00 USD', '1100110011', NULL, 0, 1, '2023-11-10 09:08:56'),
(8, 'MBP/510090856-1123', '1100110011', 100256209.67796054, 1, 7, 1, 0.00000000, 2500.00000000, 100258709.67796054, 'Your account has been CREDITED with the Sum of 2,500.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/510090856-1123', '1100110011', NULL, 0, 1, '2023-11-10 09:08:56'),
(9, 'MBP/310091331-1123', '8057712719', 99922406.32000000, 2, 7, 1, 50.00000000, 1000.00000000, 99921356.32000000, 'The Sum of 1,050.00 USD was debited from your account (transfer charges inclusive) to TOP ADMIN - 1100110011 | Ref. No.: MBP/310091331-1123 | Charges: 50.00 USD', '1100110011', NULL, 0, 1, '2023-11-10 09:14:38'),
(10, 'MBP/510091438-1123', '1100110011', 100258709.67796054, 1, 7, 1, 0.00000000, 1000.00000000, 100259709.67796054, 'Your account has been CREDITED with the Sum of 1,000.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/510091438-1123', '1100110011', NULL, 0, 1, '2023-11-10 09:14:38'),
(11, 'MBP/310094421-1123', '8057712719', 99921356.32000000, 2, 7, 1, 75.00000000, 1500.00000000, 99919781.32000000, 'The Sum of 1,575.00 USD was debited from your account (transfer charges inclusive) to TOP ADMIN - 1100110011 | Ref. No.: MBP/310094421-1123 | Charges: 75.00 USD', '1100110011', NULL, 0, 1, '2023-11-10 09:44:38'),
(12, 'MBP/510094438-1123', '1100110011', 100259709.67796054, 1, 7, 1, 0.00000000, 1500.00000000, 100261209.67796054, 'Your account has been CREDITED with the Sum of 1,500.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/510094438-1123', '1100110011', NULL, 0, 1, '2023-11-10 09:44:38'),
(13, 'MBP/310094626-1123', '8057712719', 99919781.32000000, 2, 7, 1, 500.00000000, 10000.00000000, 99909281.32000000, 'The Sum of 10,500.00 USD was debited from your account (transfer charges inclusive) to TOP ADMIN - 1100110011 | Ref. No.: MBP/310094626-1123 | Charges: 500.00 USD', '1100110011', NULL, 0, 1, '2023-11-10 09:46:44'),
(14, 'MBP/510094644-1123', '1100110011', 100261209.67796054, 1, 7, 1, 0.00000000, 10000.00000000, 100271209.67796054, 'Your account has been CREDITED with the Sum of 10,000.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/510094644-1123', '1100110011', NULL, 0, 1, '2023-11-10 09:46:44'),
(15, 'WTR/309160027-1123', '8057712719', 99909281.32000000, 2, 5, 1, 100.00000000, 2000.00000000, 99907181.32000000, 'The Sum of 2,100.00 USD was debited from your account (transfer charges inclusive) to 1100110011 | Ref. No.: WTR/309160027-1123 | Charges: USD100.00', '1100110011', 'Your account has been CREDITED with the Sum of USD2,000.00 from SULEIMAN HAMIDU | Ref. No.: WTR/511102201-1123', 0, 1, '2023-11-11 10:22:01'),
(16, 'WTR/511102201-1123', '1100110011', 100271209.67796054, 1, 5, 1, 0.00000000, 2000.00000000, 100273209.67796054, 'Your account has been CREDITED with the Sum of 2,000.00 USD from SULEIMAN HAMIDU | Ref. No.: WTR/511102201-1123', '1100110011', 'Your account has been CREDITED with the Sum of USD2,000.00 from SULEIMAN HAMIDU | Ref. No.: WTR/511102201-1123', 0, 1, '2023-11-11 10:22:01'),
(17, 'MBP/423165257-1123', '1111111111', 100173567.34000000, 2, 7, 1, 250.00000000, 5000.00000000, 100168317.34000000, 'The Sum of 5,250.00 USD was debited from your account (transfer charges inclusive) to TOP ADMIN - 07064205007 | Ref. No.: MBP/423165257-1123 | Charges: 250.00 USD', '1100110011', NULL, 0, 1, '2023-11-23 16:58:30'),
(18, 'MBP/523165830-1123', '1100110011', 100273209.67796054, 1, 7, 1, 0.00000000, 5000.00000000, 100278209.67796054, 'Your account has been CREDITED with the Sum of 5,000.00 USD from SAMPLE ACCOUNT | Ref. No.: MBP/523165830-1123', '1100110011', NULL, 0, 1, '2023-11-23 16:58:30'),
(19, 'MBP/327145944-1123', '8057712719', 99909281.32000000, 2, 7, 1, 200.00000000, 4000.00000000, 99905081.32000000, 'The Sum of 4,200.00 USD was debited from your account (transfer charges inclusive) to TOP ADMIN - 1100110011 | Ref. No.: MBP/327145944-1123 | Charges: 200.00 USD', '1100110011', NULL, 0, 1, '2023-11-27 16:00:31'),
(20, 'MBP/527150031-1123', '1100110011', 100278209.67796054, 1, 7, 1, 0.00000000, 4000.00000000, 100282209.67796054, 'Your account has been CREDITED with the Sum of 4,000.00 USD from SULEIMAN HAMIDU | Ref. No.: MBP/527150031-1123', '1100110011', NULL, 0, 1, '2023-11-27 16:00:31'),
(21, 'MBP/727150503-1123', '22705596553277', 2675000.00000000, 2, 7, 1, 1000.00000000, 20000.00000000, 2654000.00000000, 'The Sum of 21,000.00 USD was debited from your account (transfer charges inclusive) to TOP ADMIN - 1100110011 | Ref. No.: MBP/727150503-1123 | Charges: 1,000.00 USD', '1100110011', NULL, 0, 1, '2023-11-27 16:06:45'),
(22, 'MBP/527150645-1123', '1100110011', 100282209.67796054, 1, 7, 1, 0.00000000, 20000.00000000, 100302209.67796054, 'Your account has been CREDITED with the Sum of 20,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/527150645-1123', '1100110011', NULL, 0, 1, '2023-11-27 16:06:45'),
(23, 'EXG/327153542-1123', '8057712719', 99905081.32000000, 2, 9, 1, 2000.00000000, 100000.00000000, 99803081.32000000, 'The Sum of 102,000.00 USD was debited from your account (exchange charges inclusive) to EUR Account | Ref. No.: EXG/327153542-1123 | Charges: 2000 USD', '8057712719', NULL, 0, 1, '2023-11-27 16:35:42'),
(24, 'EXG/327153542-1123', '8057712719', 99905081.32000000, 1, 9, 1, 0.00000000, 91743.12000000, 99996824.44000000, 'The Sum of 91,743.12 EUR was credited into EUR Account | Ref. No.: EXG/327153542-1123 | Charges: 0.00 USD', '8057712719', NULL, 0, 1, '2023-11-27 16:35:42'),
(25, 'EXG/727153652-1123', '22705596553277', 2654000.00000000, 2, 9, 1, 850.00000000, 85000.00000000, 2568150.00000000, 'The Sum of 85,850.00 USD was debited from your account (exchange charges inclusive) to EUR Account | Ref. No.: EXG/727153652-1123 | Charges: 850 USD', '22705596553277', NULL, 0, 1, '2023-11-27 16:36:52'),
(26, 'EXG/727153652-1123', '22705596553277', 2654000.00000000, 1, 9, 1, 0.00000000, 77981.65000000, 2731981.65000000, 'The Sum of 77,981.65 EUR was credited into EUR Account | Ref. No.: EXG/727153652-1123 | Charges: 0.00 USD', '22705596553277', NULL, 0, 1, '2023-11-27 16:36:52'),
(27, 'EXG/809123644-1223', '228055961131298', 50000000.00000000, 2, 9, 1, 8.00000000, 800.00000000, 49999192.00000000, 'The Sum of 808.00 USD was debited from your account (exchange charges inclusive) to EUR Account | Ref. No.: EXG/809123644-1223 | Charges: 8 USD', '228055961131298', NULL, 0, 1, '2023-12-09 13:36:44'),
(28, 'EXG/809123644-1223', '228055961131298', 50000000.00000000, 1, 9, 1, 0.00000000, 733.94000000, 50000733.94000000, 'The Sum of 733.94 EUR was credited into EUR Account | Ref. No.: EXG/809123644-1223 | Charges: 0.00 USD', '228055961131298', NULL, 0, 1, '2023-12-09 13:36:44'),
(29, 'EXG/809123733-1223', '228055961131298', 733.94000000, 2, 9, 1, 7.33000000, 733.00000000, -6.39000000, 'The Sum of 740.33 EUR was debited from your account (exchange charges inclusive) to USD Account | Ref. No.: EXG/809123733-1223 | Charges: 7.33 EUR', '228055961131298', NULL, 0, 1, '2023-12-09 13:37:33'),
(30, 'EXG/809123733-1223', '228055961131298', 733.94000000, 1, 9, 1, 0.00000000, 798.97000000, 1532.91000000, 'The Sum of 798.97 USD was credited into USD Account | Ref. No.: EXG/809123733-1223 | Charges: 0.00 EUR', '228055961131298', NULL, 0, 1, '2023-12-09 13:37:33'),
(31, 'WTR/813153607-1223', '228055961131298', 49989490.97000000, 2, 5, 1, 500.00000000, 10000.00000000, 49978990.97000000, 'The Sum of 10,500.00 USD was debited from your account (transfer charges inclusive) to KINGSLEY DAVID UDOH - 2150366548 | Ref. No.: WTR/813153607-1223 | Charges: USD500.00', 'KINGSLEY DAVID UDOH - 2150366548', 'Your account has been CREDITED with the Sum of USD10,000.00 from EUNJI AREUM K. | Ref. No.: ', 0, 1, '2023-12-13 16:37:03'),
(32, 'MBP/702094533-0224', '22705596553277', 2568150.00000000, 2, 7, 1, 20000.00000000, 400000.00000000, 2148150.00000000, 'The Sum of 420,000.00 USD was debited from your account (transfer charges inclusive) to ADAMS RENNIE - 013235556141 | Ref. No.: MBP/702094533-0224 | Charges: 20,000.00 USD', '013235556141', NULL, 0, 1, '2024-02-02 10:46:38'),
(33, 'MBP/902094638-0224', '013235556141', 300000.00000000, 1, 7, 1, 0.00000000, 400000.00000000, 700000.00000000, 'Your account has been CREDITED with the Sum of 400,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/902094638-0224', '013235556141', NULL, 0, 1, '2024-02-02 10:46:38'),
(34, 'MBP/702095330-0224', '22705596553277', 2148150.00000000, 2, 7, 1, 25000.00000000, 500000.00000000, 1623150.00000000, 'The Sum of 525,000.00 USD was debited from your account (transfer charges inclusive) to ADAMS RENNIE - 013235556141 | Ref. No.: MBP/702095330-0224 | Charges: 25,000.00 USD', '013235556141', NULL, 0, 1, '2024-02-02 10:56:35'),
(35, 'MBP/902095635-0224', '013235556141', 700000.00000000, 1, 7, 1, 0.00000000, 500000.00000000, 1200000.00000000, 'Your account has been CREDITED with the Sum of 500,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/902095635-0224', '013235556141', NULL, 0, 1, '2024-02-02 10:56:35'),
(36, 'QRC/702100659-0224', '22705596553277', 3350650.00000000, 2, 8, 1, 2000.00000000, 100000.00000000, 3250650.00000000, 'The Sum of USD100,000 was DEBITED from your account to ADAMS RENNIE | Ref. No.: QRC/702100659-0224 | Charges: USD2,000', NULL, NULL, 0, 1, '2024-02-02 10:06:59'),
(37, 'QRC/902100659-0224', '013235556141', 1200000.00000000, 1, 8, 1, 0.00000000, 100000.00000000, 1300000.00000000, 'The Sum of USD100,000 was CREDITED into your account from ALEXANDRUS FLORIN | Ref. No.: QRC/902100659-0224', NULL, NULL, 0, 1, '2024-02-02 10:06:59'),
(38, 'MBP/702101858-0224', '22705596553277', 3250650.00000000, 2, 7, 1, 17500.00000000, 350000.00000000, 2883150.00000000, 'The Sum of 367,500.00 USD was debited from your account (transfer charges inclusive) to ADAMS RENNIE - 013235556141 | Ref. No.: MBP/702101858-0224 | Charges: 17,500.00 USD', '013235556141', NULL, 0, 1, '2024-02-02 11:23:54'),
(39, 'MBP/902102354-0224', '013235556141', 1300000.00000000, 1, 7, 1, 0.00000000, 350000.00000000, 1650000.00000000, 'Your account has been CREDITED with the Sum of 350,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/902102354-0224', '013235556141', NULL, 0, 1, '2024-02-02 11:23:54'),
(40, 'MBP/702103311-0224', '22705596553277', 2883150.00000000, 2, 7, 1, 11500.00000000, 230000.00000000, 2641650.00000000, 'The Sum of 241,500.00 USD was debited from your account (transfer charges inclusive) to ADAMS RENNIE - 013235556141 | Ref. No.: MBP/702103311-0224 | Charges: 11,500.00 USD', '013235556141', NULL, 0, 1, '2024-02-02 11:35:56'),
(41, 'MBP/902103556-0224', '013235556141', 1650000.00000000, 1, 7, 1, 0.00000000, 230000.00000000, 1880000.00000000, 'Your account has been CREDITED with the Sum of 230,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/902103556-0224', '013235556141', NULL, 0, 1, '2024-02-02 11:35:56'),
(42, 'MBP/702104306-0224', '22705596553277', 2641650.00000000, 2, 7, 1, 6000.00000000, 120000.00000000, 2515650.00000000, 'The Sum of 126,000.00 USD was debited from your account (transfer charges inclusive) to ADAMS RENNIE - 013235556141 | Ref. No.: MBP/702104306-0224 | Charges: 6,000.00 USD', '013235556141', NULL, 0, 1, '2024-02-02 11:46:51'),
(43, 'MBP/902104651-0224', '013235556141', 1880000.00000000, 1, 7, 1, 0.00000000, 120000.00000000, 2000000.00000000, 'Your account has been CREDITED with the Sum of 120,000.00 USD from ALEXANDRUS FLORIN | Ref. No.: MBP/902104651-0224', '013235556141', NULL, 0, 1, '2024-02-02 11:46:51'),
(44, 'BIL/922003619-0224', '013235556141', 2000000.00000000, 2, 4, 1, 380.00000000, 38000.00000000, 1961620.00000000, 'The Sum of 38,380.00 USD was debited from your account to CARLA ROBINSON | Ref. No.: BIL/922003619-0224 | Charges: 1', '192', NULL, 1, 1, '2024-02-22 00:36:19'),
(45, 'BTC/412134114-0524', '1111111111', 100168317.34000000, 1, 12, 1, 0.00000000, 1000.00000000, 100168317.34000000, 'The Sum of 1,000.00 USD is pending to be deposited into your account | Ref. No.: BTC/412134114-0524', '1111111111', NULL, 0, 0, '2024-05-12 13:41:14'),
(46, 'BTC/412134932-0524', '1111111111', 100168317.34000000, 1, 12, 1, 0.00000000, 1000.00000000, 100168317.34000000, 'The Sum of 1,000.00 USD is pending to be deposited into your account | Ref. No.: BTC/412134932-0524', '1111111111', NULL, 0, 0, '2024-05-12 13:49:32'),
(47, 'BTC/412135032-0524', '1111111111', 100168317.34000000, 1, 12, 1, 0.00000000, 1000.00000000, 100168317.34000000, 'The Sum of 1,000.00 USD is pending to be deposited into your account | Ref. No.: BTC/412135032-0524', '1111111111', NULL, 0, 0, '2024-05-12 13:50:32'),
(48, 'BTC/412135524-0524', '1111111111', 100168317.34000000, 1, 12, 1, 0.00000000, 1000.00000000, 100168317.34000000, 'The Sum of 1,000.00 USD is pending to be deposited into your account | Ref. No.: BTC/412135524-0524', '1111111111', NULL, 0, 0, '2024-05-12 13:55:24'),
(52, 'BTC/412190423-0524', '1111111111', 100158317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100157317.34000000, 'The Sum of 1,000.00 USD has been debited from your account and currently been process. | Ref. No.: BTC/412190423-0524', '', NULL, 0, 0, '2024-05-12 19:04:23'),
(53, 'BTC/413104028-0524', '1111111111', 100157317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100156317.34000000, 'The Sum of 1,000.00 USD has been debited from your account and currently been process. | Ref. No.: BTC/413104028-0524', '', NULL, 0, 0, '2024-05-13 10:40:28'),
(54, 'BTC/413104238-0524', '1111111111', 100156317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100155317.34000000, 'The Sum of 1,000.00 USD has been debited from your account and currently been process. | Ref. No.: BTC/413104238-0524', '', NULL, 0, 0, '2024-05-13 10:42:39'),
(55, 'BTC/413104351-0524', '1111111111', 100155317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100154317.34000000, 'The Sum of 1,000.00 USD has been debited from your account and currently been process. | Ref. No.: BTC/413104351-0524', '', NULL, 0, 0, '2024-05-13 10:43:52'),
(56, 'BTC/413104448-0524', '1111111111', 100154317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100153317.34000000, 'The Sum of 1,000.00 USD has been debited from your account and currently been process. | Ref. No.: BTC/413104448-0524', '', NULL, 0, 0, '2024-05-13 10:44:48'),
(57, 'BTC/413104547-0524', '1111111111', 100153317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100152317.34000000, 'The Sum of 1,000.00 USD has been debited from your account and currently been process. | Ref. No.: BTC/413104547-0524', '', NULL, 0, 0, '2024-05-13 10:45:47'),
(58, 'BTC/413104631-0524', '1111111111', 100152317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100151317.34000000, 'The Sum of 1,000.00 USD has been debited from your account and currently been process. | Ref. No.: BTC/413104631-0524', '', NULL, 0, 0, '2024-05-13 10:46:31'),
(59, 'BTC/413105613-0524', '1111111111', 100151317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100150317.34000000, 'The Sum of 1,000.00 USD has been debited from your account and currently been process. | Ref. No.: BTC/413105613-0524', '', NULL, 0, 0, '2024-05-13 10:56:13'),
(68, 'BTC/412135524-0524', '1111111111', 100153317.34000000, 1, 12, 1, 0.00000000, 1000.00000000, 100153317.34000000, 'Your deposit for the sum of $1,000.00 through Bitcoin has been put on hold. | Ref. No.: BTC/412135524-0524', '1111111111', NULL, 0, 3, '2024-05-13 16:48:46'),
(69, 'BTC/412135524-0524', '1111111111', 100153317.34000000, 1, 12, 1, 0.00000000, 1000.00000000, 100153317.34000000, 'Your deposit for the sum of $1,000.00 through Bitcoin has been put on hold. | Ref. No.: BTC/412135524-0524', '1111111111', NULL, 0, 3, '2024-05-13 16:49:04'),
(70, 'BTC/412135524-0524', '1111111111', 100153317.34000000, 1, 12, 1, 0.00000000, 1000.00000000, 100153317.34000000, 'Your deposit for the sum of $1,000.00 through Bitcoin has been put on hold. | Ref. No.: BTC/412135524-0524', '1111111111', NULL, 0, 3, '2024-05-13 16:49:26'),
(71, 'BTC/412135032-0524', '1111111111', 100153317.34000000, 1, 12, 1, 0.00000000, 1000.00000000, 100154317.34000000, 'The Sum of $1,000.00 has been deposited into your account through Bitcoin. | Ref. No.: BTC/412135032-0524', '1111111111', NULL, 0, 1, '2024-05-13 17:01:27'),
(72, 'BTC/412134114-0524', '1111111111', 100154317.34000000, 1, 12, 1, 0.00000000, 1000.00000000, 100154317.34000000, 'Your deposit for the sum of $1,000.00 through Bitcoin has been declined. | Ref. No.: BTC/412134114-0524', '1111111111', NULL, 0, 2, '2024-05-13 17:02:38'),
(73, 'BTC/413105613-0524', '1111111111', 100155317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100154317.34000000, 'The Sum of $1,000.00 has been transferred from your account through Bitcoin. | Ref. No.: BTC/413105613-0524', '', NULL, 0, 1, '2024-05-13 17:56:45'),
(74, 'BTC/414171711-0524', '1111111111', 100154317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100153317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:17:46'),
(75, 'BTC/414171711-0524', '1111111111', 100153317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100152317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:19:05'),
(76, 'BTC/414171711-0524', '1111111111', 100152317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100151317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:19:40'),
(77, 'BTC/414171711-0524', '1111111111', 100151317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100150317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:19:43'),
(78, 'BTC/414171711-0524', '1111111111', 100150317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100149317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:19:46'),
(79, 'BTC/414171711-0524', '1111111111', 100149317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100148317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:19:49'),
(80, 'BTC/414171711-0524', '1111111111', 100148317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100147317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:19:52'),
(81, 'BTC/414171711-0524', '1111111111', 100147317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100146317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:19:55'),
(82, 'BTC/414171711-0524', '1111111111', 100146317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100145317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:19:58'),
(83, 'BTC/414171711-0524', '1111111111', 100145317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100144317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:01'),
(84, 'BTC/414171711-0524', '1111111111', 100144317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100143317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:04'),
(85, 'BTC/414171711-0524', '1111111111', 100143317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100142317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:07'),
(86, 'BTC/414171711-0524', '1111111111', 100142317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100141317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:10'),
(87, 'BTC/414171711-0524', '1111111111', 100141317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100140317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:13'),
(88, 'BTC/414171711-0524', '1111111111', 100140317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100139317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:16'),
(89, 'BTC/414171711-0524', '1111111111', 100139317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100138317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:19'),
(90, 'BTC/414171711-0524', '1111111111', 100138317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100137317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:22'),
(91, 'BTC/414171711-0524', '1111111111', 100137317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100136317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:26'),
(92, 'BTC/414171711-0524', '1111111111', 100136317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100135317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:29'),
(93, 'BTC/414171711-0524', '1111111111', 100135317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100134317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:32'),
(94, 'BTC/414171711-0524', '1111111111', 100134317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100133317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:36'),
(95, 'BTC/414171711-0524', '1111111111', 100133317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100132317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:39'),
(96, 'BTC/414171711-0524', '1111111111', 100132317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100131317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:42'),
(97, 'BTC/414171711-0524', '1111111111', 100131317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100130317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:45'),
(98, 'BTC/414171711-0524', '1111111111', 100130317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100129317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:48'),
(99, 'BTC/414171711-0524', '1111111111', 100129317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100128317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:51'),
(100, 'BTC/414171711-0524', '1111111111', 100128317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100127317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:55'),
(101, 'BTC/414171711-0524', '1111111111', 100127317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100126317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:20:58'),
(102, 'BTC/414171711-0524', '1111111111', 100126317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100125317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:21:02'),
(103, 'BTC/414171711-0524', '1111111111', 100125317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100124317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:21:05'),
(104, 'BTC/414171711-0524', '1111111111', 100124317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100123317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:21:08'),
(105, 'BTC/414171711-0524', '1111111111', 100123317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100122317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:21:11'),
(106, 'BTC/414171711-0524', '1111111111', 100122317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100121317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:22:32'),
(107, 'BTC/414171711-0524', '1111111111', 100121317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100120317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:24:53'),
(108, 'BTC/414171711-0524', '1111111111', 100120317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100119317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:25:22'),
(109, 'BTC/414171711-0524', '1111111111', 100119317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100118317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:26:39'),
(110, 'BTC/414171711-0524', '1111111111', 100118317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100117317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:27:22'),
(111, 'BTC/414171711-0524', '1111111111', 100117317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100116317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:27:51'),
(112, 'BTC/414171711-0524', '1111111111', 100116317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100115317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:36:47'),
(113, 'BTC/414171711-0524', '1111111111', 100115317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100114317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:38:19'),
(114, 'BTC/414171711-0524', '1111111111', 100114317.34000000, 2, 12, 1, 0.00000000, 1000.00000000, 100113317.34000000, 'The Sum of $1,000.00 has been debited from your account through Bitcoin. | Ref. No.: BTC/414171711-0524', '', NULL, 0, 1, '2024-05-14 17:39:23'),
(115, 'REQ/501010000-7001', '1100110011', 93366684.67796054, 2, 3, 1, 0.00000000, 5000.00000000, 93361684.67796054, 'Your Account was DEBITED successfully', '1122112211', NULL, 0, 1, '2024-05-24 11:43:18'),
(116, 'REQ/1201010000-7001', '1122112211', 5000.00000000, 1, 3, 1, 0.00000000, 5000.00000000, 10000.00000000, 'Your Account was CREDITED successfully', '1122112211', NULL, 0, 1, '2024-05-24 11:43:18'),
(117, 'TRX/526561234-0524', '1100110011', 93361584.67796054, 2, 1, 1, 100.00000000, 5000.00000000, 93356484.67796054, 'The Sum of USD5,000.00 was debited from your account to SAMPLE DEMO | Ref. No.: TRX/526561234-0524 | Charges: USD100.00', '1122112211', NULL, 0, 1, '2024-05-26 12:56:34'),
(118, 'TRX/526591214-0524', '1100110011', 93356484.67796054, 2, 1, 1, 100.00000000, 5000.00000000, 93351384.67796054, 'The Sum of USD5,000.00 was debited from your account to SAMPLE DEMO | Ref. No.: TRX/526591214-0524 | Charges: USD100.00', '1122112211', NULL, 0, 1, '2024-05-26 12:59:14'),
(119, 'TRX/1226591214-0524', '1122112211', 15000.00000000, 1, 1, 1, 0.00000000, 5000.00000000, 20000.00000000, 'Your Account has been CREDITED with the Sum of USD5,000.00 from TOP ADMIN | Ref. No.: TRX/1226591214-0524', '1122112211', NULL, 0, 1, '2024-05-26 12:59:14'),
(120, 'TRX/1226151343-0524', '1122112211', 19490.00000000, 2, 1, 1, 10.00000000, 500.00000000, 18980.00000000, 'The Sum of USD500.00 was debited from your account to TOP ADMIN | Ref. No.: TRX/1226151343-0524 | Charges: USD10.00', '1100110011', NULL, 0, 1, '2024-05-26 13:15:43'),
(121, 'TRX/526151343-0524', '1100110011', 93351884.67796054, 1, 1, 1, 0.00000000, 500.00000000, 93352384.67796054, 'Your Account has been CREDITED with the Sum of USD500.00 from SAMPLE DEMO | Ref. No.: TRX/526151343-0524', '1100110011', NULL, 0, 1, '2024-05-26 13:15:43'),
(122, 'TRX/510050019-1224', '1010101010', 93352384.67796054, 2, 1, 1, 20.00000000, 1000.00000000, 93351364.67796054, 'The Sum of USD1,000.00 was debited from your account to PARRES MIA | Ref. No.: TRX/510050019-1224 | Charges: USD20.00', '1111111111', NULL, 0, 1, '2024-12-10 00:05:19'),
(123, 'TRX/1310050019-1224', '1111111111', 0.00000000, 1, 1, 1, 0.00000000, 1000.00000000, 1000.00000000, 'Your Account has been CREDITED with the Sum of USD1,000.00 from TOP ADMIN | Ref. No.: TRX/1310050019-1224', '1111111111', NULL, 0, 1, '2024-12-10 00:05:19'),
(124, 'TRX/511260259-1224', '1010101010', 93351364.67796054, 2, 1, 1, 20.00000000, 1000.00000000, 93350344.67796054, 'The Sum of USD1,000.00 was debited from your account to PARRES MIA | Ref. No.: TRX/511260259-1224 | Charges: USD20.00', '1111111111', NULL, 0, 1, '2024-12-11 02:26:59'),
(125, 'TRX/1311260259-1224', '1111111111', 1000.00000000, 1, 1, 0, 0.00000000, 1000.00000000, 2000.00000000, 'Your account has been CREDITED with the Sum of USD1,000.00 from TOP ADMIN | Ref. No.: TRX/1311260259-1224', '1111111111', NULL, 0, 1, '2024-12-11 02:26:59'),
(126, 'TRX/513570133-1224', '1010101010', 93350344.67796054, 2, 1, 1, 1328598.74000000, 66429937.00000000, 25591808.93796054, 'The Sum of USD66,429,937.00 was debited from your account to LAWRENCE GIBSON | Ref. No.: TRX/513570133-1224 | Charges: USD1,328,598.74', '9869849912', NULL, 0, 1, '2024-12-13 01:57:33'),
(127, 'TRX/1413570133-1224', '9869849912', 15326974.75000000, 1, 1, 1, 0.00000000, 66429937.00000000, 81756911.75000000, 'Your Account has been CREDITED with the Sum of USD66,429,937.00 from Horizon Trust | Ref. No.: TRX/1413570133-1224', '9869849912', NULL, 0, 1, '2024-12-13 01:57:33'),
(128, 'TRX/516332009-1224', '1010101010', 25591808.93796054, 2, 1, 1, 76000.00000000, 3800000.00000000, 21715808.93796054, 'The Sum of USD3,800,000.00 was debited from your account to SPAC WELDING I. | Ref. No.: TRX/516332009-1224 | Charges: USD76,000.00', '210528629', NULL, 0, 1, '2024-12-16 20:33:09'),
(129, 'TRX/1616332009-1224', '210528629', 0.00000000, 1, 1, 1, 0.00000000, 3800000.00000000, 3800000.00000000, 'Your Account has been CREDITED with the Sum of USD3,800,000.00 from Horizon Trust | Ref. No.: TRX/1616332009-1224', '210528629', NULL, 0, 1, '2024-12-16 20:33:09'),
(130, 'TRX/1616352023-1224', '210528629', 3800000.00000000, 2, 1, 1, 60000.00000000, 3000000.00000000, 740000.00000000, 'The Sum of USD3,000,000.00 was debited from your account to LAWRENCE GIBSON | Ref. No.: TRX/1616352023-1224 | Charges: USD60,000.00', '9869849912', NULL, 0, 1, '2024-12-16 20:35:23'),
(131, 'TRX/1416352023-1224', '9869849912', 81756911.75000000, 1, 1, 1, 0.00000000, 3000000.00000000, 84756911.75000000, 'Your Account has been CREDITED with the Sum of USD3,000,000.00 from SPAC WELDING I. | Ref. No.: TRX/1416352023-1224', '9869849912', NULL, 0, 1, '2024-12-16 20:35:23'),
(132, 'BIL/1416203947-1224', '9869849912', 84756911.75000000, 2, 4, 1, 1.50000000, 150.00000000, 84756760.25000000, 'The Sum of 151.50 USD was debited from your account to 47 | Ref. No.: BIL/1416203947-1224 | Charges: 1', '47', NULL, 1, 1, '2024-12-16 20:39:47'),
(133, 'TRX/1317250835-1224', '1111111111', 2000.00000000, 2, 1, 1, 20.00000000, 1000.00000000, 980.00000000, 'The Sum of USD1,000.00 was debited from your account to PARRES MIA | Ref. No.: TRX/1317250835-1224 | Charges: USD20.00', '1111111111', NULL, 0, 1, '2024-12-17 08:25:35'),
(134, 'TRX/1317250835-1224', '1111111111', 2000.00000000, 1, 1, 1, 0.00000000, 1000.00000000, 3000.00000000, 'Your Account has been CREDITED with the Sum of USD1,000.00 from PARRES MIA | Ref. No.: TRX/1317250835-1224', '1111111111', NULL, 0, 1, '2024-12-17 08:25:35'),
(135, 'TRX/1317430840-1224', '1111111111', 10000.00000000, 2, 1, 1, 20.00000000, 1000.00000000, 8980.00000000, 'The Sum of USD1,000.00 was debited from your account to ATARAH JOHNNY | Ref. No.: TRX/1317430840-1224 | Charges: USD20.00', '2222222222', NULL, 0, 1, '2024-12-17 08:43:40'),
(136, 'TRX/1717430840-1224', '2222222222', 0.00000000, 1, 1, 1, 0.00000000, 1000.00000000, 1000.00000000, 'Your Account has been CREDITED with the Sum of USD1,000.00 from PARRES MIA | Ref. No.: TRX/1717430840-1224', '2222222222', NULL, 0, 1, '2024-12-17 08:43:40'),
(137, 'TRX/1317440955-1224', '1111111111', 8980.00000000, 2, 1, 1, 10.00000000, 500.00000000, 8470.00000000, 'The Sum of USD500.00 was debited from your account to ATARAH JONES | Ref. No.: TRX/1317440955-1224 | Charges: USD10.00', '2222222222', NULL, 0, 1, '2024-12-17 09:44:55'),
(138, 'TRX/1817440955-1224', '2222222222', 0.00000000, 1, 1, 1, 0.00000000, 500.00000000, 500.00000000, 'Your account has been CREDITED with the Sum of USD500.00 from PARRES MIA | Ref. No.: TRX/1817440955-1224', '2222222222', NULL, 0, 1, '2024-12-17 09:44:55'),
(139, 'TRX/1318561018-1224', '1111111111', 8470.00000000, 2, 1, 1, 20.00000000, 1000.00000000, 7450.00000000, 'The Sum of USD1,000.00 was debited from your account to ATARAH JONES | Ref. No.: TRX/1318561018-1224 | Charges: USD20.00', '2222222222', NULL, 0, 1, '2024-12-18 10:56:18'),
(140, 'TRX/1818561018-1224', '2222222222', 500.00000000, 1, 1, 1, 0.00000000, 1000.00000000, 1500.00000000, 'Your account has been CREDITED with the Sum of USD1,000.00 from PARRES MIA | Ref. No.: TRX/1818561018-1224', '2222222222', NULL, 0, 1, '2024-12-18 10:56:18'),
(141, 'TRX/1318051343-1224', '1111111111', 7450.00000000, 2, 1, 1, 10.00000000, 500.00000000, 6940.00000000, 'The Sum of USD500.00 was debited from your account to ATARAH JONES | Ref. No.: TRX/1318051343-1224 | Charges: USD10.00', '2222222222', NULL, 0, 1, '2024-12-26 00:00:00'),
(142, 'TRX/1318051343-1224', '2222222222', 1500.00000000, 1, 1, 1, 0.00000000, 500.00000000, 2000.00000000, 'The Sum of USD500.00 was debited from your account to ATARAH JONES | Ref. No.: TRX/1318051343-1224 | Charges: USD10.00', '2222222222', NULL, 0, 1, '2024-12-26 00:00:00'),
(144, 'TRX/1521012107-1224', '30887521', 600000.00000000, 1, 1, 1, 0.00000000, 2.00000000, 3100000.00000000, 'Your Account has been CREDITED with the Sum of USD2,500,000.00 from Horizon Trust | Ref. No.: TRX/1521012107-1224', '30887521', NULL, 0, 1, '2023-08-21 08:01:07'),
(145, 'TRX/523452201-1224', '1010101010', 19165808.93796054, 2, 1, 1, 50000.00000000, 2.00000000, 16615808.93796054, 'The Sum of USD2,500,000.00 was debited from your account to ANDERSON MILLER | Ref. No.: TRX/523452201-1224 | Charges: USD50,000.00', '30887521', NULL, 0, 1, '2023-09-20 22:45:01'),
(146, 'TRX/1523452201-1224', '30887521', 3100000.00000000, 1, 1, 0, 0.00000000, 2.00000000, 5600000.00000000, 'Your account has been CREDITED with the Sum of USD2,500,000.00 from Horizon Trust | Ref. No.: TRX/1523452201-1224', '30887521', NULL, 0, 1, '2023-08-23 22:45:01'),
(147, 'TRX/1324330831-1224', '1111111111', 6940.00000000, 2, 1, 1, 20.00000000, 1000.00000000, 5920.00000000, 'The Sum of USD1,000.00 was debited from your account to ATARAH JONES | Ref. No.: TRX/1324330831-1224 | Charges: USD20.00', '2222222222', NULL, 0, 1, '2024-12-04 00:00:00'),
(148, 'TRX/1324330831-1224', '2222222222', 2000.00000000, 1, 1, 1, 0.00000000, 1000.00000000, 3000.00000000, 'The Sum of USD1,000.00 was debited from your account to ATARAH JONES | Ref. No.: TRX/1324330831-1224 | Charges: USD20.00', '2222222222', NULL, 0, 1, '2024-12-04 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_charges`
--

CREATE TABLE `transaction_charges` (
  `id` int(11) NOT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `charges_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `min_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `max_amount` decimal(28,2) NOT NULL DEFAULT 0.00,
  `daily_limit` decimal(20,2) NOT NULL DEFAULT 0.00,
  `monthly_limit` decimal(28,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `transaction_charges`
--

INSERT INTO `transaction_charges` (`id`, `slug`, `charges_percentage`, `min_amount`, `max_amount`, `daily_limit`, `monthly_limit`, `created_at`, `updated_at`) VALUES
(2, 'REQUEST MONEY', 1.00, 5000.00, 50000.00, 20000.00, 1000000.00, '2023-02-22 09:32:18', NULL),
(4, 'MAKE PAYMENT', 3.00, 1000.00, 100000.00, 100000.00, 1000000.00, '2023-02-23 07:58:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transfer_charges`
--

CREATE TABLE `transfer_charges` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `charges` decimal(20,2) NOT NULL DEFAULT 0.00,
  `min_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `max_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `daily_limit` decimal(20,2) DEFAULT 0.00,
  `monthly_limit` decimal(20,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `transfer_charges`
--

INSERT INTO `transfer_charges` (`id`, `title`, `charges`, `min_amount`, `max_amount`, `daily_limit`, `monthly_limit`, `created_at`, `updated_at`) VALUES
(1, 'ACCOUNT', 2.00, 5000.00, 100000.00, 15000.00, 500000.00, '2023-02-27 14:40:46', '2023-03-06 14:03:06'),
(2, 'OTHER BANK', 5.00, 4000.00, 8000.00, 15000.00, 500000.00, '2023-02-27 14:43:29', NULL),
(3, 'QRCODE', 0.50, 500.00, 1000000.00, 5000000.00, 100000000.00, '2023-08-08 11:53:59', '2024-02-02 11:09:31'),
(4, 'INTERNATIONAL', 3.00, 1000.00, 10000000.00, 10000000.00, 500000000.00, '2023-08-08 11:55:13', '2023-08-08 11:56:03'),
(5, 'MOBILE', 2.50, 500.00, 5000.00, 100000.00, 20000000.00, '2023-08-08 11:56:47', '2023-08-08 11:57:06'),
(6, 'EXCHANGE', 1.00, 100.00, 500000.00, 1000000.00, 100000000.00, '2023-08-08 11:57:57', '2023-11-27 16:36:09');

-- --------------------------------------------------------

--
-- Table structure for table `t_c`
--

CREATE TABLE `t_c` (
  `id` int(11) NOT NULL,
  `terms_conditions` longtext DEFAULT NULL,
  `privacy_policy` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_c`
--

INSERT INTO `t_c` (`id`, `terms_conditions`, `privacy_policy`, `created_at`, `updated_at`) VALUES
(1, '<h2 style=\"margin-top:0in;margin-right:0in;margin-bottom:6.0pt;margin-left:\r\n0in\" class=\"\"><span style=\"font-size: 12pt; line-height: 115%; font-family: &quot;Arial Black&quot;;\" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">INTRODUCTION</span><span style=\"font-size: 12pt; line-height: 115%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\"><o:p></o:p></span></h2>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">The term \"Internet of things&nbsp; (IoT)\" refers to a certain type of\r\nnetwork that connects everything to the Internet based on established protocols\r\nand uses information-sensing devices to exchange and share information in order\r\nto accomplish intelligent recognition, placement, tracing, monitoring, and\r\nadministration (Alzahrani et al., 2019<span class=\"markedcontent\">)</span>.<o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">The concept of the Internet of Things (IOT)\r\nwas initially put out in 1999 by a member of the RFID development group. The\r\nIOT idea is becoming increasingly relevant to the real world because to recent\r\ndevelopments in mobile devices, embedded and ubiquitous connectivity, cloud\r\ncomputing, and data analytics (</span><a href=\"http://www.ida.gov.sg/\"><span style=\"font-size:12.0pt;line-height:150%;font-family:\" times=\"\" new=\"\" roman\",\"serif\";=\"\" color:black;mso-themecolor:text1\"=\"\">www.ida.gov.sg</span></a><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">).<o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">The Internet of Things is a new Internet\r\nrevolution because it allows items to send information about themselves, to be\r\nidentified, and to gain intelligence by aiding in or making context-related\r\ndecisions.<o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">Authentication, privacy, authorization,\r\noperating system vulnerabilities, data integrity, and other issues are only a\r\nfew of the difficulties associated with IOT. <o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">If the above mentioned difficulties are not\r\nappropriately handled while creating IOT apps, they might have devastating\r\nconsequences. To ensure that the system is not exposed to unnecessary risk, it\r\nis crucial to address each layer of the design.<o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \" times=\"\" new=\"\" roman\",=\"\" \"serif\";\"=\"\">Anything may be connected to anybody,\r\nanywhere, at any time, and with anything via any service, network, or method\r\nthanks to the Internet of Things.<o:p></o:p></span></p>                                                                                                                                        ', '<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \"Times New Roman\", \"serif\";\">1.Â Â Â Â Â Â Â Â  The\r\nperception layer is the physical layer, which contains sensors for perceiving\r\nand gathering information about the surroundings. It detects some physical\r\nfactors or recognizes other smart items in the environment.Â  It is made up of a variety of sensors and\r\ndevices, notably edge devices, actuators, and sensors, that work together to\r\ncollect a range of frequencies and pass them on to the reception portion of the\r\nsystem.<o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \"Times New Roman\", \"serif\";\">In the QardioCore app, the perception layer\r\nmakes use of devices such as wearables around the chest. The QardioCore ECG monitor\r\nis a prescription-only gadget, and the data it generates is sent to a\r\nphysician, who will make a diagnosis based on clinical judgment and expertise. The\r\nDoctors and other healthcare professionals may remotely access medically\r\ncorrect live data with the QardioCore app wireless ECG monitor since it has\r\nbeen scientifically shown to accurately capture and assess the user\'s whole\r\nheart activity in real time. The chest is too small for pectus excavatum,\r\nmeasuring 27.5-43 in (70-109 cm) (sunken chest).<o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \"Times New Roman\", \"serif\";\">2.Â Â Â Â Â Â Â Â  Connecting\r\nservers, network devices, and smart objects is the responsibility of the\r\nnetwork layer. Additionally, it is used to transmit and analyse sensor data. QardioCore\r\napp uses secure communication protocols to deliver data from the perception\r\nlayer to the application layer.<o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \"Times New Roman\", \"serif\";\">3.Â Â Â Â Â Â Â Â  The\r\napplication layer is in charge of providing the user with application-specific\r\nservices. It specifies many applications for the Internet of Things, such as\r\nsmart homes, smart cities, and smart health. By interacting with end users,\r\nthis layer is able to provide the right services to IoT application users\r\n(Farahani et al. 2017). The QardioCore app manages the data collated on a\r\nremote Database and analyzes the user\'s total heart performance in real time,\r\nallowing doctors and healthcare practitioners to remotely obtain medically\r\nprecise live data. Note that remote data is often safeguarded by the platform\r\nprovider or through the use of specialized solutions.<o:p></o:p></span></p>\r\n\r\n<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size: 12pt; line-height: 150%; font-family: \"Times New Roman\", \"serif\";\">The system includes an internet-scale data\r\ngathering gateway for smartphones. System for storing and searching data as\r\nwell as a backend analytical tool for prognostic and diagnostic applications.\r\nWith sensors linked to the patient\'s body to collect signals, the benefits of\r\nelectronic and IT services in the medical industry are highlighted.<o:p></o:p></span></p>                                                                                                      ', '2023-02-24 21:13:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `marital_status` varchar(10) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `zipcode` varchar(10) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `full_phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `country` int(11) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `contact_address` text DEFAULT NULL,
  `next_of_kin` varchar(100) DEFAULT NULL,
  `password` varchar(200) DEFAULT NULL,
  `account_type` int(11) DEFAULT NULL,
  `currency` int(1) DEFAULT NULL,
  `balance` decimal(28,8) NOT NULL DEFAULT 0.00000000,
  `euro_balance` decimal(20,2) NOT NULL DEFAULT 0.00,
  `hide_balance` int(11) NOT NULL DEFAULT 0,
  `transfer_pin` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `verified` int(11) NOT NULL DEFAULT 0,
  `email_verified` int(11) NOT NULL DEFAULT 0 COMMENT '0=>UNVERIFIED\r\n1=>VERIFIED',
  `sms_verified` int(11) NOT NULL DEFAULT 0 COMMENT '0=>UNVERIFIED\r\n1=>VERIFIED',
  `kyc_status` int(11) NOT NULL DEFAULT 0,
  `login_2fa` int(11) NOT NULL DEFAULT 0 COMMENT '0=>DISABLED\r\n1=>ENABLED',
  `sort_code` varchar(50) DEFAULT NULL,
  `swift_code` varchar(50) DEFAULT NULL,
  `routine_code` varchar(50) DEFAULT NULL,
  `wire_transfer_codes` int(11) NOT NULL DEFAULT 0,
  `crypto_transfer` int(11) NOT NULL DEFAULT 1,
  `passport` varchar(100) DEFAULT NULL,
  `user_role` int(11) DEFAULT 0,
  `lastlogin` datetime DEFAULT NULL,
  `card_no` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=>INACTIVE\r\n1=>ACTIVE\r\n2=>BANNED'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `userid`, `fullname`, `gender`, `marital_status`, `birthdate`, `zipcode`, `phone`, `full_phone`, `email`, `country`, `state`, `city`, `contact_address`, `next_of_kin`, `password`, `account_type`, `currency`, `balance`, `euro_balance`, `hide_balance`, `transfer_pin`, `created_at`, `updated_at`, `verified`, `email_verified`, `sms_verified`, `kyc_status`, `login_2fa`, `sort_code`, `swift_code`, `routine_code`, `wire_transfer_codes`, `crypto_transfer`, `passport`, `user_role`, `lastlogin`, `card_no`, `status`) VALUES
(5, '1010101010', 'Avalon Equity', '1', '2', '1974-02-12', '1', '07064205007', '+2347064205007', 'customer@horizontrustequity.com', 147, '1', '10', 'United State', NULL, '018dc6ab29fce5cad084312b0c17bec0d8e81f5c331bf1bca37a779098c788f8', 5, 1, 16615808.93796054, 45871.56, 0, '81dc9bdb52d04dc20036dbd8313ed055', '2023-04-27 09:54:13', '2024-12-08 16:43:59', 0, 1, 1, 1, 1, NULL, '123456', '123456', 0, 0, '1100110011_5.jpg', 1, '2025-03-05 18:11:14', '5290 2247 5606 5690', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users_logs`
--

CREATE TABLE `users_logs` (
  `id` bigint(20) NOT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `user_ip` varchar(50) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `country_code` varchar(20) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `browser_agent` varchar(100) DEFAULT NULL,
  `os` varchar(100) DEFAULT NULL,
  `activity_description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users_logs`
--

INSERT INTO `users_logs` (`id`, `userid`, `user_ip`, `city`, `country`, `country_code`, `longitude`, `latitude`, `browser_agent`, `os`, `activity_description`, `created_at`) VALUES
(1, '2121212121', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-01 09:18:24'),
(2, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-01 09:48:22'),
(3, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'WIRE TRANSFER', '2023-11-01 10:43:11'),
(4, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-09 13:18:59'),
(5, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-09 13:19:55'),
(6, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-09 13:21:08'),
(7, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-09 13:36:38'),
(8, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'WIRE TRANSFER', '2023-11-09 16:06:39'),
(9, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'WIRE TRANSFER', '2023-11-09 16:07:54'),
(10, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2023-11-10 09:02:40'),
(11, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2023-11-10 09:08:57'),
(12, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2023-11-10 09:14:38'),
(13, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2023-11-10 09:44:38'),
(14, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2023-11-10 09:46:44'),
(15, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-11 09:44:40'),
(16, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-11 09:45:09'),
(17, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-11 10:05:01'),
(18, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-11 10:19:32'),
(19, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'WIRE TRANSFER', '2023-11-11 10:22:02'),
(20, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'SIGNED OUT', '2023-11-13 08:28:37'),
(21, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-14 08:41:24'),
(22, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-14 12:41:07'),
(23, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-21 20:17:37'),
(24, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-21 21:24:05'),
(25, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'SIGNED OUT', '2023-11-21 21:24:16'),
(26, '1111111111', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-21 21:40:34'),
(27, '1111111111', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'SIGNED OUT', '2023-11-21 22:04:16'),
(28, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-21 22:04:30'),
(29, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'SIGNED OUT', '2023-11-21 22:19:29'),
(30, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-21 22:46:38'),
(31, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-21 22:46:52'),
(32, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-23 16:47:40'),
(33, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2023-11-23 16:58:30'),
(34, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-25 15:14:14'),
(35, '1111111111', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-25 15:29:32'),
(36, '1111111111', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'SIGNED OUT', '2023-11-25 15:41:02'),
(37, '1111111111', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-25 15:41:21'),
(38, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-25 16:12:02'),
(39, '1111111111', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'SIGNED OUT', '2023-11-25 16:13:41'),
(40, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-25 16:29:56'),
(41, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-25 16:45:25'),
(42, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-25 16:45:33'),
(43, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-25 16:46:06'),
(44, '8057712719', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-25 16:53:05'),
(45, '8057712719', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-25 16:56:31'),
(46, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-25 16:57:12'),
(47, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 118.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-25 16:57:33'),
(48, '1111111111', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-25 20:52:43'),
(49, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-25 21:11:35'),
(50, '1111111111', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'SIGNED OUT', '2023-11-25 21:35:32'),
(51, '1100110011', '102.90.43.74', 'Enugu', 'Nigeria', 'NG', '7.4922', '6.44', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-26 20:39:17'),
(52, '8057712719', '102.90.44.155', '', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-11-26 20:59:35'),
(53, '1100110011', '102.90.45.143', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-26 21:13:29'),
(54, '8057712719', '102.90.44.34', '', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'SIGNED OUT', '2023-11-26 21:29:54'),
(55, '1100110011', '102.90.43.74', 'Enugu', 'Nigeria', 'NG', '7.4922', '6.44', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-26 22:05:27'),
(56, '1100110011', '102.90.43.74', 'Enugu', 'Nigeria', 'NG', '7.4922', '6.44', 'Mozilla Firefox Version: 119.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-26 22:10:47'),
(57, '1100110011', '197.210.85.96', '', 'Nigeria', 'NG', '8', '10', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-27 07:30:16'),
(58, '1100110011', '197.210.85.96', '', 'Nigeria', 'NG', '8', '10', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-27 07:30:47'),
(59, '8057712719', '197.210.78.220', '', '', '', '', '', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2023-11-27 14:49:14'),
(60, '1100110011', '102.91.69.168', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-27 14:55:17'),
(61, '1100110011', '197.210.84.22', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-27 15:03:36'),
(62, '1100110011', '197.210.53.94', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-27 15:06:16'),
(63, '1100110011', '197.210.77.223', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-27 15:11:47'),
(64, '1100110011', '102.91.70.95', '', '', '', '', '', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-27 15:15:51'),
(65, '1100110011', '102.91.70.95', '', '', '', '', '', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-27 15:18:52'),
(66, '22705596553277', '102.91.69.168', '', '', '', '', '', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-27 15:27:05'),
(67, '1100110011', '197.210.53.185', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-27 15:52:48'),
(68, '1100110011', '197.210.78.67', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-27 15:55:28'),
(69, '8057712719', '197.210.79.111', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-27 15:59:15'),
(70, '8057712719', '197.210.79.111', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2023-11-27 16:00:31'),
(71, '8057712719', '197.210.79.111', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-27 16:01:56'),
(72, '22705596553277', '102.91.69.69', '', '', '', '', '', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2023-11-27 16:06:45'),
(73, '8057712719', '197.210.84.205', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-11-27 16:34:55'),
(74, '8057712719', '197.210.84.205', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'MONEY EXCHANGE', '2023-11-27 16:35:42'),
(75, '22705596553277', '102.91.70.178', '', '', '', '', '', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'MONEY EXCHANGE', '2023-11-27 16:36:52'),
(76, '8057712719', '197.210.84.205', '', '', '', '', '', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'SIGNED OUT', '2023-11-27 16:42:13'),
(77, '22705596553277', '102.219.153.121', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 13.1.3', 'MAC OS', 'USER SIGN IN', '2023-11-28 02:17:52'),
(78, '8057712719', '102.89.46.47', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-12-02 20:02:04'),
(79, '8057712719', '102.89.46.47', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'SIGNED OUT', '2023-12-02 20:02:40'),
(80, '1100110011', '102.89.46.81', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2023-12-02 20:40:59'),
(81, '1100110011', '197.210.53.58', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-02 22:22:21'),
(82, '22705596553277', '197.210.77.3', '', 'Nigeria', 'NG', '8', '10', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-02 22:27:32'),
(83, '22705596553277', '102.89.46.82', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 119.0.0.0', 'LINUX OS', 'USER SIGN IN', '2023-12-02 22:40:34'),
(84, '8057712719', '197.210.227.38', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2023-12-06 10:58:09'),
(85, '8057712719', '197.210.227.38', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 4.0', 'LINUX OS', 'SIGNED OUT', '2023-12-06 10:58:40'),
(86, '22705596553277', '102.91.53.141', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-09 02:41:53'),
(87, '1100110011', '102.91.52.118', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-09 02:50:07'),
(88, '1100110011', '102.91.53.66', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-09 09:31:23'),
(89, '1100110011', '102.91.53.66', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-09 10:01:18'),
(90, '22705596553277', '102.91.52.106', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-09 10:06:43'),
(91, '22705596553277', '102.91.55.71', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2023-12-09 10:09:51'),
(92, '228055961131298', '102.91.55.71', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-09 10:10:18'),
(93, '228055961131298', '197.211.59.155', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2023-12-09 10:23:43'),
(94, '228055961131298', '197.211.59.155', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'SIGNED OUT', '2023-12-09 10:24:16'),
(95, '228055961131298', '197.211.59.155', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2023-12-09 10:25:37'),
(96, '228055961131298', '105.112.189.145', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 117.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-09 13:35:55'),
(97, '228055961131298', '105.112.189.145', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 117.0.0.0', 'WINDOWS OS', 'MONEY EXCHANGE', '2023-12-09 13:36:44'),
(98, '228055961131298', '105.112.189.145', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 117.0.0.0', 'WINDOWS OS', 'MONEY EXCHANGE', '2023-12-09 13:37:33'),
(99, '228055961131298', '129.205.124.224', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2023-12-09 15:46:44'),
(100, '228055961131298', '129.205.124.224', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 91.0.4472.120', 'LINUX OS', 'USER SIGN IN', '2023-12-09 17:05:54'),
(101, '228055961131298', '129.205.124.224', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2023-12-09 17:18:30'),
(102, '228055961131298', '175.223.33.190', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Unknown Version: ?', 'MAC OS', 'USER SIGN IN', '2023-12-11 03:30:43'),
(103, '228055961131298', '223.39.251.225', 'Busan', 'South Korea', 'KR', '129.0433', '35.1001', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2023-12-11 05:35:00'),
(104, '228055961131298', '223.39.251.225', 'Busan', 'South Korea', 'KR', '129.0433', '35.1001', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2023-12-11 05:36:43'),
(105, '228055961131298', '223.39.251.225', 'Busan', 'South Korea', 'KR', '129.0433', '35.1001', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2023-12-11 05:40:05'),
(106, '228055961131298', '112.168.79.136', 'Jung-gu', 'South Korea', 'KR', '126.9937', '37.5576', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-11 12:41:57'),
(107, '228055961131298', '175.223.33.190', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Unknown Version: ?', 'MAC OS', 'USER SIGN IN', '2023-12-12 22:35:08'),
(108, '228055961131298', '175.223.33.190', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Unknown Version: ?', 'MAC OS', 'USER SIGN IN', '2023-12-13 06:58:44'),
(109, '228055961131298', '175.223.33.190', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Unknown Version: ?', 'MAC OS', 'USER SIGN IN', '2023-12-13 07:00:54'),
(110, '228055961131298', '175.223.33.190', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Unknown Version: ?', 'MAC OS', 'USER SIGN IN', '2023-12-13 07:01:22'),
(111, '228055961131298', '197.211.58.101', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2023-12-13 12:43:52'),
(112, '228055961131298', '112.168.79.136', 'Jung-gu', 'South Korea', 'KR', '126.9937', '37.5576', 'Google Chrome Version: 119.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-13 14:17:11'),
(113, '228055961131298', '197.211.58.101', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2023-12-13 16:24:00'),
(114, '228055961131298', '197.211.58.101', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2023-12-13 16:27:20'),
(115, '228055961131298', '197.211.58.101', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2023-12-13 16:29:49'),
(116, '228055961131298', '197.211.58.101', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2023-12-13 16:33:50'),
(117, '228055961131298', '197.211.58.101', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'WIRE TRANSFER', '2023-12-13 16:37:04'),
(118, '228055961131298', '175.223.33.190', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Unknown Version: ?', 'MAC OS', 'USER SIGN IN', '2023-12-13 22:10:17'),
(119, '22705596553277', '197.210.77.215', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 120.0', 'WINDOWS OS', 'USER SIGN IN', '2023-12-18 19:30:43'),
(120, '228055961131298', '197.211.58.106', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2023-12-23 07:16:15'),
(121, '228055961131298', '180.228.205.50', 'Sacheon-si', 'South Korea', 'KR', '128.0664', '35.0017', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2023-12-23 08:08:19'),
(122, '228055961131298', '180.228.205.50', 'Sacheon-si', 'South Korea', 'KR', '128.0664', '35.0017', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2023-12-23 08:09:20'),
(123, '228055961131298', '112.168.79.136', 'Jung-gu', 'South Korea', 'KR', '126.9937', '37.5576', 'Google Chrome Version: 120.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-01-03 11:37:05'),
(124, '22705596553277', '102.91.5.57', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 121.0', 'WINDOWS OS', 'SIGNED OUT', '2024-01-09 08:57:27'),
(125, '22705596553277', '197.210.77.129', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 121.0', 'WINDOWS OS', 'USER SIGN IN', '2024-01-22 05:35:19'),
(126, '228055961131298', '27.71.121.159', 'Bac Ninh', 'Vietnam', 'VN', '106.0746', '21.1858', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-23 13:15:56'),
(127, '228055961131298', '197.211.58.101', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.0', 'MAC OS', 'USER SIGN IN', '2024-01-24 21:39:30'),
(128, '228055961131298', '112.168.79.136', 'Seongnam-si', 'South Korea', 'KR', '127.1377', '37.4331', 'Google Chrome Version: 120.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-01-25 15:14:29'),
(129, '228055961131298', '112.168.79.136', 'Seongnam-si', 'South Korea', 'KR', '127.1377', '37.4331', 'Google Chrome Version: 120.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-01-25 15:16:29'),
(130, '228055961131298', '112.168.79.136', 'Seongnam-si', 'South Korea', 'KR', '127.1377', '37.4331', 'Google Chrome Version: 120.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-01-25 15:16:40'),
(131, '228055961131298', '211.234.195.89', 'Dongjak-gu', 'South Korea', 'KR', '126.9565', '37.5003', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-26 13:13:56'),
(132, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.799', '37.4952', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-26 15:07:03'),
(133, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.799', '37.4952', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-26 15:53:30'),
(134, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.799', '37.4952', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-26 15:57:52'),
(135, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-29 19:05:37'),
(136, '228055961131298', '211.234.196.110', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-30 02:11:46'),
(137, '228055961131298', '211.234.196.110', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-30 02:30:34'),
(138, '228055961131298', '211.234.196.110', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-30 05:52:35'),
(139, '228055961131298', '211.234.196.110', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-30 06:08:03'),
(140, '228055961131298', '211.234.196.110', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-30 08:37:46'),
(141, '1100110011', '197.210.78.162', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-01-30 12:04:11'),
(142, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-30 13:24:49'),
(143, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-30 14:17:40'),
(144, '228055961131298', '211.234.196.238', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-30 18:24:35'),
(145, '228055961131298', '211.234.196.238', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-30 18:26:27'),
(146, '228055961131298', '211.234.196.238', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-30 18:28:01'),
(147, '228055961131298', '211.234.197.95', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-31 03:22:30'),
(148, '228055961131298', '211.234.197.95', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-31 03:26:04'),
(149, '228055961131298', '211.234.197.95', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-31 11:06:12'),
(150, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-31 14:54:20'),
(151, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-31 14:56:07'),
(152, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-31 17:09:10'),
(153, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-01-31 17:14:22'),
(154, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 00:59:11'),
(155, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 03:01:16'),
(156, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 05:54:01'),
(157, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 06:21:25'),
(158, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 07:12:54'),
(159, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 09:14:08'),
(160, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 09:15:43'),
(161, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 09:33:39'),
(162, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 09:44:32'),
(163, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 11:18:49'),
(164, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 11:22:30'),
(165, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 12:19:07'),
(166, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 12:48:24'),
(167, '228055961131298', '211.234.180.102', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-01 14:34:22'),
(168, '228055961131298', '211.234.196.74', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-02 01:56:21'),
(169, '228055961131298', '211.234.196.74', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-02 05:18:39'),
(170, '228055961131298', '211.234.196.74', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-02 05:26:04'),
(171, '228055961131298', '211.234.196.74', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-02 05:37:45'),
(172, '228055961131298', '211.234.196.74', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-02 06:56:26'),
(173, '228055961131298', '211.234.196.74', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-02 08:33:13'),
(174, '228055961131298', '211.234.196.74', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-02 09:51:57'),
(175, '1100110011', '197.210.70.23', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 122.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-02 09:53:20'),
(176, '228055961131298', '211.234.196.74', 'Gangnam-gu', 'South Korea', 'KR', '127.0501', '37.4838', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-02 09:54:53'),
(177, '22705596553277', '197.210.70.23', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-02 10:22:53'),
(178, '013235556141', '197.210.70.23', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-02 10:37:36'),
(179, '22705596553277', '197.210.70.23', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2024-02-02 10:46:38'),
(180, '22705596553277', '102.91.4.191', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2024-02-02 10:56:35'),
(181, '013235556141', '197.210.71.36', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'DEPOSIT BY QRCODE', '2024-02-02 11:06:59'),
(182, '22705596553277', '197.210.71.36', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2024-02-02 11:23:54'),
(183, '22705596553277', '197.210.76.58', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2024-02-02 11:35:56'),
(184, '22705596553277', '197.210.53.91', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'MOBILE PAYMENT TRANSFER', '2024-02-02 11:46:51'),
(185, '013235556141', '102.219.153.116', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 17.0', 'MAC OS', 'USER SIGN IN', '2024-02-02 11:54:50'),
(186, '228055961131298', '61.253.159.79', 'Changwon', 'South Korea', 'KR', '128.591', '35.2999', 'Apple Safari Version: 604.1', 'MAC OS', 'USER SIGN IN', '2024-02-02 12:19:27'),
(187, '228055961131298', '61.253.159.79', 'Changwon', 'South Korea', 'KR', '128.591', '35.2999', 'Apple Safari Version: 604.1', 'MAC OS', 'USER SIGN IN', '2024-02-02 12:20:24'),
(188, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-02 17:19:10'),
(189, '228055961131298', '211.234.180.118', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-03 02:43:56'),
(190, '228055961131298', '211.234.180.118', 'Mapo-gu', 'South Korea', 'KR', '126.9502', '37.5529', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-03 11:34:11'),
(191, '228055961131298', '223.38.39.115', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-03 17:15:30'),
(192, '228055961131298', '223.38.39.173', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-04 02:40:03'),
(193, '228055961131298', '223.38.40.20', 'Gangnam-gu', 'South Korea', 'KR', '127.0494', '37.5091', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-05 03:25:27'),
(194, '228055961131298', '211.234.192.121', 'Seocho-gu', 'South Korea', 'KR', '127.0168', '37.4906', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-06 00:22:14'),
(195, '228055961131298', '115.88.234.2', 'Anyang-si', 'South Korea', 'KR', '126.9512', '37.3666', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-06 04:54:00'),
(196, '228055961131298', '115.88.234.2', 'Anyang-si', 'South Korea', 'KR', '126.9512', '37.3666', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-06 05:46:48'),
(197, '228055961131298', '115.88.234.2', 'Anyang-si', 'South Korea', 'KR', '126.9512', '37.3666', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-06 08:44:00'),
(198, '228055961131298', '220.79.33.142', 'Gimpo-si', 'South Korea', 'KR', '126.6808', '37.6649', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-06 11:15:28'),
(199, '228055961131298', '220.79.33.142', 'Gimpo-si', 'South Korea', 'KR', '126.6808', '37.6649', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-06 11:17:22'),
(200, '228055961131298', '58.79.26.180', 'Osan', 'South Korea', 'KR', '127.0662', '37.1579', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-06 11:50:52'),
(201, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-07 18:49:01'),
(202, '1100110011', '102.90.58.130', 'Onitsha', 'Nigeria', 'NG', '6.788', '6.1388', 'Mozilla Firefox Version: 122.0', 'UNKNOWN OS', 'USER SIGN IN', '2024-02-08 17:34:57'),
(203, '013235556141', '102.90.58.130', 'Onitsha', 'Nigeria', 'NG', '6.788', '6.1388', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-08 17:38:39'),
(204, '013235556141', '102.90.57.75', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-02-08 17:39:42'),
(205, '013235556141', '102.90.58.130', 'Onitsha', 'Nigeria', 'NG', '6.788', '6.1388', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-08 17:43:03'),
(206, '013235556141', '102.90.58.130', 'Onitsha', 'Nigeria', 'NG', '6.788', '6.1388', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-02-08 17:44:47'),
(207, '013235556141', '102.90.58.130', 'Onitsha', 'Nigeria', 'NG', '6.788', '6.1388', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-08 17:44:58'),
(208, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-08 18:38:35'),
(209, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-08 18:41:34'),
(210, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-08 19:05:00'),
(211, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-08 19:15:30'),
(212, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-08 20:16:05'),
(213, '22705596553277', '197.210.79.126', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-02-08 21:22:19'),
(214, '013235556141', '197.210.79.126', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-08 21:22:44'),
(215, '013235556141', '197.210.79.126', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-02-08 21:22:49'),
(216, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-08 21:41:00'),
(217, '228055961131298', '211.234.196.168', 'Seocho-gu', 'South Korea', 'KR', '127.0168', '37.4906', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-10 03:01:17'),
(218, '228055961131298', '211.234.181.108', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-11 07:42:41'),
(219, '228055961131298', '211.234.181.108', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-11 09:45:43'),
(220, '228055961131298', '211.234.181.108', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-11 09:46:27'),
(221, '013235556141', '174.219.128.41', '', 'United States', 'US', '-86.7861', '36.1671', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-12 19:05:53'),
(222, '013235556141', '174.219.128.41', '', 'United States', 'US', '-86.7861', '36.1671', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-02-12 19:06:30'),
(223, '228055961131298', '220.79.33.142', 'Gimpo-si', 'South Korea', 'KR', '126.6808', '37.6649', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-15 08:42:49'),
(224, '228055961131298', '220.79.33.142', 'Gimpo-si', 'South Korea', 'KR', '126.6808', '37.6649', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-18 03:14:30'),
(225, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-19 18:07:27'),
(226, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-02-19 18:09:41'),
(227, '228055961131298', '197.211.58.214', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2024-02-20 09:23:51'),
(228, '228055961131298', '211.235.72.184', 'Gwanak-gu', 'South Korea', 'KR', '126.9227', '37.4873', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-02-20 12:23:58'),
(229, '22705596553277', '197.210.84.54', '', 'Nigeria', 'NG', '8', '10', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-20 21:42:41'),
(230, '228055961131298', '220.79.33.142', 'Gimpo-si', 'South Korea', 'KR', '126.6808', '37.6649', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-21 06:17:17'),
(231, '228055961131298', '220.79.33.142', 'Gimpo-si', 'South Korea', 'KR', '126.6808', '37.6649', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-21 06:18:39'),
(232, '228055961131298', '220.79.33.142', 'Gimpo-si', 'South Korea', 'KR', '126.6808', '37.6649', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-21 11:30:02'),
(233, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-21 19:14:28'),
(234, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-02-21 19:44:10'),
(235, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-21 20:05:21'),
(236, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'BILL PAYMENT', '2024-02-22 01:36:21'),
(237, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-02-22 05:18:00'),
(238, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-22 05:24:02'),
(239, '1100110011', '197.210.70.111', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-22 10:11:59'),
(240, '1100110011', '197.210.70.149', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-22 12:58:44'),
(241, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-02-23 02:41:39'),
(242, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-23 02:44:55'),
(243, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-02-23 02:45:54'),
(244, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-23 20:20:54'),
(245, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 121.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-02-23 21:40:44'),
(246, '228055961131298', '218.156.101.41', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-24 03:29:45'),
(247, '228055961131298', '106.101.197.68', 'Yeongdeungpo-gu', 'South Korea', 'KR', '126.9177', '37.5192', 'Google Chrome Version: 115.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-24 14:03:49'),
(248, '228055961131298', '175.223.27.124', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Apple Safari Version: 604.1', 'MAC OS', 'USER SIGN IN', '2024-02-24 14:09:20'),
(249, '228055961131298', '211.234.199.76', 'Yeongdeungpo-gu', 'South Korea', 'KR', '126.9177', '37.5192', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-25 02:36:17'),
(250, '228055961131298', '211.234.199.76', 'Yeongdeungpo-gu', 'South Korea', 'KR', '126.9177', '37.5192', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-25 02:45:03'),
(251, '228055961131298', '211.234.199.76', 'Yeongdeungpo-gu', 'South Korea', 'KR', '126.9177', '37.5192', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-25 02:48:50'),
(252, '228055961131298', '106.101.68.10', 'Gwanak-gu', 'South Korea', 'KR', '126.9227', '37.4873', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-02-26 15:29:25'),
(253, '228055961131298', '106.101.68.10', 'Gwanak-gu', 'South Korea', 'KR', '126.9227', '37.4873', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-02-26 15:36:52'),
(254, '228055961131298', '106.101.68.10', 'Gwanak-gu', 'South Korea', 'KR', '126.9227', '37.4873', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-02-26 15:41:13'),
(255, '228055961131298', '27.122.144.71', 'Seoul', 'South Korea', 'KR', '126.9754', '37.5794', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-26 19:36:39'),
(256, '228055961131298', '197.210.71.52', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-27 14:25:21'),
(257, '228055961131298', '102.91.4.201', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-02-27 14:43:36'),
(258, '228055962231750', '102.91.4.201', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-27 14:44:16'),
(259, '228055962231750', '103.107.197.84', 'Perth', 'Australia', 'AU', '115.8595', '-31.9643', 'Google Chrome Version: 120.0.6099.280', 'LINUX OS', 'USER SIGN IN', '2024-02-27 14:58:17'),
(260, '228055962231750', '102.91.4.201', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-02-27 15:00:35'),
(261, '228055961131298', '27.122.144.71', 'Seoul', 'South Korea', 'KR', '126.9754', '37.5794', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-02-27 16:03:56'),
(262, '228055961131298', '27.122.144.71', 'Seoul', 'South Korea', 'KR', '126.9754', '37.5794', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-02-27 16:12:36'),
(263, '228055961131298', '106.101.68.10', 'Gwanak-gu', 'South Korea', 'KR', '126.9227', '37.4873', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-02-27 23:12:26'),
(264, '228055961131298', '106.101.68.10', 'Gwanak-gu', 'South Korea', 'KR', '126.9227', '37.4873', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-02-27 23:35:46'),
(265, '228055961131298', '119.228.237.155', 'Toyonaka', 'Japan', 'JP', '135.4672', '34.7829', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-02-28 13:02:03'),
(266, '228055961131298', '220.79.33.142', 'Gimpo-si', 'South Korea', 'KR', '126.6808', '37.6649', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-29 10:00:56'),
(267, '228055962231750', '160.238.37.172', 'Seoul', 'South Korea', 'KR', '126.9754', '37.5794', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-02-29 15:47:30'),
(268, '228055961131298', '43.201.109.251', 'Incheon', 'South Korea', 'KR', '126.7015', '37.4585', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-04 08:04:45'),
(269, '228055961131298', '112.168.79.136', 'Seongnam-si', 'South Korea', 'KR', '127.1377', '37.4331', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-04 13:01:01'),
(270, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 22:12:50'),
(271, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 22:25:24'),
(272, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 22:33:19'),
(273, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 22:33:25'),
(274, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 22:41:15'),
(275, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 22:41:20'),
(276, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 22:44:34'),
(277, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 22:58:02'),
(278, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 23:04:27'),
(279, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 23:18:02'),
(280, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.7828', '37.4987', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-06 23:18:24'),
(281, '228055961131298', '223.38.54.134', 'Seocho-gu', 'South Korea', 'KR', '126.9858', '37.5093', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-03-07 09:16:16'),
(282, '228055961131298', '223.38.54.134', 'Seocho-gu', 'South Korea', 'KR', '126.9858', '37.5093', 'Google Chrome Version: 4.0', 'LINUX OS', 'SIGNED OUT', '2024-03-07 09:16:37'),
(283, '1100110011', '197.210.76.183', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-07 14:56:33'),
(284, '1100110011', '197.210.52.132', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-03-07 15:02:31'),
(285, '228055961131298', '211.234.195.27', 'Seocho-gu', 'South Korea', 'KR', '126.9858', '37.5093', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-03-08 08:27:17'),
(286, '228055961131298', '220.79.33.142', 'Gimpo-si', 'South Korea', 'KR', '126.6808', '37.6649', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-11 11:02:10'),
(287, '013235556141', '174.219.125.24', 'Nashville', 'United States', 'US', '-86.6608', '36.1723', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-13 16:08:12'),
(288, '013235556141', '174.219.125.24', 'Nashville', 'United States', 'US', '-86.6608', '36.1723', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-03-13 16:13:50'),
(289, '013235556141', '174.219.125.24', 'Nashville', 'United States', 'US', '-86.6608', '36.1723', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-13 16:28:43'),
(290, '013235556141', '174.219.125.24', 'Nashville', 'United States', 'US', '-86.6608', '36.1723', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-03-13 16:35:52'),
(291, '228055961131298', '106.101.68.10', 'Gwanak-gu', 'South Korea', 'KR', '126.9227', '37.4873', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-03-16 09:35:29');
INSERT INTO `users_logs` (`id`, `userid`, `user_ip`, `city`, `country`, `country_code`, `longitude`, `latitude`, `browser_agent`, `os`, `activity_description`, `created_at`) VALUES
(292, '1100110011', '105.112.123.165', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-16 13:41:55'),
(293, '228055961131298', '112.168.79.136', 'Jung-gu', 'South Korea', 'KR', '126.9937', '37.5576', 'Google Chrome Version: 121.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-16 14:18:41'),
(294, '1100110011', '197.210.71.235', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-18 09:12:36'),
(295, '227055105411', '102.91.4.19', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 123.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-18 09:29:51'),
(296, '227055105411', '102.91.4.19', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 123.0', 'WINDOWS OS', 'SIGNED OUT', '2024-03-18 09:38:26'),
(297, '1100110011', '102.91.5.62', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 123.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-18 09:44:52'),
(298, '1100110011', '197.210.71.235', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-03-18 10:09:03'),
(299, '1100110011', '102.91.4.19', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 123.0', 'WINDOWS OS', 'SIGNED OUT', '2024-03-18 10:09:11'),
(300, '1100110011', '197.210.71.235', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-18 10:09:28'),
(301, '227055105411', '102.91.4.19', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 123.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-18 10:10:01'),
(302, '227055105411', '102.91.5.62', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 123.0', 'WINDOWS OS', 'SIGNED OUT', '2024-03-18 10:21:07'),
(303, '1100110011', '102.91.5.62', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 123.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-18 10:21:29'),
(304, '1100110011', '197.210.70.142', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 123.0', 'WINDOWS OS', 'SIGNED OUT', '2024-03-18 10:26:34'),
(305, '227055105411', '102.91.4.19', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 123.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-18 10:27:47'),
(306, '1100110011', '102.91.4.19', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-03-18 10:32:00'),
(307, '227055105411', '102.91.5.62', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Mozilla Firefox Version: 123.0', 'WINDOWS OS', 'SIGNED OUT', '2024-03-18 10:32:01'),
(308, '227055105411', '197.210.70.171', '', '', '', '', '', 'Google Chrome Version: 120.0.6099.280', 'LINUX OS', 'USER SIGN IN', '2024-03-18 11:40:44'),
(309, '1100110011', '102.91.5.199', '', '', '', '', '', 'Google Chrome Version: 120.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-18 11:48:39'),
(310, '1100110011', '102.91.5.193', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-18 12:30:08'),
(311, '1100110011', '102.91.4.21', 'Katsina', 'Nigeria', 'NG', '7.6049', '12.996', 'Google Chrome Version: 122.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-03-18 12:34:42'),
(312, '227055105411', '165.73.102.88', 'Cape Town', 'South Africa', 'ZA', '18.4304', '-33.91', 'Apple Safari Version: 14.0', 'MAC OS', 'USER SIGN IN', '2024-03-19 08:59:25'),
(313, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-21 22:53:22'),
(314, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-03-21 23:01:38'),
(315, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-21 23:31:31'),
(316, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-03-22 01:02:26'),
(317, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-22 01:02:43'),
(318, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-03-22 01:03:00'),
(319, '228055961131298', '220.79.33.142', 'Gimpo-si', 'South Korea', 'KR', '126.6808', '37.6649', 'Google Chrome Version: 117.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-22 11:27:42'),
(320, '228055962231750', '211.62.143.229', 'Bucheon-si', 'South Korea', 'KR', '126.787', '37.4759', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-03-22 15:06:08'),
(321, '228055961131298', '129.205.124.177', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.0', 'MAC OS', 'USER SIGN IN', '2024-03-22 15:30:30'),
(322, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-22 17:02:14'),
(323, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-03-22 17:05:21'),
(324, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-22 17:11:21'),
(325, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 122.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-03-22 17:12:14'),
(326, '228055961131298', '116.121.5.138', 'Pyeongtaek-si', 'South Korea', 'KR', '127.0777', '36.9846', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-03-23 05:25:34'),
(327, '228055961131298', '197.211.58.106', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2024-03-29 08:40:39'),
(328, '228055962231750', '194.124.76.36', 'New York', 'United States', 'US', '-74', '40.7157', 'Google Chrome Version: 122.0.6261.149', 'LINUX OS', 'USER SIGN IN', '2024-04-07 00:01:33'),
(329, '228055962231750', '114.199.226.2', 'Pohang', 'South Korea', 'KR', '129.3503', '36.0016', 'Apple Safari Version: 17.3', 'MAC OS', 'USER SIGN IN', '2024-04-07 03:18:26'),
(330, '228055962231750', '58.224.84.220', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Unknown Version: ?', 'MAC OS', 'USER SIGN IN', '2024-04-07 14:33:30'),
(331, '228055961131298', '129.205.124.180', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2024-04-08 22:27:46'),
(332, '228055961131298', '129.205.124.180', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Apple Safari Version: 16.4', 'MAC OS', 'USER SIGN IN', '2024-04-08 22:30:03'),
(333, '013235556141', '174.219.127.189', 'La Vergne', 'United States', 'US', '-86.5784', '36.008', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-10 21:07:19'),
(334, '013235556141', '174.219.127.189', 'La Vergne', 'United States', 'US', '-86.5784', '36.008', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-10 21:09:04'),
(335, '228055961131298', '112.168.79.136', 'Yongin-si', 'South Korea', 'KR', '127.1968', '37.2345', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-04-12 14:27:09'),
(336, '228055962231750', '129.205.124.179', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-13 12:21:44'),
(337, '228055961131298', '112.168.79.136', 'Yongin-si', 'South Korea', 'KR', '127.1968', '37.2345', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-04-14 11:09:45'),
(338, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-14 16:39:18'),
(339, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-14 16:40:54'),
(340, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-15 02:41:54'),
(341, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-15 02:42:31'),
(342, '228055961131298', '58.125.103.103', 'Gimhae', 'South Korea', 'KR', '128.8777', '35.2342', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-04-15 13:37:40'),
(343, '228055961131298', '58.125.103.103', 'Gimhae', 'South Korea', 'KR', '128.8777', '35.2342', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-04-15 13:47:17'),
(344, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-15 21:46:42'),
(345, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-15 21:53:36'),
(346, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-19 16:41:08'),
(347, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-19 16:41:22'),
(348, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-20 03:03:23'),
(349, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-20 03:07:43'),
(350, '228055961131298', '121.179.71.107', 'Gwangju', 'South Korea', 'KR', '126.9156', '35.1496', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-04-20 08:01:36'),
(351, '228055961131298', '211.36.139.201', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-04-20 10:28:50'),
(352, '228055961131298', '211.36.140.37', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-04-20 10:53:00'),
(353, '228055961131298', '211.36.140.107', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-04-20 11:56:10'),
(354, '228055961131298', '121.179.71.107', 'Gwangju', 'South Korea', 'KR', '126.9156', '35.1496', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-04-20 17:53:49'),
(355, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-21 00:26:03'),
(356, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-21 00:27:15'),
(357, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-21 00:30:44'),
(358, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-21 00:30:56'),
(359, '228055961131298', '118.219.36.127', 'Gyeongju', 'South Korea', 'KR', '129.2111', '35.8413', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-04-21 01:39:26'),
(360, '228055961131298', '121.179.71.107', 'Gwangju', 'South Korea', 'KR', '126.9156', '35.1496', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-04-21 10:55:38'),
(361, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-23 04:17:18'),
(362, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-23 04:17:37'),
(363, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-24 17:11:51'),
(364, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-24 17:12:45'),
(365, '228055962231750', '220.95.26.143', 'Naju', 'South Korea', 'KR', '126.7129', '35.0302', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-04-25 13:13:12'),
(366, '228055962231750', '220.95.26.143', 'Naju', 'South Korea', 'KR', '126.7129', '35.0302', 'Google Chrome Version: 4.0', 'LINUX OS', 'USER SIGN IN', '2024-04-26 15:01:02'),
(367, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-27 08:11:33'),
(368, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-27 08:11:51'),
(369, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-04-27 20:27:04'),
(370, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 123.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-04-27 20:50:53'),
(371, '228055961131298', '112.168.79.136', 'Yongin-si', 'South Korea', 'KR', '127.1752', '37.2447', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-04-30 09:49:57'),
(372, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 124.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-05-03 04:07:39'),
(373, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 124.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-05-03 04:07:55'),
(374, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 124.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-05-03 04:09:49'),
(375, '013235556141', '12.17.5.11', 'Lawrenceburg', 'United States', 'US', '-87.3534', '35.2539', 'Google Chrome Version: 124.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-05-03 04:10:33'),
(376, '228055961131298', '117.111.23.183', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 124.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-07 08:02:15'),
(377, '228055961131298', '117.111.23.183', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 124.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-07 08:04:26'),
(378, '228055961131298', '117.111.23.183', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 124.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-07 08:07:40'),
(379, '228055961131298', '117.111.23.183', 'Gangnam-gu', 'South Korea', 'KR', '127.0354', '37.5245', 'Google Chrome Version: 124.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-07 08:07:53'),
(380, '228055961131298', '39.120.9.104', 'Gimpo-si', 'South Korea', 'KR', '126.7152', '37.626', 'Google Chrome Version: 124.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-08 17:07:59'),
(381, '228055961131298', '39.120.9.104', 'Gimpo-si', 'South Korea', 'KR', '126.7152', '37.626', 'Google Chrome Version: 124.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-08 17:08:49'),
(382, '228055962231750', '211.62.143.229', 'Incheon', 'South Korea', 'KR', '126.6594', '37.4723', 'Google Chrome Version: 124.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-05-08 20:33:51'),
(383, '228055961131298', '117.111.3.19', 'Yeongdeungpo-gu', 'South Korea', 'KR', '126.92', '37.4926', 'Google Chrome Version: 124.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-09 12:01:50'),
(384, '228055961131298', '117.111.3.19', 'Yeongdeungpo-gu', 'South Korea', 'KR', '126.92', '37.4926', 'Google Chrome Version: 124.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-09 12:02:00'),
(385, '228055961131298', '112.168.79.136', 'Yongin-si', 'South Korea', 'KR', '127.0777', '37.298', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-09 14:58:20'),
(386, '228055961131298', '218.232.32.156', 'Songpa-gu', 'South Korea', 'KR', '127.1392', '37.4818', 'Google Chrome Version: 124.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-11 09:54:47'),
(387, '228055961131298', '1.228.137.152', 'Hongseong-gun', 'South Korea', 'KR', '126.6677', '36.603', 'Google Chrome Version: 124.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-11 10:31:34'),
(388, '1100110011', '105.113.126.114', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-12 09:03:44'),
(389, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-12 08:30:08'),
(390, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 42.0.2311.135', 'WINDOWS OS', 'USER SIGN IN', '2024-05-12 15:24:02'),
(391, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-12 19:03:52'),
(392, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-13 14:18:04'),
(393, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-13 14:46:03'),
(394, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-13 14:46:36'),
(395, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-14 08:47:17'),
(396, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-14 11:40:01'),
(397, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-14 16:58:29'),
(398, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-14 16:59:16'),
(399, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-14 17:01:23'),
(400, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-14 17:54:28'),
(401, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-14 18:04:25'),
(402, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-15 09:46:35'),
(403, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-15 11:21:01'),
(404, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-21 12:57:46'),
(405, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-21 13:01:58'),
(406, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-21 13:02:14'),
(407, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-21 13:05:21'),
(408, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:27:58'),
(409, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:29:30'),
(410, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:36:37'),
(411, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:37:29'),
(412, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:49:06'),
(413, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:50:24'),
(414, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:51:36'),
(415, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:52:28'),
(416, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:53:59'),
(417, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:54:38'),
(418, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:56:31'),
(419, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 14:57:29'),
(420, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 15:01:25'),
(421, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 15:03:56'),
(422, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 15:05:03'),
(423, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-23 15:13:39'),
(424, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 125.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 15:20:27'),
(425, '1122112211', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-23 15:30:34'),
(426, '1122112211', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'FUND DEPOSIT INITIATED', '2024-05-24 10:07:21'),
(427, '1122112211', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-24 10:47:10'),
(428, '1122112211', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-24 10:47:46'),
(429, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-24 10:48:25'),
(430, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-24 12:50:16'),
(431, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-24 13:59:52'),
(432, '8057712719', '::1', '', '', '', '', '', 'Google Chrome Version: 125.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-24 16:01:54'),
(433, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-24 17:04:33'),
(434, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-24 17:11:32'),
(435, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-26 12:46:39'),
(436, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-05-26 12:59:15'),
(437, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-26 13:02:34'),
(438, '1122112211', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-26 13:02:49'),
(439, '1122112211', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-05-26 13:15:44'),
(440, '1122112211', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-26 13:22:23'),
(441, '1122112211', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-27 10:05:59'),
(442, '1122112211', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-27 10:06:22'),
(443, '1122112211', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'USER SIGN IN', '2024-05-28 15:45:11'),
(444, '1122112211', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 125.0', 'WINDOWS OS', 'SIGNED OUT', '2024-05-28 15:46:04'),
(445, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 126.0', 'WINDOWS OS', 'USER SIGN IN', '2024-06-20 14:09:30'),
(446, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 126.0', 'WINDOWS OS', 'USER SIGN IN', '2024-06-20 15:24:42'),
(447, '1111111111', '::1', '', '', '', '', '', 'Google Chrome Version: 125.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-06-20 15:27:34'),
(448, '1100110011', '::1', '', '', '', '', '', 'Google Chrome Version: 123.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-06-20 15:30:26'),
(449, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 126.0', 'WINDOWS OS', 'SIGNED OUT', '2024-06-20 15:42:58'),
(450, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 127.0', 'WINDOWS OS', 'USER SIGN IN', '2024-06-25 15:18:04'),
(451, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'USER SIGN IN', '2024-07-21 16:11:31'),
(452, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'SIGNED OUT', '2024-07-21 17:46:46'),
(453, '1122112211', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'USER SIGN IN', '2024-07-21 17:47:10'),
(454, '1122112211', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'SIGNED OUT', '2024-07-21 17:47:35'),
(455, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'USER SIGN IN', '2024-07-21 17:47:43'),
(456, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'SIGNED OUT', '2024-07-21 17:48:30'),
(457, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'USER SIGN IN', '2024-07-21 17:48:45'),
(458, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'USER SIGN IN', '2024-07-21 18:11:42'),
(459, '1111111111', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'SIGNED OUT', '2024-07-21 18:12:41'),
(460, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'USER SIGN IN', '2024-07-21 18:12:56'),
(461, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'SIGNED OUT', '2024-07-21 18:25:24'),
(462, '1100110011', '127.0.0.1', '', '', '', '', '', 'Mozilla Firefox Version: 128.0', 'WINDOWS OS', 'USER SIGN IN', '2024-07-21 19:49:19'),
(463, '1100110011', '105.112.112.127', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-08 16:31:27'),
(464, '1111111111', '105.112.112.125', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-09 09:48:27'),
(465, '1111111111', '105.112.112.125', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-12-09 09:51:59'),
(466, '1100110011', '105.112.112.125', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-09 09:52:09'),
(467, '1100110011', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-10 00:32:20'),
(468, '1100110011', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-12-10 00:33:23'),
(469, '1111111111', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-10 00:34:16'),
(470, '', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-10 00:59:18'),
(471, '', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-12-10 01:01:07'),
(472, '1010101010', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-10 01:01:29'),
(473, '1010101010', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-10 01:05:19'),
(474, '1010101010', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-12-10 01:06:58'),
(475, '1111111111', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-10 01:07:15'),
(476, '1111111111', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-12-10 01:07:38'),
(477, '1010101010', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-10 01:07:53'),
(478, '1010101010', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-12-10 01:13:02'),
(479, '1111111111', '108.171.103.150', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-10 01:13:14'),
(480, '1010101010', '105.117.1.62', 'Gwagwalada', 'Nigeria', 'NG', '7.0834', '8.9419', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-10 20:22:23'),
(481, '1010101010', '102.215.57.193', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-12-10 20:28:59'),
(482, '1010101010', '102.215.57.193', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-12-10 20:34:19'),
(483, '1010101010', '105.112.228.178', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-11 03:26:09'),
(484, '1010101010', '105.112.228.178', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-11 03:26:59'),
(485, '1010101010', '102.215.57.11', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Apple Safari Version: 16.3', 'MAC OS', 'USER SIGN IN', '2024-12-11 15:47:31'),
(486, '1010101010', '102.215.57.11', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Apple Safari Version: 16.3', 'MAC OS', '2FA UPDATED', '2024-12-11 15:50:49'),
(487, '', '102.215.57.11', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Google Chrome Version: 130.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-12-11 15:57:32'),
(488, '1010101010', '102.215.57.11', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-12-12 11:03:52'),
(489, '1111111111', '105.112.112.138', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-12 18:08:47'),
(490, '1010101010', '105.112.112.138', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-12 19:30:41'),
(491, '1010101010', '102.215.57.11', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Apple Safari Version: 16.3', 'MAC OS', 'USER SIGN IN', '2024-12-13 02:26:36'),
(492, '', '102.215.57.11', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-13 02:41:27'),
(493, '1010101010', '102.215.57.11', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Mozilla Firefox Version: 132.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-13 02:51:18'),
(494, '', '102.215.57.11', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-12-13 02:51:35'),
(495, '9869849912', '102.215.57.11', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-13 02:52:04'),
(496, '1010101010', '102.215.57.11', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Mozilla Firefox Version: 132.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-13 02:57:33'),
(497, '1010101010', '108.171.103.83', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-13 13:22:03'),
(498, '1111111111', '108.171.103.83', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-13 13:24:29'),
(499, '1111111111', '108.171.103.83', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-12-13 13:24:58'),
(500, '1111111111', '108.171.103.83', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-13 13:25:08'),
(501, '', '129.222.206.52', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-12-16 21:16:01'),
(502, '1010101010', '129.222.206.52', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-12-16 21:27:41'),
(503, '1010101010', '129.222.206.52', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'MADE TRANSFER', '2024-12-16 21:33:09'),
(504, '210528629', '129.222.206.52', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'MADE TRANSFER', '2024-12-16 21:35:23'),
(505, '1010101010', '129.222.206.52', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'SIGNED OUT', '2024-12-16 21:36:17'),
(506, '9869849912', '129.222.206.52', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-12-16 21:36:55'),
(507, '9869849912', '129.222.206.52', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'BILL PAYMENT', '2024-12-16 21:39:47'),
(508, '9869849912', '129.222.206.52', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 130.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-12-16 22:42:12'),
(509, '1111111111', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-17 08:58:21'),
(510, '1111111111', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-17 08:59:25'),
(511, '9869849912', '102.215.57.242', 'Yenagoa', 'Nigeria', 'NG', '6.2605', '4.925', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-12-17 09:02:05'),
(512, '1111111111', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-17 09:09:37'),
(513, '1111111111', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-17 09:25:35'),
(514, '', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-17 09:32:26'),
(515, '2222222222', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-12-17 09:41:30'),
(516, '1111111111', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-17 09:42:42'),
(517, '1111111111', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-17 09:43:40'),
(518, '1111111111', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2024-12-17 09:44:06'),
(519, '2222222222', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-17 09:44:21'),
(520, '1111111111', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-17 10:41:26'),
(521, '', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-17 10:43:24'),
(522, '1111111111', '102.91.93.167', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-17 10:44:55'),
(523, '1111111111', '108.171.103.83', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-18 11:53:10'),
(524, '2222222222', '108.171.103.83', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-18 11:55:47'),
(525, '1111111111', '108.171.103.83', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-18 11:56:18'),
(526, '1111111111', '108.171.103.82', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-18 14:03:38'),
(527, '2222222222', '108.171.103.82', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-18 14:04:14'),
(528, '1111111111', '108.171.103.82', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-18 14:05:43'),
(529, '', '204.217.145.116', 'London', 'United Kingdom', 'GB', '-0.1196', '51.5074', 'Google Chrome Version: 131.0.0.0', 'MAC OS', 'USER SIGN IN', '2024-12-18 23:41:54'),
(530, '', '161.123.224.170', 'London', 'United Kingdom', 'GB', '-0.1196', '51.5074', 'Google Chrome Version: 131.0.0.0', 'MAC OS', 'USER SIGN IN', '2024-12-19 05:10:15'),
(531, '', '129.222.206.192', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-21 21:50:47'),
(532, '1010101010', '129.222.206.192', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-21 21:52:36'),
(533, '1010101010', '129.222.206.192', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-21 22:01:07'),
(534, '30887521', '129.222.206.192', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-21 22:39:00'),
(535, '30887521', '98.97.79.97', 'Abakaliki', 'Nigeria', 'NG', '8.138', '6.3293', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-23 23:23:04'),
(536, '1010101010', '98.97.79.97', 'Abakaliki', 'Nigeria', 'NG', '8.138', '6.3293', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-23 23:24:30'),
(537, '1010101010', '98.97.79.97', 'Abakaliki', 'Nigeria', 'NG', '8.138', '6.3293', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-23 23:45:01'),
(538, '1111111111', '105.112.228.163', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-24 09:32:50'),
(539, '1111111111', '105.112.228.163', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'MADE TRANSFER', '2024-12-24 09:33:31'),
(540, '2222222222', '105.112.228.163', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-24 09:33:58'),
(541, '1111111111', '108.171.103.132', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-25 14:24:32'),
(542, '2222222222', '108.171.103.132', 'Boston', 'United States', 'US', '-71.0412', '42.3591', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2024-12-25 14:25:40'),
(543, '1010101010', '129.222.206.36', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 131.0.0.0', 'LINUX OS', 'USER SIGN IN', '2024-12-29 22:17:19'),
(544, '30887521', '154.16.192.120', 'New York', 'United States', 'US', '-74.0066', '40.7126', 'Google Chrome Version: 131.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2025-01-16 15:49:37'),
(545, '', '102.90.103.116', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 133.0.0.0', 'LINUX OS', 'USER SIGN IN', '2025-02-23 17:27:24'),
(546, '', '102.90.103.116', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 133.0.0.0', 'LINUX OS', 'SIGNED OUT', '2025-02-23 17:30:33'),
(547, '', '102.90.103.116', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 133.0.0.0', 'LINUX OS', 'USER SIGN IN', '2025-02-23 17:41:11'),
(548, '', '102.90.96.196', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 133.0.0.0', 'LINUX OS', 'USER SIGN IN', '2025-02-24 00:15:03'),
(549, '', '102.90.96.196', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 133.0.0.0', 'LINUX OS', 'SIGNED OUT', '2025-02-24 00:16:05'),
(550, '', '212.102.53.26', 'London', 'United Kingdom', 'GB', '-0.1278', '51.5081', 'Google Chrome Version: 133.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2025-02-24 00:16:09'),
(551, '', '102.90.96.196', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 133.0.0.0', 'LINUX OS', 'USER SIGN IN', '2025-02-24 11:10:12'),
(552, '', '105.113.99.251', 'Lagos', 'Nigeria', 'NG', '3.3903', '6.4474', 'Google Chrome Version: 133.0.0.0', 'LINUX OS', 'USER SIGN IN', '2025-02-24 11:43:35'),
(553, '', '105.112.210.31', 'Benin City', 'Nigeria', 'NG', '5.6238', '6.3332', 'Apple Safari Version: 18.2', 'MAC OS', 'USER SIGN IN', '2025-02-24 11:48:24'),
(554, '', '197.210.78.20', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 125.0.0.0', 'LINUX OS', 'USER SIGN IN', '2025-02-24 22:13:51'),
(555, '', '102.90.82.75', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 125.0.0.0', 'LINUX OS', 'USER SIGN IN', '2025-02-24 23:41:52'),
(556, '', '102.90.82.75', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 125.0.0.0', 'LINUX OS', 'SIGNED OUT', '2025-02-24 23:43:51'),
(557, '', '102.90.82.75', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 125.0.0.0', 'LINUX OS', 'USER SIGN IN', '2025-02-24 23:44:17'),
(558, '37693cfc748049e45d87b8c7d8b9aacd', '102.90.82.75', 'Port Harcourt', 'Nigeria', 'NG', '7.0085', '4.7731', 'Google Chrome Version: 125.0.0.0', 'LINUX OS', 'APPLIED FOR NEW LOAN', '2025-02-24 23:46:20'),
(559, '', '129.0.78.164', 'Douala', 'Cameroon', 'CM', '9.7023', '4.0505', 'Apple Safari Version: 604.1', 'MAC OS', 'USER SIGN IN', '2025-02-25 16:15:37'),
(560, '1010101010', '102.91.77.62', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 133.0.0.0', 'LINUX OS', 'USER SIGN IN', '2025-02-26 13:41:36'),
(561, '1010101010', '102.90.2.146', '', 'Nigeria', 'NG', '8', '10', 'Apple Safari Version: 17.3.1', 'MAC OS', 'USER SIGN IN', '2025-02-26 13:45:00'),
(562, '1010101010', '105.112.101.14', 'Benin City', 'Nigeria', 'NG', '5.6238', '6.3332', 'Apple Safari Version: 18.3', 'MAC OS', 'USER SIGN IN', '2025-02-26 13:52:12'),
(563, '1010101010', '102.91.78.229', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 133.0.0.0', 'LINUX OS', 'USER SIGN IN', '2025-02-28 15:38:30'),
(564, '1010101010', '145.224.73.124', 'Berlin', 'Germany', 'DE', '13.4069', '52.5196', 'Apple Safari Version: 18.3', 'MAC OS', 'USER SIGN IN', '2025-02-28 15:39:46'),
(565, '1010101010', '38.253.49.37', 'QuÃ©bec', 'Canada', 'CA', '-71.2235', '46.8345', 'Apple Safari Version: 18.3', 'MAC OS', 'USER SIGN IN', '2025-02-28 15:48:32'),
(566, '1010101010', '102.91.104.225', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 134.0.0.0', 'WINDOWS OS', 'USER SIGN IN', '2025-03-05 18:11:14'),
(567, '1010101010', '102.91.104.225', 'Abuja', 'Nigeria', 'NG', '7.4969', '9.0567', 'Google Chrome Version: 134.0.0.0', 'WINDOWS OS', 'SIGNED OUT', '2025-03-05 18:12:20');

-- --------------------------------------------------------

--
-- Table structure for table `wire_transfer`
--

CREATE TABLE `wire_transfer` (
  `id` bigint(20) NOT NULL,
  `refno` varchar(50) DEFAULT NULL,
  `userid` varchar(100) DEFAULT NULL,
  `recipient_id` varchar(100) DEFAULT NULL COMMENT 'Email or Phone Number of Recipient',
  `recipient_bank` varchar(100) DEFAULT NULL,
  `recipient_acctno` varchar(50) DEFAULT NULL,
  `recipient_acctname` varchar(100) DEFAULT NULL,
  `recipient_accounttype` varchar(100) DEFAULT NULL,
  `recipient_country` int(11) DEFAULT NULL,
  `amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `charges` decimal(20,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `currency` varchar(50) DEFAULT NULL,
  `swift_bic_code` varchar(100) DEFAULT NULL,
  `routing_sort_code` varchar(100) DEFAULT NULL,
  `cot_code` varchar(50) DEFAULT NULL,
  `tax_code` varchar(50) DEFAULT NULL,
  `ant_code` varchar(50) DEFAULT NULL,
  `otp_code` varchar(50) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `wire_transfer`
--

INSERT INTO `wire_transfer` (`id`, `refno`, `userid`, `recipient_id`, `recipient_bank`, `recipient_acctno`, `recipient_acctname`, `recipient_accounttype`, `recipient_country`, `amount`, `charges`, `description`, `currency`, `swift_bic_code`, `routing_sort_code`, `cot_code`, `tax_code`, `ant_code`, `otp_code`, `status`, `created_at`, `updated_at`) VALUES
(1, 'WTR/501104154-1123', '1100110011', '2121212121', 'Central Africa bank Plc', '2121212121', 'JAMES BRUCE', '1', 4, 5000.00, 250.00, 'Transfer', '1', '123456', '123456', '933912', '293931', '233919', '780582', 1, '2023-11-01 10:41:54', NULL),
(3, 'WTR/309160027-1123', '8057712719', '1100110011', 'FORTIS MICROFINANCE BANK', '1100110011', 'ADMIN', NULL, NULL, 2000.00, 100.00, 'Transfer', '1', '123456', NULL, '035893', '930385', '308539', '227146', 1, '2023-11-09 16:00:27', '2023-11-11 10:19:58'),
(4, 'WTR/309160043-1123', '8057712719', '1100110011', 'FORTIS MICROFINANCE BANK', '1100110011', 'ADMIN', NULL, NULL, 2000.00, 100.00, 'Transfer', '1', '123456', NULL, '932009', '200939', '200399', '521011', 1, '2023-11-09 16:00:43', NULL),
(5, 'WTR/813153607-1223', '228055961131298', '2150366548', 'UNITED BANK FOR AFRICA', '2150366548', 'KINGSLEY DAVID UDOH', NULL, NULL, 10000.00, 500.00, 'For land purpose', '1', 'UNAFNGLA204', NULL, '099739', '979039', '309799', '108479', 1, '2023-12-13 16:36:07', NULL),
(12, 'WTR/518114328-0324', '1100110011', '227055105411', 'ABC FINANCIAL SERVICES', '227055105411', 'VIRGINIA L MEYER', '', 0, 1100000.00, 55000.00, 'From Exxo Company', '', 'AB1034TF', NULL, '260711', '061127', '201617', '332694', 0, '2024-03-18 12:43:28', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `account_types`
--
ALTER TABLE `account_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banks`
--
ALTER TABLE `banks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `beneficiaries`
--
ALTER TABLE `beneficiaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bills`
--
ALTER TABLE `bills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_section`
--
ALTER TABLE `blog_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `company_accounts`
--
ALTER TABLE `company_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cookie`
--
ALTER TABLE `cookie`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `creditcards`
--
ALTER TABLE `creditcards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crypto_currency`
--
ALTER TABLE `crypto_currency`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crypto_deposits`
--
ALTER TABLE `crypto_deposits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crypto_withdrawals`
--
ALTER TABLE `crypto_withdrawals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deposits`
--
ALTER TABLE `deposits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_auth`
--
ALTER TABLE `email_auth`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_config`
--
ALTER TABLE `email_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_sms_templates`
--
ALTER TABLE `email_sms_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `extensions`
--
ALTER TABLE `extensions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faq_category`
--
ALTER TABLE `faq_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faq_section`
--
ALTER TABLE `faq_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gateways`
--
ALTER TABLE `gateways`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general_settings`
--
ALTER TABLE `general_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `giftcard`
--
ALTER TABLE `giftcard`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kyc`
--
ALTER TABLE `kyc`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lga`
--
ALTER TABLE `lga`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_schedules`
--
ALTER TABLE `loan_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_types`
--
ALTER TABLE `loan_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mailbox`
--
ALTER TABLE `mailbox`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mobile_transfer`
--
ALTER TABLE `mobile_transfer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `module_settings`
--
ALTER TABLE `module_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otp`
--
ALTER TABLE `otp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profits`
--
ALTER TABLE `profits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `qrcodes`
--
ALTER TABLE `qrcodes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `request_limit`
--
ALTER TABLE `request_limit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonial_section`
--
ALTER TABLE `testimonial_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_charges`
--
ALTER TABLE `transaction_charges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transfer_charges`
--
ALTER TABLE `transfer_charges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `t_c`
--
ALTER TABLE `t_c`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_logs`
--
ALTER TABLE `users_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wire_transfer`
--
ALTER TABLE `wire_transfer`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `account_types`
--
ALTER TABLE `account_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `banks`
--
ALTER TABLE `banks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `beneficiaries`
--
ALTER TABLE `beneficiaries`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `bills`
--
ALTER TABLE `bills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `company_accounts`
--
ALTER TABLE `company_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=228;

--
-- AUTO_INCREMENT for table `creditcards`
--
ALTER TABLE `creditcards`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `crypto_currency`
--
ALTER TABLE `crypto_currency`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `crypto_deposits`
--
ALTER TABLE `crypto_deposits`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `crypto_withdrawals`
--
ALTER TABLE `crypto_withdrawals`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `deposits`
--
ALTER TABLE `deposits`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `email_auth`
--
ALTER TABLE `email_auth`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `email_config`
--
ALTER TABLE `email_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `email_sms_templates`
--
ALTER TABLE `email_sms_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `extensions`
--
ALTER TABLE `extensions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `faq_category`
--
ALTER TABLE `faq_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gateways`
--
ALTER TABLE `gateways`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `giftcard`
--
ALTER TABLE `giftcard`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kyc`
--
ALTER TABLE `kyc`
  MODIFY `id` bigint(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `lga`
--
ALTER TABLE `lga`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `loan_schedules`
--
ALTER TABLE `loan_schedules`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `loan_types`
--
ALTER TABLE `loan_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mailbox`
--
ALTER TABLE `mailbox`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mobile_transfer`
--
ALTER TABLE `mobile_transfer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `module_settings`
--
ALTER TABLE `module_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `otp`
--
ALTER TABLE `otp`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `profits`
--
ALTER TABLE `profits`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `qrcodes`
--
ALTER TABLE `qrcodes`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `request_limit`
--
ALTER TABLE `request_limit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `transaction_charges`
--
ALTER TABLE `transaction_charges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transfer_charges`
--
ALTER TABLE `transfer_charges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `t_c`
--
ALTER TABLE `t_c`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users_logs`
--
ALTER TABLE `users_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=568;

--
-- AUTO_INCREMENT for table `wire_transfer`
--
ALTER TABLE `wire_transfer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
