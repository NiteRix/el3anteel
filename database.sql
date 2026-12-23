CREATE DATABASE IF NOT EXISTS supper_club CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE supper_club;

CREATE TABLE IF NOT EXISTS reservations (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    dinner     VARCHAR(50)  NOT NULL,              -- a key from $dinners in includes/data.php
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    phone      VARCHAR(30)  NOT NULL,
    seats      TINYINT UNSIGNED NOT NULL,
    notes      VARCHAR(500) NOT NULL DEFAULT '',
    status     ENUM('pending', 'confirmed', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (dinner)
);
