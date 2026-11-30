-- CodeStorm Pulse — XAMPP MySQL Database Schema & Seed Data
-- Import this file in phpMyAdmin (http://localhost/phpmyadmin) -> Import -> Choose File -> Go

CREATE DATABASE IF NOT EXISTS `codestorm_pulse`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `codestorm_pulse`;

-- Users table for Gmail Login & Register
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_uid` VARCHAR(64) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `monthly_budget` DECIMAL(12,2) NOT NULL DEFAULT 15000.00,
  `savings_goal` DECIMAL(12,2) NOT NULL DEFAULT 3000.00,
  `saved_so_far` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `budget_configured` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_uid` (`user_uid`),
  UNIQUE KEY `uniq_user_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Expenses table per user
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `expense_uid` VARCHAR(64) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Food & Dining',
  `type` VARCHAR(32) NOT NULL DEFAULT 'Want',
  `expense_date` DATE NOT NULL,
  `note` VARCHAR(255) DEFAULT '',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_expense_uid` (`expense_uid`),
  KEY `idx_expenses_user` (`user_id`),
  CONSTRAINT `fk_expenses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Daily savings logs table ("Save for Today" deductions from savings_goal)
CREATE TABLE IF NOT EXISTS `savings_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `log_uid` VARCHAR(64) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `log_date` DATE NOT NULL,
  `log_time` VARCHAR(32) NOT NULL,
  `remaining_goal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_log_uid` (`log_uid`),
  KEY `idx_savings_user` (`user_id`),
  CONSTRAINT `fk_savings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default Demo Student Account (Email: alex@gmail.com | Password: codestorm123)
INSERT INTO `users` (`id`, `user_uid`, `name`, `email`, `password_hash`, `monthly_budget`, `savings_goal`, `saved_so_far`, `budget_configured`)
VALUES (
  1,
  'usr_demo',
  'Alex (CodeStorm)',
  'alex@gmail.com',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  15000.00,
  3000.00,
  0.00,
  1
)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `monthly_budget` = VALUES(`monthly_budget`);

-- Sample Expenses for Demo Account
INSERT INTO `expenses` (`expense_uid`, `user_id`, `title`, `amount`, `category`, `type`, `expense_date`, `note`) VALUES
('exp_1', 1, 'Campus Canteen Lunch & Coffee', 280.00, 'Food & Dining', 'Want', '2026-11-29', 'Daily iced coffee + lunch combo'),
('exp_2', 1, 'Metro & Auto Commute Pass', 1200.00, 'Transport', 'Need', '2026-11-28', 'Monthly student transit recharge'),
('exp_3', 1, 'Hostel Wi-Fi & Mobile Data', 699.00, 'Utilities & Subs', 'Need', '2026-11-26', '5G unlimited pack'),
('exp_4', 1, 'Late Night Food Delivery', 650.00, 'Food & Dining', 'Impulse', '2026-11-25', 'Ordered pizza at 1 AM while coding'),
('exp_5', 1, 'Data Structures Lab Manual & Printouts', 420.00, 'Academics', 'Need', '2026-11-24', 'Semester practical record'),
('exp_6', 1, 'Streaming & Music Bundle', 299.00, 'Utilities & Subs', 'Want', '2026-11-22', 'Student plan'),
('exp_7', 1, 'Weekend Gaming Cafe & Snacks', 950.00, 'Entertainment', 'Impulse', '2026-11-20', '4 hours with friends'),
('exp_8', 1, 'Groceries & Fruits', 1150.00, 'Food & Dining', 'Need', '2026-11-18', 'Weekly essentials'),
('exp_9', 1, 'Sneakers Flash Sale', 2499.00, 'Shopping', 'Impulse', '2026-11-15', 'Bought during midnight sale'),
('exp_10', 1, 'Hackathon Cloud Credits & Domain', 850.00, 'Academics', 'Want', '2026-11-12', 'Project prototype hosting')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);
