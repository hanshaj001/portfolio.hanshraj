-- Hansh Raj Joshi Portfolio MySQL Database Schema
-- Run this script to create the necessary tables and populate initial records.

CREATE DATABASE IF NOT EXISTS `hansh_portfolio` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `hansh_portfolio`;

-- 1. Contacts Table (Form submissions)
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Projects Table
CREATE TABLE IF NOT EXISTS `projects` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `project_number` VARCHAR(10) NOT NULL,
  `title` VARCHAR(100) NOT NULL,
  `project_type` VARCHAR(50) NOT NULL, -- e.g., 'Frontend', 'Full Stack'
  `description` TEXT NOT NULL,
  `features` TEXT DEFAULT NULL,        -- Newline-separated features list
  `tech_stack` VARCHAR(255) NOT NULL,  -- Comma-separated list (e.g. 'HTML,CSS,JS')
  `github_link` VARCHAR(255) NOT NULL,
  `image_path` VARCHAR(255) DEFAULT NULL,
  `is_featured` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Certificates Table
CREATE TABLE IF NOT EXISTS `certificates` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(120) NOT NULL,
  `issuer` VARCHAR(100) NOT NULL,
  `date_info` VARCHAR(50) NOT NULL,    -- e.g. 'Completed', 'July 2024'
  `icon` VARCHAR(50) DEFAULT '🏅',      -- Emoji or SVG tag name
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- SEED DATA FOR PROJECTS
-- --------------------------------------------------------
INSERT INTO `projects` (`project_number`, `title`, `project_type`, `description`, `features`, `tech_stack`, `github_link`, `is_featured`) VALUES
('01', 'Blood Donation Portal', 'Frontend', 'A responsive web platform designed to connect blood donors with patients in need. The portal streamlines the donation process — users can register as donors, find compatible donors by blood type, and get hospital/blood bank information. Built entirely on the frontend with a clean, accessible UI.', 'Donor registration and profile pages\nBlood group filtering and search\nResponsive design for mobile & desktop\nClean and accessible user interface', 'HTML,CSS,JavaScript', 'https://github.com/hanshaj001/Blood_Donation_Project', 1),
('02', 'Expense Tracker', 'Full Stack', 'A full-stack personal finance application to log daily income and expenses, categorise spending, and visualise financial trends. The backend is built with PHP and MySQL, offering secure user authentication, persistent data storage, and a real-time dashboard with spending summaries.', 'User authentication (login/register)\nAdd, edit & delete income/expense records\nCategory-wise spending breakdown\nMySQL database for persistent storage\nDashboard with balance summary', 'PHP,MySQL,JavaScript,HTML,CSS', 'https://github.com/hanshaj001/expense_tracker', 1);

-- --------------------------------------------------------
-- SEED DATA FOR CERTIFICATES
-- --------------------------------------------------------
INSERT INTO `certificates` (`title`, `issuer`, `date_info`, `icon`) VALUES
('AI Training', 'Skill Labs', 'Completed', '🤖'),
('Multiple Workshops', 'Uniglobe College', 'Organized and Participated', '🏫');
