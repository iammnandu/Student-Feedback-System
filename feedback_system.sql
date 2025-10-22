_CREATE DATABASE feedback_system;
USE feedback_system;

-- Login table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50),
    role ENUM('student','faculty')
);

-- Sample users
INSERT INTO users (username, password, role) VALUES
('student1', '1234', 'student'),
('faculty1', 'abcd', 'faculty');

-- Feedback table
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    teaching INT,
    infrastructure INT,
    comments TEXT
);
