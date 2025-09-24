CREATE DATABASE IF NOT EXISTS exam_scheduler CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE exam_scheduler;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  full_name VARCHAR(255) NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','student') NOT NULL DEFAULT 'student'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS department (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS section (
  id INT AUTO_INCREMENT PRIMARY KEY,
  year_level VARCHAR(50) NOT NULL,
  section_name VARCHAR(100) NOT NULL,
  department_id INT NOT NULL,
  CONSTRAINT fk_section_department FOREIGN KEY (department_id) REFERENCES department(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS schedule (
  id INT AUTO_INCREMENT PRIMARY KEY,
  section_id INT NOT NULL,
  exam_type ENUM('Prelim','Midterm','Pre-Final','Final') NOT NULL,
  subject VARCHAR(255) NOT NULL,
  exam_date DATE NOT NULL,
  exam_time VARCHAR(50) NOT NULL,
  room VARCHAR(100) NOT NULL,
  CONSTRAINT fk_schedule_section FOREIGN KEY (section_id) REFERENCES section(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS irregulars (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_name VARCHAR(255) NOT NULL,
  course VARCHAR(100) NULL,
  year_level VARCHAR(50) NULL,
  section_name VARCHAR(100) NULL,
  subject VARCHAR(255) NULL,
  exam_date DATE NULL,
  exam_time VARCHAR(50) NULL,
  room VARCHAR(100) NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO users (username, full_name, password, role) VALUES ('admin', 'Administrator', 'admin', 'admin');
INSERT IGNORE INTO users (username, full_name, password, role) VALUES ('S1234567', 'Sample Student', '', 'student');
