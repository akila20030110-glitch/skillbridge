CREATE DATABASE IF NOT EXISTS skillbridge CHARACTER SET utf8mb4;
USE skillbridge;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
 pass VARCHAR(255) NOT NULL, district VARCHAR(40) NOT NULL, is_admin TINYINT DEFAULT 0, blocked TINYINT DEFAULT 0);
CREATE TABLE skills(user_id INT, skill VARCHAR(60), type ENUM('offer','want'), PRIMARY KEY(user_id,skill,type),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE requests(id INT AUTO_INCREMENT PRIMARY KEY, from_id INT, to_id INT,
 status ENUM('pending','accepted','rejected') DEFAULT 'pending', session_at DATETIME NULL, place VARCHAR(200),
 FOREIGN KEY(from_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY(to_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE reviews(request_id INT, by_id INT, rating TINYINT, comment VARCHAR(300), PRIMARY KEY(request_id,by_id));
CREATE TABLE reports(id INT AUTO_INCREMENT PRIMARY KEY, by_id INT, user_id INT, reason VARCHAR(300));
