-- ============================================================
-- SCHOOL WEBSITE DATABASE  v1.0
-- Import into phpMyAdmin or run: mysql -u root school_website < school_website.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS `school_website` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `school_website`;

-- ── SETTINGS ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
  ('SchoolName',       'My School'),
  ('LogoURL',          ''),
  ('PrimaryColor',     '#1a73e8'),
  ('SecondaryColor',   '#0d47a1'),
  ('Phone',            '+1 000 000 0000'),
  ('Email',            'info@school.edu'),
  ('Address',          '123 School St'),
  ('AdminPassword',    'admin123'),
  ('FooterText',       '© My School. All rights reserved.'),
  ('FacebookURL',      ''),
  ('TwitterURL',       ''),
  ('InstagramURL',     ''),
  ('YouTubeURL',       ''),
  ('AdmissionFormURL', ''),
  ('Font',             'Segoe UI'),
  ('Pattern',          'none'),
  ('VisitCount',       '0')
ON DUPLICATE KEY UPDATE `setting_key` = `setting_key`;

-- ── ADMIN SESSIONS ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admin_sessions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `token` VARCHAR(64) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `expires_at` TIMESTAMP DEFAULT (CURRENT_TIMESTAMP + INTERVAL 8 HOUR)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── HOMEPAGE CONTENT ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS `homepage_content` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `section` VARCHAR(100) NOT NULL UNIQUE,
  `title` VARCHAR(255) DEFAULT '',
  `description` TEXT DEFAULT '',
  `image_url` TEXT DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `homepage_content` (`section`, `title`, `description`, `image_url`) VALUES
  ('hero',    'Welcome to Our School', 'Excellence in Education, Character & Innovation', ''),
  ('about',   'About Us',    'We are a premier school dedicated to holistic education.', ''),
  ('mission', 'Our Mission', 'Nurturing future leaders with knowledge, skills and values.', '')
ON DUPLICATE KEY UPDATE `section` = `section`;

-- ── ABOUT CONTENT ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `about_content` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `key_name` VARCHAR(100) NOT NULL UNIQUE,
  `title` VARCHAR(255) DEFAULT '',
  `content` TEXT DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `about_content` (`key_name`, `title`, `content`) VALUES
  ('aim',         'Our Aim',         'To provide quality holistic education.'),
  ('vision',      'Our Vision',      'A world-class school nurturing future leaders.'),
  ('methodology', 'Our Methodology', 'We use the Montessori approach combined with modern pedagogy.')
ON DUPLICATE KEY UPDATE `key_name` = `key_name`;

