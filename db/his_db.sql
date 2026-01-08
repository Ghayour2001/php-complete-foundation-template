-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 08, 2026 at 06:03 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `his_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `system_addressbook`
--

CREATE TABLE `system_addressbook` (
  `pkaddressbookid` int(11) NOT NULL,
  `fkaddressbookid` bigint(20) NOT NULL COMMENT 'Owner ID',
  `fkpackageid` int(11) NOT NULL,
  `firstname` varchar(45) DEFAULT NULL,
  `middlename` varchar(50) DEFAULT '',
  `lastname` varchar(45) DEFAULT NULL,
  `username` varchar(45) NOT NULL,
  `address` text DEFAULT NULL,
  `latitude` varchar(45) DEFAULT NULL,
  `longitude` varchar(45) DEFAULT NULL,
  `fkgroupid` int(11) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `street` varchar(45) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `zip` varchar(11) DEFAULT NULL,
  `contact` varchar(255) NOT NULL,
  `fkcountryid` int(11) DEFAULT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `fkstateid` int(11) DEFAULT NULL,
  `fkcityid` int(11) DEFAULT NULL,
  `uploadfile` varchar(255) NOT NULL,
  `emailverified` tinyint(4) DEFAULT NULL,
  `passworduid` varchar(45) DEFAULT NULL,
  `signupdate` datetime DEFAULT current_timestamp(),
  `signupip` varchar(45) DEFAULT NULL,
  `userimage` varchar(255) DEFAULT NULL,
  `chatimage` varchar(255) NOT NULL,
  `isblocked` int(11) NOT NULL COMMENT '0=Not blocked & 1=blocked, 2=Cancelled Subscription',
  `uid` varchar(45) DEFAULT NULL,
  `designation` varchar(255) NOT NULL,
  `userstartdate` date DEFAULT NULL,
  `position` varchar(255) NOT NULL,
  `positiontype` tinyint(4) NOT NULL COMMENT '1=Full Time, 2=Part Time, 3=Seasonal',
  `salarytype` tinyint(4) NOT NULL COMMENT '1=Hourly, 2=Salary',
  `payamount` double NOT NULL,
  `vacationdays` int(11) NOT NULL,
  `is_draft` int(11) NOT NULL DEFAULT 0,
  `companyname` varchar(255) NOT NULL,
  `stripe_customer_id` varchar(255) NOT NULL,
  `fksubscriptionid` int(11) NOT NULL COMMENT 'Active subscription this time',
  `workingdays` varchar(30) NOT NULL DEFAULT '1,2,3,4,5',
  `isauthentication` tinyint(4) NOT NULL COMMENT '0:no, 1:yes',
  `authenticationcode` varchar(55) NOT NULL,
  `anotheraccountid` int(11) NOT NULL COMMENT 'Addressbook id of another account of this user',
  `email_signature` text NOT NULL,
  `radius` varchar(255) NOT NULL,
  `businesstype` tinyint(4) NOT NULL COMMENT '1=Builder, 2=General Contractor, 3=Specialty Contractor, 4=Professional Service, 5=Other',
  `workingdaystarttime` time DEFAULT NULL,
  `workingdayendtime` time DEFAULT NULL,
  `created_by` int(11) NOT NULL COMMENT 'Payment By ',
  `updated_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `system_addressbook`
--

