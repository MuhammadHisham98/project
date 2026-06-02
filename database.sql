CREATE DATABASE IF NOT EXISTS school_management_system
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE school_management_system;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS student_guardians;
DROP TABLE IF EXISTS class_subjects;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS teachers;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'teacher', 'user') NOT NULL DEFAULT 'user',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL UNIQUE,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(30) NOT NULL,
  specialization VARCHAR(100) NOT NULL,
  hire_date DATE NOT NULL,
  photo VARCHAR(255) NULL,
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_teachers_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  teacher_id INT NULL,
  class_name VARCHAR(100) NOT NULL,
  grade_level VARCHAR(50) NOT NULL,
  academic_year VARCHAR(20) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_classes_teacher
    FOREIGN KEY (teacher_id) REFERENCES teachers(id)
    ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_id INT NOT NULL,
  student_number VARCHAR(50) NOT NULL UNIQUE,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(100) NULL,
  phone VARCHAR(30) NOT NULL,
  date_of_birth DATE NOT NULL,
  gender ENUM('male', 'female') NOT NULL,
  address TEXT NULL,
  photo VARCHAR(255) NULL,
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_students_class
    FOREIGN KEY (class_id) REFERENCES classes(id)
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject_name VARCHAR(100) NOT NULL,
  subject_code VARCHAR(50) NOT NULL UNIQUE,
  description TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE class_subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_id INT NOT NULL,
  subject_id INT NOT NULL,
  teacher_id INT NOT NULL,
  academic_year VARCHAR(20) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_class_subject_teacher_year (class_id, subject_id, teacher_id, academic_year),
  CONSTRAINT fk_class_subjects_class
    FOREIGN KEY (class_id) REFERENCES classes(id)
    ON DELETE CASCADE,
  CONSTRAINT fk_class_subjects_subject
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
    ON DELETE CASCADE,
  CONSTRAINT fk_class_subjects_teacher
    FOREIGN KEY (teacher_id) REFERENCES teachers(id)
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE student_guardians (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  guardian_name VARCHAR(150) NOT NULL,
  relationship VARCHAR(50) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(100) NULL,
  address TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_guardians_student
    FOREIGN KEY (student_id) REFERENCES students(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  class_id INT NOT NULL,
  recorded_by INT NOT NULL,
  attendance_date DATE NOT NULL,
  status ENUM('present', 'absent', 'late', 'excused') NOT NULL,
  notes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_attendance_student_date (student_id, attendance_date),
  CONSTRAINT fk_attendance_student
    FOREIGN KEY (student_id) REFERENCES students(id)
    ON DELETE CASCADE,
  CONSTRAINT fk_attendance_class
    FOREIGN KEY (class_id) REFERENCES classes(id)
    ON DELETE CASCADE,
  CONSTRAINT fk_attendance_user
    FOREIGN KEY (recorded_by) REFERENCES users(id)
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(100) NOT NULL,
  entity_type VARCHAR(50) NOT NULL,
  entity_id INT NULL,
  description TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_activity_logs_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO users (name, username, email, password_hash, role, status) VALUES
('Administrator', 'admin', 'admin@example.com', '$2y$12$FnGWXOWCgmBJg1kRnFjJPO7Ox9ZPd8s4pIhRo1SMPi7BAVuTGX3py', 'admin', 'active'),
('Demo User', 'user', 'user@example.com', '$2y$12$C8ZRAyNt8bnRrGTqWxJJZ.ddOAsUUcQJUsJTjI94m66fZfMVfbvlC', 'user', 'active'),
('Mona Ali', 'mona.teacher', 'mona.ali@example.com', '$2y$12$KY1YSGhIwvgEiroah3ckYu/vC8glcBIlNpoewX6hEALJYZdG0JHNC', 'teacher', 'active'),
('Omar Hassan', 'omar.teacher', 'omar.hassan@example.com', '$2y$12$7uZDN8mII3Qv/lGrxuYE3OEc.pWEcW05XevzJqWqJANGGH1c2JEoq', 'teacher', 'active');

INSERT INTO teachers (user_id, full_name, email, phone, specialization, hire_date, status) VALUES
(3, 'Mona Ali', 'mona.ali@example.com', '0500000001', 'Mathematics', '2023-09-01', 'active'),
(4, 'Omar Hassan', 'omar.hassan@example.com', '0500000002', 'English', '2022-09-01', 'active');

INSERT INTO classes (teacher_id, class_name, grade_level, academic_year) VALUES
(1, 'Grade 10 A', 'Grade 10', '2025-2026'),
(2, 'Grade 9 B', 'Grade 9', '2025-2026');

INSERT INTO subjects (subject_name, subject_code, description) VALUES
('Mathematics', 'MATH10', 'Grade 10 mathematics'),
('English', 'ENG09', 'Grade 9 English');

INSERT INTO class_subjects (class_id, subject_id, teacher_id, academic_year) VALUES
(1, 1, 1, '2025-2026'),
(2, 2, 2, '2025-2026');

INSERT INTO students (class_id, student_number, full_name, email, phone, date_of_birth, gender, address, status) VALUES
(1, 'S1001', 'Sara Ahmad', 'sara@example.com', '0501000001', '2010-04-12', 'female', 'Main Street', 'active'),
(2, 'S1002', 'Yousef Sami', 'yousef@example.com', '0501000002', '2011-06-22', 'male', 'Second Street', 'active');

INSERT INTO student_guardians (student_id, guardian_name, relationship, phone, email, address) VALUES
(1, 'Ahmad Parent', 'Father', '0502000001', 'parent1@example.com', 'Main Street'),
(2, 'Sami Parent', 'Father', '0502000002', 'parent2@example.com', 'Second Street');
