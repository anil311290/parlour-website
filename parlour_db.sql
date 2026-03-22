-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 22, 2026 at 11:08 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `parlour_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Hair Care', 'hair-care', 'Professional hair styling and treatment services', 'hair-care.jpg', 1, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(2, 'Skin Care', 'skin-care', 'Rejuvenating facial and skin treatments', 'skin-care.jpg', 2, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(3, 'Makeup', 'makeup', 'Professional makeup services for all occasions', 'makeup.jpg', 3, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(4, 'Spa & Massage', 'spa-massage', 'Relaxing spa and massage therapies', 'spa-massage.jpg', 4, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(5, 'Nail Art', 'nail-art', 'Creative nail art and manicure services', 'nail-art.jpg', 5, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(6, 'Bridal', 'bridal', 'Complete bridal packages for your special day', 'bridal.jpg', 6, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_replied` tinyint(1) NOT NULL DEFAULT 0,
  `replied_at` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`, `is_replied`, `replied_at`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 'Jennifer Smith', 'jennifer@email.com', '+1-555-0201', 'Appointment Inquiry', 'Hi, I would like to book an appointment for bridal makeup consultation. Please let me know your available slots for next week.', 1, 1, '2026-03-22 07:06:28', NULL, '2026-03-19 09:52:42', '2026-03-22 06:06:28'),
(2, 'Robert Wilson', 'robert@email.com', '+1-555-0202', 'Service Question', 'Do you offer group packages for bachelorette parties? We are a group of 8 ladies looking for spa services.', 1, 0, NULL, NULL, '2026-03-17 09:52:42', '2026-03-19 09:52:42'),
(3, 'Linda Brown', 'linda@email.com', '+1-555-0203', 'Feedback', 'Just wanted to say thank you for the amazing service last week. My hair looks fantastic!', 1, 0, NULL, NULL, '2026-03-14 09:52:42', '2026-03-19 09:52:42'),
(4, 'Anil', 'anil@gmail.com', '8989898988', 'TESTING', 'TETINGsafasfasdf', 0, 0, NULL, '::1', '2026-03-22 06:11:23', '2026-03-22 06:11:23'),
(5, 'Anil', 'anil@gmail.com', '8989898988', 'TESTING', 'TETINGsafasfasdf', 0, 0, NULL, '::1', '2026-03-22 06:11:33', '2026-03-22 06:11:33');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `total_visits` int(11) DEFAULT 0,
  `total_spent` decimal(10,2) DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `first_name`, `last_name`, `email`, `phone`, `address`, `city`, `notes`, `total_visits`, `total_spent`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sarah', 'Johnson', 'sarah.j@email.com', '+1-555-0101', NULL, 'New York', NULL, 12, 845.00, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(2, 'Emily', 'Davis', 'emily.d@email.com', '+1-555-0102', NULL, 'Los Angeles', NULL, 8, 560.00, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(3, 'Michael', 'Brown', 'michael.b@email.com', '+1-555-0103', NULL, 'Chicago', NULL, 5, 275.00, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(4, 'Jessica', 'Wilson', 'jessica.w@email.com', '+1-555-0104', NULL, 'Houston', NULL, 15, 1250.00, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(5, 'Ashley', 'Martinez', 'ashley.m@email.com', '+1-555-0105', NULL, 'Phoenix', NULL, 3, 195.00, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `description`, `image`, `category`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Elegant Bridal Look', 'Beautiful bridal makeup and hairstyling', 'gallery-1.jpg', 'Bridal', 1, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(2, 'Modern Hair Color', 'Trendy balayage hair coloring', 'gallery-2.jpg', 'Hair', 2, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(3, 'Relaxing Spa Day', 'Luxurious spa treatment session', 'gallery-3.jpg', 'Spa', 3, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(4, 'Creative Nail Art', 'Artistic nail design collection', 'gallery-4.jpg', 'Nails', 4, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(5, 'Glam Party Makeup', 'Stunning party makeup transformation', 'gallery-5.jpg', 'Makeup', 5, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(6, 'Hair Transformation', 'Before and after hair makeover', 'gallery-6.jpg', 'Hair', 6, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(7, 'Facial Treatment', 'Rejuvenating facial therapy', 'gallery-7.jpg', 'Skin Care', 7, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(8, 'Salon Interior', 'Our beautiful salon space', 'gallery-8.jpg', 'Salon', 8, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duration` int(11) DEFAULT NULL COMMENT 'Duration in minutes',
  `image` varchar(255) DEFAULT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `price`, `duration`, `image`, `featured`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Haircut & Styling', 'haircut-styling', 'Professional haircut with modern styling', 'Get a professional haircut tailored to your face shape and personal style. Our expert stylists will help you achieve the perfect look.', 500.00, 45, 'haircut-styling.jpg', 1, 1, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(2, 1, 'Hair Coloring', 'hair-coloring', 'Full hair coloring with premium products', 'Transform your look with our professional hair coloring services. We use premium, ammonia-free products for vibrant, long-lasting color.', 2500.00, 120, 'hair-coloring.jpg', 1, 2, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(3, 1, 'Hair Treatment', 'hair-treatment', 'Deep conditioning and repair treatment', 'Restore your hair\'s health with our intensive treatment. Perfect for damaged, dry, or chemically treated hair.', 1500.00, 60, 'hair-treatment.jpg', 0, 3, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(4, 3, 'Classic Facial', 'classic-facial', 'Deep cleansing and hydrating facial', 'A comprehensive facial treatment that cleanses, exfoliates, and hydrates your skin for a radiant glow.', 800.00, 60, 'classic-facial.jpg', 1, 1, 1, '2026-03-19 09:52:42', '2026-03-22 05:52:24'),
