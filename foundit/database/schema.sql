CREATE DATABASE IF NOT EXISTS foundit
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE foundit;

DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(30)  NOT NULL UNIQUE,
  email         VARCHAR(255) NOT NULL UNIQUE,
  full_name     VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','user') NOT NULL DEFAULT 'user',
  avatar        VARCHAR(100) NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE items (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  title       VARCHAR(120)  NOT NULL,
  description VARCHAR(1000) NOT NULL,
  category    VARCHAR(20)   NOT NULL,
  location    VARCHAR(100)  NOT NULL,
  found_date  DATE          NOT NULL,
  status      ENUM('open','returned') NOT NULL DEFAULT 'open',
  photo       VARCHAR(100)  NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_items_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE RESTRICT,
  INDEX idx_items_status_date (status, found_date),
  INDEX idx_items_category (category)
) ENGINE=InnoDB;

-- Admin tạo bằng SQL (không qua form). 
INSERT INTO users (username, email, full_name, password_hash, role)
VALUES ('admin', 'admin@foundit.local', 'Phòng Công tác Sinh viên', '$2y$10$rhAhfnI2IF3ffXrRr5PJbOSOtWeLzJEjJR7XTk/aGogkATzDRYpHe


