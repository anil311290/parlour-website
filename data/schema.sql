-- ============================================
-- Parlour Management System Database Schema
-- MySQL Database
-- ============================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Create Database
CREATE DATABASE IF NOT EXISTS `parlour_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `parlour_db`;

-- ============================================
-- Users Table (Admin/Staff)
-- ============================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `role` ENUM('admin', 'staff', 'user') NOT NULL DEFAULT 'user',
    `status` TINYINT(1) NOT NULL DEFAULT 1,
    `last_login` DATETIME DEFAULT NULL,
    `remember_token` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_username` (`username`),
    UNIQUE KEY `idx_email` (`email`),
    KEY `idx_role` (`role`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`username`, `email`, `password`, `full_name`, `role`, `status`) VALUES
('admin', 'admin@parlour.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', 1);

-- ============================================
-- Categories Table
-- ============================================
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `sort_order` INT DEFAULT 0,
    `status` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_slug` (`slug`),
    KEY `idx_status` (`status`),
    KEY `idx_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample categories
INSERT INTO `categories` (`name`, `slug`, `description`, `sort_order`, `status`) VALUES
('Hair Care', 'hair-care', 'Professional hair styling and treatment services', 1, 1),
('Skin Care', 'skin-care', 'Rejuvenating facial and skin treatments', 2, 1),
('Makeup', 'makeup', 'Professional makeup services for all occasions', 3, 1),
('Spa & Massage', 'spa-massage', 'Relaxing spa and massage therapies', 4, 1),
('Nail Art', 'nail-art', 'Creative nail art and manicure services', 5, 1),
('Bridal', 'bridal', 'Complete bridal packages for your special day', 6, 1);

-- ============================================
-- Services Table
-- ============================================
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `slug` VARCHAR(150) NOT NULL,
    `short_description` VARCHAR(255) DEFAULT NULL,
    `description` TEXT DEFAULT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `duration` INT DEFAULT NULL COMMENT 'Duration in minutes',
    `image` VARCHAR(255) DEFAULT NULL,
    `featured` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT DEFAULT 0,
    `status` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_slug` (`slug`),
    KEY `idx_category` (`category_id`),
    KEY `idx_featured` (`featured`),
    KEY `idx_status` (`status`),
    CONSTRAINT `fk_services_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample services
INSERT INTO `services` (`category_id`, `name`, `slug`, `short_description`, `description`, `price`, `duration`, `featured`, `sort_order`, `status`) VALUES
(1, 'Haircut & Styling', 'haircut-styling', 'Professional haircut with modern styling', 'Get a professional haircut tailored to your face shape and personal style. Our expert stylists will help you achieve the perfect look.', 35.00, 45, 1, 1, 1),
(1, 'Hair Coloring', 'hair-coloring', 'Full hair coloring with premium products', 'Transform your look with our professional hair coloring services. We use premium, ammonia-free products for vibrant, long-lasting color.', 85.00, 120, 1, 2, 1),
(1, 'Hair Treatment', 'hair-treatment', 'Deep conditioning and repair treatment', 'Restore your hair\'s health with our intensive treatment. Perfect for damaged, dry, or chemically treated hair.', 55.00, 60, 0, 3, 1),
(2, 'Classic Facial', 'classic-facial', 'Deep cleansing and hydrating facial', 'A comprehensive facial treatment that cleanses, exfoliates, and hydrates your skin for a radiant glow.', 65.00, 60, 1, 1, 1),
(2, 'Anti-Aging Facial', 'anti-aging-facial', 'Advanced anti-aging treatment', 'Combat signs of aging with our advanced facial treatment featuring premium serums and massage techniques.', 95.00, 75, 1, 2, 1),
(3, 'Party Makeup', 'party-makeup', 'Glamorous makeup for special events', 'Look stunning at your next event with our professional party makeup service. Includes consultation and touch-up kit.', 75.00, 60, 1, 1, 1),
(3, 'Bridal Makeup', 'bridal-makeup', 'Complete bridal makeup package', 'Your dream bridal look created by our expert makeup artists. Includes trial session and day-of application.', 250.00, 180, 1, 2, 1),
(4, 'Swedish Massage', 'swedish-massage', 'Relaxing full body massage', 'Experience ultimate relaxation with our Swedish massage. Perfect for stress relief and muscle tension.', 80.00, 60, 1, 1, 1),
(4, 'Hot Stone Therapy', 'hot-stone-therapy', 'Heated stone massage treatment', 'Deep relaxation therapy using smooth, heated stones placed on key points of your body.', 110.00, 90, 0, 2, 1),
(5, 'Manicure', 'manicure', 'Classic manicure with polish', 'Complete nail care including shaping, cuticle care, massage, and polish application.', 30.00, 45, 0, 1, 1),
(5, 'Gel Nails', 'gel-nails', 'Long-lasting gel nail application', 'Beautiful, chip-resistant gel nails that last up to 3 weeks.', 50.00, 60, 1, 2, 1),
(6, 'Bridal Package', 'bridal-package', 'Complete bridal beauty package', 'Everything you need for your special day: makeup, hair styling, manicure, pedicure, and facial.', 450.00, 300, 1, 1, 1);