-- ── ACADEMIC LEVELS ────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `academic_levels` (
  `id` VARCHAR(50) PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT '',
  `image_url` TEXT DEFAULT '',
  `sort_order` INT DEFAULT 99
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `academic_levels` (`id`, `name`, `description`, `image_url`, `sort_order`) VALUES
  ('ACD_1', 'Preschool World', 'Early childhood education for ages 2–5.', '', 1),
  ('ACD_2', 'Primary World',   'Primary education for ages 6–11.',         '', 2),
  ('ACD_3', 'JHS World',       'Junior High education for ages 12–14.',    '', 3)
ON DUPLICATE KEY UPDATE `id` = `id`;

-- ── TEAM ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `team` (
  `id` VARCHAR(50) PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `position` VARCHAR(255) DEFAULT '',
  `photo_url` TEXT DEFAULT '',
  `sort_order` INT DEFAULT 99
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── SLIDES ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `slides` (
  `id` VARCHAR(50) PRIMARY KEY,
  `title` VARCHAR(255) DEFAULT '',
  `subtitle` VARCHAR(255) DEFAULT '',
  `image_url` TEXT DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `slides` (`id`, `title`, `subtitle`, `image_url`) VALUES
  ('SLD_1', 'Welcome to Our School', 'Excellence in Education, Character & Innovation', '')
ON DUPLICATE KEY UPDATE `id` = `id`;

-- ── NEWS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `news` (
  `id` VARCHAR(50) PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT DEFAULT '',
  `image_url` TEXT DEFAULT '',
  `date` DATE DEFAULT NULL,
  `published` TINYINT(1) DEFAULT 1,
  `time_str` VARCHAR(50) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `news` (`id`, `title`, `content`, `image_url`, `date`, `published`) VALUES
  ('NEWS_1', 'Welcome Back!', 'Excited to welcome all students for the new term.', '', CURDATE(), 1)
ON DUPLICATE KEY UPDATE `id` = `id`;

-- ── EVENTS ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `events` (
  `id` VARCHAR(50) PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `date` DATE DEFAULT NULL,
  `end_date` DATE DEFAULT NULL,
  `time_range` VARCHAR(100) DEFAULT '',
  `description` TEXT DEFAULT '',
  `image_url` TEXT DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `events` (`id`, `name`, `date`, `end_date`, `time_range`, `description`) VALUES
  ('EVT_1', 'Sports Day', '2025-09-15', '2025-09-15', '8:00am - 4:00pm', 'Annual sports day for all students.')
ON DUPLICATE KEY UPDATE `id` = `id`;

-- ── LINKS ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `links` (
  `id` VARCHAR(50) PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `url` TEXT DEFAULT '',
  `icon` VARCHAR(10) DEFAULT '🔗'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── GALLERY ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` VARCHAR(50) PRIMARY KEY,
  `title` VARCHAR(255) DEFAULT '',
  `image_url` TEXT DEFAULT '',
  `date` DATE DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── VIDEOS ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `videos` (
  `id` VARCHAR(50) PRIMARY KEY,
  `title` VARCHAR(255) DEFAULT '',
  `url` TEXT DEFAULT '',
  `date` DATE DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── ADVERTS ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `adverts` (
  `id` VARCHAR(50) PRIMARY KEY,
  `title` VARCHAR(255) DEFAULT '',
  `image_url` TEXT DEFAULT '',
  `link_url` TEXT DEFAULT '',
  `active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── ADMISSIONS ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admissions` (
  `id` VARCHAR(50) PRIMARY KEY,
  `student_name` VARCHAR(255) DEFAULT '',
  `class` VARCHAR(100) DEFAULT '',
  `parent_name` VARCHAR(255) DEFAULT '',
  `phone` VARCHAR(50) DEFAULT '',
  `email` VARCHAR(255) DEFAULT '',
  `dob` DATE DEFAULT NULL,
  `nationality` VARCHAR(100) DEFAULT '',
  `last_school` VARCHAR(255) DEFAULT '',
  `how_heard` TEXT DEFAULT '',
  `date` DATE DEFAULT NULL,
  `status` VARCHAR(50) DEFAULT 'Pending',
  `appointment_date` DATE DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── STAFF APPLICATIONS ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS `staff_applications` (
  `id` VARCHAR(50) PRIMARY KEY,
  `full_name` VARCHAR(255) DEFAULT '',
  `email` VARCHAR(255) DEFAULT '',
  `phone` VARCHAR(50) DEFAULT '',
  `position` VARCHAR(255) DEFAULT '',
  `qualifications` TEXT DEFAULT '',
  `experience` TEXT DEFAULT '',
  `cv_url` TEXT DEFAULT '',
  `cover_url` TEXT DEFAULT '',
  `date` DATE DEFAULT NULL,
  `status` VARCHAR(50) DEFAULT 'Pending',
  `appointment_date` DATE DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── DOCUMENTS ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `documents` (
  `id` VARCHAR(50) PRIMARY KEY,
  `doc_type` VARCHAR(100) DEFAULT '',
  `title` VARCHAR(255) DEFAULT '',
  `file_url` TEXT DEFAULT '',
  `date` DATE DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── ACTIVITY LOG ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `activity_log` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `action` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
