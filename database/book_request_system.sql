-- Book Request Management System
-- Database dump for submission

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `book_request_system`
  DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `book_request_system`;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `username`   VARCHAR(100) NOT NULL UNIQUE,
    `email`      VARCHAR(150) NOT NULL UNIQUE,
    `password`   VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Admins table
CREATE TABLE IF NOT EXISTS `admins` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `username`   VARCHAR(100) NOT NULL UNIQUE,
    `password`   VARCHAR(255) NOT NULL,
    `role`       ENUM('admin','superadmin') DEFAULT 'admin',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Books table
CREATE TABLE IF NOT EXISTS `books` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `title`      VARCHAR(255) NOT NULL,
    `author`     VARCHAR(255),
    `category`   VARCHAR(100),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_book` (`title`, `category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Book requests table
CREATE TABLE IF NOT EXISTS `book_requests` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`     INT NOT NULL,
    `username`    VARCHAR(100) NOT NULL,
    `email`       VARCHAR(150) NOT NULL,
    `book_title`  VARCHAR(255) NOT NULL,
    `category`    VARCHAR(100) NOT NULL,
    `status`      ENUM('pending','in_progress','completed') DEFAULT 'pending',
    `prev_status` VARCHAR(50) DEFAULT NULL,
    `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- API rate limit tracking
CREATE TABLE IF NOT EXISTS `api_calls` (
    `id`        INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`   INT NOT NULL,
    `called_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Default Super Admin (password: superadmin123)
INSERT INTO `admins` (`username`, `password`, `role`) VALUES
('superadmin', '$2y$10$saE9l3Oepl.P/4flCtMzbuw.BIW3FFV.wAkBzE0dBAYXrkLEUuW4W', 'superadmin');

-- Default Admin (password: admin123)
INSERT INTO `admins` (`username`, `password`, `role`) VALUES
('admin', ' $2y$10$flGSMl6qvSqOIrGenbbinehwuf1srjb6L28b7VeskVLw4hHtq2iqu', 'admin');