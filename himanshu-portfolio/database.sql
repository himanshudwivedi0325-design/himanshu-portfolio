-- Himanshu Dwivedi Portfolio Database Schema
-- Compatible with MySQL/MariaDB (XAMPP)

CREATE DATABASE IF NOT EXISTS himanshu_portfolio;
USE himanshu_portfolio;

-- 1. Admin Table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Hero Table
CREATE TABLE IF NOT EXISTS hero (
    id INT AUTO_INCREMENT PRIMARY KEY,
    heading VARCHAR(255) NOT NULL,
    subheading TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. About Table
CREATE TABLE IF NOT EXISTS about (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Skills Table
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(100) NOT NULL,
    percentage INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Projects Table
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    tech_stack VARCHAR(255) NOT NULL,
    github_link VARCHAR(255) DEFAULT NULL,
    live_link VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Resume Table
CREATE TABLE IF NOT EXISTS resume (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_name VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Contacts Table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- SEED DATA (Default Values)
-- =====================================================

-- Insert Default Admin: admin@portfolio.com / admin123
-- (Password hash generated using PASSWORD_DEFAULT)
INSERT INTO admin (email, password) 
VALUES ('admin@portfolio.com', '$2y$10$4zGgT/qA3Cj3X6lF5B5uOeeM7jC7U6dGvP1w7r4h5g2H8K6M9e2yS')
ON DUPLICATE KEY UPDATE id=id;

-- Insert Default Hero Settings
INSERT INTO hero (id, heading, subheading)
VALUES (1, 'Himanshu Dwivedi', 'Diploma in Computer Science Engineering student (2024 - 2027). Aspiring developer currently building PrepWithHD, a web platform for student resources.')
ON DUPLICATE KEY UPDATE id=id;

-- Insert Default About Content
INSERT INTO about (id, content)
VALUES (1, 'I am Himanshu Dwivedi, a Diploma in Computer Science Engineering student. I began my journey in computer science in 2024 and am set to graduate in 2027. My passion lies in backend development, database systems, and crafting responsive user interfaces. I love building tools that solve actual student challenges, which led me to start developing PrepWithHD. In addition to my engineering studies, I hold a 1-year Advance Diploma in Computer Applications (ADCA) and a 3-month Course on Computer Concepts (CCC) certification from NIELIT. I am highly proficient in bilingual typing (English & Hindi), which enables me to draft documentation, enter data, and write code with speed and precision.')
ON DUPLICATE KEY UPDATE id=id;

-- Insert Default Skills
INSERT INTO skills (skill_name, percentage) VALUES
('HTML5 & CSS3', 95),
('JavaScript (ES6+)', 80),
('Bootstrap', 90),
('PHP (Backend)', 85),
('Database (MySQL)', 85),
('Bilingual Typing (Eng/Hin)', 90);

-- Insert Default Projects
INSERT INTO projects (title, description, image, tech_stack, github_link, live_link) VALUES
('PrepWithHD Portal', 'A web application built to help diploma students access study materials, lecture notes, and syllabus guides. Features an admin panel for uploading and organizing documents.', 'prepwithhd.svg', 'PHP, MySQL, Bootstrap', 'https://github.com/', NULL),
('Personal Portfolio', 'This premium, interactive portfolio website. Designed to showcase my projects, learning journey, and academic milestones using clean, modern styling.', 'portfolio.svg', 'HTML5, CSS3, JavaScript', 'https://github.com/', '#home');