INSERT INTO `system_addressbook` (`pkaddressbookid`, `fkaddressbookid`, `fkpackageid`, `firstname`, `middlename`, `lastname`, `username`, `address`, `latitude`, `longitude`, `fkgroupid`, `email`, `password`, `street`, `phone`, `mobile`, `zip`, `contact`, `fkcountryid`, `city`, `state`, `fkstateid`, `fkcityid`, `uploadfile`, `emailverified`, `passworduid`, `signupdate`, `signupip`, `userimage`, `chatimage`, `isblocked`, `uid`, `designation`, `userstartdate`, `position`, `positiontype`, `salarytype`, `payamount`, `vacationdays`, `is_draft`, `companyname`, `stripe_customer_id`, `fksubscriptionid`, `workingdays`, `isauthentication`, `authenticationcode`, `anotheraccountid`, `email_signature`, `radius`, `businesstype`, `workingdaystarttime`, `workingdayendtime`, `created_by`, `updated_by`, `updated_at`) VALUES
(1, 0, 0, 'Dev', NULL, 'Developer', 'developer_user', '123 Dev Street', NULL, NULL, 1, 'developer@gmail.com', 'dev123', 'Street 45', '111-222-3333', '999-888-7777', '12345', '', NULL, 'DevCity', 'DevState', NULL, NULL, '', 1, NULL, '2025-09-09 21:14:59', '127.0.0.1', NULL, '', 0, 'UID001', 'Software Developer', '2025-09-09', 'Developer', 1, 2, 60000, 15, 0, 'DevCompany', '', 0, 'Mon-Fri', 0, '', 0, '', '', 1, '09:00:00', '17:00:00', 0, 0, '2025-09-09 11:14:59'),
(2, 0, 0, 'HIS', NULL, 'Admin', 'admin_user', '456 Admin Road', NULL, NULL, 2, 'hisadmin@gmail.com', 'his123', 'Street 99', '444-555-6666', '111-222-3333', '67890', '', NULL, 'AdminCity', 'AdminState', NULL, NULL, '', 1, NULL, '2025-09-09 21:14:59', '127.0.0.1', 'WhatsApp_Image_taleebc.jpg', '', 0, 'UID002', 'System Admin', '2025-09-09', 'Admin', 1, 2, 80000, 20, 0, 'AdminCompany', '', 0, 'Mon-Fri', 0, '', 0, '', '', 1, '08:00:00', '18:00:00', 0, 2, '2025-10-27 12:47:24');

-- --------------------------------------------------------

--
-- Table structure for table `system_emailsetting`
--

