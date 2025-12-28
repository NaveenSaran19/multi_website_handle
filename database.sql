-- ============================================
-- Multi-Website Management System Database
-- ============================================

CREATE DATABASE IF NOT EXISTS `multi_website_manager` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `multi_website_manager`;

-- ============================================
-- 1. ADMINS TABLE
-- ============================================
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin (password: admin123)
INSERT INTO `admins` (`username`, `email`, `password`, `full_name`, `status`) VALUES
('admin', 'admin@example.com', '$2y$12$M/5cuR1RFiqXe/8Yf19GQexobna6s4rAJBTacgggwlq4G2jTKkmiy', 'System Administrator', 'active');

-- ============================================
-- 2. WEBSITES TABLE
-- ============================================
CREATE TABLE `websites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `website_name` varchar(200) NOT NULL,
  `base_url` varchar(255) NOT NULL,
  `website_type` enum('normal','ecommerce') DEFAULT 'normal',
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `meta_keywords` text,
  `status` enum('enabled','disabled') DEFAULT 'enabled',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `base_url` (`base_url`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample websites
INSERT INTO `websites` (`website_name`, `base_url`, `website_type`, `meta_title`, `meta_description`, `status`) VALUES
('Tech Store', 'site1.local', 'ecommerce', 'Tech Store - Electronics & Gadgets', 'Best electronics and gadgets online', 'enabled'),
('Service Hub', 'site2.local', 'normal', 'Service Hub - Professional Services', 'Quality professional services', 'enabled');

-- ============================================
-- 3. CATEGORIES TABLE
-- ============================================
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `website_id` int(11) NOT NULL,
  `category_name` varchar(200) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category_image` varchar(255) DEFAULT NULL,
  `category_icon` varchar(255) DEFAULT NULL,
  `description` text,
  `whatsapp_message_override` text,
  `display_order` int(11) DEFAULT '0',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `website_id` (`website_id`),
  KEY `slug` (`slug`),
  CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample categories
INSERT INTO `categories` (`website_id`, `category_name`, `slug`, `description`, `display_order`, `status`) VALUES
(1, 'Mobile Phones', 'mobile', 'Latest smartphones and accessories', 1, 'active'),
(1, 'Electronics', 'electronics', 'Electronic gadgets and devices', 2, 'active'),
(2, 'Web Development', 'services', 'Professional web development services', 1, 'active');

-- ============================================
-- 4. PAGES TABLE
-- ============================================
CREATE TABLE `pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `website_id` int(11) NOT NULL,
  `page_title` varchar(255) NOT NULL,
  `page_slug` varchar(255) NOT NULL,
  `page_content` longtext,
  `is_index` tinyint(1) DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `meta_keywords` text,
  `status` enum('published','draft') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `website_id` (`website_id`),
  KEY `page_slug` (`page_slug`),
  CONSTRAINT `pages_ibfk_1` FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample index pages
INSERT INTO `pages` (`website_id`, `page_title`, `page_slug`, `page_content`, `is_index`, `status`) VALUES
(1, 'Home', 'index', '<h1>Welcome to Tech Store</h1><p>Your one-stop shop for electronics</p>', 1, 'published'),
(2, 'Home', 'index', '<h1>Welcome to Service Hub</h1><p>Professional services at your fingertips</p>', 1, 'published');

-- ============================================
-- 5. PRODUCTS TABLE
-- ============================================
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `website_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT '0.00',
  `product_image` varchar(255) DEFAULT NULL,
  `description` text,
  `short_description` varchar(500) DEFAULT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `stock_status` enum('in_stock','out_of_stock') DEFAULT 'in_stock',
  `display_order` int(11) DEFAULT '0',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `website_id` (`website_id`),
  KEY `category_id` (`category_id`),
  KEY `slug` (`slug`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`) ON DELETE CASCADE,
  CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample products
INSERT INTO `products` (`website_id`, `category_id`, `product_name`, `slug`, `price`, `description`, `short_description`, `stock_status`, `status`) VALUES
(1, 1, 'iPhone 15 Pro', 'iphone-15', 999.99, 'Latest iPhone with advanced features', 'Premium smartphone', 'in_stock', 'active'),
(1, 1, 'Samsung Galaxy S24', 'samsung-galaxy-s24', 899.99, 'Flagship Samsung smartphone', 'Android flagship', 'in_stock', 'active');

-- ============================================
-- 6. ORDERS TABLE
-- ============================================
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `website_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `customer_name` varchar(200) DEFAULT NULL,
  `customer_phone` varchar(50) DEFAULT NULL,
  `customer_email` varchar(150) DEFAULT NULL,
  `order_message` text,
  `whatsapp_sent` tinyint(1) DEFAULT '0',
  `order_status` enum('pending','contacted','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `website_id` (`website_id`),
  KEY `product_id` (`product_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. WHATSAPP SETTINGS TABLE
-- ============================================
CREATE TABLE `whatsapp_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `website_id` int(11) NOT NULL,
  `whatsapp_number` varchar(20) NOT NULL,
  `default_message` text,
  `enable_whatsapp` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `website_id` (`website_id`),
  CONSTRAINT `whatsapp_settings_ibfk_1` FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample WhatsApp settings
INSERT INTO `whatsapp_settings` (`website_id`, `whatsapp_number`, `default_message`, `enable_whatsapp`) VALUES
(1, '1234567890', 'Hello Admin,\nI want to order:\nWebsite: {website}\nCategory: {category}\nProduct: {product}\nPrice: {price}', 1),
(2, '0987654321', 'Hello,\nI am interested in:\nWebsite: {website}\nService: {category}', 1);

-- ============================================
-- 8. NOTIFICATIONS TABLE
-- ============================================
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `website_id` int(11) DEFAULT NULL,
  `notification_type` enum('order','enquiry','system') DEFAULT 'system',
  `title` varchar(255) NOT NULL,
  `message` text,
  `related_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `website_id` (`website_id`),
  KEY `is_read` (`is_read`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 9. ENQUIRIES TABLE
-- ============================================
CREATE TABLE `enquiries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `website_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text,
  `status` enum('new','read','replied','closed') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `website_id` (`website_id`),
  CONSTRAINT `enquiries_ibfk_1` FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 10. SETTINGS TABLE (GLOBAL)
-- ============================================
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `setting_type` varchar(50) DEFAULT 'text',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Global settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`) VALUES
('admin_email', 'admin@example.com', 'text'),
('system_name', 'Multi-Website Manager', 'text'),
('timezone', 'Asia/Kolkata', 'text');

-- ============================================
-- END OF DATABASE SCHEMA
-- ============================================
