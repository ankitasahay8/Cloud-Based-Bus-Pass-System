-- Create database
CREATE DATABASE IF NOT EXISTS travel DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE travel;

-- --------------------------------------------------------
-- Table: destination (bus routes)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS destination (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,   -- route/destination name
  price DECIMAL(10,2) NOT NULL         -- ticket/pass price
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO destination (name, price) VALUES
('Delhi', 300.00),
('Agra', 150.00),
('Mathura', 25.00),
('Vrindavan', 15.00),
('Barsana', 50.00),
('Chaumuhan', 7.00);

-- --------------------------------------------------------
-- Table: users (login info)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,      -- store hashed password
  contact VARCHAR(15) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample user
INSERT INTO users (name, email, password, contact)
VALUES ('Ankita', 'ankita@example.com', 'hashedpassword', '9876543210');

-- --------------------------------------------------------
-- Table: pass (bookings)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS pass (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,                -- link to users table
  dest_id INT NOT NULL,                -- link to destination table
  valid_till DATE NOT NULL,            -- pass expiry date
  paid DECIMAL(10,2) NOT NULL,         -- amount paid
  status VARCHAR(20) DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (dest_id) REFERENCES destination(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample booking
INSERT INTO pass (user_id, dest_id, valid_till, paid, status)
VALUES (1, 2, '2025-12-01', 1200.00, 'Confirmed');