-- ============================================
-- Customers Table
-- ============================================
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `first_name` VARCHAR(50) NOT NULL,
    `last_name` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `city` VARCHAR(50) DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `total_visits` INT DEFAULT 0,
    `total_spent` DECIMAL(10,2) DEFAULT 0.00,
    `status` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_email` (`email`),
    KEY `idx_phone` (`phone`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample customers
INSERT INTO `customers` (`first_name`, `last_name`, `email`, `phone`, `city`, `total_visits`, `total_spent`, `status`) VALUES
('Sarah', 'Johnson', 'sarah.j@email.com', '+1-555-0101', 'New York', 12, 845.00, 1),
('Emily', 'Davis', 'emily.d@email.com', '+1-555-0102', 'Los Angeles', 8, 560.00, 1),
('Michael', 'Brown', 'michael.b@email.com', '+1-555-0103', 'Chicago', 5, 275.00, 1),
('Jessica', 'Wilson', 'jessica.w@email.com', '+1-555-0104', 'Houston', 15, 1250.00, 1),
('Ashley', 'Martinez', 'ashley.m@email.com', '+1-555-0105', 'Phoenix', 3, 195.00, 1);

-- ============================================
-- Testimonials Table
-- ============================================
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `customer_name` VARCHAR(100) NOT NULL,
    `customer_title` VARCHAR(100) DEFAULT NULL,
    `customer_image` VARCHAR(255) DEFAULT NULL,
    `content` TEXT NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `featured` TINYINT(1) NOT NULL DEFAULT 0,
    `status` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_featured` (`featured`),
    KEY `idx_status` (`status`),
    KEY `idx_rating` (`rating`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample testimonials
INSERT INTO `testimonials` (`customer_name`, `customer_title`, `content`, `rating`, `featured`, `status`) VALUES
('Sarah Johnson', 'Regular Client', 'Absolutely love this place! The staff is incredibly professional and friendly. My hair has never looked better. Highly recommend their coloring services!', 5, 1, 1),
('Emily Davis', 'Bride', 'They did my bridal makeup and it was perfect! I felt like a princess on my wedding day. The team really understands what you want and delivers beyond expectations.', 5, 1, 1),
('Michael Brown', 'Business Professional', 'Great atmosphere and excellent service. I always leave feeling refreshed and looking sharp. The hot stone massage is a must-try!', 5, 1, 1),
('Jessica Wilson', 'Model', 'As a model, I need my skin and hair to be perfect. This salon never disappoints. Their anti-aging facial is amazing!', 5, 1, 1),
('Amanda Lee', 'Teacher', 'Found my go-to salon! Reasonable prices, amazing results, and the staff remembers your preferences. What more could you ask for?', 4, 0, 1);

-- ============================================
-- Gallery Table
-- ============================================
DROP TABLE IF EXISTS `gallery`;
CREATE TABLE `gallery` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(150) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `image` VARCHAR(255) NOT NULL,
    `category` VARCHAR(50) DEFAULT NULL,
    `sort_order` INT DEFAULT 0,
    `status` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_category` (`category`),
    KEY `idx_status` (`status`),
    KEY `idx_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample gallery items
INSERT INTO `gallery` (`title`, `description`, `image`, `category`, `sort_order`, `status`) VALUES
('Elegant Bridal Look', 'Beautiful bridal makeup and hairstyling', 'gallery-1.jpg', 'Bridal', 1, 1),
('Modern Hair Color', 'Trendy balayage hair coloring', 'gallery-2.jpg', 'Hair', 2, 1),
('Relaxing Spa Day', 'Luxurious spa treatment session', 'gallery-3.jpg', 'Spa', 3, 1),
('Creative Nail Art', 'Artistic nail design collection', 'gallery-4.jpg', 'Nails', 4, 1),
('Glam Party Makeup', 'Stunning party makeup transformation', 'gallery-5.jpg', 'Makeup', 5, 1),
('Hair Transformation', 'Before and after hair makeover', 'gallery-6.jpg', 'Hair', 6, 1),
('Facial Treatment', 'Rejuvenating facial therapy', 'gallery-7.jpg', 'Skin Care', 7, 1),
('Salon Interior', 'Our beautiful salon space', 'gallery-8.jpg', 'Salon', 8, 1);

-- ============================================
-- Contact Messages Table
-- ============================================
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `subject` VARCHAR(200) DEFAULT NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `is_replied` TINYINT(1) NOT NULL DEFAULT 0,
    `replied_at` DATETIME DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_is_read` (`is_read`),
    KEY `idx_email` (`email`),
    KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample contact messages
INSERT INTO `contact_messages` (`name`, `email`, `phone`, `subject`, `message`, `is_read`, `created_at`) VALUES
('Jennifer Smith', 'jennifer@email.com', '+1-555-0201', 'Appointment Inquiry', 'Hi, I would like to book an appointment for bridal makeup consultation. Please let me know your available slots for next week.', 0, NOW()),
('Robert Wilson', 'robert@email.com', '+1-555-0202', 'Service Question', 'Do you offer group packages for bachelorette parties? We are a group of 8 ladies looking for spa services.', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
('Linda Brown', 'linda@email.com', '+1-555-0203', 'Feedback', 'Just wanted to say thank you for the amazing service last week. My hair looks fantastic!', 1, DATE_SUB(NOW(), INTERVAL 5 DAY));

-- ============================================
-- Settings Table
-- ============================================
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT DEFAULT NULL,
    `setting_type` ENUM('text', 'textarea', 'image', 'boolean', 'json') DEFAULT 'text',
    `setting_group` VARCHAR(50) DEFAULT 'general',
    `description` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_setting_key` (`setting_key`),
    KEY `idx_setting_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`, `setting_group`, `description`) VALUES
