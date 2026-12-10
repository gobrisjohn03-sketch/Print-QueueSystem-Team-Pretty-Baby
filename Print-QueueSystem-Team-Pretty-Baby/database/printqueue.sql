-- Print Queue: fresh install. In phpMyAdmin choose your database, then Import this file.
-- Do not add CREATE DATABASE or USE lines: shared hosts create the database for you.

CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(100) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL, role ENUM('student','staff') DEFAULT 'student', shop_id INT NULL);
CREATE TABLE shops (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, opens_at TIME NOT NULL, closes_at TIME NOT NULL,
  accepting TINYINT(1) NOT NULL DEFAULT 1, open_days VARCHAR(20) NOT NULL DEFAULT '1,2,3,4,5,6',
  price_bw DECIMAL(6,2) NOT NULL DEFAULT 2, price_color DECIMAL(6,2) NOT NULL DEFAULT 5, price_special DECIMAL(6,2) NOT NULL DEFAULT 1,
  price_spiral DECIMAL(6,2) NOT NULL DEFAULT 25, price_hard DECIMAL(6,2) NOT NULL DEFAULT 150, price_express DECIMAL(6,2) NOT NULL DEFAULT 5);
CREATE TABLE orders (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, shop_id INT NOT NULL, queue_number VARCHAR(10) NULL,
  file_name VARCHAR(255) NOT NULL, file_path VARCHAR(255) NOT NULL, pages INT NOT NULL DEFAULT 1,
  paper_size ENUM('A4','Short','Long') DEFAULT 'A4', paper_stock ENUM('Bond','Special') DEFAULT 'Bond',
  color ENUM('bw','color') DEFAULT 'bw', binding ENUM('none','spiral','hardbound') DEFAULT 'none',
  copies INT DEFAULT 1, express TINYINT(1) DEFAULT 0, total DECIMAL(8,2) NOT NULL,
  print_amt DECIMAL(8,2) NOT NULL DEFAULT 0, bind_amt DECIMAL(8,2) NOT NULL DEFAULT 0, exp_amt DECIMAL(8,2) NOT NULL DEFAULT 0,
  status ENUM('pending','approved','in_queue','ready','completed','rejected','cancelled') DEFAULT 'pending',
  reject_reason VARCHAR(255) NULL, queue_date DATE NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id), FOREIGN KEY (shop_id) REFERENCES shops(id));
CREATE TABLE payments (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, method VARCHAR(20) NOT NULL,
  amount DECIMAL(8,2) NOT NULL, status ENUM('pending','paid','failed') DEFAULT 'pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id));
CREATE TABLE order_log (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, status VARCHAR(30) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (order_id) REFERENCES orders(id));
INSERT INTO shops (name, opens_at, closes_at) VALUES ('Campus Copy Corner','08:00','21:00'),('QuickPrint Hub','08:00','18:00'),('Gate 2 Prints','08:00','17:00');

INSERT INTO users (full_name,email,password_hash,role,shop_id) VALUES
 ('Angel Dela Cruz','angel@sorsu.edu.ph','$2y$10$7g/mBl3VvoT9YuyiPY8nG.mShTcPbuWNoghdOZ7/pm1PfdP17Ajgy','student',NULL),
 ('Sample Test','sample.test@sorsu.edu.ph','$2y$10$.PojzW0OAk9QV6EYA7jBQ.DUsMlpmxKXU4QNkS/zxrll9.Gl8xa3W','student',NULL),
 ('Campus Copy Corner','staff.campuscopy@sorsu.edu.ph','$2y$10$smO9oqTIjoYSGv//kPjEoOcDsYyAv1uLSuTtC.vvxIJhLtFR8OJMu','staff',1),
 ('QuickPrint Hub','staff.quickprint@sorsu.edu.ph','$2y$10$QTI1tvSYXpk.VcuHWgPWSOj3X5jB8VKRCGDrJyiQqCFqLqVu3w4Qy','staff',2),
 ('Gate 2 Prints','staff.gate2@sorsu.edu.ph','$2y$10$o6KLI1KNZ5IzFOfvJN.0d.HV1uPQuu9L5ebGAGf9rcUc8KrgWhhHK','staff',3);
