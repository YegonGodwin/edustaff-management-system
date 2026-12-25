-- Teacher Management System Database Schema

-- Create database
CREATE DATABASE IF NOT EXISTS teacher_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE teacher_management;

-- Users table (for authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'manager', 'teacher', 'user') DEFAULT 'user',
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Teachers table
CREATE TABLE IF NOT EXISTS teachers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL UNIQUE,
    teacher_number VARCHAR(20) UNIQUE NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    national_id VARCHAR(20) UNIQUE,
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other'),
    qualification VARCHAR(100),
    specialization VARCHAR(100),
    teaching_level ENUM('primary', 'secondary', 'high_school', 'college') NOT NULL,
    experience_years INT UNSIGNED DEFAULT 0,
    hire_date DATE NOT NULL,
    employment_status ENUM('active', 'on_leave', 'transferred', 'retired', 'terminated') DEFAULT 'active',
    address TEXT,
    city VARCHAR(50),
    county VARCHAR(50),
    emergency_contact_name VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    profile_photo VARCHAR(255),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_teacher_number (teacher_number),
    INDEX idx_email (email),
    INDEX idx_employment_status (employment_status),
    INDEX idx_teaching_level (teaching_level),
    CONSTRAINT fk_teachers_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Schools table
CREATE TABLE IF NOT EXISTS schools (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    school_code VARCHAR(20) UNIQUE NOT NULL,
    school_name VARCHAR(200) NOT NULL,
    school_type ENUM('primary', 'secondary', 'high_school', 'college', 'mixed') NOT NULL,
    county VARCHAR(50) NOT NULL,
    sub_county VARCHAR(50),
    ward VARCHAR(50),
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    principal_name VARCHAR(100),
    total_students INT UNSIGNED DEFAULT 0,
    teacher_capacity INT UNSIGNED DEFAULT 0,
    status ENUM('active', 'inactive', 'closed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_school_code (school_code),
    INDEX idx_county (county),
    INDEX idx_school_type (school_type),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Deployments table (teacher assignments to schools)
CREATE TABLE IF NOT EXISTS deployments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT UNSIGNED NOT NULL,
    school_id INT UNSIGNED NOT NULL,
    deployment_date DATE NOT NULL,
    end_date DATE,
    position VARCHAR(100) NOT NULL,
    subject VARCHAR(100),
    deployment_type ENUM('permanent', 'temporary', 'replacement', 'secondment') DEFAULT 'permanent',
    deployment_status ENUM('pending', 'active', 'completed', 'cancelled') DEFAULT 'pending',
    deployment_reason TEXT,
    deployment_order_number VARCHAR(50),
    approved_by INT UNSIGNED,
    approval_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_teacher_id (teacher_id),
    INDEX idx_school_id (school_id),
    INDEX idx_deployment_status (deployment_status),
    INDEX idx_deployment_date (deployment_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Transfer requests table
CREATE TABLE IF NOT EXISTS transfer_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT UNSIGNED NOT NULL,
    current_school_id INT UNSIGNED NOT NULL,
    requested_school_id INT UNSIGNED NOT NULL,
    request_date DATE NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'withdrawn') DEFAULT 'pending',
    reviewed_by INT UNSIGNED,
    review_date DATE,
    review_comments TEXT,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (current_school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (requested_school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_teacher_id (teacher_id),
    INDEX idx_status (status),
    INDEX idx_request_date (request_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Leave records table
CREATE TABLE IF NOT EXISTS leave_records (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT UNSIGNED NOT NULL,
    leave_type ENUM('annual', 'sick', 'maternity', 'paternity', 'study', 'unpaid', 'other') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    days_count INT UNSIGNED NOT NULL,
    reason TEXT,
    status ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending',
    approved_by INT UNSIGNED,
    approval_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_teacher_id (teacher_id),
    INDEX idx_status (status),
    INDEX idx_start_date (start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Performance evaluations table
CREATE TABLE IF NOT EXISTS performance_evaluations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT UNSIGNED NOT NULL,
    evaluation_date DATE NOT NULL,
    evaluator_id INT UNSIGNED NOT NULL,
    academic_performance DECIMAL(3,2) CHECK (academic_performance BETWEEN 0 AND 5),
    professionalism DECIMAL(3,2) CHECK (professionalism BETWEEN 0 AND 5),
    student_engagement DECIMAL(3,2) CHECK (student_engagement BETWEEN 0 AND 5),
    innovation DECIMAL(3,2) CHECK (innovation BETWEEN 0 AND 5),
    overall_rating DECIMAL(3,2) CHECK (overall_rating BETWEEN 0 AND 5),
    strengths TEXT,
    areas_for_improvement TEXT,
    recommendations TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (evaluator_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_teacher_id (teacher_id),
    INDEX idx_evaluation_date (evaluation_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Promotions table (career progression, nominations, applications & approvals)
CREATE TABLE IF NOT EXISTS promotions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    promotion_code VARCHAR(30) UNIQUE NOT NULL,
    teacher_id INT UNSIGNED NOT NULL,
    deployment_id INT UNSIGNED NULL,
    current_grade VARCHAR(50) NOT NULL,
    proposed_grade VARCHAR(50) NOT NULL,
    current_position VARCHAR(100) NOT NULL,
    proposed_position VARCHAR(100) NOT NULL,
    current_teaching_level ENUM('primary', 'secondary', 'high_school', 'college') NULL,
    proposed_teaching_level ENUM('primary', 'secondary', 'high_school', 'college') NULL,
    current_salary DECIMAL(12,2) NULL,
    proposed_salary DECIMAL(12,2) NULL,
    promotion_type ENUM('merit', 'seniority', 'qualification', 'acting', 'regrading') NOT NULL DEFAULT 'merit',
    source ENUM('admin_nomination', 'teacher_application') NOT NULL DEFAULT 'admin_nomination',
    eligibility_score DECIMAL(5,2) NULL,
    avg_performance_rating DECIMAL(3,2) NULL,
    attendance_rate DECIMAL(5,2) NULL,
    years_of_service DECIMAL(4,1) NULL,
    qualification_snapshot VARCHAR(100) NULL,
    justification TEXT NOT NULL,
    supporting_notes TEXT NULL,
    effective_date DATE NULL,
    status ENUM('pending', 'under_review', 'approved', 'rejected', 'withdrawn') NOT NULL DEFAULT 'pending',
    nominated_by INT UNSIGNED NULL,
    reviewed_by INT UNSIGNED NULL,
    review_date DATE NULL,
    review_comments TEXT NULL,
    applied_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (deployment_id) REFERENCES deployments(id) ON DELETE SET NULL,
    FOREIGN KEY (nominated_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_promotions_teacher (teacher_id),
    INDEX idx_promotions_status (status),
    INDEX idx_promotions_type (promotion_type),
    INDEX idx_promotions_source (source),
    INDEX idx_promotions_effective_date (effective_date),
    INDEX idx_promotions_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123 - should be changed in production)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@teachermanagement.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin')
ON DUPLICATE KEY UPDATE username=username;
