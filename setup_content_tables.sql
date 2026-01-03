-- Content Management Database Setup
-- Run this in phpMyAdmin after selecting ruralithub_learning database

-- 1. Sessions Table (Enhanced)
CREATE TABLE sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    instructor VARCHAR(255) NOT NULL,
    session_date DATE NOT NULL,
    session_time TIME NOT NULL,
    duration VARCHAR(50),
    description TEXT,
    zoom_link VARCHAR(500),
    meeting_id VARCHAR(100),
    passcode VARCHAR(50),
    status ENUM('Scheduled', 'Live', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Materials Table (Enhanced)
CREATE TABLE materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    course VARCHAR(255),
    type ENUM('PDF', 'Code', 'Link', 'Video', 'Document') NOT NULL,
    file_url VARCHAR(500) NOT NULL,
    file_size VARCHAR(50),
    description TEXT,
    tags VARCHAR(255),
    difficulty_level ENUM('Beginner', 'Intermediate', 'Advanced') DEFAULT 'Beginner',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 3. Recordings Table (Enhanced)
CREATE TABLE recordings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    course VARCHAR(255),
    recording_date DATE NOT NULL,
    duration VARCHAR(50),
    video_url VARCHAR(500) NOT NULL,
    thumbnail_url VARCHAR(500),
    description TEXT,
    topics_covered TEXT,
    quality ENUM('720p', '1080p', '4K') DEFAULT '1080p',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 4. Assessments Table (Enhanced)
CREATE TABLE assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    course VARCHAR(255),
    type ENUM('Quiz', 'Assignment', 'Project', 'Exam') DEFAULT 'Assignment',
    due_date DATE,
    total_marks INT DEFAULT 100,
    passing_marks INT DEFAULT 60,
    github_url VARCHAR(500),
    document_url VARCHAR(500),
    instructions TEXT,
    rubric TEXT,
    estimated_time VARCHAR(50),
    difficulty_level ENUM('Easy', 'Medium', 'Hard') DEFAULT 'Medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 5. Certifications Table (Enhanced)
CREATE TABLE certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    course VARCHAR(255),
    status ENUM('In Progress', 'Awarded', 'Expired') DEFAULT 'In Progress',
    progress INT DEFAULT 0,
    requirements TEXT,
    certificate_url VARCHAR(500),
    issued_date DATE,
    expiry_date DATE,
    badge_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 6. Attendance Table (Enhanced)
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(255) NOT NULL,
    student_email VARCHAR(255),
    course VARCHAR(255),
    session_name VARCHAR(255),
    attendance_date DATE NOT NULL,
    status ENUM('Present', 'Absent', 'Late', 'Excused') NOT NULL,
    join_time TIME,
    leave_time TIME,
    participation_score INT DEFAULT 0,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. Submissions Table (Enhanced)
CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assessment_id INT,
    student_name VARCHAR(255) NOT NULL,
    student_email VARCHAR(255),
    file_name VARCHAR(255),
    file_url VARCHAR(500),
    colab_link VARCHAR(500),
    github_link VARCHAR(500),
    submission_notes TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Submitted', 'Under Review', 'Graded', 'Resubmit Required') DEFAULT 'Submitted',
    grade VARCHAR(10),
    feedback TEXT,
    graded_at TIMESTAMP NULL,
    graded_by VARCHAR(255),
    FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE
);

-- Insert enhanced sample data for testing
INSERT INTO sessions (title, instructor, session_date, session_time, duration, description, zoom_link, meeting_id, passcode, status) VALUES
('Introduction to Python Programming', 'Dr. Sarah Smith', '2024-01-15', '10:00:00', '2 hours', 'Comprehensive introduction to Python programming fundamentals including variables, data types, and basic operations.', 'https://zoom.us/j/123456789', '123 456 789', 'python2024', 'Scheduled'),
('Machine Learning Fundamentals', 'Prof. John Johnson', '2024-01-20', '14:00:00', '3 hours', 'Deep dive into machine learning concepts, algorithms, and practical applications using Python and scikit-learn.', 'https://zoom.us/j/987654321', '987 654 321', 'ml2024', 'Scheduled');

INSERT INTO materials (name, course, type, file_url, file_size, description, tags, difficulty_level) VALUES
('Python Basics Complete Guide', 'Python Programming', 'PDF', 'https://example.com/python-basics.pdf', '2.5 MB', 'Comprehensive Python programming guide covering all fundamental concepts with examples and exercises.', 'python,basics,programming', 'Beginner'),
('ML Algorithms Code Repository', 'Machine Learning', 'Code', 'https://github.com/example/ml-algorithms', 'N/A', 'Complete collection of machine learning algorithms implemented in Python with detailed explanations and examples.', 'machine-learning,algorithms,python', 'Intermediate'),
('Data Science Toolkit', 'Data Science', 'Link', 'https://datasciencetoolkit.org', 'N/A', 'Interactive online toolkit for data science with tutorials, datasets, and practice exercises.', 'data-science,tools,interactive', 'Intermediate');

INSERT INTO assessments (name, course, type, due_date, total_marks, passing_marks, instructions, rubric, estimated_time, difficulty_level) VALUES
('Python Fundamentals Quiz', 'Python Programming', 'Quiz', '2024-01-25', 50, 30, 'Complete this quiz to test your understanding of Python basics including variables, loops, and functions.', 'Grading: Syntax (20%), Logic (40%), Best Practices (40%)', '45 minutes', 'Easy'),
('ML Model Implementation Project', 'Machine Learning', 'Project', '2024-02-15', 100, 70, 'Build and train a machine learning model using the provided dataset. Submit code, documentation, and analysis report.', 'Code Quality (30%), Model Performance (40%), Documentation (30%)', '2 weeks', 'Hard');

INSERT INTO certifications (name, course, status, progress, requirements, issued_date) VALUES
('Python Developer Certificate', 'Python Programming', 'In Progress', 75, 'Complete all assignments, pass final exam with 80%+, submit capstone project', NULL),
('ML Specialist Certificate', 'Machine Learning', 'In Progress', 45, 'Complete 5 ML projects, pass theoretical exam, demonstrate practical skills', NULL),
('Data Science Professional', 'Data Science', 'Awarded', 100, 'Complete full curriculum, portfolio project, peer review', '2024-01-10');