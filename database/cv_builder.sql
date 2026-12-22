-- CV Builder Database Schema
-- Run this file to create the database and tables
-- Import via phpMyAdmin or: mysql -u root < database/cv_builder.sql

CREATE DATABASE IF NOT EXISTS cv_builder DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cv_builder;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    avatar VARCHAR(255) DEFAULT NULL,
    email_verified_at TIMESTAMP NULL DEFAULT NULL,
    verification_token VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_token_expires DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Resumes table
CREATE TABLE IF NOT EXISTS resumes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) DEFAULT 'Untitled Resume',
    template VARCHAR(50) DEFAULT 'modern',
    primary_color VARCHAR(7) DEFAULT '#2563eb',
    accent_color VARCHAR(7) DEFAULT '#3b82f6',
    font_family VARCHAR(50) DEFAULT 'Inter',
    font_size VARCHAR(10) DEFAULT '12pt',
    margins VARCHAR(10) DEFAULT '20mm',
    spacing VARCHAR(10) DEFAULT '1.15',
    header_style VARCHAR(20) DEFAULT 'classic',
    section_order TEXT DEFAULT NULL,
    show_sections TEXT DEFAULT NULL,
    is_deleted TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Personal Information (one-to-one with resumes)
CREATE TABLE IF NOT EXISTS personal_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL UNIQUE,
    full_name VARCHAR(255) DEFAULT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    date_of_birth DATE DEFAULT NULL,
    job_title VARCHAR(255) DEFAULT NULL,
    address VARCHAR(500) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    website VARCHAR(255) DEFAULT NULL,
    linkedin VARCHAR(255) DEFAULT NULL,
    github VARCHAR(255) DEFAULT NULL,
    portfolio VARCHAR(255) DEFAULT NULL,
    summary TEXT DEFAULT NULL,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Work Experience entries
CREATE TABLE IF NOT EXISTS experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    company VARCHAR(255) DEFAULT NULL,
    position VARCHAR(255) DEFAULT NULL,
    start_date DATE DEFAULT NULL,
    end_date DATE DEFAULT NULL,
    is_current TINYINT(1) DEFAULT 0,
    description TEXT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Education entries
CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    institution VARCHAR(255) DEFAULT NULL,
    degree VARCHAR(255) DEFAULT NULL,
    field_of_study VARCHAR(255) DEFAULT NULL,
    start_date DATE DEFAULT NULL,
    end_date DATE DEFAULT NULL,
    description TEXT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Skills
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    name VARCHAR(100) DEFAULT NULL,
    level INT DEFAULT 0,
    category ENUM('technical', 'soft') DEFAULT 'technical',
    sort_order INT DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Languages
CREATE TABLE IF NOT EXISTS languages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    name VARCHAR(100) DEFAULT NULL,
    proficiency ENUM('beginner', 'intermediate', 'advanced', 'native') DEFAULT 'intermediate',
    sort_order INT DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Certifications
CREATE TABLE IF NOT EXISTS certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    name VARCHAR(255) DEFAULT NULL,
    issuer VARCHAR(255) DEFAULT NULL,
    date DATE DEFAULT NULL,
    description TEXT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Projects
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    name VARCHAR(255) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    url VARCHAR(255) DEFAULT NULL,
    start_date DATE DEFAULT NULL,
    end_date DATE DEFAULT NULL,
    technologies VARCHAR(500) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- References (renamed to avoid reserved word)
CREATE TABLE IF NOT EXISTS resume_references (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    name VARCHAR(255) DEFAULT NULL,
    company VARCHAR(255) DEFAULT NULL,
    position VARCHAR(255) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Awards
CREATE TABLE IF NOT EXISTS awards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    name VARCHAR(255) DEFAULT NULL,
    issuer VARCHAR(255) DEFAULT NULL,
    date DATE DEFAULT NULL,
    description TEXT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Interests/Hobbies
CREATE TABLE IF NOT EXISTS interests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    name VARCHAR(100) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Social Media links
CREATE TABLE IF NOT EXISTS social_media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    platform VARCHAR(50) DEFAULT NULL,
    url VARCHAR(255) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Download history
CREATE TABLE IF NOT EXISTS downloads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resume_id INT NOT NULL,
    user_id INT NOT NULL,
    downloaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin user (password: admin123)
INSERT INTO users (name, email, password, role, email_verified_at) VALUES
('Admin', 'admin@cvbuilder.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW()),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', NOW());

-- Sample data
INSERT INTO resumes (id, user_id, title, template, primary_color, accent_color, font_family, section_order) VALUES
(1, 2, 'Software Engineer Resume', 'modern', '#2563eb', '#3b82f6', 'Inter', '["personal","summary","experience","education","skills","certifications","projects","languages","interests"]');

INSERT INTO personal_info (resume_id, full_name, job_title, email, phone, address, linkedin, github, summary) VALUES
(1, 'John Doe', 'Senior Software Engineer', 'john@example.com', '+1 (555) 123-4567', 'San Francisco, CA', 'https://linkedin.com/in/johndoe', 'https://github.com/johndoe', 'Results-driven software engineer with 8+ years of experience building scalable web applications...');

INSERT INTO experiences (resume_id, company, position, start_date, end_date, description, sort_order) VALUES
(1, 'Tech Corp', 'Senior Software Engineer', '2020-01-01', NULL, 'Leading a team of 5 engineers building microservices architecture...', 0),
(1, 'Startup Inc', 'Software Engineer', '2017-03-01', '2019-12-31', 'Built and maintained full-stack web applications using React and Node.js...', 1),
(1, 'Web Agency', 'Junior Developer', '2015-06-01', '2017-02-28', 'Developed responsive websites and web applications for various clients...', 2);

INSERT INTO education (resume_id, institution, degree, field_of_study, start_date, end_date, description, sort_order) VALUES
(1, 'University of Technology', 'Bachelor of Science', 'Computer Science', '2011-09-01', '2015-06-30', 'Graduated with honors. GPA: 3.8/4.0', 0);

INSERT INTO skills (resume_id, name, level, category, sort_order) VALUES
(1, 'PHP', 90, 'technical', 0),
(1, 'JavaScript', 85, 'technical', 1),
(1, 'MySQL', 80, 'technical', 2),
(1, 'Python', 75, 'technical', 3),
(1, 'Leadership', 85, 'soft', 4),
(1, 'Communication', 80, 'soft', 5);

INSERT INTO languages (resume_id, name, proficiency, sort_order) VALUES
(1, 'English', 'native', 0),
(1, 'Spanish', 'advanced', 1),
(1, 'French', 'intermediate', 2);
