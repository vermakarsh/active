/*
SQLyog Ultimate v12.4.1 (64 bit)
MySQL - 5.5.8-log : Database - publication
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`publication` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `publication`;

/*Table structure for table `book_chapters` */

DROP TABLE IF EXISTS `book_chapters`;

CREATE TABLE `book_chapters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `chapter_title` varchar(255) NOT NULL,
  `book_title` varchar(255) NOT NULL,
  `publisher_name` varchar(255) DEFAULT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `pub_month` varchar(20) DEFAULT NULL,
  `pub_year` int(4) DEFAULT NULL,
  `doi_url` varchar(255) DEFAULT NULL,
  `indexing` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `uid` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `book_chapters` */

insert  into `book_chapters`(`id`,`target_date`,`chapter_title`,`book_title`,`publisher_name`,`isbn`,`pub_month`,`pub_year`,`doi_url`,`indexing`,`created_at`,`uid`) values 
(1,'2025-10-15','dsfsd','sdfsfd','sdf','','sd',2025,'http://localhost/faculty/faculty-activities-main/home.php','Scopus','2025-10-06 21:45:54',5),
(2,'2025-10-15','dsfsd','sdfsfd','sdf','','sd',2025,'http://localhost/faculty/faculty-activities-main/home.php','Scopus','2025-10-06 21:46:25',5);

/*Table structure for table `books` */

DROP TABLE IF EXISTS `books`;

CREATE TABLE `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `publisher_name` varchar(255) NOT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `pub_month` varchar(20) DEFAULT NULL,
  `pub_year` year(4) DEFAULT NULL,
  `indexing` varchar(100) DEFAULT NULL,
  `doi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `uid` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `books` */

insert  into `books`(`id`,`target_date`,`title`,`publisher_name`,`isbn`,`pub_month`,`pub_year`,`indexing`,`doi`,`created_at`,`uid`) values 
(1,'2025-10-08','dgdfd','dfgdfg','3223','July',2027,'Scopus','0','2025-10-06 21:33:10',5),
(2,'2025-10-08','dgdfd','dfgdfg','3223','July',2027,'Scopus','0','2025-10-06 21:33:46',5);

/*Table structure for table `chair_records` */

DROP TABLE IF EXISTS `chair_records`;

CREATE TABLE `chair_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL,
  `event_title` varchar(500) NOT NULL,
  `host_institute` varchar(255) NOT NULL,
  `platform` varchar(255) DEFAULT NULL,
  `duration` varchar(100) NOT NULL,
  `mode` enum('Online','Offline','Hybrid') NOT NULL,
  `role` enum('Chair','Convening Chair') NOT NULL,
  `other` text,
  `uid` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `chair_records` */

insert  into `chair_records`(`id`,`category`,`event_title`,`host_institute`,`platform`,`duration`,`mode`,`role`,`other`,`uid`,`created_at`) values 
(1,'conf','gtjtj','ssipmt','plPlatform','07/10/2025 to 10/11/2025','Online','Chair','ok',5,'2025-10-07 19:54:06'),
(2,'conf','gtjtj','ssipmt','plPlatform','07/10/2025 to 10/11/2025','Online','Chair','ok',5,'2025-10-07 19:54:38');

/*Table structure for table `courses` */

DROP TABLE IF EXISTS `courses`;

CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `course_title` varchar(255) NOT NULL,
  `platform` varchar(255) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `other` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `uid` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `courses` */

/*Table structure for table `events` */

DROP TABLE IF EXISTS `events`;

CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `category` enum('Workshop','Seminar','Conference') NOT NULL,
  `title` varchar(500) NOT NULL,
  `host_institute` varchar(255) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `mode` enum('Online','Offline','Hybrid') NOT NULL,
  `role` enum('Participant','Keynote Speaker','Resource Person') NOT NULL,
  `other` text,
  `uid` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

/*Data for the table `events` */

