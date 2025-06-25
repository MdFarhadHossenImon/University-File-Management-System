-- Database creation
CREATE DATABASE IF NOT EXISTS university_file_system;
USE university_file_system;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Departments table
CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Teachers table
CREATE TABLE IF NOT EXISTS teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department_id INT,
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department_id INT,
    teacher_id INT,
    FOREIGN KEY (department_id) REFERENCES departments(id),
    FOREIGN KEY (teacher_id) REFERENCES teachers(id)
);

-- Files table
CREATE TABLE IF NOT EXISTS files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    type ENUM('course_outline', 'quiz', 'midterm', 'final', 'exam_questions', 'answer_paper') NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    year INT NOT NULL,
    size VARCHAR(20) NOT NULL,
    course_id INT,
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- Insert sample departments
INSERT INTO departments (name) VALUES 
('Computer Science & Engineering'),
('Electrical Engineering'),
('Civil Engineering'),
('Business Administration');

-- Insert sample teachers
INSERT INTO teachers (name, department_id) VALUES 
('Dr. Jahangir Alam', 1),
('Dr. Sarah Ahmed', 1),
('Prof. Rahman Khan', 2),
('Dr. Farhana Islam', 3);

-- Insert sample courses
INSERT INTO courses (name, department_id, teacher_id) VALUES 
('Data Structures', 1, 1),
('Algorithms', 1, 2),
('Digital Electronics', 2, 3),
('Structural Engineering', 3, 4);

-- Insert sample users (password: admin123 and user123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@university.edu', '$2y$10$8KgGm8DJVPViTMpVrjTQAOSW8vVK3Flu/BADmUHVh28ZUUXQrE6ty', 'admin'),
('student', 'user@university.edu', '$2y$10$hs3C42c7Z76Xvs2R6rN05..Ex/Z37owltBDKDzDT4dCE3WXhSL6xG', 'user');
