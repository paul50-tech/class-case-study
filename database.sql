CREATE DATABASE IF NOT EXISTS greenfield_registration
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE greenfield_registration;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,
  title VARCHAR(160) NOT NULL,
  department VARCHAR(100) NOT NULL,
  instructor VARCHAR(120) NOT NULL,
  capacity INT NOT NULL,
  description TEXT NOT NULL,
  schedule VARCHAR(120) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_course_capacity CHECK (capacity > 0)
);

CREATE TABLE IF NOT EXISTS registrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_user_course (user_id, course_id),
  CONSTRAINT fk_reg_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_reg_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

INSERT INTO users (full_name, email, password_hash, role) VALUES
('Greenfield Admin', 'admin@greenfield.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'admin'),
('Amina Student', 'student@greenfield.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'student')
ON DUPLICATE KEY UPDATE email = VALUES(email);

INSERT INTO courses (code, title, department, instructor, capacity, description, schedule) VALUES
('WEB101', 'Web Development Fundamentals', 'Computing', 'Dr. Brian Otieno', 35, 'HTML, CSS, JavaScript, accessibility, and responsive design fundamentals.', 'Mon/Wed 09:00-10:30'),
('DBS210', 'Database Systems', 'Computing', 'Prof. Grace Mwangi', 30, 'Relational database design, SQL querying, transactions, and data integrity.', 'Tue/Thu 11:00-12:30'),
('NET150', 'Computer Networks', 'Information Technology', 'Mr. Peter Kamau', 28, 'Network models, routing concepts, IP addressing, and network services.', 'Fri 08:30-11:30'),
('BUS120', 'Business Communication', 'Business', 'Ms. Lydia Njeri', 40, 'Professional writing, presentations, collaboration, and workplace communication.', 'Tue 14:00-16:00')
ON DUPLICATE KEY UPDATE
  title = VALUES(title),
  department = VALUES(department),
  instructor = VALUES(instructor),
  capacity = VALUES(capacity),
  description = VALUES(description),
  schedule = VALUES(schedule);
