-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 09:10 AM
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
-- Database: `med_vacation`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_founders`
--

CREATE TABLE `about_founders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `about_page_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_founders`
--

INSERT INTO `about_founders` (`id`, `about_page_id`, `name`, `designation`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Swati Lodha', 'Vice President', 'frontend/images/profile/swati.webp', 1, 1, '2026-11-30 00:58:33', '2026-11-30 00:58:33'),
(2, 1, 'Anita Bajaj', 'Chief Coordinator Global Sales', 'frontend/images/profile/anita.webp', 2, 1, '2026-11-30 00:58:33', '2026-11-30 00:58:33'),
(3, 1, 'Dr. Ramanand Yadaw', 'Chief Medical Strategy and Alliance Officer', 'frontend/images/profile/ramanand.webp', 3, 1, '2026-11-30 00:58:33', '2026-11-30 00:58:33'),
(4, 1, 'Deepak Singhania', 'CFO / Chief Financial Officer', 'frontend/images/profile/user.jpg', 4, 1, '2026-11-30 00:58:33', '2026-11-30 00:58:33'),
(5, 1, 'Mahip Agarwal', 'Travel Agent - International', 'frontend/images/profile/mahip.webp', 5, 1, '2026-11-30 00:58:33', '2026-11-30 00:58:33');

-- --------------------------------------------------------

--
-- Table structure for table `about_pages`
--

CREATE TABLE `about_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `about_subtitle` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `main_title` varchar(255) DEFAULT NULL,
  `experience_title` varchar(255) DEFAULT NULL,
  `about_description_1` longtext DEFAULT NULL,
  `about_description_2` longtext DEFAULT NULL,
  `about_description_3` longtext DEFAULT NULL,
  `about_btn_text` varchar(255) DEFAULT NULL,
  `about_btn_link` varchar(255) DEFAULT NULL,
  `about_image` varchar(255) DEFAULT NULL,
  `home_about_image` varchar(255) DEFAULT NULL,
  `partner_title` varchar(255) DEFAULT NULL,
  `partner_description` longtext DEFAULT NULL,
  `director_name` varchar(255) DEFAULT NULL,
  `director_designation` varchar(255) DEFAULT NULL,
  `director_phone` varchar(255) DEFAULT NULL,
  `director_email` varchar(255) DEFAULT NULL,
  `director_image` varchar(255) DEFAULT NULL,
  `experience_years` varchar(255) DEFAULT NULL,
  `experience_badge_text` varchar(255) DEFAULT NULL,
  `happy_buyers` varchar(255) DEFAULT NULL,
  `happy_sellers` varchar(255) DEFAULT NULL,
  `market_presence` varchar(255) DEFAULT NULL,
  `mission` longtext DEFAULT NULL,
  `vision` longtext DEFAULT NULL,
  `strength_1` longtext DEFAULT NULL,
  `strength_2` longtext DEFAULT NULL,
  `strength_3` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `preetpal_name` varchar(255) DEFAULT NULL,
  `preetpal_title` varchar(255) DEFAULT NULL,
  `preetpal_image` varchar(255) DEFAULT NULL,
  `preetpal_description_1` longtext DEFAULT NULL,
  `preetpal_description_2` longtext DEFAULT NULL,
  `preetpal_description_3` longtext DEFAULT NULL,
  `preetpal_description_4` longtext DEFAULT NULL,
  `preetpal_designation` varchar(255) DEFAULT NULL,
  `preetpal_phone` varchar(255) DEFAULT NULL,
  `preetpal_email` varchar(255) DEFAULT NULL,
  `purpose_subtitle` varchar(255) DEFAULT NULL,
  `purpose_title` varchar(255) DEFAULT NULL,
  `founders_subtitle` varchar(255) DEFAULT NULL,
  `founders_title` varchar(255) DEFAULT NULL,
  `founders_description` text DEFAULT NULL,
  `stat_1_number` varchar(255) DEFAULT '300',
  `stat_1_suffix` varchar(255) DEFAULT '+',
  `stat_1_label` varchar(255) DEFAULT 'Top Hospitals',
  `stat_2_number` varchar(255) DEFAULT '300',
  `stat_2_suffix` varchar(255) DEFAULT '+',
  `stat_2_label` varchar(255) DEFAULT 'Specialist Doctors',
  `stat_3_number` varchar(255) DEFAULT '120',
  `stat_3_suffix` varchar(255) DEFAULT '+',
  `stat_3_label` varchar(255) DEFAULT 'Medical Treatments',
  `stat_4_number` varchar(255) DEFAULT '98',
  `stat_4_suffix` varchar(255) DEFAULT '%',
  `stat_4_label` varchar(255) DEFAULT 'Patient Satisfaction'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_pages`
--

INSERT INTO `about_pages` (`id`, `meta_title`, `meta_description`, `about_subtitle`, `banner_image`, `main_title`, `experience_title`, `about_description_1`, `about_description_2`, `about_description_3`, `about_btn_text`, `about_btn_link`, `about_image`, `home_about_image`, `partner_title`, `partner_description`, `director_name`, `director_designation`, `director_phone`, `director_email`, `director_image`, `experience_years`, `experience_badge_text`, `happy_buyers`, `happy_sellers`, `market_presence`, `mission`, `vision`, `strength_1`, `strength_2`, `strength_3`, `created_at`, `updated_at`, `preetpal_name`, `preetpal_title`, `preetpal_image`, `preetpal_description_1`, `preetpal_description_2`, `preetpal_description_3`, `preetpal_description_4`, `preetpal_designation`, `preetpal_phone`, `preetpal_email`, `purpose_subtitle`, `purpose_title`, `founders_subtitle`, `founders_title`, `founders_description`, `stat_1_number`, `stat_1_suffix`, `stat_1_label`, `stat_2_number`, `stat_2_suffix`, `stat_2_label`, `stat_3_number`, `stat_3_suffix`, `stat_3_label`, `stat_4_number`, `stat_4_suffix`, `stat_4_label`) VALUES
(1, 'About Us | Med Vacation - India Healthcare Excellence', 'Med Vacation connects international patients with India\'s premier hospitals and specialist doctors.', 'ABOUT MED VACATION', NULL, 'Connecting the World to <span>India\'s Healthcare Excellence.</span>', NULL, 'MED VACATION is a Medical Value Tourism company dedicated to connecting international patients with India\'s exceptional doctors, hospitals, and healthcare facilities.', 'We combine India\'s medical expertise with global patient needs to deliver world-class treatments at the most affordable prices, while ensuring a seamless and personalized healthcare journey.', 'From identifying the right medical specialists and healthcare facilities to coordinating the patient\'s journey, our focus is to make medical travel simple, reliable, and comfortable.', 'Explore More', 'http://127.0.0.1:8000/about', 'frontend/images/about-pg.jpg', 'uploads/about/1796214691_home_globe.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '+', 'EXPERIENCE · 10+ YEARS OF TRUSTED EXPERIENCE · 10+ YEARS OF TRUSTED', NULL, NULL, NULL, '• To ensure uncompromising quality in every aspect of the patient\'s medical journey.\r\n• To provide a hassle-free, end-to-end experience, from the patient\'s home country to India and back.\r\n• To identify and collaborate with top doctors and healthcare facilities, continuously expanding our network.\r\n• To integrate these medical experts into a well-organized system that elevates the overall standard of care for international patients.', 'To be India\'s leading Medical Value Tourism company, connecting the world to the country\'s exceptional doctors and healthcare facilities.\r\n\r\nWe aim to combine India\'s medical expertise with global patient needs, delivering world-class treatments at the most affordable prices.', NULL, NULL, NULL, '2026-11-30 00:58:32', '2026-12-02 23:25:51', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'OUR PURPOSE', 'Vision & <span>Mission</span>', 'OUR LEADERSHIP', 'Meet Our <span>Founders</span>', 'Meet the experienced professionals driving MED VACATION towards a more connected and patient-focused healthcare experience.', '300', '+', 'Top Hospitals', '300', '+', 'Specialist Doctors', '120', '+', 'Medical Treatments', '98', '%', 'Patient Satisfaction');

-- --------------------------------------------------------

--
-- Table structure for table `affiliations`
--

CREATE TABLE `affiliations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sr_no` int(11) NOT NULL DEFAULT 1,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `layout_size` varchar(255) NOT NULL DEFAULT 'normal',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `affiliations`
--

INSERT INTO `affiliations` (`id`, `sr_no`, `title`, `image`, `layout_size`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Affiliation 1', 'affiliation-1.jpg', 'large', 1, '2026-12-03 05:16:42', '2026-12-02 23:50:14'),
(4, 4, 'MED VACATION affiliation', 'uploads/affiliations/1796275084_6b10fb8c8dc64.jpeg', 'normal', 1, '2026-12-02 23:48:04', '2026-12-02 23:49:58'),
(5, 5, 'MED VACATION affiliation', 'uploads/affiliations/1796275152_6b10fbd09e322.jpeg', 'large', 1, '2026-12-02 23:49:12', '2026-12-02 23:50:32'),
(6, 6, 'MED VACATION affiliation', 'uploads/affiliations/1796275174_6b10fbe6c2124.jpeg', 'large', 1, '2026-12-02 23:49:34', '2026-12-02 23:50:23'),
(7, 7, 'MED VACATION affiliation', 'uploads/affiliations/1796275281_6b10fc5143aa9.jpeg', 'normal', 1, '2026-12-02 23:51:21', '2026-12-02 23:51:21'),
(8, 8, 'MED VACATION affiliation', 'uploads/affiliations/1796275315_6b10fc73b0dff.jpeg', 'normal', 1, '2026-12-02 23:51:55', '2026-12-02 23:51:55');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-pratik@goyalinfotech.com|127.0.0.1', 'i:1;', 1796019086),
('laravel-cache-pratik@goyalinfotech.com|127.0.0.1:timer', 'i:1796019086;', 1796019086);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `career_items`
--

CREATE TABLE `career_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(30) NOT NULL DEFAULT 'job',
  `sr_no` int(11) NOT NULL DEFAULT 1,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `meta_label` varchar(255) DEFAULT NULL,
  `meta_text` text DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `apply_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `career_items`
--

INSERT INTO `career_items` (`id`, `type`, `sr_no`, `title`, `subtitle`, `description`, `image`, `meta_label`, `meta_text`, `button_text`, `apply_url`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'job', 1, 'Medical Tourism Coordinator', 'Manage. Coordinate. Care.', 'Manage travel, treatment, and logistical arrangements for international patients.\r\nYou’ll work closely with patients, hospitals, and service providers to ensure a\r\nsmooth and well-coordinated medical journey.', 'uploads/careers/1796284612_6b1120c4bc425.jpg', 'Preferred:', 'Background in healthcare, hospitality, or medical tourism.', 'Apply Now', NULL, 1, '2026-12-03 02:17:39', '2026-12-03 02:26:52'),
(2, 'job', 2, 'Travel Consultant', 'Plan Experiences. Create Journeys.', 'Design wellness-focused travel experiences tailored to individual client needs.\r\nFrom accommodation and transportation to local experiences, help create\r\ncomfortable and memorable journeys for our clients.', 'uploads/careers/1796284667_6b1120fb83a15.jpg', 'Required:', 'Experience in tourism, travel agencies, or hospitality.', 'Apply Now', NULL, 1, '2026-12-03 02:17:39', '2026-12-03 02:27:47'),
(3, 'job', 3, 'Senior Travel Consultant', 'Lead. Mentor. Deliver Excellence.', 'Lead premium wellness and medical travel planning while managing complex\r\nitineraries and client requirements. You’ll also mentor junior consultants\r\nand help maintain the high level of service our clients expect.', 'uploads/careers/1796284657_6b1120f1114c6.jpg', 'Required:', 'Strong experience in luxury tourism, travel planning,or premium hospitality.', 'Apply Now', NULL, 1, '2026-12-03 02:17:39', '2026-12-03 02:27:37'),
(4, 'benefit', 1, 'Meaningful Work', NULL, 'Be part of journeys that can genuinely change lives.', NULL, NULL, NULL, NULL, NULL, 1, '2026-12-03 02:17:39', '2026-12-03 02:17:39'),
(5, 'benefit', 2, 'Professional Growth', NULL, 'Develop your skills across healthcare, tourism, and international patient services.', NULL, NULL, NULL, NULL, NULL, 1, '2026-12-03 02:17:39', '2026-12-03 02:17:39'),
(6, 'benefit', 3, 'People-First Culture', NULL, 'Work with a team that values empathy, professionalism, and collaboration.', NULL, NULL, NULL, NULL, NULL, 1, '2026-12-03 02:17:39', '2026-12-03 02:17:39'),
(7, 'benefit', 4, 'Global Exposure', NULL, 'Interact with international patients, healthcare providers, and travel partners.', NULL, NULL, NULL, NULL, NULL, 1, '2026-12-03 02:17:39', '2026-12-03 02:17:39');

-- --------------------------------------------------------

--
-- Table structure for table `career_pages`
--

CREATE TABLE `career_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hero_title` varchar(255) NOT NULL DEFAULT 'Career',
  `section_label` varchar(255) NOT NULL DEFAULT 'Join Our Team',
  `section_title` text DEFAULT NULL,
  `section_description` text DEFAULT NULL,
  `benefits_label` varchar(255) NOT NULL DEFAULT 'WHY JOIN US',
  `benefits_title` text DEFAULT NULL,
  `apply_email` varchar(255) NOT NULL DEFAULT 'info@medvacations.care',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `career_pages`
--

INSERT INTO `career_pages` (`id`, `hero_title`, `section_label`, `section_title`, `section_description`, `benefits_label`, `benefits_title`, `apply_email`, `created_at`, `updated_at`) VALUES
(1, 'Career', 'Join Our Team', 'Build a Career <br>\n<span>That Makes a Difference</span>', 'At Med Vacation, we’re always looking for passionate and dedicated professionals who want to make a meaningful difference in the healthcare and tourism industry.', 'WHY JOIN US', 'Why Join <span>Med Vacation?</span>', 'info@medvacations.care', '2026-12-03 02:17:39', '2026-12-03 02:17:39');

-- --------------------------------------------------------

--
-- Table structure for table `contact_details`
--

CREATE TABLE `contact_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `secondary_phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `secondary_email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `newsletter_title` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL,
  `footer_phone` varchar(255) DEFAULT NULL,
  `footer_email` varchar(255) DEFAULT NULL,
  `footer_address` text DEFAULT NULL,
  `map_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_details`
--

INSERT INTO `contact_details` (`id`, `phone`, `secondary_phone`, `email`, `secondary_email`, `address`, `facebook`, `instagram`, `youtube`, `linkedin`, `twitter`, `newsletter_title`, `footer_logo`, `footer_phone`, `footer_email`, `footer_address`, `map_url`, `created_at`, `updated_at`) VALUES
(1, '+91 7208605067', '+91 7021562437', 'info@medvacations.care', NULL, 'Mumbai, India\r\nIndia', NULL, NULL, NULL, 'https://www.linkedin.com/company/medvaction-llp/', NULL, 'Subscribe to our newsletter', 'uploads/contact/1796281631_6b11151f7f674.png', '+91 7208605067 | +91 7021562437', 'info@medvacations.care', 'Mumbai, India\r\nIndia', NULL, '2026-12-03 01:23:09', '2026-12-03 01:43:39');

-- --------------------------------------------------------

--
-- Table structure for table `contact_enquiries`
--

CREATE TABLE `contact_enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_type` varchar(255) DEFAULT NULL,
  `property_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `service` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `property_title` varchar(255) DEFAULT NULL,
  `property_image` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_enquiries`
--

INSERT INTO `contact_enquiries` (`id`, `form_type`, `property_id`, `name`, `email`, `phone`, `country`, `service`, `subject`, `message`, `created_at`, `updated_at`, `property_title`, `property_image`) VALUES
(1, 'contact_page', NULL, 'Janvi Singh', 'janvi@goyalinfotech.com', '9112075167', 'India', 'Post-Treatment Care', NULL, 'Testing', '2026-12-03 00:15:18', '2026-12-03 00:15:18', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sr_no` int(11) NOT NULL DEFAULT 1,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `sr_no`, `question`, `answer`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'What is MedVacation?', 'MedVacation provides medical tourism services.', 1, '2026-12-03 06:12:14', '2026-12-03 06:12:14'),
(2, 2, 'How can I book a consultation?', 'You can contact our team to book a consultation.', 1, '2026-12-03 06:12:14', '2026-12-03 06:12:14'),
(3, 3, 'Which treatments is india known for?', 'India offers a wide range of medical services, including cardiac care, orthopaedics, oncology, organ transplantation, dental care, and other specialized treatments. Suitability depends on individual medical needs and professional advice.', 1, '2026-12-03 00:45:10', '2026-12-03 00:45:10'),
(4, 4, 'Which Indian cities offer international flights?', 'Major Indian cities such as Mumbai, Delhi, and Bengaluru have international air connections. Flight availability depends on your departure city, airline, and travel dates.', 1, '2026-12-03 00:46:03', '2026-12-03 00:46:03');

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `sr_no` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `title`, `description`, `icon`, `sr_no`, `created_at`, `updated_at`) VALUES
(1, 'Top Doctors', 'Expert Medical Care', 'uploads/feature-cards/1796214377_6b100e69c7d48.png', 1, '2026-11-30 00:58:04', '2026-12-02 06:56:17'),
(2, 'Trusted Hospitals', 'World-Class Facilities', 'frontend/images/icons/hospital.png', 2, '2026-11-30 00:58:04', '2026-11-30 00:58:04'),
(3, 'Complete Travel', 'Hassle-Free Assistance', 'frontend/images/icons/travel.png', 3, '2026-11-30 00:58:04', '2026-11-30 00:58:04'),
(4, 'Personalized Care', 'Support Throughout', 'frontend/images/icons/care.png', 4, '2026-11-30 00:58:04', '2026-11-30 00:58:04');

