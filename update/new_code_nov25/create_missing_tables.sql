-- Create all missing tables for SSIPMT Faculty Activity System
-- Based on the PHP files that reference these tables

USE `publication`;

-- 1. Research Papers Table (used by submit.php)
CREATE TABLE IF NOT EXISTS `research_papers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `jtype` varchar(50) NOT NULL,
  `title` varchar(500) NOT NULL,
  `journal_name` varchar(255) NOT NULL,
  `publisher_name` varchar(255) DEFAULT NULL,
  `issn` varchar(50) DEFAULT NULL,
  `volume` varchar(20) DEFAULT NULL,
  `issue` varchar(20) DEFAULT NULL,
  `pages` varchar(50) DEFAULT NULL,
  `pub_month` varchar(20) DEFAULT NULL,
  `pub_year` year DEFAULT NULL,
  `doi` varchar(255) DEFAULT NULL,
  `author_first` tinyint(1) DEFAULT 0,
  `author_other` tinyint(1) DEFAULT 0,
  `author_corresponding` tinyint(1) DEFAULT 0,
  `uid` int(11) NOT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`uid`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_papers` (`uid`),
  INDEX `idx_jtype` (`jtype`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Books Table (used by save_book.php)
CREATE TABLE IF NOT EXISTS `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL,
  `target_date` date DEFAULT NULL,
  `publisher_name` varchar(255) NOT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `pub_month` varchar(20) DEFAULT NULL,
  `pub_year` year DEFAULT NULL,
  `indexing` varchar(100) DEFAULT NULL,
  `doi` varchar(255) DEFAULT NULL,
  `uid` int(11) NOT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`uid`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_books` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Book Chapters Table (used by save_book_chapter.php)
CREATE TABLE IF NOT EXISTS `book_chapters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `chapter_title` varchar(500) NOT NULL,
  `book_title` varchar(500) NOT NULL,
  `publisher_name` varchar(255) NOT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `chapter_pages` varchar(50) DEFAULT NULL,
  `pub_month` varchar(20) DEFAULT NULL,
  `pub_year` year DEFAULT NULL,
  `indexing` varchar(100) DEFAULT NULL,
  `doi` varchar(255) DEFAULT NULL,
  `uid` int(11) NOT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`uid`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_chapters` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Chair Records Table (used by save_chair.php)
CREATE TABLE IF NOT EXISTS `chair_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL,
  `event_title` varchar(500) NOT NULL,
  `host_institute` varchar(255) NOT NULL,
  `platform` varchar(255) DEFAULT NULL,
  `duration` varchar(100) NOT NULL,
  `mode` varchar(50) NOT NULL,
  `role` varchar(100) NOT NULL,
  `other` text DEFAULT NULL,
  `uid` int(11) NOT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`uid`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_chair` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Courses Table (used by save_course.php)
CREATE TABLE IF NOT EXISTS `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `course_title` varchar(500) NOT NULL,
  `platform` varchar(255) DEFAULT NULL,
  `duration` varchar(100) NOT NULL,
  `other` text DEFAULT NULL,
  `uid` int(11) NOT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`uid`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_courses` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Events Table (used by save_event.php)
CREATE TABLE IF NOT EXISTS `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `category` varchar(100) NOT NULL,
  `title` varchar(500) NOT NULL,
  `host_institute` varchar(255) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `mode` varchar(50) NOT NULL,
  `role` varchar(100) NOT NULL,
  `other` text DEFAULT NULL,
  `uid` int(11) NOT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`uid`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_events` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. FDP Records Table (used by save_fdp.php)
CREATE TABLE IF NOT EXISTS `fdp_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `fdp_title` varchar(500) NOT NULL,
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
  INDEX `idx_user_fdp` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Patents Table (used by save_patent.php)
CREATE TABLE IF NOT EXISTS `patents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `invention_title` varchar(500) NOT NULL,
  `application_number` varchar(100) DEFAULT NULL,
  `filing_date` date DEFAULT NULL,
  `publication_date` date DEFAULT NULL,
  `patent_category` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `other` text DEFAULT NULL,
  `uid` int(11) NOT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`uid`) REFERENCES `faculty_users`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_patents` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;