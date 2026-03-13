-- Database schema for Rolling Paper App
CREATE DATABASE IF NOT EXISTS rolling_paper DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE rolling_paper;

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    color_scheme VARCHAR(20) DEFAULT 'white',
    font_style VARCHAR(30) DEFAULT 'sans-serif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