-- --------------------------------------------------------

--
-- Table structure for table `home_page_settings`
--

CREATE TABLE `home_page_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `travel_title` varchar(255) DEFAULT NULL,
  `travel_bg_image` varchar(255) DEFAULT NULL,
  `experience_bg_image` varchar(255) DEFAULT NULL,
  `why_subtitle` varchar(255) DEFAULT NULL,
  `why_title` varchar(255) DEFAULT NULL,
  `emergency_title` varchar(255) DEFAULT NULL,
  `emergency_phone_1` varchar(255) DEFAULT NULL,
  `emergency_phone_2` varchar(255) DEFAULT NULL,
  `emergency_description` text DEFAULT NULL,
  `emergency_btn_1_text` varchar(255) DEFAULT NULL,
  `emergency_btn_1_url` varchar(255) DEFAULT NULL,
  `emergency_btn_2_text` varchar(255) DEFAULT NULL,
  `emergency_btn_2_url` varchar(255) DEFAULT NULL,
  `emergency_image` varchar(255) DEFAULT NULL,
  `emergency_image_title` varchar(255) DEFAULT NULL,
  `services_bg_title` varchar(255) DEFAULT NULL,
  `services_title` varchar(255) DEFAULT NULL,
  `services_btn_text` varchar(255) DEFAULT NULL,
  `services_btn_url` varchar(255) DEFAULT NULL,
  `advantage_title` varchar(255) DEFAULT NULL,
  `advantage_subtitle` text DEFAULT NULL,
  `advantage_image` varchar(255) DEFAULT NULL,
  `advantage_image_title` varchar(255) DEFAULT NULL,
  `advantage_btn_text` varchar(255) DEFAULT NULL,
  `advantage_btn_url` varchar(255) DEFAULT NULL,
  `testimonial_label` varchar(255) DEFAULT NULL,
  `testimonial_title` varchar(255) DEFAULT NULL,
  `testimonial_btn_text` varchar(255) DEFAULT NULL,
  `testimonial_btn_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_page_settings`
--

INSERT INTO `home_page_settings` (`id`, `travel_title`, `travel_bg_image`, `experience_bg_image`, `why_subtitle`, `why_title`, `emergency_title`, `emergency_phone_1`, `emergency_phone_2`, `emergency_description`, `emergency_btn_1_text`, `emergency_btn_1_url`, `emergency_btn_2_text`, `emergency_btn_2_url`, `emergency_image`, `emergency_image_title`, `services_bg_title`, `services_title`, `services_btn_text`, `services_btn_url`, `advantage_title`, `advantage_subtitle`, `advantage_image`, `advantage_image_title`, `advantage_btn_text`, `advantage_btn_url`, `testimonial_label`, `testimonial_title`, `testimonial_btn_text`, `testimonial_btn_url`, `created_at`, `updated_at`) VALUES
(1, 'Your Travel Experience', NULL, NULL, 'Why Choose Us', 'Your Health, Our Priority', 'Emergency Medical Care', '+91 7208605067', '+91 7021562437', 'We provide immediate, expert medical assistance\r\n24/7 to ensure your health and safety.', 'Connect Us', NULL, 'Explore More', 'http://127.0.0.1:8000/contact', NULL, NULL, 'Services', 'Our Services', 'Explore All', 'http://127.0.0.1:8000/services', 'The MedVacation Advantage', 'Six reasons patients across the world trust us for their healthcare journey.', NULL, 'Healing Beyond Treatment', 'Book Now', 'http://127.0.0.1:8000/contact', 'Testimonials', 'What Our Clients Say', 'Read all stories', 'http://127.0.0.1:8000/testimonials', '2026-12-02 10:12:47', '2026-12-02 07:50:30');

-- --------------------------------------------------------

--
-- Table structure for table `home_section_items`
--

CREATE TABLE `home_section_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section_type` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `badge_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_section_items`
--

INSERT INTO `home_section_items` (`id`, `section_type`, `title`, `description`, `image`, `link`, `badge_text`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'travel_slide', 'Slide 1', 'MED VACATION is dedicated to offering personalized healthcare and travel services for a seamless and meaningful journey.', NULL, NULL, NULL, 1, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(2, 'travel_slide', 'Slide 2', 'We connect international patients with trusted doctors and leading healthcare facilities across India.', NULL, NULL, NULL, 2, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(3, 'travel_slide', 'Slide 3', 'From treatment coordination to travel arrangements, we make your healthcare journey simple and comfortable.', NULL, NULL, NULL, 3, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(4, 'travel_slide', 'Slide 4', 'Our team provides personalized support throughout your medical journey, from consultation to post-treatment care.', NULL, NULL, NULL, 4, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(5, 'experience_card', 'Personalized Treatment<br />Plans', 'Receive customized medical plans tailored to your health needs, preferences, and medical history.', 'frontend/images/experience/personalized-treatment.jpg', '/personalized-treatment', NULL, 1, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(6, 'experience_card', 'Customizable Travel<br />Packages', 'Flexible travel arrangements to suit client requirements.', 'frontend/images/experience/travel-packages.jpg', '/services', NULL, 2, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(7, 'experience_card', 'Cultural Immersion<br />Programs', 'Unique local experiences, such as cooking classes, local tours, and cultural events.', 'frontend/images/experience/cultural-immersion.jpg', '/cultural-immersion', NULL, 3, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(8, 'experience_card', 'Dedicated Case<br />Managers', 'Assigned case managers for personalized support throughout the journey.', 'frontend/images/experience/case-manager.jpg', '/case-managers', NULL, 4, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(9, 'why_feature', 'Expertise', 'Our team has extensive experience in medical tourism, ensuring seamless coordination and exceptional care.', 'uploads/home/1796206944_item_9_6b0ff16092d08.png', NULL, NULL, 1, 1, '2026-12-02 04:44:09', '2026-12-02 04:52:24'),
(10, 'why_feature', 'Trusted Network', 'We\'ve established partnerships with top medical facilities and specialists, guaranteeing high-quality treatment.', 'frontend/images/icons/trusted.png', NULL, NULL, 2, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(11, 'why_feature', 'Personalized approach', 'We tailor our services to meet each client\'s unique needs and preferences.', 'frontend/images/icons/personalized.png', NULL, NULL, 3, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(12, 'why_feature', 'Comprehensive support', 'Our dedicated team handles every aspect of the client\'s journey, providing peace of mind.', 'frontend/images/icons/comprehensive.png', NULL, NULL, 4, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(13, 'why_feature', 'Memorable Experiences', 'We curate unforgettable experiences, blending medical care with cultural immersion and exploration.', 'frontend/images/icons/memorable.png', NULL, NULL, 5, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(14, 'why_feature', 'Proven Results', 'Our success stories and satisfied clients speak to our commitment to excellence.', 'frontend/images/icons/proven.png', NULL, NULL, 6, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(15, 'why_feature', 'Compassionate Care', 'We prioritize our clients\' well-being, providing emotional support and empathy.', 'frontend/images/icons/compassionate.png', NULL, NULL, 7, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(16, 'emergency_feature', '24/7 Support', 'Round-the-clock medical assistance whenever you need it.', 'uploads/home/1796215673_item_16_6b1013792635e.png', NULL, '24/7', 1, 1, '2026-12-02 04:44:09', '2026-12-02 07:17:53'),
(17, 'emergency_feature', 'Expert Care', 'Access experienced doctors and trusted healthcare specialists.', 'uploads/home/1796215673_item_17_6b1013792f712.png', NULL, NULL, 2, 1, '2026-12-02 04:44:09', '2026-12-02 07:17:53'),
(18, 'emergency_feature', 'Global Assistance', 'Supporting international patients from arrival to recovery.', 'uploads/home/1796215574_item_18_6b101316f3793.png', NULL, NULL, 3, 1, '2026-12-02 04:44:09', '2026-12-02 07:16:15'),
(19, 'emergency_feature', 'Patient-First Care', 'Your health, comfort, and safety are always our priority.', 'uploads/home/1796215538_item_19_6b1012f23b5ea.png', NULL, NULL, 4, 1, '2026-12-02 04:44:09', '2026-12-02 07:15:38'),
(20, 'advantage_feature', 'Personalized Care', 'Treatment plans tailored to your unique healthcare needs.', 'frontend/images/icons/personalized-care.png', NULL, NULL, 1, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(21, 'advantage_feature', 'Trusted Hospital<br />Network', 'Access India\'s leading hospitals and expert specialists.', 'frontend/images/icons/thn.png', NULL, NULL, 2, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(22, 'advantage_feature', 'End-to-End Support', 'From consultation to recovery, we manage every step.', 'frontend/images/icons/endt-n.png', NULL, NULL, 3, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(23, 'advantage_feature', 'Holistic Support', 'Medical, travel, and emotional care under one roof.', 'frontend/images/icons/holistic.png', NULL, NULL, 4, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(24, 'advantage_feature', 'Transparent<br />Guidance', 'Clear communication and trusted support throughout your journey.', 'frontend/images/icons/transparent.png', NULL, NULL, 5, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09'),
(25, 'advantage_feature', 'Quality<br />assurance', 'We maintain rigorous quality standards, ensuring exceptional care and service.', 'frontend/images/icons/quality.png', NULL, NULL, 6, 1, '2026-12-02 04:44:09', '2026-12-02 04:44:09');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_05_06_073446_add_role_to_users_table', 1),
(5, '2026_05_06_115127_create_sliders_table', 1),
(6, '2026_05_07_050929_create_contact_enquiries_table', 1),
(7, '2026_05_07_072936_add_property_id_to_contact_enquiries_table', 1),
(8, '2026_05_07_074947_add_property_details_to_contact_enquiries_table', 1),
(9, '2026_05_07_100450_create_contact_details_table', 1),
(10, '2026_05_07_103549_create_features_table', 1),
(11, '2026_05_07_120919_create_testimonials_table', 1),
(12, '2026_05_08_062802_create_about_pages_table', 1),
(13, '2026_05_08_074452_create_property_sections_table', 1),
(14, '2026_05_12_094959_create_newsletters_table', 1),
(15, '2026_05_20_110732_add_preetpal_fields_to_about_pages_table', 1),
(16, '2026_05_26_071831_add_preetpal_details_to_abouts_table', 1),
(17, '2026_07_10_000001_create_registrations_table', 1),
(18, '2026_09_02_000001_add_membership_fields_to_registrations_table', 1),
(19, '2026_09_05_000001_add_utm_fields_to_registrations_table', 1),
(20, '2026_10_09_000000_add_country_service_to_contact_enquiries_table', 1),
(21, '2026_11_24_000001_update_about_pages_and_create_about_founders_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `newsletters`
--

CREATE TABLE `newsletters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletters`
--

INSERT INTO `newsletters` (`id`, `email`, `created_at`, `updated_at`) VALUES
(1, 'pratik@goyalinfotech.com', '2026-12-03 01:12:02', '2026-12-03 01:12:02');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `property_sections`
--

CREATE TABLE `property_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sell_title` varchar(255) NOT NULL,
  `sell_sub_title` varchar(255) NOT NULL,
  `sell_description` longtext NOT NULL,
  `sell_image` varchar(255) NOT NULL,
  `sell_button_text` varchar(255) NOT NULL,
  `buy_title` varchar(255) NOT NULL,
  `buy_sub_title` varchar(255) NOT NULL,
  `buy_description` longtext NOT NULL,
  `buy_image` varchar(255) NOT NULL,
  `buy_button_text` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `locality` varchar(255) NOT NULL,
  `social_media` varchar(255) DEFAULT NULL,
  `business_name` varchar(255) NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `business_category` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `business_address` text DEFAULT NULL,
  `business_age` varchar(255) NOT NULL,
  `business_description` text DEFAULT NULL,
  `products_services` text DEFAULT NULL,
  `target_audience` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `pan` varchar(255) DEFAULT NULL,
  `aadhaar_last4` varchar(4) DEFAULT NULL,
  `gstin` varchar(255) DEFAULT NULL,
  `business_constitution` varchar(255) DEFAULT NULL,
  `registered_name` varchar(255) DEFAULT NULL,
  `registered_address` text DEFAULT NULL,
  `pan_document` varchar(255) DEFAULT NULL,
  `aadhaar_document` varchar(255) DEFAULT NULL,
  `gst_document` varchar(255) DEFAULT NULL,
  `business_registration_document` varchar(255) DEFAULT NULL,
  `emergency_contact_name` varchar(255) DEFAULT NULL,
  `emergency_relationship` varchar(255) DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `preferred_circle` varchar(255) DEFAULT NULL,
  `preferred_location` varchar(255) DEFAULT NULL,
  `how_heard` varchar(255) DEFAULT NULL,
  `referred_by` varchar(255) DEFAULT NULL,
  `areas_of_interest` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`areas_of_interest`)),
  `expertise` text DEFAULT NULL,
  `active_participation` varchar(255) DEFAULT NULL,
  `leadership_interest` varchar(255) DEFAULT NULL,
  `agree_code` varchar(255) DEFAULT NULL,
  `declaration_agree` tinyint(1) NOT NULL DEFAULT 0,
  `applicant_name` varchar(255) DEFAULT NULL,
  `applicant_date` date DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `place` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `amount` int(10) UNSIGNED DEFAULT NULL,
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `lead_type` varchar(255) NOT NULL DEFAULT 'warm',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `utm_source` varchar(255) DEFAULT NULL,
  `utm_medium` varchar(255) DEFAULT NULL,
  `utm_campaign` varchar(255) DEFAULT NULL,
  `utm_content` varchar(255) DEFAULT NULL,
  `utm_term` varchar(255) DEFAULT NULL,
  `campaign_id` varchar(255) DEFAULT NULL,
  `adset_id` varchar(255) DEFAULT NULL,
  `ad_id` varchar(255) DEFAULT NULL,
  `placement` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sr_no` int(11) NOT NULL DEFAULT 1,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `sr_no`, `title`, `description`, `image`, `link`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Web Development', 'Professional web development services.', 'web-development.jpg', '/services/web-development', 1, '2026-12-02 10:12:04', '2026-12-02 10:12:04'),
