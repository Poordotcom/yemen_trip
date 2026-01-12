-- Database Schema for Yemen Inter-City Ground Transport System

SET FOREIGN_KEY_CHECKS = 0;

-- Users Table
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'driver', 'user') DEFAULT 'user',
    `phone` VARCHAR(20),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Password Resets Table
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
    `email` VARCHAR(100) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Provinces Table (Yemen)
DROP TABLE IF EXISTS `provinces`;
CREATE TABLE `provinces` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name_ar` VARCHAR(100) NOT NULL,
    `name_en` VARCHAR(100) NOT NULL
);

-- Cities Table
DROP TABLE IF EXISTS `cities`;
CREATE TABLE `cities` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `province_id` INT NOT NULL,
    `name_ar` VARCHAR(100) NOT NULL,
    `name_en` VARCHAR(100) NOT NULL,
    FOREIGN KEY (`province_id`) REFERENCES `provinces`(`id`) ON DELETE CASCADE
);

-- Companies Table
DROP TABLE IF EXISTS `companies`;
CREATE TABLE `companies` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL, -- The owner/manager of the company
    `name` VARCHAR(100) NOT NULL,
    `logo` VARCHAR(255),
    `phone` VARCHAR(20),
    `address` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Vehicles Table
DROP TABLE IF EXISTS `vehicles`;
CREATE TABLE `vehicles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `plate_number` VARCHAR(20) NOT NULL UNIQUE,
    `model` VARCHAR(100),
    `capacity` INT NOT NULL, -- Number of seats
    `status` ENUM('active', 'maintenance', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
);

-- Drivers Table
DROP TABLE IF EXISTS `drivers`;
CREATE TABLE `drivers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL UNIQUE, -- Link to users table for login
    `company_id` INT NOT NULL,
    `license_number` VARCHAR(50) NOT NULL,
    `status` ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
);

-- Trips Table
DROP TABLE IF EXISTS `trips`;
CREATE TABLE `trips` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `driver_id` INT NOT NULL,
    `vehicle_id` INT NOT NULL,
    `origin_city_id` INT NOT NULL,
    `destination_city_id` INT NOT NULL,
    `departure_time` DATETIME NOT NULL,
    `arrival_time` DATETIME NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `status` ENUM('scheduled', 'active', 'completed', 'cancelled') DEFAULT 'scheduled',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`driver_id`) REFERENCES `drivers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`origin_city_id`) REFERENCES `cities`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`destination_city_id`) REFERENCES `cities`(`id`) ON DELETE CASCADE
);

-- Bookings Table
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `trip_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `seat_number` INT NOT NULL,
    `status` ENUM('pending', 'confirmed', 'paid', 'cancelled') DEFAULT 'pending',
    `total_price` DECIMAL(10, 2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`trip_id`) REFERENCES `trips`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Reviews Table
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `rating` INT CHECK (rating >= 1 AND rating <= 5),
    `comment` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Notifications Table
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `message` TEXT NOT NULL,
    `read_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

SET FOREIGN_KEY_CHECKS = 1;

-- SEED DATA

-- Admin User (Password: password)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `phone`) VALUES
('Admin User', 'admin@yementrip.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '777000000');

-- Provinces
INSERT INTO `provinces` (`name_ar`, `name_en`) VALUES
('أمانة العاصمة', 'Amanat Al Asimah'),
('صنعاء', 'Sana\'a'),
('عدن', 'Aden'),
('تعز', 'Taiz'),
('الحديدة', 'Al Hudaydah'),
('إب', 'Ibb'),
('أبين', 'Abyan'),
('البيضاء', 'Al Bayda'),
('الجوف', 'Al Jawf'),
('المحويت', 'Al Mahwit'),
('المهرة', 'Al Mahrah'),
('الضالع', 'Ad Dali'),
('ذمار', 'Dhamar'),
('حضرموت', 'Hadramaut'),
('حجة', 'Hajjah'),
('لحج', 'Lahij'),
('مأرب', 'Ma\'rib'),
('ريمة', 'Raymah'),
('صعدة', 'Sa\'dah'),
('شبوة', 'Shabwah'),
('سقطرى', 'Socotra'),
('عمران', 'Amran');

-- Sample Cities (Just a few for demo)
INSERT INTO `cities` (`province_id`, `name_ar`, `name_en`) VALUES
(1, 'صنعاء القديمة', 'Old Sana\'a'),
(1, 'السبعين', 'Al Sabeen'),
(3, 'كريتر', 'Crater'),
(3, 'المنصورة', 'Al Mansoura'),
(3, 'الشيخ عثمان', 'Sheikh Othman'),
(4, 'تعز المدينة', 'Taiz City'),
(4, 'الحوبان', 'Al Hawban'),
(14, 'المكلا', 'Mukalla'),
(14, 'سيئون', 'Seiyun'),
(17, 'مأرب المدينة', 'Marib City');
