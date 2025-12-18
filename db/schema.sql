CREATE DATABASE IF NOT EXISTS `BuyTix` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `BuyTix`;

CREATE TABLE IF NOT EXISTS `BuyTix`.`users` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','organizer','admin') DEFAULT 'customer',
  status ENUM('active','locked') DEFAULT 'active',
  avatar_url VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `BuyTix`.`events` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(220) NOT NULL UNIQUE,
  category VARCHAR(80),
  organizer VARCHAR(120),
  description TEXT,
  start_at DATETIME,
  end_at DATETIME,
  location VARCHAR(255),
  poster_url VARCHAR(255),
  seating_map_url VARCHAR(255),
  status ENUM('draft','upcoming','onsale','ended') DEFAULT 'draft',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `BuyTix`.`tickets` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  price INT NOT NULL,
  quantity INT NOT NULL,
  sold INT DEFAULT 0,
  status ENUM('available','soldout','hidden') DEFAULT 'available',
  display_order INT DEFAULT 0,
  FOREIGN KEY (event_id) REFERENCES `BuyTix`.`events`(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `BuyTix`.`orders` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  event_id INT NOT NULL,
  order_code VARCHAR(32) NOT NULL UNIQUE,
  total_amount INT NOT NULL,
  service_fee INT DEFAULT 0,
  discount INT DEFAULT 0,
  status ENUM('pending','paid','cancelled','refunded') DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES `BuyTix`.`users`(id),
  FOREIGN KEY (event_id) REFERENCES `BuyTix`.`events`(id)
);

CREATE TABLE IF NOT EXISTS `BuyTix`.`order_items` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  ticket_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES `BuyTix`.`orders`(id) ON DELETE CASCADE,
  FOREIGN KEY (ticket_id) REFERENCES `BuyTix`.`tickets`(id)
);

-- Seed admin account (email: admin@BuyTix.vn / password: password)
INSERT INTO `BuyTix`.`users` (name, email, password_hash, role, status)
VALUES (
  'Admin BuyTix',
  'admin@BuyTix.vn',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9ftl.G/aoCaO4lW4ONfAo',
  'admin',
  'active'
)
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  role = VALUES(role),
  status = VALUES(status);