CREATE TABLE `system_emailsetting` (
  `pkemailsettingid` int(11) NOT NULL,
  `productorder_emailaddress` varchar(255) DEFAULT NULL,
  `productorder_emailpassword` varchar(255) DEFAULT NULL,
  `productorder_fromname` varchar(255) DEFAULT NULL,
  `productorder_isemailsend` tinyint(1) DEFAULT 1 COMMENT '1 = Yes, 0 = No',
  `productorder_additionalemail` varchar(255) DEFAULT NULL,
  `productorder_ccemail` varchar(255) DEFAULT NULL,
  `productorder_bccemail` varchar(255) DEFAULT NULL,
  `contactus_emailaddress` varchar(255) DEFAULT NULL,
  `contactus_emailpassword` varchar(255) DEFAULT NULL,
  `contactus_fromname` varchar(255) DEFAULT NULL,
  `contactus_isemailsend` tinyint(1) DEFAULT 1,
  `contactus_additionalemail` varchar(255) DEFAULT NULL,
  `contactus_ccemail` varchar(255) DEFAULT NULL,
  `contactus_bccemail` varchar(255) DEFAULT NULL,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(255) DEFAULT NULL,
  `fkmodeid` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_groups`
--

CREATE TABLE `system_groups` (
  `pkgroupid` int(11) NOT NULL,
  `fkaddressbookid` int(11) NOT NULL COMMENT 'Owner ID',
  `fkscreenid` int(11) NOT NULL,
  `issystemgroup` int(11) NOT NULL,
  `groupname` varchar(45) DEFAULT NULL,
  `allcompanies` tinyint(4) NOT NULL COMMENT 'This is owned by Developers by used by all companies',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `system_groups`
--

INSERT INTO `system_groups` (`pkgroupid`, `fkaddressbookid`, `fkscreenid`, `issystemgroup`, `groupname`, `allcompanies`, `updated_at`, `updated_by`) VALUES
(1, 0, 0, 1, 'Developer', 1, '2025-09-09 11:25:45', 0),
(2, 0, 0, 1, 'Admin', 1, '2025-09-09 11:25:45', 0);

-- --------------------------------------------------------

--
-- Table structure for table `system_mastertable`
--

CREATE TABLE `system_mastertable` (
  `pkid` bigint(20) NOT NULL,
  `is_draft` tinyint(4) NOT NULL,
  `uid` varchar(55) NOT NULL,
  `ipaddress` varchar(30) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_setting`
--

CREATE TABLE `system_setting` (
  `pksettingid` int(11) NOT NULL,
  `system_title` varchar(255) NOT NULL,
  `system_description` text NOT NULL,
  `system_email` text NOT NULL,
  `support_email` varchar(255) NOT NULL,
  `admin_email` varchar(255) NOT NULL,
  `info_email` varchar(255) NOT NULL,
  `sales_email` varchar(255) NOT NULL,
  `system_logo` varchar(255) NOT NULL,
  `time_zone` varchar(255) NOT NULL,
  `datetimeformat` text NOT NULL,
  `dateformat` varchar(20) NOT NULL,
  `timeformat` varchar(20) NOT NULL,
  `signup_link` tinyint(4) NOT NULL COMMENT '1:Yes, 0:No',
  `signup_recaptcha` tinyint(4) NOT NULL COMMENT '1:Yes, 0:No',
  `login_recaptcha` tinyint(4) NOT NULL COMMENT '1:Yes, 0:No',
  `email_header` longtext NOT NULL,
  `email_footer` text NOT NULL,
  `loader_image` varchar(255) NOT NULL,
  `loginlogo` varchar(255) NOT NULL,
  `headerlogosmall` varchar(255) NOT NULL,
  `dashboardlogo` varchar(255) NOT NULL,
  `emaillogo` varchar(255) NOT NULL,
  `leftmenuheaderlogo` varchar(255) NOT NULL,
  `updated_by` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblaboutus`
--

CREATE TABLE `tblaboutus` (
  `pkaboutusid` int(11) NOT NULL,
  `experienceyears` int(11) DEFAULT NULL,
  `abouttitle` varchar(255) DEFAULT NULL,
  `aboutdescription` text DEFAULT NULL,
  `buttontext` varchar(100) DEFAULT NULL,
  `imagepath` varchar(255) DEFAULT NULL,
  `highlight1title` varchar(100) DEFAULT NULL,
  `highlight1icon` varchar(100) DEFAULT NULL,
  `highlight1desc` text DEFAULT NULL,
  `highlight2title` varchar(100) DEFAULT NULL,
  `highlight2icon` varchar(100) DEFAULT NULL,
  `highlight2desc` text DEFAULT NULL,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblcarousel`
--

CREATE TABLE `tblcarousel` (
  `pkcarouselid` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `carouselimage` varchar(255) NOT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `ordering` int(11) NOT NULL,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblcart`
--

CREATE TABLE `tblcart` (
  `pkcartid` bigint(20) UNSIGNED NOT NULL,
  `fkuserownerid` int(11) DEFAULT NULL COMMENT 'project owner id',
  `fkuserid` int(11) DEFAULT NULL,
  `fkproductid` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblcategories`
--

CREATE TABLE `tblcategories` (
  `pkcategoryid` bigint(20) UNSIGNED NOT NULL,
  `fkuserownerid` int(11) DEFAULT NULL COMMENT 'project owner id',
  `parent_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL COMMENT '0 = In-Active , 1 = Active',
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblclients`
--

CREATE TABLE `tblclients` (
  `pkclientid` int(11) NOT NULL,
  `clientname` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `companyname` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblclients`
--

INSERT INTO `tblclients` (`pkclientid`, `clientname`, `email`, `phone`, `address`, `companyname`, `status`, `is_draft`, `uid`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(12, 'Demetria Barton', 'zopa@mailinator.com', '+1 (795) 201-4975', 'Voluptas qui odit be', 'Hernandez Graves LLC', 'inactive', 0, '8PwDzgcdnkqF7Bb4', 2, 2, '2026-01-08 16:32:16', '2026-01-08 15:32:25');

-- --------------------------------------------------------

--
-- Table structure for table `tblcontactus`
--

CREATE TABLE `tblcontactus` (
  `pkcontactid` int(11) NOT NULL,
  `contactheading` varchar(255) NOT NULL,
  `contactsubheading` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Active, 0 = Inactive',
  `contactbackgroundimg` varchar(255) DEFAULT NULL,
  `is_draft` tinyint(1) NOT NULL DEFAULT 0,
  `uid` varchar(100) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblcontactusdetails`
--

CREATE TABLE `tblcontactusdetails` (
  `pkcontactusdetailid` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `servicetype` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `isseen` tinyint(4) NOT NULL COMMENT 'Is Seen? 0 = No , 1 = Yes',
  `isread` tinyint(4) NOT NULL COMMENT 'Is read? 0 = No , 1 = Yes',
  `is_draft` tinyint(4) NOT NULL,
  `uid` varchar(55) NOT NULL,
  `ipaddress` varchar(30) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblcustomerquoteproducts`
--

CREATE TABLE `tblcustomerquoteproducts` (
  `pkcustomerquoteproductid` int(11) NOT NULL,
  `fkcustomerquoteid` int(11) NOT NULL,
  `fkcategoryid` int(11) NOT NULL,
  `fkclientorderid` int(11) DEFAULT NULL,
  `fkproductid` int(11) NOT NULL,
  `productname` varchar(255) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `price` decimal(10,2) DEFAULT 0.00,
  `subtotal` decimal(10,2) GENERATED ALWAYS AS (`quantity` * `price`) STORED,
  `status` enum('active','inactive') DEFAULT 'active',
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblcustomerquotes`
--

CREATE TABLE `tblcustomerquotes` (
  `pkcustomerquoteid` int(11) NOT NULL,
  `fkclientid` int(11) DEFAULT NULL,
  `customerquotenumber` varchar(255) NOT NULL,
  `customerquotetitle` varchar(255) NOT NULL,
  `customerquotenote` longtext NOT NULL,
  `customerquotedate` date DEFAULT NULL,
  `customerquotetotal` decimal(10,2) DEFAULT 0.00,
  `status` enum('active','inactive') DEFAULT 'active',
  `customerquotestatus` enum('pending','approved','cancelled') NOT NULL COMMENT '''pending'',''approved'',cancelled''',
  `customerquotepdffilename` varchar(255) NOT NULL,
  `customerquotepdffileurl` varchar(255) NOT NULL,
  `clientcontactdetailjson` longtext NOT NULL,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblfacts`
--

CREATE TABLE `tblfacts` (
  `pkfactsid` int(11) NOT NULL,
  `happyclients` int(11) DEFAULT 0,
  `happyclientslabel` varchar(255) DEFAULT 'Happy Clients',
  `gardenscompleted` int(11) DEFAULT 0,
  `gardenscompletedlabel` varchar(255) DEFAULT 'Gardens Completed',
  `dedicatedstaff` int(11) DEFAULT 0,
  `dedicatedstafflabel` varchar(255) DEFAULT 'Dedicated Staff',
  `awardsachieved` int(11) DEFAULT 0,
  `awardsachievedlabel` varchar(255) DEFAULT 'Awards Achieved',
  `factsbackgroundimage` varchar(255) DEFAULT NULL,
  `is_draft` tinyint(4) NOT NULL DEFAULT 0,
  `uid` tinyint(4) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblfeatures`
--

CREATE TABLE `tblfeatures` (
  `pkfeaturesid` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `features_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`features_data`)),
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblmode`
--

CREATE TABLE `tblmode` (
  `pkmodeid` int(11) NOT NULL,
  `mode` varchar(255) NOT NULL,
  `presubjecttext` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `uid` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblproductcare`
--

CREATE TABLE `tblproductcare` (
  `pkproductcareid` bigint(20) UNSIGNED NOT NULL,
  `fkuserownerid` int(11) DEFAULT NULL COMMENT 'project owner id',
  `fkproductid` int(11) DEFAULT NULL,
  `title` varchar(150) DEFAULT NULL,
  `icon_class` varchar(100) DEFAULT NULL COMMENT 'font-awesome / bootstrap icon class',
  `content` text DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblproductfeatures`
--

CREATE TABLE `tblproductfeatures` (
  `pkproductfeatureid` bigint(20) UNSIGNED NOT NULL,
  `fkuserownerid` int(11) DEFAULT NULL COMMENT 'project owner id',
  `fkproductid` int(11) DEFAULT NULL,
  `feature_name` varchar(100) DEFAULT NULL,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblproductimages`
--

CREATE TABLE `tblproductimages` (
  `pkproductimageid` bigint(20) UNSIGNED NOT NULL,
  `fkuserownerid` int(11) DEFAULT NULL COMMENT 'project owner id',
  `fkproductid` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `size` bigint(20) UNSIGNED DEFAULT NULL,
  `is_main` tinyint(1) DEFAULT 0,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblproductreviews`
--

CREATE TABLE `tblproductreviews` (
  `pkproductreviewid` bigint(20) UNSIGNED NOT NULL,
  `fkuserownerid` int(11) DEFAULT NULL COMMENT 'project owner id',
  `fkproductid` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  `review_title` varchar(255) DEFAULT NULL,
  `review_text` text DEFAULT NULL,
  `review_date` date DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'approved',
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblproducts`
--

CREATE TABLE `tblproducts` (
  `pkproductid` bigint(20) UNSIGNED NOT NULL,
  `fkuserownerid` int(11) DEFAULT NULL COMMENT 'project owner id',
  `fkcategorieid` int(11) DEFAULT NULL,
  `plant_code` varchar(50) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT NULL,
  `mature_size` varchar(100) DEFAULT NULL,
  `light_requirements` varchar(255) DEFAULT NULL,
  `shipping_info` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `full_description` longtext DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `isaddproductspecifications` tinyint(4) NOT NULL DEFAULT 2 COMMENT '1 = Yes ,2 = No',
  `isaddproductfeature` tinyint(4) NOT NULL DEFAULT 2 COMMENT '1 = Yes ,2 = No',
  `isaddproductcare` tinyint(4) NOT NULL DEFAULT 2 COMMENT '1 = Yes ,2 = No',
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(255) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblproductspecifications`
--

CREATE TABLE `tblproductspecifications` (
  `pkproductspecificationid` bigint(20) UNSIGNED NOT NULL,
  `fkuserownerid` int(11) DEFAULT NULL COMMENT 'project owner id',
  `fkproductid` int(11) DEFAULT NULL,
  `label` varchar(100) DEFAULT NULL,
  `value` varchar(255) DEFAULT NULL,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblprojects`
--

CREATE TABLE `tblprojects` (
  `pkprojectid` int(11) NOT NULL,
  `projecttitle` varchar(255) NOT NULL,
  `projectimage` varchar(255) DEFAULT NULL,
  `projectdescription` longtext DEFAULT NULL,
  `category` tinyint(1) DEFAULT 0 COMMENT '1 = complete, 0 = ongoing',
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` varchar(100) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblservices`
--

CREATE TABLE `tblservices` (
  `pkserviceid` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `serviceimage` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `readmore_link` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `uid` varchar(255) NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblteam`
--

CREATE TABLE `tblteam` (
  `pkteamid` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1 COMMENT '1=Active,0=Inactive',
  `sort_order` int(11) DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbltestimonials`
--

CREATE TABLE `tbltestimonials` (
  `id` int(11) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `testimonials` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`testimonials`)),
  `status` tinyint(1) DEFAULT 1 COMMENT '1=Active,0=Inactive',
  `sort_order` int(11) DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbltopfeature`
--

CREATE TABLE `tbltopfeature` (
  `pktopfeatureid` int(11) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` varchar(255) NOT NULL,
  `ordering` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `is_draft` tinyint(1) DEFAULT 0,
  `uid` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblwebsitesettings`
--

CREATE TABLE `tblwebsitesettings` (
  `pkwebsitesettingid` bigint(20) NOT NULL,
  `title` varchar(255) NOT NULL,
  `email` varchar(25) NOT NULL,
  `info_email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `facebookurl` varchar(255) NOT NULL,
  `instagramurl` varchar(255) NOT NULL,
  `linkedinurl` varchar(255) NOT NULL,
  `twitterurl` varchar(255) NOT NULL,
  `youtubeurl` varchar(255) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `usetitlelogo` tinyint(4) NOT NULL COMMENT '0 = Title , 1 = Logo',
  `mapcenter` varchar(255) NOT NULL,
  `footercopyrighttext` varchar(255) NOT NULL,
  `is_draft` tinyint(4) NOT NULL,
  `uid` varchar(55) NOT NULL,
  `ipaddress` varchar(30) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `system_addressbook`
--
ALTER TABLE `system_addressbook`
  ADD PRIMARY KEY (`pkaddressbookid`);

--
-- Indexes for table `system_emailsetting`
--
ALTER TABLE `system_emailsetting`
  ADD PRIMARY KEY (`pkemailsettingid`);

--
-- Indexes for table `system_groups`
--
ALTER TABLE `system_groups`
  ADD PRIMARY KEY (`pkgroupid`);

--
-- Indexes for table `system_mastertable`
--
ALTER TABLE `system_mastertable`
  ADD PRIMARY KEY (`pkid`);

--
-- Indexes for table `system_setting`
--
ALTER TABLE `system_setting`
  ADD PRIMARY KEY (`pksettingid`);

--
-- Indexes for table `tblaboutus`
--
ALTER TABLE `tblaboutus`
  ADD PRIMARY KEY (`pkaboutusid`);

--
-- Indexes for table `tblcarousel`
--
ALTER TABLE `tblcarousel`
  ADD PRIMARY KEY (`pkcarouselid`);

--
-- Indexes for table `tblcart`
--
ALTER TABLE `tblcart`
  ADD PRIMARY KEY (`pkcartid`);

--
-- Indexes for table `tblcategories`
--
ALTER TABLE `tblcategories`
  ADD PRIMARY KEY (`pkcategoryid`);

--
-- Indexes for table `tblclients`
--
ALTER TABLE `tblclients`
  ADD PRIMARY KEY (`pkclientid`);

--
-- Indexes for table `tblcontactus`
--
ALTER TABLE `tblcontactus`
  ADD PRIMARY KEY (`pkcontactid`);

--
-- Indexes for table `tblcontactusdetails`
--
ALTER TABLE `tblcontactusdetails`
  ADD PRIMARY KEY (`pkcontactusdetailid`);

--
-- Indexes for table `tblcustomerquoteproducts`
--
ALTER TABLE `tblcustomerquoteproducts`
  ADD PRIMARY KEY (`pkcustomerquoteproductid`);

--
-- Indexes for table `tblcustomerquotes`
--
ALTER TABLE `tblcustomerquotes`
  ADD PRIMARY KEY (`pkcustomerquoteid`);

--
-- Indexes for table `tblfacts`
--
ALTER TABLE `tblfacts`
  ADD PRIMARY KEY (`pkfactsid`);

--
-- Indexes for table `tblfeatures`
--
ALTER TABLE `tblfeatures`
  ADD PRIMARY KEY (`pkfeaturesid`);

--
-- Indexes for table `tblmode`
--
ALTER TABLE `tblmode`
  ADD PRIMARY KEY (`pkmodeid`);

--
-- Indexes for table `tblproductcare`
--
ALTER TABLE `tblproductcare`
  ADD PRIMARY KEY (`pkproductcareid`);

--
-- Indexes for table `tblproductfeatures`
--
ALTER TABLE `tblproductfeatures`
  ADD PRIMARY KEY (`pkproductfeatureid`);

--
-- Indexes for table `tblproductimages`
--
ALTER TABLE `tblproductimages`
  ADD PRIMARY KEY (`pkproductimageid`);

--
-- Indexes for table `tblproductreviews`
--
ALTER TABLE `tblproductreviews`
  ADD PRIMARY KEY (`pkproductreviewid`);

--
-- Indexes for table `tblproducts`
--
ALTER TABLE `tblproducts`
  ADD PRIMARY KEY (`pkproductid`);

--
-- Indexes for table `tblproductspecifications`
--
ALTER TABLE `tblproductspecifications`
  ADD PRIMARY KEY (`pkproductspecificationid`);

--
-- Indexes for table `tblprojects`
--
ALTER TABLE `tblprojects`
  ADD PRIMARY KEY (`pkprojectid`);

--
-- Indexes for table `tblservices`
--
ALTER TABLE `tblservices`
  ADD PRIMARY KEY (`pkserviceid`);

--
-- Indexes for table `tblteam`
--
ALTER TABLE `tblteam`
  ADD PRIMARY KEY (`pkteamid`);

--
-- Indexes for table `tbltestimonials`
--
ALTER TABLE `tbltestimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbltopfeature`
--
ALTER TABLE `tbltopfeature`
  ADD PRIMARY KEY (`pktopfeatureid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `system_addressbook`
--
ALTER TABLE `system_addressbook`
  MODIFY `pkaddressbookid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `system_emailsetting`
--
ALTER TABLE `system_emailsetting`
  MODIFY `pkemailsettingid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `system_groups`
--
ALTER TABLE `system_groups`
  MODIFY `pkgroupid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=150;

--
-- AUTO_INCREMENT for table `system_mastertable`
--
ALTER TABLE `system_mastertable`
  MODIFY `pkid` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_setting`
--
ALTER TABLE `system_setting`
  MODIFY `pksettingid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblaboutus`
--
ALTER TABLE `tblaboutus`
  MODIFY `pkaboutusid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblcarousel`
--
ALTER TABLE `tblcarousel`
  MODIFY `pkcarouselid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblcart`
--
ALTER TABLE `tblcart`
  MODIFY `pkcartid` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblcategories`
--
ALTER TABLE `tblcategories`
  MODIFY `pkcategoryid` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tblclients`
--
ALTER TABLE `tblclients`
  MODIFY `pkclientid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tblcontactus`
--
ALTER TABLE `tblcontactus`
  MODIFY `pkcontactid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblcontactusdetails`
--
ALTER TABLE `tblcontactusdetails`
  MODIFY `pkcontactusdetailid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tblcustomerquoteproducts`
--
ALTER TABLE `tblcustomerquoteproducts`
  MODIFY `pkcustomerquoteproductid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tblcustomerquotes`
--
ALTER TABLE `tblcustomerquotes`
  MODIFY `pkcustomerquoteid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblfacts`
--
ALTER TABLE `tblfacts`
  MODIFY `pkfactsid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblfeatures`
--
ALTER TABLE `tblfeatures`
  MODIFY `pkfeaturesid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblmode`
--
ALTER TABLE `tblmode`
  MODIFY `pkmodeid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblproductcare`
--
ALTER TABLE `tblproductcare`
  MODIFY `pkproductcareid` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tblproductfeatures`
--
ALTER TABLE `tblproductfeatures`
  MODIFY `pkproductfeatureid` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tblproductimages`
--
ALTER TABLE `tblproductimages`
  MODIFY `pkproductimageid` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `tblproductreviews`
--
ALTER TABLE `tblproductreviews`
  MODIFY `pkproductreviewid` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblproducts`
--
ALTER TABLE `tblproducts`
  MODIFY `pkproductid` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tblproductspecifications`
--
ALTER TABLE `tblproductspecifications`
  MODIFY `pkproductspecificationid` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblprojects`
--
ALTER TABLE `tblprojects`
  MODIFY `pkprojectid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblservices`
--
ALTER TABLE `tblservices`
  MODIFY `pkserviceid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tblteam`
--
ALTER TABLE `tblteam`
  MODIFY `pkteamid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbltestimonials`
--
ALTER TABLE `tbltestimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbltopfeature`
--
ALTER TABLE `tbltopfeature`
  MODIFY `pktopfeatureid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
