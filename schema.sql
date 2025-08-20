
CREATE DATABASE IF NOT EXISTS rbac_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rbac_api;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','editor','viewer') NOT NULL DEFAULT 'viewer',
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  body TEXT NOT NULL,
  author_id INT NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Seed admin user (password: Admin@123)
INSERT INTO users (name, email, password_hash, role, created_at)
VALUES ('Admin', 'admin@example.com', '$2y$10$6r4r8m2I2q0Ff2gQ1o9u3uJ5WgqN7qJ5b4y9c3pOQyS8c5mG7v0eS', 'admin', NOW())
ON DUPLICATE KEY UPDATE email=email;