(2, 2, 'Digital Marketing', 'Digital marketing solutions.', 'digital-marketing.jpg', '/services/digital-marketing', 1, '2026-12-02 10:12:04', '2026-12-02 10:12:04'),
(3, 3, 'Treatment Coordination', 'Managing medical appointments, procedures, and follow-up care.', 'uploads/services/1796216946_6b101872bf4ab.jpg', '/services', 1, '2026-12-02 07:39:06', '2026-12-02 07:39:06');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('aY4WgRe8RHnPsTjzNFgQLIZACti1gri2kY5V2NFE', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibU5jNkEyeE9NUjdJOHhaMlAzeThWcEJQbERlbG1NbGtEMGxtdTl0biI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1796275985),
('J7SJX00i3xSqHfHFl1DJXtSyJGn6GVuvvKQxy9DH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY2lFd2dZNGlibGZsT2NidnZxZlVZMm5xaFhqSGxaU0F4ZFhtcldNSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZmZpbGlhdGlvbnMiO3M6NToicm91dGUiO3M6MTI6ImFmZmlsaWF0aW9ucyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796275320);

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sr_no` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `btn_text_1` varchar(255) DEFAULT NULL,
  `btn_url_1` varchar(255) DEFAULT NULL,
  `btn_text_2` varchar(255) DEFAULT NULL,
  `btn_url_2` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `bg_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `sr_no`, `title`, `subtitle`, `description`, `btn_text_1`, `btn_url_1`, `btn_text_2`, `btn_url_2`, `image`, `bg_image`, `created_at`, `updated_at`) VALUES
