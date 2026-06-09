DROP DATABASE IF EXISTS sofsec2_lab02;
CREATE DATABASE sofsec2_lab02;
USE sofsec2_lab02;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','admin') DEFAULT 'student',
    api_key VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE student_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    student_no VARCHAR(30) NOT NULL,
    course VARCHAR(100) NOT NULL,
    grade DECIMAL(5,2) NOT NULL,
    remarks VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO users (full_name, email, password, role, api_key) VALUES
('System Administrator', 'admin@benilde.edu.ph', 'admin123', 'admin', 'sk-test-admin-123456'),
('Juan Dela Cruz', 'juan@student.benilde.edu.ph', 'student123', 'student', 'sk-test-juan-456789'),
('Maria Santos', 'maria@student.benilde.edu.ph', 'password123', 'student', 'sk-test-maria-987654'),
('Alex Reyes', 'alex@student.benilde.edu.ph', 'qwerty2024', 'student', 'sk-test-alex-000111');

INSERT INTO student_records (user_id, student_no, course, grade, remarks) VALUES
(2, '2026-0001', 'BS Information Systems', 92.50, 'Excellent performance'),
(3, '2026-0002', 'BS Computer Science', 85.75, 'Good progress'),
(4, '2026-0003', 'BS Cybersecurity', 78.00, 'Needs improvement'),
(2, '2026-0004', 'SOFSEC2', 96.00, 'Outstanding lab work');

INSERT INTO comments (user_id, comment) VALUES
(2, 'This portal is helpful for checking grades.'),
(3, 'When will the final lab be posted?'),
(4, 'I forgot my password again.');
