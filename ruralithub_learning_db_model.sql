CREATE DATABASE ruralithub_learning;
USE ruralithub_learning;

CREATE TABLE users (
    user_id VARCHAR(50) PRIMARY KEY,
    role ENUM('ADMIN','INSTRUCTOR','STUDENT') NOT NULL,
    status ENUM('ACTIVE','INACTIVE','LOCKED') DEFAULT 'ACTIVE',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE profiles (
    user_id VARCHAR(50) PRIMARY KEY,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(30),
    whatsapp VARCHAR(30),
    address TEXT,
    timezome VARCHAR(50),
    country VARCHAR(100),
    region VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE auth (
    user_id VARCHAR(50) PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    last_login DATETIME,
    auth_status ENUM('ACTIVE','DISABLED') DEFAULT 'ACTIVE',
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE sessions (
    session_id VARCHAR(50) PRIMARY KEY,
    user_id VARCHAR(50),
    login_time DATETIME,
    logout_time DATETIME,
    device VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE courses (
    course_id VARCHAR(50) PRIMARY KEY,
    title VARCHAR(200),
    category VARCHAR(100),
    level ENUM('Beginner','Intermediate','Advanced'),
    status ENUM('DRAFT','PUBLISHED','ARCHIVED') DEFAULT 'DRAFT'
);

CREATE TABLE study_materials (
    material_id VARCHAR(50) PRIMARY KEY,
    course_id VARCHAR(50),
    module_id VARCHAR(50),
    material_type ENUM('VIDEO','PDF','LINK','CODE'),
    url TEXT,
    FOREIGN KEY (course_id) REFERENCES courses(course_id),
    FOREIGN KEY (module_id) REFERENCES modules(module_id)
);

CREATE TABLE enrollments (
    enrollment_id VARCHAR(50) PRIMARY KEY,
    user_id VARCHAR(50),
    course_id VARCHAR(50),
    enrollment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    progress INT DEFAULT 0,
    completion_status ENUM('IN_PROGRESS','COMPLETED','DROPPED') DEFAULT 'IN_PROGRESS',
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
    UNIQUE (user_id, course_id)
);

CREATE TABLE modules (
    module_id VARCHAR(50) PRIMARY KEY,
    course_id VARCHAR(50),
    title VARCHAR(200),
    sequence_no INT,
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);

CREATE TABLE lessons (
    lesson_id VARCHAR(50) PRIMARY KEY,
    module_id VARCHAR(50),
    title VARCHAR(200),
    sequence_no INT,
    FOREIGN KEY (module_id) REFERENCES modules(module_id)
);

CREATE TABLE assignments (
    assignment_id VARCHAR(50) PRIMARY KEY,
    course_id VARCHAR(50),
    title VARCHAR(200),
    total_marks INT,
    due_date DATE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);

CREATE TABLE results (
    result_id VARCHAR(50) PRIMARY KEY,
    enrollment_id VARCHAR(50),
    assessment_id VARCHAR(50),
    marks_obtained INT,
    attempt_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(enrollment_id),
    FOREIGN KEY (assessment_id) REFERENCES assessments(assessment_id)
);  

CREATE TABLE certificates (
    certificate_id VARCHAR(50) PRIMARY KEY,
    enrollment_id VARCHAR(50),
    issue_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    certificate_url VARCHAR(255),
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(enrollment_id)
);

CREATE TABLE feedback (
    feedback_id VARCHAR(50) PRIMARY KEY,
    user_id VARCHAR(50),
    course_id VARCHAR(50),
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comments TEXT,
    feedback_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);

CREATE TABLE notifications (
    notification_id VARCHAR(50) PRIMARY KEY,
    user_id VARCHAR(50),
    message TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE attendance_records (
    attendance_id VARCHAR(50),
    student_id VARCHAR(50),
    status ENUM('PRESENT','ABSENT'),
    marked_by VARCHAR(50),
    PRIMARY KEY (attendance_id, student_id),
    FOREIGN KEY (attendance_id) REFERENCES attendance(attendance_id),
    FOREIGN KEY (student_id) REFERENCES users(user_id),
    FOREIGN KEY (marked_by) REFERENCES users(user_id)
);

CREATE TABLE attendance (
    attendance_id VARCHAR(50) PRIMARY KEY,
    course_id VARCHAR(50),
    session_date DATE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);

CREATE TABLE submissions (
    submission_id VARCHAR(50) PRIMARY KEY,
    assignment_id VARCHAR(50),
    student_id VARCHAR(50),
    score INT,
    feedback TEXT,
    FOREIGN KEY (assignment_id) REFERENCES assignments(assignment_id),
    FOREIGN KEY (student_id) REFERENCES users(user_id)
);

CREATE TABLE certifications (
    certification_id VARCHAR(50) PRIMARY KEY,
    student_id VARCHAR(50),
    course_id VARCHAR(50),
    certificate_number VARCHAR(100) UNIQUE,
    issued_on DATE,
    status ENUM('ISSUED','REVOKED') DEFAULT 'ISSUED',
    FOREIGN KEY (student_id) REFERENCES users(user_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);

CREATE TABLE master_data (
    master_id VARCHAR(50) PRIMARY KEY,
    data_type VARCHAR(50),
    data_key VARCHAR(100),
    active BOOLEAN DEFAULT TRUE
);

CREATE TABLE audit_logs (
    audit_id VARCHAR(50) PRIMARY KEY,
    actor_id VARCHAR(50),
    action VARCHAR(200),
    entity_id VARCHAR(50),
    action_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (actor_id) REFERENCES users(user_id)
);


INSERT INTO users VALUES
('user_admin_001','ADMIN','ACTIVE',NOW()),
('user_inst_001','INSTRUCTOR','ACTIVE',NOW()),
('user_stud_001','STUDENT','ACTIVE',NOW());


INSERT INTO courses VALUES
('course_ai_101','AI Foundations for Rural Youth','AI','Beginner','PUBLISHED');


INSERT INTO enrollments VALUES
('enroll_001','user_stud_001','course_ai_101',NOW(),45,'ACTIVE');


