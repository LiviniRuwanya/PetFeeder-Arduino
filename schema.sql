-- Database schema for IoT-based Pet Feeder

-- Optional: create and use database (adjust as needed)
-- CREATE DATABASE IF NOT EXISTS dunalpj CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE dunalpj;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS water_pump (
    id INT PRIMARY KEY,
    top_level INT DEFAULT NULL,
    bottom_level INT DEFAULT NULL,
    status TINYINT(1) NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS feeding_times (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pump_id INT NOT NULL,
    feeding_time TIME NOT NULL,
    CONSTRAINT fk_feeding_pump FOREIGN KEY (pump_id) REFERENCES water_pump(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS device_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_level INT DEFAULT NULL,
    water_level INT DEFAULT NULL,
    outside_level INT DEFAULT NULL,
    reported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO water_pump (id, top_level, bottom_level, status) VALUES (1, 0, 0, 0);