insert  into `events`(`id`,`target_date`,`category`,`title`,`host_institute`,`duration`,`mode`,`role`,`other`,`uid`,`created_at`) values 
(1,'2025-10-07','Seminar','www','ssipmt','07/10/2025 to 10/11/2025','Online','Keynote Speaker','ok',5,'2025-10-07 19:43:46'),
(2,'2025-10-07','Seminar','www','ssipmt','07/10/2025 to 10/11/2025','Online','Keynote Speaker','ok',5,'2025-10-07 19:44:26'),
(3,'2025-10-31','Workshop','wrk','ssipmt','07/10/2025 to 10/11/2025','Online','Keynote Speaker','ok',5,'2025-10-25 11:52:28');

/*Table structure for table `faculty_activities` */

DROP TABLE IF EXISTS `faculty_activities`;

CREATE TABLE `faculty_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `activity_type` varchar(50) DEFAULT NULL,
  `entry` text,
  `status` varchar(20) DEFAULT 'Pending',
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `target_date` date DEFAULT NULL,
  `file_path` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=latin1;

/*Data for the table `faculty_activities` */

insert  into `faculty_activities`(`id`,`user_id`,`activity_type`,`entry`,`status`,`submitted_at`,`target_date`,`file_path`) values 
(5,5,'ugc','hgjhg','Pending','2025-08-11 19:57:43','2025-08-11',NULL),
(6,5,'conference','hggggh','Completed','2025-08-11 19:58:18','2025-08-30','uploads/5_6_2025-09-08_04-09-54.pdf'),
(7,5,'Design: patent','design hai','Communicated','2025-08-11 20:03:39','2025-08-11',NULL),
(8,5,'Online_Course_Development','NPTEL','Pending','2025-08-11 20:46:32','2025-08-19',NULL),
(9,5,'Online_Course_Development','NPTEL 2025','Pending','2025-08-11 20:56:31','2025-08-25',NULL),
(10,5,'Online_Course_Development','kkkk','Pending','2025-08-11 21:06:26','2025-08-25',NULL),
(11,5,'Guest_lecture_delivered_Invited_talk','Guest lecture delivered / Invited talk','Pending','2025-08-11 21:28:48','2025-08-11',NULL),
(12,5,'Academic_Award_Recognition_received','Academic Award / Recognition Received','Completed','2025-08-11 21:29:32','2025-08-25','uploads/5_12_2025-09-04_14-16-53.pdf'),
(13,5,'Research_project_sanctioned','Research project sanctioned (PI / Co-PI)','Pending','2025-08-11 21:30:44','2025-08-27',NULL),
(14,5,'Consultancy_Other_work','Consultancy / Other work','Pending','2025-08-11 21:31:32','2025-09-04',NULL),
(15,5,'Organising_FDP_Workshop_Seminar','Organising FDP / Workshop / Seminar','Completed','2025-08-11 21:56:20','2025-08-12','uploads/5_15_2025-09-04_14-08-12.pdf'),
(16,5,'Journal_Reviewer_Editorial_board_contribution','Journal Reviewer / Editorial board contribution','Pending','2025-08-11 21:56:53','2025-09-05',NULL),
(17,5,'No_of_PG_students_guided','No. of PG students guided11','Pending','2025-08-11 21:57:17','2025-08-12',NULL),
(18,5,'No_of_PG_students_guiding','No. of PG students guiding\r\n12','Pending','2025-08-11 21:57:44','2025-08-19',NULL),
(19,5,'No_of_PhD_Scholar_guided','No. of PhD Scolar guided1','Pending','2025-08-11 21:58:22','2025-08-26',NULL),
(20,5,'No_of_PhD_Scholar_guiding','No. of PhD Scolar guiding2','Pending','2025-08-11 21:58:22','2025-08-28',NULL),
(21,6,'ugc','asjhdsag','Acceptance','2025-08-12 10:16:08','2025-09-12',NULL),
(22,6,'Design: patent','hjhkhui','Acceptance','2025-08-12 10:16:08','2025-08-16',NULL),
(23,6,'Online_Course_Development','cvbcvn','Pending','2025-08-12 10:18:38','2025-08-30',NULL),
(24,6,'Online_Course_Development','fgfdg','Completed','2025-08-12 10:18:56','2025-08-12',NULL),
(25,5,'Online_Course_Development','NPTEL 2025','Pending','2025-09-01 09:32:59','2025-09-01',NULL),
(26,5,'chapters','nkd Book Chapters','Completed','2025-09-01 09:54:12','2025-09-10','uploads/5_26_2025-09-04_14-18-00.pdf'),
(27,5,'Online_Course_Development','nmynptel2220','Pending','2025-09-01 10:16:05','2025-09-01','uploads/occ/5_2025-09-01_04-46-05.pdf'),
(28,5,'Online_Course_Development','JAVA NPTEL2025','Completed','2025-09-01 11:08:17','2025-08-14','uploads/5_28_2025-09-04_14-08-41.pdf'),
(29,5,'Online_Course_Development','NP 111','Pending','2025-09-01 12:09:56','2025-09-01','uploads/5_2025-09-01_06-39-56.pdf'),
(30,5,'Online_Course_Development','np000','Pending','2025-09-01 12:10:47','2025-09-01','uploads/5_2025-09-01_06-40-47.pdf'),
(31,7,'Online_Certificate_Course','swayam','Completed','2025-09-03 12:16:38','2025-09-17','uploads/7_31_2025-09-08_06-09-43.pdf'),
(32,7,'Online_Course_Development','nptel','Pending','2025-09-03 12:16:38','2025-09-30',''),
(33,7,'scopus','ffsfs','Pending','2025-09-03 12:21:23','2025-09-01',NULL),
(34,5,'Online_Course_Development','ALERT2026','Pending','2025-09-04 12:25:12','2025-09-04','uploads/5_2025-09-04_06-55-12.pdf'),
(35,5,'Member Board of Studies','CSVTU Bhilai Syllabus BOS','Pending','2025-09-04 20:02:27',NULL,NULL),
(36,5,'Member Board of Studies','gdfgfdgd','Pending','2025-09-04 20:04:11',NULL,NULL),
(37,5,'Member Board of Studies','jjjjjghgfhfhg nnn','Pending','2025-09-04 20:05:07','2025-09-04',NULL),
(38,5,'Convening Sessions','ATAL FDP','Pending','2025-09-04 20:09:30','2025-09-04',NULL),
(39,7,'Online_Certificate_Course','moocs','Completed','2025-09-08 09:23:03','2025-09-02','uploads/7_39_2025-09-08_06-09-03.pdf'),
(40,5,'Online_Course_Development','My Online Certificate','Pending','2025-09-08 09:40:44','2025-09-30',''),
(41,5,'Miscellaneous','my Miscellaneous','Pending','2025-09-08 10:36:32','2025-09-08',NULL);

/*Table structure for table `faculty_users` */

DROP TABLE IF EXISTS `faculty_users`;

CREATE TABLE `faculty_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

