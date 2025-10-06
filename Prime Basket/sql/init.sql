-- SQL init for Prime Basket - Comprehensive Database Schema
-- Create database and all necessary tables
CREATE DATABASE IF NOT EXISTS `prime_basket` DEFAULT CHARACTER SET = 'utf8mb4' COLLATE = 'utf8mb4_unicode_ci';
USE `prime_basket`;

-- Users table for account management
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `status` ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
  `last_login` DATETIME NULL,
  `login_count` INT UNSIGNED DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Login logs table for tracking all login attempts
CREATE TABLE IF NOT EXISTS `login_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `timestamp` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_id` INT UNSIGNED NULL,
  `email` VARCHAR(255) NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `user_agent` TEXT,
  `login_status` ENUM('success', 'failed', 'blocked') NOT NULL,
  `failure_reason` VARCHAR(255) NULL,
  `remember_me` BOOLEAN DEFAULT FALSE,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_email` (`email`),
  KEY `idx_timestamp` (`timestamp`),
  KEY `idx_login_status` (`login_status`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Remember tokens table for persistent login
CREATE TABLE IF NOT EXISTS `remember_tokens` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `token_hash` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` DATETIME NOT NULL,
  `last_used` DATETIME NULL,
  `is_active` BOOLEAN DEFAULT TRUE,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_expires_at` (`expires_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Events table for system events and activities
CREATE TABLE IF NOT EXISTS `events` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `timestamp` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `event_type` ENUM('user_registration', 'user_login', 'user_logout', 'password_change', 'account_update', 'system_event', 'admin_action') NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `details` TEXT,
  `user_id` INT UNSIGNED NULL,
  `ip_address` VARCHAR(45) NULL,
  `severity` ENUM('low', 'medium', 'high', 'critical') DEFAULT 'low',
  PRIMARY KEY (`id`),
  KEY `idx_event_type` (`event_type`),
  KEY `idx_timestamp` (`timestamp`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_severity` (`severity`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Account creation logs table for detailed registration tracking
CREATE TABLE IF NOT EXISTS `account_creation_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `timestamp` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `user_agent` TEXT,
  `registration_method` ENUM('web_form', 'api', 'admin') DEFAULT 'web_form',
  `status` ENUM('success', 'failed', 'pending') DEFAULT 'success',
  `failure_reason` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_email` (`email`),
  KEY `idx_timestamp` (`timestamp`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data for events table
INSERT INTO `events` (`event_type`, `title`, `details`, `severity`) VALUES
('system_event', 'Database initialized', 'Prime Basket database schema created successfully', 'medium'),
('system_event', 'Stock arrival - Milk', 'Fresh milk shipment arrived in aisle 2.', 'low'),
('system_event', 'Promo - 10% off', 'Limited time offer on select beverages.', 'low'),
('system_event', 'Maintenance', 'Site maintenance scheduled tonight.', 'medium'),
('system_event', 'New product - Yogurt', 'Organic yogurt now available.', 'low'),
('system_event', 'Holiday hours', 'Special opening hours for the holiday.', 'low');

-- Create indexes for better performance
CREATE INDEX `idx_users_status` ON `users` (`status`);
CREATE INDEX `idx_users_last_login` ON `users` (`last_login`);
CREATE INDEX `idx_login_logs_ip` ON `login_logs` (`ip_address`);
CREATE INDEX `idx_events_user_timestamp` ON `events` (`user_id`, `timestamp`);