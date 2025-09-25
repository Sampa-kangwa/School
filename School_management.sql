CREATE DATABASE school_management;
USE school_management;

-- Schools table
CREATE TABLE schools (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255),
    logo VARCHAR(500),
    sms_api_key VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    role ENUM('superadmin', 'admin', 'teacher', 'staff') NOT NULL,
    school_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
);

-- Students table
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    dob DATE,
    grade VARCHAR(50),
    parent_name VARCHAR(255),
    parent_phone VARCHAR(20),
    parent_email VARCHAR(255),
    photo TEXT,
    school_id INT NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
);

-- Results table
CREATE TABLE results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    school_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    score DECIMAL(5,2) NOT NULL,
    term VARCHAR(50) NOT NULL,
    grade_level VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
);

-- Promotions table
CREATE TABLE promotions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    school_id INT NOT NULL,
    academic_year YEAR NOT NULL,
    students_promoted INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
);

-- Transfers table
CREATE TABLE transfers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    from_school_id INT NOT NULL,
    to_school_id INT NOT NULL,
    reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (from_school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (to_school_id) REFERENCES schools(id) ON DELETE CASCADE
);

-- Insert default data
INSERT INTO schools (name, location, logo, sms_api_key) VALUES 
('Demo Secondary School', 'Lusaka', '', '');

INSERT INTO users (username, password, email, role, school_id) VALUES 
('superadmin', '232700', 'superadmin@education.gov.zm', 'superadmin', NULL),
('admin', 'admin123', 'admin@demoschool.edu.zm', 'admin', 1),
('teacher', 'teacher123', 'teacher@demoschool.edu.zm', 'teacher', 1);

INSERT INTO students (student_id, name, dob, grade, parent_name, parent_phone, parent_email, school_id) VALUES 
('SCH-2023-1001', 'John Banda', '2008-05-15', 'Form 2', 'Mary Banda', '0977123456', 'mary.banda@email.com', 1),
('SCH-2023-1002', 'Sarah Mwansa', '2007-11-20', 'Form 3', 'David Mwansa', '0977654321', 'david.mwansa@email.com', 1);
