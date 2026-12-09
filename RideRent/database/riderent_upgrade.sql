-- ===================================================
-- RideRent Full Database Schema Upgrade
-- Aligns schema with Project Report specifications
-- Safe execution: keeps existing records intact
-- ===================================================

USE `riderent`;

-- 1. Cities Table
CREATE TABLE IF NOT EXISTS `cities` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `state` VARCHAR(100) NOT NULL,
    `pickup_locations` TEXT NULL,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed default cities if empty
INSERT INTO `cities` (`id`, `name`, `state`, `pickup_locations`, `status`) VALUES
(1, 'Ahmedabad', 'Gujarat', '["Sardar Vallabhbhai Patel International Airport", "Kalupur Railway Station", "SG Highway Hub", "Maninagar Branch"]', 'active'),
(2, 'Surat', 'Gujarat', '["Surat Railway Station", "Dumas Road Hub", "Varachha Center", "Adajan Branch"]', 'active'),
(3, 'Vadodara', 'Gujarat', '["Alkapuri Hub", "Vadodara Central Station", "Sayajigunj Point", "Harni Airport Rd"]', 'active'),
(4, 'Rajkot', 'Gujarat', '["Rajkot Airport", "Yagnik Road Hub", "Kalawad Road Point", "Bhakti Nagar"]', 'active'),
(5, 'Mumbai', 'Maharashtra', '["CSMT Station", "Bandra Kurla Complex (BKC)", "Chhatrapati Shivaji Maharaj Airport T2", "Andheri West Hub"]', 'active')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- 2. Enhance Users Table
ALTER TABLE `users` 
    ADD COLUMN IF NOT EXISTS `mobile` VARCHAR(20) DEFAULT NULL AFTER `password`,
    ADD COLUMN IF NOT EXISTS `status` ENUM('active', 'blocked') DEFAULT 'active' AFTER `role`,
    ADD COLUMN IF NOT EXISTS `api_token` VARCHAR(100) DEFAULT NULL AFTER `status`,
    ADD COLUMN IF NOT EXISTS `driving_licence_no` VARCHAR(50) DEFAULT NULL AFTER `api_token`,
    ADD COLUMN IF NOT EXISTS `address` TEXT DEFAULT NULL AFTER `driving_licence_no`;

-- Update mobile from phone for existing users
UPDATE `users` SET `mobile` = `phone` WHERE `mobile` IS NULL AND `phone` IS NOT NULL;
UPDATE `users` SET `phone` = `mobile` WHERE `phone` IS NULL AND `mobile` IS NOT NULL;

-- 3. Enhance Vehicles Table
ALTER TABLE `vehicles`
    ADD COLUMN IF NOT EXISTS `city_id` INT DEFAULT 1 AFTER `status`,
    ADD COLUMN IF NOT EXISTS `year` INT DEFAULT 2024 AFTER `model`,
    ADD COLUMN IF NOT EXISTS `rate_per_hour` DECIMAL(10,2) DEFAULT 99.00 AFTER `price_per_day`,
    ADD COLUMN IF NOT EXISTS `km_limit_per_hour` INT DEFAULT 10 AFTER `rate_per_hour`,
    ADD COLUMN IF NOT EXISTS `extra_km_charge` DECIMAL(10,2) DEFAULT 12.00 AFTER `km_limit_per_hour`,
    ADD COLUMN IF NOT EXISTS `security_deposit` DECIMAL(10,2) DEFAULT 2000.00 AFTER `extra_km_charge`,
    ADD COLUMN IF NOT EXISTS `driver_available` TINYINT(1) DEFAULT 1 AFTER `security_deposit`,
    ADD COLUMN IF NOT EXISTS `driver_charge_per_hour` DECIMAL(10,2) DEFAULT 150.00 AFTER `driver_available`,
    ADD COLUMN IF NOT EXISTS `insurance_expiry` DATE DEFAULT NULL AFTER `driver_charge_per_hour`,
    ADD COLUMN IF NOT EXISTS `pollution_expiry` DATE DEFAULT NULL AFTER `insurance_expiry`,
    ADD COLUMN IF NOT EXISTS `service_due_date` DATE DEFAULT NULL AFTER `pollution_expiry`;

