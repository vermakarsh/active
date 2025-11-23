-- SSIPMT Faculty Research Activity Management System Database Schema
-- Database: publication
-- Created for: Modern Faculty Activity Tracking System

-- ===========================================
-- Create Database (if not exists)
-- ===========================================
CREATE DATABASE IF NOT EXISTS `publication` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `publication`;

-- ===========================================
-- Table 1: Faculty Users
-- ===========================================
CREATE TABLE `faculty_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `department` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('faculty','admin') DEFAULT 'faculty',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_email` (`email`),
  INDEX `idx_department` (`department`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- Table 2: Faculty Activities (Main Activity Tracking)
-- ===========================================
CREATE TABLE `faculty_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `activity_type` varchar(100) NOT NULL,
  `entry` text NOT NULL,
  `target_date` date DEFAULT NULL,
  `status` enum('Pending','Communicated','Acceptance','Completed','Rejected',) DEFAULT 'Pending',
  `file_path` varchar(500) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_activity` (`user_id`, `activity_type`),
  INDEX `idx_status` (`status`),
  INDEX `idx_target_date` (`target_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- Table 3: Teaching and Learning Activities
-- ===========================================
CREATE TABLE `teaching_learning_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `activity_type` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `completion_date` date DEFAULT NULL,
  `certificate_file` varchar(500) DEFAULT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_teaching` (`user_id`, `activity_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- Table 4: Professional Development Activities
-- ===========================================
CREATE TABLE `professional_development` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `activity_type` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `completion_date` date DEFAULT NULL,
  `certificate_file` varchar(500) DEFAULT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_pd` (`user_id`, `activity_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- Table 5: Leadership and Administrative Activities
-- ===========================================
CREATE TABLE `leadership_admin_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `activity_type` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('Pending','Active','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_leadership` (`user_id`, `activity_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- Table 6: BOS (Board of Studies) Activities
-- ===========================================
CREATE TABLE `bos_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `activity_type` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `meeting_date` date DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `status` enum('Pending','Attended','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_bos` (`user_id`, `activity_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- Table 7: Convening Sessions Activities
-- ===========================================
CREATE TABLE `convening_sessions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `session_type` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `session_date` date DEFAULT NULL,
  `participants_count` int DEFAULT NULL,
  `status` enum('Planned','Conducted','Completed') DEFAULT 'Planned',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_sessions` (`user_id`, `session_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- Table 8: Miscellaneous Activities
-- ===========================================
CREATE TABLE `miscellaneous_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `activity_type` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `activity_date` date DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_misc` (`user_id`, `activity_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- Table 9: File Uploads (Central file management)
-- ===========================================
CREATE TABLE `file_uploads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `activity_id` int(11) DEFAULT NULL,
  `table_name` varchar(100) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` int DEFAULT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `upload_date` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_files` (`user_id`, `table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- Table 10: Activity Settings/Configuration
-- ===========================================
CREATE TABLE `activity_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL UNIQUE,
  `setting_value` text,
  `description` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- Insert Default Admin User
-- ===========================================
INSERT INTO `faculty_users` (`name`, `email`, `department`, `password`, `role`, `status`) 
VALUES ('IQAC Admin', 'iqac@ssipmt.com', 'Administration', 'myadmin123', 'admin', 'active');

-- ===========================================
-- Insert Default Activity Types Configuration
-- ===========================================
INSERT INTO `activity_settings` (`setting_key`, `setting_value`, `description`) VALUES
('research_activity_types', 'ugc,scopus,sci,conference,fdp,books,chapters,patent', 'Available research activity types'),
('teaching_activity_types', 'ocd,occ', 'Teaching and learning activity types'),
('departments', 'Comp. Sci. & Engg.(AI),AIML,Civil Engg.,Comp. Sci. & Engg.,Comp. Sci. & Engg.(Data Science),ET&T,IT,Mech. Engg.,First Year,MBA', 'Available departments'),
('status_types', 'Pending,Communicated,Acceptance,Completed,Rejected', 'Available status types for activities');

-- ===========================================
-- Create Views for Easy Reporting
-- ===========================================

-- View: Complete Faculty Activity Report
CREATE VIEW `v_faculty_activity_report` AS
SELECT 
    fa.id,
    fu.name as faculty_name,
    fu.email,
    fu.department,
    fa.activity_type,
    fa.entry,
    fa.target_date,
    fa.status,
    fa.file_path,
    fa.created_at,
    fa.updated_at
FROM faculty_activities fa
JOIN faculty_users fu ON fa.user_id = fu.id
WHERE fu.status = 'active';

-- View: Activity Summary by Department
CREATE VIEW `v_department_activity_summary` AS
SELECT 
    fu.department,
    fa.activity_type,
    fa.status,
    COUNT(*) as activity_count
FROM faculty_activities fa
JOIN faculty_users fu ON fa.user_id = fu.id
WHERE fu.status = 'active'
GROUP BY fu.department, fa.activity_type, fa.status;

-- ===========================================
-- Indexes for Performance Optimization
-- ===========================================
CREATE INDEX `idx_activity_date_status` ON `faculty_activities` (`target_date`, `status`);
CREATE INDEX `idx_user_created` ON `faculty_activities` (`user_id`, `created_at`);
CREATE INDEX `idx_department_activity` ON `faculty_users` (`department`);

-- ===========================================
-- End of Database Schema
-- ===========================================