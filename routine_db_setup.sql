-- routine_db_setup.sql
DROP DATABASE IF EXISTS routine_db;
CREATE DATABASE routine_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE routine_db;

-- Departments
CREATE TABLE departments (
  department_id INT AUTO_INCREMENT PRIMARY KEY,
  department_name VARCHAR(100) NOT NULL UNIQUE,
  short_code VARCHAR(20)
) ENGINE=InnoDB;

-- Teachers
CREATE TABLE teachers (
  teacher_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(20),
  department_id INT,
  FOREIGN KEY (department_id) REFERENCES departments(department_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Courses
CREATE TABLE courses (
  course_id INT AUTO_INCREMENT PRIMARY KEY,
  course_code VARCHAR(20) NOT NULL UNIQUE,
  course_title VARCHAR(150) NOT NULL,
  credit DECIMAL(3,1) NOT NULL,
  department_id INT,
  FOREIGN KEY (department_id) REFERENCES departments(department_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Rooms
CREATE TABLE rooms (
  room_id INT AUTO_INCREMENT PRIMARY KEY,
  room_no VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Routine
CREATE TABLE routine (
  routine_id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  teacher_id INT NOT NULL,
  section VARCHAR(10) NOT NULL,
  room_no VARCHAR(20) NOT NULL,
  day_of_week ENUM('Sat','Sun','Mon','Tue','Wed','Thu','Fri') NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  CONSTRAINT chk_time CHECK (start_time < end_time),
  FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- sample data
INSERT INTO departments (department_name, short_code) VALUES
('Computer & Information Systems', 'CIS'),
('Computer Science & Engineering', 'CSE'),
('Business Administration', 'BBA');

INSERT INTO teachers (name, email, phone, department_id) VALUES
('Dr. Ayesha Rahman', 'ayesha.rahman@diu.edu', '01710000001', 1),
('Mr. Imran Hossain', 'imran.hossain@diu.edu', '01710000002', 1),
('Ms. Sabrina Akter', 'sabrina.akter@diu.edu', '01710000003', 2),
('Mr. Rafiq Khan', 'rafiq.khan@diu.edu', '01710000004', 3);

INSERT INTO courses (course_code, course_title, credit, department_id) VALUES
('CIS101', 'Introduction to Computing', 3.0, 1),
('CIS201', 'Data Structures', 3.0, 1),
('CSE301', 'Database Systems', 3.0, 2),
('BBA102', 'Principles of Management', 3.0, 3),
('CIS301', 'Software Engineering', 3.0, 1),
('CIS102', 'Programming Fundamentals', 1.5, 1);

-- rooms
INSERT INTO rooms (room_no) VALUES ('R101'), ('R102'), ('R201'), ('LAB1');

-- routine sample
INSERT INTO routine (course_id, teacher_id, section, room_no, day_of_week, start_time, end_time) VALUES
(1, 1, 'A', 'R101', 'Sun', '09:00:00', '10:00:00'),
(2, 2, 'A', 'R102', 'Sun', '10:15:00', '11:45:00'),
(3, 3, 'B', 'R201', 'Sun', '09:00:00', '10:30:00'),
(4, 4, 'A', 'R101', 'Mon', '11:00:00', '12:00:00'),
(5, 1, 'B', 'LAB1', 'Mon', '09:00:00', '10:30:00'),
(6, 2, 'B', 'R102', 'Tue', '13:30:00', '15:00:00'),
(1, 1, 'B', 'R101', 'Tue', '09:00:00', '10:00:00'),
(2, 2, 'A', 'R201', 'Wed', '09:00:00', '10:30:00'),
(3, 3, 'A', 'R102', 'Thu', '10:00:00', '11:30:00'),
(5, 1, 'A', 'LAB1', 'Fri', '09:30:00', '11:00:00'),
(6, 4, 'A', 'R201', 'Wed', '13:00:00', '14:30:00'),
(2, 2, 'B', 'R101', 'Thu', '11:45:00', '12:45:00');

-- triggers to prevent conflicts
DELIMITER $$
CREATE TRIGGER trg_routine_before_insert
BEFORE INSERT ON routine
FOR EACH ROW
BEGIN
  DECLARE conflict_count INT DEFAULT 0;
  SELECT COUNT(*) INTO conflict_count
  FROM routine r
  WHERE r.day_of_week = NEW.day_of_week
    AND (NEW.start_time < r.end_time AND NEW.end_time > r.start_time)
    AND (r.teacher_id = NEW.teacher_id OR r.room_no = NEW.room_no);
  IF conflict_count > 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Scheduling conflict detected';
  END IF;
END$$

CREATE TRIGGER trg_routine_before_update
BEFORE UPDATE ON routine
FOR EACH ROW
BEGIN
  DECLARE conflict_count INT DEFAULT 0;
  SELECT COUNT(*) INTO conflict_count
  FROM routine r
  WHERE r.routine_id <> OLD.routine_id
    AND r.day_of_week = NEW.day_of_week
    AND (NEW.start_time < r.end_time AND NEW.end_time > r.start_time)
    AND (r.teacher_id = NEW.teacher_id OR r.room_no = NEW.room_no);
  IF conflict_count > 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Scheduling conflict on update';
  END IF;
END$$
DELIMITER ;