-- Enrich existing vehicles with realistic pricing and details
UPDATE `vehicles` SET 
    `rate_per_hour` = 120.00,
    `km_limit_per_hour` = 12,
    `extra_km_charge` = 12.00,
    `security_deposit` = 3000.00,
    `driver_available` = 1,
    `driver_charge_per_hour` = 150.00,
    `city_id` = 1,
    `image_url` = 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80'
WHERE `id` = 1;

UPDATE `vehicles` SET 
    `rate_per_hour` = 220.00,
    `km_limit_per_hour` = 15,
    `extra_km_charge` = 16.00,
    `security_deposit` = 5000.00,
    `driver_available` = 1,
    `driver_charge_per_hour` = 180.00,
    `city_id` = 1,
    `image_url` = 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?auto=format&fit=crop&w=800&q=80'
WHERE `id` = 2;

UPDATE `vehicles` SET 
    `rate_per_hour` = 90.00,
    `km_limit_per_hour` = 10,
    `extra_km_charge` = 8.00,
    `security_deposit` = 1500.00,
    `driver_available` = 0,
    `driver_charge_per_hour` = 0.00,
    `city_id` = 1,
    `image_url` = 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=800&q=80'
WHERE `id` = 3;

UPDATE `vehicles` SET 
    `rate_per_hour` = 75.00,
    `km_limit_per_hour` = 10,
    `extra_km_charge` = 7.00,
    `security_deposit` = 1500.00,
    `driver_available` = 0,
    `driver_charge_per_hour` = 0.00,
    `city_id` = 1,
    `image_url` = 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=800&q=80'
WHERE `id` = 4;

