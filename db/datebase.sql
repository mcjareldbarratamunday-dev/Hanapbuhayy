CREATE DATABASE IF NOT EXISTS hanapbuhay;
USE hanapbuhay;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    course VARCHAR(255),
    course_type ENUM('college', 'tesda', 'senior_high'),
    hub VARCHAR(50),
    skills JSON DEFAULT (JSON_ARRAY()),
    academic_units JSON DEFAULT (JSON_ARRAY()),
    employability_score INT DEFAULT 0,
    badges JSON DEFAULT (JSON_ARRAY()),
    has_verified_fresh_badge BOOLEAN DEFAULT FALSE,
    resume_url VARCHAR(255),
    portfolio_projects JSON DEFAULT (JSON_ARRAY()),
    mock_interview_completed BOOLEAN DEFAULT FALSE,
    mock_interview_score INT DEFAULT 0,
    language_preference ENUM('english', 'taglish', 'filipino') DEFAULT 'english',
    data_saving_mode BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    company VARCHAR(255) NOT NULL,
    location VARCHAR(255),
    country VARCHAR(100),
    salary_min DECIMAL(10,2) NOT NULL,
    salary_max DECIMAL(10,2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'PHP',
    description TEXT,
    requirements TEXT,
    hub ENUM('tech', 'service', 'business', 'engineering', 'healthcare', 'creative'),
    courses JSON,
    required_skills JSON,
    skill_tags JSON,
    job_type ENUM('full-time', 'part-time', 'contractual', 'freelance'),
    experience_level ENUM('entry-level', 'mid-level', 'senior'),
    accepts_fresh_grads BOOLEAN DEFAULT TRUE,
    is_youth_champion BOOLEAN DEFAULT FALSE,
    accepts_verified_fresh BOOLEAN DEFAULT TRUE,
    is_international BOOLEAN DEFAULT FALSE,
    company_logo VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT,
    applicant_email VARCHAR(255),
    applicant_name VARCHAR(255),
    status ENUM('pending', 'reviewing', 'shortlisted', 'interview', 'offered', 'hired', 'rejected') DEFAULT 'pending',
    skill_match_score INT,
    missing_skills JSON,
    employer_feedback TEXT,
    cover_letter TEXT,
    resume_url VARCHAR(255),
    portfolio_url VARCHAR(255),
    applied_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
);

CREATE TABLE skill_tests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    skill_category VARCHAR(100),
    hub VARCHAR(50),
    description TEXT,
    questions JSON,
    passing_score INT DEFAULT 70,
    time_limit_minutes INT DEFAULT 30,
    badge_awarded VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);