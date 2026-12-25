-- Promotions Management Table
USE teacher_management;

-- Teacher promotions table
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

-- Display result
SELECT 'Promotions table created successfully!' AS Status;
