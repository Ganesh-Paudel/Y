CREATE DATABASE IF NOT EXISTS user_auth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE user_auth;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Local classroom account. Preserve existing accounts on repeated imports.
INSERT INTO users (username, password_hash)
VALUES ('student', '$2y$12$CQq.6sqzmTjSRx0A9iKJ/.E.Yp4HkRmM/heUvRyAyM0HaqKOVou3K')
ON DUPLICATE KEY UPDATE username = username;
