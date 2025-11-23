-- Create the missing fdp_records table for Faculty Development Programs
-- This matches the structure expected by save_fdp.php

USE `publication`;

CREATE TABLE `fdp_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `fdp_title` varchar(255) NOT NULL,
  `organiser` varchar(255) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `platform` varchar(255) DEFAULT NULL,
  `mode` varchar(50) NOT NULL,
  `other` text DEFAULT NULL,
  `uid` int(11) NOT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`uid`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_fdp` (`uid`),
  INDEX `idx_status` (`status`),
  INDEX `idx_target_date` (`target_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;