('site_name', 'Glamour Parlour', 'text', 'general', 'Website name'),
('site_tagline', 'Your Beauty, Our Passion', 'text', 'general', 'Website tagline'),
('site_logo', 'logo.png', 'image', 'general', 'Website logo'),
('site_favicon', 'favicon.ico', 'image', 'general', 'Website favicon'),
('site_email', 'info@glamourparlour.com', 'text', 'contact', 'Contact email'),
('site_phone', '+1 (555) 123-4567', 'text', 'contact', 'Contact phone'),
('site_address', '123 Beauty Lane, Fashion District, New York, NY 10001', 'textarea', 'contact', 'Physical address'),
('working_hours', '{"monday":"9:00 AM - 8:00 PM","tuesday":"9:00 AM - 8:00 PM","wednesday":"9:00 AM - 8:00 PM","thursday":"9:00 AM - 8:00 PM","friday":"9:00 AM - 9:00 PM","saturday":"10:00 AM - 6:00 PM","sunday":"Closed"}', 'json', 'general', 'Working hours'),
('facebook_url', 'https://facebook.com/glamourparlour', 'text', 'social', 'Facebook page URL'),
('instagram_url', 'https://instagram.com/glamourparlour', 'text', 'social', 'Instagram page URL'),
('twitter_url', 'https://twitter.com/glamourparlour', 'text', 'social', 'Twitter page URL'),
('youtube_url', 'https://youtube.com/glamourparlour', 'text', 'social', 'YouTube channel URL'),
('meta_description', 'Glamour Parlour - Your premier destination for beauty and wellness services. Professional hair styling, makeup, spa treatments, and more.', 'textarea', 'seo', 'Meta description'),
('meta_keywords', 'salon, parlour, beauty, spa, hair styling, makeup, facial, massage, nail art, bridal makeup', 'textarea', 'seo', 'Meta keywords'),
('google_analytics', '', 'text', 'seo', 'Google Analytics ID'),
('currency_symbol', '$', 'text', 'general', 'Currency symbol'),
('booking_enabled', '1', 'boolean', 'booking', 'Enable online booking');

-- ============================================
-- Sessions Table (for authentication)
-- ============================================
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` TEXT DEFAULT NULL,
    `payload` TEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_user_id` (`user_id`),
    KEY `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Password Resets Table
-- ============================================
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
    `email` VARCHAR(100) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_email` (`email`),
    KEY `idx_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- End of Schema
-- ============================================
