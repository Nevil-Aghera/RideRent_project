-- ===================================================
-- RideRent Database Schema
-- Target: MySQL / MariaDB (XAMPP Default)
-- ===================================================

CREATE DATABASE IF NOT EXISTS `riderent`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `riderent`;

-- ---------------------------------------------------
-- 1. Users Table
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `role` ENUM('customer', 'admin') DEFAULT 'customer',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------
-- 2. Vehicles Table (Cars & Bikes)
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS `vehicles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `type` ENUM('car', 'bike') NOT NULL,
    `brand` VARCHAR(60) NOT NULL,
    `model` VARCHAR(60) DEFAULT NULL,
    `registration_number` VARCHAR(50) UNIQUE NOT NULL,
    `price_per_day` DECIMAL(10, 2) NOT NULL,
    `fuel_type` ENUM('Petrol', 'Diesel', 'Electric', 'Hybrid') DEFAULT 'Petrol',
    `seating_capacity` INT DEFAULT 4,
    `transmission` ENUM('Manual', 'Automatic') DEFAULT 'Manual',
    `image_url` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('available', 'booked', 'maintenance') DEFAULT 'available',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------
-- 3. Bookings Table
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `vehicle_id` INT NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `total_days` INT NOT NULL,
    `total_price` DECIMAL(10, 2) NOT NULL,
    `booking_status` ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    `payment_status` ENUM('unpaid', 'paid', 'refunded') DEFAULT 'unpaid',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_booking_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------
-- Sample Seed Data for Starter Testing
-- ---------------------------------------------------

-- Sample Users (passwords are bcrypt for 'password123')
INSERT INTO `users` (`name`, `email`, `password`, `phone`, `role`) VALUES
('Admin User', 'admin@riderent.com', '$2y$10$wE0vj18U2v7r6Y1QhJqXUOmhBvDph9eYk8CqZ6d8nZqA4I6WlR7a6', '9876543210', 'admin'),
('John Doe', 'john@example.com', '$2y$10$wE0vj18U2v7r6Y1QhJqXUOmhBvDph9eYk8CqZ6d8nZqA4I6WlR7a6', '9812345678', 'customer')
ON DUPLICATE KEY UPDATE `email` = `email`;

-- Sample Vehicles (Cars and Bikes)
INSERT INTO `vehicles` (`name`, `type`, `brand`, `model`, `registration_number`, `price_per_day`, `fuel_type`, `seating_capacity`, `transmission`, `status`) VALUES
('Swift Dzire', 'car', 'Maruti Suzuki', '2023', 'DL-01-AB-1234', 1800.00, 'Petrol', 5, 'Manual', 'available'),
('Hyundai Creta', 'car', 'Hyundai', '2024', 'DL-02-CD-5678', 3200.00, 'Diesel', 5, 'Automatic', 'available'),
('Royal Enfield Classic 350', 'bike', 'Royal Enfield', '2023', 'DL-03-EF-9012', 1200.00, 'Petrol', 2, 'Manual', 'available'),
('Yamaha MT-15', 'bike', 'Yamaha', '2024', 'DL-04-GH-3456', 950.00, 'Petrol', 2, 'Manual', 'available')
ON DUPLICATE KEY UPDATE `registration_number` = `registration_number`;