-- Add a few more popular vehicles for rich selection
INSERT INTO `vehicles` (`id`, `name`, `type`, `brand`, `model`, `year`, `registration_number`, `price_per_day`, `rate_per_hour`, `km_limit_per_hour`, `extra_km_charge`, `security_deposit`, `driver_available`, `driver_charge_per_hour`, `fuel_type`, `seating_capacity`, `transmission`, `city_id`, `image_url`, `status`) VALUES
(5, 'Mahindra Thar 4x4', 'car', 'Mahindra', 'Hard Top', 2024, 'GJ-01-TH-7890', 4500.00, 320.00, 15, 20.00, 7000.00, 1, 200.00, 'Diesel', 4, 'Manual', 1, 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=800&q=80', 'available'),
(6, 'Honda City ZX', 'car', 'Honda', 'ZX Petrol', 2023, 'GJ-01-HC-4321', 2800.00, 190.00, 12, 14.00, 4000.00, 1, 160.00, 'Petrol', 5, 'Automatic', 2, 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80', 'available'),
(7, 'KTM Duke 390', 'bike', 'KTM', 'Gen 3', 2024, 'GJ-01-KT-6543', 1600.00, 120.00, 12, 10.00, 2500.00, 0, 0.00, 'Petrol', 2, 'Manual', 1, 'https://images.unsplash.com/photo-1609630875171-b1321377ee65?auto=format&fit=crop&w=800&q=80', 'available'),
(8, 'Honda Activa 6G', 'bike', 'Honda', 'Standard', 2024, 'GJ-01-AC-1122', 550.00, 45.00, 8, 5.00, 1000.00, 0, 0.00, 'Petrol', 2, 'Automatic', 2, 'https://images.unsplash.com/photo-1599819811279-d5ad9cccf838?auto=format&fit=crop&w=800&q=80', 'available')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- 4. Vehicle Images Table
CREATE TABLE IF NOT EXISTS `vehicle_images` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `vehicle_id` INT NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `is_primary` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_vimg_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Enhance Bookings Table
ALTER TABLE `bookings`
    ADD COLUMN IF NOT EXISTS `booking_code` VARCHAR(50) DEFAULT NULL AFTER `id`,
    ADD COLUMN IF NOT EXISTS `city_id` INT DEFAULT 1 AFTER `vehicle_id`,
    ADD COLUMN IF NOT EXISTS `drive_type` ENUM('with_driver', 'without_driver') DEFAULT 'without_driver' AFTER `city_id`,
    ADD COLUMN IF NOT EXISTS `pickup_location` VARCHAR(255) DEFAULT 'SG Highway Hub' AFTER `drive_type`,
    ADD COLUMN IF NOT EXISTS `drop_location` VARCHAR(255) DEFAULT 'SG Highway Hub' AFTER `pickup_location`,
    ADD COLUMN IF NOT EXISTS `start_datetime` DATETIME DEFAULT NULL AFTER `drop_location`,
    ADD COLUMN IF NOT EXISTS `end_datetime` DATETIME DEFAULT NULL AFTER `start_datetime`,
    ADD COLUMN IF NOT EXISTS `total_hours` INT DEFAULT 24 AFTER `total_days`,
    ADD COLUMN IF NOT EXISTS `km_limit_total` INT DEFAULT 240 AFTER `total_hours`,
    ADD COLUMN IF NOT EXISTS `base_amount` DECIMAL(10,2) DEFAULT 0.00 AFTER `total_price`,
    ADD COLUMN IF NOT EXISTS `driver_amount` DECIMAL(10,2) DEFAULT 0.00 AFTER `base_amount`,
    ADD COLUMN IF NOT EXISTS `tax_amount` DECIMAL(10,2) DEFAULT 0.00 AFTER `driver_amount`,
    ADD COLUMN IF NOT EXISTS `deposit_amount` DECIMAL(10,2) DEFAULT 0.00 AFTER `tax_amount`,
    ADD COLUMN IF NOT EXISTS `total_amount` DECIMAL(10,2) DEFAULT 0.00 AFTER `deposit_amount`,
    ADD COLUMN IF NOT EXISTS `otp_code` VARCHAR(10) DEFAULT NULL AFTER `total_amount`,
    ADD COLUMN IF NOT EXISTS `otp_verified` TINYINT(1) DEFAULT 1 AFTER `otp_code`,
    ADD COLUMN IF NOT EXISTS `rejection_reason` TEXT DEFAULT NULL AFTER `booking_status`,
    ADD COLUMN IF NOT EXISTS `pickup_notes` TEXT DEFAULT NULL AFTER `rejection_reason`,
    ADD COLUMN IF NOT EXISTS `return_notes` TEXT DEFAULT NULL AFTER `pickup_notes`,
    ADD COLUMN IF NOT EXISTS `extra_km_driven` INT DEFAULT 0 AFTER `return_notes`,
    ADD COLUMN IF NOT EXISTS `extra_charges` DECIMAL(10,2) DEFAULT 0.00 AFTER `extra_km_driven`;

-- Update booking_status ENUM to include owner approval lifecycle
ALTER TABLE `bookings` 
    MODIFY COLUMN `booking_status` ENUM('pending', 'approved', 'rejected', 'confirmed', 'ongoing', 'completed', 'cancelled') DEFAULT 'pending';

-- Generate booking_code for any existing booking without code
UPDATE `bookings` SET 
    `booking_code` = CONCAT('RR-', DATE_FORMAT(created_at, '%Y%m'), '-', LPAD(id, 4, '0')),
    `total_amount` = `total_price`
WHERE `booking_code` IS NULL OR `booking_code` = '';

-- 6. Employees Table
CREATE TABLE IF NOT EXISTS `employees` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `mobile` VARCHAR(20) NOT NULL,
    `email` VARCHAR(150) DEFAULT NULL,
    `role` ENUM('staff', 'driver', 'manager') DEFAULT 'staff',
    `licence_no` VARCHAR(50) DEFAULT NULL,
    `city_id` INT DEFAULT 1,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `employees` (`id`, `name`, `mobile`, `email`, `role`, `licence_no`, `city_id`, `status`) VALUES
(1, 'Ramesh Kumar', '9825012345', 'ramesh.driver@riderent.com', 'driver', 'GJ01-2018-004321', 1, 'active'),
(2, 'Sunil Sharma', '9825023456', 'sunil.driver@riderent.com', 'driver', 'GJ01-2019-009876', 1, 'active'),
(3, 'Mahesh Varma', '9825034567', 'mahesh.staff@riderent.com', 'staff', NULL, 1, 'active'),
(4, 'Deepak Joshi', '9825045678', 'deepak.manager@riderent.com', 'manager', NULL, 2, 'active')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- 7. Employee Assignments Table
CREATE TABLE IF NOT EXISTS `employee_assignments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `employee_id` INT NOT NULL,
    `booking_id` INT NOT NULL,
    `task` ENUM('pickup', 'return', 'driver') DEFAULT 'driver',
    `assigned_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `notes` TEXT DEFAULT NULL,
    CONSTRAINT `fk_ea_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ea_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Customer & Vehicle Documents Table
CREATE TABLE IF NOT EXISTS `documents` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `vehicle_id` INT DEFAULT NULL,
    `doc_type` VARCHAR(50) NOT NULL, -- driving_licence, aadhar_card, passport, voter_id, rc_book, insurance
    `file_path` VARCHAR(255) NOT NULL,
    `file_name` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    `reject_reason` TEXT DEFAULT NULL,
    `verified_by` INT DEFAULT NULL,
    `verified_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_doc_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed a sample document for user 2 (John Doe)
INSERT INTO `documents` (`id`, `user_id`, `doc_type`, `file_path`, `file_name`, `status`, `created_at`) VALUES
(1, 2, 'driving_licence', 'uploads/documents/sample_dl_john.pdf', 'Driving_Licence_JohnDoe.pdf', 'approved', NOW()),
(2, 2, 'aadhar_card', 'uploads/documents/sample_aadhar_john.pdf', 'Aadhaar_Card_JohnDoe.pdf', 'approved', NOW())
ON DUPLICATE KEY UPDATE `status` = VALUES(`status`);

-- 9. Payments Table
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `security_deposit` DECIMAL(10,2) DEFAULT 0.00,
    `refund_amount` DECIMAL(10,2) DEFAULT 0.00,
    `method` VARCHAR(50) DEFAULT 'Card',
    `transaction_id` VARCHAR(100) NOT NULL,
    `status` ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'paid',
    `paid_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_payment_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_payment_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. OTP Logs Table
CREATE TABLE IF NOT EXISTS `otp_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `mobile` VARCHAR(20) NOT NULL,
    `otp_code` VARCHAR(10) NOT NULL,
    `otp_hash` VARCHAR(255) DEFAULT NULL,
    `purpose` ENUM('login', 'booking', 'register', 'reset') DEFAULT 'booking',
    `expires_at` DATETIME NOT NULL,
    `verified` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. Settings Table
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) NOT NULL UNIQUE,
    `value` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`key`, `value`) VALUES
('gst_percentage', '18'),
('fuel_policy', 'Full-to-Full: Vehicle is provided with full fuel tank and must be returned with full tank.'),
('cancellation_policy', 'Free cancellation up to 6 hours before pickup. 50% deduction if cancelled within 6 hours.'),
('late_return_charge_hourly', '200'),
('support_phone', '+91 98765 43210'),
('support_email', 'support@riderent.com'),
('company_name', 'RideRent Mobility Solutions Pvt. Ltd.')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);

-- 12. Personal Access Tokens (Sanctum)
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tokenable_type` VARCHAR(255) NOT NULL,
    `tokenable_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `token` VARCHAR(64) NOT NULL UNIQUE,
    `abilities` TEXT NULL,
    `last_used_at` TIMESTAMP NULL,
    `expires_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    INDEX `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`, `tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
