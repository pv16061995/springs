-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 29, 2026 at 09:29 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `spring`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(150) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `total_likes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `total_comments` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `total_view` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `image` varchar(500) DEFAULT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_date` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `category`, `heading`, `description`, `total_likes`, `total_comments`, `total_view`, `image`, `created_date`, `updated_date`, `status`, `display_order`) VALUES
(1, 'Real Estate', '10 Things to Consider Before Buying Your Dream Home', 'Buying a home is one of the biggest financial decisions you will make. Learn about location, budget, property documents, amenities, financing and other important factors to consider before making a purchase.', 124, 18, 3250, 'uploads/blog/blog_pic.jpeg', '2026-08-09 18:06:07', '2026-12-06 10:54:33', 1, 1),
(2, 'Property Investment', 'Why Real Estate Is a Smart Long-Term Investment', 'Real estate can provide long-term wealth creation through property appreciation, rental income and portfolio diversification. Discover the key benefits of investing in property.', 98, 12, 2840, 'uploads/blog/blog_pic.jpeg', '2026-08-09 18:06:07', '2026-12-05 21:28:04', 1, 2),
(3, 'Home Buying', 'How to Choose the Right Location for Your New Home', 'Location plays a crucial role in property value and everyday living. Explore the factors you should evaluate, including connectivity, schools, healthcare, shopping, infrastructure and future development.', 156, 24, 4120, 'uploads/blog/blog_pic.jpeg', '2026-08-09 18:06:07', '2026-12-05 21:28:07', 1, 3),
(4, 'Property Guide', 'Understanding Property Documents Before You Buy', 'Before purchasing a property, it is essential to verify ownership, approvals, title documents, tax records and other legal paperwork. This guide explains the key documents buyers should check.', 87, 9, 2310, 'uploads/blog/blog_pic.jpeg', '2026-08-09 18:06:07', '2026-12-05 21:28:30', 1, 4),
(5, 'Home Loans', 'A Complete Guide to Home Loans for First-Time Buyers', 'Understand the basics of home loans, including eligibility, down payment, interest rates, loan tenure, EMI calculation and important factors to consider before choosing a lender.', 143, 21, 3890, 'uploads/blog/blog_pic.jpeg', '2026-08-09 18:06:07', '2026-12-05 21:28:32', 1, 5),
(6, 'Real Estate Trends', 'Real Estate Trends Every Homebuyer Should Know', 'The real estate market is constantly evolving. Learn about changing buyer preferences, new developments, technology, sustainable housing and emerging property trends.', 76, 11, 1980, 'uploads/blog/blog_pic.jpeg', '2026-08-09 18:06:07', '2026-12-05 21:28:34', 1, 6),
(7, 'Property Investment', 'Residential vs Commercial Property Investment', 'Residential and commercial properties offer different investment opportunities. Compare rental income, investment requirements, risks, maintenance and potential returns before making a decision.', 112, 16, 2760, 'uploads/blog/blog_pic.jpeg', '2026-08-09 18:06:07', '2026-12-05 21:28:38', 1, 7),
(8, 'Home Selling', 'How to Increase the Value of Your Property Before Selling', 'Small improvements can make a significant difference when selling a property. Discover practical ways to improve your home presentation, functionality and overall market appeal.', 91, 14, 2450, 'uploads/blog/blog_pic.jpeg', '2026-08-09 18:06:07', '2026-12-05 21:28:40', 1, 8),
(9, 'Property Management', 'Essential Tips for Managing a Rental Property', 'Successful rental property management requires careful tenant selection, regular maintenance, proper documentation and effective financial planning. Learn how to manage your property efficiently.', 68, 8, 1740, 'uploads/blog/blog_pic.jpeg', '2026-08-09 18:06:07', '2026-12-05 21:28:42', 1, 9),
(10, 'Real Estate Advice', 'Common Mistakes to Avoid When Buying Property', 'From ignoring location and skipping document verification to stretching your budget too far, property buyers often make avoidable mistakes. Learn how to make a more informed real estate decision.', 135, 19, 3670, 'uploads/blog/blog_pic.jpeg', '2026-08-09 18:06:07', '2026-12-05 21:28:46', 1, 10);

-- --------------------------------------------------------

--
-- Table structure for table `booking_applications`
--

CREATE TABLE `booking_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_applicant` varchar(255) NOT NULL,
  `relation_1` varchar(50) DEFAULT NULL,
  `relationof_1` varchar(255) DEFAULT NULL,
  `comm_house_1` varchar(255) DEFAULT NULL,
  `comm_street_1` varchar(255) DEFAULT NULL,
  `comm_state_1` varchar(150) DEFAULT NULL,
  `comm_locality_1` varchar(255) DEFAULT NULL,
  `comm_city_1` varchar(150) DEFAULT NULL,
  `comm_pincode_1` varchar(15) DEFAULT NULL,
  `tel_1` varchar(30) DEFAULT NULL,
  `mobile_1` varchar(20) NOT NULL,
  `email_1` varchar(255) NOT NULL,
  `nationality_1` varchar(100) NOT NULL DEFAULT 'INDIAN',
  `pan_1` varchar(10) NOT NULL,
  `pan_doc_1` varchar(255) DEFAULT NULL,
  `aadhar_1` varchar(12) NOT NULL,
  `aadhar_doc_1` varchar(255) DEFAULT NULL,
  `residential_status_1` varchar(100) NOT NULL,
  `same_address_1` tinyint(1) NOT NULL DEFAULT 0,
  `perm_house_1` varchar(255) DEFAULT NULL,
  `perm_street_1` varchar(255) DEFAULT NULL,
  `perm_state_1` varchar(150) DEFAULT NULL,
  `perm_locality_1` varchar(255) DEFAULT NULL,
  `perm_city_1` varchar(150) DEFAULT NULL,
  `perm_pincode_1` varchar(15) DEFAULT NULL,
  `cust_rep` varchar(255) DEFAULT NULL,
  `assoc_code` varchar(100) DEFAULT NULL,
  `co_applicant` varchar(255) DEFAULT NULL,
  `relation_2` varchar(50) DEFAULT NULL,
  `relationof_2` varchar(255) DEFAULT NULL,
  `comm_house_2` varchar(255) DEFAULT NULL,
  `comm_street_2` varchar(255) DEFAULT NULL,
  `comm_state_2` varchar(150) DEFAULT NULL,
  `comm_locality_2` varchar(255) DEFAULT NULL,
  `comm_city_2` varchar(150) DEFAULT NULL,
  `comm_pincode_2` varchar(15) DEFAULT NULL,
  `tel_2` varchar(30) DEFAULT NULL,
  `mobile_2` varchar(20) DEFAULT NULL,
  `email_2` varchar(255) DEFAULT NULL,
  `nationality_2` varchar(100) DEFAULT 'INDIAN',
  `pan_2` varchar(10) DEFAULT NULL,
  `pan_doc_2` varchar(255) DEFAULT NULL,
  `aadhar_2` varchar(12) DEFAULT NULL,
  `aadhar_doc_2` varchar(255) DEFAULT NULL,
  `residential_status_2` varchar(100) DEFAULT NULL,
  `same_address_2` tinyint(1) NOT NULL DEFAULT 0,
  `perm_house_2` varchar(255) DEFAULT NULL,
  `perm_street_2` varchar(255) DEFAULT NULL,
  `perm_state_2` varchar(150) DEFAULT NULL,
  `perm_locality_2` varchar(255) DEFAULT NULL,
  `perm_city_2` varchar(150) DEFAULT NULL,
  `perm_pincode_2` varchar(15) DEFAULT NULL,
  `rep_mobile` varchar(20) DEFAULT NULL,
  `booking_amount` decimal(15,2) NOT NULL,
  `cheque_1` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_applications`
--

INSERT INTO `booking_applications` (`id`, `first_applicant`, `relation_1`, `relationof_1`, `comm_house_1`, `comm_street_1`, `comm_state_1`, `comm_locality_1`, `comm_city_1`, `comm_pincode_1`, `tel_1`, `mobile_1`, `email_1`, `nationality_1`, `pan_1`, `pan_doc_1`, `aadhar_1`, `aadhar_doc_1`, `residential_status_1`, `same_address_1`, `perm_house_1`, `perm_street_1`, `perm_state_1`, `perm_locality_1`, `perm_city_1`, `perm_pincode_1`, `cust_rep`, `assoc_code`, `co_applicant`, `relation_2`, `relationof_2`, `comm_house_2`, `comm_street_2`, `comm_state_2`, `comm_locality_2`, `comm_city_2`, `comm_pincode_2`, `tel_2`, `mobile_2`, `email_2`, `nationality_2`, `pan_2`, `pan_doc_2`, `aadhar_2`, `aadhar_doc_2`, `residential_status_2`, `same_address_2`, `perm_house_2`, `perm_street_2`, `perm_state_2`, `perm_locality_2`, `perm_city_2`, `perm_pincode_2`, `rep_mobile`, `booking_amount`, `cheque_1`, `status`, `created_at`, `updated_at`) VALUES
(1, 'test', 'guardian', 'Prateek Verma', 'tes', 'test', 'Uttar Pradesh', 'test', 'ETAWAH', '206001', '+919990045313', '434324234', 'prateekvermatech@gmail.com', 'INDIAN', '21212uygyu', 'uploads/booking/e1c2934e76cec4b102b0da6f98f5d384.png', '32323', 'uploads/booking/e7e9d48af6d7c7c2b757dd7b27aa9d61.png', 'Non Resident', 0, '23', '32', 'Uttar Pradesh', '32', 'ETAWAH', '206001', '23', '32', 'tes', 'guardian', 'Prateek Verma', 'tets', 'tes', 'Uttar Pradesh', 'tes', 'ETAWAH', '206001', '+919990045313', '+919990045313', 'prateekvermatech@gmail.com', 'INDIAN', '21212gmai', 'uploads/booking/b224f6174d7630ee3004222076137683.png', '2323', 'uploads/booking/d9594424469d64ba672d7d71d06f0e57.png', 'Non Resident', 0, '23', '32', 'Uttar Pradesh', '23', 'ETAWAH', '206001', '+919990045313', 12121212.00, 'uploads/booking/991270d90a37fe3aa9aa27ee3add661d.png', 1, '2026-12-26 05:06:48', NULL),
(2, 'test', 'guardian', 'Prateek Verma', 'te', 'tet', 'Uttar Pradesh', 'tes', 'ETAWAH', '206001', '+919990045313', '+919990045313', 'prateekvermatech@gmail.com', 'INDIAN', '21212gmai', 'uploads/booking/c1857eac802972f3f97419e116c1d60f.png', '32323', 'uploads/booking/a07c00158a9c9617f044a43f54482ed1.png', 'Non Resident', 0, '23', '32', 'Uttar Pradesh', '32', 'ETAWAH', '206001', '23', '32', 'tes', 'guardian', 'Prateek Verma', 'tets', 'tes', 'Uttar Pradesh', 'tes', 'ETAWAH', '206001', '+919990045313', '+919990045313', 'prateekvermatech@gmail.com', 'INDIAN', '21212gmai', 'uploads/booking/a5e17310b3d868be4d3f157b543802bb.png', '2323', 'uploads/booking/2599fe1a40d61a7c77ec575b2ff6961b.png', 'Non Resident', 0, '23', '32', 'Uttar Pradesh', '23', 'Greater Noida, Bisrakh Jalalpur', '201318', '+919990045313', 12121212.00, 'uploads/booking/275d6dfcbface9ef1c6b6af10d1acb6e.png', 1, '2026-12-26 05:21:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `chairman_msg`
--

CREATE TABLE `chairman_msg` (
  `id` int(11) NOT NULL,
  `heading` text NOT NULL,
  `description` text NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `image_xxxl` varchar(255) NOT NULL,
  `image_xxl` varchar(255) NOT NULL,
  `image_md` varchar(255) NOT NULL,
  `image_xs` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chairman_msg`
--

INSERT INTO `chairman_msg` (`id`, `heading`, `description`, `name`, `position`, `image_xxxl`, `image_xxl`, `image_md`, `image_xs`) VALUES
(1, 'FROM THE CMD’S DESK', 'I founded BST with a simple dream — to build homes that help people live better, healthier and happier lives. We embrace innovation, technology and AI, but never lose the human touch. I want every BST home to create lasting value and prosperity, and every relationship to become a genuine partnership built on trust. That, to me, is the real measure of our success.', '— Mr. Yoginder Tanwar', 'Founder, BST Developers', 'uploads/cmd/wellness-bg@xxxl.webp', 'uploads/cmd/wellness-bg@xxl.webp', 'uploads/cmd/wellness-bg@md.webp', 'uploads/cmd/wellness-bg@md.webp');

-- --------------------------------------------------------

--
-- Table structure for table `channel_partner_applications`
--