(5, 2, 'Anti-Aging Facial', 'anti-aging-facial', 'Advanced anti-aging treatment', 'Combat signs of aging with our advanced facial treatment featuring premium serums and massage techniques.', 2000.00, 75, 'anti-aging-facial.jpg', 1, 2, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(6, 3, 'Party Makeup', 'party-makeup', 'Glamorous makeup for special events', 'Look stunning at your next event with our professional party makeup service. Includes consultation and touch-up kit.', 1000.00, 60, 'party-makeup.jpg', 1, 1, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(7, 3, 'Bridal Makeup', 'bridal-makeup', 'Complete bridal makeup package', 'Your dream bridal look created by our expert makeup artists. Includes trial session and day-of application.', 1500.00, 180, 'bridal-makeup.jpg', 1, 2, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(8, 4, 'Swedish Massage', 'swedish-massage', 'Relaxing full body massage', 'Experience ultimate relaxation with our Swedish massage. Perfect for stress relief and muscle tension.', 2500.00, 60, 'swedish-massage.jpg', 1, 1, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(9, 4, 'Hot Stone Therapy', 'hot-stone-therapy', 'Heated stone massage treatment', 'Deep relaxation therapy using smooth, heated stones placed on key points of your body.', 3000.00, 90, 'hot-stone-therapy.jpg', 0, 2, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(10, 5, 'Manicure', 'manicure', 'Classic manicure with polish', 'Complete nail care including shaping, cuticle care, massage, and polish application.', 600.00, 45, 'manicure.jpg', 0, 1, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(11, 5, 'Gel Nails', 'gel-nails', 'Long-lasting gel nail application', 'Beautiful, chip-resistant gel nails that last up to 3 weeks.', 1000.00, 60, 'gel-nails.jpg', 1, 2, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28'),
(12, 6, 'Bridal Package', 'bridal-package', 'Complete bridal beauty package', 'Everything you need for your special day: makeup, hair styling, manicure, pedicure, and facial.', 15000.00, 300, 'bridal-package.jpg', 1, 1, 1, '2026-03-19 09:52:42', '2026-03-22 04:53:28');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('text','textarea','image','boolean','json') DEFAULT 'text',
  `setting_group` varchar(50) DEFAULT 'general',
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `setting_group`, `description`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Glamour Parlour', 'text', 'general', 'Website name', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(2, 'site_tagline', 'Your Beauty, Our Passion', 'text', 'general', 'Website tagline', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(3, 'site_logo', 'logo.png', 'image', 'general', 'Website logo', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(4, 'site_favicon', 'favicon.ico', 'image', 'general', 'Website favicon', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(5, 'site_email', 'info@glamourparlour.in', 'text', 'contact', 'Contact email', '2026-03-19 09:52:43', '2026-03-21 19:38:29'),
(6, 'site_phone', '+91 98765 43210', 'text', 'contact', 'Contact phone', '2026-03-19 09:52:43', '2026-03-21 19:38:29'),
(7, 'site_address', '123 MG Road, Koramangala, Bangalore, Karnataka 560034', 'textarea', 'contact', 'Physical address', '2026-03-19 09:52:43', '2026-03-21 19:38:29'),
(8, 'working_hours', '{\"monday\":\"9:00 AM - 8:00 PM\",\"tuesday\":\"9:00 AM - 8:00 PM\",\"wednesday\":\"9:00 AM - 8:00 PM\",\"thursday\":\"9:00 AM - 8:00 PM\",\"friday\":\"9:00 AM - 9:00 PM\",\"saturday\":\"10:00 AM - 6:00 PM\",\"sunday\":\"Closed\"}', 'json', 'general', 'Working hours', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(9, 'facebook_url', 'https://facebook.com/glamourparlour', 'text', 'social', 'Facebook page URL', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(10, 'instagram_url', 'https://instagram.com/glamourparlour', 'text', 'social', 'Instagram page URL', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(11, 'twitter_url', 'https://twitter.com/glamourparlour', 'text', 'social', 'Twitter page URL', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(12, 'youtube_url', 'https://youtube.com/glamourparlour', 'text', 'social', 'YouTube channel URL', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(13, 'meta_description', 'Glamour Parlour - Your premier destination for beauty and wellness services. Professional hair styling, makeup, spa treatments, and more.', 'textarea', 'seo', 'Meta description', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(14, 'meta_keywords', 'salon, parlour, beauty, spa, hair styling, makeup, facial, massage, nail art, bridal makeup', 'textarea', 'seo', 'Meta keywords', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(15, 'google_analytics', '', 'text', 'seo', 'Google Analytics ID', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(16, 'currency_symbol', '₹', 'text', 'general', 'Currency symbol', '2026-03-19 09:52:43', '2026-03-21 19:38:29'),
(17, 'booking_enabled', '1', 'boolean', 'booking', 'Enable online booking', '2026-03-19 09:52:43', '2026-03-19 09:52:43'),
(18, 'currency', '₹', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(19, 'phone', '+91 90094 34118', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(20, 'whatsapp', '+91 90094 34118', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(21, 'email', 'info@synetalsolutions.com', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(22, 'address', 'Indore, MP', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(23, 'google_maps', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3642.7496486974937!2d82.61823577489497!3d24.07511917623353!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398f373e104e63a3%3A0xf0b9d090dd379fdc!2sAPARK%20IT%20Solutions!5e0!3m2!1sen!2sin!4v1774160266973!5m2!1sen!2sin', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:18:31'),
(24, 'facebook', '', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(25, 'instagram', '', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(26, 'twitter', '', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(27, 'youtube', '', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(28, 'pinterest', '', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(29, 'hours_monday_open', '09:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(30, 'hours_monday_close', '20:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(31, 'hours_tuesday_open', '09:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(32, 'hours_tuesday_close', '20:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(33, 'hours_wednesday_open', '09:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(34, 'hours_wednesday_close', '20:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(35, 'hours_thursday_open', '09:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(36, 'hours_thursday_close', '20:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(37, 'hours_friday_open', '09:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(38, 'hours_friday_close', '20:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(39, 'hours_saturday_open', '09:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(40, 'hours_saturday_close', '20:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(41, 'hours_sunday_open', '09:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(42, 'hours_sunday_close', '20:00', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55'),
(43, 'meta_title', '', 'text', 'general', NULL, '2026-03-22 06:16:55', '2026-03-22 06:16:55');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_title` varchar(100) DEFAULT NULL,
  `customer_image` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `customer_name`, `customer_title`, `customer_image`, `content`, `rating`, `featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sarah Johnson', 'Regular Client', NULL, 'Absolutely love this place! The staff is incredibly professional and friendly. My hair has never looked better. Highly recommend their coloring services!', 5, 1, 0, '2026-03-19 09:52:42', '2026-03-22 06:05:52'),
(2, 'Emily Davis', 'Bride', NULL, 'They did my bridal makeup and it was perfect! I felt like a princess on my wedding day. The team really understands what you want and delivers beyond expectations.', 5, 1, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(3, 'Michael Brown', 'Business Professional', NULL, 'Great atmosphere and excellent service. I always leave feeling refreshed and looking sharp. The hot stone massage is a must-try!', 5, 1, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(4, 'Jessica Wilson', 'Model', NULL, 'As a model, I need my skin and hair to be perfect. This salon never disappoints. Their anti-aging facial is amazing!', 5, 1, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42'),
(5, 'Amanda Lee', 'Teacher', NULL, 'Found my go-to salon! Reasonable prices, amazing results, and the staff remembers your preferences. What more could you ask for?', 4, 0, 1, '2026-03-19 09:52:42', '2026-03-19 09:52:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('admin','staff','user') NOT NULL DEFAULT 'user',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `avatar`, `role`, `status`, `last_login`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@parlour.com', '$2y$10$QIUOb/ljJMe4audAWu7s.OUJqlygKgscwtFJsRfzflIuQvu7tMv.S', 'Admin User', NULL, NULL, 'admin', 1, '2026-03-22 10:51:34', NULL, '2026-03-19 09:52:42', '2026-03-22 09:51:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_slug` (`slug`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_sort_order` (`sort_order`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_email` (`email`),
  ADD KEY `idx_phone` (`phone`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_sort_order` (`sort_order`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_token` (`token`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_slug` (`slug`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_featured` (`featured`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_last_activity` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_setting_key` (`setting_key`),
  ADD KEY `idx_setting_group` (`setting_group`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_featured` (`featured`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_rating` (`rating`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_username` (`username`),
  ADD UNIQUE KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `fk_services_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