(1, 1, 'Connecting <span> international patients </span> with<br> India\'s trusted healthcare excellence.', NULL, 'From expert consultations to complete medical travel assistance, we ensure every patient\r\nreceives trusted care, personalized support, and a seamless treatment journey in India.', 'Get Free Consultation', 'http://127.0.0.1:8000/services', 'Explore Treatment', 'http://127.0.0.1:8000/contact', 'uploads/sliders/1796281160_6b111348825b4.jpg', 'uploads/sliders/1796212883_bg_6b100893f2e89.jpg', '2026-11-30 01:01:00', '2026-12-03 01:56:22');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `location`, `message`, `image`, `created_at`, `updated_at`) VALUES
(1, 'RAVI KUMAR', 'INDIA', 'I felt comfortable and supported from the moment I arrived until the\r\n end of my treatment. The coordination and assistance were exceptional.', '', '2026-12-02 07:52:37', '2026-12-02 07:52:37'),
(2, 'MARIA GONZALES', 'USA', 'The entire experience was seamless. The team was supportive, responsive, and made sure I received excellent medical care in India.', '', '2026-12-02 07:54:43', '2026-12-02 07:54:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Janvi', 'janvi@goyalinfotech.com', NULL, '$2y$12$oV41eex8k1hK4bb4fN6f2uCna6tRG9wnTRwpMGbk.jJ6QB9TmdLT6', NULL, NULL, '2026-11-27 02:39:58', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_founders`
--
ALTER TABLE `about_founders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `about_founders_about_page_id_index` (`about_page_id`);

--
-- Indexes for table `about_pages`
--
ALTER TABLE `about_pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `affiliations`
--
ALTER TABLE `affiliations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `career_items`
--
ALTER TABLE `career_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `career_items_type_index` (`type`);

--
-- Indexes for table `career_pages`
--
ALTER TABLE `career_pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_details`
--
ALTER TABLE `contact_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_page_settings`
--
ALTER TABLE `home_page_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_section_items`
--
ALTER TABLE `home_section_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_section_items_section_type_index` (`section_type`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletters`
--
ALTER TABLE `newsletters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletters_email_unique` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `property_sections`
--
ALTER TABLE `property_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sliders_sr_no_unique` (`sr_no`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_founders`
--
ALTER TABLE `about_founders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `about_pages`
--
ALTER TABLE `about_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `affiliations`
--
ALTER TABLE `affiliations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `career_items`
--
ALTER TABLE `career_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `career_pages`
--
ALTER TABLE `career_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_details`
--
ALTER TABLE `contact_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `home_page_settings`
--
ALTER TABLE `home_page_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_section_items`
--
ALTER TABLE `home_section_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `newsletters`
--
ALTER TABLE `newsletters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `property_sections`
--
ALTER TABLE `property_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `about_founders`
--
ALTER TABLE `about_founders`
  ADD CONSTRAINT `about_founders_about_page_id_foreign` FOREIGN KEY (`about_page_id`) REFERENCES `about_pages` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
