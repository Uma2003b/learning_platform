-- Update Existing Tables with New Columns
-- Run this in phpMyAdmin after selecting ruralithub_learning database

-- 1. Add new columns to sessions table
ALTER TABLE sessions 
ADD COLUMN duration VARCHAR(50),
ADD COLUMN zoom_link VARCHAR(500),
ADD COLUMN meeting_id VARCHAR(100),
ADD COLUMN passcode VARCHAR(50),
ADD COLUMN status ENUM('Scheduled', 'Live', 'Completed', 'Cancelled') DEFAULT 'Scheduled';

-- 2. Add new columns to materials table
ALTER TABLE materials 
ADD COLUMN file_size VARCHAR(50),
ADD COLUMN tags VARCHAR(255),
ADD COLUMN difficulty_level ENUM('Beginner', 'Intermediate', 'Advanced') DEFAULT 'Beginner';

-- 3. Add new columns to recordings table
ALTER TABLE recordings 
ADD COLUMN thumbnail_url VARCHAR(500),
ADD COLUMN topics_covered TEXT,
ADD COLUMN quality ENUM('720p', '1080p', '4K') DEFAULT '1080p',
ADD COLUMN views INT DEFAULT 0;

-- 4. Add new columns to assessments table
ALTER TABLE assessments 
ADD COLUMN total_marks INT DEFAULT 100,
ADD COLUMN passing_marks INT DEFAULT 60,
ADD COLUMN rubric TEXT,
ADD COLUMN estimated_time VARCHAR(50),
ADD COLUMN difficulty_level ENUM('Easy', 'Medium', 'Hard') DEFAULT 'Medium';

-- 5. Add new columns to certifications table
ALTER TABLE certifications 
ADD COLUMN certificate_url VARCHAR(500),
ADD COLUMN issued_date DATE,
ADD COLUMN expiry_date DATE,
ADD COLUMN badge_url VARCHAR(500);

-- 6. Add new columns to attendance table
ALTER TABLE attendance 
ADD COLUMN student_email VARCHAR(255),
ADD COLUMN join_time TIME,
ADD COLUMN leave_time TIME,
ADD COLUMN participation_score INT DEFAULT 0,
ADD COLUMN notes TEXT;

-- 7. Add new columns to submissions table
ALTER TABLE submissions 
ADD COLUMN student_email VARCHAR(255),
ADD COLUMN file_url VARCHAR(500),
ADD COLUMN github_link VARCHAR(500),
ADD COLUMN submission_notes TEXT,
ADD COLUMN graded_at TIMESTAMP NULL,
ADD COLUMN graded_by VARCHAR(255);

-- Update existing enum values if needed
ALTER TABLE submissions 
MODIFY COLUMN status ENUM('Submitted', 'Under Review', 'Graded', 'Resubmit Required') DEFAULT 'Submitted';

ALTER TABLE attendance 
MODIFY COLUMN status ENUM('Present', 'Absent', 'Late', 'Excused') NOT NULL;

ALTER TABLE materials 
MODIFY COLUMN type ENUM('PDF', 'Code', 'Link', 'Video', 'Document') NOT NULL;

ALTER TABLE assessments 
MODIFY COLUMN type ENUM('Quiz', 'Assignment', 'Project', 'Exam') DEFAULT 'Assignment';

ALTER TABLE certifications 
MODIFY COLUMN status ENUM('In Progress', 'Awarded', 'Expired') DEFAULT 'In Progress';

-- Insert sample data with new fields
INSERT INTO sessions (title, instructor, session_date, session_time, duration, description, zoom_link, meeting_id, passcode, status) VALUES
('Advanced Python Session', 'Dr. Sarah Smith', '2024-12-20', '10:00:00', '2 hours', 'Advanced Python concepts with practical examples', 'https://zoom.us/j/123456789', '123 456 789', 'python2024', 'Scheduled');

INSERT INTO materials (name, course, type, file_url, file_size, description, tags, difficulty_level) VALUES
('Advanced Python Guide', 'Python Programming', 'PDF', 'https://example.com/advanced-python.pdf', '3.2 MB', 'Advanced Python programming concepts', 'python,advanced,oop', 'Advanced');