-- E-Corp Employee Management System
-- Database dump for local pentest lab use only

CREATE DATABASE IF NOT EXISTS ecorp_db;
USE ecorp_db;

DROP TABLE IF EXISTS change_requests;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    avatar VARCHAR(255) DEFAULT NULL
);

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(30) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    position VARCHAR(50) NOT NULL,
    salary VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL DEFAULT '',
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE change_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    field_name VARCHAR(50) NOT NULL,
    requested_value VARCHAR(255) NOT NULL,
    reason TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Default accounts (plaintext password for lab purposes only)
INSERT INTO users (username, password, email, role, avatar) VALUES
('admin', 'admin123', 'admin@ecorp.local', 'admin', '/ecorp/assets/ecorp.jpeg'),
('budi', 'budi123', 'budi@ecorp.local', 'user', '/ecorp/assets/ecorp.jpeg'),
('siti', 'siti123', 'siti@ecorp.local', 'user', '/ecorp/assets/ecorp.jpeg');

-- Dummy employee data
INSERT INTO employees (nik, fullname, position, salary, address, phone, user_id) VALUES
('3201010101010001', 'Budi Santoso', 'Software Engineer', 8500000.00, 'Jl. Merdeka No. 1, Jakarta', '081234567801', 2),
('3201010101010002', 'Siti Aminah', 'HR Staff', 6500000.00, 'Jl. Sudirman No. 2, Jakarta', '081234567802', 3);

INSERT INTO announcements (title, content) VALUES
('Selamat Datang di E-Corp', 'Portal employee E-Corp siap digunakan untuk kebutuhan administrasi internal.');
