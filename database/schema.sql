CREATE DATABASE IF NOT EXISTS chifa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE chifa;
CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(160) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(40) NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('farmer','manufacturer','admin') NOT NULL DEFAULT 'manufacturer',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE plants (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 farmer_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(160) NOT NULL,
 botanical_name VARCHAR(180) NULL,
 category VARCHAR(100) NOT NULL,
 description TEXT NULL,
 origin VARCHAR(160) NULL,
 price DECIMAL(12,2) NOT NULL,
 quantity DECIMAL(12,3) NOT NULL,
 unit VARCHAR(20) NOT NULL DEFAULT 'kg',
 image VARCHAR(255) NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_plants_farmer FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_plants_status(status), INDEX idx_plants_category(category)
) ENGINE=InnoDB;
CREATE TABLE purchase_requests (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 plant_id BIGINT UNSIGNED NOT NULL,
 manufacturer_id BIGINT UNSIGNED NOT NULL,
 quantity DECIMAL(12,3) NOT NULL,
 message TEXT NULL,
 status ENUM('pending','accepted','declined','completed') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_request_plant FOREIGN KEY (plant_id) REFERENCES plants(id) ON DELETE CASCADE,
 CONSTRAINT fk_request_manufacturer FOREIGN KEY (manufacturer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