CREATE TABLE `channel_partner_applications` (
  `id` int(11) NOT NULL,
  `fullname` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `mobile` varchar(20) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `rera_no` varchar(100) NOT NULL,
  `region` varchar(150) NOT NULL,
  `pan_no` varchar(20) NOT NULL,
  `member_of` varchar(150) DEFAULT NULL,
  `gst_file` varchar(255) DEFAULT NULL,
  `rera_file` varchar(255) NOT NULL,
  `pan_file` varchar(255) NOT NULL,
  `firm_name` varchar(150) DEFAULT NULL,
  `sourcing_manager` varchar(150) DEFAULT NULL,
  `firm_type` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `channel_partner_applications`
--

INSERT INTO `channel_partner_applications` (`id`, `fullname`, `address`, `mobile`, `city`, `email`, `state`, `rera_no`, `region`, `pan_no`, `member_of`, `gst_file`, `rera_file`, `pan_file`, `firm_name`, `sourcing_manager`, `firm_type`, `created_at`) VALUES
(1, 'Prateek Verma', 'RAJPUT COLONY, RAM LILA ROAD, ETAWAH', '+919990045313', 'ETAWAH', 'prateekvermatech@gmail.com', 'Uttar Pradesh', 'rwqe', 'International', 'ABCDE12341', 'None', 'uploads/cv/0a6ddeddefeba935422595c63ab309db.pdf', 'uploads/cv/6d979513e9b29f9e7edb19c2e599b9e0.pdf', 'uploads/cv/51fdc8cf0d3830449397c7d95f7b19d1.pdf', 'eqwq', 'Social Media', 'Other', '2026-12-06 08:16:29');

-- --------------------------------------------------------

--
-- Table structure for table `contact_enquiries`
--

CREATE TABLE `contact_enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `contact_name` varchar(50) NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `contact_phone` varchar(20) NOT NULL,
  `contact_subject` varchar(150) NOT NULL,
  `contact_message` varchar(500) NOT NULL,
  `utm` text DEFAULT NULL,
  `currentPageLink` varchar(500) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_enquiries`
--

INSERT INTO `contact_enquiries` (`id`, `contact_name`, `contact_email`, `contact_phone`, `contact_subject`, `contact_message`, `utm`, `currentPageLink`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Prateek Verma', 'prateekvermatech@gmail.com', '+919990045313', 'test', 'test', '', '/springs/', 1, '2026-12-08 12:26:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `footer_menus`
--

CREATE TABLE `footer_menus` (
  `id` int(11) NOT NULL,
  `menu_section` varchar(100) NOT NULL,
  `menu_title` varchar(150) NOT NULL,
  `menu_link` varchar(500) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(4) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_menus`
--

INSERT INTO `footer_menus` (`id`, `menu_section`, `menu_title`, `menu_link`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Company', 'About Us', '/about', 1, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(2, 'Company', 'Terms & Conditions', '/terms_conditions', 2, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(3, 'Company', 'Privacy Policy', '/privacy', 3, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(4, 'Company', 'Disclaimer', '/disclaimer', 4, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(5, 'Get help', 'FAQ', '/faq', 1, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(6, 'Get help', 'Download Brochures', 'uploads/green_bhoomi.pdf', 2, 1, '2026-12-02 20:39:16', '2026-12-26 17:51:43'),
(7, 'Get help', 'Contact Us', '#callback-modal', 3, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(8, 'Media', 'Gallery', '/gallery', 1, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(9, 'Media', 'Podcasts & Videos', '/news', 2, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(10, 'Media', 'News Coverage', '/news', 3, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(11, 'Quick Links', 'Become a CP', '/channelpartner', 1, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(12, 'Quick Links', 'Book a Plot', '#callback-modal', 2, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16'),
(13, 'Quick Links', 'Chat With Us', 'https://wa.me/1234567890', 3, 1, '2026-12-02 20:39:16', '2026-12-02 20:39:16');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_images`
--

CREATE TABLE `gallery_images` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(500) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery_images`
--

INSERT INTO `gallery_images` (`id`, `title`, `category`, `description`, `image`, `alt_text`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Modern Residences', 'exterior', 'Exterior Architecture', 'uploads/bst_gallery/1.webp', 'Modern residences', 1, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(2, 'Luxury Interiors', 'interior', 'Interior Design', 'uploads/bst_gallery/2.webp', 'Luxury interior', 2, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(3, 'Meeting With CRM', 'exterior', 'Meeting With CRM', 'uploads/bst_gallery/3.webp', 'Meeting with CRM', 3, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(4, 'Sneak peek of our BST Site', 'amenities', 'Sneak peek of our BST Site', 'uploads/bst_gallery/4.webp', 'BST Site', 4, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(5, 'Green Spaces', 'interior', 'Landscape Design', 'uploads/bst_gallery/5.webp', 'Landscaped gardens', 5, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(6, 'Meet And Greet', 'interior', 'Meet And Greet', 'uploads/bst_gallery/6.webp', 'Meet and greet', 6, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(7, 'Hearing Channel Partner Views', 'amenities', 'Hearing Channel Partner Views', 'uploads/bst_gallery/7.webp', 'Channel partner views', 7, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(8, 'Gathering Customer Feedback', 'exterior', 'Gathering Customer Feedback', 'uploads/bst_gallery/8.webp', 'Customer feedback', 8, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(9, 'Convenience Store', 'amenities', 'Green Spaces', 'uploads/bst_gallery/9.webp', 'Convenience store', 9, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(10, 'Children Park', 'amenities', 'Green Spaces', 'assets/images/media/infrastructure/childrenpark/xxl.webp', 'Children park', 10, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(11, 'Yoga Deck', 'interior', 'Yoga Deck', 'assets/images/media/infrastructure/yogadeck/xxl.webp', 'Yoga deck', 11, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(12, 'Community Spaces', 'amenities', 'Modern Amenities', 'assets/images/media/infrastructure/pergola/xxl.webp', 'Community facilities', 12, 1, '2026-12-21 14:34:35', '2026-12-21 14:34:35'),
(13, 'Open Air Gym', 'exterior', 'Open Air Gym', 'assets/images/media/infrastructure/openair/xxl.webp', 'Open air gym', 13, 1, '2026-12-21 14:34:35', '2026-12-21 14:41:56');

-- --------------------------------------------------------

--
-- Table structure for table `hero_caption_section`
--

CREATE TABLE `hero_caption_section` (
  `id` int(11) NOT NULL,
  `main_heading` varchar(255) NOT NULL,
  `sub_heading` text DEFAULT NULL,
  `primary_button_text` varchar(100) DEFAULT NULL,
  `primary_button_link` varchar(255) DEFAULT NULL,
  `secondary_button_text` varchar(100) DEFAULT NULL,
  `secondary_button_link` varchar(255) DEFAULT NULL,
  `video_link` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 1,
  `status` tinyint(1) DEFAULT 1 COMMENT '1=Active,0=Inactive',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero_caption_section`
--

INSERT INTO `hero_caption_section` (`id`, `main_heading`, `sub_heading`, `primary_button_text`, `primary_button_link`, `secondary_button_text`, `secondary_button_link`, `video_link`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, '<span>Building Tomorrow\'s Communities with</span><br /> Trust, Innovation <span>&amp;</span> Sustainable Growth', 'At BST Developers, we don\'t just develop land—we create thoughtfully planned communities that combine modern infrastructure, sustainable living, and long-term value. Every project is designed to offer aspiring Indian families a better lifestyle while creating wealth for generations.', 'Explore Our Projects', 'projects', 'Get in Touch', '#callback-modal', 'https://player.vimeo.com/video/1242808745?loop=1&muted=1&autoplay=1&autopause=0&background=1', 1, 1, '2026-07-28 13:29:35', '2026-12-26 23:07:14');

-- --------------------------------------------------------

--
-- Table structure for table `hero_slider_section`
--

CREATE TABLE `hero_slider_section` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image_xs` varchar(255) NOT NULL,
  `image_md` varchar(255) NOT NULL,
  `image_xxl` varchar(255) NOT NULL,
  `image_xxxl` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero_slider_section`
--

INSERT INTO `hero_slider_section` (`id`, `title`, `image_xs`, `image_md`, `image_xxl`, `image_xxxl`, `sort_order`, `status`, `created_at`) VALUES
(1, 'Gallery 1', 'uploads/gallery/gallery-1@xs.webp', 'uploads/gallery/gallery-1@md.webp', 'uploads/gallery/gallery-1@xxl.webp', 'uploads/gallery/gallery-1@xxxl.webp', 1, 1, '2026-07-28 06:44:59'),
(2, 'Gallery 2', 'uploads/gallery/gallery-2@xs.webp', 'uploads/gallery/gallery-2@md.webp', 'uploads/gallery/gallery-2@xxl.webp', 'uploads/gallery/gallery-2@xxxl.webp', 2, 1, '2026-07-28 06:44:59'),
(3, 'Gallery 3', 'uploads/gallery/gallery-3@xs.webp', 'uploads/gallery/gallery-3@md.webp', 'uploads/gallery/gallery-3@xxl.webp', 'uploads/gallery/gallery-3@xxxl.webp', 3, 1, '2026-07-28 06:44:59'),
(4, 'Gallery 4', 'uploads/gallery/gallery-4@xs.webp', 'uploads/gallery/gallery-4@md.webp', 'uploads/gallery/gallery-4@xxl.webp', 'uploads/gallery/gallery-4@xxxl.webp', 4, 1, '2026-07-28 06:44:59'),
(5, 'Gallery 5', 'uploads/gallery/gallery-5@xs.webp', 'uploads/gallery/gallery-5@md.webp', 'uploads/gallery/gallery-5@xxl.webp', 'uploads/gallery/gallery-5@xxxl.webp', 5, 1, '2026-07-28 06:44:59'),
(6, 'Gallery 6', 'uploads/gallery/gallery-6@xs.webp', 'uploads/gallery/gallery-6@md.webp', 'uploads/gallery/gallery-6@xxl.webp', 'uploads/gallery/gallery-6@xxxl.webp', 6, 1, '2026-07-28 06:44:59'),
(7, 'Gallery 7', 'uploads/gallery/gallery-7@xs.webp', 'uploads/gallery/gallery-7@md.webp', 'uploads/gallery/gallery-7@xxl.webp', 'uploads/gallery/gallery-7@xxxl.webp', 7, 1, '2026-07-28 06:44:59'),
(8, 'Gallery 8', 'uploads/gallery/gallery-8@xs.webp', 'uploads/gallery/gallery-8@md.webp', 'uploads/gallery/gallery-8@xxl.webp', 'uploads/gallery/gallery-8@xxxl.webp', 8, 1, '2026-07-28 06:44:59'),
(9, 'Gallery 9', 'uploads/gallery/gallery-9@xs.webp', 'uploads/gallery/gallery-9@md.webp', 'uploads/gallery/gallery-9@xxl.webp', 'uploads/gallery/gallery-9@xxxl.webp', 9, 1, '2026-07-28 06:44:59'),
(10, 'Gallery 10', 'uploads/gallery/gallery-10@xs.webp', 'uploads/gallery/gallery-10@md.webp', 'uploads/gallery/gallery-10@xxl.webp', 'uploads/gallery/gallery-10@xxxl.webp', 10, 1, '2026-07-28 06:44:59'),
(11, 'Gallery 11', 'uploads/gallery/gallery-11@xs.webp', 'uploads/gallery/gallery-11@md.webp', 'uploads/gallery/gallery-11@xxl.webp', 'uploads/gallery/gallery-11@xxxl.webp', 11, 1, '2026-07-28 06:44:59'),
(12, 'Gallery 12', 'uploads/gallery/gallery-12@xs.webp', 'uploads/gallery/gallery-12@md.webp', 'uploads/gallery/gallery-12@xxl.webp', 'uploads/gallery/gallery-12@xxxl.webp', 12, 1, '2026-07-28 06:44:59'),
(13, 'Gallery 13', 'uploads/gallery/gallery-13@xs.webp', 'uploads/gallery/gallery-13@md.webp', 'uploads/gallery/gallery-13@xxl.webp', 'uploads/gallery/gallery-13@xxxl.webp', 13, 1, '2026-07-28 06:44:59'),
(14, 'Gallery 14', 'uploads/gallery/gallery-14@xs.webp', 'uploads/gallery/gallery-14@md.webp', 'uploads/gallery/gallery-14@xxl.webp', 'uploads/gallery/gallery-14@xxxl.webp', 14, 1, '2026-07-28 06:44:59'),
(15, 'Gallery 15', 'uploads/gallery/gallery-15@xs.webp', 'uploads/gallery/gallery-15@md.webp', 'uploads/gallery/gallery-15@xxl.webp', 'uploads/gallery/gallery-15@xxxl.webp', 15, 1, '2026-07-28 06:44:59'),
(16, 'Gallery 16', 'uploads/gallery/gallery-16@xs.webp', 'uploads/gallery/gallery-16@md.webp', 'uploads/gallery/gallery-16@xxl.webp', 'uploads/gallery/gallery-16@xxxl.webp', 16, 1, '2026-07-28 06:44:59'),
(17, 'Gallery 17', 'uploads/gallery/gallery-17@xs.webp', 'uploads/gallery/gallery-17@md.webp', 'uploads/gallery/gallery-17@xxl.webp', 'uploads/gallery/gallery-17@xxxl.webp', 17, 1, '2026-07-28 06:44:59'),
(18, 'Gallery 18', 'uploads/gallery/gallery-18@xs.webp', 'uploads/gallery/gallery-18@md.webp', 'uploads/gallery/gallery-18@xxl.webp', 'uploads/gallery/gallery-18@xxxl.webp', 18, 1, '2026-07-28 06:44:59'),
(19, 'Gallery 19', 'uploads/gallery/gallery-19@xs.webp', 'uploads/gallery/gallery-19@md.webp', 'uploads/gallery/gallery-19@xxl.webp', 'uploads/gallery/gallery-19@xxxl.webp', 19, 1, '2026-07-28 06:44:59');

-- --------------------------------------------------------

--
-- Table structure for table `home_about_section`
--

CREATE TABLE `home_about_section` (
  `id` int(11) NOT NULL,
  `main_heading` varchar(255) NOT NULL,
  `sub_heading` text NOT NULL,
  `button_text` varchar(255) NOT NULL,
  `button_link` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `slider_1_xxxl` varchar(255) NOT NULL,
  `slider_1_xxl` varchar(255) NOT NULL,
  `slider_1_md` varchar(255) NOT NULL,
  `slider_1_xs` varchar(255) NOT NULL,
  `slider_2_xxxl` varchar(255) NOT NULL,
  `slider_2_xxl` varchar(255) NOT NULL,
  `slider_2_md` varchar(255) NOT NULL,
  `slider_2_xs` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 1,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_about_section`
--

INSERT INTO `home_about_section` (`id`, `main_heading`, `sub_heading`, `button_text`, `button_link`, `image`, `description`, `slider_1_xxxl`, `slider_1_xxl`, `slider_1_md`, `slider_1_xs`, `slider_2_xxxl`, `slider_2_xxl`, `slider_2_md`, `slider_2_xs`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'A Dream That Became a Vision', 'BST Developers India Pvt. Ltd. was born from a vision—to redefine the future of Indian real estate by creating developments that combine world-class planning, sustainable infrastructure, and lasting value.\r\n <br /><br />\r\nFounded by Mr. Yoginder Tanwar, BST was established with a singular purpose: to make premium lifestyles accessible to India\'s growing middle class without compromising on quality, trust, or affordability.\r\n<br /> <br />', 'Read More...', 'about', 'uploads/home/intro-image@md.webp', '\"Together, we\'re building communities that reflect quality, inspire trust, and shape the future of India.\"', 'uploads/home/about/opening-1@xxxl.webp', 'uploads/home/about/opening-1@xxl.webp', 'uploads/home/about/opening-1@md.webp', 'uploads/home/about/opening-1@xs.webp', 'uploads/home/about/opening-3@xxxl.webp', 'uploads/home/about/opening-3@xxl.webp', 'uploads/home/about/opening-3@md.webp', 'uploads/home/about/opening-3@xs.webp', 1, 1, '2026-12-27 08:39:43', '2026-12-27 05:14:37');

-- --------------------------------------------------------

--
-- Table structure for table `home_amenties_gallery`
--

CREATE TABLE `home_amenties_gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `image_xxxl` varchar(255) NOT NULL,
  `image_xxl` varchar(255) NOT NULL,
  `image_md` varchar(255) NOT NULL,
  `image_xs` varchar(255) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_date` datetime DEFAULT current_timestamp(),
  `updated_date` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_amenties_gallery`
--

INSERT INTO `home_amenties_gallery` (`id`, `title`, `sub_title`, `description`, `image_xxxl`, `image_xxl`, `image_md`, `image_xs`, `status`, `display_order`, `created_date`, `updated_date`) VALUES
(1, 'Fitness', 'Elevate your wellness with spaces designed to keep you active every day.', '<p>Gym<br>Yoga Deck<br>Basket Ball<br>Running trek</p>', 'uploads\\home\\amenties\\residence-fitness@xxxl.webp', 'uploads\\home\\amenties\\residence-fitness@xxl.webp', 'uploads\\home\\amenties\\residence-fitness@md.webp', 'uploads\\home\\amenties\\residence-fitness@xs.webp', 1, 1, '2026-08-16 20:17:20', '2026-12-27 11:09:31'),
(2, 'Fun', 'Every corner invites adventure, every moment becomes a memory.<br /><br />', 'Swimming Pool<br />Kids Play Area<br />Amphitheatre', 'uploads\\home\\amenties\\residence-fun@xxxl.webp', 'uploads\\home\\amenties\\residence-fun@xxl.webp', 'uploads\\home\\amenties\\residence-fun@md.webp', 'uploads\\home\\amenties\\residence-fun@xs.webp', 1, 2, '2026-08-16 20:18:46', '2026-12-27 11:02:53'),
(3, 'Lifestyle Concierge', 'Experience effortless living with personalized services at your fingertips.', 'Reception<br />Entry Lobby<br />Concierge<br />ClubHouse<br />Premium Interiors', 'uploads\\home\\amenties\\residence-lifestyle@xxxl.webp', 'uploads\\home\\amenties\\residence-lifestyle@xxl.webp', 'uploads\\home\\amenties\\residence-lifestyle@md.webp', 'uploads\\home\\amenties\\residence-lifestyle@xs.webp', 1, 3, '2026-08-16 20:19:33', '2026-12-27 11:02:47');

-- --------------------------------------------------------

--
-- Table structure for table `home_amenties_slider`
--

CREATE TABLE `home_amenties_slider` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) DEFAULT NULL,
  `image_xxxl` varchar(255) NOT NULL,
  `image_xxl` varchar(255) NOT NULL,
  `image_md` varchar(255) NOT NULL,
  `image_xs` varchar(255) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_date` datetime DEFAULT current_timestamp(),
  `updated_date` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_amenties_slider`
--

INSERT INTO `home_amenties_slider` (`id`, `title`, `sub_title`, `image_xxxl`, `image_xxl`, `image_md`, `image_xs`, `status`, `display_order`, `created_date`, `updated_date`) VALUES
(1, 'Amenties', 'Collection of premium living spaces', 'uploads/home/amenties/residence-tree@xxxl.webp', 'uploads/home/amenties/residence-tree@xxl.webp', 'uploads/home/amenties/residence-tree@md.webp', 'uploads/home/amenties/residence-bg-xs@xs.webp', 1, 1, '2026-08-16 13:04:20', '2026-08-16 13:10:33');

-- --------------------------------------------------------

--
-- Table structure for table `home_project_caption`
--

CREATE TABLE `home_project_caption` (
  `id` int(11) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `video_link` varchar(500) DEFAULT NULL,
  `video_bg_xxxl` varchar(255) DEFAULT NULL,
  `video_bg_xxl` varchar(255) DEFAULT NULL,
  `video_bg_md` varchar(255) DEFAULT NULL,
  `video_bg_xs` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_project_caption`
--

INSERT INTO `home_project_caption` (`id`, `heading`, `video_link`, `video_bg_xxxl`, `video_bg_xxl`, `video_bg_md`, `video_bg_xs`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Enjoy nature&rsquo;s embrace that shields you from the world outside.\r\n                    Climbing rooftop plants, winding layouts of flowerbeds, emerald lawns.\r\n                    BST Developers lets you learn the art of leisure.', 'https://player.vimeo.com/video/1224540641?loop=1&muted=1&autoplay=1&autopause=0&background=1', 'uploads/home/nature/nature-video@xxxl.webp', 'uploads/home/nature/nature-video@xxl.webp', 'uploads/home/nature/nature-video@md.webp', 'uploads/home/nature/nature-video@xs.webp', 1, 1, '2026-12-27 14:06:16', '2026-12-27 14:06:16');

-- --------------------------------------------------------

--
-- Table structure for table `home_project_img_gallery`
--

CREATE TABLE `home_project_img_gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image_xxxl` varchar(500) NOT NULL,
  `image_xxl` varchar(500) NOT NULL,
  `image_md` varchar(500) NOT NULL,
  `image_xs` varchar(500) NOT NULL,
  `position` enum('left','right') DEFAULT 'left',
  `status` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_date` datetime DEFAULT current_timestamp(),
  `updated_date` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_project_img_gallery`
--

INSERT INTO `home_project_img_gallery` (`id`, `title`, `image_xxxl`, `image_xxl`, `image_md`, `image_xs`, `position`, `status`, `display_order`, `created_date`, `updated_date`) VALUES
(1, 'Design Image 1', 'uploads/home/project_img/design-1@xxxl.webp', 'uploads/home/project_img/design-1@xxl.webp', 'uploads/home/project_img/design-1@md.webp', 'uploads/home/project_img/design-1@md.webp', 'left', 1, 1, '2026-08-18 12:48:51', '2026-08-19 14:42:26'),
(2, 'Design Image 2', 'uploads/home/project_img/design-2@xxxl.webp', 'uploads/home/project_img/design-2@xxl.webp', 'uploads/home/project_img/design-2@md.webp', 'uploads/home/project_img/design-2@md.webp', 'right', 1, 2, '2026-08-18 12:48:51', '2026-08-19 14:42:30'),
(3, 'Design Image 3', 'uploads/home/project_img/design-3@xxxl.webp', 'uploads/home/project_img/design-3@xxl.webp', 'uploads/home/project_img/design-3@md.webp', 'uploads/home/project_img/design-3@md.webp', 'right', 1, 3, '2026-08-18 12:48:51', '2026-08-19 14:42:33'),
(4, 'Design Image 4', 'uploads/home/project_img/design-4@xxxl.webp', 'uploads/home/project_img/design-4@xxl.webp', 'uploads/home/project_img/design-4@md.webp', 'uploads/home/project_img/design-4@md.webp', 'right', 1, 4, '2026-08-18 12:48:51', '2026-08-19 14:42:37');

-- --------------------------------------------------------

--
-- Table structure for table `home_project_img_slider`
--

CREATE TABLE `home_project_img_slider` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `description2` text NOT NULL,
  `description3` text NOT NULL,
  `image_xxxl` varchar(255) NOT NULL,
  `image_xxl` varchar(255) NOT NULL,
  `image_md` varchar(255) NOT NULL,
  `image_xs` varchar(255) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_date` datetime DEFAULT current_timestamp(),
  `updated_date` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_project_img_slider`
--

INSERT INTO `home_project_img_slider` (`id`, `title`, `sub_title`, `description`, `description2`, `description3`, `image_xxxl`, `image_xxl`, `image_md`, `image_xs`, `status`, `display_order`, `created_date`, `updated_date`) VALUES
(1, 'Project Image', 'The Foundation of Your Future.', 'Discover premium plots in a thoughtfully planned community where wide roads, lush green parks, a play area, an open-air gym, a yoga deck, and an amphitheatre create the perfect setting for your dream home. Build your future in a location designed for comfort, connectivity, and lasting value.', 'Each plot reflects boundless perspectives in its glistening waves, inviting you             to look farther with a fuller palette of possibilities.', 'ROOTED IN INDIA. INSPIRED BY THE WORLD.\n</br></br>\nRooted in Indian Vastu and inspired by the world’s finest ideas in architecture, art and innovation, we create spaces filled with light, nature and positive energy—where families flourish, communities belong and life feels better.\n</br></br>\nHuman in Purpose. Global in Vision.\nDesigned for Life. Built for Generations.</br></br>', 'uploads/home/project_img/design-bg@xxxl.webp', 'uploads/home/project_img/design-bg@xxl.webp', 'uploads/home/project_img/design-bg@md.webp', 'uploads/home/project_img/design-bg@md.webp', 1, 1, '2026-08-18 12:01:07', '2026-09-19 22:13:10');

-- --------------------------------------------------------

--
-- Table structure for table `home_statistics`
--

CREATE TABLE `home_statistics` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `count` varchar(100) NOT NULL,
  `video_link` text NOT NULL,
  `mobile_bg_img` varchar(255) NOT NULL,
  `image_xs` varchar(255) NOT NULL,
  `image_md` varchar(255) NOT NULL,
  `image_xxl` varchar(255) NOT NULL,
  `image_xxxl` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL,
  `p_start` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_statistics`
--

INSERT INTO `home_statistics` (`id`, `name`, `count`, `video_link`, `mobile_bg_img`, `image_xs`, `image_md`, `image_xxl`, `image_xxxl`, `sort_order`, `p_start`, `status`, `created_at`) VALUES
(1, 'Years of Experience', '10+', 'https://player.vimeo.com/video/1218240651?loop=1&amp;muted=1&amp;autoplay=1&amp;autopause=0&amp;background=1', 'uploads/home/statistics/place-bg-1-xs@xs.webp', 'uploads/home/statistics/place-caption-1@xs.webp', 'uploads/home/statistics/place-caption-1@md.webp', 'uploads/home/statistics/place-caption-1@xxl.webp', 'uploads/home/statistics/place-caption-1@xxl.webp', 1, '', 1, '2026-10-17 08:06:43'),
(2, 'Completed Projects', '2', 'https://player.vimeo.com/video/1224540641?loop=1&amp;muted=1&amp;autoplay=1&amp;autopause=0&amp;background=1', 'uploads/home/statistics/place-bg-2-xs@xs.webp', 'uploads/home/statistics/place-caption-3@xs.webp', 'uploads/home/statistics/place-caption-3@md.webp', 'uploads/home/statistics/place-caption-3@xxl.webp', 'uploads/home/statistics/place-caption-3@xxl.webp', 2, '-100', 1, '2026-10-17 08:06:43'),
(3, 'Happy Customers', '100+', 'https://player.vimeo.com/video/1218239890?loop=1&amp;muted=1&amp;autoplay=1&amp;autopause=0&amp;background=1', 'uploads/home/statistics/place-bg-3-xs@xs.webp', 'uploads/home/statistics/place-caption-3@xs.webp', 'uploads/home/statistics/place-caption-2@md.webp', 'uploads/home/statistics/place-caption-2@xxl.webp', 'uploads/home/statistics/place-caption-2@xxl.webp', 3, '-200', 1, '2026-10-17 08:06:43'),
(5, 'Land Bank', '2,45,025 Sq Ft', 'https://player.vimeo.com/video/1224540641?loop=1&amp;muted=1&amp;autoplay=1&amp;autopause=0&amp;background=1', 'uploads/home/statistics/place-bg-2-xs@xs.webp', 'uploads/home/statistics/place-caption-4@xs.webp', 'uploads/home/statistics/place-caption-4@md.webp', 'uploads/home/statistics/place-caption-4@xxl.webp', 'uploads/home/statistics/place-caption-4@xxl.webp', 4, '-300', 1, '2026-10-17 08:06:43');

-- --------------------------------------------------------

--
-- Table structure for table `interior_images`
--

CREATE TABLE `interior_images` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `thumb` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 1,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interior_images`
--

INSERT INTO `interior_images` (`id`, `image`, `thumb`, `alt_text`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'uploads/gallery/interiors-slider-3-xxxl.webp', 'uploads/gallery/interiors-thumb-3.webp', 'interiors-slider-3', 1, 1, '2026-08-09 08:05:02', '2026-08-09 09:01:41'),
(2, 'uploads/gallery/interiors-slider-2-xxxl.webp', 'uploads/gallery/interiors-thumb-2.webp', 'interiors-slider-2', 1, 1, '2026-08-09 08:05:34', '2026-08-09 09:01:45'),
(3, 'uploads/gallery/interiors-slider-1-xxxl.webp', 'uploads/gallery/interiors-thumb-1.webp', 'interiors-slider-1', 1, 1, '2026-08-09 08:05:46', '2026-08-09 09:01:48'),
(4, 'uploads/gallery/interiors-slider-4-xxxl.webp', 'uploads/gallery/interiors-thumb-4.webp', 'interiors-slider-4', 1, 1, '2026-08-09 08:06:52', '2026-08-09 09:01:51'),
(5, 'uploads/gallery/interiors-slider-5-xxxl.webp', 'uploads/gallery/interiors-thumb-5.webp', 'interiors-slider-5', 1, 1, '2026-08-09 08:06:52', '2026-08-09 09:01:54');

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` int(10) UNSIGNED NOT NULL,
  `fullname` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `experience` varchar(50) NOT NULL,
  `company` varchar(150) NOT NULL,
  `position` varchar(200) NOT NULL,
  `cv_file` varchar(255) DEFAULT NULL,
  `sourcing_manager` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_applications`
--

INSERT INTO `job_applications` (`id`, `fullname`, `email`, `mobile`, `experience`, `company`, `position`, `cv_file`, `sourcing_manager`, `created_at`) VALUES
(1, 'Prateek Verma', 'prateekvermatech@gmail.com', '+919990045313', '10', 'bstdeveloper', 'MEP Plant & Machinery In-Charge', 'uploads/cv/56f59e5e635d4fad56a6e4168ffab818.pdf', 'Other', '2026-12-05 16:07:30');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `permission_name` varchar(255) NOT NULL,
  `href` varchar(255) NOT NULL DEFAULT '',
  `icon` varchar(255) NOT NULL DEFAULT '',
  `target` varchar(255) NOT NULL DEFAULT 'self',
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '0: Deactive, 1: Active, 2: Delete',
  `parent_id` int(11) NOT NULL DEFAULT 0,
  `priority` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `name`, `permission_name`, `href`, `icon`, `target`, `status`, `parent_id`, `priority`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Dashboard', 'DASHBOARD', 'dashboard', 'fa fa-home', 'self', 1, 0, 1, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(2, 'Testimonials', 'TESTIMONIALS', 'testimonial', 'fa fa-comments', '', 1, 0, 2, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(3, 'Chairman Message', 'CHAIRMAN_MSG', 'chairmanmsg', 'fa fa-user-secret', 'self', 1, 0, 3, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(4, 'Philosophy', 'HOME_PHILOSOPHY', 'philosophy?page=home', 'fa fa-users', 'self', 1, 61, 4, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(5, 'Contact Us', 'SETTINGS', 'setting', 'fa fa-cogs', '', 1, 0, 3, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(55, 'Support', 'SUPPORT', '', 'fa fa-headphones', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(57, 'Statistics', 'STATISTICS', 'statistics', 'fa fa-line-chart', '', 1, 61, 2, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(58, 'Website Menus', 'WEBSITEMENUS', 'websitemenu', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(59, 'Footer Menus', 'FOOTERMENUS', 'footermenus', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(60, 'Sliders', 'SLIDERS', 'sliders', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(61, 'Home Page', 'HOME_PAGE', '', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(62, 'About Us', 'ABOUT_PAGE', '', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(63, 'Investor Guide', 'INVESTOR_GUIDE_PAGE', '', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(64, 'Gallery', 'GALLERY_PAGE', '', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(65, 'Media Center', 'MEDIA_CENTER_PAGE', '', 'fa fa-newspaper-o ', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(66, 'Channel Partners', 'CHANNEL_PARTNERS_PAGE', '', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(67, 'Application Form', 'APPLICATION_FORM_PAGE', '', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(68, 'Location', 'LOCATION_PAGE', '', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(69, 'Career', 'CAREER_PAGE', '', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(70, 'Slider', 'MEDIA_CENTER_SLIDER', 'sliders?page=news', 'fa fa-list', 'self', 0, 65, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(71, 'News List', 'NEWS_LIST', 'newslist', 'fa fa-list', 'self', 1, 65, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(72, 'Slider', 'LOCATION_SLIDER', 'sliders?page=location', 'fa fa-list', 'self', 1, 68, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(73, 'Slider', 'CAREERS_SLIDER', 'sliders?page=careers', 'fa fa-list', 'self', 1, 69, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(74, 'Slider', 'APPLICATION_SLIDER', 'sliders?page=application_form', 'fa fa-list', 'self', 1, 67, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(75, 'Slider', 'GALLERY_SLIDER', 'sliders?page=gallery', 'fa fa-list', 'self', 1, 64, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(76, 'Slider', 'CHANNEL_PARTNERS_SLIDER', 'sliders?page=channel_partners', 'fa fa-list', 'self', 1, 66, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(77, 'Slider', 'INVESTOR_GUIDE_SLIDER', 'sliders?page=investor_guide', 'fa fa-list', 'self', 1, 63, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(78, 'Slider', 'ABOUT_SLIDER', 'sliders?page=about', 'fa fa-list', 'self', 1, 62, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(79, 'Slider', 'HOME_SLIDER', 'sliders?page=home', 'fa fa-list', 'self', 1, 61, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(80, 'Philosophy', 'ABOUT_PHILOSOPHY', 'philosophy?page=about', 'fa fa-users', 'self', 1, 62, 4, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(81, 'Blogs', 'BLOGS', 'blog', 'fa fa-comments', '', 1, 0, 2, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(82, 'Job Application', 'CAREERS_APPLICATION', 'career', 'fa fa-list', 'self', 1, 104, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(83, 'Channel Partners Request', 'CHANNEL_PARTNERS_APPLICATION', 'channelpartner', 'fa fa-list', 'self', 1, 104, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(84, 'Why Invest', 'WHY_INVEST', 'whyinvest', 'fa fa-list', 'self', 1, 63, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(85, 'Why Invest Pages', 'WHY_INVEST_PAGES', 'whyinvestpages', 'fa fa-list', 'self', 1, 63, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(86, 'Why Invest Advantages', 'WHY_INVEST_ADVANTAGES', 'whyinvestadvantages', 'fa fa-list', 'self', 1, 63, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(87, 'Why Invest Highlights', 'WHY_INVEST_HIGHLIGHTS', 'whyinvesthighlights', 'fa fa-list', 'self', 1, 63, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(88, 'Why Invest Statistics', 'WHY_INVEST_STATISTICS', 'whyinveststatistics', 'fa fa-list', 'self', 1, 63, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(89, 'Why Invest Videos', 'WHY_INVEST_VIDEOS', 'whyinvestvideos', 'fa fa-list', 'self', 1, 63, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(90, 'Slider', 'PROJECTS_SLIDER', 'sliders?page=projects', 'fa fa-list', 'self', 1, 91, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(91, 'Projects', 'PROJECTS_PAGE', '', 'fa fa-list', '', 1, 0, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(92, 'Projects List', 'PROJECTS_LIST', 'projectlist', 'fa fa-list', 'self', 1, 91, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(93, 'Projects Gallery', 'PROJECT_GALLERY', 'projectgallery', 'fa fa-list', 'self', 1, 91, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(94, 'Projects Plot Options', 'PROJECT_PLOT_OPTIONS', 'projectplotoptions', 'fa fa-list', 'self', 1, 91, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(95, 'Projects Location Points', 'PROJECT_LOCATION_POINTS', 'projectlocationpoints', 'fa fa-list', 'self', 1, 91, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(96, 'Projects Amenities', 'PROJECT_AMENITIES', 'projectamenities', 'fa fa-list', 'self', 1, 91, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(97, 'Projects Specialities', 'PROJECT_SPECIALITIES', 'projectspecialities', 'fa fa-list', 'self', 1, 91, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(98, 'Projects Features', 'PROJECT_FEATURES', 'projectfeatures', 'fa fa-list', 'self', 1, 91, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(99, 'Projects Page Content', 'PROJECT_PAGE_CONTENT', 'projectpagecontent', 'fa fa-list', 'self', 1, 91, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(100, 'Projects Highlights', 'PROJECT_HIGHLIGHTS', 'projecthighlights', 'fa fa-list', 'self', 1, 91, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(101, 'Application Form List', 'APPLICATION_REQUEST', 'applicationformlist', 'fa fa-list', 'self', 1, 104, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(102, 'Get In Touch Request', 'GET_IN_TOUCH', 'getintouch', 'fa fa-comments', '', 1, 104, 2, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(103, 'Contact Request', 'CONTACT_REQ', 'contactenquiries', 'fa fa-comments', '', 1, 104, 2, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(104, 'Form Requests', 'FORM_REQ', '', 'fa fa-comments', '', 1, 0, 2, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(105, 'Site Visit Request', 'SITE_VISIT_REQ', 'sitevisit', 'fa fa-comments', '', 1, 104, 2, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(106, 'Gallery Images', 'GALLERY_IMAGES', 'galleryimages', 'fa fa-list', 'self', 1, 64, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(107, 'Hero Section Caption', 'HOME_CAPTION', 'homehero', 'fa fa-list', 'self', 1, 61, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(108, 'About Section', 'HOME_ABOUT', 'homeabout', 'fa fa-list', 'self', 1, 61, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL),
(109, 'Amenities Section', 'HOME_AMENITIES', 'homeamenties', 'fa fa-list', 'self', 1, 61, 11, '2026-06-23 15:44:00', '2026-06-23 15:44:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `news_list`
--

CREATE TABLE `news_list` (
  `id` int(11) NOT NULL,
  `category` varchar(255) NOT NULL,
  `title` text NOT NULL,
  `link` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` int(11) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 1,
  `is_main` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news_list`
--

INSERT INTO `news_list` (`id`, `category`, `title`, `link`, `image`, `date`, `created_date`, `updated_date`, `status`, `display_order`, `is_main`) VALUES
(1, 'NEWS', 'BST Developers India Pvt. Ltd. Introduces its flagship Project “BST-Green Bhoomi”', 'https://constructionnarchitecture.com/bst-developers-india-pvt-ltd-introduces-its-flagship-project-bst-green-bhoomi/', '', '2023-05-05', '2026-12-04 17:43:51', '2026-12-04 17:43:51', 1, 1, 0),
(2, 'NEWS', 'BST Developers launches “BST-Green Bhoomi”', 'https://realtynmore.com/bst-developers-launches-bst-green-bhoomi/', '', '2023-05-05', '2026-12-04 17:45:41', '2026-12-04 17:45:41', 1, 1, 0),
(3, 'NEWS', 'Grand launch of BST-Green Bhoomi Company aims to grow Rs 1000 crore in the next 3 years', 'https://m.haryana.punjabkesari.in/haryana/news/bst-greens-launched-new-project-in-gurgaon-1816638', '', '2023-05-04', '2026-12-04 17:46:49', '2026-12-04 17:46:49', 1, 1, 0),
(4, 'NEWS', 'BST Developers launches first project BST Green Land Project', 'https://gurugramnewsnetwork.com/bst-developers-launches-first-project-bst-green-bhoomi-project/', '', '2023-05-04', '2026-12-04 17:53:43', '2026-12-04 17:53:43', 1, 1, 0),
(5, 'FEATURED', 'CSR Activity by BST', 'javascript:;', '', '2023-05-05', '2026-12-04 17:54:48', '2026-12-04 17:54:48', 1, 1, 0),
(6, 'FEATURED', 'BST Developers India Pvt. Ltd. Files Draft Papers for Rs 1000 Crore IPO. We have employed Vedic Architecture, also known as Vastu Shastra, an ancient Indian system of architechture and design that orginated in the Vedic period of Indian history. It is based on the concept of creating living spaces are in harmony with the natural environment and the cosmic energies.\r\n', 'javascript:;', 'uploads/news/img_130613244704_39.webp', '2026-10-10', '2026-12-04 17:59:12', '2026-12-04 17:59:12', 1, 1, 1),
(7, 'FEATURED', 'Why are NCR home prices rising so fast?', 'https://www.indiatoday.in/business/real-estate/story/why-are-ncr-home-prices-rising-so-fast-3006367-2026-09-30', '', '2026-10-01', '2026-12-04 17:59:12', '2026-12-04 17:59:12', 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `permission_users`
--

CREATE TABLE `permission_users` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `text` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permission_usertypes`
--

CREATE TABLE `permission_usertypes` (
  `id` int(11) NOT NULL,
  `user_type` int(11) NOT NULL,
  `text` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permission_usertypes`
--

INSERT INTO `permission_usertypes` (`id`, `user_type`, `text`, `status`, `created_date`) VALUES
(1, 1, '{\"DASHBOARD\":{\"read\":1,\"write\":1,\"delete\":1},\"TESTIMONIALS\":{\"read\":1,\"write\":1,\"delete\":1},\"CHAIRMAN_MSG\":{\"read\":1,\"write\":1,\"delete\":1},\"HOME_PHILOSOPHY\":{\"read\":1,\"write\":1,\"delete\":1},\"SETTINGS\":{\"read\":1,\"write\":1,\"delete\":1},\"SUPPORT\":{\"read\":0,\"write\":0,\"delete\":0},\"STATISTICS\":{\"read\":1,\"write\":1,\"delete\":1},\"WEBSITEMENUS\":{\"read\":1,\"write\":1,\"delete\":1},\"FOOTERMENUS\":{\"read\":1,\"write\":1,\"delete\":1},\"SLIDERS\":{\"read\":0,\"write\":0,\"delete\":0},\"HOME_PAGE\":{\"read\":1,\"write\":1,\"delete\":1},\"ABOUT_PAGE\":{\"read\":1,\"write\":1,\"delete\":1},\"INVESTOR_GUIDE_PAGE\":{\"read\":1,\"write\":1,\"delete\":1},\"GALLERY_PAGE\":{\"read\":1,\"write\":1,\"delete\":1},\"MEDIA_CENTER_PAGE\":{\"read\":1,\"write\":1,\"delete\":1},\"CHANNEL_PARTNERS_PAGE\":{\"read\":1,\"write\":1,\"delete\":1},\"APPLICATION_FORM_PAGE\":{\"read\":1,\"write\":1,\"delete\":1},\"LOCATION_PAGE\":{\"read\":1,\"write\":1,\"delete\":1},\"CAREER_PAGE\":{\"read\":1,\"write\":1,\"delete\":1},\"MEDIA_CENTER_SLIDER\":{\"read\":1,\"write\":1,\"delete\":1},\"NEWS_LIST\":{\"read\":1,\"write\":1,\"delete\":1},\"LOCATION_SLIDER\":{\"read\":1,\"write\":1,\"delete\":1},\"APPLICATION_SLIDER\":{\"read\":1,\"write\":1,\"delete\":1},\"CAREERS_SLIDER\":{\"read\":1,\"write\":1,\"delete\":1},\"GALLERY_SLIDER\":{\"read\":1,\"write\":1,\"delete\":1},\"CHANNEL_PARTNERS_SLIDER\":{\"read\":1,\"write\":1,\"delete\":1},\"INVESTOR_GUIDE_SLIDER\":{\"read\":1,\"write\":1,\"delete\":1},\"ABOUT_SLIDER\":{\"read\":1,\"write\":1,\"delete\":1},\"HOME_SLIDER\":{\"read\":1,\"write\":1,\"delete\":1},\"ABOUT_PHILOSOPHY\":{\"read\":1,\"write\":1,\"delete\":1},\"BLOGS\":{\"read\":1,\"write\":1,\"delete\":1},\"CAREERS_APPLICATION\":{\"read\":1,\"write\":1,\"delete\":1},\"CHANNEL_PARTNERS_APPLICATION\":{\"read\":1,\"write\":1,\"delete\":1},\"WHY_INVEST\":{\"read\":1,\"write\":1,\"delete\":1},\"WHY_INVEST_PAGES\":{\"read\":1,\"write\":1,\"delete\":1},\"WHY_INVEST_VIDEOS\":{\"read\":1,\"write\":1,\"delete\":1},\"WHY_INVEST_ADVANTAGES\":{\"read\":1,\"write\":1,\"delete\":1},\"WHY_INVEST_HIGHLIGHTS\":{\"read\":1,\"write\":1,\"delete\":1},\"WHY_INVEST_STATISTICS\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECTS_SLIDER\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECTS_PAGE\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECT_GALLERY\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECT_PLOT_OPTIONS\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECT_LOCATION_POINTS\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECT_AMENITIES\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECT_SPECIALITIES\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECT_FEATURES\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECT_PAGE_CONTENT\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECTS_LIST\":{\"read\":1,\"write\":1,\"delete\":1},\"PROJECT_HIGHLIGHTS\":{\"read\":1,\"write\":1,\"delete\":1},\"APPLICATION_REQUEST\":{\"read\":1,\"write\":1,\"delete\":1},\"GET_IN_TOUCH\":{\"read\":1,\"write\":1,\"delete\":1},\"CONTACT_REQ\":{\"read\":1,\"write\":1,\"delete\":1},\"SITE_VISIT_REQ\":{\"read\":1,\"write\":1,\"delete\":1},\"FORM_REQ\":{\"read\":1,\"write\":1,\"delete\":1},\"GALLERY_IMAGES\":{\"read\":1,\"write\":1,\"delete\":1},\"HOME_CAPTION\":{\"read\":1,\"write\":1,\"delete\":1},\"HOME_ABOUT\":{\"read\":1,\"write\":1,\"delete\":1},\"HOME_AMENITIES\":{\"read\":1,\"write\":1,\"delete\":1}}', 1, '2023-08-02 09:26:01');

-- --------------------------------------------------------

--
-- Table structure for table `philosophies`
--

CREATE TABLE `philosophies` (
  `id` int(10) UNSIGNED NOT NULL,
  `page_name` varchar(255) NOT NULL,
  `short_name` varchar(100) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_xxxl` varchar(255) NOT NULL,
  `image_xxl` varchar(255) NOT NULL,
  `image_md` varchar(255) NOT NULL,
  `image_xs` varchar(255) NOT NULL,
  `display_status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `display_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `philosophies`
--

INSERT INTO `philosophies` (`id`, `page_name`, `short_name`, `heading`, `description`, `image_xxxl`, `image_xxl`, `image_md`, `image_xs`, `display_status`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'HOME', 'B', 'Best of Everything', 'We strive to deliver excellence ineveryaspect—from strategic locations and premium planning to superior infrastructure, quality construction, and customer experience. Every BST project reflects our commitment to offering nothing but the best.', 'uploads/philosophies/wellness_slider_1_xxxl.webp', 'uploads/philosophies/wellness_slider_1_xxl.webp', 'uploads/philosophies/wellness_slider_1_md.webp', 'uploads/philosophies/wellness_slider_1_xs.webp', 1, 1, '2026-07-27 08:31:06', '2026-12-20 11:44:52'),
(2, 'HOME', 'S', 'Sustainable Future', 'Our developments are designed with tomorrow in mind. Green landscapes, open spaces, efficient planning, and environmentally responsible practices help us create communities that are healthier, smarter, and built to last for future generations.', 'uploads/philosophies/wellness_slider_2_xxxl.webp', 'uploads/philosophies/wellness_slider_2_xxl.webp', 'uploads/philosophies/wellness_slider_2_md.webp', 'uploads/philosophies/wellness_slider_2_xs.webp', 1, 2, '2026-07-27 08:33:46', '2026-12-20 11:46:26'),
(4, 'ABOUT', '', 'BST aspires to become an Indian unicorn in the next 3–5 years', '', 'uploads/philosophies/image-1@xxxl.webp', 'uploads/philosophies/image-1@xxl.webp', 'uploads/philosophies/image-1@md.webp', 'uploads/philosophies/image-1@xs.webp', 1, 1, '2026-07-27 08:34:24', '2026-12-20 11:49:52'),
(5, 'ABOUT', '', 'We at BST dare to fly high', '', 'uploads/philosophies/image-2@xxxl.webp', 'uploads/philosophies/image-2@xxl.webp', 'uploads/philosophies/image-2@md.webp', 'uploads/philosophies/image-2@xs.webp', 1, 2, '2026-07-27 08:34:24', '2026-12-20 11:49:35'),
(6, 'ABOUT', '', 'Hawk Eye - At the BST Group, we keep a hawk eye on detailing', '', 'uploads/philosophies/image-3@xxxl.webp', 'uploads/philosophies/image-3@xxl.webp', 'uploads/philosophies/image-3@md.webp', 'uploads/philosophies/image-3@xs.webp', 1, 3, '2026-07-27 08:34:24', '2026-12-20 11:50:13'),
(7, 'ABOUT', '', 'We at BST know that big dream starts with small action', '', 'uploads/philosophies/image-4@xxxl.webp', 'uploads/philosophies/image-4@xxl.webp', 'uploads/philosophies/image-4@md.webp', 'uploads/philosophies/image-4@xs.webp', 1, 4, '2026-07-27 08:34:24', '2026-12-20 11:48:58'),
(8, 'ABOUT', '', 'Determination is in our DNA', '', 'uploads/philosophies/image-5@xxxl.webp', 'uploads/philosophies/image-5@xxl.webp', 'uploads/philosophies/image-5@md.webp', 'uploads/philosophies/image-5@xs.webp', 1, 5, '2026-07-27 08:34:24', '2026-12-20 11:48:43'),
(9, 'HOME', 'T', 'Trust & Technology', 'Trust forms the foundation of every relationship we build. By integrating transparency, ethical business practices, and modern technology into every stage of development, we ensure confidence, reliability, and seamless experiences for our customers.', 'uploads/philosophies/wellness_slider_3_xxxl.webp', 'uploads/philosophies/wellness_slider_3_xxl.webp', 'uploads/philosophies/wellness_slider_3_md.webp', 'uploads/philosophies/wellness_slider_3_xs.webp', 1, 3, '2026-07-27 08:34:24', '2026-12-20 11:47:40');

-- --------------------------------------------------------

--
-- Table structure for table `preloader_images`
--

CREATE TABLE `preloader_images` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `image_xs` varchar(255) NOT NULL,
  `image_md` varchar(255) NOT NULL,
  `image_xxl` varchar(255) NOT NULL,
  `image_xxxl` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 1,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `preloader_images`
--

INSERT INTO `preloader_images` (`id`, `section_id`, `image_xs`, `image_md`, `image_xxl`, `image_xxxl`, `alt_text`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'uploads/gallery/preloader-left-1-xs.webp', 'uploads/gallery/preloader-left-1-md.webp', 'uploads/gallery/preloader-left-1-xxl.webp', 'uploads/gallery/preloader-left-1-xxxl.webp', NULL, 1, 1, '2026-07-28 04:17:05', NULL),
(2, 1, 'uploads/gallery/preloader-left-2-xs.webp', 'uploads/gallery/preloader-left-2-md.webp', 'uploads/gallery/preloader-left-2-xxl.webp', 'uploads/gallery/preloader-left-2-xxxl.webp', NULL, 2, 1, '2026-07-28 04:17:05', NULL),
(3, 1, 'uploads/gallery/preloader-left-3-xs.webp', 'uploads/gallery/preloader-left-3-md.webp', 'uploads/gallery/preloader-left-3-xxl.webp', 'uploads/gallery/preloader-left-3-xxxl.webp', NULL, 3, 1, '2026-07-28 04:17:05', NULL),
(4, 2, 'uploads/gallery/preloader-right-1-xs.webp', 'uploads/gallery/preloader-right-1-md.webp', 'uploads/gallery/preloader-right-1-xxl.webp', 'uploads/gallery/preloader-right-1-xxxl.webp', NULL, 1, 1, '2026-07-28 04:17:05', NULL),
(5, 2, 'uploads/gallery/preloader-right-2-xs.webp', 'uploads/gallery/preloader-right-2-md.webp', 'uploads/gallery/preloader-right-2-xxl.webp', 'uploads/gallery/preloader-right-2-xxxl.webp', NULL, 2, 1, '2026-07-28 04:17:05', NULL),
(6, 2, 'uploads/gallery/preloader-right-3-xs.webp', 'uploads/gallery/preloader-right-3-md.webp', 'uploads/gallery/preloader-right-3-xxxl.webp', 'uploads/gallery/preloader-right-3-xxl.webp', NULL, 3, 1, '2026-07-28 04:17:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `preloader_sections`
--

CREATE TABLE `preloader_sections` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `section_key` varchar(50) NOT NULL,
  `display_order` int(11) DEFAULT 1,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `preloader_sections`
--

INSERT INTO `preloader_sections` (`id`, `title`, `section_key`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Left Gallery', 'left', 1, 1, '2026-07-28 04:17:05', NULL),
(2, 'Right Gallery', 'right', 2, 1, '2026-07-28 04:17:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_name` varchar(255) NOT NULL,
  `project_category` varchar(100) NOT NULL,
  `project_status` varchar(100) NOT NULL,
  `short_description` text DEFAULT NULL,
  `image_xs` varchar(255) DEFAULT NULL,
  `image_md` varchar(255) DEFAULT NULL,
  `image_xxl` varchar(255) DEFAULT NULL,
  `image_xxxl` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `display_status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `project_name`, `project_category`, `project_status`, `short_description`, `image_xs`, `image_md`, `image_xxl`, `image_xxxl`, `slug`, `sort_order`, `display_status`, `created_at`, `updated_at`) VALUES
(1, 'BST Green Bhoomi', 'Residential', 'Delivered', 'A thoughtfully planned plotted development strategically located near the Dwarka Expressway, offering exceptional connectivity and long-term investment potential.', 'assets/images/media/landing/3.nature/green_bhoomi_xs.webp', 'assets/images/media/landing/3.nature/green_bhoomi_md.webp', 'assets/images/media/landing/3.nature/green_bhoomi_xxl.webp', 'assets/images/media/landing/3.nature/green_bhoomi_xxxl.webp', 'greenbhoomi', 1, 1, '2026-12-07 21:42:33', '2026-12-09 11:29:02'),
(2, 'BST Green Gold', 'Residential', 'Delivered', 'Premium plotted spaces thoughtfully planned for those who value freedom, flexibility, and a well-connected lifestyle. Offering the opportunity to create a home or investment tailored to your vision.', 'assets/images/media/landing/3.nature/green_gold_xs.webp', 'assets/images/media/landing/3.nature/green_gold_md.webp', 'assets/images/media/landing/3.nature/green_gold_xxl.webp', 'assets/images/media/landing/3.nature/green_gold_xxxl.webp', 'greengold', 2, 1, '2026-12-07 21:42:33', '2026-12-07 21:42:33'),
(3, 'Entertainment Center', 'Recreational', 'Upcoming', 'A vibrant entertainment destination designed for families and communities to enjoy leisure, recreation, dining, and memorable experiences in a lively modern environment.', 'assets/images/media/landing/3.nature/entertainment_xs.webp', 'assets/images/media/landing/3.nature/entertainment_md.webp', 'assets/images/media/landing/3.nature/entertainment_xxl.webp', 'assets/images/media/landing/3.nature/entertainment_xxxl.webp', NULL, 3, 1, '2026-12-07 21:42:33', '2026-12-07 22:51:13'),
(4, 'Hospitality', 'Commercial', 'Upcoming', 'BST is expanding into hospitality by developing premium destinations that blend comfort, contemporary design, and memorable guest experiences, catering to both leisure and business travellers.', 'assets/images/media/landing/3.nature/hospitality_xs.webp', 'assets/images/media/landing/3.nature/hospitality_md.webp', 'assets/images/media/landing/3.nature/hospitality_xxl.webp', 'assets/images/media/landing/3.nature/hospitality_xxxl.webp', NULL, 4, 1, '2026-12-07 21:42:33', '2026-12-07 22:51:15'),
(5, 'Luxury Villas', 'Residential', 'Upcoming', 'Exclusive luxury villas crafted for refined living, offering spacious interiors, elegant architecture, private outdoor spaces, and a sophisticated lifestyle within a thoughtfully planned community.', 'assets/images/media/landing/3.nature/luxury_villa_xs.webp', 'assets/images/media/landing/3.nature/luxury_villa_md.webp', 'assets/images/media/landing/3.nature/luxury_villa_xxl.webp', 'assets/images/media/landing/3.nature/luxury_villa_xxxl.webp', NULL, 5, 1, '2026-12-07 21:42:33', '2026-12-07 22:51:18'),
(6, 'High End SCOs', 'Commercial', 'Upcoming', 'A premium commercial destination crafted for ambitious businesses, discerning investors, and modern brands. Designed to offer high visibility, flexible spaces, and an upscale environment for thriving retail and corporate experiences.', 'assets/images/media/landing/3.nature/sco_xs.webp', 'assets/images/media/landing/3.nature/sco_md.webp', 'assets/images/media/landing/3.nature/sco_xxl.webp', 'assets/images/media/landing/3.nature/sco_xxxl.webp', NULL, 6, 1, '2026-12-07 21:42:33', '2026-12-07 22:51:20'),
(7, 'High Rise Cluster', 'Residential', 'Upcoming', 'A thoughtfully planned high-rise residential cluster designed to bring together contemporary architecture, elevated living, and vibrant community spaces. Offering panoramic views, modern amenities, and a refined lifestyle in a well-connected urban environment.', 'assets/images/media/landing/3.nature/highrise_xs.webp', 'assets/images/media/landing/3.nature/highrise_md.webp', 'assets/images/media/landing/3.nature/highrise_xxl.webp', 'assets/images/media/landing/3.nature/highrise_xxxl.webp', NULL, 7, 1, '2026-12-07 21:42:33', '2026-12-07 22:51:23');

-- --------------------------------------------------------

--
-- Table structure for table `project_amenities`
--

CREATE TABLE `project_amenities` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_xs` varchar(255) DEFAULT NULL,
  `image_md` varchar(255) DEFAULT NULL,
  `image_xxl` varchar(255) DEFAULT NULL,
  `image_xxxl` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_amenities`
--

INSERT INTO `project_amenities` (`id`, `project_id`, `title`, `image_xs`, `image_md`, `image_xxl`, `image_xxxl`, `sort_order`, `status`) VALUES
(1, 1, 'Open-Air Gym', 'assets/images/media/infrastructure/openair/xs.webp', 'assets/images/media/infrastructure/openair/md.webp', 'assets/images/media/infrastructure/openair/xxl.webp', 'assets/images/media/infrastructure/openair/xxxl.webp', 1, 1),
(2, 1, 'Parks', 'assets/images/media/infrastructure/community_park/design-bg@md.webp', 'assets/images/media/infrastructure/community_park/design-bg@md.webp', 'assets/images/media/infrastructure/community_park/design-bg@md.webp', 'assets/images/media/infrastructure/community_park/design-bg@md.webp', 2, 1),
(3, 1, 'Children\'s Play Playground', 'assets/images/media/infrastructure/childrenpark/xs.webp', 'assets/images/media/infrastructure/childrenpark/md.webp', 'assets/images/media/infrastructure/childrenpark/xxl.webp', 'assets/images/media/infrastructure/childrenpark/xxxl.webp', 3, 1),
(4, 1, 'Yoga Deck', 'assets/images/media/infrastructure/yogadeck/xs.webp', 'assets/images/media/infrastructure/yogadeck/md.webp', 'assets/images/media/infrastructure/yogadeck/xxl.webp', 'assets/images/media/infrastructure/yogadeck/xxxl.webp', 4, 1),
(5, 1, 'Amphitheatre', 'assets/images/media/infrastructure/amphitheatre/xs.webp', 'assets/images/media/infrastructure/amphitheatre/md.webp', 'assets/images/media/infrastructure/amphitheatre/xxl.webp', 'assets/images/media/infrastructure/amphitheatre/xxxl.webp', 5, 1),
(6, 1, 'Basketball Court', 'assets/images/media/infrastructure/basketball/xs.webp', 'assets/images/media/infrastructure/basketball/md.webp', 'assets/images/media/infrastructure/basketball/xxl.webp', 'assets/images/media/infrastructure/basketball/xxxl.webp', 6, 1),
(7, 2, 'Open-Air Gym', NULL, 'assets/images/media/infrastructure/openair/md.webp', NULL, NULL, 1, 1),
(8, 2, 'Parks', NULL, 'assets/images/media/infrastructure/community_park/design-bg@md.webp', NULL, NULL, 2, 1),
(9, 2, 'Children\'s Play Playground', NULL, 'assets/images/media/infrastructure/childrenpark/md.webp', NULL, NULL, 3, 1),
(10, 2, 'Yoga Deck', NULL, 'assets/images/media/infrastructure/yogadeck/md.webp', NULL, NULL, 4, 1),
(11, 2, 'Amphitheatre', NULL, 'assets/images/media/infrastructure/amphitheatre/md.webp', NULL, NULL, 5, 1),
(12, 2, 'Basketball Court', NULL, 'assets/images/media/infrastructure/basketball/md.webp', NULL, NULL, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `project_enquiries`
--

CREATE TABLE `project_enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `project_id` int(11) NOT NULL,
  `comments` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_enquiries`
--

INSERT INTO `project_enquiries` (`id`, `name`, `phone`, `email`, `project_id`, `comments`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Prateek Verma', '9990045313', 'prateekvermatech@gmail.com', 2, 'test', 1, '2026-12-08 12:12:30', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `project_features`
--

CREATE TABLE `project_features` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `icon_class` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_features`
--

INSERT INTO `project_features` (`id`, `project_id`, `icon_class`, `title`, `description`, `sort_order`, `status`) VALUES
(1, 1, 'fas fa-location-dot', 'Ideally Located', NULL, 1, 1),
(2, 1, 'fas fa-ruler-combined', 'Well-Planned Plots', NULL, 2, 1),
(3, 1, 'fas fa-tree', 'Green Open Spaces', NULL, 3, 1),
(4, 2, 'fa-solid fa-location-dot', 'Ideally\nLocated', NULL, 1, 1),
(5, 2, 'fa-solid fa-ruler-combined', 'Well-Planned\nPlots', NULL, 2, 1),
(6, 2, 'fa-solid fa-tree', 'Green\nOpen Spaces', NULL, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `project_gallery`
--

CREATE TABLE `project_gallery` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_gallery`
--

INSERT INTO `project_gallery` (`id`, `project_id`, `image`, `alt_text`, `sort_order`, `status`) VALUES
(1, 1, 'assets/images/media/green_bhomi/gallery_1.webp', 'Green Bhoomi Gallery Image 01', 1, 1),
(2, 1, 'assets/images/media/green_bhomi/gallery_2.webp', 'Green Bhoomi Gallery Image 02', 2, 1),
(3, 1, 'assets/images/media/green_bhomi/gallery_3.webp', 'Green Bhoomi Gallery Image 03', 3, 1),
(4, 1, 'assets/images/media/green_bhomi/gallery_4.webp', 'Green Bhoomi Gallery Image 04', 4, 1),
(5, 2, 'assets/images/media/green_bhomi/gallery_1.webp', 'Green Gold Gallery Image 01', 1, 1),
(6, 2, 'assets/images/media/green_bhomi/gallery_2.webp', 'Green Gold Gallery Image 02', 2, 1),
(7, 2, 'assets/images/media/green_bhomi/gallery_3.webp', 'Green Gold Gallery Image 03', 3, 1),
(8, 2, 'assets/images/media/green_bhomi/gallery_4.webp', 'Green Gold Gallery Image 04', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `project_highlights`
--

CREATE TABLE `project_highlights` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `highlight` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `display_status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_highlights`
--

INSERT INTO `project_highlights` (`id`, `project_id`, `highlight`, `sort_order`, `display_status`, `created_at`) VALUES
(1, 4, 'Premium Hospitality Spaces', 1, 1, '2026-12-07 22:24:53'),
(2, 4, 'Luxury Accommodation', 2, 1, '2026-12-07 22:24:53'),
(3, 4, 'Banquet & Celebration Facilities', 3, 1, '2026-12-07 22:25:53'),
(4, 4, 'Business & Conference Facilities', 4, 1, '2026-12-07 22:25:53'),
(5, 4, 'Ideal for Leisure & Business Stays', 5, 1, '2026-12-07 22:26:03'),
(6, 1, 'Premium residential plots', 0, 1, '2026-12-07 22:29:00'),
(7, 1, 'Located near Dwarka Expressway', 0, 1, '2026-12-07 22:29:00'),
(8, 1, 'Adjacent to a 75-meter wide road', 0, 1, '2026-12-07 22:29:00'),
(9, 1, 'Excellent connectivity', 0, 1, '2026-12-07 22:29:00'),
(10, 1, 'High appreciation potential', 0, 1, '2026-12-07 22:29:00'),
(11, 2, 'Landscaped Zen Park', 0, 1, '2026-12-07 22:31:23'),
(12, 2, 'Children\'s Play Area', 0, 1, '2026-12-07 22:31:23'),
(13, 2, 'Open Air Gym', 0, 1, '2026-12-07 22:31:23'),
(14, 2, 'Amphitheatre', 0, 1, '2026-12-07 22:31:23'),
(15, 2, 'Community-focused planning', 0, 1, '2026-12-07 22:31:23'),
(16, 3, 'Multipurpose Entertainment Zones', 0, 1, '2026-12-07 22:33:01'),
(17, 3, 'Family Recreation & Activity Areas', 0, 1, '2026-12-07 22:33:01'),
(18, 3, 'Indoor & Outdoor Games', 0, 1, '2026-12-07 22:33:01'),
(19, 3, 'Dedicated Kids’ Play Zone', 0, 1, '2026-12-07 22:33:01'),
(20, 3, 'Cafe\'s & Casual Dining', 0, 1, '2026-12-07 22:33:01'),
(21, 5, 'Spacious Luxury Villas', 0, 1, '2026-12-07 22:34:50'),
(22, 5, 'Contemporary Architecture', 0, 1, '2026-12-07 22:34:50'),
(23, 5, 'Spacious Bedrooms & Living Areas', 0, 1, '2026-12-07 22:34:50'),
(24, 5, 'Enhanced Privacy & Security', 0, 1, '2026-12-07 22:34:50'),
(25, 5, 'Exclusive Community Living', 0, 1, '2026-12-07 22:34:50'),
(26, 6, 'Premium Shop-Cum-Office Spaces', 0, 1, '2026-12-07 22:36:06'),
(27, 6, 'High-Street Retail Experience', 0, 1, '2026-12-07 22:36:06'),
(28, 6, 'Prime Commercial Location', 0, 1, '2026-12-07 22:36:06'),
(29, 6, 'Dedicated Parking Facilities', 0, 1, '2026-12-07 22:36:06'),
(30, 6, 'Excellent Brand Visibility', 0, 1, '2026-12-07 22:36:06'),
(31, 7, 'Premium High-Rise Residences', 0, 1, '2026-12-07 22:37:52'),
(32, 7, 'Contemporary Architectural Design', 0, 1, '2026-12-07 22:37:52'),
(33, 7, 'Landscaped Podiums & Green Spaces', 0, 1, '2026-12-07 22:37:52'),
(34, 7, 'Modern Lifestyle Amenities', 0, 1, '2026-12-07 22:37:52'),
(35, 7, 'Dedicated Parking', 0, 1, '2026-12-07 22:37:52');

-- --------------------------------------------------------

--
-- Table structure for table `project_location_points`
--

CREATE TABLE `project_location_points` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_location_points`
--

INSERT INTO `project_location_points` (`id`, `project_id`, `icon`, `title`, `sort_order`, `status`) VALUES
(1, 1, '◎', 'Sector 99A, Gurgaon', 1, 1),
(2, 1, '◎', 'Near Dwarka Expressway', 2, 1),
(3, 1, '◎', '75-Metre Road', 3, 1),
(4, 1, '◇', 'Excellent road connectivity', 4, 1),
(5, 1, '◇', 'Proximity to residential & commercial zones', 5, 1),
(6, 2, '◎', 'Sector 99A, Gurgaon', 1, 1),
(7, 2, '◎', 'Near Dwarka Expressway', 2, 1),
(8, 2, '◎', '75-Metre Road', 3, 1),
(9, 2, '◇', 'Excellent road connectivity', 4, 1),
(10, 2, '◇', 'Proximity to residential & commercial zones', 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `project_page_content`
--

CREATE TABLE `project_page_content` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `hero_eyebrow` varchar(255) DEFAULT NULL,
  `hero_title` varchar(255) DEFAULT NULL,
  `hero_subtitle` text DEFAULT NULL,
  `hero_location` varchar(255) DEFAULT NULL,
  `hero_nearby_location` varchar(255) DEFAULT NULL,
  `hero_plot_size` varchar(255) DEFAULT NULL,
  `hero_bg_class` varchar(255) DEFAULT NULL,
  `brochure_file` varchar(255) DEFAULT NULL,
  `about_title` varchar(255) DEFAULT NULL,
  `about_subtitle` varchar(255) DEFAULT NULL,
  `about_description` text DEFAULT NULL,
  `location_title` varchar(255) DEFAULT NULL,
  `location_subtitle` varchar(255) DEFAULT NULL,
  `location_description` text DEFAULT NULL,
  `location_map_image` varchar(255) DEFAULT NULL,
  `location_map_link` text DEFAULT NULL,
  `location_button_text` varchar(255) DEFAULT NULL,
  `plot_title` varchar(255) DEFAULT NULL,
  `plot_subtitle` text DEFAULT NULL,
  `plot_note` varchar(255) DEFAULT NULL,
  `plot_button_text` varchar(255) DEFAULT NULL,
  `plot_image_xs` varchar(255) DEFAULT NULL,
  `plot_image_md` varchar(255) DEFAULT NULL,
  `plot_image_xxl` varchar(255) DEFAULT NULL,
  `plot_image_xxxl` varchar(255) DEFAULT NULL,
  `gallery_title` varchar(255) DEFAULT NULL,
  `gallery_subtitle` varchar(255) DEFAULT NULL,
  `gallery_button_text` varchar(255) DEFAULT NULL,
  `gallery_button_link` varchar(255) DEFAULT NULL,
  `cta_title` varchar(255) DEFAULT NULL,
  `cta_description` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_page_content`
--

INSERT INTO `project_page_content` (`id`, `project_id`, `hero_eyebrow`, `hero_title`, `hero_subtitle`, `hero_location`, `hero_nearby_location`, `hero_plot_size`, `hero_bg_class`, `brochure_file`, `about_title`, `about_subtitle`, `about_description`, `location_title`, `location_subtitle`, `location_description`, `location_map_image`, `location_map_link`, `location_button_text`, `plot_title`, `plot_subtitle`, `plot_note`, `plot_button_text`, `plot_image_xs`, `plot_image_md`, `plot_image_xxl`, `plot_image_xxxl`, `gallery_title`, `gallery_subtitle`, `gallery_button_text`, `gallery_button_link`, `cta_title`, `cta_description`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'RESIDENTIAL PLOTS', 'BST GREEN BHOOMI', 'Where Your Plot Becomes the\nFoundation of Better Living.', 'Sector 99A, Gurgaon', 'Near Dwarka Expressway', 'Plot Sizes: 100 – 179 Sq. Yards', 'hero_section_bg_green_bhoomi', 'uploads/green_bhoomi.pdf', '360° About Green Bhoomi', 'A community planned around the way you want to live.', 'BST Green Bhoomi brings together thoughtfully planned residential plots and everyday amenities in Sector 99A, Gurgaon. With plot options from 100 to 179 Sq. Yards, it gives you the freedom to build a home that reflects your lifestyle, while enjoying the advantages of a well-designed community.', 'Location Advantage', 'Connected to Gurgaon. Close to What’s Next.', 'Strategically located in Sector 99A, Gurgaon, Green Bhoomi benefits from excellent connectivity to Dwarka Expressway and key destinations in the NCR.', 'assets/images/media/landing/5.map/map-eng@xxl.webp', 'https://maps.app.goo.gl/5KUW7YrQ5jdG7hhT7', 'EXPLORE THE LOCATION', 'Plot Options', 'A Plot That Gives You the Freedom to Build Your Way.', '*Plot sizes and availability subject to inventory.', 'CHECK AVAILABLE PLOTS', 'assets/images/media/green_bhomi/xs.webp', 'assets/images/media/green_bhomi/md.webp', 'assets/images/media/green_bhomi/xxl.webp', 'assets/images/media/green_bhomi/xxxl.webp', 'Experience Green Gold', 'A Lifestyle Surrounded by Greenery', 'VIEW GALLERY', 'gallery', 'Your Plot. Your Plans. Your Future.', 'Join a thriving community at BST Green Bhoomi.', 1, '2026-12-08 10:58:26', '2026-12-24 21:35:58'),
(2, 2, 'RESIDENTIAL PLOTS', 'BST GREEN GOLD', 'Where Your Plot Becomes the\nFoundation of Better Living.', 'Sector 99A, Gurgaon', 'Near Dwarka Expressway', 'Plot Sizes: 100 – 179 Sq. Yards', 'hero_section_bg_green_gold', 'uploads/green_gold.pdf', '360° About Green Gold', 'A community planned around the way you want to live.', 'BST Green Gold brings together thoughtfully planned residential plots and everyday amenities in Sector 99A, Gurgaon. With plot options from 100 to 179 Sq. Yards, it gives you the freedom to build a home that reflects your lifestyle, while enjoying the advantages of a well-designed community.', 'Location Advantage', 'Connected to Gurgaon. Close to What\'s Next.', 'Strategically located in Sector 99A, Gurgaon, Green Gold benefits from excellent connectivity to Dwarka Expressway and key destinations in the NCR.', 'assets/images/media/landing/5.map/map-eng@xxl.webp', 'https://maps.app.goo.gl/5KUW7YrQ5jdG7hhT7', 'EXPLORE THE LOCATION', 'Plot Options', 'A Plot That Gives You the Freedom to Build Your Way.', '*Plot sizes and availability subject to inventory.', 'CHECK AVAILABLE PLOTS', 'assets/images/media/green_gold/xs.webp', 'assets/images/media/green_gold/md.webp', 'assets/images/media/green_gold/xxl.webp', 'assets/images/media/green_gold/xxxl.webp', 'Experience Green Gold', 'A Lifestyle Surrounded by Greenery', 'VIEW GALLERY', 'gallery', 'Your Plot. Your Plans. Your Future.', 'Join a thriving community at BST Green Gold.', 1, '2026-12-08 11:14:48', '2026-12-24 21:36:12');

-- --------------------------------------------------------

--
-- Table structure for table `project_plot_options`
--

CREATE TABLE `project_plot_options` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `plot_size` varchar(100) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_plot_options`
--

INSERT INTO `project_plot_options` (`id`, `project_id`, `plot_size`, `sort_order`, `status`) VALUES
(1, 1, '100 Sq. Yards', 1, 1),
(2, 1, '125 Sq. Yards', 2, 1),
(3, 1, '150 Sq. Yards', 3, 1),
(4, 1, '179 Sq. Yards', 4, 1),
(5, 2, '100 Sq. Yards', 1, 1),
(6, 2, '125 Sq. Yards', 2, 1),
(7, 2, '150 Sq. Yards', 3, 1),
(8, 2, '179 Sq. Yards', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `project_properties`
--

CREATE TABLE `project_properties` (
  `project_property_id` int(10) UNSIGNED NOT NULL,
  `property_name` varchar(255) NOT NULL,
  `property_code` varchar(50) DEFAULT NULL,
  `property_type_id` int(10) UNSIGNED NOT NULL,
  `transaction_type_id` int(10) UNSIGNED NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'India',
  `pincode` varchar(10) DEFAULT NULL,
  `builder_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `display_status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `display_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_properties`
--

INSERT INTO `project_properties` (`project_property_id`, `property_name`, `property_code`, `property_type_id`, `transaction_type_id`, `location`, `city`, `state`, `country`, `pincode`, `builder_name`, `description`, `display_status`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'Green Valley Residency', 'P001', 1, 1, 'Sector 62', 'Noida', 'Uttar Pradesh', 'India', NULL, 'ABC Builders', NULL, 1, 1, '2026-07-15 03:48:42', '2026-07-15 03:48:42'),
(2, 'Palm Meadows', 'P002', 2, 1, 'Whitefield', 'Bengaluru', 'Karnataka', 'India', NULL, 'Prestige Group', NULL, 1, 2, '2026-07-15 03:48:42', '2026-07-15 03:48:42'),
(3, 'Skyline Heights', 'P003', 1, 1, 'MG Road', 'Pune', 'Maharashtra', 'India', NULL, 'Skyline Developers', NULL, 1, 3, '2026-07-15 03:48:42', '2026-07-15 03:48:42'),
(4, 'Sunrise Apartments', 'P004', 1, 3, 'Vaishali', 'Ghaziabad', 'Uttar Pradesh', 'India', NULL, 'Sunrise Infra', NULL, 1, 4, '2026-07-15 03:48:42', '2026-07-15 03:48:42'),
(5, 'Business Hub Tower', 'P005', 6, 1, 'Cyber City', 'Gurugram', 'Haryana', 'India', NULL, 'DLF', NULL, 1, 5, '2026-07-15 03:48:42', '2026-07-15 03:48:42'),
(6, 'Royal Greens', 'P006', 3, 1, 'NH-24', 'Lucknow', 'Uttar Pradesh', 'India', NULL, 'Royal Developers', NULL, 1, 6, '2026-07-15 03:48:42', '2026-07-15 03:48:42'),
(7, 'Elite Enclave', 'P007', 5, 2, 'Raj Nagar Extension', 'Ghaziabad', 'Uttar Pradesh', 'India', NULL, 'Elite Homes', NULL, 1, 7, '2026-07-15 03:48:42', '2026-07-15 03:48:42'),
(8, 'Corporate Plaza', 'P008', 6, 4, 'Sector 18', 'Noida', 'Uttar Pradesh', 'India', NULL, 'Corporate Spaces', NULL, 1, 8, '2026-07-15 03:48:42', '2026-07-15 03:48:42'),
(9, 'Emerald Villas', 'P009', 2, 1, 'Sarjapur Road', 'Bengaluru', 'Karnataka', 'India', NULL, 'Emerald Builders', NULL, 1, 9, '2026-07-15 03:48:42', '2026-07-15 03:48:42'),
(10, 'City Square Mall', 'P010', 7, 3, 'Civil Lines', 'Jaipur', 'Rajasthan', 'India', NULL, 'City Developers', NULL, 1, 10, '2026-07-15 03:48:42', '2026-07-15 03:48:42');

-- --------------------------------------------------------

--
-- Table structure for table `project_specialities`
--

CREATE TABLE `project_specialities` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `icon_class` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_specialities`
--

INSERT INTO `project_specialities` (`id`, `project_id`, `icon_class`, `title`, `description`, `sort_order`, `status`) VALUES
(1, 1, 'fas fa-map-marker-alt', 'Strategic Location', 'Located in Sector 99A, Gurgaon, with easy access to Dwarka Expressway.', 1, 1),
(2, 1, 'fas fa-ruler-combined', 'Thoughtfully Sized Plots', 'Choose from 100 – 179 Sq. Yards.', 2, 1),
(3, 1, 'fas fa-users', 'A Community, Not Just an Address', 'Designed with shared spaces for an active, social lifestyle.', 3, 1),
(4, 1, 'fas fa-road', '75-Metre Road Advantage', 'Prominent road frontage for easy accessibility.', 4, 1),
(5, 1, 'fas fa-tree', 'Green & Open Spaces', 'Parks and landscaped areas for a healthier, happier life.', 5, 1),
(6, 1, 'fas fa-spa', 'Lifestyle-Focused Amenities', 'Spaces for fitness, wellness, children and community living.', 6, 1),
(7, 2, 'fas fa-map-marker-alt', 'Strategic Location', 'Located in Sector 99A, Gurgaon, with easy access to Dwarka Expressway.', 1, 1),
(8, 2, 'fas fa-ruler-combined', 'Thoughtfully Sized Plots', 'Choose from 100 – 179 Sq. Yards.', 2, 1),
(9, 2, 'fas fa-users', 'A Community, Not Just an Address', 'Designed with shared spaces for an active, social lifestyle.', 3, 1),
(10, 2, 'fas fa-road', '75-Metre Road Advantage', 'Prominent road frontage for easy accessibility.', 4, 1),
(11, 2, 'fas fa-tree', 'Green & Open Spaces', 'Parks and landscaped areas for a healthier, happier life.', 5, 1),
(12, 2, 'fas fa-spa', 'Lifestyle-Focused Amenities', 'Spaces for fitness, wellness, children and community living.', 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `property_types`
--

CREATE TABLE `property_types` (
  `property_type_id` int(10) UNSIGNED NOT NULL,
  `property_type_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `display_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_types`
--

INSERT INTO `property_types` (`property_type_id`, `property_type_name`, `description`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Apartment', NULL, 1, 1, '2026-07-15 03:40:03', '2026-07-15 03:40:03'),
(2, 'Villa', NULL, 2, 1, '2026-07-15 03:40:03', '2026-07-15 03:40:03'),
(3, 'Plot', NULL, 3, 1, '2026-07-15 03:40:03', '2026-07-15 03:40:03'),
(4, 'Commercial', NULL, 4, 1, '2026-07-15 03:40:03', '2026-07-15 03:40:03'),
(5, 'Independent House', NULL, 5, 1, '2026-07-15 03:40:03', '2026-07-15 03:40:03'),
(6, 'Office', NULL, 6, 1, '2026-07-15 03:40:03', '2026-07-15 03:40:03'),
(7, 'Shop', NULL, 7, 1, '2026-07-15 03:40:03', '2026-07-15 03:40:03'),
(8, 'Goyal Associates', NULL, 0, 1, '2026-11-18 11:06:20', '2026-11-18 11:06:20'),
(9, 'Jain Associates', NULL, 0, 1, '2026-11-18 11:06:33', '2026-11-18 11:06:33'),
(10, 'Royal Realtors', NULL, 0, 1, '2026-11-18 11:06:45', '2026-11-18 11:06:45');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(122) UNSIGNED NOT NULL,
  `keys` varchar(255) DEFAULT NULL,
  `value` longtext DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `is_display` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `keys`, `value`, `user_id`, `is_display`) VALUES
(1, 'website', 'localhost', 2, 0),
(2, 'company_name', 'BST Developers', 2, 1),
(7, 'logo', 'logo.png', 2, 0),
(8, 'favicon', 'favicon.ico', 2, 0),
(15, 'email', 'info@bstdevelopers.com', 2, 1),
(25, 'address', '308, 3rd floor, BST Developers India Pvt Ltd, ILD Trade Center, Malibu Towne, Sector 47, Gurugram, Haryana 122018, India', 2, 1),
(26, 'contact_no', '8929303303', 2, 1),
(27, 'toll_free_no', '', 2, 1),
(28, 'facebook', 'https://www.facebook.com/bstdevelopers/?locale=hi_IN', 2, 1),
(29, 'twitter', '', 2, 1),
(30, 'linkedin', 'https://www.linkedin.com/company/bst-developers/?_l=en_US', 2, 1),
(31, 'instagram', 'https://www.instagram.com/bstdevelopers/', 2, 1),
(33, 'youtube', 'https://www.youtube.com/@bstdevelopers', 2, 1),
(34, 'Corporate_website', 'https://bstdevelopers.com/', 2, 1),
(538, 'whatsapp', '918368130733', 2, 1),
(539, 'brochures', 'uploads/green_bhoomi.pdf', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `site_visit_enquiries`
--

CREATE TABLE `site_visit_enquiries` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `project` varchar(150) NOT NULL,
  `visitors` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `visit_date` date NOT NULL,
  `visit_time` varchar(50) NOT NULL,
  `visit_message` varchar(500) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `page_name` varchar(255) NOT NULL,
  `tag_name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `image_xxxl` varchar(255) NOT NULL,
  `image_xxl` varchar(255) NOT NULL,
  `image_md` varchar(255) NOT NULL,
  `image_xs` varchar(255) NOT NULL,
  `bg_img` varchar(255) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_date` datetime DEFAULT current_timestamp(),
  `updated_date` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `page_name`, `tag_name`, `title`, `sub_title`, `description`, `image_xxxl`, `image_xxl`, `image_md`, `image_xs`, `bg_img`, `status`, `display_order`, `created_date`, `updated_date`) VALUES
(1, 'HOME', 'HOME_AMENTIES', 'Amenties', 'Collection of premium living spaces', '', 'uploads/home/amenties/residence-tree@xxxl.webp', 'uploads/home/amenties/residence-tree@xxl.webp', 'uploads/home/amenties/residence-tree@md.webp', 'uploads/home/amenties/residence-bg-xs@xs.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-10-18 19:37:33'),
(2, 'HOME', 'HOME_GREEN_BHOOMI', 'Green Bhoomi\r\n', 'Crafted forTimeless Living', 'Your future begins with the right piece of land. Our thoughtfully planned plots combine prime locations, modern infrastructure, and natural surroundings to create the perfect foundation for your dream home or investment.\r\n</br></br>\r\nWide roads, green landscapes, and well-designed communities ensure lasting value for generations to come.', 'uploads/home/green_boomi/interiors-bg@xxxl.webp', 'uploads/home/green_boomi/interiors-bg@xxl.webp', 'uploads/home/green_boomi/interiors-bg@md.webp', 'uploads/home/green_boomi/interiors-bg@md.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-10-18 19:37:36'),
(3, 'HOME', 'HOME_STATISTICS', 'Statistics', 'Essence of Contemplation', 'BST Developers is situated in the prestigious Western District of the capital, surrounded by parks and close to the embankment. It is adjacent to the highway, one of the most ecological areas of the city.', '', '', '', 'uploads/home/statistics/spiral-mobile@xs.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-12-27 12:00:04'),
(4, 'HOME', 'HOME_OUR_PROJECTS', 'Our Projects', 'Creating Destinations That Inspire Living,</br> Business & Growth', 'BST Developers is building a diverse portfolio of developments designed to meet the evolving aspirations of modern India. From premium residential communities to commercial destinations and future hospitality ventures, every project reflects our commitment to quality, innovation, and sustainable growth.', 'uploads/home/nature/nature-caption@xxxl.webp', 'uploads/home/nature/nature-caption@xxl.webp', 'uploads/home/nature/nature-caption@md.webp', 'uploads/home/nature/nature-caption@xs.webp', 'uploads/home/our_projects/nature-bg-xs.webp', 1, 1, '2026-08-16 13:04:20', '2026-12-27 12:06:10'),
(5, 'ABOUT', 'HERO', 'About Us', 'Designed for Life Built for Legacy', '', 'uploads/about/hero/background@xxxl.webp', 'uploads/about/hero/background@xxl.webp', 'uploads/about/hero/background@md.webp', 'uploads/about/hero/background@xs.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-12-03 10:51:15'),
(6, 'ABOUT', 'ABOUT_INTRO', 'A Dream That Became a Vision', '', 'BST Developers India Pvt. Ltd. was born from a vision—to redefine the future of Indian real estate by creating developments that combine world-class planning, sustainable infrastructure, and lasting value.\r\n                        <br />\r\n                        <br /> Founded by Mr. Yoginder Tanwar, BST was established with a singular purpose: to make premium lifestyles accessible to India\'s growing middle class without compromising on quality, trust, or affordability.\r\n                        <br />\r\n                        <br /> We believe real estate is more than buying property—it\'s about building communities, creating opportunities, and enabling families to grow. Every BST development is thoughtfully planned with modern\r\n                        amenities, strong connectivity, green spaces, and future-ready infrastructure that delivers both lifestyle and investment potential.\r\n                        <br />\r\n                        <br /> Driven by innovation, transparency, and customer-first values, BST continues to build projects that inspire confidence and contribute towards India\'s evolving urban landscape.', 'uploads/about/intro/image-1@xxxl.webp', 'uploads/about/intro/image-1@xxl.webp', 'uploads/about/intro/image-1@md.webp', 'uploads/about/intro/image-1@xs.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-10-18 20:25:51'),
(7, 'CHANNEL_PARTNERS', 'HERO', 'JOIN BST <b><i>“INNER CIRCLE”</i></b>', 'Channel Partners\r\n\r\n', '', 'uploads/joinbst/hero@xxxl.webp', 'uploads/joinbst/hero@xxl.webp', 'uploads/joinbst/hero@md.webp', 'uploads/joinbst/hero@xs.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-11-29 19:43:34'),
(8, 'AMENTIES', 'HERO', 'Amenties', 'Designed for Life Beyond Four Walls', 'A thoughtfully planned community where every amenity creates more opportunities to <b> move, connect, relax and grow.</b></br></br>                               From peaceful green spaces to active recreational zones, BST brings everyday experiences closer to home—creating a neighbourhood designed for people of every age.', 'uploads/amenties_page/background-md@xxl.webp', 'uploads/amenties_page/background-md@xxl.webp', 'uploads/amenties_page/background-md@md.webp', 'uploads/amenties_page/background-xs@xs.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-12-04 22:19:33'),
(9, 'INVESTOR_GUIDE', 'HERO', 'INVESTOR GUIDE', 'A Smarter</br>Tomorrow</br><span data-reveal=\"text\" style=\"color: #d7ab3e !important;\">Begins Here.</span>', 'Explore opportunities, growth potential and <br> a future-ready destination with BST.', 'uploads/investor_page/investorguide.webp', 'uploads/investor_page/investorguide.webp', 'uploads/investor_page/investorguide.webp', 'uploads/investor_page/investorguide.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-11-29 19:43:22'),
(10, 'GALLERY', 'HERO', 'Gallery', 'Visual Stories & Captured Moments', '', 'uploads/gallery_page/g-bg.jpg', 'uploads/gallery_page/g-bg.jpg', 'uploads/gallery_page/g-bg.jpg', 'uploads/gallery_page/g-bg.jpg', '', 1, 1, '2026-08-16 13:04:20', '2026-12-04 22:18:41'),
(11, 'NEWS', 'HERO', 'News Coverage', 'Our Story Across Leading Media\r\n', '', 'uploads/news/hero@xxxl.webp', 'uploads/news/hero@xxl.webp', 'uploads/news/hero@md.webp', 'uploads/news/hero@md.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-11-29 19:43:11'),
(12, 'APPLICATION_FORM', 'HERO', 'Reserve Your Space Online', 'Reserve Your Space Online', '', 'uploads/about/intro/background@xxxl.webp', 'uploads/about/intro/background@xxl.webp', 'uploads/about/intro/background@md.webp', 'uploads/about/intro/background@md.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-11-29 19:43:11'),
(13, 'LOCATION', 'HERO', 'Location', 'Natural Oasis in the Heart of the City', 'All the&nbsp;colors of&nbsp;the&nbsp;clear Western District sky are reflected                                 in&nbsp;the&nbsp;glowing windows of&nbsp;BST Developers.', 'uploads/location_page/hero@xxxl.webp', 'uploads/location_page/hero@xxl.webp', 'uploads/location_page/hero@md.webp', 'uploads/location_page/hero@xs.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-11-30 12:31:28'),
(14, 'CAREERS', 'HERO', 'Careers', 'Build Your Career. Shape the Future.', '', 'uploads/career/hero@xxxl.webp', 'uploads/career/hero@xxl.webp', 'uploads/career/hero@md.webp', 'uploads/career/hero@xs.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-11-30 12:04:18'),
(16, 'PROJECTS', 'HERO', 'Projects', 'Discover Spaces. Explore Possibilities. Find Your Dream Destination.', '', 'uploads/news/hero@xxxl.webp', 'uploads/news/hero@xxl.webp', 'uploads/news/hero@md.webp', 'uploads/news/hero@md.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-12-07 21:56:38'),
(17, 'BLOG', 'HERO', 'Blog', 'Insights That Inspire. Knowledge That Builds.', '', 'uploads/news/hero@xxxl.webp', 'uploads/news/hero@xxl.webp', 'uploads/news/hero@md.webp', 'uploads/news/hero@md.webp', '', 1, 1, '2026-08-16 13:04:20', '2026-11-29 19:43:11');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_name` varchar(150) NOT NULL,
  `testimonial` text NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `property_type_id` int(10) UNSIGNED NOT NULL,
  `transaction_type_id` int(10) UNSIGNED NOT NULL,
  `project_property_id` int(10) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `display_status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `display_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `client_name`, `testimonial`, `rating`, `property_type_id`, `transaction_type_id`, `project_property_id`, `image`, `display_status`, `display_order`, `created_at`, `updated_at`) VALUES
(1, 'Satish Kumar Goyal', 'Initially, we were a little unsure about working with a new company like BST Developers. But after understanding their projects, our confidence grew. Their CR team was very cooperative and provided all the necessary documentation and support. Overall, it has been a smooth and positive experience working with BST Developers.', 5, 8, 1, 1, 'uploads/testimonials/satish.png', 1, 1, '2026-07-15 03:50:26', '2026-12-05 07:41:12'),
(2, 'Dinesh Jain', ' BST Developers has been an ocean of calm in the fast-paced real estate industry.\n        Their commitment to honesty, respect and trust makes them a truly reliable partner.\n        We look forward to many more years of collaboration.</br>\n A special thanks to <strong>Mr. Sunil Ji, Ms. Jabjit Kaur and Ms. Nisha</strong>\n        for their constant support.', 5, 9, 2, 2, 'uploads/testimonials/dinesh.png', 1, 2, '2026-07-15 03:50:26', '2026-11-18 11:14:30'),
(3, 'Jitesh Singh', 'Around two years ago, BST Developers launched their first project in Sector 99A, and the way they have delivered it sets a benchmark across Dwarka Expressway.</br>\n\nWith excellent location, planned development and remarkable growth in property values, BST has truly earned the trust of its investors and customers.</br>\n\nCongratulations to the entire BST management and team for their commitment, hard work and honesty.\n', 4, 10, 1, 3, 'uploads/testimonials/jitesh.png', 1, 0, '2026-07-15 03:50:26', '2026-11-18 11:14:45'),
(4, 'Neha Gupta', 'The rental process was seamless. The team understood our requirements and found us a perfect home.', 5, 1, 3, 4, '', 0, 0, '2026-07-15 03:50:26', '2026-11-18 11:04:21'),
(5, 'Vikas Mehta', 'Professional guidance throughout the purchase of our commercial office. Highly recommended.', 5, 6, 1, 5, '', 0, 0, '2026-07-15 03:50:26', '2026-11-18 11:04:21'),
(6, 'Sneha Kapoor', 'We recently purchased a residential plot through them. The transaction was transparent and completed on time.', 4, 3, 1, 6, '', 0, 0, '2026-07-15 03:50:26', '2026-11-18 11:04:21'),
(7, 'Ankit Jain', 'Their market knowledge helped us get the best value for our independent house. Great experience.', 5, 5, 2, 7, '', 0, 0, '2026-07-15 03:50:26', '2026-11-18 11:04:21'),
(8, 'Pooja Mishra', 'Very responsive team. They assisted us in leasing our office space with complete professionalism.', 4, 6, 4, 8, '', 0, 0, '2026-07-15 03:50:26', '2026-11-18 11:04:21'),
(9, 'Sandeep Yadav', 'Excellent customer support from property visits to registration. Everything was handled efficiently.', 5, 2, 1, 9, '', 0, 0, '2026-07-15 03:50:26', '2026-11-18 11:04:21'),
(10, 'Ritika Malhotra', 'Found the perfect shop for our business. The entire process was quick and well managed.', 5, 7, 3, 10, '', 0, 0, '2026-07-15 03:50:26', '2026-11-18 11:04:21'),
(11, 'Manoj Agarwal', 'Honest advice, transparent pricing, and timely updates throughout the selling process.', 4, 4, 2, 5, '', 0, 0, '2026-07-15 03:50:26', '2026-11-18 11:04:21'),
(12, 'Kavita Joshi', 'A trustworthy real estate partner. We are extremely happy with our new apartment and the overall experience.', 5, 1, 1, 1, '', 0, 0, '2026-07-15 03:50:26', '2026-11-18 11:04:21'),
(14, 'Subhash Chander', 'BST has built this project beautifully for us.\r\nFrom proper sewer systems to excellent\r\nlighting and perfectly developed roads —\r\neverything is well-planned and thoughtfully\r\nThere is no compromise on quality.\r\nThank you, BST, for delivering such a well-\r\ndeveloped and reliable project.', 5, 3, 1, 1, '', 0, 0, '2026-07-27 07:20:32', '2026-11-18 11:04:21'),
(15, 'Anil Agarwal', 'I have yet to find a more helpful and polite staff than BST. My bookings in BST has been so well executed and communicated, that I will recommend BST to all my contacts.', 4, 3, 1, 1, '', 0, 0, '2026-07-27 07:25:34', '2026-12-06 05:22:53');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_types`
--

CREATE TABLE `transaction_types` (
  `transaction_type_id` int(10) UNSIGNED NOT NULL,
  `transaction_type_name` varchar(50) NOT NULL,
  `display_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_types`
--

INSERT INTO `transaction_types` (`transaction_type_id`, `transaction_type_name`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Buy', 1, 1, '2026-07-15 03:45:05', '2026-07-15 03:45:05'),
(2, 'Sell', 2, 1, '2026-07-15 03:45:05', '2026-07-15 03:45:05'),
(3, 'Rent', 3, 1, '2026-07-15 03:45:05', '2026-07-15 03:45:05'),
(4, 'Lease', 4, 1, '2026-07-15 03:45:05', '2026-07-15 03:45:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_type` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `country_id` int(11) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `smsc_type` int(11) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_date` datetime NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `is_deleted` int(11) NOT NULL DEFAULT 0,
  `parent_id` int(11) NOT NULL,
  `billing_type` int(11) NOT NULL,
  `billing_cycle` int(11) NOT NULL,
  `billing_currency` int(11) NOT NULL,
  `user_chain` text NOT NULL,
  `account_validity` date NOT NULL,
  `wl_id` int(11) NOT NULL,
  `balance` float NOT NULL,
  `gst` varchar(255) NOT NULL,
  `gst_file` varchar(255) NOT NULL,
  `pan` varchar(255) NOT NULL,
  `pan_file` varchar(255) NOT NULL,
  `director_name` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `company_email` varchar(255) NOT NULL,
  `company_contact` varchar(255) NOT NULL,
  `company_website` varchar(255) NOT NULL,
  `company_country` varchar(255) NOT NULL,
  `company_city` varchar(255) NOT NULL,
  `company_state` varchar(255) NOT NULL,
  `company_zip` varchar(255) NOT NULL,
  `company_address` text NOT NULL,
  `panel_url` varchar(255) NOT NULL,
  `smtp_host` varchar(255) NOT NULL,
  `smtp_port` varchar(255) NOT NULL,
  `smtp_username` varchar(255) NOT NULL,
  `smtp_password` varchar(255) NOT NULL,
  `smtp_encryption` varchar(255) NOT NULL,
  `smtp_email` varchar(255) NOT NULL,
  `smtp_name` varchar(255) NOT NULL,
  `dir_pan_file` varchar(255) NOT NULL,
  `dir_aadhar_file` varchar(255) NOT NULL,
  `agreement` varchar(255) NOT NULL,
  `light_logo` varchar(255) NOT NULL,
  `dark_logo` varchar(255) NOT NULL,
  `favicon` varchar(255) NOT NULL,
  `is_kyc_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_type`, `name`, `username`, `password`, `country_id`, `mobile`, `email`, `designation`, `smsc_type`, `created_date`, `updated_date`, `status`, `is_deleted`, `parent_id`, `billing_type`, `billing_cycle`, `billing_currency`, `user_chain`, `account_validity`, `wl_id`, `balance`, `gst`, `gst_file`, `pan`, `pan_file`, `director_name`, `company_name`, `company_email`, `company_contact`, `company_website`, `company_country`, `company_city`, `company_state`, `company_zip`, `company_address`, `panel_url`, `smtp_host`, `smtp_port`, `smtp_username`, `smtp_password`, `smtp_encryption`, `smtp_email`, `smtp_name`, `dir_pan_file`, `dir_aadhar_file`, `agreement`, `light_logo`, `dark_logo`, `favicon`, `is_kyc_status`) VALUES
(1, 1, 'Admin', 'admin', '21232f297a57a5a743894a0e4a801fc3', 0, '9457120207', 'php@gmail.com', '', 1, '2025-07-31 10:25:56', '2025-07-31 06:55:12', 1, 0, 1, 1, 1, 1, 'admin#', '2030-07-01', 2, 286.99, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 0),
(2, 2, 'Omni Enterprise', 'adminEnter', '', 101, '9457120206', 'phpenter@gmail.com', '', 1, '2025-07-31 10:25:56', '2025-07-31 06:55:12', 1, 0, 1, 1, 1, 1, 'admin#', '2030-07-01', 2, 400, 'gst', '', 'test', '', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', '', '', '', '', '', 0),
(3, 3, 'Prateek Verma', 'root', '21232f297a57a5a743894a0e4a801fc3', 101, '9990045313', 'prateekvermatech@gmail.com', 'root', 0, '2025-08-06 12:08:20', '0000-00-00 00:00:00', 1, 0, 1, 0, 0, 0, 'admin#root#', '2025-08-08', 2, 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 0),
(6, 2, 'Ashok', 'asok', '098f6bcd4621d373cade4e832627b4f6', 1, '9990045313', 'asok@gmail.com', '', 0, '2025-11-23 09:44:48', '0000-00-00 00:00:00', 1, 0, 1, 0, 0, 0, 'admin#asok#', '2026-11-23', 2, 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 0),
(7, 2, 'Arvind test ', 'test', '098f6bcd4621d373cade4e832627b4f6', 1, '9990045313', 'test', '', 0, '2025-11-23 09:46:08', '0000-00-00 00:00:00', 1, 0, 1, 0, 0, 0, 'admin#test#', '2026-11-23', 2, 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `usertypes`
--

CREATE TABLE `usertypes` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` int(11) NOT NULL,
  `isAdmin` int(11) NOT NULL,
  `isAccess` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usertypes`
--

INSERT INTO `usertypes` (`id`, `name`, `status`, `isAdmin`, `isAccess`) VALUES
(1, 'Admin', 1, 1, ''),
(2, 'Enterprise', 1, 0, '1,4,3'),
(3, 'Reseller', 1, 0, '1'),
(4, 'Seller', 1, 0, '1'),
(8, 'Vendor', 1, 0, '1'),
(9, 'Support Admin', 1, 0, '1');

-- --------------------------------------------------------

--
-- Table structure for table `website_menus`
--

CREATE TABLE `website_menus` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `link` text NOT NULL,
  `image_xxxl` text NOT NULL,
  `image_xxl` text NOT NULL,
  `image_md` text NOT NULL,
  `image_xs` text NOT NULL,
  `sort_order` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `website_menus`
--

INSERT INTO `website_menus` (`id`, `name`, `link`, `image_xxxl`, `image_xxl`, `image_md`, `image_xs`, `sort_order`, `status`, `created_date`) VALUES
(1, 'About Us', 'about', 'uploads/menu/menu1@xxxl.webp', 'uploads/menu/menu1@xxl.webp', 'uploads/menu/menu1@md.webp', 'uploads/menu/menu1@md.webp', 1, 1, '2026-10-18 07:36:03'),
(2, 'Amenities', 'amenities', 'uploads/menu/menu3@xxxl.webp', 'uploads/menu/menu3@xxl.webp', 'uploads/menu/menu3@md.webp', 'uploads/menu/menu3@md.webp', 3, 1, '2026-10-18 07:46:28'),
(3, 'Investor Guide', 'investor', 'uploads/menu/menu2@xxxl.webp', 'uploads/menu/menu4@xxl.webp', 'uploads/menu/menu4@md.webp', 'uploads/menu/menu4@md.webp', 2, 1, '2026-10-18 07:46:28'),
(4, 'Gallery', 'gallery', 'uploads/menu/menu4@xxxl.webp', 'uploads/menu/menu2@xxl.webp', 'uploads/menu/menu2@md.webp', 'uploads/menu/menu2@md.webp', 4, 1, '2026-10-18 07:46:28'),
(5, 'Media Center', 'news', 'uploads/menu/menu5@xxxl.webp', 'uploads/menu/menu5@xxl.webp', 'uploads/menu/menu5@md.webp', 'uploads/menu/menu5@md.webp', 5, 1, '2026-10-18 07:46:28'),
(6, 'Join BST “INNER CIRCLE”', 'channelpartner', 'uploads/menu/menu6@xxxl.webp', 'uploads/menu/menu6@xxl.webp', 'uploads/menu/menu6@md.webp', 'uploads/menu/menu6@md.webp', 6, 1, '2026-10-18 07:46:28'),
(7, 'Reserve Your Space Online', 'applicationform', 'uploads/menu/menu7@xxxl.webp', 'uploads/menu/menu7@xxl.webp', 'uploads/menu/menu7@md.webp', 'uploads/menu/menu7@md.webp', 7, 1, '2026-10-18 07:46:28'),
(8, 'Location', 'location', 'uploads/menu/menu8@xxxl.webp', 'uploads/menu/menu8@xxl.webp', 'uploads/menu/menu8@md.webp', 'uploads/menu/menu8@md.webp', 8, 1, '2026-10-18 07:46:28'),
(9, 'Careers', 'career', 'uploads/menu/menu9@xxxl.webp', 'uploads/menu/menu9@xxl.webp', 'uploads/menu/menu9@md.webp', 'uploads/menu/menu9@md.webp', 9, 1, '2026-10-18 07:46:28');

-- --------------------------------------------------------

--
-- Table structure for table `why_invest`
--

CREATE TABLE `why_invest` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `subtitle` text NOT NULL,
  `description` text NOT NULL,
  `button_title` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `image_1` varchar(255) NOT NULL,
  `image_2` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `why_invest`
--

INSERT INTO `why_invest` (`id`, `title`, `subtitle`, `description`, `button_title`, `link`, `image_1`, `image_2`, `sort_order`, `status`, `created_date`) VALUES
(1, 'Why Invest in Bhiwadi?', 'The Emerging Investment Destination of NCR, Where Industrial Growth Meets Affordable Real Estate Opportunities.', 'Strategically located at the Rajasthan-Haryana border, Bhiwadi is emerging as one of the promising industrial and real estate destinations within the wider Delhi NCR region. With its proximity to Gurugram, Delhi and major industrial corridors, the city offers a strategic advantage for businesses, homebuyers and property investors.', 'Explore Bhiwadi', 'why_bhiwadi', 'uploads/investor_guide/bhiwadi/xxxl.webp', 'uploads/investor_guide/bhiwadi/xxxl_1.webp', 1, 1, '2026-12-07 11:26:30'),
(2, 'Why Invest in Jhajjar?', 'The Next Growth Frontier of NCR, Powered by Industrial Expansion and Planned Infrastructure.', 'Strategically positioned within the Delhi NCR region, Jhajjar is emerging as an important destination for industrial, residential and commercial development. Its proximity to Gurugram, Bahadurgarh, Rohtak and Delhi, combined with connectivity through the Kundli-Manesar-Palwal Expressway, is strengthening its position on the NCR growth map.', 'Explore Jhajjar', 'why_gurgaon', 'uploads/investor_guide/gurgoan/xxxl.webp', 'uploads/investor_guide/gurgoan/xxxl_1.webp', 2, 1, '2026-12-07 11:26:30'),
(3, 'Why Invest in Gurgaon?', 'Where Corporate Growth, World-Class Infrastructure and Real Estate Opportunities Come Together.', 'Gurugram has evolved into one of India\'s most prominent business and real estate destinations. With a strong presence of multinational corporations, IT companies, financial institutions and global businesses, the city continues to attract professionals, entrepreneurs and investors from across the country.', 'Explore Gurgaon', 'why_jhajjar', 'uploads/investor_guide/jhajjar/xxxl.webp', 'uploads/investor_guide/jhajjar/xxxl_1.webp', 3, 1, '2026-12-07 11:26:30');

-- --------------------------------------------------------

--
-- Table structure for table `why_invest_advantages`
--

CREATE TABLE `why_invest_advantages` (
  `id` int(11) UNSIGNED NOT NULL,
  `page_id` int(11) UNSIGNED NOT NULL,
  `icon_svg` text DEFAULT NULL,
  `heading` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `why_invest_advantages`
--

INSERT INTO `why_invest_advantages` (`id`, `page_id`, `icon_svg`, `heading`, `description`, `sort_order`, `status`, `created_date`) VALUES
(1, 1, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><rect x=\"2\" y=\"7\" width=\"20\" height=\"14\" rx=\"2\" ry=\"2\"/><path d=\"M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16\"/></svg>', 'Corporate & Employment Hub', 'Home to leading multinational companies, IT parks, financial institutions and global business centres, Gurugram has a strong employment-driven real estate ecosystem.', 1, 1, '2026-12-07 12:34:16'),
(2, 1, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M12 21s-6-5.33-6-10a6 6 0 0 1 12 0c0 4.67-6 10-6 10z\"/><circle cx=\"12\" cy=\"11\" r=\"2\"/></svg>', 'Strategic NCR Connectivity', 'Excellent connectivity through NH-48, Dwarka Expressway, Delhi Metro, Rapid Metro and proximity to IGI Airport strengthens its regional accessibility.', 2, 1, '2026-12-07 12:34:16'),
(3, 1, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><rect x=\"4\" y=\"3\" width=\"16\" height=\"16\" rx=\"2\"/><path d=\"M6 19v2M18 19v2M8 11h8M9 15h.01M15 15h.01\"/></svg>', 'Expanding Metro Infrastructure', 'The 28.5-km Millennium City Centre–Cyber City metro corridor is under development, while a proposed 35.25-km Sector 56–Panchgaon corridor aims to connect emerging residential, commercial and industrial hubs.', 3, 1, '2026-12-07 12:34:16'),
(4, 1, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M3 21h18\"/><path d=\"M5 21V7l8-4v18\"/><path d=\"M19 21V11l-6-3\"/><path d=\"M9 9h.01M9 12h.01M9 15h.01\"/></svg>', 'Emerging Business & Commercial Districts', 'Developments such as Global City are expected to introduce new commercial, institutional and mixed-use opportunities to the region.', 4, 1, '2026-12-07 12:34:16'),
(5, 1, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z\"/><polyline points=\"9 22 9 12 15 12 15 22\"/></svg>', 'Growing Residential Demand', 'A strong base of corporate professionals, business owners and working families supports demand across residential segments, from premium housing to planned communities.', 5, 1, '2026-12-07 12:34:16'),
(6, 2, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M12 21s-6-5.33-6-10a6 6 0 0 1 12 0c0 4.67-6 10-6 10z\"/><circle cx=\"12\" cy=\"11\" r=\"2\"/></svg>', 'Strategic NCR Location', 'Just ~40 km from Gurugram and well connected via NH-48 and the NCR road network.', 1, 1, '2026-12-07 13:20:57'),
(7, 2, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M2 20h20\"/><path d=\"M6 20V10l4 3V10l4 3V6l6 4v10\"/><circle cx=\"17\" cy=\"4\" r=\"1\"/><circle cx=\"19\" cy=\"2\" r=\"1\"/></svg>', 'Strong Industrial Ecosystem', 'Home to around 14 industrial clusters and ~5,000 industrial units across sectors.', 2, 1, '2026-12-07 13:20:57'),
(8, 2, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><rect x=\"6\" y=\"6\" width=\"12\" height=\"12\" rx=\"2\"/><path d=\"M9 18v3M15 18v3M9 3v3M15 3v3M3 9h3M3 15h3M18 9h3M18 15h3\"/></svg>', 'Emerging Semiconductor &amp; Electronics Hub', 'New-age industries, including semiconductors and electronics manufacturing, are expanding in the region.', 3, 1, '2026-12-07 13:20:57'),
(9, 2, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M4 22L8 2h8l4 20\"/><line x1=\"12\" y1=\"4\" x2=\"12\" y2=\"7\"/><line x1=\"12\" y1=\"11\" x2=\"12\" y2=\"14\"/><line x1=\"12\" y1=\"18\" x2=\"12\" y2=\"21\"/></svg>', 'DMIC Advantage', 'Part of the Khushkhera-Bhiwadi-Neemrana Investment Region (KBNIR), a 165 sq. km special investment region under development.', 4, 1, '2026-12-07 13:20:57'),
(10, 2, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><rect x=\"1\" y=\"3\" width=\"15\" height=\"13\"/><polygon points=\"16 8 20 8 23 11 23 16 16 16 16 8\"/><circle cx=\"5.5\" cy=\"18.5\" r=\"2.5\"/><circle cx=\"18.5\" cy=\"18.5\" r=\"2.5\"/></svg>', 'Growing Logistics &amp; Commercial Opportunities', 'Proximity to major highways and industrial centres supports warehousing, logistics and business growth.', 5, 1, '2026-12-07 13:20:57'),
(11, 2, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><rect x=\"4\" y=\"2\" width=\"16\" height=\"20\" rx=\"2\" ry=\"2\"/><path d=\"M9 22v-4h6v4\"/><path d=\"M8 6h.01M16 6h.01M8 10h.01M16 10h.01M8 14h.01M16 14h.01\"/></svg>', 'Scope for Planned Residential Development', 'Increasing employment and industrial activity is creating demand for quality housing, retail, healthcare and lifestyle infrastructure.', 6, 1, '2026-12-07 13:20:57'),
(12, 3, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M12 21s-6-5.33-6-10a6 6 0 0 1 12 0c0 4.67-6 10-6 10z\"/><circle cx=\"12\" cy=\"11\" r=\"2\"/></svg>', 'Strategic NCR Location', 'Located within the wider Delhi NCR influence zone, Jhajjar offers connectivity to Gurugram, Delhi, Bahadurgarh and other important economic centres.', 1, 1, '2026-12-07 14:26:46'),
(13, 3, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M2 20h20\"/><path d=\"M6 20V10l4 3V10l4 3V6l6 4v10\"/><circle cx=\"17\" cy=\"4\" r=\"1\"/><circle cx=\"19\" cy=\"2\" r=\"1\"/></svg>', 'Industrial & Employment Growth', 'Reliance MET City has developed into a major industrial ecosystem, attracting domestic and international companies and generating employment opportunities.', 2, 1, '2026-12-07 14:26:46'),
(14, 3, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M22 12h-4l-3 9L9 3l-3 9H2\"/></svg>', 'AIIMS Badsa – A Major Healthcare Anchor', 'The National Cancer Institute at Badsa strengthens the region\'s healthcare ecosystem and creates potential demand for supporting residential, hospitality and commercial services.', 3, 1, '2026-12-07 14:26:46'),
(15, 3, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M4 22L8 2h8l4 20\"/><line x1=\"12\" y1=\"4\" x2=\"12\" y2=\"7\"/><line x1=\"12\" y1=\"11\" x2=\"12\" y2=\"14\"/><line x1=\"12\" y1=\"18\" x2=\"12\" y2=\"21\"/></svg>', 'KMP Expressway Connectivity', 'The Kundli-Manesar-Palwal Expressway provides an important regional transport link, connecting industrial and logistics destinations across Haryana.', 4, 1, '2026-12-07 14:26:46'),
(16, 3, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M3 21h18\"/><path d=\"M5 21V7l8-4v18\"/><path d=\"M19 21V11l-6-3\"/><path d=\"M9 9h.01M9 12h.01M9 15h.01\"/></svg>', 'Emerging Urban Development', 'Haryana\'s proposed Namo City initiative along the KMP corridor includes identified villages in Jhajjar district, reflecting the government\'s broader vision for planned urban and commercial expansion.', 5, 1, '2026-12-07 14:26:46'),
(17, 3, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><rect x=\"4\" y=\"3\" width=\"16\" height=\"16\" rx=\"2\"/><path d=\"M6 19v2M18 19v2M8 11h8M9 15h.01M15 15h.01\"/></svg>', 'Future Rail Connectivity', 'The Haryana Orbital Rail Corridor is planned to connect key regional centres, including Manesar and Jhajjar, with a wider rail network, supporting industrial and passenger movement.', 6, 1, '2026-12-07 14:26:46');

-- --------------------------------------------------------

--
-- Table structure for table `why_invest_highlights`
--

CREATE TABLE `why_invest_highlights` (
  `id` int(11) UNSIGNED NOT NULL,
  `page_id` int(11) UNSIGNED NOT NULL,
  `description` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `why_invest_highlights`
--

INSERT INTO `why_invest_highlights` (`id`, `page_id`, `description`, `sort_order`, `status`, `created_date`) VALUES
(1, 1, 'In October 2026, the Haryana government cleared a ₹1,662 crore civil works package for the second phase of Gurugram Metro, covering the Sector 9–Cyber City stretch.', 1, 1, '2026-12-07 12:34:26'),
(2, 1, 'The proposed Sector 56–Panchgaon Metro corridor, spanning 35.25 km with 28 stations, is planned to connect Global City, New Gurugram, IMT Manesar and Panchgaon. Its revised DPR was under finalisation in September 2026.', 2, 1, '2026-12-07 12:34:26'),
(3, 1, 'Haryana\'s 2026 Budget announced major road infrastructure projects, including a 14-km elevated road corridor connecting Ghata, Vatika Chowk and NH-48.', 3, 1, '2026-12-07 12:34:26'),
(4, 3, 'Reliance MET City, spread across approximately 8,250 acres, has attracted more than 650 companies from 11 countries and supports over 40,000 jobs, according to 2026 reporting.', 1, 1, '2026-12-07 14:27:02'),
(5, 3, 'In February 2026, Reliance MET City announced plans for residential plots and group housing as part of its expanding integrated township development.', 2, 1, '2026-12-07 14:27:02'),
(6, 3, 'In September 2026, Haryana initiated the process for a proposed 9,000-acre Namo City along the KMP corridor, with identified land parcels in Jhajjar, Rohtak and Sonipat districts.', 3, 1, '2026-12-07 14:27:02'),
(7, 3, 'Haryana has also initiated land procurement for planned residential and commercial sectors around AIIMS Badsa, with proposed road and metro connectivity.', 4, 1, '2026-12-07 14:27:02'),
(8, 3, 'The Haryana Orbital Rail Corridor is planned as a 121-km-plus rail link connecting Palwal and Sonipat through Sohna and Manesar, with its wider alignment passing through Jhajjar district.', 5, 1, '2026-12-07 14:27:02');

-- --------------------------------------------------------

--
-- Table structure for table `why_invest_pages`
--

CREATE TABLE `why_invest_pages` (
  `id` int(11) UNSIGNED NOT NULL,
  `page_name` varchar(100) NOT NULL,
  `tag_name` varchar(255) NOT NULL,
  `background_class` varchar(255) DEFAULT NULL,
  `background_image` varchar(500) DEFAULT NULL,
  `hero_heading` varchar(255) NOT NULL,
  `hero_highlight` varchar(255) NOT NULL,
  `hero_description` text NOT NULL,
  `about_tag` varchar(255) DEFAULT NULL,
  `about_heading` varchar(255) DEFAULT NULL,
  `highlights_heading` varchar(255) DEFAULT NULL,
  `closing_statement` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_date` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `why_invest_pages`
--

INSERT INTO `why_invest_pages` (`id`, `page_name`, `tag_name`, `background_class`, `background_image`, `hero_heading`, `hero_highlight`, `hero_description`, `about_tag`, `about_heading`, `highlights_heading`, `closing_statement`, `sort_order`, `status`, `created_date`, `updated_date`) VALUES
(1, 'gurgaon', 'WHY GURGAON', 'gurgoan_bg_img', 'uploads/investor_guide/gurugram.webp', 'Why Invest in', 'Gurgaon?', 'Where Corporate Growth, World-Class Infrastructure and Real Estate Opportunities Come Together.', 'How It Stands Out', 'Key Investment Advantages', 'Latest Infrastructure & Development Highlights', 'Gurugram is more than a real estate destination. It is an evolving economic ecosystem where infrastructure, employment and urban development continue to shape future investment opportunities.', 1, 1, '2026-12-07 12:33:57', '2026-12-07 14:52:50'),
(2, 'bhiwadi', 'WHY BHIWADI', 'bhiwadi_bg_img', 'uploads/investor_guide/bhiwadibg.png', 'Why Invest in', 'Bhiwadi?', 'The Emerging Investment Destination of NCR, Where Industrial Growth Meets Affordable Real Estate Opportunities.', 'How It Stands Out', 'Key Investment Advantages', 'Latest Infrastructure & Development Highlights', 'Bhiwadi is emerging as an important investment destination, supported by industrial growth, improving connectivity and expanding real estate opportunities.', 2, 1, '2026-12-07 12:33:57', '2026-12-07 14:51:08'),
(3, 'jhajjar', 'WHY JHAJJAR', 'jhajjar_bg_img', 'uploads/investor_guide/jhajjar.webp', 'Why Invest in', 'Jhajjar?', 'The Next Growth Frontier of NCR, Offering New Opportunities for Infrastructure and Real Estate Development.', 'How It Stands Out', 'Key Investment Advantages', 'Latest Infrastructure & Development Highlights', 'Jhajjar is an emerging growth destination where infrastructure development and regional connectivity are creating new opportunities for investment.', 3, 1, '2026-12-07 12:33:57', '2026-12-07 14:51:30');

-- --------------------------------------------------------

--
-- Table structure for table `why_invest_statistics`
--

CREATE TABLE `why_invest_statistics` (
  `id` int(11) UNSIGNED NOT NULL,
  `page_id` int(11) UNSIGNED NOT NULL,
  `icon_svg` text DEFAULT NULL,
  `stat_title` varchar(255) NOT NULL,
  `stat_subtitle` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `why_invest_statistics`
--

INSERT INTO `why_invest_statistics` (`id`, `page_id`, `icon_svg`, `stat_title`, `stat_subtitle`, `sort_order`, `status`, `created_date`) VALUES
(1, 1, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M3 21h18\"/><path d=\"M5 21V8l7-5 7 5v13\"/><path d=\"M9 21v-5h6v5\"/><path d=\"M8 10h.01M12 10h.01M16 10h.01\"/></svg>', '25 Lakh+', 'Estimated city population', 1, 1, '2026-12-07 12:34:07'),
(2, 1, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M4 22L8 2h8l4 20\"/><path d=\"M12 3v3\"/><path d=\"M12 10v4\"/><path d=\"M12 17v4\"/><path d=\"M6 12h2M16 12h2\"/></svg>', 'NH-48', 'Highway connectivity', 2, 1, '2026-12-07 12:34:07'),
(3, 1, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><rect x=\"4\" y=\"3\" width=\"16\" height=\"15\" rx=\"3\"/><path d=\"M8 18l-2 3\"/><path d=\"M16 18l2 3\"/><path d=\"M8 21h8\"/><path d=\"M8 8h8\"/><path d=\"M8 13h.01M16 13h.01\"/></svg>', '28.5 KM', 'Planned Gurugram Metro', 3, 1, '2026-12-07 12:34:07'),
(4, 2, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M12 21s-6-5.33-6-10a6 6 0 0 1 12 0c0 4.67-6 10-6 10z\"/><circle cx=\"12\" cy=\"11\" r=\"2\"/><ellipse cx=\"12\" cy=\"21\" rx=\"7\" ry=\"2\"/></svg>', '~40 km', 'from Gurugram', 1, 1, '2026-12-07 13:20:41'),
(5, 2, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M4 22L8 2h8l4 20\"/><line x1=\"12\" y1=\"4\" x2=\"12\" y2=\"7\"/><line x1=\"12\" y1=\"11\" x2=\"12\" y2=\"14\"/><line x1=\"12\" y1=\"18\" x2=\"12\" y2=\"21\"/></svg>', 'NH-48', 'Excellent connectivity', 2, 1, '2026-12-07 13:20:41'),
(6, 2, '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M2 20h20\"/><path d=\"M6 20V10l4 3V10l4 3V6l6 4v10\"/><circle cx=\"17\" cy=\"4\" r=\"1\"/><circle cx=\"19\" cy=\"2\" r=\"1\"/></svg>', '5,000+', 'industrial units', 3, 1, '2026-12-07 13:20:41'),
(7, 3, '<svg class=\"stat-icon\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M12 21s-6-5.33-6-10a6 6 0 0 1 12 0c0 4.67-6 10-6 10z\"/><circle cx=\"12\" cy=\"11\" r=\"2\"/><ellipse cx=\"12\" cy=\"21\" rx=\"7\" ry=\"2\"/></svg>', '~29 km', 'from Delhi', 1, 1, '2026-12-07 14:26:15'),
(8, 3, '<svg class=\"stat-icon\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><circle cx=\"12\" cy=\"8\" r=\"3\"/><path d=\"M5 21v-2a7 7 0 0 1 14 0v2\"/><path d=\"M5 11a3 3 0 0 1-2 5\"/><path d=\"M19 11a3 3 0 0 0 2 5\"/></svg>', '9.58 Lakh+', 'District population', 2, 1, '2026-12-07 14:26:15'),
(9, 3, '<svg class=\"stat-icon\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M2 21h20\"/><path d=\"M4 21V10l6 4V9l6 5V5l5 3v13\"/><path d=\"M17 5V2h3v6\"/><path d=\"M7 18h2M12 18h2M17 18h2\"/></svg>', '3,300+', 'Industrial units', 3, 1, '2026-12-07 14:26:15');

-- --------------------------------------------------------

--
-- Table structure for table `why_invest_videos`
--

CREATE TABLE `why_invest_videos` (
  `id` int(11) UNSIGNED NOT NULL,
  `page_id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) NOT NULL,
  `video_title` varchar(255) NOT NULL,
  `vimeo_video_id` varchar(50) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_date` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `why_invest_videos`
--

INSERT INTO `why_invest_videos` (`id`, `page_id`, `title`, `sub_title`, `video_title`, `vimeo_video_id`, `sort_order`, `status`, `created_date`, `updated_date`) VALUES
(1, 2, 'LATEST NEWS & DEVELOPMENTS', 'Recent Developments in Bhiwadi', 'BST Masterplan Overview', '1239749674', 1, 1, '2026-12-07 14:18:20', '2026-12-07 14:21:09'),
(2, 2, '', '', 'Luxury Villas at BST', '1239749624', 1, 1, '2026-12-07 14:18:20', '2026-12-07 14:18:28'),
(3, 2, '', '', 'Amenities & Lifestyle', '1239749625', 1, 1, '2026-12-07 14:18:20', '2026-12-07 14:18:28'),
(4, 2, '', '', 'Strategic Location - Bhiwadi', '1239749623', 1, 1, '2026-12-07 14:18:20', '2026-12-07 14:18:28'),
(5, 2, '', '', 'Community Living', '1239749626', 1, 1, '2026-12-07 14:18:20', '2026-12-07 14:18:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_blog_category` (`category`),
  ADD KEY `idx_blog_status` (`status`),
  ADD KEY `idx_blog_display_order` (`display_order`),
  ADD KEY `idx_blog_created_date` (`created_date`);

--
-- Indexes for table `booking_applications`
--
ALTER TABLE `booking_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mobile_1` (`mobile_1`),
  ADD KEY `idx_email_1` (`email_1`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `chairman_msg`
--
ALTER TABLE `chairman_msg`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `channel_partner_applications`
--
ALTER TABLE `channel_partner_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_email` (`contact_email`),
  ADD KEY `contact_phone` (`contact_phone`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `footer_menus`
--
ALTER TABLE `footer_menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery_images`
--
ALTER TABLE `gallery_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_status_order` (`status`,`sort_order`);

--
-- Indexes for table `hero_caption_section`
--
ALTER TABLE `hero_caption_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_slider_section`
--
ALTER TABLE `hero_slider_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_about_section`
--
ALTER TABLE `home_about_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_amenties_gallery`
--
ALTER TABLE `home_amenties_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_amenties_slider`
--
ALTER TABLE `home_amenties_slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_project_caption`
--
ALTER TABLE `home_project_caption`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_project_img_gallery`
--
ALTER TABLE `home_project_img_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_project_img_slider`
--
ALTER TABLE `home_project_img_slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_statistics`
--
ALTER TABLE `home_statistics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interior_images`
--
ALTER TABLE `interior_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menus_parent_id` (`parent_id`),
  ADD KEY `menus_status` (`status`);

--
-- Indexes for table `news_list`
--
ALTER TABLE `news_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permission_users`
--
ALTER TABLE `permission_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permission_usertypes`
--
ALTER TABLE `permission_usertypes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `philosophies`
--
ALTER TABLE `philosophies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_display_status` (`display_status`),
  ADD KEY `idx_display_order` (`display_order`);

--
-- Indexes for table `preloader_images`
--
ALTER TABLE `preloader_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_gallery_section` (`section_id`) USING BTREE;

--
-- Indexes for table `preloader_sections`
--
ALTER TABLE `preloader_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_amenities`
--
ALTER TABLE `project_amenities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `project_enquiries`
--
ALTER TABLE `project_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `phone` (`phone`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `project_features`
--
ALTER TABLE `project_features`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `project_gallery`
--
ALTER TABLE `project_gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `project_highlights`
--
ALTER TABLE `project_highlights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `project_location_points`
--
ALTER TABLE `project_location_points`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `project_page_content`
--
ALTER TABLE `project_page_content`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_id` (`project_id`);

--
-- Indexes for table `project_plot_options`
--
ALTER TABLE `project_plot_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `project_properties`
--
ALTER TABLE `project_properties`
  ADD PRIMARY KEY (`project_property_id`),
  ADD UNIQUE KEY `property_code` (`property_code`),
  ADD KEY `fk_project_property_type` (`property_type_id`),
  ADD KEY `fk_project_transaction_type` (`transaction_type_id`);

--
-- Indexes for table `project_specialities`
--
ALTER TABLE `project_specialities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `property_types`
--
ALTER TABLE `property_types`
  ADD PRIMARY KEY (`property_type_id`),
  ADD UNIQUE KEY `property_type_name` (`property_type_name`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_visit_enquiries`
--
ALTER TABLE `site_visit_enquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_testimonials_property_type` (`property_type_id`),
  ADD KEY `fk_testimonials_transaction_type` (`transaction_type_id`),
  ADD KEY `fk_testimonials_project_property` (`project_property_id`);

--
-- Indexes for table `transaction_types`
--
ALTER TABLE `transaction_types`
  ADD PRIMARY KEY (`transaction_type_id`),
  ADD UNIQUE KEY `transaction_type_name` (`transaction_type_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usertypes`
--
ALTER TABLE `usertypes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_menus`
--
ALTER TABLE `website_menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `why_invest`
--
ALTER TABLE `why_invest`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `why_invest_advantages`
--
ALTER TABLE `why_invest_advantages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`);

--
-- Indexes for table `why_invest_highlights`
--
ALTER TABLE `why_invest_highlights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`);

--
-- Indexes for table `why_invest_pages`
--
ALTER TABLE `why_invest_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_name` (`page_name`);

--
-- Indexes for table `why_invest_statistics`
--
ALTER TABLE `why_invest_statistics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`);

--
-- Indexes for table `why_invest_videos`
--
ALTER TABLE `why_invest_videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `booking_applications`
--
ALTER TABLE `booking_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `chairman_msg`
--
ALTER TABLE `chairman_msg`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `channel_partner_applications`
--
ALTER TABLE `channel_partner_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `footer_menus`
--
ALTER TABLE `footer_menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `gallery_images`
--
ALTER TABLE `gallery_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `hero_caption_section`
--
ALTER TABLE `hero_caption_section`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hero_slider_section`
--
ALTER TABLE `hero_slider_section`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `home_about_section`
--
ALTER TABLE `home_about_section`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_amenties_gallery`
--
ALTER TABLE `home_amenties_gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `home_amenties_slider`
--
ALTER TABLE `home_amenties_slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_project_caption`
--
ALTER TABLE `home_project_caption`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_project_img_gallery`
--
ALTER TABLE `home_project_img_gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `home_project_img_slider`
--
ALTER TABLE `home_project_img_slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_statistics`
--
ALTER TABLE `home_statistics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `interior_images`
--
ALTER TABLE `interior_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `news_list`
--
ALTER TABLE `news_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `permission_users`
--
ALTER TABLE `permission_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `permission_usertypes`
--
ALTER TABLE `permission_usertypes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `philosophies`
--
ALTER TABLE `philosophies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `preloader_images`
--
ALTER TABLE `preloader_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `preloader_sections`
--
ALTER TABLE `preloader_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `project_amenities`
--
ALTER TABLE `project_amenities`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `project_enquiries`
--
ALTER TABLE `project_enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `project_features`
--
ALTER TABLE `project_features`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `project_gallery`
--
ALTER TABLE `project_gallery`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `project_highlights`
--
ALTER TABLE `project_highlights`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `project_location_points`
--
ALTER TABLE `project_location_points`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `project_page_content`
--
ALTER TABLE `project_page_content`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `project_plot_options`
--
ALTER TABLE `project_plot_options`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `project_properties`
--
ALTER TABLE `project_properties`
  MODIFY `project_property_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `project_specialities`
--
ALTER TABLE `project_specialities`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `property_types`
--
ALTER TABLE `property_types`
  MODIFY `property_type_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(122) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=540;

--
-- AUTO_INCREMENT for table `site_visit_enquiries`
--
ALTER TABLE `site_visit_enquiries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `transaction_types`
--
ALTER TABLE `transaction_types`
  MODIFY `transaction_type_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `usertypes`
--
ALTER TABLE `usertypes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `website_menus`
--
ALTER TABLE `website_menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `why_invest`
--
ALTER TABLE `why_invest`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `why_invest_advantages`
--
ALTER TABLE `why_invest_advantages`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `why_invest_highlights`
--
ALTER TABLE `why_invest_highlights`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `why_invest_pages`
--
ALTER TABLE `why_invest_pages`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `why_invest_statistics`
--
ALTER TABLE `why_invest_statistics`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `why_invest_videos`
--
ALTER TABLE `why_invest_videos`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `preloader_images`
--
ALTER TABLE `preloader_images`
  ADD CONSTRAINT `fk_gallery_section` FOREIGN KEY (`section_id`) REFERENCES `preloader_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_properties`
--
ALTER TABLE `project_properties`
  ADD CONSTRAINT `fk_project_property_type` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`property_type_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_project_transaction_type` FOREIGN KEY (`transaction_type_id`) REFERENCES `transaction_types` (`transaction_type_id`) ON UPDATE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `fk_testimonials_project_property` FOREIGN KEY (`project_property_id`) REFERENCES `project_properties` (`project_property_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_testimonials_property_type` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`property_type_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_testimonials_transaction_type` FOREIGN KEY (`transaction_type_id`) REFERENCES `transaction_types` (`transaction_type_id`) ON UPDATE CASCADE;

--
-- Constraints for table `why_invest_advantages`
--
ALTER TABLE `why_invest_advantages`
  ADD CONSTRAINT `fk_why_invest_advantages_page` FOREIGN KEY (`page_id`) REFERENCES `why_invest_pages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `why_invest_highlights`
--
ALTER TABLE `why_invest_highlights`
  ADD CONSTRAINT `fk_why_invest_highlights_page` FOREIGN KEY (`page_id`) REFERENCES `why_invest_pages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `why_invest_statistics`
--
ALTER TABLE `why_invest_statistics`
  ADD CONSTRAINT `fk_why_invest_statistics_page` FOREIGN KEY (`page_id`) REFERENCES `why_invest_pages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `why_invest_videos`
--
ALTER TABLE `why_invest_videos`
  ADD CONSTRAINT `fk_why_invest_videos_page` FOREIGN KEY (`page_id`) REFERENCES `why_invest_pages` (`id`) ON DELETE CASCADE;
COMMIT;
