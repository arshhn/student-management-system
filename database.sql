-- ------------------------------------------------------------
-- University Student Information and Academic Management System
-- Database structure and sample data (MySQL / MariaDB)
-- Import this file in phpMyAdmin or run:  mysql -u root < database.sql
-- ------------------------------------------------------------

CREATE DATABASE IF NOT EXISTS university_db;
USE university_db;

-- Table 1: users (for login and sign up)
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(100) NOT NULL,
    password    VARCHAR(255) NOT NULL,          -- stored as a password hash
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 2: students (student academic details)
DROP TABLE IF EXISTS students;
CREATE TABLE students (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    register_no     VARCHAR(20)  NOT NULL UNIQUE,
    student_name    VARCHAR(100) NOT NULL,
    course          VARCHAR(50)  NOT NULL,
    semester        TINYINT      NOT NULL,
    email           VARCHAR(100) NOT NULL,
    contact_no      VARCHAR(10)  NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 3: sessions (keeps users logged in; needed when hosted on Vercel)
DROP TABLE IF EXISTS sessions;
CREATE TABLE sessions (
    id          VARCHAR(128) PRIMARY KEY,
    data        TEXT NOT NULL,
    updated_at  DATETIME NOT NULL
);

-- Sample student records
INSERT INTO students (register_no, student_name, course, semester, email, contact_no) VALUES
('20231BCA0101', 'Aditi Sharma',   'BCA',  5, 'aditi.sharma@example.com',  '9876543210'),
('20231BCA0115', 'Mohammed Faiz',  'BCA',  5, 'faiz.m@example.com',        '9845012345'),
('20231BCA0132', 'Sneha Reddy',    'BCA',  5, 'sneha.reddy@example.com',   '9900112233'),
('20241BCA0047', 'Rahul Nair',     'BCA',  3, 'rahul.nair@example.com',    '9123456780'),
('20231BCOM021', 'Priya Menon',    'BCom', 5, 'priya.menon@example.com',   '9988776655');