/*Data for the table `faculty_users` */

insert  into `faculty_users`(`id`,`name`,`email`,`department`,`password`) values 
(5,'NARENDRA KUMAR DEWANGAN','narendra.d@ssipmt.com','Comp. Sci. & Engg.(AI)','123456'),
(6,'Dr. naveen jain','n.jain@ssipmt.com','Mech. Engg.','naveenjain@123'),
(7,'Shraddha Taunk','s.taunk@ssipmt.com','Comp. Sci. & Engg.(AI)','Shraddha@1234'),
(8,'xyz','xyz@ssipmt.com','Comp. Sci. & Engg.(AI)','123456'),
(9,'Garv','garv.choure2023@ssipmt.com','Comp. Sci. & Engg.(Data Science)','garvgarv11'),
(10,'Anamay Bahuguna','anamay.bahuguna2023@ssipmt.com','Comp. Sci. & Engg.','@namayB123'),
(11,'Karsh Verma','karsh.verma2023@ssipmt.com','Comp. Sci. & Engg.','karsh123');

/*Table structure for table `fdp_records` */

DROP TABLE IF EXISTS `fdp_records`;

CREATE TABLE `fdp_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `fdp_title` varchar(255) NOT NULL,
  `organiser` varchar(255) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `platform` varchar(255) DEFAULT NULL,
  `mode` enum('Online','Offline','Hybrid') NOT NULL,
  `other` text,
  `uid` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `fdp_records` */

insert  into `fdp_records`(`id`,`target_date`,`fdp_title`,`organiser`,`duration`,`platform`,`mode`,`other`,`uid`,`created_at`) values 
(1,'2025-10-07','fdp','gssg','07/10/2025 to 10/11/2025','plPlatform','Online','sbdh',5,'2025-10-07 19:29:39'),
(2,'2025-10-07','fdp','gssg','07/10/2025 to 10/11/2025','plPlatform','Online','sbdh',5,'2025-10-07 19:34:44');

/*Table structure for table `patents` */

DROP TABLE IF EXISTS `patents`;

CREATE TABLE `patents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target_date` date DEFAULT NULL,
  `invention_title` varchar(500) NOT NULL,
  `application_number` varchar(100) NOT NULL,
  `filing_date` date NOT NULL,
  `publication_date` date DEFAULT NULL,
  `patent_category` enum('Utility','Grant','Design') NOT NULL,
  `country` varchar(100) NOT NULL,
  `other` text,
  `uid` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `patents` */

insert  into `patents`(`id`,`target_date`,`invention_title`,`application_number`,`filing_date`,`publication_date`,`patent_category`,`country`,`other`,`uid`,`created_at`) values 
(1,'2025-10-08','ERP','22ee33','2025-10-22','2025-10-10','Utility','India','sdfs',5,'2025-10-07 19:35:23'),
(2,'2025-10-08','ERP','22ee33','2025-10-22','2025-10-10','Utility','India','sdfs',5,'2025-10-07 19:35:55');

/*Table structure for table `research_papers` */

DROP TABLE IF EXISTS `research_papers`;

CREATE TABLE `research_papers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jtype` varchar(100) DEFAULT NULL,
  `target_date` date DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `journal_name` varchar(150) NOT NULL,
  `publisher_name` varchar(150) NOT NULL,
  `issn` varchar(50) DEFAULT NULL,
  `volume` varchar(20) DEFAULT NULL,
  `issue` varchar(20) DEFAULT NULL,
  `pages` varchar(30) DEFAULT NULL,
  `pub_month` varchar(30) DEFAULT NULL,
  `pub_year` year(4) DEFAULT NULL,
  `doi` varchar(255) DEFAULT NULL,
  `author_first` tinyint(1) DEFAULT '0',
  `author_other` tinyint(1) DEFAULT '0',
  `author_corresponding` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `uid` bigint(20) DEFAULT NULL,
  `is_completed` enum('Completed','Pending') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

/*Data for the table `research_papers` */

insert  into `research_papers`(`id`,`jtype`,`target_date`,`title`,`journal_name`,`publisher_name`,`issn`,`volume`,`issue`,`pages`,`pub_month`,`pub_year`,`doi`,`author_first`,`author_other`,`author_corresponding`,`created_at`,`uid`,`is_completed`) values 
(1,'Scopus','0000-00-00','b','c','d','3333','12','3','123','July',2025,'0',0,0,0,'2025-10-06 20:59:52',5,NULL),
(2,'Scopus','0000-00-00','bbb','cccc','dddd','3333','12','3','123','July',2025,'0',0,0,0,'2025-10-06 21:01:05',5,NULL),
(3,'SCI','0000-00-00','hgjjghj','ghjghj','gjghj','','12','3','123','July',2026,'0',1,0,1,'2025-10-06 21:07:10',5,NULL),
(4,'UGC Care','2025-10-06','sfdfsdhdfh','sdsdfsd','dfs','3333','12','3','123','July',2027,'0',1,0,1,'2025-10-06 21:10:13',5,NULL),
(5,'UGC Care','2025-10-06','sfdfsdhdfh','sdsdfsd','dfs','3333','12','3','123','July',2027,'0',1,0,1,'2025-10-06 21:11:45',5,NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
